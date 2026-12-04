<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleStoreRequest;
use App\Models\Sale;
use App\Services\SalesService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\StreamedResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse as HttpFoundationStreamedResponse;

class SalesController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $sales = $this->salesQuery($filters)
            ->paginate(10)
            ->withQueryString();

        $visibleSales = $this->visibleSalesQuery();
        $stats = [
            'total' => (clone $visibleSales)->count(),
            'completed' => (clone $visibleSales)->where('status', 'completed')->count(),
            'cancelled' => (clone $visibleSales)->where('status', 'cancelled')->count(),
            'revenue' => (float) (clone $visibleSales)
                ->where('status', 'completed')
                ->sum('total'),
        ];

        return view('history.index', compact('sales', 'stats', 'filters'));
    }

    public function export(Request $request): HttpFoundationStreamedResponse
    {
        $filters = $this->validatedFilters($request);

        return response()->streamDownload(function () use ($filters) {
            $output = fopen('php://output', 'w');
            fputcsv($output, [
                'Nomor Transaksi',
                'Tanggal',
                'Kasir',
                'Jumlah Item',
                'Subtotal',
                'Total',
                'Metode Pembayaran',
                'Status',
                'Catatan',
            ]);

            $this->salesQuery($filters)->chunk(500, function ($sales) use ($output) {
                foreach ($sales as $sale) {
                    fputcsv($output, [
                        $sale->invoice_number,
                        $sale->sold_at?->format('Y-m-d H:i:s'),
                        $sale->user?->name ?? '',
                        $sale->details->sum('quantity'),
                        $sale->subtotal,
                        $sale->total,
                        $sale->payment?->method ?? '',
                        $sale->status,
                        $sale->notes ?? '',
                    ]);
                }
            });

            fclose($output);
        }, 'riwayat-penjualan.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function store(
        SaleStoreRequest $request,
        SalesService $salesService
    ): RedirectResponse {
        try {
            $sale = $salesService->store(
                $request->validated()
            );

            return redirect()
                ->route('pos.index')
                ->with('sale_confirmation', [
                    'invoice_number' => $sale->invoice_number,
                    'total' => $sale->total,
                    'paid_amount' => $sale->payment->cash_received,
                    'change_amount' => $sale->payment->change_amount,
                    'idempotency_key' => $sale->idempotency_key,
                ]);
        } catch (QueryException $e) {
            report($e);

            return redirect()
                ->route('pos.index')
                ->withInput()
                ->with('error', 'Transaksi gagal disimpan. Keranjang tetap tersedia; silakan coba kembali.');
        }
    }

    public function cancel(
        Request $request,
        Sale $sale,
        SalesService $salesService
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $salesService->cancel($sale, $validated['reason']);

        return redirect()
            ->route('history.index')
            ->with('success', 'Permintaan pembatalan transaksi telah diproses.');
    }

    /**
     * @return array{search: ?string, date_from: ?string, date_to: ?string, payment: ?string, status: ?string, sort: string}
     */
    private function validatedFilters(Request $request): array
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'payment' => ['nullable', 'in:cash,qris,transfer'],
            'status' => ['nullable', 'in:completed,cancelled'],
            'sort' => ['nullable', 'in:newest,oldest,highest,lowest'],
        ]);

        return $validated + [
            'search' => null,
            'date_from' => null,
            'date_to' => null,
            'payment' => null,
            'status' => null,
            'sort' => 'newest',
        ];
    }

    private function salesQuery(array $filters): Builder
    {
        return $this->visibleSalesQuery()
            ->with(['user', 'canceller', 'details', 'payment'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('invoice_number', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($userQuery) => $userQuery
                            ->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['date_from'] ?? null, fn ($query, $date) => $query
                ->whereDate('sold_at', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($query, $date) => $query
                ->whereDate('sold_at', '<=', $date))
            ->when($filters['payment'] ?? null, fn ($query, $method) => $query
                ->whereHas('payment', fn ($paymentQuery) => $paymentQuery
                    ->where('method', $method)))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query
                ->where('status', $status))
            ->when(($filters['sort'] ?? 'newest') === 'oldest', fn ($query) => $query
                ->orderBy('sold_at')->orderBy('id'))
            ->when(($filters['sort'] ?? 'newest') === 'highest', fn ($query) => $query
                ->orderByDesc('total')->orderByDesc('sold_at'))
            ->when(($filters['sort'] ?? 'newest') === 'lowest', fn ($query) => $query
                ->orderBy('total')->orderByDesc('sold_at'))
            ->when(($filters['sort'] ?? 'newest') === 'newest', fn ($query) => $query
                ->orderByDesc('sold_at')->orderByDesc('id'));
    }

    private function visibleSalesQuery(): Builder
    {
        $query = Sale::query();
        $user = request()->user();

        if ($user?->role === 'kasir') {
            $query->where('user_id', $user->getAuthIdentifier());
        }

        return $query;
    }
}
