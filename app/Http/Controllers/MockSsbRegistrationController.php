<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MockSsbRegistrationController extends Controller
{
    /**
     * Display the Mock SSB Registration page.
     */
    public function index()
    {
        $googleFormUrl = config('services.mock_ssb.google_form_url');
        
        return view('mock-ssb.register', compact('googleFormUrl'));
    }
}
