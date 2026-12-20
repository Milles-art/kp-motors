<?php

namespace Tests\Feature;

use App\Models\DriverStory;
use App\Models\TestDrive;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function lead(array $attributes = []): TestDrive
    {
        return TestDrive::query()->create([
            'vehicle_id' => null,
            'use_type' => 'personal',
            'timeline' => 'now',
            'preferred_date' => now()->addDay()->toDateString(),
            'time_slot' => 'morning',
            'full_name' => 'Amina Juma',
            'phone' => '+255712345678',
            'status' => 'new',
            ...$attributes,
        ]);
    }

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_signed_in_non_admins_are_forbidden(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_sign_in(): void
    {
        $user = User::factory()->create(['is_admin' => true, 'password' => 'secret-password']);

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'secret-password'])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_leads_list_shows_counts_and_filters_by_status(): void
    {
        $this->lead(['full_name' => 'Amina Juma']);
        $this->lead(['full_name' => 'Baraka Mushi', 'status' => 'contacted']);

        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Amina Juma')
            ->assertSee('Baraka Mushi');

        $this->get('/admin?status=contacted')
            ->assertOk()
            ->assertSee('Baraka Mushi')
            ->assertDontSee('Amina Juma');
    }

    public function test_status_changes_are_recorded_as_notes(): void
    {
        $lead = $this->lead();

        $this->actingAs($this->admin())
            ->patch("/admin/leads/{$lead->id}/status", ['status' => 'contacted'])
            ->assertRedirect();

        $this->assertSame('contacted', $lead->fresh()->status);
        $this->assertDatabaseHas('lead_notes', [
            'test_drive_id' => $lead->id,
            'kind' => 'status_change',
            'body' => 'Status changed from new to contacted',
        ]);
    }

    public function test_admin_can_add_a_note(): void
    {
        $lead = $this->lead();

        $this->actingAs($this->admin())
            ->post("/admin/leads/{$lead->id}/notes", ['body' => 'Called back, wants Saturday.'])
            ->assertRedirect();

        $this->assertDatabaseHas('lead_notes', [
            'test_drive_id' => $lead->id,
            'kind' => 'note',
            'body' => 'Called back, wants Saturday.',
        ]);
    }

    public function test_stories_can_be_created_published_reordered_and_deleted(): void
    {
        $vehicle = Vehicle::query()->create([
            'slug' => 'a72',
            'name' => 'KP A72',
            'category' => 'personal',
            'is_active' => true,
        ]);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/stories', [
                'name' => 'Juma Kassim',
                'role_or_company' => 'Delivery driver',
                'vehicle_id' => $vehicle->id,
                'quote' => 'Charging at home costs less than petrol.',
                'body' => 'Full story text.',
            ])
            ->assertRedirect();

        $story = DriverStory::query()->firstOrFail();
        $this->assertFalse($story->published);
        $this->assertSame(1, $story->sort_order);

        $this->actingAs($admin)
            ->patch("/admin/stories/{$story->id}/publish")
            ->assertRedirect();
        $this->assertTrue($story->fresh()->published);

        $second = DriverStory::query()->create([
            'name' => 'Second Driver',
            'quote' => 'A second quote for the site.',
            'published' => false,
            'sort_order' => 2,
        ]);

        $this->actingAs($admin)
            ->patch("/admin/stories/{$second->id}/move", ['direction' => 'up'])
            ->assertRedirect();
        $this->assertSame(1, $second->fresh()->sort_order);

        $this->actingAs($admin)
            ->delete("/admin/stories/{$story->id}")
            ->assertRedirect();
        $this->assertDatabaseMissing('driver_stories', ['id' => $story->id]);
    }

    public function test_story_quote_is_validated(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/stories', ['name' => 'A', 'quote' => 'short'])
            ->assertSessionHasErrors(['name', 'quote']);
    }

    public function test_vehicle_and_story_photos_can_be_uploaded(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/vehicles', [
                'name' => 'Photo Car',
                'slug' => 'photo-car',
                'category' => 'personal',
                'image' => UploadedFile::fake()->image('car.jpg'),
            ])
            ->assertRedirect('/admin/vehicles');

        $vehicle = Vehicle::query()->where('slug', 'photo-car')->firstOrFail();
        $this->assertNotNull($vehicle->image);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', $vehicle->image));

        $this->actingAs($admin)
            ->post('/admin/stories', [
                'name' => 'Photo Driver',
                'quote' => 'Great car for photos.',
                'photo' => UploadedFile::fake()->image('driver.jpg'),
            ])
            ->assertRedirect();

        $story = DriverStory::query()->where('name', 'Photo Driver')->firstOrFail();
        $this->assertNotNull($story->photo_path);
        Storage::disk('public')->assertExists($story->photo_path);

        $this->actingAs($admin)
            ->delete(route('admin.vehicles.destroy', $vehicle))
            ->assertRedirect('/admin/vehicles');
        $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);
    }

    public function test_admin_can_create_and_update_a_vehicle(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/vehicles', [
                'name' => 'KP A72',
                'slug' => 'a72',
                'kicker' => 'City ready',
                'category' => 'personal',
                'highlights' => "Range: Up to 250 km\nSeats: 5",
                'specs' => 'Body: Compact hatchback',
                'points' => "Zero emissions\nBuilt in Tanzania",
                'is_active' => '1',
                'sort_order' => 2,
            ])
            ->assertRedirect('/admin/vehicles');

        $vehicle = Vehicle::query()->where('slug', 'a72')->firstOrFail();
        $this->assertSame([['label' => 'Range', 'value' => 'Up to 250 km'], ['label' => 'Seats', 'value' => '5']], $vehicle->highlights);
        $this->assertSame(['Zero emissions', 'Built in Tanzania'], $vehicle->points);
        $this->assertTrue($vehicle->is_active);

        $this->actingAs($admin)
            ->put(route('admin.vehicles.update', $vehicle), [
                'name' => 'KP A72 updated',
                'slug' => 'a72',
                'category' => 'business',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/vehicles');

        $this->assertSame('KP A72 updated', $vehicle->fresh()->name);
        $this->assertSame('business', $vehicle->fresh()->category);
    }
}
