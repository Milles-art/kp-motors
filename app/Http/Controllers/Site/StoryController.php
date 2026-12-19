<?php

namespace App\Http\Controllers\Site;

use App\Models\DriverStory;
use Illuminate\View\View;

class StoryController
{
    public function __invoke(): View
    {
        $stories = DriverStory::query()->published()->with('vehicle')->get();

        $intro = 'Kaypee Motors started in Dar es Salaam in 2019 with one idea: the electric vehicles East Africa needs should be designed and built in East Africa.';

        $chapters = [
            [
                'number' => '01',
                'title' => 'Why electric',
                'body' => 'Fuel costs, city air and long daily distances shape how people move in Tanzania. Electric drive answers all three: no tailpipe emissions, far fewer moving parts and running costs measured in shillings per charge, not per litre.',
            ],
            [
                'number' => '02',
                'title' => 'Designed here',
                'body' => 'Our vehicles are designed around local roads, local heat and local work, from the daily school run to delivery routes and construction sites. Every decision starts with how the vehicle will actually be used here.',
            ],
            [
                'number' => '03',
                'title' => 'Built and tested',
                'body' => 'Each vehicle is developed and assembled by our team in Dar es Salaam and passes quality and safety testing before it is handed over.',
            ],
            [
                'number' => '04',
                'title' => 'On the road',
                'body' => 'Today Kaypee builds four electric models for city drivers, families, businesses and work sites, backed by local service and parts support from our Msasani base.',
            ],
        ];

        return view('public.story', compact('stories', 'intro', 'chapters'));
    }
}
