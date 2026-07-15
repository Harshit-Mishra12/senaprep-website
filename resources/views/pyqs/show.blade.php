@extends('layouts.app')

@php
    $paperTitle = "NDA {$exam} {$year} {$subject} Solved PYQ Paper";
    $metaDescription = "Practice the first 5 questions of the official UPSC NDA {$exam} {$year} {$subject} paper. Complete answers and detailed explanations. Install SenaPrep to solve all questions.";
    
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'PYQs' => route('pyqs.index'),
            $paperTitle => url()->current()
        ]),
        App\Helpers\SEOHelper::getArticleSchema(
            $paperTitle,
            $metaDescription,
            url()->current(),
            asset('assets/images/logo.png'),
            'SenaPrep Defence Team',
            '2026-07-01'
        )
    ];
@endphp

@section('seo')
    <x-seo 
        :title="$paperTitle . ' | SenaPrep'"
        :description="$metaDescription"
        keywords="NDA PYQ paper, NDA {{ $year }} solved questions, NDA {{ $subject }} solved exam, UPSC NDA previous year paper"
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
        font-weight: 600;
    }
    .right-sidebar {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }
    .right-sidebar-card {
        background: var(--white);
        border: 1px solid #edf2f7;
        border-radius: 8px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    .right-sidebar-card h3 {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 18px;
        position: relative;
        padding-bottom: 8px;
        border-bottom: 2px solid var(--accent-gold);
    }
    
    /* Option button styling */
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
            <i class="fas fa-chevron-right" style="font-size: 0.7rem; margin: 0 8px; color: #a0aec0;"></i> 
            <a href="{{ route('pyqs.index') }}" style="color: var(--text-secondary); text-decoration: none;">PYQs</a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem; margin: 0 8px; color: #a0aec0;"></i> 
            <span style="color: var(--primary-color); font-weight: 700;">{{ $exam }} {{ $year }} {{ $subject }}</span>
        </div>

        <div class="blog-details-layout">
            
            <!-- Main Content -->
            <article class="article-main">
                <div class="article-header">
                    <span class="article-category">Official PYQ Paper</span>
                    <h1 class="article-title">{{ $paperTitle }}</h1>
                    <div class="article-meta">
                        <span><i class="far fa-calendar-alt" style="margin-right: 5px;"></i> Year: {{ $year }}</span>
                        <span><i class="fas fa-graduation-cap" style="margin-right: 5px;"></i> Session: {{ $exam }}</span>
                        <span><i class="fas fa-book" style="margin-right: 5px;"></i> {{ $subject }}</span>
                    </div>
                </div>

                <div class="featured-image" style="margin-bottom: 25px; border-radius: 8px; overflow: hidden; max-height: 250px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                    <img src="{{ asset('assets/images/portfolio1.jpeg') }}" alt="{{ $paperTitle }} prep interface on SenaPrep App" style="width: 100%; height: 100%; object-fit: cover;">
                </div>

                @if(isset($error))
                    <div style="background-color: #fffaf0; border-left: 4px solid var(--accent-gold); padding: 25px; border-radius: 6px; margin: 30px 0;">
                        <h4 style="color: #dd6b20; font-weight: 700; margin-bottom: 10px;">Notice: Paper Archive Status</h4>
                        <p style="color: #744210; margin-bottom: 20px; line-height: 1.6;">{{ $error }}</p>
                        <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent" style="font-weight: 700;">
                            <i class="fab fa-google-play" style="margin-right: 5px;"></i> Practice Full Paper on Android App
                        </a>
                    </div>
                @else
                    <div class="article-body">
                        <p style="font-size: 1.1rem; line-height: 1.7; color: #4a5568; margin-bottom: 30px;">
                            Below are the first 5 questions from the <strong>UPSC NDA {{ $year }} ({{ $exam }}) {{ $subject }}</strong> paper. Practice each question below, check your answers, and read the step-by-step explanations written by our subject matter experts.
                        </p>

                        <!-- Questions Loop -->
                        <div class="quiz-wrapper" style="margin-top: 30px;">
                            @foreach($questions as $idx => $q)
                                <div class="quiz-card" style="background: var(--white); border: 1px solid #e2e8f0; border-radius: 12px; padding: clamp(15px, 4vw, 25px); margin-bottom: 35px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
                                        <span class="quiz-badge" style="background-color: var(--primary-color); color: var(--white); font-weight: 700; font-size: 0.75rem; padding: 4px 10px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.5px;">Question {{ $idx + 1 }} of 5</span>
                                        <span style="font-size: 0.8rem; color: #718096; font-weight: 600;"><i class="fas fa-check-double" style="color: var(--accent-gold); margin-right: 4px;"></i> UPSC Official PYQ</span>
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
                                        <h3 style="font-weight: 800; font-size: 1.1rem; color: var(--primary-color); margin-bottom: 10px;">Step-by-Step Solution:</h3>
                                        <div>{!! $q->explaination !!}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- High Conversion Paywall CTA -->
                        <div class="quiz-bottom-cta" style="background: linear-gradient(135deg, var(--primary-color) 0%, #112d4e 100%); color: var(--white); padding: clamp(20px, 5vw, 35px); border-radius: 12px; text-align: center; margin-top: 40px; box-shadow: 0 10px 25px rgba(0,0,0,0.08);">
                            <span style="background-color: var(--accent-gold); color: var(--primary-color); font-weight: 800; font-size: 0.7rem; padding: 4px 10px; border-radius: 4px; text-transform: uppercase; margin-bottom: 15px; display: inline-block;">Unlock Remaining Questions</span>
                            <h2 style="color: var(--white); margin-bottom: 12px; font-size: 1.5rem; font-weight: 800; border: none; padding-bottom: 0;">Solve the Remaining {{ $subject === 'Mathematics' ? '115' : '145' }} Questions!</h2>
                            <p style="margin-bottom: 25px; color: #cbd5e0; font-size: 0.95rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                                The full NDA {{ $year }} ({{ $exam }}) {{ $subject }} PYQ paper contains {{ $subject === 'Mathematics' ? '120' : '150' }} questions. Practice all of them with timers, performance analytics, and immediate explanations on the SenaPrep App.
                            </p>
                            <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent" style="font-weight: 700; padding: 12px 25px;">
                                <i class="fab fa-google-play" style="margin-right: 5px;"></i> Install SenaPrep to Solve Full Paper
                            </a>
                        </div>
                    </div>
                @endif
            </article>

            <!-- Right Sidebar -->
            <aside class="right-sidebar">
                <!-- App Install CTA Card -->
                <div class="right-sidebar-card" style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); border: none;">
                    <h3 style="color: var(--accent-gold); border-color: var(--accent-gold);">Practice Live</h3>
                    <p style="font-size: 0.9rem; color: #cbd5e0; margin-bottom: 20px; line-height: 1.6;">Practice 10,000+ chapter-wise questions, take mock tests with timers, and get accuracy reports on the SenaPrep App.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm w-100" style="font-weight: 700; text-align: center; justify-content: center;"><i class="fab fa-google-play" style="margin-right: 5px;"></i> Install Free App</a>
                </div>

                <!-- Back to Directory -->
                <div class="right-sidebar-card">
                    <h3>Explore PYQ Archives</h3>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 15px; line-height: 1.5;">Looking for other exam editions? Go back to the directory selector to view and practice other year solved papers.</p>
                    <a href="{{ route('pyqs.index') }}" style="display: flex; align-items: center; justify-content: center; gap: 8px; font-weight: 700; text-decoration: none;" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-arrow-left"></i> Back to PYQ Directory
                    </a>
                </div>
            </aside>
            
        </div>
    </div>
</section>

<!-- MathJax configuration and library -->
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
function checkAnswer(btn, selectedOption, correctOption, questionId) {
    const parent = document.getElementById('options-group-' + questionId);
    if (!parent) return;
    
    // Disable all options in this group
    const buttons = parent.querySelectorAll('.option-btn');
    buttons.forEach(b => {
        b.disabled = true;
        b.style.pointerEvents = 'none';
        
        // Match the label (A, B, C, D)
        const label = b.querySelector('.option-label').textContent.trim().toLowerCase();
        
        if (label === correctOption.toLowerCase()) {
            b.classList.add('correct');
        }
    });
    
    if (selectedOption.toLowerCase() !== correctOption.toLowerCase()) {
        btn.classList.add('incorrect');
    }
    
    // Show explanation panel
    const explanation = document.getElementById('explanation-' + questionId);
    if (explanation) {
        explanation.style.display = 'block';
        if (window.MathJax) {
            MathJax.typesetPromise([explanation]).catch((err) => console.log(err));
        }
    }
}
</script>
@endsection
