@extends('layouts.app')

@php
    $canonicalUrl = $siloData['canonical'] ?? url()->current();

    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Question Bank' => route('qbank.index'),
            ($course->name ?? 'Subject') => route('qbank.index'),
            ($chapter->name ?? 'Chapter') => route('qbank.index'),
            $topic->topic => $canonicalUrl
        ]),
        App\Helpers\SEOHelper::getWebsiteSchema(),
        App\Helpers\SEOHelper::getEducationalOrganizationSchema(),
        App\Helpers\SEOHelper::getQuizSchema($siloData['title'], $siloData['meta_description'], $questions)
    ];
@endphp

@section('seo')
    <x-seo 
        :title="$siloData['title']"
        :description="$siloData['meta_description']"
        :keywords="$siloData['keywords']"
        :canonical="$canonicalUrl"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('content')
<style>
    .topic-hero {
        background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%);
        color: var(--white);
        padding: 50px 0;
        margin-top: 70px;
    }
    .topic-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 40px;
        margin-top: 40px;
        align-items: start;
        min-width: 0;
    }
    .questions-panel {
        min-width: 0;
    }
    .question-card {
        background: var(--white);
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    .question-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        border-bottom: 1px solid #edf2f7;
        padding-bottom: 12px;
    }
    .question-number {
        font-weight: 700;
        color: var(--primary-color);
        font-size: 0.95rem;
    }
    .question-text {
        font-size: 1.08rem;
        font-weight: 600;
        color: var(--text-primary);
        line-height: 1.6;
        margin-bottom: 20px;
    }
    .options-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        margin-bottom: 20px;
    }
    .option-btn {
        width: 100%;
        text-align: left;
        padding: 14px 20px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.95rem;
        color: var(--text-primary);
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        display: flex;
        align-items: center;
        font-weight: 500;
        gap: 12px;
    }
    .option-btn:hover:not(:disabled) {
        background: #edf2f7;
        border-color: #cbd5e1;
        transform: translateX(4px);
    }
    .option-label {
        font-weight: 700;
        color: var(--primary-color);
    }
    .option-btn.correct {
        background-color: #f0fdf4 !important;
        border-color: #86efac !important;
        color: #15803d !important;
    }
    .option-btn.correct .option-label {
        color: #15803d !important;
    }
    .option-btn.incorrect {
        background-color: #fef2f2 !important;
        border-color: #fca5a5 !important;
        color: #b91c1c !important;
    }
    .option-btn.incorrect .option-label {
        color: #b91c1c !important;
    }
    .explanation-panel {
        display: none;
        background: #f8fafc;
        border-left: 4px solid var(--accent-gold);
        padding: 20px;
        border-radius: 0 8px 8px 0;
        margin-top: 15px;
        animation: fadeIn 0.3s ease-out;
    }
    .explanation-title {
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 8px;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    /* API Pagination Styling */
    .pagination-bar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin: 35px 0;
        flex-wrap: wrap;
    }
    .page-btn {
        padding: 8px 16px;
        border-radius: 6px;
        border: 1px solid #cbd5e0;
        background: var(--white);
        color: var(--primary-color);
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .page-btn:hover:not(:disabled) {
        background: var(--primary-color);
        color: var(--white);
        border-color: var(--primary-color);
    }
    .page-btn.active {
        background: var(--primary-color);
        color: var(--accent-gold);
        border-color: var(--primary-color);
    }
    .page-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .sidebar-widget {
        background: var(--white);
        border: 1px solid #e2e8f0;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        margin-bottom: 25px;
    }
    .sidebar-widget h3 {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 15px;
        border-bottom: 2px solid var(--accent-gold);
        padding-bottom: 6px;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @media (max-width: 991px) {
        .topic-layout { grid-template-columns: 1fr; }
    }
</style>

<section class="topic-hero">
    <div class="container">
        <!-- Breadcrumbs -->
        <div class="breadcrumbs" style="margin-bottom: 20px; font-size: 0.85rem; color: #cbd5e0;">
            <a href="{{ route('home') }}" style="color: #cbd5e0; text-decoration: none;">Home</a> 
            <span style="margin: 0 8px;">&raquo;</span> 
            <a href="{{ route('qbank.index') }}" style="color: #cbd5e0; text-decoration: none;">Question Bank</a>
            <span style="margin: 0 8px;">&raquo;</span> 
            <span style="color: var(--accent-gold); font-weight: 600;">{{ $topic->topic }}</span>
        </div>
        
        <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 12px;">
            <span class="badge" style="background-color: var(--accent-gold); color: var(--primary-color); font-weight: 700; font-size: 0.75rem; padding: 4px 10px; border-radius: 4px; text-transform: uppercase;">
                {{ $course->name ?? 'GAT' }}
            </span>
        </div>

        <h1 style="color: var(--white); font-size: 2.2rem; font-weight: 800; line-height: 1.2; margin-bottom: 8px;">
            {{ $topic->topic }} Questions
        </h1>
        <p style="font-size: 1rem; color: #cbd5e0; margin-bottom: 0;">
            Chapter: <strong>{{ $chapter->name ?? 'General Study' }}</strong> | Total Available: <strong>{{ $totalQuestions ?? count($questions) }} Real Questions</strong>
        </p>
    </div>
</section>

<section class="section-padding" style="background-color: var(--bg-light); padding: 50px 0;">
    <div class="container">
        <div class="topic-layout">
            <!-- Questions List -->
            <div class="questions-panel">
                <div id="questions-list-wrapper">
                    @if(count($questions) > 0)
                        @foreach($questions as $index => $q)
                            <div class="question-card">
                                <div class="question-header">
                                    <span class="question-number">Question {{ $index + 1 }} of {{ count($questions) }}</span>
                                    <span style="font-size: 0.75rem; color: var(--text-secondary); background: #f1f5f9; padding: 3px 8px; border-radius: 3px; font-weight: 600;">Authentic UPSC NDA Question</span>
                                </div>
                                
                                <div class="question-text">
                                    {!! $q->question !!}
                                </div>
                                
                                <div class="options-grid" id="options-group-{{ $q->id }}">
                                    <button class="option-btn" onclick="checkAnswer(this, 'option1', '{{ addslashes($q->right_option) }}', {{ $q->id }})">
                                        <span class="option-label">A</span>
                                        <span>{!! $q->option1 !!}</span>
                                    </button>
                                    <button class="option-btn" onclick="checkAnswer(this, 'option2', '{{ addslashes($q->right_option) }}', {{ $q->id }})">
                                        <span class="option-label">B</span>
                                        <span>{!! $q->option2 !!}</span>
                                    </button>
                                    <button class="option-btn" onclick="checkAnswer(this, 'option3', '{{ addslashes($q->right_option) }}', {{ $q->id }})">
                                        <span class="option-label">C</span>
                                        <span>{!! $q->option3 !!}</span>
                                    </button>
                                    <button class="option-btn" onclick="checkAnswer(this, 'option4', '{{ addslashes($q->right_option) }}', {{ $q->id }})">
                                        <span class="option-label">D</span>
                                        <span>{!! $q->option4 !!}</span>
                                    </button>
                                </div>
                                
                                <div class="explanation-panel" id="explanation-{{ $q->id }}">
                                    <div class="explanation-title">
                                        <i class="far fa-lightbulb" style="color: var(--accent-gold);"></i>
                                        Step-by-Step Logic &amp; Solution
                                    </div>
                                    <div style="font-size: 0.95rem; color: #4a5568; line-height: 1.6;">
                                        {!! $q->explaination ?? 'Correct Option: ' . strtoupper($q->right_option) !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="question-card" style="text-align: center; padding: 50px 20px;">
                            <i class="far fa-question-circle" style="font-size: 3rem; color: #cbd5e0; margin-bottom: 15px;"></i>
                            <h3 style="color: var(--primary-color);">Practice Questions Coming Soon</h3>
                            <p style="color: var(--text-secondary); max-width: 450px; margin: 10px auto 25px auto; font-size: 0.9rem;">
                                Download our app to attempt 10,000+ practice questions.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- API Pagination Bar -->
                <div id="api-pagination-container" class="pagination-bar"></div>
            </div>

            <!-- Sidebar Widgets -->
            <aside class="topic-sidebar">
                <div class="sidebar-widget" style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); border: none;">
                    <h3 style="color: var(--accent-gold); border-color: var(--accent-gold);">Solve 10,000+ Questions</h3>
                    <p style="font-size: 0.85rem; color: #cbd5e0; margin-bottom: 20px; line-height: 1.6;">
                        Download the SenaPrep App for timed practice tests, negative marking analysis, and All India Rank leaderboards.
                    </p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm w-100" style="font-weight: 700; text-align: center;">
                        <i class="fab fa-google-play" style="margin-right: 5px;"></i> Download SenaPrep App
                    </a>
                </div>

                <div class="sidebar-widget">
                    <h3>SEO Topic Details</h3>
                    <p style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.6; margin-bottom: 10px;">
                        <strong>Course:</strong> {{ $course->name ?? 'GAT' }}<br>
                        <strong>Chapter:</strong> {{ $chapter->name ?? 'General' }}<br>
                        <strong>Topic:</strong> {{ $topic->topic }}<br>
                        <strong>Total Question Count:</strong> {{ $totalQuestions ?? count($questions) }}
                    </p>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- MathJax Formula Rendering -->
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
    const topicId = {{ $topic->id }};
    let currentPage = 1;
    let totalPages = {{ max(1, (int)ceil(($totalQuestions ?? 10) / 10)) }};

    function checkAnswer(button, selected, correct, questionId) {
        const container = document.getElementById("options-group-" + questionId);
        if (!container) return;
        const buttons = container.querySelectorAll(".option-btn");
        
        buttons.forEach(btn => {
            btn.disabled = true;
            btn.style.cursor = "default";
        });
        
        const isCorrect = (selected.toLowerCase() === correct.toLowerCase());
        
        if (isCorrect) {
            button.classList.add("correct");
        } else {
            button.classList.add("incorrect");
            buttons.forEach(btn => {
                const onclickStr = btn.getAttribute("onclick");
                if (onclickStr && onclickStr.includes("'" + correct + "'")) {
                    btn.classList.add("correct");
                }
            });
        }
        
        const expPanel = document.getElementById("explanation-" + questionId);
        if (expPanel) {
            expPanel.style.display = "block";
            if (typeof MathJax !== 'undefined' && MathJax.typeset) {
                MathJax.typeset([expPanel]);
            }
        }
    }

    // Render API Pagination Buttons
    function renderPaginationControls(page, lastPage) {
        currentPage = page;
        totalPages = lastPage;
        const container = document.getElementById('api-pagination-container');
        if (!container || lastPage <= 1) {
            if (container) container.innerHTML = '';
            return;
        }

        let html = '';
        html += `<button class="page-btn" ${page <= 1 ? 'disabled' : ''} onclick="fetchPageQuestions(${page - 1})"><i class="fas fa-chevron-left"></i> Previous</button>`;

        for (let i = 1; i <= lastPage; i++) {
            if (i === 1 || i === lastPage || (i >= page - 2 && i <= page + 2)) {
                html += `<button class="page-btn ${i === page ? 'active' : ''}" onclick="fetchPageQuestions(${i})">${i}</button>`;
            } else if (i === page - 3 || i === page + 3) {
                html += `<span style="padding: 0 4px; color: var(--text-muted);">...</span>`;
            }
        }

        html += `<button class="page-btn" ${page >= lastPage ? 'disabled' : ''} onclick="fetchPageQuestions(${page + 1})">Next <i class="fas fa-chevron-right"></i></button>`;

        container.innerHTML = html;
    }

    // Fetch Questions via API Endpoint /api/open-gateway/topic-questions
    function fetchPageQuestions(page) {
        if (page < 1 || page > totalPages) return;
        
        const wrapper = document.getElementById('questions-list-wrapper');
        wrapper.style.opacity = '0.5';

        fetch(`/api/open-gateway/topic-questions?topic_id=${topicId}&page=${page}&limit=10`)
            .then(res => res.json())
            .then(res => {
                wrapper.style.opacity = '1';
                if (res.success && res.data && res.data.length > 0) {
                    let html = '';
                    res.data.forEach((q, idx) => {
                        const qNum = (page - 1) * 10 + (idx + 1);
                        const expText = q.explaination ? q.explaination : ('Correct Option: ' + String(q.right_option).toUpperCase());
                        
                        html += `
                            <div class="question-card">
                                <div class="question-header">
                                    <span class="question-number">Question ${qNum} of ${res.total}</span>
                                    <span style="font-size: 0.75rem; color: var(--text-secondary); background: #f1f5f9; padding: 3px 8px; border-radius: 3px; font-weight: 600;">Authentic UPSC NDA Question</span>
                                </div>
                                <div class="question-text">${q.question}</div>
                                <div class="options-grid" id="options-group-${q.id}">
                                    <button class="option-btn" onclick="checkAnswer(this, 'option1', '${q.right_option}', ${q.id})">
                                        <span class="option-label">A</span>
                                        <span>${q.option1}</span>
                                    </button>
                                    <button class="option-btn" onclick="checkAnswer(this, 'option2', '${q.right_option}', ${q.id})">
                                        <span class="option-label">B</span>
                                        <span>${q.option2}</span>
                                    </button>
                                    <button class="option-btn" onclick="checkAnswer(this, 'option3', '${q.right_option}', ${q.id})">
                                        <span class="option-label">C</span>
                                        <span>${q.option3}</span>
                                    </button>
                                    <button class="option-btn" onclick="checkAnswer(this, 'option4', '${q.right_option}', ${q.id})">
                                        <span class="option-label">D</span>
                                        <span>${q.option4}</span>
                                    </button>
                                </div>
                                <div class="explanation-panel" id="explanation-${q.id}">
                                    <div class="explanation-title">
                                        <i class="far fa-lightbulb" style="color: var(--accent-gold);"></i>
                                        Step-by-Step Logic &amp; Solution
                                    </div>
                                    <div style="font-size: 0.95rem; color: #4a5568; line-height: 1.6;">
                                        ${expText}
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    wrapper.innerHTML = html;
                    renderPaginationControls(res.current_page, res.last_page);

                    // Re-render math equations if MathJax is available
                    if (typeof MathJax !== 'undefined' && MathJax.typeset) {
                        MathJax.typeset([wrapper]);
                    }

                    // Scroll smoothly to top of questions
                    window.scrollTo({ top: wrapper.offsetTop - 90, behavior: 'smooth' });
                }
            })
            .catch(err => {
                wrapper.style.opacity = '1';
                console.error('API Error:', err);
            });
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderPaginationControls(1, totalPages);
    });
</script>
@endsection
