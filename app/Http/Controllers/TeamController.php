<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class TeamController extends Controller
{
    /**
     * Display the dedicated Our Team page.
     */
    public function __invoke(): View
    {
        return view('pages.team');
    }
}
