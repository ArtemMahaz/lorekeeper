<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Character;
use App\Models\Location;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LocationControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_renders_locations_newest_first(): void
    {
        $older = Location::factory()->create(['created_at' => now()->subDay()]);
        $newer = Location::factory()->create();

        $response = $this->get('/locations');

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Locations/Index')
            ->has('locations', 2)
            ->where('locations.0.id', $newer->id)
            ->where('locations.1.id', $older->id));
    }

    public function test_create_renders_the_form(): void
    {
        $response = $this->get('/locations/create');

        $response->assertInertia(fn (Assert $page) => $page->component('Locations/Create'));
    }

    public function test_valid_payload_creates_a_location(): void
    {
        $payload = $this->payload();

        $response = $this->post('/locations', $payload);

        $response->assertRedirect('/locations');
        $this->assertDatabaseHas('locations', $payload);
    }

    #[DataProvider('invalidFields')]
    public function test_store_rejects_an_invalid_field(string $field, string $value, string $message): void
    {
        $response = $this->post('/locations', $this->payload([$field => $value]));

        $response->assertSessionHasErrors([$field => $message]);
        $this->assertDatabaseEmpty('locations');
    }

    #[DataProvider('invalidFields')]
    public function test_update_rejects_an_invalid_field(string $field, string $value, string $message): void
    {
        $location = Location::factory()->create(['name' => 'Castle Hill']);

        $response = $this->put("/locations/{$location->id}", $this->payload([$field => $value]));

        $response->assertSessionHasErrors([$field => $message]);
        $this->assertSame('Castle Hill', $location->refresh()->name);
    }

    public static function invalidFields(): array
    {
        return [
            'missing name' => ['name', '', 'The name field is required.'],
            'too long name' => ['name', str_repeat('a', 256), 'The name field must not be greater than 255 characters.'],
            'unknown type' => ['type', 'planet', 'The selected type is invalid.'],
        ];
    }

    public function test_show_renders_the_location_with_characters_and_roles_ordered_by_first_name(): void
    {
        $location = Location::factory()
            ->hasAttached(Character::factory()->state(['first_name' => 'Zhorzh']), ['role' => 'guest'])
            ->hasAttached(Character::factory()->state(['first_name' => 'Bozhena']), ['role' => 'owner'])
            ->create();

        $response = $this->get("/locations/{$location->id}");

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Locations/Show')
            ->where('location.id', $location->id)
            ->where('location.characters.0.first_name', 'Bozhena')
            ->where('location.characters.0.pivot.role', 'owner')
            ->where('location.characters.1.first_name', 'Zhorzh')
            ->where('location.characters.1.pivot.role', 'guest'));
    }

    public function test_show_returns_404_for_a_missing_location(): void
    {
        $response = $this->get('/locations/999');

        $response->assertNotFound();
    }

    public function test_edit_renders_the_location(): void
    {
        $location = Location::factory()->create();

        $response = $this->get("/locations/{$location->id}/edit");

        $response->assertInertia(fn (Assert $page) => $page
            ->component('Locations/Edit')
            ->where('location.id', $location->id));
    }

    public function test_valid_update_saves_the_location(): void
    {
        $location = Location::factory()->create();
        $payload = $this->payload();

        $response = $this->put("/locations/{$location->id}", $payload);

        $response->assertRedirect('/locations');
        $this->assertDatabaseHas('locations', ['id' => $location->id, ...$payload]);
    }

    public function test_destroy_deletes_the_location_and_its_links_but_keeps_characters(): void
    {
        $character = Character::factory()->create();
        $location = Location::factory()->hasAttached($character)->create();

        $response = $this->delete("/locations/{$location->id}");

        $response->assertRedirect('/locations');
        $this->assertModelMissing($location);
        $this->assertDatabaseEmpty('character_location');
        $this->assertModelExists($character);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return [
            'name' => 'Zhytomyr',
            'type' => 'city',
            'historical_context' => 'Founded long ago.',
            'description' => 'A city on the Teteriv river.',
            ...$overrides,
        ];
    }
}
