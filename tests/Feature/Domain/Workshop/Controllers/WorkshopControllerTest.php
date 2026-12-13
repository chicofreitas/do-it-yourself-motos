<?php

use App\Domain\Geography\Models\City;
use App\Domain\Workshop\Models\Workshop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function () {
    Sanctum::actingAs(User::factory()->create());
});

function workshopPayload(City $city, array $overrides = []): array
{
    return array_merge([
        'name' => 'Northside Motors',
        'slug' => 'northside-motors',
        'document' => '12345678901',
        'email' => 'contact@northside.example',
        'phone' => '+1-555-0101',
        'zip_code' => '12345',
        'street' => 'Main Street',
        'number' => '10',
        'complement' => 'Suite 2',
        'neighborhood' => 'Northside',
        'city_id' => $city->id,
        'description' => null,
        'logo_path' => 'workshops/northside/logo.png',
        'is_active' => true,
    ], $overrides);
}

describe('workshops API', function () {
    it('lists workshops in name order and omits soft-deleted workshops', function () {
        $city = City::create(['name' => 'Londrina']);
        Workshop::create(workshopPayload($city, ['name' => 'Zulu Garage', 'slug' => 'zulu-garage']));
        Workshop::create(workshopPayload($city, ['name' => 'Alpha Garage', 'slug' => 'alpha-garage']));
        $deletedWorkshop = Workshop::create(workshopPayload($city, ['name' => 'Closed Garage', 'slug' => 'closed-garage']));
        $deletedWorkshop->delete();

        $this->getJson('/api/v1/admin/workshops')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.name', 'Alpha Garage')
            ->assertJsonPath('1.name', 'Zulu Garage');
    });

    it('creates a workshop with a UUID and persists its attributes', function () {
        $city = City::create(['name' => 'Londrina']);

        $response = $this->postJson('/api/v1/admin/workshops', workshopPayload($city));

        $response->assertCreated()
            ->assertJsonPath('name', 'Northside Motors')
            ->assertJsonPath('is_active', true);

        $workshop = Workshop::query()->where('slug', 'northside-motors')->firstOrFail();
        $this->assertModelExists($workshop);
        expect($workshop->id)->toBeUuid();
    });

    it('returns validation errors when required workshop data is missing', function () {
        $this->postJson('/api/v1/admin/workshops', [])
            ->assertInvalid([
                'name',
                'slug',
                'document',
                'email',
                'complement',
                'city_id',
                'logo_path',
                'is_active',
            ]);

        $this->assertDatabaseCount('workshops', 0);
    });

    it('rejects a city that does not exist', function () {
        $city = City::create(['name' => 'Londrina']);
        $payload = workshopPayload($city, ['city_id' => 9999]);

        $this->postJson('/api/v1/admin/workshops', $payload)
            ->assertInvalid(['city_id']);

        $this->assertDatabaseCount('workshops', 0);
    });

    it('shows a workshop by its UUID', function () {
        $city = City::create(['name' => 'Londrina']);
        $workshop = Workshop::create(workshopPayload($city));

        $this->getJson("/api/v1/admin/workshops/{$workshop->id}")
            ->assertOk()
            ->assertJsonPath('id', $workshop->id)
            ->assertJsonPath('name', 'Northside Motors');
    });

    it('updates a workshop without treating its existing slug as a duplicate', function () {
        $city = City::create(['name' => 'Londrina']);
        $workshop = Workshop::create(workshopPayload($city));

        $this->patchJson("/api/v1/admin/workshops/{$workshop->id}", [
            'name' => 'Northside Motorcycle Workshop',
            'slug' => 'northside-motors',
        ])
            ->assertOk()
            ->assertJsonPath('name', 'Northside Motorcycle Workshop');

        expect($workshop->refresh()->name)->toBe('Northside Motorcycle Workshop');
    });

    it('rejects a slug already used by another workshop', function () {
        $city = City::create(['name' => 'Londrina']);
        Workshop::create(workshopPayload($city));
        $otherWorkshop = Workshop::create(workshopPayload($city, [
            'name' => 'Southside Motors',
            'slug' => 'southside-motors',
        ]));

        $this->patchJson("/api/v1/admin/workshops/{$otherWorkshop->id}", [
            'slug' => 'northside-motors',
        ])->assertInvalid(['slug']);

        expect($otherWorkshop->refresh()->slug)->toBe('southside-motors');
    });

    it('soft-deletes a workshop and no longer resolves it by UUID', function () {
        $city = City::create(['name' => 'Londrina']);
        $workshop = Workshop::create(workshopPayload($city));

        $this->deleteJson("/api/v1/admin/workshops/{$workshop->id}")
            ->assertNoContent();

        $this->assertSoftDeleted('workshops', ['id' => $workshop->id]);
        $this->getJson("/api/v1/admin/workshops/{$workshop->id}")->assertNotFound();
    });
});
