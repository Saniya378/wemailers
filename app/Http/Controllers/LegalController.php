<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LegalController extends Controller
{
    /**
     * Display the Privacy Policy page.
     */
    public function privacy(): View
    {
        return view('pages.privacy');
    }

    /**
     * Display the Terms of Service page.
     */
    public function terms(): View
    {
        return view('pages.terms');
    }
}
