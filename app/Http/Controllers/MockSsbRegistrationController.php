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
        
        $silosConfig = require config_path('nda_silos.php');
        $allSilos = $silosConfig['silos'] ?? [];
        
        return view('mock-ssb.register', compact('googleFormUrl', 'allSilos'));
    }
}
