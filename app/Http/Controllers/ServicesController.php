<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ServicesController extends Controller
{
    /**
     * Display the Services page.
     */
    public function __invoke(): View
    {
        return view('pages.services');
    }
}
