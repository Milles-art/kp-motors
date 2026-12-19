<?php

namespace App\Http\Controllers\Site;

use Illuminate\View\View;

class ContactController
{
    public function show(): View
    {
        return view('public.contact');
    }
}
