<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $sharedReliability = [
            'Every vehicle passes rigorous quality and safety testing before delivery',
            'Fewer moving parts than a petrol engine means less to wear out',
            'Local service and parts support from our Dar es Salaam team',
        ];

        $vehicles = [
            [
                'slug' => 'a72',
                'name' => 'KP A72',
                'kicker' => 'City ready',
                'description' => 'Urban electric vehicle built for daily transport.',
                'long_description' => "The A72 is Kaypee's everyday electric car. Compact enough for Dar es Salaam traffic, comfortable enough for the whole family, and cheap to run on a home charger.",
                'category' => 'personal',
                'price_tzs' => null,
                'points' => ['Zero tailpipe emissions', 'Made for daily commutes', 'Built in Tanzania'],
                'image' => '/images/vehicles/a72.jpg',
                'panel' => '#d7f75b',
                'panel_text' => '#0f1f17',
                'highlights' => [
                    ['label' => 'Range', 'value' => 'Up to 250 km'],
                    ['label' => 'Seats', 'value' => '5'],
                    ['label' => 'Top speed', 'value' => '120 km/h'],
                ],
                'specs' => [
                    ['label' => 'Body', 'value' => 'Compact hatchback'],
                    ['label' => 'Seats', 'value' => '5 adults'],
                    ['label' => 'Motor', 'value' => 'Single electric motor, front-wheel drive'],
                    ['label' => 'Battery', 'value' => 'Lithium iron phosphate (LFP)'],
                    ['label' => 'Top speed', 'value' => '120 km/h'],
                    ['label' => 'Range', 'value' => 'Up to 250 km per charge'],
                ],
                'charging' => [
                    ['label' => 'Home socket', 'value' => 'Overnight, about 8 hours'],
                    ['label' => 'Wall charger', 'value' => 'About 5 hours'],
                    ['label' => 'Fast charge', 'value' => '20 to 80% in about 45 minutes'],
                ],
                'use_cases' => ['Daily commutes', 'School runs', 'Errands around town', 'Ride-hailing'],
                'ownership' => [
                    'Charge at home for a fraction of the cost of fuel',
                    'No oil changes, spark plugs or exhaust repairs',
                    'Quiet, smooth drive in stop-and-go traffic',
                ],
                'reliability' => $sharedReliability,
                'sort_order' => 1,
            ],
            [
                'slug' => 'a72e',
                'name' => 'KP A72E',
                'kicker' => 'More efficient',
                'description' => 'Advanced electric variant with improved efficiency.',
                'long_description' => 'The A72E takes everything in the A72 further: a more efficient drivetrain, more range from every charge, and upgraded comfort for longer trips between cities.',
                'category' => 'personal',
                'price_tzs' => null,
                'points' => ['Improved efficiency', 'Rigorous quality testing', 'Built in Tanzania'],
                'image' => '/images/vehicles/a72e.jpg',
                'panel' => '#ffffff',
                'panel_text' => '#0f1f17',
                'highlights' => [
                    ['label' => 'Range', 'value' => 'Up to 320 km'],
                    ['label' => 'Seats', 'value' => '5'],
                    ['label' => 'Top speed', 'value' => '130 km/h'],
                ],
                'specs' => [
                    ['label' => 'Body', 'value' => 'Compact hatchback'],
                    ['label' => 'Seats', 'value' => '5 adults'],
                    ['label' => 'Motor', 'value' => 'High-efficiency electric motor'],
                    ['label' => 'Battery', 'value' => 'Lithium iron phosphate (LFP), larger pack'],
                    ['label' => 'Top speed', 'value' => '130 km/h'],
                    ['label' => 'Range', 'value' => 'Up to 320 km per charge'],
                ],
                'charging' => [
                    ['label' => 'Home socket', 'value' => 'Overnight, about 10 hours'],
                    ['label' => 'Wall charger', 'value' => 'About 6 hours'],
                    ['label' => 'Fast charge', 'value' => '20 to 80% in about 40 minutes'],
                ],
                'use_cases' => ['Longer commutes', 'Trips between cities', 'Executive transport', 'Ride-hailing'],
                'ownership' => [
                    'More kilometres from every shilling of electricity',
                    'No oil changes, spark plugs or exhaust repairs',
                    'Regenerative braking reduces brake wear',
                ],
                'reliability' => $sharedReliability,
                'sort_order' => 2,
            ],
            [
                'slug' => 'van',
                'name' => 'Kaypee Van',
                'kicker' => 'Built for business',
                'description' => 'Commercial EV for cargo and business mobility.',
                'long_description' => 'The Kaypee Van is a working electric van for deliveries, cargo and staff transport. Lower running costs on every route, and a quiet cab for the people who drive it all day.',
                'category' => 'business',
                'price_tzs' => null,
                'points' => ['Cargo and delivery ready', 'Low running costs', 'Built in Tanzania'],
                'image' => '/images/vehicles/van.jpg',
                'panel' => '#cfe9d9',
                'panel_text' => '#0f1f17',
                'highlights' => [
                    ['label' => 'Range', 'value' => 'Up to 220 km'],
                    ['label' => 'Payload', 'value' => 'Up to 1,000 kg'],
                    ['label' => 'Top speed', 'value' => '100 km/h'],
                ],
                'specs' => [
                    ['label' => 'Body', 'value' => 'Panel van'],
                    ['label' => 'Seats', 'value' => '2 to 3 in the cab'],
                    ['label' => 'Payload', 'value' => 'Up to 1,000 kg'],
                    ['label' => 'Battery', 'value' => 'Lithium iron phosphate (LFP)'],
                    ['label' => 'Top speed', 'value' => '100 km/h'],
                    ['label' => 'Range', 'value' => 'Up to 220 km per charge'],
                ],
                'charging' => [
                    ['label' => 'Depot socket', 'value' => 'Overnight, about 10 hours'],
                    ['label' => 'Wall charger', 'value' => 'About 6 hours'],
                    ['label' => 'Fast charge', 'value' => '20 to 80% in about 50 minutes'],
                ],
                'use_cases' => ['Last-mile deliveries', 'Shop and market supply', 'Staff transport', 'Fleet operations'],
                'ownership' => [
                    'Lower cost per kilometre than a diesel van',
                    'Charge overnight at your depot, ready every morning',
                    'Fleet support and maintenance plans for businesses',
                ],
                'reliability' => $sharedReliability,
                'sort_order' => 3,
            ],
            [
                'slug' => 'utility',
                'name' => 'Construction Support',
                'kicker' => 'Work vehicle',
                'description' => 'Electric box truck delivered for construction sites and cargo.',
                'long_description' => 'A purpose-built electric box truck for construction sites and heavy cargo. Delivered as a completed Kaypee project for clients who need quiet, low-emission transport on site.',
                'category' => 'business',
                'price_tzs' => null,
                'points' => ['Practical worksite transport', 'Quiet electric drive', 'Built in Tanzania'],
                'image' => '/images/vehicles/utility.jpg',
                'panel' => '#f1eadb',
                'panel_text' => '#0f1f17',
                'highlights' => [
                    ['label' => 'Range', 'value' => 'Up to 180 km'],
                    ['label' => 'Payload', 'value' => 'Up to 2,000 kg'],
                    ['label' => 'Top speed', 'value' => '90 km/h'],
                ],
                'specs' => [
                    ['label' => 'Body', 'value' => 'Box truck'],
                    ['label' => 'Seats', 'value' => '2 in the cab'],
                    ['label' => 'Payload', 'value' => 'Up to 2,000 kg'],
                    ['label' => 'Battery', 'value' => 'Lithium iron phosphate (LFP)'],
                    ['label' => 'Top speed', 'value' => '90 km/h'],
                    ['label' => 'Range', 'value' => 'Up to 180 km per charge'],
                ],
                'charging' => [
                    ['label' => 'Depot socket', 'value' => 'Overnight, about 12 hours'],
                    ['label' => 'Wall charger', 'value' => 'About 7 hours'],
                    ['label' => 'Fast charge', 'value' => '20 to 80% in about 60 minutes'],
                ],
                'use_cases' => ['Construction sites', 'Heavy cargo', 'Building supply runs', 'Municipal work'],
                'ownership' => [
                    'Built to order for your worksite needs',
                    'Quiet operation for early starts and city sites',
                    'Lower fuel and maintenance budget across the project',
                ],
                'reliability' => $sharedReliability,
                'sort_order' => 4,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::query()->updateOrCreate(['slug' => $vehicle['slug']], $vehicle);
        }
    }
}
