<?php

namespace Tests\Feature;

use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleShareTest extends TestCase
{
    use RefreshDatabase;

    public function test_listing_shares_its_canonical_url_and_cover_photo(): void
    {
        $vehicle = Vehicle::factory()->create([
            'status' => VehicleStatus::Available,
            'published_at' => now()->subDay(),
        ]);
        VehicleImage::factory()->for($vehicle)->create(['path' => 'vehicles/first.webp', 'is_cover' => false]);
        $cover = VehicleImage::factory()->for($vehicle)->create([
            'path' => 'vehicles/cover.webp',
            'disk' => 'public',
            'variants' => ['detail' => 'vehicles/cover-detail.webp'],
        ]);
        $url = route('inventory.show', $vehicle);
        $title = trim($vehicle->year.' '.$vehicle->brand->name.' '.$vehicle->model);

        $this->get($url.'?source=campaign')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.e($url).'">', false)
            ->assertSee('<meta property="og:url" content="'.e($url).'">', false)
            ->assertSee('<meta property="og:image" content="'.e(url($cover->url('detail'))).'">', false)
            ->assertSee('https://wa.me/?text='.rawurlencode($title."\n".$url));
    }

    public function test_sold_listing_uses_the_logo_when_it_has_no_photo(): void
    {
        $vehicle = Vehicle::factory()->create([
            'status' => VehicleStatus::Sold,
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('inventory.show', $vehicle))
            ->assertOk()
            ->assertSee('Share on WhatsApp')
            ->assertSee('<meta property="og:image" content="'.e(asset('assets/img/konastone-logo.png')).'">', false);
    }
}
