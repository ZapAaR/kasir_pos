<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    public function __construct(
        protected StockService $stockService
    ) {}

    /**
     * Menampilkan daftar stok dan riwayat pergerakan.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'tab' => ['nullable', 'in:stock,history'],
            'search' => ['nullable', 'string', 'max:255'],
            'stock_status' => ['nullable', 'in:available,low,empty'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'movement_type' => ['nullable', 'in:in,out,adjustment'],
        ]);

        $stockQuery = Product::query()->with('category');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $stockQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($categoryQuery) => $categoryQuery
                        ->where('name', 'like', "%{$search}%"));
            });
        }

        if (! empty($filters['product_id'])) {
            $stockQuery->whereKey($filters['product_id']);
        }

        if (($filters['stock_status'] ?? null) === 'available') {
            $stockQuery->where('stock', '>', 0)
                ->whereColumn('stock', '>', 'minimum_stock');
        } elseif (($filters['stock_status'] ?? null) === 'low') {
            $stockQuery->where('stock', '>', 0)
                ->whereColumn('stock', '<=', 'minimum_stock');
        } elseif (($filters['stock_status'] ?? null) === 'empty') {
            $stockQuery->where('stock', 0);
        }

        $stocks = $stockQuery
            ->orderBy('name')
            ->paginate(10, ['*'], 'stocks_page')
            ->withQueryString();

        $movementQuery = StockMovement::query()
            ->with('product.category')
            ->latest();

        if (! empty($filters['product_id'])) {
            $movementQuery->where('product_id', $filters['product_id']);
        }

        if (! empty($filters['date_from'])) {
            $movementQuery->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $movementQuery->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (! empty($filters['movement_type'])) {
            $movementQuery->where('type', $filters['movement_type']);
        }

        $movements = $movementQuery
            ->paginate(10, ['*'], 'history_page')
            ->withQueryString();

        $products = Product::query()
            ->orderBy('name')
            ->get(['id', 'name', 'stock', 'unit']);

        $stats = [
            'total_items' => Product::query()->count(),
            'total_stock' => (int) Product::query()->sum('stock'),
            'low_stock' => Product::query()
                ->where('stock', '>', 0)
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->count(),
            'empty_stock' => Product::query()->where('stock', 0)->count(),
        ];

        return view('stock.index', [
            'stocks' => $stocks,
            'movements' => $movements,
            'products' => $products,
            'stats' => $stats,
            'activeTab' => $filters['tab'] ?? 'stock',
        ]);
    }

    /**
     * Menambahkan stok produk.
     */
    public function stockIn(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $this->stockService->stockIn(
            productId: $product->id,
            quantity: $validated['quantity'],
            description: $validated['description'] ?? null,
        );

        return back()->with('success', 'Stok berhasil ditambahkan.');
    }

    /**
     * Mengurangi stok produk.
     */
    public function stockOut(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $this->stockService->stockOut(
            productId: $product->id,
            quantity: $validated['quantity'],
            description: $validated['description'] ?? null,
        );

        return back()->with('success', 'Stok berhasil dikurangi.');
    }

    /**
     * Menyesuaikan stok dengan stok fisik.
     */
    public function adjustStock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $this->stockService->adjustStock(
            productId: $product->id,
            newStock: $validated['stock'],
            description: $validated['description'] ?? null,
        );

        return back()->with('success', 'Stok berhasil disesuaikan.');
    }
}
