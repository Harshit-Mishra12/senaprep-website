@extends('layouts.app')

@php
    $allArticles = require config_path('nda_blog.php');
    
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Blog' => route('blog.index'),
            $article['h1'] => route('blog.show', $slug)
        ]),
        App\Helpers\SEOHelper::getArticleSchema(
            $article['title'],
            $article['meta_description'],
            route('blog.show', $slug),
            asset($article['image'] ?? 'assets/images/logo.png'),
            $article['author'] ?? 'SenaPrep Defence Team',
            $article['published_at'] ?? null
        )
    ];

    if (!empty($article['faqs'])) {
        $schemas[] = App\Helpers\SEOHelper::getFAQSchema($article['faqs']);
    }
@endphp

@section('seo')
    <x-seo 
        :title="$article['title']"
        :description="$article['meta_description']"
        :keywords="$article['keywords']"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('content')
<style>
    .blog-details-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 45px;
        align-items: start;
        min-width: 0;
    }
    .article-main {
        background: var(--white);
        padding: 40px;
        border-radius: 8px;
        border: 1px solid #edf2f7;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        min-width: 0;
    }
    .article-header {
        border-bottom: 1px solid #edf2f7;
        padding-bottom: 25px;
        margin-bottom: 30px;
    }
    .article-category {
        display: inline-block;
        background: var(--accent-gold);
        color: var(--primary-color);
        font-weight: 700;
        font-size: 0.75rem;
        padding: 5px 12px;
        border-radius: 4px;
        text-transform: uppercase;
        margin-bottom: 15px;
    }
    .article-title {
        font-size: 2.3rem;
        font-weight: 800;
        color: var(--primary-color);
        line-height: 1.25;
        margin-bottom: 15px;
    }
    .article-meta {
        font-size: 0.85rem;
        color: var(--text-secondary);
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
    .article-body {
        font-size: 1.05rem;
        line-height: 1.8;
        color: #2d3748;
    }
    .article-body h2 {
        color: var(--primary-color);
        font-weight: 800;
        font-size: 1.7rem;
        margin-top: 40px;
        margin-bottom: 15px;
        border-bottom: 2px solid #edf2f7;
        padding-bottom: 10px;
    }
    .article-body h3 {
        color: var(--text-primary);
        font-weight: 700;
        font-size: 1.3rem;
        margin-top: 30px;
        margin-bottom: 12px;
    }
    .article-body p {
        margin-bottom: 20px;
    }
    .article-body ul, .article-body ol {
        margin-left: 25px;
        margin-bottom: 20px;
    }
    .article-body li {
        margin-bottom: 10px;
    }
    .article-body a {
        color: var(--primary-color);
        font-weight: 600;
        text-decoration: underline;
        text-decoration-color: var(--accent-gold);
        text-underline-offset: 3px;
        transition: all 0.2s ease-in-out;
    }
    .article-body a:hover {
        color: var(--accent-gold-dark, #b45309);
        text-decoration-color: var(--primary-color);
    }
    .article-body .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin: 25px 0;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    .article-body table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
        background: var(--white);
        border: 1px solid #e2e8f0;
    }
    .article-body th {
        background-color: var(--primary-color);
        color: var(--white);
        padding: 12px 14px;
        text-align: left;
        font-weight: 700;
        border: 1px solid #cbd5e1;
    }
    .article-body td {
        padding: 12px 14px;
        border: 1px solid #e2e8f0;
        vertical-align: top;
        color: #334155;
    }
    .article-body tr:nth-child(even) {
        background-color: #f8fafc;
    }
    .callout-box {
        background: var(--bg-light);
        border-left: 4px solid var(--accent-gold);
        padding: 20px 24px;
        border-radius: 6px;
        margin: 25px 0;
    }
    .callout-box.info {
        background: #f0fdf4;
        border-left-color: #10b981;
    }
    .callout-box.warning {
        background: #fffbeb;
        border-left-color: #f59e0b;
    }
    .callout-box h4 {
        margin-bottom: 8px;
        color: var(--primary-color);
        font-weight: 800;
        font-size: 1.1rem;
    }
    .formula-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid var(--primary-color);
        padding: 16px 20px;
        border-radius: 6px;
        margin: 20px 0;
    }
    .right-sidebar-card {
        background: var(--white);
        border: 1px solid #edf2f7;
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        margin-bottom: 25px;
    }
    .right-sidebar-card h3 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 15px;
        border-bottom: 2px solid var(--accent-gold);
        padding-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .recent-post-link {
        display: block;
        color: var(--text-primary);
        text-decoration: none;
        font-size: 0.9rem;
        margin-bottom: 12px;
        line-height: 1.4;
        transition: color 0.2s ease;
    }
    .recent-post-link:hover {
        color: var(--primary-color);
        font-weight: 600;
    }
    
    /* Interactive Quiz Widget Styles */
    .option-btn {
        display: flex;
        align-items: center;
        width: 100%;
        text-align: left;
        padding: 14px 20px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: var(--white);
        font-family: inherit;
        font-size: 0.95rem;
        color: var(--text-primary);
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        box-sizing: border-box;
    }
    .option-btn:hover {
        border-color: var(--primary-color);
        background: #f8fafc;
    }
    .option-btn.correct {
        background: #f0fdf4 !important;
        border-color: #10b981 !important;
        color: #15803d !important;
    }
    .option-btn.correct .option-label {
        background: #10b981 !important;
        color: var(--white) !important;
    }
    .option-btn.incorrect {
        background: #fef2f2 !important;
        border-color: #ef4444 !important;
        color: #b91c1c !important;
    }
    .option-btn.incorrect .option-label {
        background: #ef4444 !important;
        color: var(--white) !important;
    }
    .quiz-card {
        clear: both;
        position: relative;
        display: block;
        width: 100%;
    }
    .quiz-card p {
        margin-bottom: 0;
    }
    .quiz-card img,
    .explanation-panel img,
    .quiz-question-text img,
    .option-text img {
        max-width: 100% !important;
        height: auto !important;
        max-height: 350px;
        display: block !important;
        float: none !important;
        clear: both !important;
        margin: 15px auto !important;
    }
    .explanation-panel {
        clear: both;
        overflow: hidden;
        width: 100%;
    }
    .explanation-panel h3 {
        font-size: 1.15rem;
        color: var(--primary-color);
        margin-top: 15px;
        margin-bottom: 10px;
        border-bottom: none !important;
        padding-bottom: 0 !important;
    }
    .explanation-panel ul, .explanation-panel ol {
        margin-left: 20px;
        margin-bottom: 15px;
    }
    
    @media (max-width: 991px) {
        .blog-details-layout {
            grid-template-columns: 1fr;
        }
        .right-sidebar {
            order: 2;
        }
        .article-main {
            order: 1;
        }
    }

    @media (max-width: 767px) {
        .article-main {
            padding: 20px 15px;
        }
        .article-title {
            font-size: 1.6rem;
            line-height: 1.3;
        }
        .option-btn {
            padding: 12px 15px;
            font-size: 0.9rem;
        }
        .breadcrumbs {
            font-size: 0.8rem;
            margin-bottom: 15px;
        }
    }
