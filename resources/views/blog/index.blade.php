@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'SenaPrep Blog' => route('blog.index')
        ]),
        App\Helpers\SEOHelper::getOrganizationSchema()
    ];
@endphp

@section('seo')
    <x-seo 
        title="SenaPrep Study Guides & Defence Exam Articles"
        description="Master GAT and Mathematics with SenaPrep's expert written pillar guides, chapter quizzes, and daily defence current affairs."
        keywords="NDA preparation guides, defence exam blog, NDA mathematics study notes, general ability test articles"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('content')
<style>
    .blog-hero {
        background: linear-gradient(135deg, var(--primary-color) 0%, #0c2340 100%);
        color: var(--white);
        padding: 90px 0 50px 0;
        text-align: center;
    }
    .blog-hero h1 {
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--accent-gold);
        margin-bottom: 15px;
    }
    .blog-hero p {
        font-size: 1.15rem;
        max-width: 600px;
        margin: 0 auto;
        color: #cbd5e0;
        line-height: 1.6;
    }
    .filter-btn {
        background: transparent;
        border: 2px solid #e2e8f0;
        padding: 8px 20px;
        border-radius: 20px;
        color: var(--text-primary);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    .filter-btn.active, .filter-btn:hover {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: var(--white);
        box-shadow: 0 4px 10px rgba(11, 25, 44, 0.15);
    }
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }
    .blog-card {
        background: var(--white);
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        border: 1px solid #edf2f7;
        transition: all 0.3s ease-in-out;
        display: flex;
        flex-direction: column;
    }
    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(11, 25, 44, 0.08);
        border-color: #cbd5e0;
    }
    .blog-card-img {
        height: 200px;
        background-size: cover;
        background-position: center;
        background-color: var(--primary-color);
        position: relative;
    }
    .blog-card-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--accent-gold);
        color: var(--primary-color);
        font-weight: 700;
        font-size: 0.75rem;
        padding: 4px 10px;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .blog-card-content {
        padding: 25px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .blog-card-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 12px;
        line-height: 1.4;
    }
    .blog-card-title a {
        color: var(--primary-color);
        text-decoration: none;
    }
    .blog-card-title a:hover {
        color: var(--accent-gold);
    }
    .blog-card-text {
        font-size: 0.95rem;
        color: #4a5568;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }
    .blog-card-meta {
        font-size: 0.8rem;
        color: var(--text-secondary);
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #edf2f7;
        padding-top: 15px;
    }
    @media (max-width: 768px) {
        .blog-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="blog-hero">
    <div class="container">
        <h1>SenaPrep Knowledge Hub</h1>
        <p>Expert guides, solved chapter-wise tests, and the best preparation planners to help you crack the UPSC NDA exam.</p>
    </div>
</div>

<section class="section-padding" style="background-color: var(--bg-light);">
    <div class="container">
        <div class="text-center" style="margin-bottom: 30px;">
            <h2>Explore All NDA Study Guides & Articles</h2>
            <p style="color: var(--text-secondary); max-width: 600px; margin: 10px auto 0 auto;">Access our comprehensive prep logs, quizzes, planners and reference sheets designed by UPSC defence experts.</p>
        </div>

        <!-- Category Selector -->
        <div class="d-flex justify-content-center gap-3 flex-wrap" style="margin-bottom: 30px;">
            <button class="filter-btn active" onclick="filterCategory('all')">All Articles</button>
            <button class="filter-btn" onclick="filterCategory('pillar-guides')">Pillar Guides</button>
            <button class="filter-btn" onclick="filterCategory('chapter-quizzes')">Chapter Quizzes</button>
        </div>

        <!-- Blog Cards Grid -->
        <div class="blog-grid">
            @foreach($articles as $key => $article)
                <div class="blog-card" data-cat="{{ Str::slug($article['category']) }}">
                    <div class="blog-card-img" style="position: relative; overflow: hidden; height: 200px;">
                        <img src="{{ asset($article['image']) }}" alt="{{ $article['h1'] }} Featured Image - SenaPrep Defence Blog" style="width: 100%; height: 100%; object-fit: cover;">
                        <span class="blog-card-badge" style="position: absolute; top: 15px; left: 15px; background: var(--accent-gold); color: var(--primary-color); font-weight: 700; font-size: 0.75rem; padding: 4px 10px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.5px; z-index: 10;">{{ $article['category'] }}</span>
                    </div>
                    <div class="blog-card-content">
                        <h3 class="blog-card-title">
                            <a href="{{ route('blog.show', $key) }}">{{ $article['h1'] }}</a>
                        </h3>
                        <p class="blog-card-text">{{ Str::limit($article['meta_description'], 120) }}</p>
                        
                        <div class="blog-card-meta">
                            <span><i class="far fa-clock" style="margin-right: 5px;"></i> {{ $article['read_time'] }}</span>
                            <a href="{{ route('blog.show', $key) }}" style="color: var(--primary-color); font-weight: 700; text-decoration: none;">Read More &raquo;</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- CTA Banner -->
        <div class="cta-banner" style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); padding: 40px; border-radius: 8px; text-align: center; margin-top: 50px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
            <h2 style="color: var(--accent-gold); margin-bottom: 12px; font-size: 1.8rem; font-weight: 800;">Master the NDA Syllabus on the Go</h2>
            <p style="margin-bottom: 25px; color: #cbd5e0; font-size: 1rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">Solve 10,000+ chapter-wise questions, take mock tests with timers, and get accuracy reports on the SenaPrep App.</p>
            <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="padding: 12px 30px; font-weight: 700;"><i class="fab fa-google-play" style="margin-right: 8px;"></i> Download Free Android App</a>
        </div>
    </div>
</section>

<script>
    function filterCategory(cat) {
        // Toggle active button
        const buttons = document.querySelectorAll('.filter-btn');
        buttons.forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');

        // Show/hide cards
        const cards = document.querySelectorAll('.blog-card');
        cards.forEach(card => {
            if (cat === 'all') {
                card.style.display = 'flex';
            } else {
                if (card.getAttribute('data-cat') === cat) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            }
        });
    }
</script>
@endsection
