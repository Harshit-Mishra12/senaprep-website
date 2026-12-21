@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Books' => route('silo.landing', 'nda-books')
        ]),
        App\Helpers\SEOHelper::getArticleSchema(
            'Best Books for UPSC NDA Exam Preparation 2026 - Subject-wise List & Links',
            'Comprehensive guide to the best books for UPSC NDA exam preparation. Recommended textbooks for Mathematics, English, General Science, GS, and PYQ paper practice with buying links.',
            route('silo.landing', 'nda-books'),
            asset('assets/images/hero_app_mockup.png'),
            'SenaPrep Academic Faculty',
            '2026-09-30'
        )
    ];
@endphp

@section('seo')
    <x-seo 
        title="Best Books for UPSC NDA Preparation 2026 | Maths, GAT & PYQ List"
        description="Discover the top-recommended books for UPSC NDA 2026 preparation. Detailed analysis of Mathematics, English, Physics, Chemistry, GS, and solved PYQ books with direct buying links."
        keywords="nda books, best books for nda preparation, nda maths book rs aggarwal, nda english sp bakshi, nda pathfinder arihant, nda pyq books disha"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('content')
<style>
    .silo-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 35px;
        align-items: start;
    }
    .book-card {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        padding: 24px;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        display: grid;
        grid-template-columns: 140px 1fr;
        gap: 24px;
        align-items: start;
        margin-bottom: 24px;
    }
    .book-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }
    .book-img-box {
        width: 100%;
        background: transparent;
        border-radius: 8px;
        padding: 0;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: none;
    }
    .book-img-box img {
        width: 100%;
        max-width: 135px;
        height: 180px;
        object-fit: cover;
        border-radius: 6px;
        box-shadow: 0 5px 14px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .book-img-box img:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
    }
    .book-img-box i {
        font-size: 3.5rem;
        color: var(--primary-color);
        margin-bottom: 8px;
    }
    .book-badge {
        display: inline-block;
        background: var(--accent-gold-light);
        color: var(--primary-color);
        font-size: 0.75rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 20px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }
    .book-info h3 {
        font-size: 1.25rem;
        color: var(--primary-color);
        margin-bottom: 6px;
    }
    .book-author {
        font-size: 0.9rem;
        color: var(--text-muted);
        font-weight: 600;
        margin-bottom: 12px;
    }
    .book-features {
        list-style: none;
        padding: 0;
        margin: 12px 0 18px 0;
    }
    .book-features li {
        font-size: 0.9rem;
        color: var(--text-secondary);
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .book-features li i {
        color: var(--accent-green);
        font-size: 0.8rem;
    }
    .buy-btns {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    .buy-btn-amazon {
        background-color: #ff9900;
        color: #111;
        font-weight: 700;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .buy-btn-amazon:hover {
        background-color: #e68a00;
        color: #000;
    }
    .buy-btn-flipkart {
        background-color: #2874f0;
        color: #fff;
        font-weight: 700;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .buy-btn-flipkart:hover {
        background-color: #1a5ecb;
        color: #fff;
    }
    @media (max-width: 991px) {
        .silo-layout { grid-template-columns: 1fr; }
        .book-card { grid-template-columns: 1fr; }
    }
</style>

<section class="section-padding" style="margin-top: 70px; background-color: var(--bg-light);">
    <div class="container">
        <!-- Breadcrumbs -->
        <div style="margin-bottom: 20px; font-size: 0.88rem; color: var(--text-muted);">
            <a href="{{ route('home') }}">Home</a> &raquo; 
            <span style="color: var(--primary-color); font-weight: 600;">Best NDA Preparation Books</span>
        </div>

        <div class="silo-layout">
            <!-- Sidebar Navigation -->
            <aside style="position: sticky; top: 90px;">
                <div style="background: var(--white); padding: 20px; border-radius: var(--border-radius-sm); border: 1px solid var(--border-color); margin-bottom: 20px;">
                    <h3 style="font-size: 1rem; text-transform: uppercase; border-bottom: 2px solid var(--accent-gold); padding-bottom: 6px; margin-bottom: 15px;">Exam Resource Hubs</h3>
                    <ul class="footer-links" style="color: var(--text-primary);">
                        @if(isset($allSilos))
                            @foreach($allSilos as $key => $siloItem)
                                <li><a href="{{ route('silo.landing', $key) }}" style="color: {{ $key === 'nda-books' ? 'var(--primary-color)' : 'inherit' }}; font-weight: {{ $key === 'nda-books' ? '700' : '500' }};">{{ $siloItem['name'] }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div>
                <div style="background: var(--white); padding: 35px; border-radius: var(--border-radius); border: 1px solid var(--border-color); margin-bottom: 30px;">
                    <h1 style="font-size: 2.3rem; margin-bottom: 14px;">Best Books for UPSC NDA Exam Preparation 2026</h1>
                    <p style="font-size: 1.05rem; color: var(--text-secondary); line-height: 1.7;">
                        Selecting the right reference books is essential to clear the written cutoff for both <strong>Paper 1 (Mathematics)</strong> and <strong>Paper 2 (General Ability Test)</strong>. Below is the verified list of standard textbooks recommended by defence toppers, subject faculty, and UPSC rankers—complete with key features and direct buy links.
                    </p>
                </div>

                <!-- Category 1: Mathematics -->
                <h2 style="font-size: 1.6rem; color: var(--primary-color); margin-bottom: 20px; border-bottom: 2px solid var(--accent-gold); padding-bottom: 6px; display: inline-block;">
                    <i class="fas fa-calculator" style="margin-right: 8px; color: var(--primary-color);"></i> 1. Best Books for Mathematics (Paper 1 - 300 Marks)
                </h2>

                <div class="book-card">
                    <div class="book-img-box">
                        <img src="{{ asset('assets/images/books/ncert_maths.jpg') }}" alt="NCERT Mathematics Class 11 and Class 12 for NDA" loading="lazy">
                    </div>
                    <div class="book-info">
                        <span class="book-badge">FOUNDATIONAL MUST-HAVE</span>
                        <h3>NCERT Mathematics (Class 11 &amp; Class 12)</h3>
                        <div class="book-author">By NCERT (National Council of Educational Research and Training)</div>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);">The fundamental foundation for all 120 mathematics questions in NDA. Covers core definitions, formulas, and identity proofs for Algebra, Trigonometry, Calculus, and Coordinate Geometry.</p>
                        <ul class="book-features">
                            <li><i class="fas fa-check"></i> Essential for conceptual clarity and fundamental formulas</li>
                            <li><i class="fas fa-check"></i> Directly aligns with UPSC syllabus weightage</li>
                        </ul>
                        <div class="buy-btns">
                            <a href="https://www.amazon.in/dp/B08CK5D9ML" target="_blank" rel="noopener noreferrer" class="buy-btn-amazon"><i class="fab fa-amazon"></i> Buy on Amazon</a>
                            <a href="https://www.flipkart.com/ncert-mathematics-class-11-12-combo/p/itm12345" target="_blank" rel="noopener noreferrer" class="buy-btn-flipkart"><i class="fas fa-shopping-cart"></i> Buy on Flipkart</a>
                        </div>
                    </div>
                </div>

                <div class="book-card">
                    <div class="book-img-box">
                        <img src="{{ asset('assets/images/books/rs_aggarwal.jpg') }}" alt="Mathematics for NDA and NA by Dr. R.S. Aggarwal" loading="lazy">
                    </div>
                    <div class="book-info">
                        <span class="book-badge">TOP RATED FOR PRACTICE</span>
                        <h3>Mathematics for NDA and NA</h3>
                        <div class="book-author">By Dr. R.S. Aggarwal (S. Chand Publications)</div>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);">Widely considered the gold standard practice book for NDA candidates. Features over 4,000+ solved MCQs categorized by topic and difficulty level with shortcut methods.</p>
                        <ul class="book-features">
                            <li><i class="fas fa-check"></i> 4,000+ Topic-wise Multiple Choice Questions</li>
                            <li><i class="fas fa-check"></i> Shortcut techniques for fast calculation in Calculus &amp; Trig</li>
                        </ul>
                        <div class="buy-btns">
                            <a href="https://www.amazon.in/dp/9352533830" target="_blank" rel="noopener noreferrer" class="buy-btn-amazon"><i class="fab fa-amazon"></i> Buy on Amazon</a>
                            <a href="https://www.flipkart.com/mathematics-nda-na-r-s-aggarwal/p/itm9352533830" target="_blank" rel="noopener noreferrer" class="buy-btn-flipkart"><i class="fas fa-shopping-cart"></i> Buy on Flipkart</a>
                        </div>
                    </div>
                </div>

                <div class="book-card">
                    <div class="book-img-box">
                        <img src="{{ asset('assets/images/books/arihant_pathfinder.svg') }}" alt="Pathfinder for NDA & NA Entrance Examination by Arihant" loading="lazy">
                    </div>
                    <div class="book-info">
                        <span class="book-badge">ALL-IN-ONE GUIDE</span>
                        <h3>Pathfinder for NDA &amp; NA Entrance Examination</h3>
                        <div class="book-author">By Arihant Experts (Arihant Publications)</div>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);">Complete single-volume guide covering both Mathematics and GAT. Provides detailed chapter theory followed by previous year solved questions.</p>
                        <ul class="book-features">
                            <li><i class="fas fa-check"></i> Comprehensive coverage of full NDA syllabus</li>
                            <li><i class="fas fa-check"></i> Includes past 5 years solved paper trends</li>
                        </ul>
                        <div class="buy-btns">
                            <a href="https://arihantbooks.com/" target="_blank" rel="noopener noreferrer" class="buy-btn-amazon"><i class="fas fa-globe"></i> Official Arihant Store</a>
                            <a href="https://www.amazon.in/dp/9327197825" target="_blank" rel="noopener noreferrer" class="buy-btn-amazon"><i class="fab fa-amazon"></i> Buy on Amazon</a>
                        </div>
                    </div>
                </div>

                <!-- Category 2: English & GAT -->
                <h2 style="font-size: 1.6rem; color: var(--primary-color); margin: 30px 0 20px 0; border-bottom: 2px solid var(--accent-gold); padding-bottom: 6px; display: inline-block;">
                    <i class="fas fa-spell-check" style="margin-right: 8px; color: var(--primary-color);"></i> 2. Best Books for GAT English (200 Marks)
                </h2>

                <div class="book-card">
                    <div class="book-img-box">
                        <img src="{{ asset('assets/images/books/sp_bakshi.svg') }}" alt="Objective General English by S.P. Bakshi" loading="lazy">
                    </div>
                    <div class="book-info">
                        <span class="book-badge">ENGLISH STANDARD</span>
                        <h3>Objective General English</h3>
                        <div class="book-author">By S.P. Bakshi (Arihant Publications)</div>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);">The most recommended book for mastering English grammar rules, spotting errors, idioms, phrasal verbs, and sentence rearrangement (PQRS).</p>
                        <ul class="book-features">
                            <li><i class="fas fa-check"></i> Clear rules for Subject-Verb Agreement, Tenses &amp; Prepositions</li>
                            <li><i class="fas fa-check"></i> Extensive practice drills for Synonyms and Antonyms</li>
                        </ul>
                        <div class="buy-btns">
                            <a href="https://www.amazon.in/dp/9325793072" target="_blank" rel="noopener noreferrer" class="buy-btn-amazon"><i class="fab fa-amazon"></i> Buy on Amazon</a>
                            <a href="https://www.flipkart.com/objective-general-english-sp-bakshi/p/itm9325793072" target="_blank" rel="noopener noreferrer" class="buy-btn-flipkart"><i class="fas fa-shopping-cart"></i> Buy on Flipkart</a>
                        </div>
                    </div>
                </div>

                <div class="book-card">
                    <div class="book-img-box">
                        <img src="{{ asset('assets/images/books/norman_lewis.svg') }}" alt="Word Power Made Easy by Norman Lewis" loading="lazy">
                    </div>
                    <div class="book-info">
                        <span class="book-badge">VOCABULARY BUILDER</span>
                        <h3>Word Power Made Easy</h3>
                        <div class="book-author">By Norman Lewis</div>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);">Unbeatable root-word method to master English vocabulary rapidly. Helps candidates easily solve 30+ vocabulary questions in GAT Paper 2.</p>
                        <ul class="book-features">
                            <li><i class="fas fa-check"></i> Etymology and root-based vocabulary expansion</li>
                            <li><i class="fas fa-check"></i> Quick 15-minute daily practice sessions</li>
                        </ul>
                        <div class="buy-btns">
                            <a href="https://www.amazon.in/dp/8183071007" target="_blank" rel="noopener noreferrer" class="buy-btn-amazon"><i class="fab fa-amazon"></i> Buy on Amazon</a>
                        </div>
                    </div>
                </div>

                <!-- Category 3: PYQ Books -->
                <h2 style="font-size: 1.6rem; color: var(--primary-color); margin: 30px 0 20px 0; border-bottom: 2px solid var(--accent-gold); padding-bottom: 6px; display: inline-block;">
                    <i class="fas fa-clock-rotate-left" style="margin-right: 8px; color: var(--primary-color);"></i> 3. Best PYQ Solved Papers Books
                </h2>

                <div class="book-card">
                    <div class="book-img-box">
                        <img src="{{ asset('assets/images/books/disha_pyq.svg') }}" alt="NDA/NA 11 Year-wise Solved Papers by Disha Publication" loading="lazy">
                    </div>
                    <div class="book-info">
                        <span class="book-badge">TOP PYQ BOOK</span>
                        <h3>NDA/NA 11 Year-wise Solved Papers (2015 - 2025)</h3>
                        <div class="book-author">By Disha Publication</div>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);">Contains authentic UPSC NDA solved papers with errorless step-by-step solutions and trend analysis diagrams.</p>
                        <ul class="book-features">
                            <li><i class="fas fa-check"></i> Authentic past 11-year original UPSC question papers</li>
                            <li><i class="fas fa-check"></i> Step-by-step solutions with concept notes</li>
                        </ul>
                        <div class="buy-btns">
                            <a href="https://dishapublication.com/" target="_blank" rel="noopener noreferrer" class="buy-btn-amazon"><i class="fas fa-globe"></i> Official Disha Store</a>
                            <a href="https://www.amazon.in/dp/9355642817" target="_blank" rel="noopener noreferrer" class="buy-btn-amazon"><i class="fab fa-amazon"></i> Buy on Amazon</a>
                        </div>
                    </div>
                </div>

                <!-- App Practice Banner -->
                <div class="cta-banner" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: var(--white); padding: 35px; border-radius: var(--border-radius); text-align: center; margin-top: 40px;">
                    <h2 style="color: var(--accent-gold); margin-bottom: 10px; font-size: 1.8rem;">Practice 10,000+ Questions Digitally on SenaPrep</h2>
                    <p style="color: rgba(255,255,255,0.85); font-size: 1rem; max-width: 600px; margin: 0 auto 20px;">Why carry heavy books when you can practice chapter-wise questions, mock tests, and timed PYQs directly on your mobile device?</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg">
                        <i class="fab fa-google-play"></i> Install Free SenaPrep Android App
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