</style>

<section class="section-padding" style="margin-top: 70px; background-color: var(--bg-light);">
    <div class="container">
        <!-- Breadcrumbs -->
        <div class="breadcrumbs" style="margin-bottom: 25px; font-size: 0.85rem; color: var(--text-secondary);">
            <a href="{{ route('home') }}" style="color: var(--text-secondary); text-decoration: none;">Home</a> 
            <span style="margin: 0 8px;">&raquo;</span> 
            <a href="{{ route('blog.index') }}" style="color: var(--text-secondary); text-decoration: none;">Blog</a> 
            <span style="margin: 0 8px;">&raquo;</span> 
            <span style="color: var(--primary-color); font-weight: 600;">{{ $article['h1'] }}</span>
        </div>

        <div class="blog-details-layout">
            <!-- Left Main Content -->
            <article class="article-main">
                <div class="article-header">
                    <span class="article-category">{{ $article['category'] }}</span>
                    <h1 class="article-title">{{ $article['h1'] }}</h1>
                    <div class="article-meta">
                        <span><i class="far fa-user" style="margin-right: 5px;"></i> By {{ $article['author'] }}</span>
                        <span><i class="far fa-calendar" style="margin-right: 5px;"></i> {{ $article['published_at'] }}</span>
                        <span><i class="far fa-clock" style="margin-right: 5px;"></i> {{ $article['read_time'] }}</span>
                    </div>
                </div>

                @if(!empty($article['image']))
                    <div class="article-featured-image" style="margin-bottom: 30px; border-radius: 8px; overflow: hidden; max-height: 400px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                        <img src="{{ asset($article['image']) }}" alt="{{ $article['h1'] }} - Featured study guide image for SenaPrep UPSC NDA written exam preparation" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                @endif

                <div class="article-body">
                    {!! $article['content_html'] !!}
                </div>

                @if(!empty($questions) && count($questions) > 0)
                    <div class="interactive-quiz-section" style="margin-top: 40px; border-top: 1px solid #edf2f7; padding-top: 35px;">
                        <h2 style="color: var(--primary-color); font-weight: 800; margin-bottom: 10px;">Interactive Practice Quiz</h2>
                        <p style="color: var(--text-secondary); margin-bottom: 30px; font-size: 0.95rem;">Test your preparation live! Choose an option for each question to see instant feedback and deep step-by-step explanations.</p>
                        
                        @foreach($questions as $idx => $q)
                            <div class="quiz-card" style="background: var(--white); border: 1px solid #e2e8f0; border-radius: 12px; padding: clamp(15px, 4vw, 25px); margin-bottom: 30px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
                                    <span class="quiz-badge" style="background-color: var(--primary-color); color: var(--white); font-weight: 700; font-size: 0.75rem; padding: 4px 10px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.5px;">Question {{ $idx + 1 }} of {{ count($questions) }}</span>
                                    <span style="font-size: 0.8rem; color: #718096; font-weight: 600;"><i class="fas fa-check-double" style="color: var(--accent-gold); margin-right: 4px;"></i> Live App Practice</span>
                                </div>
                                <div class="quiz-question-text" style="font-size: 1.1rem; font-weight: 700; color: var(--primary-color); margin-bottom: 20px; line-height: 1.5;">
                                    {!! $q->question !!}
                                </div>
                                
                                <div class="quiz-options-container" id="options-group-{{ $q->id }}" style="display: flex; flex-direction: column; gap: 12px;">
                                    <button class="option-btn" onclick="checkAnswer(this, 'a', '{{ $q->right_option }}', '{{ $q->id }}')">
                                        <span class="option-label" style="display: inline-block; width: 25px; height: 25px; line-height: 25px; text-align: center; border-radius: 50%; background: #e2e8f0; margin-right: 12px; font-weight: 700; font-size: 0.85rem; color: var(--primary-color); flex-shrink: 0;">A</span> 
                                        <div class="option-text" style="display: inline;">{!! $q->option1 !!}</div>
                                    </button>
                                    <button class="option-btn" onclick="checkAnswer(this, 'b', '{{ $q->right_option }}', '{{ $q->id }}')">
                                        <span class="option-label" style="display: inline-block; width: 25px; height: 25px; line-height: 25px; text-align: center; border-radius: 50%; background: #e2e8f0; margin-right: 12px; font-weight: 700; font-size: 0.85rem; color: var(--primary-color); flex-shrink: 0;">B</span>
                                        <div class="option-text" style="display: inline;">{!! $q->option2 !!}</div>
                                    </button>
                                    <button class="option-btn" onclick="checkAnswer(this, 'c', '{{ $q->right_option }}', '{{ $q->id }}')">
                                        <span class="option-label" style="display: inline-block; width: 25px; height: 25px; line-height: 25px; text-align: center; border-radius: 50%; background: #e2e8f0; margin-right: 12px; font-weight: 700; font-size: 0.85rem; color: var(--primary-color); flex-shrink: 0;">C</span>
                                        <div class="option-text" style="display: inline;">{!! $q->option3 !!}</div>
                                    </button>
                                    <button class="option-btn" onclick="checkAnswer(this, 'd', '{{ $q->right_option }}', '{{ $q->id }}')">
                                        <span class="option-label" style="display: inline-block; width: 25px; height: 25px; line-height: 25px; text-align: center; border-radius: 50%; background: #e2e8f0; margin-right: 12px; font-weight: 700; font-size: 0.85rem; color: var(--primary-color); flex-shrink: 0;">D</span>
                                        <div class="option-text" style="display: inline;">{!! $q->option4 !!}</div>
                                    </button>
                                </div>
                                
                                <div class="explanation-panel" id="explanation-{{ $q->id }}" style="display: none; margin-top: 20px; border-top: 1px dashed #e2e8f0; padding-top: 20px;">
                                    {!! $q->explaination !!}
                                </div>
                            </div>
                        @endforeach
                        
                        <!-- Premium Bottom CTA -->
                        <div class="quiz-bottom-cta" style="background: linear-gradient(135deg, var(--primary-color) 0%, #112d4e 100%); color: var(--white); padding: 30px; border-radius: 12px; text-align: center; margin-top: 40px; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                            <h4 style="color: var(--accent-gold); margin-bottom: 10px; font-size: 1.4rem; font-weight: 800;">Want to solve 10,000+ more questions?</h4>
                            <p style="margin-bottom: 20px; color: #cbd5e0; font-size: 0.95rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">Unlock full chapter tests, mock exams, real-time analytics, and our advanced AI doubt solver on the official SenaPrep Android app.</p>
                            <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent" style="font-weight: 700;"><i class="fab fa-google-play" style="margin-right: 5px;"></i> Download SenaPrep App Now</a>
                        </div>
                    </div>
                @endif

                @if(!empty($article['faqs']))
                    <div class="faq-section" style="margin-top: 50px; border-top: 1px solid #edf2f7; padding-top: 35px;">
                        <h2 style="color: var(--primary-color); margin-bottom: 25px; font-weight: 800;">Frequently Asked Questions</h2>
                        @foreach($article['faqs'] as $faq)
                            <div class="faq-card" style="background: var(--bg-light); padding: 20px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid var(--accent-gold);">
                                <h4 style="margin-bottom: 8px; color: var(--primary-color); font-weight: 700; font-size: 1.05rem;">{{ $faq['question'] }}</h4>
                                <p style="margin-bottom: 0; color: #4a5568; line-height: 1.6;">{{ $faq['answer'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>

            <!-- Right Sidebar -->
            <aside class="right-sidebar">
                <!-- App Install CTA Card -->
                <div class="right-sidebar-card" style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); border: none;">
                    <h3 style="color: var(--accent-gold); border-color: var(--accent-gold);">Practice Live</h3>
                    <p style="font-size: 0.9rem; color: #cbd5e0; margin-bottom: 20px; line-height: 1.6;">Practice 10,000+ chapter-wise questions, take mock tests with timers, and get accuracy reports on the SenaPrep App.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm w-100" style="font-weight: 700; text-align: center;"><i class="fab fa-google-play" style="margin-right: 5px;"></i> Install Free App</a>
                </div>

                <!-- Table of Contents -->
                <div class="right-sidebar-card" id="toc-card" style="display: none;">
                    <h3>Table of Contents</h3>
                    <div id="toc-container" style="display: flex; flex-direction: column; gap: 8px;"></div>
                </div>

                <!-- Recent Articles -->
                <div class="right-sidebar-card">
                    <h3>Recent Articles</h3>
                    @foreach($allArticles as $recentKey => $recentArticle)
                        @if($recentKey !== $slug)
                            <a href="{{ route('blog.show', $recentKey) }}" class="recent-post-link">
                                {{ $recentArticle['h1'] }}
                            </a>
                        @endif
                    @endforeach
                </div>

                <!-- Outline Card -->
                <div class="right-sidebar-card">
                    <h3>Study Directory</h3>
                    <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 15px;">Access the complete directory of NDA resource pages for subject guides & eligibility details.</p>
                    <a href="{{ route('resources.show', 'nda-syllabus') }}" style="color: var(--primary-color); font-weight: 700; text-decoration: none; font-size: 0.9rem;">View NDA Directory &raquo;</a>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- MathJax for rendering LaTeX equation notation -->
<script>
    window.MathJax = {
        tex: {
            inlineMath: [['$', '$'], ['\\(', '\\)']],
            displayMath: [['$$', '$$'], ['\\[', '\\]']]
        }
    };
</script>
<script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<script>
    // Check answer dynamically
    function checkAnswer(button, selected, correct, questionId) {
        const container = document.getElementById("options-group-" + questionId);
        const buttons = container.querySelectorAll(".option-btn");
        
        // Disable all buttons in this question group
        buttons.forEach(btn => {
            btn.disabled = true;
            btn.style.cursor = "default";
        });
        
        const isCorrect = (selected.toLowerCase() === correct.toLowerCase());
        
        if (isCorrect) {
            button.classList.add("correct");
        } else {
            button.classList.add("incorrect");
            // Highlight the correct one
            buttons.forEach(btn => {
                const label = btn.querySelector(".option-label").textContent.trim().toLowerCase();
                if (label === correct.toLowerCase()) {
                    btn.classList.add("correct");
                }
            });
        }
        
        // Reveal explanation panel
        const expPanel = document.getElementById("explanation-" + questionId);
        if (expPanel) {
            expPanel.style.display = "block";
            // Re-render equations inside the explanation panel if MathJax is loaded
            if (typeof MathJax !== 'undefined' && MathJax.typeset) {
                MathJax.typeset([expPanel]);
            }
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        const headings = document.querySelectorAll(".article-body h2");
        const tocContainer = document.getElementById("toc-container");
        const tocCard = document.getElementById("toc-card");
        
        if (headings.length > 0) {
            tocCard.style.display = "block";
            headings.forEach((heading, index) => {
                const id = "section-" + index;
                heading.id = id;
                
                const link = document.createElement("a");
                link.href = "#" + id;
                link.textContent = heading.textContent;
                link.className = "recent-post-link";
                link.style.fontSize = "0.85rem";
                link.style.marginBottom = "5px";
                link.style.borderLeft = "2px solid transparent";
                link.style.paddingLeft = "8px";
                link.style.textDecoration = "none";
                
                tocContainer.appendChild(link);
            });
        }
    });
</script>
@endsection
