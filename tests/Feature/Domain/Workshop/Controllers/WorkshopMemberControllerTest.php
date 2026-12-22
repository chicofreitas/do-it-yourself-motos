<?php

use App\Domain\Geography\Models\City;
use App\Domain\Workshop\Models\Workshop;
use App\Domain\Workshop\Models\WorkshopMember;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function workshopForMembers(): Workshop
{
    $city = City::create(['name' => 'Londrina']);

    return Workshop::create([
        'name' => 'Member Test Workshop',
        'slug' => 'member-test-'.Str::uuid(),
        'phone' => '+1-555-0101',
        'zip_code' => '12345',
        'street' => 'Main Street',
        'number' => '10',
        'neighborhood' => 'Northside',
        'city_id' => $city->id,
        'is_active' => true,
    ]);
}

function workshopMemberAttributes(User $user, array $overrides = []): array
{
    return array_merge([
        'user_id' => $user->id,
        'role' => 'mechanic',
        'status' => 'active',
    ], $overrides);
}

describe('workshop members API', function () {
    it('returns 401 when no authenticated user is provided', function () {
        $workshop = workshopForMembers();

        $this->getJson("/api/v1/admin/workshops/{$workshop->id}/members")
            ->assertUnauthorized();
    });

    it('lists only the members belonging to the requested workshop', function () {
        $workshop = workshopForMembers();
        $otherWorkshop = workshopForMembers();
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $otherUser = User::factory()->create();
        $firstMember = $workshop->members()->create(workshopMemberAttributes($firstUser));
        $secondMember = $workshop->members()->create(workshopMemberAttributes($secondUser));
        $otherMember = $otherWorkshop->members()->create(workshopMemberAttributes($otherUser));
        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/v1/admin/workshops/{$workshop->id}/members")
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['id' => $firstMember->id])
            ->assertJsonFragment(['id' => $secondMember->id])
            ->assertJsonMissing(['id' => $otherMember->id]);
    });

    it('creates a workshop member and stores the invitation details', function () {
        $workshop = workshopForMembers();
        $user = User::factory()->create();
        $inviter = User::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson("/api/v1/admin/workshops/{$workshop->id}/members", [
            ...workshopMemberAttributes($user, ['role' => 'owner', 'status' => 'invited']),
            'invited_by' => $inviter->id,
            'invited_at' => '2026-12-01T10:00:00Z',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user_id', $user->id)
            ->assertJsonPath('role', 'owner')
            ->assertJsonPath('status', 'invited')
            ->assertJsonPath('invited_by', $inviter->id);

        $member = WorkshopMember::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertModelExists($member);
        $this->assertDatabaseHas('workshop_members', [
            'id' => $member->id,
            'workshop_id' => $workshop->id,
            'user_id' => $user->id,
            'role' => 'owner',
            'status' => 'invited',
            'invited_by' => $inviter->id,
        ]);
        expect($member->id)->toBeUuid();
    });

    it('returns validation errors when required member fields are missing', function () {
        $workshop = workshopForMembers();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/v1/admin/workshops/{$workshop->id}/members", [])
            ->assertInvalid(['user_id', 'role', 'status']);

        $this->assertDatabaseCount('workshop_members', 0);
    });

    it('rejects role and status values outside their enums', function () {
        $workshop = workshopForMembers();
        $user = User::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/v1/admin/workshops/{$workshop->id}/members", [
            ...workshopMemberAttributes($user),
            'role' => 'administrator',
            'status' => 'deleted',
        ])->assertInvalid(['role', 'status']);

        $this->assertDatabaseCount('workshop_members', 0);
    });

    it('rejects a user who does not exist', function () {
        $workshop = workshopForMembers();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/v1/admin/workshops/{$workshop->id}/members", [
            'user_id' => (string) Str::uuid(),
            'role' => 'mechanic',
            'status' => 'active',
        ])->assertInvalid(['user_id']);

        $this->assertDatabaseCount('workshop_members', 0);
    });

    it('rejects duplicate membership in the same workshop', function () {
        $workshop = workshopForMembers();
        $user = User::factory()->create();
        $workshop->members()->create(workshopMemberAttributes($user));
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/v1/admin/workshops/{$workshop->id}/members", workshopMemberAttributes($user))
            ->assertInvalid(['user_id']);

        $this->assertDatabaseCount('workshop_members', 1);
    });

    it('enforces unique membership in the database', function () {
        $workshop = workshopForMembers();
        $user = User::factory()->create();
        $workshop->members()->create(workshopMemberAttributes($user));

        expect(fn () => $workshop->members()->create(workshopMemberAttributes($user)))
            ->toThrow(QueryException::class);
    });

    it('shows a member belonging to the requested workshop', function () {
        $workshop = workshopForMembers();
        $member = $workshop->members()->create(
            workshopMemberAttributes(User::factory()->create()),
        );
        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/v1/admin/workshops/{$workshop->id}/members/{$member->id}")
            ->assertOk()
            ->assertJsonPath('id', $member->id)
            ->assertJsonPath('workshop_id', $workshop->id);
    });

    it('returns 404 when a member belongs to another workshop', function () {
        $workshop = workshopForMembers();
        $otherWorkshop = workshopForMembers();
        $member = $otherWorkshop->members()->create(
            workshopMemberAttributes(User::factory()->create()),
        );
        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/v1/admin/workshops/{$workshop->id}/members/{$member->id}")
            ->assertNotFound();
    });

    it('updates and deletes a member in its workshop', function () {
        $workshop = workshopForMembers();
        $member = $workshop->members()->create(
            workshopMemberAttributes(User::factory()->create()),
        );
        Sanctum::actingAs(User::factory()->create());

        $this->patchJson("/api/v1/admin/workshops/{$workshop->id}/members/{$member->id}", [
            'role' => 'manager',
            'status' => 'suspended',
        ])
            ->assertOk()
            ->assertJsonPath('role', 'manager')
            ->assertJsonPath('status', 'suspended');

        $this->assertDatabaseHas('workshop_members', [
            'id' => $member->id,
            'role' => 'manager',
            'status' => 'suspended',
        ]);

        $this->deleteJson("/api/v1/admin/workshops/{$workshop->id}/members/{$member->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('workshop_members', ['id' => $member->id]);
    });
});
