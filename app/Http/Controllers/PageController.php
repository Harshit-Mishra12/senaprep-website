<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the about page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Display the plans page.
     */
    public function plans()
    {
        return view('plans');
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Display the privacy policy page.
     */
    public function privacy()
    {
        return view('privacy');
    }

    /**
     * Display the terms & conditions page.
     */
    public function terms()
    {
        return view('terms');
    }
}
