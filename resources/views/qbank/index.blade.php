@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Question Bank' => route('qbank.index')
        ]),
        App\Helpers\SEOHelper::getWebsiteSchema(),
        App\Helpers\SEOHelper::getEducationalOrganizationSchema()
    ];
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
    /* Subject Tabs */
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
    .subject-tabs::-webkit-scrollbar { display: none; }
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

    /* Chapter grid inside each subject tab */
    .qbank-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin-top: 0;
    }
    .subject-card {
        background: var(--white);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }
    .subject-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.06);
        border-color: var(--primary-color);
    }
    .subject-header {
        padding: 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .subject-icon {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        background: rgba(26, 54, 93, 0.06);
        color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        transition: all 0.3s;
    }
    .subject-card:hover .subject-icon {
        background: var(--primary-color);
        color: var(--white);
        transform: scale(1.05);
    }
    .subject-info h2 {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--primary-color);
        margin: 0 0 2px 0;
    }
    .subject-info span {
        font-size: 0.78rem;
        color: var(--text-secondary);
        font-weight: 500;
    }
    .chapter-list {
        padding: 15px;
        max-height: 400px;
        overflow-y: auto;
    }
    .chapter-item {
        margin-bottom: 10px;
        border-radius: 8px;
        border: 1px solid #edf2f7;
        background: #fdfdfd;
        overflow: hidden;
    }
    .chapter-toggle {
        width: 100%;
        padding: 10px 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: none;
        border: none;
        text-align: left;
        cursor: pointer;
        outline: none;
        transition: background 0.2s;
    }
    .chapter-toggle:hover {
        background: #f7fafc;
    }
    .chapter-name {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
        line-height: 1.4;
    }
    .chapter-chevron {
        font-size: 0.75rem;
        color: var(--text-secondary);
        transition: transform 0.3s ease;
    }
    .chapter-item.active .chapter-chevron {
        transform: rotate(180deg);
    }
    .topic-list {
        display: none;
        padding: 8px 12px 12px 28px;
        background: var(--white);
        border-top: 1px dashed #edf2f7;
        list-style: none;
        margin: 0;
    }
    .chapter-item.active .topic-list {
        display: block;
        animation: slideDown 0.3s ease-out;
    }
    .topic-item {
        margin-bottom: 6px;
    }
    .topic-link {
        color: #4a5568;
        font-size: 0.82rem;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
        font-weight: 500;
    }
    .topic-link::before {
        content: '•';
        color: var(--accent-gold);
        font-weight: bold;
    }
    .topic-link:hover {
        color: var(--primary-color);
        padding-left: 5px;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .qbank-cta {
        background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%);
        color: var(--white);
        padding: 40px;
        border-radius: 12px;
        text-align: center;
        margin-top: 50px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 1px solid rgba(255,255,255,0.05);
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
        .silo-content h1 { font-size: 1.7rem !important; }
        .silo-content h2 { font-size: 1.25rem !important; }
        .silo-content div[style*="padding: 40px"] { padding: 25px 20px !important; }
        .qbank-cta { padding: 30px 20px !important; }
        .qbank-cta h2 { font-size: 1.4rem !important; }
        .subject-card { break-inside: avoid; }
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
                <div style="background: var(--white); padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eee; margin-bottom: 30px;">
                    <h1 style="color: var(--primary-color); font-size: 2.2rem; font-weight: 800; line-height: 1.2; margin-bottom: 15px;">{{ $siloData['h1'] }}</h1>
                    <p class="lead" style="font-size: 1.1rem; color: #4a5568; line-height: 1.7; margin-bottom: 0;">
                        Maximize your UPSC National Defence Academy (NDA) score with our comprehensive chapter-wise, topic-wise interactive practice question bank.
                    </p>
                </div>

                <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.5rem; margin-top: 40px; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px;">
                    Select a Subject &amp; Chapter to Begin
                </h2>
                <p style="color: var(--text-secondary); margin-top: 10px; margin-bottom: 5px; font-size: 0.95rem;">
                    Click on any chapter below to view sub-topics and solve official UPSC NDA syllabus practice problems.
                </p>

                {{-- Subject Tabs --}}
                <div class="subject-tabs">
                    @foreach($courses as $index => $course)
                        @php
                            $courseChapters = $chapters->get($course->id) ?? collect();
                            $totalTopicsCount = $courseChapters->sum(fn($ch) => count($topics->get($ch->id) ?? collect()));
                        @endphp
                        <button
                            class="tab-btn {{ $index === 0 ? 'active' : '' }}"
                            onclick="switchSubject({{ $course->id }})"
                            id="tab-btn-{{ $course->id }}"
                        >
                            {{ $course->name }}
                            <span style="font-size:0.75rem; opacity:0.75; margin-left:4px;">({{ $totalTopicsCount }})</span>
                        </button>
                    @endforeach
                </div>

                {{-- Tab content panels --}}
                @foreach($courses as $index => $course)
                    @php
                        $courseChapters = $chapters->get($course->id) ?? collect();
                        // Icon per subject
                        $icon = 'fa-book-open';
                        if (str_contains(strtolower($course->name), 'math'))        { $icon = 'fa-calculator'; }
                        elseif (str_contains(strtolower($course->name), 'science')) { $icon = 'fa-microscope'; }
                        elseif (str_contains(strtolower($course->name), 'physics')) { $icon = 'fa-atom'; }
                        elseif (str_contains(strtolower($course->name), 'chemistry')){ $icon = 'fa-flask'; }
                        elseif (str_contains(strtolower($course->name), 'english'))  { $icon = 'fa-spell-check'; }
                        elseif (str_contains(strtolower($course->name), 'knowledge')){ $icon = 'fa-globe'; }
                    @endphp

                    <div class="subject-content" id="subject-{{ $course->id }}" style="display: {{ $index === 0 ? 'block' : 'none' }};">
                        @if(count($courseChapters) > 0)
                            <div class="qbank-grid">
                                @foreach($courseChapters as $chapter)
                                    @php $chapterTopics = $topics->get($chapter->id) ?? collect(); @endphp
                                    <div class="subject-card">
                                        <div class="subject-header">
                                            <div class="subject-icon">
                                                <i class="fas {{ $icon }}"></i>
                                            </div>
                                            <div class="subject-info">
                                                <h2>{{ $chapter->name }}</h2>
                                                <span>{{ count($chapterTopics) }} Topics</span>
                                            </div>
                                        </div>
                                        <div class="chapter-list">
                                            @if(count($chapterTopics) > 0)
                                                <ul class="topic-list" style="display:block; padding: 12px 12px 12px 24px; border-top: none; animation: none;">
                                                    @foreach($chapterTopics as $topic)
                                                        <li class="topic-item">
                                                            <a href="{{ Route::has('qbank.seo_topic') ? route('qbank.seo_topic', ['courseSlug' => \Illuminate\Support\Str::slug($course->name), 'chapterSlug' => \Illuminate\Support\Str::slug($chapter->name), 'topicSlug' => \Illuminate\Support\Str::slug($topic->topic)]) : url('/nda-question-bank/' . $topic->id) }}" class="topic-link">
                                                                {{ $topic->topic }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <p style="font-size: 0.85rem; color: var(--text-secondary); font-style: italic; text-align: center; padding: 20px;">
                                                    No topics available yet.
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div style="text-align: center; padding: 50px 20px; background: var(--white); border-radius: 8px; border: 1px dashed #cbd5e1; color: var(--text-secondary);">
                                <i class="fas fa-book-open" style="font-size: 2.5rem; color: #cbd5e1; margin-bottom: 15px; display: block;"></i>
                                <p style="font-style: italic; margin-bottom: 0;">No chapters registered for this subject yet.</p>
                            </div>
                        @endif
                    </div>
                @endforeach

                <!-- Download App Banner -->
                <div class="qbank-cta">
                    <h2 style="color: var(--accent-gold); margin-bottom: 12px; font-size: 1.8rem; font-weight: 800; border: none; padding-bottom: 0;">
                        Solve 10,000+ More UPSC NDA Practice Questions
                    </h2>
                    <p style="margin-bottom: 25px; color: #cbd5e0; font-size: 1rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                        Download the free SenaPrep mobile app to unlock detailed analytics, mock exams, bookmark lists, offline study modes, and daily competitive leaderboards.
                    </p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="padding: 12px 30px; font-weight: 700;">
                        <i class="fab fa-google-play" style="margin-right: 8px;"></i> Download SenaPrep Mobile App
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function switchSubject(courseId) {
        // Deactivate all tabs
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        // Hide all subject panels
        document.querySelectorAll('.subject-content').forEach(panel => panel.style.display = 'none');
        // Activate clicked tab
        const btn = document.getElementById('tab-btn-' + courseId);
        if (btn) btn.classList.add('active');
        // Show selected panel
        const panel = document.getElementById('subject-' + courseId);
        if (panel) panel.style.display = 'block';
    }
</script>
@endsection
