<?php

namespace Tests\Feature;

use App\Models\Admin\CoffeeOSSetting;
use App\Models\Admin\Order;
use App\Models\Admin\Product;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class CoffeeOSBusinessFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function administrator(): User
    {
        $user = new User();
        $user->name = 'CoffeeOS Test Administrator';
        $user->username = 'coffeeos-test-admin';
        $user->phone_number = 'test-' . Str::uuid();
        $user->password = Hash::make('test-password');
        $user->type = 'admin';
        $user->save();

        return $user;
    }

    public function test_analytics_reports_order_and_product_revenue_in_major_currency_units(): void
    {
        $admin = $this->administrator();

        CoffeeOSSetting::create([
            'business_name' => 'Test Café',
            'currency' => 'EUR',
            'timezone' => 'Europe/Berlin',
        ]);

        Order::create([
            'user_id' => $admin->id,
            'status' => 0,
            'total_price' => 1250,
            'items' => [[
                'product_id' => 42,
                'name' => 'Cappuccino',
                'unit_price' => 6.25,
                'quantity' => 2,
                'line_total' => 12.50,
            ]],
        ]);

        $this->actingAs($admin)
            ->getJson('/admin/coffeeos-analytics?range=30d')
            ->assertOk()
            ->assertJsonPath('summary.revenue', 12.5)
            ->assertJsonPath('summary.orders', 1)
            ->assertJsonPath('summary.units_sold', 2)
            ->assertJsonPath('top_products.0.revenue', 12.5)
            ->assertJsonPath('currency', 'EUR');
    }

    public function test_business_settings_can_be_read_and_updated(): void
    {
        $admin = $this->administrator();

        $this->actingAs($admin)
            ->getJson('/admin/coffeeos-settings')
            ->assertOk()
            ->assertJsonPath('data.currency', 'USD');

        $this->putJson('/admin/coffeeos-settings', [
            'business_name' => 'Northstar Coffee',
            'currency' => 'EUR',
            'timezone' => 'Europe/Berlin',
            'receipt_footer' => 'Thank you for visiting.',
        ])
            ->assertOk()
            ->assertJsonPath('data.business_name', 'Northstar Coffee')
            ->assertJsonPath('data.currency', 'EUR')
            ->assertJsonPath('data.timezone', 'Europe/Berlin')
            ->assertJsonPath('data.receipt_footer', 'Thank you for visiting.');
    }

    public function test_first_administrator_can_be_created_with_the_setup_command(): void
    {
        $this->artisan('coffeeos:make-admin', [
            '--name' => 'Setup Administrator',
            '--username' => 'setup-admin',
            '--phone' => '5550001234',
        ])
            ->expectsQuestion('Choose a password (at least 12 characters)', 'coffeeos-test-password')
            ->expectsQuestion('Confirm password', 'coffeeos-test-password')
            ->expectsOutput('Administrator account created. Sign in with the phone number and password you entered.')
            ->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'name' => 'Setup Administrator',
            'username' => 'setup-admin',
            'phone_number' => '5550001234',
            'type' => 'admin',
        ]);

        $user = User::query()->where('phone_number', '5550001234')->firstOrFail();
        $this->assertTrue(Hash::check('coffeeos-test-password', $user->password));
    }

    public function test_pos_checkout_preserves_decimal_prices_and_records_inventory_movement(): void
    {
        $admin = $this->administrator();
        $product = Product::create([
            'name' => 'Flat White',
            'description' => 'Double espresso with milk',
            'price' => 4.75,
            'stock_quantity' => 5,
            'low_stock_threshold' => 2,
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/coffeeos-orders', [
                'items' => [['product_id' => $product->id, 'quantity' => 2]],
            ])
            ->assertCreated()
            ->assertJsonPath('data.total_price', 950)
            ->assertJsonPath('data.items.0.unit_price', 4.75)
            ->assertJsonPath('data.items.0.line_total', 9.5);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'price' => 4.75,
            'stock_quantity' => 3,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'type' => 'sale',
            'quantity_change' => -2,
            'quantity_before' => 5,
            'quantity_after' => 3,
        ]);
    }

    public function test_pos_checkout_rejects_insufficient_stock_without_partial_writes(): void
    {
        $admin = $this->administrator();
        $product = Product::create([
            'name' => 'Espresso',
            'price' => 2.50,
            'stock_quantity' => 1,
            'low_stock_threshold' => 2,
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/coffeeos-orders', [
                'items' => [['product_id' => $product->id, 'quantity' => 2]],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('items');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('stock_movements', 0);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 1,
        ]);
    }

    public function test_inventory_adjustments_record_auditable_stock_movements(): void
    {
        $admin = $this->administrator();
        $product = Product::create([
            'name' => 'Cold Brew',
            'price' => 5.25,
            'stock_quantity' => 2,
            'low_stock_threshold' => 3,
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/coffeeos-inventory/' . $product->id . '/adjust', [
                'type' => 'received',
                'quantity' => 4,
                'reason' => 'Opening stock',
            ])
            ->assertCreated()
            ->assertJsonPath('data.quantity_before', 2)
            ->assertJsonPath('data.quantity_after', 6);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 6,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'received',
            'quantity_change' => 4,
            'quantity_before' => 2,
            'quantity_after' => 6,
            'reason' => 'Opening stock',
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/coffeeos-inventory/' . $product->id . '/adjust', [
                'type' => 'used',
                'quantity' => 7,
                'reason' => 'Invalid overdraw',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 6,
        ]);
        $this->assertDatabaseCount('stock_movements', 1);
    }

    public function test_analytics_rejects_an_unsupported_reporting_range(): void
    {
        $admin = $this->administrator();

        $this->actingAs($admin)
            ->getJson('/admin/coffeeos-analytics?range=all')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('range');
    }
}
