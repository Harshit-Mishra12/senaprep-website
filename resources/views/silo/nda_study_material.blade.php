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

    /* Tabs and Content Cards */
    .subject-tabs {
        display: flex;
        gap: 6px;
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 30px;
        overflow-x: auto;
        padding-bottom: 10px;
        -webkit-overflow-scrolling: touch;
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .subject-tabs::-webkit-scrollbar {
        display: none;
    }
    .tab-btn {
        background: #f1f5f9;
        border: 1.5px solid #e2e8f0;
        border-radius: 30px;
        padding: 9px 22px;
        font-weight: 700;
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.22s ease;
        white-space: nowrap;
        font-size: 0.9rem;
        flex-shrink: 0;
        letter-spacing: 0.01em;
    }
    .tab-btn:hover {
        background: #e2e8f0;
        color: var(--primary-color);
        border-color: #c8d2dc;
    }
    .tab-btn.active {
        background: var(--primary-color);
        color: #ffffff;
        border-color: var(--primary-color);
        box-shadow: 0 4px 14px rgba(15, 37, 75, 0.25);
        transform: translateY(-1px);
    }

    .chapter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }
    .chapter-card {
        background: var(--white);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .chapter-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.06);
        border-color: var(--primary-color);
    }
    .chapter-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-color), var(--accent-gold));
        opacity: 0;
        transition: opacity 0.3s;
    }
    .chapter-card:hover::before {
        opacity: 1;
    }
    .chapter-card h3 {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 8px;
    }
    .topic-list {
        list-style: none;
        padding: 0;
        margin: 15px 0 20px 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .topic-item a {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        color: #4a5568;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .topic-item a:hover {
        color: var(--primary-color);
        text-decoration: underline;
    }
    .topic-item i {
        font-size: 0.75rem;
        color: var(--accent-gold);
    }

    /* Curated Material Grid */
    .curated-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    .curated-card {
        background: linear-gradient(145deg, #ffffff, #f7fafc);
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.01);
        transition: all 0.2s;
    }
    .curated-card:hover {
        border-color: var(--accent-gold);
        box-shadow: 0 6px 15px rgba(0,0,0,0.04);
    }
    .curated-icon {
        background: rgba(229, 180, 26, 0.1);
        color: var(--accent-gold);
        width: 48px;
        height: 48px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }
    .curated-content h4 {
        margin: 0 0 6px 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--primary-color);
    }
    .curated-content p {
        margin: 0 0 12px 0;
        font-size: 0.85rem;
        color: var(--text-secondary);
        line-height: 1.4;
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
        .curated-card {
            padding: 15px;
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
                
                <div class="sidebar-card" style="margin-top: 20px; background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); border: none;">
                    <h3 style="color: var(--accent-gold); border-color: var(--accent-gold);">Practice Offline</h3>
                    <p style="font-size: 0.85rem; color: #cbd5e0; margin-bottom: 15px; line-height: 1.6;">Practice 10,000+ chapter-wise questions, attempt full mock tests, and get real-time analytical reports on the SenaPrep App.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm w-100" style="font-weight: 700; text-align: center;"><i class="fab fa-google-play" style="margin-right: 5px;"></i> Install Free App</a>
                </div>
            </aside>
            
            <!-- Main Content Area -->
            <div class="silo-content">
                <!-- Header Banner -->
                <div style="background: var(--white); padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eee; margin-bottom: 30px;">
                    <span class="badge" style="background-color: var(--accent-gold); color: var(--primary-color); font-weight: 700; font-size: 0.75rem; padding: 4px 10px; border-radius: 4px; text-transform: uppercase;">NDA Syllabus Mapped</span>
                    <h1 style="color: var(--primary-color); font-size: 2.2rem; font-weight: 800; line-height: 1.2; margin-top: 10px; margin-bottom: 15px;">{{ $siloData['h1'] }}</h1>
                    <p class="lead" style="font-size: 1.05rem; color: #4a5568; line-height: 1.7; margin-bottom: 0;">
                        Get high-yield revision notes, formula cheat sheets, and subject-wise study material mapped to the latest UPSC NDA exam syllabus. Tap on subjects and chapters to access topic breakdowns and interactive practice sets.
                    </p>
                </div>

                <!-- Curated PDFs and Revision Sheets Section -->
                @if(!empty($siloData['pillars']) || !empty($siloData['supporting']))
                    <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.4rem; margin-top: 30px; margin-bottom: 20px;">Premium Formula Cheat Sheets & Study Guides</h2>
                    <div class="curated-grid">
                        @if(!empty($siloData['pillars']))
                            @foreach($siloData['pillars'] as $slug => $article)
                                <div class="curated-card">
                                    <div class="curated-icon"><i class="fas fa-file-pdf"></i></div>
                                    <div class="curated-content">
                                        <h4>{{ $article['h1'] }}</h4>
                                        <p>{{ Str::limit($article['meta_description'], 90) }}</p>
                                        <a href="{{ route('silo.article', [$siloData['slug'], $slug]) }}" style="font-size: 0.85rem; font-weight: 700; color: var(--primary-color); text-decoration: none; display: flex; align-items: center; gap: 5px;">
                                            Read Study Guide <i class="fas fa-arrow-right" style="font-size: 0.7rem;"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        @if(!empty($siloData['supporting']))
                            @foreach($siloData['supporting'] as $slug => $article)
                                <div class="curated-card">
                                    <div class="curated-icon" style="background: rgba(49, 130, 206, 0.1); color: #3182ce;"><i class="fas fa-book-open"></i></div>
                                    <div class="curated-content">
                                        <h4>{{ $article['h1'] }}</h4>
                                        <p>{{ Str::limit($article['meta_description'], 90) }}</p>
                                        <a href="{{ route('silo.article', [$siloData['slug'], $slug]) }}" style="font-size: 0.85rem; font-weight: 700; color: #3182ce; text-decoration: none; display: flex; align-items: center; gap: 5px;">
                                            Revise Online <i class="fas fa-arrow-right" style="font-size: 0.7rem;"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endif

                <!-- Dynamic Subject and Chapters Section -->
                <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.4rem; margin-top: 40px; margin-bottom: 20px; border-top: 1px solid #e2e8f0; padding-top: 30px;">Subject-wise Revision Notes & Chapter Lists</h2>
                
                <!-- Subject Tabs -->
                <div class="subject-tabs">
                    @foreach($courses as $index => $course)
                        <button class="tab-btn {{ $index === 0 ? 'active' : '' }}" onclick="switchSubject({{ $course->id }})" id="tab-btn-{{ $course->id }}">
                            {{ $course->name }}
                        </button>
                    @endforeach
                </div>

                <!-- Tab Contents -->
                @foreach($courses as $index => $course)
                    <div class="subject-content {{ $index === 0 ? 'active' : '' }}" id="subject-{{ $course->id }}" style="display: {{ $index === 0 ? 'block' : 'none' }};">
                        @if(isset($chapters[$course->id]) && count($chapters[$course->id]) > 0)
                            <div class="chapter-grid">
                                @foreach($chapters[$course->id] as $chapter)
                                    <div class="chapter-card">
                                        <div>
                                            <h3>{{ $chapter->name }}</h3>
                                            <span style="font-size: 0.8rem; color: var(--text-secondary); background: #f7fafc; padding: 2px 8px; border-radius: 4px; border: 1px solid #edf2f7;">
                                                {{ isset($topics[$chapter->id]) ? count($topics[$chapter->id]) : 0 }} Topics Included
                                            </span>

                                            <!-- Topic List Preview -->
                                            <ul class="topic-list">
                                                @if(isset($topics[$chapter->id]) && count($topics[$chapter->id]) > 0)
                                                    @foreach($topics[$chapter->id] as $topic)
                                                        <li class="topic-item">
                                                            <a href="{{ route('qbank.topic', $topic->id) }}">
                                                                <i class="fas fa-chevron-right"></i> {{ $topic->topic }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                @else
                                                    <li style="font-size: 0.85rem; color: var(--text-secondary); font-style: italic;">No topics available yet.</li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div style="text-align: center; padding: 50px 20px; background: var(--white); border-radius: 8px; border: 1px dashed #cbd5e1; color: var(--text-secondary);">
                                <i class="fas fa-book-open" style="font-size: 2.5rem; color: #cbd5e1; margin-bottom: 15px; display: block;"></i>
                                <p style="font-style: italic; margin-bottom: 0;">No study chapters registered for this subject yet. We are actively updating our notes!</p>
                            </div>
                        @endif
                    </div>
                @endforeach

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

<script>
    function switchSubject(courseId) {
        // Deactivate all tabs and tab contents
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelectorAll('.subject-content').forEach(content => {
            content.style.display = 'none';
        });

        // Activate selected tab and contents
        const activeBtn = document.getElementById('tab-btn-' + courseId);
        if (activeBtn) activeBtn.classList.add('active');

        const activeContent = document.getElementById('subject-' + courseId);
        if (activeContent) {
            activeContent.style.display = 'block';
        }
    }
</script>
@endsection
