<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function sales(Request $request): View
    {
        $filters = $this->validatedDateFilters($request);
        $salesQuery = $this->completedSalesQuery($filters);

        $sales = (clone $salesQuery)
            ->with(['payment', 'details.product'])
            ->orderByDesc('sold_at')
            ->paginate(10, ['*'], 'sales_page')
            ->withQueryString();

        $revenue = (float) (clone $salesQuery)->sum('total');
        $completedCount = (clone $salesQuery)->count();
        $soldQuantity = (int) SaleDetail::query()
            ->whereHas('sale', fn ($sale) => $this->applyCompletedSaleFilters($sale, $filters))
            ->sum('quantity');

        $paymentSummary = (clone $salesQuery)
            ->join('payments', 'payments.sale_id', '=', 'sales.id')
            ->selectRaw('payments.method, SUM(payments.amount) as total, COUNT(payments.id) as transactions')
            ->groupBy('payments.method')
            ->get()
            ->keyBy('method');

        $costAvailable = SaleDetail::query()
            ->whereHas('sale', fn ($sale) => $this->applyCompletedSaleFilters($sale, $filters))
            ->whereHas('product', fn ($product) => $product->whereNotNull('cost_price'))
            ->exists();

        $grossProfit = null;
        if ($costAvailable) {
            $grossProfit = 0.0;
            SaleDetail::query()
                ->with('product')
                ->whereHas('sale', fn ($sale) => $this->applyCompletedSaleFilters($sale, $filters))
                ->whereHas('product', fn ($product) => $product->whereNotNull('cost_price'))
                ->each(function (SaleDetail $detail) use (&$grossProfit) {
                    $cost = (float) ($detail->product->cost_price ?? 0);
                    $grossProfit += ((float) $detail->subtotal) - ($cost * $detail->quantity);
                });
        }

        $bestSellers = SaleDetail::query()
            ->whereHas('sale', fn ($sale) => $this->applyCompletedSaleFilters($sale, $filters))
            ->selectRaw('product_id, product_name, product_unit, SUM(quantity) as quantity, SUM(subtotal) as sales_total')
            ->groupBy('product_id', 'product_name', 'product_unit')
            ->orderByDesc('quantity')
            ->limit(10)
            ->get();

        return view('reports.sales', [
            'filters' => $filters,
            'sales' => $sales,
            'revenue' => $revenue,
            'completedCount' => $completedCount,
            'soldQuantity' => $soldQuantity,
            'paymentSummary' => $paymentSummary,
            'bestSellers' => $bestSellers,
            'grossProfit' => $grossProfit,
        ]);
    }

    public function finance(Request $request): View
    {
        $filters = $this->validatedDateFilters($request);
        $salesQuery = $this->completedSalesQuery($filters);
        $revenue = (float) (clone $salesQuery)->sum('total');

        $expenseQuery = Expense::query();
        if (! empty($filters['date_from'])) {
            $expenseQuery->whereDate('expense_date', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $expenseQuery->whereDate('expense_date', '<=', $filters['date_to']);
        }

        $totalExpenses = (float) (clone $expenseQuery)->sum('amount');
        $expenseCategories = (clone $expenseQuery)
            ->join('expense_categories', 'expense_categories.id', '=', 'expenses.expense_category_id')
            ->selectRaw('expense_categories.name, SUM(expenses.amount) as total')
            ->groupBy('expense_categories.id', 'expense_categories.name')
            ->orderByDesc('total')
            ->get();

        $costAvailable = SaleDetail::query()
            ->whereHas('sale', fn ($sale) => $this->applyCompletedSaleFilters($sale, $filters))
            ->whereHas('product', fn ($product) => $product->whereNotNull('cost_price'))
            ->exists();

        $grossProfit = null;
        if ($costAvailable) {
            $grossProfit = 0.0;
            SaleDetail::query()
                ->with('product')
                ->whereHas('sale', fn ($sale) => $this->applyCompletedSaleFilters($sale, $filters))
                ->whereHas('product', fn ($product) => $product->whereNotNull('cost_price'))
                ->each(function (SaleDetail $detail) use (&$grossProfit) {
                    $grossProfit += ((float) $detail->subtotal) -
                        ((float) ($detail->product->cost_price ?? 0) * $detail->quantity);
                });
        }

        return view('reports.finance', [
            'filters' => $filters,
            'revenue' => $revenue,
            'totalExpenses' => $totalExpenses,
            'expenseCategories' => $expenseCategories,
            'grossProfit' => $grossProfit,
        ]);
    }

    private function validatedDateFilters(Request $request): array
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        return $validated + ['date_from' => null, 'date_to' => null];
    }

    private function completedSalesQuery(array $filters)
    {
        $query = Sale::query();
        return $this->applyCompletedSaleFilters($query, $filters);
    }

    private function applyCompletedSaleFilters($query, array $filters)
    {
        $query->where('sales.status', 'completed');
        if (! empty($filters['date_from'])) {
            $query->whereDate('sales.sold_at', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $query->whereDate('sales.sold_at', '<=', $filters['date_to']);
        }
        return $query;
    }
}
