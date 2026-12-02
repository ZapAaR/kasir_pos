<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ProductService
{
    /**
     * Mengambil produk dengan pencarian, filter, dan pagination.
     */
    public function getAllProducts(array $filters = []): Paginator
    {
        $query = Product::query()
            ->with('category')
            ->select('products.*');

        // Pencarian nama dan deskripsi produk
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);

            $searchTerms = preg_split('/\s+/', $search);

            $searchTerms = array_filter(
                $searchTerms,
                fn($term) => mb_strlen($term) >= 3
            );

            if (!empty($searchTerms)) {
                $searchQuery = collect($searchTerms)
                    ->map(fn($term) => '+' . $term . '*')
                    ->implode(' ');

                $query->whereFullText(
                    ['name', 'description'],
                    $searchQuery,
                    ['mode' => 'boolean']
                );
            }
        }

        // Filter kategori
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Filter status aktif/nonaktif
        if (
            isset($filters['is_active']) &&
            $filters['is_active'] !== ''
        ) {
            $query->where('is_active', $filters['is_active']);
        }

        if (($filters['stock_status'] ?? null) === 'low_stock') {
            $query->where('stock', '>', 0)
                ->whereColumn('stock', '<=', 'minimum_stock');
        } elseif (($filters['stock_status'] ?? null) === 'out_of_stock') {
            $query->where('stock', 0);
        }

        return $query
            ->orderBy('name')
            ->simplePaginate(10)
            ->withQueryString();
    }

    /**
     * Mengambil detail produk.
     */
    public function getProductById(int $id): Product
    {
        return Product::with('category')->findOrFail($id);
    }

    /**
     * Menambahkan produk baru.
     *
     * Stok awal disimpan dari form produk.
     */
    public function storeProduct(array $data): Product
    {
        $photo = $data['photo'] ?? null;

        unset($data['photo']);

        $photoPath = $photo
            ? $this->uploadPhoto($photo)
            : null;

        try {
            return DB::transaction(function () use ($data, $photoPath) {
                return Product::create([
                    ...$data,
                    'photo' => $photoPath,
                ]);
            });
        } catch (\Throwable $e) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $e;
        }
    }

    /**
     * Memperbarui produk.
     */
    public function updateProduct(int $id, array $data): Product
    {
        $product = Product::findOrFail($id);

        $photo = $data['photo'] ?? null;

        unset($data['photo']);

        $oldPhoto = $product->photo;
        $newPhoto = $photo
            ? $this->uploadPhoto($photo)
            : null;

        try {
            $updatedProduct = DB::transaction(function () use (
                $product,
                $data,
                $newPhoto
            ) {
                if ($newPhoto) {
                    $data['photo'] = $newPhoto;
                }

                $product->update($data);

                return $product->refresh()->load('category');
            });

            // Hapus foto lama setelah database berhasil diperbarui
            if ($newPhoto && $oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }

            return $updatedProduct;
        } catch (\Throwable $e) {
            // Bersihkan foto baru jika update gagal
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $e;
        }
    }

    public function deleteProduct(int $id): void
    {
        $product = Product::findOrFail($id);
        $photo = $product->photo;

        DB::transaction(function () use ($product) {
            $product->delete();
        });

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }
    }

    /**
     * Upload dan konversi gambar ke WebP.
     */
    private function uploadPhoto(UploadedFile $photo): string
    {
        $fileName = Str::uuid() . '.webp';

        $path = 'products/' . $fileName;

        $image = Image::read($photo)
            ->scaleDown(width: 1200, height: 1200)
            ->toWebp(quality: 80);

        Storage::disk('public')->put($path, (string) $image);

        return $path;
    }

    /**
     * Mengambil produk yang boleh dijual.
     *
     * Panggil method ini di dalam DB::transaction()
     * saat membuat transaksi penjualan.
     */
    public function getSellableProductForUpdate(int $id): Product
    {
        $product = Product::query()
            ->where('is_active', true)
            ->lockForUpdate()
            ->find($id);

        if (!$product) {
            throw ValidationException::withMessages([
                'product' => 'Produk tidak ditemukan atau sudah tidak aktif.',
            ]);
        }

        if ($product->stock <= 0) {
            throw ValidationException::withMessages([
                'product' => "Stok produk {$product->name} sudah habis.",
            ]);
        }

        return $product;
    }
}
