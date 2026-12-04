<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockMovement;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SalesService
{
    private const MAX_AMOUNT_MINOR_UNITS = 999999999999;
    private const MAX_STOCK = 4294967295;

    public function store(array $data): Sale
    {
        $idempotencyKey = $data['idempotency_key'];
        $existingSale = Sale::where('idempotency_key', $idempotencyKey)->first();

        if ($existingSale) {
            return $existingSale->loadMissing(['user', 'details.product', 'payment']);
        }

        try {
            return DB::transaction(function () use ($data, $idempotencyKey) {
                $existingSale = Sale::where('idempotency_key', $idempotencyKey)->first();

                if ($existingSale) {
                    return $existingSale->loadMissing(['user', 'details.product', 'payment']);
                }

                if (($data['payment_method'] ?? null) !== 'cash') {
                    throw ValidationException::withMessages([
                        'payment_method' => 'PHASE 8 hanya mendukung pembayaran tunai.',
                    ]);
                }

                $items = collect($data['items'] ?? []);

                if ($items->isEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => 'Keranjang belanja masih kosong.',
                    ]);
                }

                $productIds = $items
                    ->pluck('product_id')
                    ->map(fn($id) => (int) $id)
                    ->unique()
                    ->sort()
                    ->values();

                $products = Product::query()
                    ->whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $subtotal = 0;
                $saleItems = [];

                foreach ($items as $item) {
                    $product = $products->get((int) $item['product_id']);

                    if (!$product || !$product->is_active) {
                        throw ValidationException::withMessages([
                            'items' => 'Produk tidak tersedia.',
                        ]);
                    }

                    $quantity = (int) $item['quantity'];

                    if ($quantity < 1 || $product->stock < $quantity) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$product->name} tidak mencukupi.",
                        ]);
                    }

                    $price = $this->toMinorUnits($product->selling_price, 'items');

                    if ($price > intdiv(self::MAX_AMOUNT_MINOR_UNITS, $quantity)) {
                        throw ValidationException::withMessages([
                            'items' => 'Subtotal produk melebihi batas transaksi.',
                        ]);
                    }

                    $itemSubtotal = $price * $quantity;

                    if ($itemSubtotal > self::MAX_AMOUNT_MINOR_UNITS - $subtotal) {
                        throw ValidationException::withMessages([
                            'items' => 'Total transaksi melebihi batas nominal.',
                        ]);
                    }

                    $subtotal += $itemSubtotal;
                    $saleItems[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'price' => $price,
                        'subtotal' => $itemSubtotal,
                    ];
                }

                $total = $subtotal;
                $paidAmount = $this->toMinorUnits($data['paid_amount'], 'paid_amount');

                if ($paidAmount < $total) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Uang pembayaran tidak mencukupi.',
                    ]);
                }

                $changeAmount = $paidAmount - $total;
                $userId = Auth::id();

                $sale = Sale::create([
                    'invoice_number' => $this->generateInvoiceNumber(),
                    'idempotency_key' => $idempotencyKey,
                    'user_id' => $userId,
                    'subtotal' => $this->fromMinorUnits($subtotal),
                    'total' => $this->fromMinorUnits($total),
                    'status' => 'completed',
                    'notes' => $data['notes'] ?? null,
                    'sold_at' => now(),
                ]);

                Payment::create([
                    'sale_id' => $sale->id,
                    'method' => 'cash',
                    'amount' => $this->fromMinorUnits($total),
                    'cash_received' => $this->fromMinorUnits($paidAmount),
                    'change_amount' => $this->fromMinorUnits($changeAmount),
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);

                foreach ($saleItems as $item) {
                    $product = $item['product'];
                    $stockBefore = (int) $product->stock;
                    $stockAfter = $stockBefore - $item['quantity'];

                    SaleDetail::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_unit' => $product->unit,
                        'selling_price' => $this->fromMinorUnits($item['price']),
                        'quantity' => $item['quantity'],
                        'subtotal' => $this->fromMinorUnits($item['subtotal']),
                    ]);

                    $stockUpdated = Product::query()
                        ->whereKey($product->id)
                        ->where('is_active', true)
                        ->where('stock', '>=', $item['quantity'])
                        ->decrement('stock', $item['quantity']);

                    if ($stockUpdated !== 1) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$product->name} berubah atau tidak lagi mencukupi.",
                        ]);
                    }

                    StockMovement::create([
                        'product_id' => $product->id,
                        'type' => 'sale',
                        'quantity' => $item['quantity'],
                        'stock_before' => $stockBefore,
                        'stock_after' => $stockAfter,
                        'description' => 'Penjualan ' . $sale->invoice_number,
                        'reference_type' => Sale::class,
                        'reference_id' => $sale->id,
                        'user_id' => $userId,
                    ]);
                }

                return $sale->load(['user', 'details.product', 'payment']);
            }, 3);
        } catch (QueryException $exception) {
            $existingSale = Sale::where('idempotency_key', $idempotencyKey)->first();

            if ($existingSale) {
                return $existingSale->loadMissing(['user', 'details.product', 'payment']);
            }

            throw $exception;
        }
    }

    public function cancel(Sale $sale, string $reason): Sale
    {
        $userId = Auth::id();

        if ($userId === null) {
            throw new AuthorizationException();
        }

        return DB::transaction(function () use ($sale, $reason, $userId) {
            $lockedSale = Sale::query()
                ->whereKey($sale->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSale->status === 'cancelled') {
                return $lockedSale->loadMissing(['user', 'canceller', 'details.product', 'payment']);
            }

            if ($lockedSale->status !== 'completed') {
                throw ValidationException::withMessages([
                    'sale' => 'Hanya transaksi selesai yang dapat dibatalkan.',
                ]);
            }

            $cancelledAt = now();
            $updated = Sale::query()
                ->whereKey($lockedSale->getKey())
                ->where('status', 'completed')
                ->update([
                    'status' => 'cancelled',
                    'cancelled_by' => $userId,
                    'cancelled_at' => $cancelledAt,
                    'cancellation_reason' => $reason,
                    'updated_at' => $cancelledAt,
                ]);

            if ($updated !== 1) {
                $lockedSale->refresh();

                if ($lockedSale->status === 'cancelled') {
                    return $lockedSale->loadMissing(['user', 'canceller', 'details.product', 'payment']);
                }

                throw ValidationException::withMessages([
                    'sale' => 'Status transaksi berubah; muat ulang halaman dan coba kembali.',
                ]);
            }

            $details = SaleDetail::query()
                ->where('sale_id', $lockedSale->id)
                ->get();

            if ($details->isEmpty()) {
                throw ValidationException::withMessages([
                    'sale' => 'Detail transaksi tidak ditemukan; pembatalan tidak dapat diproses.',
                ]);
            }

            $productIds = $details
                ->pluck('product_id')
                ->unique()
                ->sort()
                ->values();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $productIds->count()) {
                throw ValidationException::withMessages([
                    'sale' => 'Produk transaksi tidak ditemukan; pembatalan tidak dapat diproses.',
                ]);
            }

            foreach ($details as $detail) {
                $product = $products->get((int) $detail->product_id);
                $stockBefore = (int) $product->stock;
                $quantity = (int) $detail->quantity;

                if ($stockBefore > self::MAX_STOCK - $quantity) {
                    throw ValidationException::withMessages([
                        'sale' => "Stok {$product->name} melebihi batas setelah pembatalan.",
                    ]);
                }

                $stockUpdated = Product::query()
                    ->whereKey($product->id)
                    ->increment('stock', $quantity);

                if ($stockUpdated !== 1) {
                    throw ValidationException::withMessages([
                        'sale' => "Stok {$product->name} gagal dikembalikan.",
                    ]);
                }

                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'sale_cancel',
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockBefore + $quantity,
                    'description' => 'Pembatalan transaksi ' . $lockedSale->invoice_number,
                    'reference_type' => Sale::class,
                    'reference_id' => $lockedSale->id,
                    'user_id' => $userId,
                ]);
            }

            Payment::query()
                ->where('sale_id', $lockedSale->id)
                ->where('status', 'paid')
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => $cancelledAt,
                ]);

            return $lockedSale->refresh()
                ->load(['user', 'canceller', 'details.product', 'payment']);
        }, 3);
    }

    private function toMinorUnits(mixed $value, string $field): int
    {
        $amount = (string) $value;

        if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $amount)) {
            throw ValidationException::withMessages([
                $field => 'Nominal harus berupa angka dengan maksimal dua angka desimal.',
            ]);
        }

        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        $minorUnits = ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');

        if ($minorUnits > self::MAX_AMOUNT_MINOR_UNITS) {
            throw ValidationException::withMessages([
                $field => 'Nominal melebihi batas transaksi.',
            ]);
        }

        return $minorUnits;
    }

    private function fromMinorUnits(int $amount): string
    {
        return intdiv($amount, 100) . '.'
            . str_pad((string) ($amount % 100), 2, '0', STR_PAD_LEFT);
    }

    private function generateInvoiceNumber(): string
    {
        return 'INV-' . now()->format('Ymd') . '-'
            . Str::upper(Str::random(8));
    }
}
