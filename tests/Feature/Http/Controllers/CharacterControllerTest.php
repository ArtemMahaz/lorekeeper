<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Character;
use App\Models\Location;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CharacterControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_renders_characters_newest_first_with_their_locations(): void
    {
        $older = Character::factory()->create(['created_at' => now()->subDay()]);
        $newer = Character::factory()->hasAttached(Location::factory())->create();

        $response = $this->get('/characters');

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Characters/Index')
            ->has('characters', 2)
            ->where('characters.0.id', $newer->id)
            ->has('characters.0.locations', 1)
            ->where('characters.1.id', $older->id));
    }

    public function test_create_renders_the_form(): void
    {
        $response = $this->get('/characters/create');

        $response->assertInertia(fn (Assert $page) => $page->component('Characters/Create'));
    }

    public function test_valid_payload_creates_a_character(): void
    {
        $payload = $this->payload();

        $response = $this->post('/characters', $payload);

        $response->assertRedirect('/characters');
        $this->assertDatabaseHas('characters', $payload);
    }

    #[DataProvider('invalidFields')]
    public function test_store_rejects_an_invalid_field(string $field, mixed $value, string $message): void
    {
        $response = $this->post('/characters', $this->payload([$field => $value]));

        $response->assertSessionHasErrors([$field => $message]);
        $this->assertDatabaseEmpty('characters');
    }

    #[DataProvider('invalidFields')]
    public function test_update_rejects_an_invalid_field(string $field, mixed $value, string $message): void
    {
        $character = Character::factory()->create(['first_name' => 'Bozhena']);

        $response = $this->put("/characters/{$character->id}", $this->payload([$field => $value]));

        $response->assertSessionHasErrors([$field => $message]);
        $this->assertSame('Bozhena', $character->refresh()->first_name);
    }

    public static function invalidFields(): array
    {
        return [
            'missing first name' => ['first_name', '', 'The first name field is required.'],
            'too long last name' => ['last_name', str_repeat('a', 256), 'The last name field must not be greater than 255 characters.'],
            'too long alias' => ['alias', str_repeat('a', 256), 'The alias field must not be greater than 255 characters.'],
            'unknown status' => ['status', 'asleep', 'The selected status is invalid.'],
        ];
    }

    public function test_show_renders_the_character_with_locations_and_roles_ordered_by_name(): void
    {
        $character = Character::factory()
            ->hasAttached(Location::factory()->state(['name' => 'B']), ['role' => 'guard'])
            ->hasAttached(Location::factory()->state(['name' => 'A']), ['role' => 'owner'])
            ->create();

        $response = $this->get("/characters/{$character->id}");

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Characters/Show')
            ->where('character.id', $character->id)
            ->where('character.locations.0.name', 'A')
            ->where('character.locations.0.pivot.role', 'owner')
            ->where('character.locations.1.name', 'B')
            ->where('character.locations.1.pivot.role', 'guard'));
    }

    public function test_show_returns_404_for_a_missing_character(): void
    {
        $response = $this->get('/characters/999');

        $response->assertNotFound();
    }

    public function test_edit_passes_the_current_role_of_each_linked_location(): void
    {
        $location = Location::factory()->create();
        $character = Character::factory()->hasAttached($location, ['role' => 'owner'])->create();

        $response = $this->get("/characters/{$character->id}/edit");

        $response->assertInertia(fn (Assert $page) => $page->where("selectedRoles.{$location->id}", 'owner'));
    }

    #[TestWith(['guard'])]
    #[TestWith([null])]
    public function test_update_changes_or_clears_the_role_of_a_link(?string $role): void
    {
        $location = Location::factory()->create();
        $character = Character::factory()->hasAttached($location, ['role' => 'owner'])->create();

        $this->put("/characters/{$character->id}", $this->payload([
            'location_ids' => [$location->id],
            'roles' => [$location->id => $role],
        ]));

        $this->assertSame($role, $character->locations()->sole()->pivot->role);
    }

    public function test_update_keeps_the_role_when_none_is_sent(): void
    {
        $location = Location::factory()->create();
        $character = Character::factory()->hasAttached($location, ['role' => 'owner'])->create();

        $this->put("/characters/{$character->id}", $this->payload(['location_ids' => [$location->id]]));

        $this->assertSame('owner', $character->locations()->sole()->pivot->role);
    }

    public function test_update_rejects_a_role_longer_than_255_characters(): void
    {
        $location = Location::factory()->create();
        $character = Character::factory()->hasAttached($location, ['role' => 'owner'])->create();

        $response = $this->put("/characters/{$character->id}", $this->payload([
            'location_ids' => [$location->id],
            'roles' => [$location->id => str_repeat('a', 256)],
        ]));

        $response->assertSessionHasErrors("roles.{$location->id}");
        $this->assertSame('owner', $character->locations()->sole()->pivot->role);
    }

    public function test_edit_renders_the_character_with_all_and_selected_locations(): void
    {
        $linked = Location::factory()->create(['name' => 'B']);
        Location::factory()->create(['name' => 'A']);
        $character = Character::factory()->hasAttached($linked)->create();

        $response = $this->get("/characters/{$character->id}/edit");

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Characters/Edit')
            ->where('character.id', $character->id)
            ->where('allLocations.0.name', 'A')
            ->where('allLocations.1.name', 'B')
            ->where('selectedLocations', [$linked->id]));
    }

    public function test_valid_update_saves_the_character(): void
    {
        $character = Character::factory()->create();
        $payload = $this->payload();

        $response = $this->put("/characters/{$character->id}", $payload);

        $response->assertRedirect('/characters');
        $this->assertDatabaseHas('characters', ['id' => $character->id, ...$payload]);
    }

    public function test_update_replaces_the_linked_locations(): void
    {
        [$removed, $added] = Location::factory()->count(2)->create();
        $character = Character::factory()->hasAttached($removed)->create();

        $this->put("/characters/{$character->id}", $this->payload(['location_ids' => [$added->id]]));

        $this->assertSame([$added->id], $character->locations()->pluck('locations.id')->all());
    }

    public function test_update_without_locations_removes_all_links(): void
    {
        $character = Character::factory()->hasAttached(Location::factory())->create();

        $this->put("/characters/{$character->id}", $this->payload());

        $this->assertDatabaseEmpty('character_location');
    }

    public function test_update_rejects_a_location_that_does_not_exist(): void
    {
        $location = Location::factory()->create();
        $character = Character::factory()->hasAttached($location)->create();

        $response = $this->put("/characters/{$character->id}", $this->payload(['location_ids' => [999]]));

        $response->assertSessionHasErrors('location_ids.0');
        $this->assertSame([$location->id], $character->locations()->pluck('locations.id')->all());
    }

    public function test_destroy_deletes_the_character_and_its_links_but_keeps_locations(): void
    {
        $location = Location::factory()->create();
        $character = Character::factory()->hasAttached($location)->create();

        $response = $this->delete("/characters/{$character->id}");

        $response->assertRedirect('/characters');
        $this->assertModelMissing($character);
        $this->assertDatabaseEmpty('character_location');
        $this->assertModelExists($location);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return [
            'first_name' => 'Andriy',
            'last_name' => 'Umanets',
            'alias' => 'The Scribe',
            'status' => 'missing',
            'biography' => 'Keeper of the archive.',
            ...$overrides,
        ];
    }
}
