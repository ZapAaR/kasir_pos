<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\DatabaseTestCase;

class SalesCheckoutTest extends DatabaseTestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase()
    {
        $this->configureSqliteFulltextSupport();
    }

    public function test_it_persists_cash_received_and_change_and_shows_them_in_confirmation(): void
    {
        [$user, $product] = $this->createCheckoutContext();
        $data = $this->checkoutData($product, '30000');
        $data['total'] = '1.00';

        $response = $this->actingAs($user)->post(route('sales.store'), $data);

        $response->assertRedirect(route('pos.index'));
        $response->assertSessionHas('sale_confirmation.total', '3000.00');
        $response->assertSessionHas('sale_confirmation.paid_amount', '30000.00');
        $response->assertSessionHas('sale_confirmation.change_amount', '27000.00');
        $this->assertDatabaseHas('payments', [
            'cash_received' => '30000.00',
            'change_amount' => '27000.00',
        ]);

        $this->get(route('pos.index'))
            ->assertOk()
            ->assertSee('Uang diterima Rp 30.000')
            ->assertSee('Kembalian <strong>Rp 27.000</strong>', false);
    }

    public function test_it_persists_zero_change_when_paid_amount_equals_total(): void
    {
        [$user, $product] = $this->createCheckoutContext();

        $this->actingAs($user)
            ->post(route('sales.store'), $this->checkoutData($product, '3000'))
            ->assertRedirect(route('pos.index'));

        $this->assertDatabaseHas('payments', [
            'cash_received' => '3000.00',
            'change_amount' => '0.00',
        ]);
    }

    public function test_it_rejects_underpayment_without_creating_a_sale_or_payment(): void
    {
        [$user, $product] = $this->createCheckoutContext();

        $this->actingAs($user)
            ->post(route('sales.store'), $this->checkoutData($product, '2000'))
            ->assertSessionHasErrors('paid_amount');

        $this->assertDatabaseCount('sales', 0);
        $this->assertDatabaseCount('payments', 0);
        $this->assertSame(5, $product->fresh()->stock);
    }

    /**
     * @return array{0: User, 1: Product}
     */
    private function createCheckoutContext(): array
    {
        $user = User::factory()->create(['role' => 'kasir']);
        $category = Category::create(['name' => 'Makanan']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk checkout',
            'selling_price' => '3000.00',
            'stock' => 5,
            'unit' => 'pcs',
            'is_active' => true,
        ]);

        return [$user, $product];
    }

    /**
     * @return array<string, mixed>
     */
    private function checkoutData(Product $product, string $paidAmount): array
    {
        return [
            'idempotency_key' => (string) Str::uuid(),
            'payment_method' => 'cash',
            'paid_amount' => $paidAmount,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ];
    }
}
