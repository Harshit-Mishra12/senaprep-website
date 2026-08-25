<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SeoController extends Controller
{
    /**
     * Generate dynamic robots.txt.
     */
    public function robots()
    {
        $robotsContent = "User-agent: *\nAllow: /\n\nSitemap: " . secure_url('sitemap.xml') . "\n";
        @file_put_contents(public_path('robots.txt'), $robotsContent);
        return response($robotsContent)->header('Content-Type', 'text/plain');
    }

    /**
     * Generate dynamic app-ads.txt.
     */
    public function appAds()
    {
        $content = "google.com, pub-8918613955120805, DIRECT, f08c47fec0942fa0\n";
        @file_put_contents(public_path('app-ads.txt'), $content);
        return response($content)->header('Content-Type', 'text/plain');
    }

    /**
     * Generate dynamic sitemap.xml.
     */
    public function sitemap()
    {
        $xml = $this->generatePhysicalSitemap();
        return response($xml)->header('Content-Type', 'application/xml');
    }

    /**
     * Generate physical sitemap and robots files.
     */
    public function generatePhysicalSitemap()
    {
        $baseUrl = 'https://senaprep.in';

        $routes = [
            ['loc' => $baseUrl . '/', 'lastmod' => date('Y-m-d'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => $baseUrl . '/about', 'lastmod' => date('Y-m-d'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/plans', 'lastmod' => date('Y-m-d'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => $baseUrl . '/contact', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $baseUrl . '/privacy', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => $baseUrl . '/terms', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => $baseUrl . '/nda-pyqs', 'lastmod' => date('Y-m-d'), 'changefreq' => 'weekly', 'priority' => '0.8'],
        ];

        $resources = require config_path('nda_resources.php');
        foreach (array_keys($resources) as $slug) {
            $routes[] = [
                'loc' => $baseUrl . '/' . $slug,
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly',
                'priority' => '0.7'
            ];
        }

        // Blog Index
        $routes[] = [
            'loc' => $baseUrl . '/blog',
            'lastmod' => date('Y-m-d'),
            'changefreq' => 'daily',
            'priority' => '0.9'
        ];

        // Blog Articles
        $blogArticles = require config_path('nda_blog.php');
        foreach (array_keys($blogArticles) as $blogSlug) {
            $routes[] = [
                'loc' => $baseUrl . '/blog/' . $blogSlug,
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly',
                'priority' => '0.8'
            ];
        }

        // NDA Content Silos & Articles
        $silosConfig = require config_path('nda_silos.php');
        foreach ($silosConfig['silos'] as $siloSlug => $siloData) {
            // Silo Landing Page
            $routes[] = [
                'loc' => $baseUrl . '/' . $siloSlug,
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'daily',
                'priority' => '0.9'
            ];

            // Pillar Articles
            if (!empty($siloData['pillars'])) {
                foreach (array_keys($siloData['pillars']) as $pSlug) {
                    $routes[] = [
                        'loc' => $baseUrl . '/' . $siloSlug . '/' . $pSlug,
                        'lastmod' => date('Y-m-d'),
                        'changefreq' => 'weekly',
                        'priority' => '0.8'
                    ];
                }
            }

            // Supporting Articles
            if (!empty($siloData['supporting'])) {
                foreach (array_keys($siloData['supporting']) as $sSlug) {
                    $routes[] = [
                        'loc' => $baseUrl . '/' . $siloSlug . '/' . $sSlug,
                        'lastmod' => date('Y-m-d'),
                        'changefreq' => 'weekly',
                        'priority' => '0.8'
                    ];
                }
            }
        }

        // NDA Question Bank Index
        $routes[] = [
            'loc' => $baseUrl . '/nda-question-bank',
            'lastmod' => date('Y-m-d'),
            'changefreq' => 'daily',
            'priority' => '0.9'
        ];

        // NDA Question Bank Topics
        try {
            $dbTopics = \Illuminate\Support\Facades\DB::connection('senaprep_backend')
                ->table('topic_materials')
                ->where('is_live', 1)
                ->where('status', '1')
                ->select('id')
                ->get();
            foreach ($dbTopics as $topic) {
                $routes[] = [
                    'loc' => $baseUrl . '/nda-question-bank/' . $topic->id,
                    'lastmod' => date('Y-m-d'),
                    'changefreq' => 'weekly',
                    'priority' => '0.7'
                ];
            }
        } catch (\Exception $e) {
            // Silence DB exception in sitemap generator
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($routes as $r) {
            $xml .= '<url>';
            $xml .= '<loc>' . htmlspecialchars($r['loc']) . '</loc>';
            $xml .= '<lastmod>' . htmlspecialchars($r['lastmod']) . '</lastmod>';
            $xml .= '<changefreq>' . htmlspecialchars($r['changefreq']) . '</changefreq>';
            $xml .= '<priority>' . htmlspecialchars($r['priority']) . '</priority>';
            $xml .= '</url>';
        }
        $xml .= '</urlset>';

        // Physically write to public directory
        @file_put_contents(public_path('sitemap.xml'), $xml);

        // Also write robots.txt
        $robotsContent = "User-agent: *\nAllow: /\nDisallow: /api/\nDisallow: /vendor/\n\nSitemap: https://senaprep.in/sitemap.xml\n";
        @file_put_contents(public_path('robots.txt'), $robotsContent);

        return $xml;
    }

    /**
     * Generate dynamic Open Graph image.
     */
    public function ogImage(Request $request)
    {
        $title = $request->query('title', 'SenaPrep');
        $description = $request->query('description', 'Crack NDA with Smart Preparation');

        // Fallback to SVG if GD library is not available
        if (!extension_loaded('gd')) {
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 630" width="1200" height="630">
                <defs>
                    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#0B192C;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#1E3E62;stop-opacity:1" />
                    </linearGradient>
                </defs>
                <rect width="100%" height="100%" fill="url(#bg)" />
                <circle cx="1050" cy="150" r="250" fill="#F1C40F" opacity="0.05" />
                <circle cx="150" cy="500" r="150" fill="#3498DB" opacity="0.05" />
                <g transform="translate(100, 100)">
                    <rect width="80" height="80" rx="15" fill="#F1C40F" />
                    <text x="110" y="55" font-family="Inter, sans-serif" font-weight="bold" font-size="32" fill="#FFFFFF" letter-spacing="2">SENAPREP</text>
                </g>
                <text x="100" y="320" font-family="Inter, Arial, sans-serif" font-weight="800" font-size="54" fill="#F1C40F">' . htmlspecialchars($title) . '</text>
                <text x="100" y="420" font-family="Inter, Arial, sans-serif" font-size="28" fill="#BDC3C7">' . htmlspecialchars($description) . '</text>
                <rect x="100" y="500" width="200" height="40" rx="20" fill="#3498DB" />
                <text x="200" y="525" font-family="Inter, sans-serif" font-size="16" fill="#FFFFFF" font-weight="bold" text-anchor="middle">senaprep.in</text>
            </svg>';
            return response($svg)->header('Content-Type', 'image/svg+xml');
        }

        // Generate dynamically using GD
        $im = imagecreatetruecolor(1200, 630);
        $bg = imagecolorallocate($im, 11, 25, 44); // #0B192C
        $gold = imagecolorallocate($im, 241, 196, 15); // #F1C40F
        $white = imagecolorallocate($im, 255, 255, 255);
        $gray = imagecolorallocate($im, 189, 195, 199); // #BDC3C7

        imagefill($im, 0, 0, $bg);

        // Draw circles for UI aesthetics
        imagefilledellipse($im, 1050, 150, 400, 400, imagecolorallocatealpha($im, 241, 196, 15, 120));
        imagefilledellipse($im, 150, 500, 250, 250, imagecolorallocatealpha($im, 52, 152, 219, 120));

        // Draw brand identity text
        imagestring($im, 5, 100, 100, 'SENAPREP', $white);

        // Draw dynamic title and description
        imagestring($im, 5, 100, 280, substr($title, 0, 60), $gold);
        imagestring($im, 5, 100, 340, substr($description, 0, 90), $gray);
        imagestring($im, 4, 100, 480, 'senaprep.in', $white);

        ob_start();
        imagepng($im);
        $data = ob_get_clean();
        imagedestroy($im);

        return response($data)->header('Content-Type', 'image/png');
    }
}
