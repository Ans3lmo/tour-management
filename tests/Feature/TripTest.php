<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TripTest extends TestCase
{
    use RefreshDatabase;

    private array $tripData;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create([
            'must_change_password' => false,
        ]);

        $this->actingAs($user);

        $vehicle = Vehicle::create([
            'plate' => 'ABC1D23',
            'brand' => 'Mercedes-Benz',
            'model' => 'Sprinter',
            'capacity' => 20,
        ]);

        $driver = Driver::create([
            'name' => 'Motorista Teste',
            'cpf' => '12345678901',
            'license_number' => '98765432101',
            'phone' => '53999999999',
        ]);

        $this->tripData = [
            'origin' => 'Pelotas',
            'destination' => 'Porto Alegre',
            'departure_at' => '2027-01-10T08:00',
            'arrival_at' => '2027-01-10T12:00',
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
        ];
    }

    public function test_admin_can_create_trip(): void
    {
        $this->post(route('trips.store'), $this->tripData)
            ->assertRedirect(route('trips.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('trips', [
            'origin' => 'Pelotas',
            'destination' => 'Porto Alegre',
        ]);
    }

    public function test_overlapping_trip_is_rejected(): void
    {
        Trip::create($this->tripData);

        $conflictingTrip = array_merge($this->tripData, [
            'departure_at' => '2027-01-10T10:00',
            'arrival_at' => '2027-01-10T14:00',
        ]);

        $this->post(route('trips.store'), $conflictingTrip)
            ->assertSessionHasErrors('availability');

        $this->assertDatabaseCount('trips', 1);
    }

    public function test_arrival_must_be_after_departure(): void
    {
        $invalidTrip = array_merge($this->tripData, [
            'arrival_at' => '2027-01-10T07:00',
        ]);

        $this->post(route('trips.store'), $invalidTrip)
            ->assertSessionHasErrors('arrival_at');

        $this->assertDatabaseCount('trips', 0);
    }

    public function test_api_returns_trips_as_json(): void
    {
        Trip::create($this->tripData);

        $this->getJson(route('api.trips.index'))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'origin' => 'Pelotas',
                'destination' => 'Porto Alegre',
            ]);
    }
}
