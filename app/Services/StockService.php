<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    /**
     * Menambahkan stok produk.
     */
    public function stockIn(
        int $productId,
        int $quantity,
        ?string $description = null
    ): StockMovement {
        $this->validatePositiveQuantity($quantity);

        return DB::transaction(function () use (
            $productId,
            $quantity,
            $description
        ) {
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($productId);

            $stockBefore = $product->stock;
            $stockAfter = $stockBefore + $quantity;

            $product->update([
                'stock' => $stockAfter,
            ]);

            return $this->createMovement(
                product: $product,
                type: 'in',
                quantity: $quantity,
                stockBefore: $stockBefore,
                stockAfter: $stockAfter,
                description: $description
            );
        });
    }

    /**
     * Mengurangi stok produk.
     */
    public function stockOut(
        int $productId,
        int $quantity,
        ?string $description = null
    ): StockMovement {
        $this->validatePositiveQuantity($quantity);

        return DB::transaction(function () use (
            $productId,
            $quantity,
            $description
        ) {
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($productId);

            $stockBefore = $product->stock;

            if ($stockBefore < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} tidak mencukupi.",
                ]);
            }

            $stockAfter = $stockBefore - $quantity;

            $product->update([
                'stock' => $stockAfter,
            ]);

            return $this->createMovement(
                product: $product,
                type: 'out',
                quantity: $quantity,
                stockBefore: $stockBefore,
                stockAfter: $stockAfter,
                description: $description
            );
        });
    }

    /**
     * Menyesuaikan stok dengan jumlah stok fisik.
     */
    public function adjustStock(
        int $productId,
        int $newStock,
        ?string $description = null
    ): StockMovement {
        if ($newStock < 0) {
            throw ValidationException::withMessages([
                'stock' => 'Stok tidak boleh kurang dari 0.',
            ]);
        }

        return DB::transaction(function () use (
            $productId,
            $newStock,
            $description
        ) {
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($productId);

            $stockBefore = $product->stock;

            if ($stockBefore === $newStock) {
                throw ValidationException::withMessages([
                    'stock' => 'Stok baru sama dengan stok saat ini.',
                ]);
            }

            $quantity = abs($newStock - $stockBefore);

            $product->update([
                'stock' => $newStock,
            ]);

            return $this->createMovement(
                product: $product,
                type: 'adjustment',
                quantity: $quantity,
                stockBefore: $stockBefore,
                stockAfter: $newStock,
                description: $description
            );
        });
    }

    /**
     * Membuat catatan pergerakan stok.
     */
    private function createMovement(
        Product $product,
        string $type,
        int $quantity,
        int $stockBefore,
        int $stockAfter,
        ?string $description
    ): StockMovement {
        return StockMovement::create([
            'product_id' => $product->id,
            'type' => $type,
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'description' => $description,
            'user_id' => Auth::id(),
        ]);
    }

    /**
     * Memastikan jumlah perubahan stok lebih dari 0.
     */
    private function validatePositiveQuantity(int $quantity): void
    {
        if ($quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah stok harus lebih dari 0.',
            ]);
        }
    }
}
