<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        try {
            $plans = DB::connection('senaprep_backend')
                ->table('subscriptions')
                ->where('status', 'Active')
                ->orderBy('order', 'asc')
                ->get();
        } catch (\Exception $e) {
            $plans = collect();
        }

        return view('plans', compact('plans'));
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

    /**
     * Display the Current Affairs page for UPSC NDA/CDS with categories and subcategories taxonomy.
     */
    public function currentAffairs($categorySlug = null, $subcategorySlug = null, Request $request = null)
    {
        if ($categorySlug instanceof Request) {
            $request = $categorySlug;
            $categorySlug = null;
            $subcategorySlug = null;
        } elseif ($subcategorySlug instanceof Request) {
            $request = $subcategorySlug;
            $subcategorySlug = null;
        }

        $request = $request ?: request();

        $categoryTree = [
            'Defence' => [
                'name' => 'Defence & Security',
                'slug' => 'defence',
                'icon' => 'fa-shield-halved',
                'badge_bg' => '#dbeafe',
                'badge_color' => '#1e40af',
                'subcategories' => [
                    'Defence Exercises' => 'defence-exercises',
                    'Defence Technology & Weapons' => 'defence-technology-weapons',
                    'Defence Procurement & Deals' => 'defence-procurement-deals',
                    'Military & National Honours' => 'military-national-honours',
                    'General Defence' => 'general-defence',
                ]
            ],
            'National' => [
                'name' => 'National Affairs',
                'slug' => 'national',
                'icon' => 'fa-flag',
                'badge_bg' => '#dcfce7',
                'badge_color' => '#166534',
                'subcategories' => [
                    'Polity & Governance' => 'polity-governance',
                    'Government Schemes & Initiatives' => 'government-schemes-initiatives',
                    'Infrastructure & Transport' => 'infrastructure-transport',
                    'General National Affairs' => 'general-national-affairs',
                ]
            ],
            'International' => [
                'name' => 'International Affairs',
                'slug' => 'international',
                'icon' => 'fa-globe',
                'badge_bg' => '#e0e7ff',
                'badge_color' => '#3730a3',
                'subcategories' => [
                    'India–World Relations' => 'india-world-relations',
                    'International Organisations' => 'international-organisations',
                    'Summits & Conferences' => 'summits-conferences',
                    'Global Geopolitics' => 'global-geopolitics',
                ]
            ],
            'Science & Tech' => [
                'name' => 'Science & Tech',
                'slug' => 'science-tech',
                'icon' => 'fa-microchip',
                'badge_bg' => '#f3e8ff',
                'badge_color' => '#6b21a8',
                'subcategories' => [
                    'Space & Astronomy' => 'space-astronomy',
                    'Health & Medical Science' => 'health-medical-science',
                    'Cyber Security & Digital India' => 'cyber-security-digital-india',
                    'General Science & Innovation' => 'general-science-innovation',
                ]
            ],
            'Economy' => [
                'name' => 'Economy & Finance',
                'slug' => 'economy',
                'icon' => 'fa-chart-line',
                'badge_bg' => '#fee2e2',
                'badge_color' => '#991b1b',
                'subcategories' => [
                    'Banking & Financial System' => 'banking-financial-system',
                    'Economic Policy & Trade' => 'economic-policy-trade',
                    'Agriculture & Rural Development' => 'agriculture-rural-development',
                ]
            ],
            'Environment' => [
                'name' => 'Environment & Ecology',
                'slug' => 'environment',
                'icon' => 'fa-leaf',
                'badge_bg' => '#ccfbf1',
                'badge_color' => '#115e59',
                'subcategories' => [
                    'Biodiversity & Wildlife' => 'biodiversity-wildlife',
                    'Climate Change & Energy' => 'climate-change-energy',
                    'General Environment' => 'general-environment',
                ]
            ],
            'Sports' => [
                'name' => 'Sports & Games',
                'slug' => 'sports',
                'icon' => 'fa-trophy',
                'badge_bg' => '#ffedd5',
                'badge_color' => '#9a3412',
                'subcategories' => [
                    'Olympics & Asian Games' => 'olympics-asian-games',
                    'Cricket & Ball Sports' => 'cricket-ball-sports',
                    'Tournaments, Medals & Cups' => 'tournaments-medals-cups',
                    'General Sports' => 'general-sports',
                ]
            ],
            'Awards & Persons' => [
                'name' => 'Awards & Persons',
                'slug' => 'awards-persons',
                'icon' => 'fa-medal',
                'badge_bg' => '#fef9c3',
                'badge_color' => '#854d0e',
                'subcategories' => [
                    'Awards & Honours' => 'awards-honours',
                    'Appointments & Resignations' => 'appointments-resignations',
                    'Important Personalities & Obituaries' => 'important-personalities-obituaries',
                    'Important Days & Events' => 'important-days-events',
                    'Books & Literature' => 'books-literature',
                    'Reports, Indices & Rankings' => 'reports-indices-rankings',
                    'Culture, Heritage & GI Tags' => 'culture-heritage-gi-tags',
                ]
            ]
        ];

        $slugMap = [
            'defence' => 'Defence',
            'national' => 'National',
            'international' => 'International',
            'science-tech' => 'Science & Tech',
            'science-and-tech' => 'Science & Tech',
            'economy' => 'Economy',
            'environment' => 'Environment',
            'sports' => 'Sports',
            'awards-persons' => 'Awards & Persons',
            'awards' => 'Awards & Persons',
            'all' => 'All'
        ];

        // Build flat subcategory slug to name lookup map
        $subcategorySlugMap = [];
        foreach ($categoryTree as $catKey => $catData) {
            foreach ($catData['subcategories'] as $subName => $subSlug) {
                $subcategorySlugMap[strtolower($subSlug)] = $subName;
            }
        }

        // Determine Category
        if ($categorySlug && isset($slugMap[strtolower($categorySlug)])) {
            $category = $slugMap[strtolower($categorySlug)];
        } else {
            $categoryParam = $request->query('category', 'All');
            $category = $slugMap[strtolower($categoryParam)] ?? $categoryParam;
        }

        // Determine Subcategory
        $subcategory = null;
        if ($subcategorySlug && isset($subcategorySlugMap[strtolower($subcategorySlug)])) {
            $subcategory = $subcategorySlugMap[strtolower($subcategorySlug)];
        } else {
            $subcategoryParam = $request->query('subcategory');
            if ($subcategoryParam && isset($subcategorySlugMap[strtolower($subcategoryParam)])) {
                $subcategory = $subcategorySlugMap[strtolower($subcategoryParam)];
            } elseif ($subcategoryParam) {
                $subcategory = $subcategoryParam;
            }
        }

        $search = $request->query('search');
        $datePreset = $request->query('date_preset');
        $fromDate = $request->query('from_date');
        $toDate = $request->query('to_date');

        $query = DB::connection('senaprep_backend')
            ->table('current_affairs');

        if ($category && strtolower($category) !== 'all') {
            $query->where('category', 'LIKE', '%' . $category . '%');
        }

        if ($subcategory) {
            $query->where('subcategory', $subcategory);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', '%' . $search . '%')
                  ->orWhere('summary', 'LIKE', '%' . $search . '%')
                  ->orWhere('source', 'LIKE', '%' . $search . '%');
            });
        }

        if ($datePreset) {
            if ($datePreset == 'today') {
                $query->whereDate('event_date', now()->format('Y-m-d'));
            } elseif ($datePreset == '7days') {
                $query->where('event_date', '>=', now()->subDays(7)->format('Y-m-d'));
            } elseif ($datePreset == '30days') {
                $query->where('event_date', '>=', now()->subDays(30)->format('Y-m-d'));
            } elseif ($datePreset == '3months') {
                $query->where('event_date', '>=', now()->subMonths(3)->format('Y-m-d'));
            }
        } else {
            if ($fromDate) {
                $query->where('event_date', '>=', $fromDate);
            }
            if ($toDate) {
                $query->where('event_date', '<=', $toDate);
            }
        }

        $queryParams = [];
        if ($search) { $queryParams['search'] = $search; }
        if ($datePreset) { $queryParams['date_preset'] = $datePreset; }
        if ($fromDate) { $queryParams['from_date'] = $fromDate; }
        if ($toDate) { $queryParams['to_date'] = $toDate; }

        $items = $query->orderBy('event_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(12);

        if (!empty($queryParams)) {
            $items->appends($queryParams);
        }

        // Attach dynamic context-aware exam intelligence (MCQs, options, SSB frameworks)
        foreach ($items as $item) {
            $item->intel = \App\Helpers\CurrentAffairsIntelligenceHelper::generateIntelligence($item);
        }

        $breakingNews = DB::connection('senaprep_backend')
            ->table('current_affairs')
            ->orderBy('event_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        $currentSlug = strtolower(array_search($category, $slugMap) ?: 'all');
        $currentSubcategorySlug = $subcategory ? (array_search($subcategory, $subcategorySlugMap) ?: Str::slug($subcategory)) : null;

        // Subcategory item counts for active category filter bar
        $countsQuery = DB::connection('senaprep_backend')->table('current_affairs');
        if ($category && strtolower($category) !== 'all') {
            $countsQuery->where('category', 'LIKE', '%' . $category . '%');
        }
        $subcategoryCounts = $countsQuery->select('subcategory', DB::raw('count(*) as count'))
            ->groupBy('subcategory')
            ->pluck('count', 'subcategory')
            ->toArray();

        return view('current_affairs', compact(
            'items',
            'category',
            'subcategory',
            'search',
            'breakingNews',
            'currentSlug',
            'currentSubcategorySlug',
            'categorySlug',
            'subcategorySlug',
            'categoryTree',
            'subcategoryCounts',
            'datePreset',
            'fromDate',
            'toDate'
        ));
    }
}
