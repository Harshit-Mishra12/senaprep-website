@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            $siloData['name'] => route('silo.landing', $siloData['slug'])
        ]),
        App\Helpers\SEOHelper::getWebsiteSchema(),
        App\Helpers\SEOHelper::getEducationalOrganizationSchema()
    ];

    if (!empty($siloData['faqs'])) {
        $schemas[] = App\Helpers\SEOHelper::getFAQSchema($siloData['faqs']);
    }
@endphp

@section('seo')
    <x-seo 
        :title="$siloData['title']"
        :description="$siloData['meta_description']"
        :keywords="$siloData['keywords']"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('content')
<style>
    .silo-layout {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 40px;
        align-items: start;
        min-width: 0;
    }
    .silo-content {
        min-width: 0;
    }
    .silo-sidebar h3 {
        font-size: 1rem;
        color: var(--primary-color);
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid var(--accent-gold);
        padding-bottom: 5px;
        font-weight: 700;
    }
    .sidebar-card {
        background: var(--white);
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        border: 1px solid #eee;
    }
    .sidebar-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .sidebar-links li {
        margin-bottom: 6px;
    }
    .sidebar-links a {
        color: var(--text-primary);
        text-decoration: none;
        font-size: 0.9rem;
        display: block;
        padding: 8px 12px;
        border-radius: 4px;
        transition: all 0.2s ease-in-out;
    }
    .sidebar-links a:hover {
        background: var(--bg-light);
        color: var(--primary-color);
        padding-left: 16px;
    }
    .sidebar-links li.active a {
        background: var(--primary-color);
        color: var(--white);
        font-weight: 600;
    }
    .article-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }
    .article-card {
        background: var(--white);
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        transition: transform 0.2s, box-shadow 0.2s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .article-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        border-color: var(--primary-color);
    }
    @media (max-width: 991px) {
        .silo-layout {
            grid-template-columns: 1fr;
        }
        .silo-sidebar {
            position: relative !important;
            top: 0 !important;
            margin-bottom: 30px;
        }
    }
    @media (max-width: 768px) {
        .silo-content h1 {
            font-size: 1.7rem !important;
        }
        .silo-content h2 {
            font-size: 1.25rem !important;
        }
        .silo-content div[style*="padding: 40px"] {
            padding: 25px 20px !important;
        }
        .cta-banner {
            padding: 30px 20px !important;
        }
        .cta-banner h2 {
            font-size: 1.4rem !important;
        }
    }
</style>

