<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    /**
     * Mengambil semua kategori dengan search, filter, dan pagination.
     */
    public function getAllCategories(array $filters = []): Paginator
    {
        $query = Category::query()
            ->select([
                'id',
                'name',
                'description',
                'is_active',
                'created_at',
            ]);

        if (! empty($filters['search'])) {
            $search = trim($filters['search']);
            $search = addcslashes($search, '\\%_');

            $query->where('name', 'like', $search . '%');
        }

        if (
            isset($filters['is_active']) &&
            $filters['is_active'] !== ''
        ) {
            $query->where('is_active', $filters['is_active']);
        }

        return $query
            ->orderBy('name')
            ->simplePaginate(10)
            ->withQueryString();
    }

    /**
     * Menyimpan kategori baru.
     */
    public function storeCategory(array $data): Category
    {
        return DB::transaction(function () use ($data) {
            return Category::create($data);
        });
    }

    /**
     * Menampilkan detail kategori.
     */
    public function getCategoryById(int $id): Category
    {
        return Category::findOrFail($id);
    }

    /**
     * Memperbarui kategori.
     */
    public function updateCategory(int $id, array $data): Category
    {
        return DB::transaction(function () use ($id, $data) {
            $category = Category::findOrFail($id);

            $category->update($data);

            return $category->refresh();
        });
    }

}
