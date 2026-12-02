<?php

namespace Tests\Feature;

use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use App\Models\VehicleFeature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_vehicle_detail_keeps_working_actions_without_empty_sections(): void
    {
        $vehicle = Vehicle::factory()->create([
            'status' => VehicleStatus::Available,
            'published_at' => now()->subDay(),
            'price' => 1500000,
            'previous_price' => 1600000,
            'description' => null,
            'location' => null,
        ]);

        $this->get(route('inventory.show', $vehicle))
            ->assertOk()
            ->assertSee('Price reduction: KSh 100,000')
            ->assertSee(config('dealership.contact.whatsapp_url'))
            ->assertSee('tel:'.config('dealership.contact.phone_formatted'))
            ->assertSee('Share on WhatsApp')
            ->assertSee('Car Loan Calculator')
            ->assertDontSee('Make An Offer Price')
            ->assertDontSee('Schedule Test Drive')
            ->assertDontSee('data-slider-next="#relatedSlider1"', false)
            ->assertDontSee('>Description<', false)
            ->assertDontSee('>Vehicle Features<', false)
            ->assertDontSee('sing-invent-map-wrap', false)
            ->assertDontSee('>Compare<', false)
            ->assertDontSee('>Save<', false)
            ->assertDontSee('sing-invent-video-wrap');
    }

    public function test_vehicle_detail_shows_supplied_content_and_related_listings(): void
    {
        $vehicle = Vehicle::factory()->create([
            'status' => VehicleStatus::Available,
            'published_at' => now()->subDay(),
            'description' => 'Recently serviced.',
            'location' => 'Mombasa showroom',
        ]);
        VehicleFeature::factory()->for($vehicle)->create(['name' => 'Parking sensors']);
        $related = Vehicle::factory()->for($vehicle->brand)->create([
            'status' => VehicleStatus::Available,
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('inventory.show', $vehicle))
            ->assertOk()
            ->assertSee('Recently serviced.')
            ->assertSee('Mombasa showroom')
            ->assertSee('Parking sensors')
            ->assertSee('Related Inventory')
            ->assertSee(route('inventory.show', $related));
    }
}
