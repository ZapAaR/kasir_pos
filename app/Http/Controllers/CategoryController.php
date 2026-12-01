<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryStoreRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryService $categoryService
    ) {}

    /**
     * Menampilkan daftar kategori.
     */
    public function index(Request $request): View
    {
        $categories = $this->categoryService->getAllCategories(
            $request->only(['search', 'is_active'])
        );
        $stats = [
            'total' => Category::query()->count(),
            'active' => Category::query()->where('is_active', true)->count(),
            'inactive' => Category::query()->where('is_active', false)->count(),
        ];

        return view('category.index', compact('categories', 'stats'));
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(CategoryStoreRequest $request): RedirectResponse
    {
        $this->categoryService->storeCategory(
            $request->validated()
        );

        return redirect()
            ->route('category.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kategori untuk modal.
     */
    public function show(Category $category): JsonResponse
    {
        return response()->json([
            'message' => 'Detail kategori berhasil diambil.',
            'data' => $category,
        ]);
    }

    /**
     * Memperbarui kategori.
     */
    public function update(
        CategoryUpdateRequest $request,
        Category $category
    ): RedirectResponse {
        $this->categoryService->updateCategory(
            $category->id,
            $request->validated()
        );

        return redirect()
            ->route('category.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

}
