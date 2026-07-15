@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'PYQs' => route('pyqs.index')
        ])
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
    .pyq-chapter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 25px;
    }
    .pyq-chapter-card {
        background: var(--white);
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.01);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .pyq-chapter-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        border-color: var(--primary-color);
    }
    .pyq-chapter-body {
        padding: 24px;
        flex-grow: 1;
    }
    .pyq-chapter-body h3 {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--primary-color);
        margin: 0 0 8px 0;
        line-height: 1.4;
    }
    .pyq-chapter-meta {
        font-size: 0.8rem;
        color: var(--text-secondary);
        font-weight: 600;
        display: block;
        margin-bottom: 15px;
    }
    .pyq-chapter-topics-list {
        display: flex;
        flex-direction: column;
        gap: 6px;
        border-top: 1px dashed #edf2f7;
        padding-top: 12px;
    }
    .pyq-mini-topic-link {
        font-size: 0.8rem;
        color: #4a5568;
        text-decoration: none;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
        transition: color 0.2s;
    }
    .pyq-mini-topic-link:hover {
        color: var(--primary-color);
    }
    .pyq-chapter-footer {
        background: #f8fafc;
        border-top: 1px solid #edf2f7;
        padding: 15px 24px;
        text-align: center;
    }
    .pyq-view-questions-btn {
        color: var(--primary-color);
        font-weight: 700;
        font-size: 0.88rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: color 0.2s;
    }
    .pyq-view-questions-btn:hover {
        color: var(--accent-gold);
    }
    .pyq-no-questions-btn {
        color: var(--text-secondary);
        font-size: 0.88rem;
        font-style: italic;
    }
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
        background: var(--primary-color) !important;
        color: #ffffff !important;
        border-color: var(--primary-color);
        box-shadow: 0 4px 14px rgba(15, 37, 75, 0.25);
        transform: translateY(-1px);
    }
    .subject-tab-content {
        display: none;
    }
    .subject-tab-content.active {
        display: block;
        animation: fadeIn 0.3s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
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
        .pyq-chapter-card { break-inside: avoid; }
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
                        Practice solved UPSC NDA previous year questions (PYQs) online. Select a subject and chapter below to test your speed, view step-by-step logic, and check answer keys.
                    </p>
                </div>

                <!-- Subject Tabs Navigation -->
                <div class="subject-tabs">
                    @foreach($courses as $idx => $course)
                        <button class="tab-btn {{ $idx === 0 ? 'active' : '' }}" onclick="switchSubjectTab('subject-tab-{{ $course->id }}', this)">
                            {{ $course->name }}
                        </button>
                    @endforeach
                </div>

                <!-- Tabs Contents -->
                @foreach($courses as $idx => $course)
                    <div class="subject-tab-content {{ $idx === 0 ? 'active' : '' }}" id="subject-tab-{{ $course->id }}">
                        <div class="pyq-chapter-grid">
                            @php
                                $courseChapters = $chapters->get($course->id) ?? collect();
                            @endphp
                            @if(count($courseChapters) > 0)
                                @foreach($courseChapters as $chapter)
                                    @php
                                        $chapterTopics = $topics->get($chapter->id) ?? collect();
                                        $firstTopic = $chapterTopics->first();
                                    @endphp
                                    <div class="pyq-chapter-card">
                                        <div class="pyq-chapter-body">
                                            <h3>{{ $chapter->name }}</h3>
                                            <span class="pyq-chapter-meta">{{ count($chapterTopics) }} Solved Topics</span>
                                            
                                            @if(count($chapterTopics) > 0)
                                                <div class="pyq-chapter-topics-list">
                                                    @foreach($chapterTopics as $t)
                                                        <a href="{{ route('qbank.topic', $t->id) }}" class="pyq-mini-topic-link">
                                                            <i class="far fa-file-alt" style="margin-right: 4px; color: var(--accent-gold);"></i> {{ $t->topic }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="pyq-chapter-footer">
                                            @if($firstTopic)
                                                <a href="{{ route('qbank.topic', $firstTopic->id) }}" class="pyq-view-questions-btn">
                                                    View Questions <i class="fas fa-arrow-right" style="margin-left: 6px; font-size: 0.8rem;"></i>
                                                </a>
                                            @else
                                                <span class="pyq-no-questions-btn">No Questions</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div style="grid-column: 1/-1; text-align: center; padding: 40px; color: var(--text-secondary); font-style: italic;">
                                    No solved PYQ chapters registered for this subject yet.
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                <!-- Full Year Paper Selection Form -->
                <div style="background: var(--white); border-radius: 12px; border: 1px solid #edf2f7; padding: clamp(20px, 5vw, 35px); box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-top: 50px;">
                    <h3 style="color: var(--primary-color); font-weight: 800; margin-bottom: 20px; font-size: 1.3rem; border-bottom: 2px solid #edf2f7; padding-bottom: 12px; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-search" style="color: var(--accent-gold);"></i> Search Full Year-wise Solved PYQs
                    </h3>
                    <form action="{{ route('pyqs.show') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; align-items: end;">
                        <!-- Select Year -->
                        <div>
                            <label for="year" style="display: block; font-weight: 700; margin-bottom: 8px; color: var(--text-primary); font-size: 0.88rem;">Select Year</label>
                            <select name="year" id="year" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e0; border-radius: 6px; font-size: 0.95rem; color: var(--text-primary); background-color: var(--white);">
                                <option value="" disabled selected>Choose Year</option>
                                <option value="2026">2026</option>
                                <option value="2025">2025</option>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                                <option value="2022">2022</option>
                                <option value="2021">2021</option>
                                <option value="2020">2020</option>
                            </select>
                        </div>

                        <!-- Select Subject -->
                        <div>
                            <label for="subject" style="display: block; font-weight: 700; margin-bottom: 8px; color: var(--text-primary); font-size: 0.88rem;">Select Subject</label>
                            <select name="subject" id="subject" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e0; border-radius: 6px; font-size: 0.95rem; color: var(--text-primary); background-color: var(--white);">
                                <option value="" disabled selected>Choose Subject</option>
                                <option value="Mathematics">Mathematics</option>
                                <option value="General Ability">General Ability Test (GAT)</option>
                            </select>
                        </div>

                        <!-- Select Exam -->
                        <div>
                            <label for="exam" style="display: block; font-weight: 700; margin-bottom: 8px; color: var(--text-primary); font-size: 0.88rem;">Select Exam Edition</label>
                            <select name="exam" id="exam" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e0; border-radius: 6px; font-size: 0.95rem; color: var(--text-primary); background-color: var(--white);">
                                <option value="" disabled selected>Choose Exam</option>
                                <option value="NDA 1">NDA 1 (April Session)</option>
                                <option value="NDA 2">NDA 2 (September Session)</option>
                            </select>
                        </div>

                        <div>
                            <button type="submit" class="btn btn-primary w-100" style="padding: 12px 24px; font-weight: 700; font-size: 0.95rem; height: 48px; justify-content: center;">
                                <i class="fas fa-bolt" style="margin-right: 6px;"></i> Load solved paper
                            </button>
                        </div>
                    </form>

                    <!-- Quick links -->
                    <div style="margin-top: 30px;">
                        <h4 style="color: var(--primary-color); font-weight: 700; font-size: 1rem; margin-bottom: 12px;">
                            Quick Access Solved Papers
                        </h4>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 12px;">
                            @foreach($quickLinks as $link)
                                <a href="{{ route('pyqs.show', ['year' => $link['year'], 'subject' => $link['subject'], 'exam' => $link['exam']]) }}" 
                                   style="color: var(--primary-color); text-decoration: none; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; gap: 8px; padding: 10px; border-radius: 6px; border: 1px solid #edf2f7; background: #f8fafc; transition: all 0.2s ease;">
                                    <i class="fas fa-chevron-right" style="color: var(--accent-gold); font-size: 0.75rem;"></i>
                                    {{ $link['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Download App Banner -->
                <div class="qbank-cta">
                    <h2 style="color: var(--accent-gold); margin-bottom: 12px; font-size: 1.8rem; font-weight: 800; border: none; padding-bottom: 0;">
                        Solve 10+ Years of Full PYQs Offline
                    </h2>
                    <p style="margin-bottom: 25px; color: #cbd5e0; font-size: 1rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                        Download the free SenaPrep mobile app to attempt authentic PYQs under actual test conditions with countdown timers, analytics, and instant GAT leaderboard rankings.
                    </p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="padding: 12px 30px; font-weight: 700;">
                        <i class="fab fa-google-play" style="margin-right: 8px;"></i> Download SenaPrep Mobile App
                    </a>
                </div>

                <!-- FAQ Section for SEO Rich Snippets -->
                <div style="background: var(--white); padding: clamp(20px, 5vw, 40px); border-radius: 12px; border: 1px solid #edf2f7; box-shadow: 0 5px 15px rgba(0,0,0,0.01); margin-top: 50px;">
                    <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.6rem; text-align: center; margin-bottom: 30px;">NDA Previous Year Questions FAQ</h2>
                    
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div>
                            <h4 style="color: var(--primary-color); font-weight: 700; margin-bottom: 8px;">1. Are these PYQs official UPSC questions?</h4>
                            <p style="color: #4a5568; line-height: 1.6; margin-bottom: 0;">Yes, all questions shown on SenaPrep are retrieved directly from the official UPSC NDA previous year papers. The solutions and explanations have been curated by our expert SenaPrep exam faculty.</p>
                        </div>
                        <div style="border-top: 1px solid #edf2f7; padding-top: 20px;">
                            <h4 style="color: var(--primary-color); font-weight: 700; margin-bottom: 8px;">2. How does solving PYQs help in the NDA written exam?</h4>
                            <p style="color: #4a5568; line-height: 1.6; margin-bottom: 0;">PYQs help you understand the exam pattern, the distribution of marks, and the types of questions UPSC typically asks. For instance, Calculus holds a 20-25 question weightage, and Trigonometry holds 15-20 questions. Practicing PYQs helps you master these high-yield topics.</p>
                        </div>
                        <div style="border-top: 1px solid #edf2f7; padding-top: 20px;">
                            <h4 style="color: var(--primary-color); font-weight: 700; margin-bottom: 8px;">3. Can I take the full PYQ test with timers?</h4>
                            <p style="color: #4a5568; line-height: 1.6; margin-bottom: 0;">To simulate the actual exam hall experience, you can download the SenaPrep Android App. The app offers full-length PYQ tests with a countdown timer, automatic scoring, and detailed performance insights.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function switchSubjectTab(tabId, btnEl) {
        // Deactivate all tabs
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.subject-tab-content').forEach(content => content.classList.remove('active'));

        // Activate selected tab
        btnEl.classList.add('active');
        document.getElementById(tabId).classList.add('active');
    }
</script>
@endsection
