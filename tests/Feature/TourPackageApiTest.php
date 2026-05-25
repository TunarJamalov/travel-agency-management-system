<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\TourPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TourPackageApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_active_tour_packages(): void
    {
        $destination = Destination::create([
            'name' => 'Test Destination',
            'country' => 'Turkey',
            'city' => 'Istanbul',
        ]);

        TourPackage::create([
            'destination_id' => $destination->id,
            'title' => 'Test Package',
            'price' => 500,
            'duration_days' => 4,
            'available_seats' => 10,
            'is_active' => true,
        ]);

        $this->getJson('/api/packages')
            ->assertOk()
            ->assertJsonFragment([
                'title' => 'Test Package',
            ]);
    }
}
