<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResourceController extends Controller
{
    /**
     * Display the specified NDA resource page.
     */
    public function show($slug)
    {
        $resources = require config_path('nda_resources.php');

        if (!array_key_exists($slug, $resources)) {
            abort(404);
        }

        $data = $resources[$slug];
        
        return view('resources.detail', compact('data', 'slug'));
    }
}
