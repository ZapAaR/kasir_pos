<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\DatabaseTestCase;

class SalesCancellationTest extends DatabaseTestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase()
    {
        $this->configureSqliteFulltextSupport();
    }

    public function test_cashier_can_only_see_their_own_history_and_details(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        $otherCashier = User::factory()->create(['role' => 'kasir']);
        $this->createSale($cashier, 'INV-OWN-0001', 'Produk milik sendiri');
        $this->createSale($otherCashier, 'INV-OTHER-0001', 'Produk milik kasir lain');

        $this->actingAs($cashier)
            ->get(route('history.index'))
            ->assertOk()
            ->assertSee('INV-OWN-0001')
            ->assertSee('Produk milik sendiri')
            ->assertDontSee('INV-OTHER-0001')
            ->assertDontSee('Produk milik kasir lain')
            ->assertSee('>1</p>', false);
    }

    public function test_admin_can_see_all_history_and_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create(['role' => 'kasir']);
        $this->createSale($cashier, 'INV-CASHIER-0001', 'Produk kasir');
        $this->createSale($admin, 'INV-ADMIN-0001', 'Produk admin');

        $this->actingAs($admin)
            ->get(route('history.index'))
            ->assertOk()
            ->assertSee('INV-CASHIER-0001')
            ->assertSee('INV-ADMIN-0001')
            ->assertSee('Produk kasir')
            ->assertSee('Produk admin');
    }

    public function test_admin_cancellation_records_audit_and_restores_stock_only_once(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create(['role' => 'kasir']);
        [$sale, $product] = $this->createSale($cashier, 'INV-CANCEL-0001', 'Produk batal');

        $this->actingAs($admin)
            ->patch(route('history.cancel', $sale), ['reason' => 'Transaksi salah input'])
            ->assertRedirect(route('history.index'))
            ->assertSessionHas('success');

        $sale->refresh();
        $this->assertSame('cancelled', $sale->status);
        $this->assertSame($admin->id, $sale->cancelled_by);
        $this->assertNotNull($sale->cancelled_at);
        $this->assertSame('Transaksi salah input', $sale->cancellation_reason);
        $this->assertSame(5, $product->fresh()->stock);
        $this->assertDatabaseHas('payments', [
            'sale_id' => $sale->id,
            'status' => 'cancelled',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'sale_cancel',
            'quantity' => 2,
            'stock_before' => 3,
            'stock_after' => 5,
            'reference_type' => Sale::class,
            'reference_id' => $sale->id,
            'user_id' => $admin->id,
        ]);

        $movementCount = StockMovement::query()
            ->where('reference_type', Sale::class)
            ->where('reference_id', $sale->id)
            ->count();

        $this->actingAs($admin)
            ->patch(route('history.cancel', $sale), ['reason' => 'Permintaan ulang'])
            ->assertRedirect(route('history.index'));

        $this->assertSame(5, $product->fresh()->stock);
        $this->assertSame(
            $movementCount,
            StockMovement::query()
                ->where('reference_type', Sale::class)
                ->where('reference_id', $sale->id)
                ->count()
        );
    }

    public function test_cashier_cannot_cancel_a_sale(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir']);
        [$sale, $product] = $this->createSale($cashier, 'INV-FORBIDDEN-0001', 'Produk aman');

        $this->actingAs($cashier)
            ->patch(route('history.cancel', $sale), ['reason' => 'Tidak berwenang'])
            ->assertForbidden();

        $this->assertSame('completed', $sale->fresh()->status);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertDatabaseMissing('stock_movements', [
            'type' => 'sale_cancel',
            'reference_id' => $sale->id,
        ]);
    }

    public function test_stock_failure_rolls_back_the_entire_cancellation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $cashier = User::factory()->create(['role' => 'kasir']);
        [$sale, $firstProduct] = $this->createSale($cashier, 'INV-ROLLBACK-0001', 'Produk dapat kembali');
        $category = Category::create(['name' => 'Kategori stok penuh']);
        $fullStockProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk stok penuh',
            'selling_price' => '3000.00',
            'stock' => 4294967295,
            'unit' => 'pcs',
            'is_active' => true,
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $fullStockProduct->id,
            'product_name' => 'Produk stok penuh',
            'product_unit' => 'pcs',
            'selling_price' => '3000.00',
            'quantity' => 1,
            'subtotal' => '3000.00',
        ]);
        $sale->update(['subtotal' => '9000.00', 'total' => '9000.00']);

        $this->actingAs($admin)
            ->patch(route('history.cancel', $sale), ['reason' => 'Uji rollback'])
            ->assertSessionHasErrors('sale');

        $this->assertSame('completed', $sale->fresh()->status);
        $this->assertNull($sale->fresh()->cancelled_at);
        $this->assertSame(3, $firstProduct->fresh()->stock);
        $this->assertSame(4294967295, $fullStockProduct->fresh()->stock);
        $this->assertDatabaseHas('payments', [
            'sale_id' => $sale->id,
            'status' => 'paid',
        ]);
        $this->assertDatabaseMissing('stock_movements', [
            'type' => 'sale_cancel',
            'reference_id' => $sale->id,
        ]);
    }

    /**
     * @return array{0: Sale, 1: Product}
     */
    private function createSale(User $cashier, string $invoice, string $productName): array
    {
        $category = Category::create(['name' => 'Kategori ' . $invoice]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => $productName,
            'selling_price' => '3000.00',
            'stock' => 3,
            'unit' => 'pcs',
            'is_active' => true,
        ]);
        $sale = Sale::create([
            'invoice_number' => $invoice,
            'idempotency_key' => (string) Str::uuid(),
            'user_id' => $cashier->id,
            'subtotal' => '6000.00',
            'total' => '6000.00',
            'status' => 'completed',
            'sold_at' => now(),
        ]);

        SaleDetail::create([
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'product_name' => $productName,
            'product_unit' => 'pcs',
            'selling_price' => '3000.00',
            'quantity' => 2,
            'subtotal' => '6000.00',
        ]);

        Payment::create([
            'sale_id' => $sale->id,
            'method' => 'cash',
            'amount' => '6000.00',
            'cash_received' => '10000.00',
            'change_amount' => '4000.00',
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        StockMovement::create([
            'product_id' => $product->id,
            'type' => 'sale',
            'quantity' => 2,
            'stock_before' => 5,
            'stock_after' => 3,
            'description' => 'Penjualan ' . $invoice,
            'reference_type' => Sale::class,
            'reference_id' => $sale->id,
            'user_id' => $cashier->id,
        ]);

        return [$sale, $product];
    }
}
