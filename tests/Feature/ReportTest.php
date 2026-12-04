<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\DatabaseTestCase;

class ReportTest extends DatabaseTestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase()
    {
        $this->configureSqliteFulltextSupport();
    }

    public function test_sales_report_counts_only_completed_sales_and_calculates_gross_profit(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Makanan']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Nasi Goreng',
            'cost_price' => '6000',
            'selling_price' => '10000',
            'stock' => 10,
            'unit' => 'pcs',
            'is_active' => true,
        ]);

        $completed = $this->createSale($admin, 'completed', '2026-12-04 10:00:00', '20000');
        SaleDetail::create([
            'sale_id' => $completed->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_unit' => $product->unit,
            'selling_price' => '10000',
            'quantity' => 2,
            'subtotal' => '20000',
        ]);
        Payment::create([
            'sale_id' => $completed->id,
            'method' => 'cash',
            'amount' => '20000',
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $cancelled = $this->createSale($admin, 'cancelled', '2026-12-04 11:00:00', '50000');
        Payment::create([
            'sale_id' => $cancelled->id,
            'method' => 'qris',
            'amount' => '50000',
            'status' => 'cancelled',
        ]);

        $this->actingAs($admin)
            ->get(route('reports.sales', [
                'date_from' => '2026-12-04',
                'date_to' => '2026-12-04',
            ]))
            ->assertOk()
            ->assertSee('Rp 20.000')
            ->assertSee('Rp 8.000')
            ->assertSee('Nasi Goreng')
            ->assertDontSee('Rp 50.000');
    }

    public function test_finance_report_separates_revenue_and_expenses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $completed = $this->createSale($admin, 'completed', '2026-12-04 10:00:00', '30000');
        Payment::create([
            'sale_id' => $completed->id,
            'method' => 'cash',
            'amount' => '30000',
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $expenseCategory = ExpenseCategory::query()->firstOrCreate(['name' => 'Operasional']);
        Expense::create([
            'expense_category_id' => $expenseCategory->id,
            'user_id' => $admin->id,
            'amount' => '7500',
            'expense_date' => '2026-12-04',
            'description' => 'Listrik',
        ]);

        $this->actingAs($admin)
            ->get(route('reports.finance', [
                'date_from' => '2026-12-04',
                'date_to' => '2026-12-04',
            ]))
            ->assertOk()
            ->assertSee('Rp 30.000')
            ->assertSee('Rp 7.500')
            ->assertSee('Operasional');
    }

    private function createSale(User $user, string $status, string $soldAt, string $total): Sale
    {
        return Sale::create([
            'invoice_number' => 'INV-' . Str::upper(Str::random(8)),
            'idempotency_key' => (string) Str::uuid(),
            'user_id' => $user->id,
            'subtotal' => $total,
            'total' => $total,
            'status' => $status,
            'sold_at' => $soldAt,
        ]);
    }
}
