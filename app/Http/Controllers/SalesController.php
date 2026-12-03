<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleStoreRequest;
use App\Services\SalesService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

class SalesController extends Controller
{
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
}
