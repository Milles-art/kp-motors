<?php

namespace Tests\Feature;

use App\Models\DriverStory;
use App\Models\TestDrive;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private function vehicle(array $attributes = []): Vehicle
    {
        return Vehicle::query()->create([
            'slug' => 'a72',
            'name' => 'KP A72',
            'kicker' => 'City ready',
            'description' => 'Urban electric vehicle.',
            'long_description' => 'The everyday electric car.',
            'category' => 'personal',
            'panel' => '#d7f75b',
            'panel_text' => '#0f1f17',
            'highlights' => [['label' => 'Range', 'value' => 'Up to 250 km']],
            'specs' => [['label' => 'Body', 'value' => 'Compact hatchback']],
            'charging' => [['label' => 'Fast charge', 'value' => '45 minutes']],
            'use_cases' => ['Commutes'],
            'ownership' => ['Charge at home'],
            'reliability' => ['Tested'],
            'points' => ['Built in Tanzania'],
            'is_active' => true,
            ...$attributes,
        ]);
    }

    private function booking(array $overrides = []): array
    {
        return [
            'vehicle' => 'a72',
            'use_type' => 'personal',
            'timeline' => 'now',
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'time_slot' => 'morning',
            'full_name' => 'Amina Juma',
            'phone' => '+255 712 345 678',
            'email' => 'amina@example.com',
            ...$overrides,
        ];
    }

    public function test_home_page_lists_vehicles_and_published_stories(): void
    {
        $vehicle = $this->vehicle();
        DriverStory::query()->create([
            'name' => 'Juma Kassim',
            'quote' => 'Charging at home costs less than petrol.',
            'vehicle_id' => $vehicle->id,
            'published' => true,
            'sort_order' => 1,
        ]);
        DriverStory::query()->create([
            'name' => 'Draft Person',
            'quote' => 'This draft must not appear on the site.',
            'published' => false,
            'sort_order' => 2,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('KP A72')
            ->assertSee('Charging at home costs less than petrol.')
            ->assertDontSee('This draft must not appear on the site.');
    }

    public function test_vehicles_page_filters_by_use(): void
    {
        $this->vehicle();
        $this->vehicle(['slug' => 'van', 'name' => 'Kaypee Van', 'category' => 'business']);

        $this->get('/vehicles')
            ->assertOk()
            ->assertSee('KP A72')
            ->assertSee('Kaypee Van');

        $this->get('/vehicles?use=business')
            ->assertOk()
            ->assertSee('Kaypee Van')
            ->assertSee('01 / Business')
            ->assertDontSee('01 / Personal');
    }

    public function test_vehicle_detail_page_and_inactive_vehicle_404(): void
    {
        $this->vehicle();

        $this->get('/vehicles/a72')->assertOk()->assertSee('The everyday electric car.');

        $this->vehicle(['slug' => 'hidden', 'name' => 'Hidden Car', 'is_active' => false]);
        $this->get('/vehicles/hidden')->assertNotFound();
    }

    public function test_a_test_drive_booking_is_stored(): void
    {
        $vehicle = $this->vehicle();

        $this->post('/test-drive', $this->booking())
            ->assertRedirect('/test-drive')
            ->assertSessionHas('booked_id');

        $this->assertDatabaseHas('test_drives', [
            'vehicle_id' => $vehicle->id,
            'full_name' => 'Amina Juma',
            'phone' => '+255712345678',
            'status' => 'new',
        ]);
    }

    public function test_booking_requires_the_core_fields(): void
    {
        $this->post('/test-drive', [])
            ->assertSessionHasErrors(['vehicle', 'use_type', 'timeline', 'preferred_date', 'time_slot', 'full_name', 'phone']);

        $this->assertSame(0, TestDrive::query()->count());
    }

    public function test_business_bookings_require_company_and_fleet_size(): void
    {
        $this->vehicle();

        $this->post('/test-drive', $this->booking(['use_type' => 'business']))
            ->assertSessionHasErrors(['company_name', 'fleet_size']);

        $this->post('/test-drive', $this->booking([
            'use_type' => 'business',
            'company_name' => 'Bahari Logistics',
            'fleet_size' => '2_5',
        ]))->assertRedirect('/test-drive');

        $this->assertDatabaseHas('test_drives', ['company_name' => 'Bahari Logistics', 'fleet_size' => '2_5']);
    }

    public function test_phone_number_is_normalized_and_invalid_ones_rejected(): void
    {
        $this->vehicle();

        $this->post('/test-drive', $this->booking(['phone' => '123']))
            ->assertSessionHasErrors(['phone']);

        $this->post('/test-drive', $this->booking(['phone' => '0712 345 678']))
            ->assertRedirect('/test-drive');

        $this->assertDatabaseHas('test_drives', ['phone' => '0712345678']);
    }

    public function test_the_same_phone_cannot_book_more_than_three_times_a_day(): void
    {
        $this->vehicle();
        TestDrive::query()->create([
            'vehicle_id' => null,
            'use_type' => 'personal',
            'timeline' => 'now',
            'preferred_date' => now()->toDateString(),
            'time_slot' => 'morning',
            'full_name' => 'Amina Juma',
            'phone' => '+255712345678',
            'status' => 'new',
        ])->forceFill(['created_at' => now()])->save();
        TestDrive::query()->create([
            'vehicle_id' => null,
            'use_type' => 'personal',
            'timeline' => 'now',
            'preferred_date' => now()->toDateString(),
            'time_slot' => 'morning',
            'full_name' => 'Amina Juma',
            'phone' => '+255712345678',
            'status' => 'new',
        ]);
        TestDrive::query()->create([
            'vehicle_id' => null,
            'use_type' => 'personal',
            'timeline' => 'now',
            'preferred_date' => now()->toDateString(),
            'time_slot' => 'morning',
            'full_name' => 'Amina Juma',
            'phone' => '+255712345678',
            'status' => 'new',
        ]);

        $this->post('/test-drive', $this->booking())
            ->assertSessionHasErrors(['phone']);

        $this->assertSame(3, TestDrive::query()->count());
    }

    public function test_story_and_contact_pages_render(): void
    {
        $this->get('/story')->assertOk()->assertSee('Built here, for here');
        $this->get('/projects')->assertOk()->assertSee('Built and delivered');
        $this->get('/contact')->assertOk()->assertSee('Talk to Kaypee');
    }
}
