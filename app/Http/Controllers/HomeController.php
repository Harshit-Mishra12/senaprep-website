<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\SeoController;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        // Self-healing check for physical sitemap.xml and robots.txt
        $sitemapPath = public_path('sitemap.xml');
        $robotsPath = public_path('robots.txt');
        if (!file_exists($sitemapPath) || !file_exists($robotsPath) || (time() - filemtime($sitemapPath) > 86400)) {
            try {
                app(SeoController::class)->generatePhysicalSitemap();
            } catch (\Exception $e) {
                // Silently catch to prevent homepage failure
            }
        }

        return view('home');
    }
}
