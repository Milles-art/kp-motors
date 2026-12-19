<?php

return [
    'name' => 'Kaypee Motors',

    'tagline' => 'Electric vehicles designed, developed and built in Tanzania for East Africa.',

    'logo' => '/images/site/logo.png',

    'nav' => [
        ['label' => 'Vehicles', 'route' => 'public.vehicles.index'],
        ['label' => 'Our story', 'route' => 'public.story'],
        ['label' => 'Projects', 'route' => 'public.projects'],
        ['label' => 'Contact', 'route' => 'public.contact'],
    ],

    'contact' => [
        'address' => 'Tirdo Complex, Kimweri Avenue, Msasani, Dar es Salaam, Tanzania 14111',
        'email' => 'info@kaypeemotors.co.tz',
        'phone' => '+255 754 291 193',
        'phone_href' => 'tel:+255754291193',
        'hours' => '9.00 am - 9.00 pm',
        'instagram' => 'https://www.instagram.com/kaypeemotorsltd',
        'x' => 'https://twitter.com/kaypeemotors',
    ],

    'test_drive' => [
        'time_slots' => [
            'morning' => 'Morning (9 am - 12 pm)',
            'afternoon' => 'Afternoon (12 - 4 pm)',
            'evening' => 'Evening (4 - 8 pm)',
        ],
        'timelines' => [
            'now' => 'Ready to buy',
            '1_3_months' => 'In 1-3 months',
            '3_6_months' => 'In 3-6 months',
            'exploring' => 'Just exploring',
        ],
        'fleet_sizes' => [
            '1' => '1 vehicle',
            '2_5' => '2-5 vehicles',
            '6_20' => '6-20 vehicles',
            '20_plus' => '20+ vehicles',
        ],
    ],
];