<section class="section-padding" style="margin-top: 70px; background-color: var(--bg-light);">
    <div class="container">
        <!-- Breadcrumbs -->
        <div class="breadcrumbs" style="margin-bottom: 25px; font-size: 0.85rem; color: var(--text-secondary);">
            <a href="{{ route('home') }}" style="color: var(--text-secondary); text-decoration: none;">Home</a> 
            <span style="margin: 0 8px;">&raquo;</span> 
            <span style="color: var(--primary-color); font-weight: 600;">{{ $siloData['name'] }}</span>
        </div>
        
        <div class="silo-layout">
            <!-- Left Sidebar Directory -->
            <aside class="silo-sidebar" style="position: sticky; top: 90px;">
                <div class="sidebar-card">
                    <h3>NDA Resource Hubs</h3>
                    <ul class="sidebar-links" style="max-height: 400px; overflow-y: auto; padding-right: 5px;">
                        @foreach($allSilos as $key => $siloItem)
                            <li class="{{ $siloData['slug'] === $key ? 'active' : '' }}">
                                <a href="{{ route('silo.landing', $key) }}">
                                    {{ $siloItem['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                
                @include('partials.current_affairs_widget')

                <div class="sidebar-card" style="margin-top: 20px; background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); border: none;">
                    <h3 style="color: var(--accent-gold); border-color: var(--accent-gold);">Practice Offline</h3>
                    <p style="font-size: 0.85rem; color: #cbd5e0; margin-bottom: 15px; line-height: 1.6;">Practice 10,000+ chapter-wise questions, attempt full mock tests, and get real-time analytical reports on the SenaPrep App.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm w-100" style="font-weight: 700; text-align: center;"><i class="fab fa-google-play" style="margin-right: 5px;"></i> Install Free App</a>
                </div>
            </aside>
            
            <!-- Main Content Area -->
            <div class="silo-content">
                <div style="background: var(--white); padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eee; margin-bottom: 30px;">
                    <h1 style="color: var(--primary-color); font-size: 2.2rem; font-weight: 800; line-height: 1.2; margin-bottom: 15px;">{{ $siloData['h1'] }}</h1>
                    <p class="lead" style="font-size: 1.1rem; color: #4a5568; line-height: 1.7; margin-bottom: 0;">
                        Welcome to the SenaPrep directory for <strong>{{ $siloData['name'] }}</strong>. Explore topper-recommended study guides, solved test papers, and in-depth syllabus reviews specifically structured for UPSC NDA candidates.
                    </p>
                </div>
                
                <!-- Chapter-wise Question Bank Topics Section -->
                @if(isset($siloChapters) && count($siloChapters) > 0)
                    <div style="margin-top: 30px; margin-bottom: 40px;">
                        <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.5rem; border-bottom: 2px solid var(--accent-gold); padding-bottom: 8px; margin-bottom: 12px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-layer-group" style="color: var(--primary-color);"></i> {{ $siloData['name'] }} Chapters &amp; Question Bank
                        </h2>
                        <p style="color: var(--text-secondary); font-size: 0.95rem; margin-bottom: 20px;">
                            Click on any topic below to attempt live practice questions, view step-by-step solutions, and master {{ $siloData['name'] }} for UPSC NDA 2026.
                        </p>

                        <div class="article-grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
                            @foreach($siloChapters as $chapter)
                                @php
                                    $chapTopics = $siloTopics->get($chapter->id) ?? collect();
                                    $courseObj = isset($courses) ? $courses->firstWhere('id', $chapter->course_id) : null;
                                    $courseName = $courseObj ? $courseObj->name : 'NDA';
                                @endphp
                                <div class="article-card" style="padding: 22px; border-radius: 10px; background: var(--white); border: 1px solid #e2e8f0; display: flex; flex-direction: column; justify-content: space-between;">
                                    <div>
                                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">
                                            <h3 style="font-size: 1.1rem; font-weight: 800; color: var(--primary-color); margin: 0; display: flex; align-items: center; gap: 8px;">
                                                <i class="fas fa-book-open" style="font-size: 0.95rem; color: var(--primary-color);"></i>
                                                {{ $chapter->name }}
                                            </h3>
                                            <span class="badge" style="background: var(--accent-gold); color: var(--primary-color); font-weight: 700; font-size: 0.7rem; padding: 3px 8px; border-radius: 4px; white-space: nowrap;">
                                                {{ count($chapTopics) }} Topics
                                            </span>
                                        </div>

                                        @if(count($chapTopics) > 0)
                                            <ul style="list-style: none; padding: 0; margin: 0;">
                                                @foreach($chapTopics as $topic)
                                                    <li style="margin-bottom: 8px;">
                                                        <a href="{{ Route::has('qbank.seo_topic') ? route('qbank.seo_topic', ['courseSlug' => \Illuminate\Support\Str::slug($courseName), 'chapterSlug' => \Illuminate\Support\Str::slug($chapter->name), 'topicSlug' => \Illuminate\Support\Str::slug($topic->topic)]) : url('/nda-question-bank/' . $topic->id) }}" style="color: #334155; font-size: 0.88rem; text-decoration: none; font-weight: 600; display: flex; align-items: flex-start; gap: 8px; transition: all 0.2s;" onmouseover="this.style.color='var(--primary-color)'; this.style.paddingLeft='4px';" onmouseout="this.style.color='#334155'; this.style.paddingLeft='0';">
                                                            <i class="fas fa-chevron-right" style="font-size: 0.65rem; color: var(--accent-gold); margin-top: 4px;"></i>
                                                            <span>{{ $topic->topic }}</span>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <p style="font-size: 0.85rem; color: var(--text-muted); font-style: italic; margin: 0;">Chapter overview available in Question Bank.</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                
                <!-- Pillar Articles -->
                @if(!empty($siloData['pillars']))
                    <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.5rem; margin-top: 40px; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px;">Pillar Guides & Strategies</h2>
                    <div class="article-grid">
                        @foreach($siloData['pillars'] as $slug => $article)
                            <div class="article-card">
                                <div>
                                    <span class="badge" style="background-color: var(--accent-gold); color: var(--primary-color); font-weight: 700; font-size: 0.7rem; padding: 3px 8px; border-radius: 3px; text-transform: uppercase;">Pillar Study Guide</span>
                                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin-top: 10px; margin-bottom: 12px; line-height: 1.3;">{{ $article['h1'] }}</h3>
                                    <p style="font-size: 0.88rem; color: #718096; line-height: 1.5; margin-bottom: 20px;">{{ Str::limit($article['meta_description'], 110) }}</p>
                                </div>
                                <a href="{{ route('silo.article', [$siloData['slug'], $slug]) }}" style="color: var(--primary-color); font-weight: 700; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 5px;">
                                    Read Strategy <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
                
                <!-- Supporting Articles -->
                @if(!empty($siloData['supporting']))
                    <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.5rem; margin-top: 50px; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px;">In-depth Topics & Solved Sets</h2>
                    <div class="article-grid">
                        @foreach($siloData['supporting'] as $slug => $article)
                            <div class="article-card">
                                <div>
                                    <span class="badge" style="background-color: #e2e8f0; color: var(--primary-color); font-weight: 700; font-size: 0.7rem; padding: 3px 8px; border-radius: 3px; text-transform: uppercase;">Revision Chapter</span>
                                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin-top: 10px; margin-bottom: 12px; line-height: 1.3;">{{ $article['h1'] }}</h3>
                                    <p style="font-size: 0.88rem; color: #718096; line-height: 1.5; margin-bottom: 20px;">{{ Str::limit($article['meta_description'], 110) }}</p>
                                </div>
                                <a href="{{ route('silo.article', [$siloData['slug'], $slug]) }}" style="color: var(--primary-color); font-weight: 700; text-decoration: none; font-size: 0.9rem; display: flex; align-items: center; gap: 5px;">
                                    Practice Questions <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
                
                <!-- FAQ Section -->
                @if(!empty($siloData['faqs']))
                    <div class="faq-section" style="margin-top: 50px; border-top: 1px solid #eee; padding-top: 35px; background: var(--white); padding: 40px; border-radius: 8px; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                        <h2 style="margin-bottom: 25px; color: var(--primary-color); font-weight: 800; border: none; padding-bottom: 0;">Frequently Asked Questions</h2>
                        @foreach($siloData['faqs'] as $faq)
                            <div class="faq-card" style="background: var(--bg-light); padding: 20px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid var(--accent-gold);">
                                <h4 style="margin-bottom: 8px; color: var(--primary-color); font-weight: 700; font-size: 1.05rem;">{{ $faq['question'] }}</h4>
                                <p style="margin-bottom: 0; color: #4a5568; line-height: 1.6;">{{ $faq['answer'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
                
                <!-- Bottom CTA -->
                <div class="cta-banner" style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); padding: 40px; border-radius: 8px; text-align: center; margin-top: 50px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
                    <h2 style="color: var(--accent-gold); margin-bottom: 12px; font-size: 1.8rem; font-weight: 800; border: none; padding-bottom: 0;">Accelerate Your NDA written prep</h2>
                    <p style="margin-bottom: 25px; color: #cbd5e0; font-size: 1rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">Get access to subject-wise structured practice sets, dynamic mock tests, and a daily leaderboard right on your phone.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="padding: 12px 30px; font-weight: 700;"><i class="fab fa-google-play" style="margin-right: 8px;"></i> Download SenaPrep Android App</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
