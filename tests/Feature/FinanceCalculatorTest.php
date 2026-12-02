<?php

namespace Tests\Feature;

use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_general_calculator_is_available_on_both_public_pages(): void
    {
        foreach (['home', 'finance.calculator'] as $page) {
            $response = $this->get(route($page))
                ->assertOk()
                ->assertSee('Vehicle price (KES)')
                ->assertSee('Calculate payment')
                ->assertSee(config('dealership.contact.whatsapp_url'));

            self::assertMatchesRegularExpression('/<form class="quote-form" data-finance-calculator>/', $response->getContent());
        }
    }

    public function test_vehicle_calculator_uses_the_listing_price_and_quote_context_until_sold(): void
    {
        $vehicle = Vehicle::factory()->create([
            'price' => 1500000,
            'currency' => 'KES',
            'status' => VehicleStatus::Available,
            'published_at' => now()->subDay(),
        ]);

        $url = route('inventory.show', $vehicle);

        $response = $this->get($url)->assertOk()
            ->assertSee(rawurlencode(' Vehicle: '));

        self::assertMatchesRegularExpression('/id="finance-price"[^>]*value="1500000(?:\.00)?"/', $response->getContent());

        $vehicle->update(['status' => VehicleStatus::Sold]);

        $response = $this->get($url)->assertOk()
            ->assertDontSee(rawurlencode(' Vehicle: '));

        self::assertMatchesRegularExpression('/id="finance-price"[^>]*value=""/', $response->getContent());
    }
}
