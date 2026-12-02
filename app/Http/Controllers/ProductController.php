<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    /**
     * Menampilkan daftar produk.
     */
    public function index(Request $request): View
    {
        $filters = $request->only([
            'search',
            'category_id',
            'is_active',
            'stock_status',
        ]);

        $products = $this->productService
            ->getAllProducts($filters);

        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name', 'is_active']);
        $stats = [
            'total' => Product::query()->count(),
            'active' => Product::query()->where('is_active', true)->count(),
            'low_stock' => Product::query()
                ->where('stock', '>', 0)
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->count(),
            'total_stock' => (int) Product::query()->sum('stock'),
        ];

        return view('product.index', compact(
            'products',
            'categories',
            'stats',
        ));
    }

    /**
     * Menyimpan produk baru.
     */
    public function store(
        ProductStoreRequest $request
    ): RedirectResponse {
        $this->productService->storeProduct(
            $request->validated()
        );

        return redirect()
            ->route('product.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Mengambil detail produk untuk modal.
     */
    public function show(Product $product): JsonResponse
    {
        $product->load('category');

        return response()->json([
            'message' => 'Detail produk berhasil diambil.',
            'data' => $product,
        ]);
    }

    /**
     * Memperbarui produk.
     */
    public function update(
        ProductUpdateRequest $request,
        Product $product
    ): RedirectResponse {
        $this->productService->updateProduct(
            $product->id,
            $request->validated()
        );

        return redirect()
            ->route('product.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $product->update($validated);

        return redirect()
            ->route('product.index')
            ->with('success', 'Status produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->productService->deleteProduct($product->id);

        return redirect()
            ->route('product.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
