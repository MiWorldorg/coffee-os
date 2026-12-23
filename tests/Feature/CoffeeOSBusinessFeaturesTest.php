<?php

namespace Tests\Feature;

use App\Models\Admin\CoffeeOSSetting;
use App\Models\Admin\Order;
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

    public function test_analytics_rejects_an_unsupported_reporting_range(): void
    {
        $admin = $this->administrator();

        $this->actingAs($admin)
            ->getJson('/admin/coffeeos-analytics?range=all')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('range');
    }
}
