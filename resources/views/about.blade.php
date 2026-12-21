@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'About Us' => route('about')
        ]),
        App\Helpers\SEOHelper::getArticleSchema(
            'About SenaPrep - Our Mission & Defence Prep Advantage',
            'SenaPrep is an NDA preparation platform designed to help students prepare smarter and crack NDA exams efficiently.',
            route('about'),
            asset('assets/images/hero_app_mockup.png'),
            'SenaPrep Defence Team',
            '2026-09-30'
        ),
        App\Helpers\SEOHelper::getEducationalOrganizationSchema()
    ];

    $faqs = [
        [
            'question' => 'Who developed the SenaPrep NDA platform?',
            'answer' => 'SenaPrep is conceptualized and developed by a dedicated team of defence education experts and technologists committed to building accessible, high-yield digital learning tools for defence aspirants across India.'
        ],
        [
            'question' => 'How does SenaPrep help in clearing both Paper 1 & Paper 2 cutoffs?',
            'answer' => 'SenaPrep provides chapter-wise practice questions, timed mock tests, formula shortcuts, and detailed solution logic for Paper 1 (Mathematics - 300 marks) and Paper 2 (GAT - 600 marks), ensuring you clear both individual sectional cutoffs and high aggregate scores.'
        ],
        [
            'question' => 'Can I practice questions offline on the SenaPrep Mobile App?',
            'answer' => 'Yes! The SenaPrep Android app allows you to download chapter test sets and review bookmarked questions offline anytime without an active internet connection.'
        ]
    ];
@endphp

@section('seo')
    <x-seo 
        title="About SenaPrep | Leading UPSC NDA Exam Preparation Platform"
        description="Discover SenaPrep's mission to empower NDA aspirants across India with AI analytics, chapter-wise test series, solved PYQs, and expert SSB guidance."
        keywords="about SenaPrep, NDA preparation platform, best app for NDA exam, UPSC NDA coaching, defence academy prep"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('preloader')
    <div id="preloader">
        <div class="loader"></div>
        <div class="loader-text">SENAPREP</div>
    </div>
@endsection

@section('footer_tagline')
    <div class="brand-tagline" style="margin-top: 10px; font-style: italic; color: var(--accent-gold); font-size: 0.9rem;">
        “Prepare Today, Serve Tomorrow”
    </div>
@endsection

@section('content')
    <!-- Page Hero Banner -->
    <section class="section-padding" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: var(--white); text-align: center; margin-top: 70px; padding: 80px 0 60px 0; position: relative; overflow: hidden;">
        <div style="position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 100%; height: 100%; background: radial-gradient(circle, rgba(255, 204, 0, 0.08) 0%, transparent 70%); pointer-events: none;"></div>
        <div class="container" style="position: relative; z-index: 2;">
            <div class="badge-chip badge-gold" style="margin-bottom: 18px; display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px; border-radius: 20px; background: var(--accent-gold-light); color: var(--accent-gold); font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">
                <i class="fas fa-shield-halved"></i> India's Trusted Defence Exam Engine
            </div>
            <h1 style="color: var(--white); font-size: clamp(2.2rem, 5vw, 3.4rem); font-weight: 800; margin-bottom: 16px; line-height: 1.2;">
                Empowering Future Leaders of the Indian Armed Forces
            </h1>
            <p style="color: rgba(255,255,255,0.88); font-size: clamp(1rem, 2.5vw, 1.2rem); max-width: 750px; margin: 0 auto 30px; line-height: 1.7;">
                SenaPrep combines academic rigor, real-time analytics, and mobile technology to make UPSC NDA preparation structured, accessible, and affordable for every cadet.
            </p>
            <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="font-weight: 800;">
                    <i class="fab fa-google-play"></i> Get SenaPrep App
                </a>
                <a href="{{ route('plans') }}" class="btn btn-outline" style="color: var(--white); border-color: rgba(255,255,255,0.4); font-weight: 700;">
                    <i class="fas fa-tags"></i> View Membership Plans
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Counter Strip -->
    <div class="stats-strip" style="background: var(--primary-color); border-bottom: 2px solid var(--accent-gold); padding: 35px 0;">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-num">10,000+</div>
                    <div class="stat-desc">Verified Practice MCQs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num">50,000+</div>
                    <div class="stat-desc">Registered NDA Aspirants</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num">98.4%</div>
                    <div class="stat-desc">UPSC Syllabus Alignment</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num">4.9 ★</div>
                    <div class="stat-desc">Candidate Satisfaction</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Our Story & Purpose Section -->
    <section class="section-padding">
        <div class="container">
            <div class="hero-content" style="grid-template-columns: 1fr 1fr; gap: 50px; align-items: center;">
                <div class="hero-text reveal">
                    <span style="color: var(--primary-color); font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; font-size: 0.85rem; display: block; margin-bottom: 8px;">OUR GENESIS &amp; MISSION</span>
                    <h2 style="font-size: 2.2rem; margin-bottom: 20px; color: var(--primary-color);">Bridging the Gap Between Ambition and Merit</h2>
                    <p style="font-size: 1.05rem; color: var(--text-secondary); line-height: 1.7; margin-bottom: 15px;">
                        Every year, over 3 lakh candidates across India dream of joining the Army, Navy, and Air Force through the UPSC National Defence Academy (NDA) examination. However, traditional coaching institutes often charge exorbitant fees upwards of ₹50,000, leaving thousands of bright candidates in small towns without structured guidance.
                    </p>
                    <p style="font-size: 1.05rem; color: var(--text-secondary); line-height: 1.7; margin-bottom: 20px;">
                        SenaPrep was created to democratize defence education. By combining expert-crafted pedagogy with smart mobile test engines, we bring full-length mock exams, chapter-wise practice sets, formula cheat-sheets, and 10-year solved PYQs directly to candidates' smartphones—at less than ₹3/day.
                    </p>

                    <div style="background: var(--bg-light); border-left: 4px solid var(--accent-gold); padding: 18px 22px; border-radius: 6px; margin-top: 20px;">
                        <h4 style="font-size: 1.05rem; color: var(--primary-color); margin-bottom: 6px; font-weight: 800;">
                            <i class="fas fa-quote-left" style="color: var(--accent-gold); margin-right: 8px;"></i> Our Vision Statement
                        </h4>
                        <p style="font-size: 0.95rem; color: var(--text-primary); font-style: italic; margin: 0;">
                            "To build India’s most comprehensive, transparent, and student-centric digital ecosystem for defence examination preparation, enabling every disciplined aspirant to realize their dream of serving the Motherland."
                        </p>
                    </div>
                </div>

                <div class="hero-image reveal" style="text-align: center;">
                    <div style="position: relative; display: inline-block; width: 100%; max-width: 480px;">
                        <img src="{{ asset('assets/images/hero_app_mockup.png') }}" alt="SenaPrep NDA App Mockup" style="width: 100%; border-radius: var(--border-radius); box-shadow: var(--shadow-lg); object-fit: cover; border: 1px solid var(--border-color);">
                        <div style="position: absolute; bottom: -20px; right: -20px; background: var(--primary-color); color: var(--white); padding: 16px 24px; border-radius: 12px; box-shadow: var(--shadow-md); text-align: left; border: 2px solid var(--accent-gold);">
                            <div style="font-size: 1.4rem; font-weight: 800; color: var(--accent-gold);">100% Authentic</div>
                            <div style="font-size: 0.82rem; opacity: 0.9;">Latest UPSC Pattern 2026</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Pillars / Ethical Values -->
    <section class="section-padding" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>Built Upon Defence Ethos &amp; Academic Rigor</h2>
                <p>The core values driving our platform design, content creation, and cadet support.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card reveal" style="background: var(--white); border-radius: 12px; padding: 32px 26px;">
                    <div class="feature-icon" style="background: var(--accent-gold-light); color: var(--primary-color);"><i class="fas fa-compass"></i></div>
                    <h3 style="font-size: 1.3rem; margin-bottom: 10px;">100% Exam Relevance</h3>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.6;">
                        We eliminate fluff and out-of-syllabus questions. Every question bank item and mock test paper strictly adheres to UPSC weightage rules across Mathematics and GAT.
                    </p>
                </div>

                <div class="feature-card reveal" style="background: var(--white); border-radius: 12px; padding: 32px 26px;">
                    <div class="feature-icon" style="background: var(--accent-gold-light); color: var(--primary-color);"><i class="fas fa-chart-line"></i></div>
                    <h3 style="font-size: 1.3rem; margin-bottom: 10px;">Smart AI Analytics</h3>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.6;">
                        Our algorithms track your speed per question, topic accuracy percentiles, and negative marking penalties to pinpoint exact weak areas for targeted revision.
                    </p>
                </div>

                <div class="feature-card reveal" style="background: var(--white); border-radius: 12px; padding: 32px 26px;">
                    <div class="feature-icon" style="background: var(--accent-gold-light); color: var(--primary-color);"><i class="fas fa-hand-holding-hand"></i></div>
                    <h3 style="font-size: 1.3rem; margin-bottom: 10px;">Affordable Transparency</h3>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.6;">
                        No hidden fees or overpriced packages. SenaPrep offers complete access to mock test series, solved PYQs, and topic notes for under ₹3/day.
                    </p>
                </div>

                <div class="feature-card reveal" style="background: var(--white); border-radius: 12px; padding: 32px 26px;">
                    <div class="feature-icon" style="background: var(--accent-gold-light); color: var(--primary-color);"><i class="fas fa-mobile-screen"></i></div>
                    <h3 style="font-size: 1.3rem; margin-bottom: 10px;">Offline Practice Mode</h3>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.6;">
                        Download test sets and practice offline on your phone during travel or remote study hours without needing internet connectivity.
                    </p>
                </div>

                <div class="feature-card reveal" style="background: var(--white); border-radius: 12px; padding: 32px 26px;">
                    <div class="feature-icon" style="background: var(--accent-gold-light); color: var(--primary-color);"><i class="fas fa-medal"></i></div>
                    <h3 style="font-size: 1.3rem; margin-bottom: 10px;">SSB Guidance Portal</h3>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.6;">
                        Preparation doesn't stop at written exams. Get access to OIR practice, PPDT story writing guides, and 1-on-1 virtual mock interviews.
                    </p>
                </div>

                <div class="feature-card reveal" style="background: var(--white); border-radius: 12px; padding: 32px 26px;">
                    <div class="feature-icon" style="background: var(--accent-gold-light); color: var(--primary-color);"><i class="fas fa-user-shield"></i></div>
                    <h3 style="font-size: 1.3rem; margin-bottom: 10px;">Trusted Technology</h3>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.6;">
                        Engineered with enterprise-grade security and ultra-fast servers for seamless test execution.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic & Resource Directory Navigation -->
    <section class="section-padding">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>Explore the SenaPrep Ecosystem</h2>
                <p>Navigate directly to our key study hubs, test series, and past paper archives.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card reveal text-center" style="background: var(--white); border-radius: 12px; padding: 30px 20px;">
                    <div class="feature-icon" style="margin: 0 auto 16px; background: var(--primary-color); color: var(--accent-gold);"><i class="fas fa-calculator"></i></div>
                    <h3 style="font-size: 1.25rem;">NDA Mathematics Hub</h3>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 18px;">Master Algebra, Trigonometry, Calculus, and Coordinate Geometry with shortcut techniques.</p>
                    <a href="{{ route('silo.landing', 'nda-maths') }}" class="btn btn-outline btn-sm w-100">Explore Maths Hub</a>
                </div>

                <div class="feature-card reveal text-center" style="background: var(--white); border-radius: 12px; padding: 30px 20px;">
                    <div class="feature-icon" style="margin: 0 auto 16px; background: var(--primary-color); color: var(--accent-gold);"><i class="fas fa-atom"></i></div>
                    <h3 style="font-size: 1.25rem;">NDA General Science</h3>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 18px;">Detailed Physics laws, Chemistry reactions, and Biology health concepts for GAT (400 Marks).</p>
                    <a href="{{ route('silo.landing', 'nda-physics') }}" class="btn btn-outline btn-sm w-100">Explore Science Hub</a>
                </div>

                <div class="feature-card reveal text-center" style="background: var(--white); border-radius: 12px; padding: 30px 20px;">
                    <div class="feature-icon" style="margin: 0 auto 16px; background: var(--primary-color); color: var(--accent-gold);"><i class="fas fa-file-invoice"></i></div>
                    <h3 style="font-size: 1.25rem;">Solved PYQ Archives</h3>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 18px;">Attempt authentic UPSC NDA 1 &amp; 2 papers with step-by-step verified answer keys.</p>
                    <a href="{{ route('pyqs.index') }}" class="btn btn-outline btn-sm w-100">Browse Solved PYQs</a>
                </div>

                <div class="feature-card reveal text-center" style="background: var(--white); border-radius: 12px; padding: 30px 20px;">
                    <div class="feature-icon" style="margin: 0 auto 16px; background: var(--primary-color); color: var(--accent-gold);"><i class="fas fa-layer-group"></i></div>
                    <h3 style="font-size: 1.25rem;">Question Bank Directory</h3>
                    <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 18px;">Practice 10,000+ chapter-wise and topic-wise MCQs formatted for instant test feedback.</p>
                    <a href="{{ route('qbank.index') }}" class="btn btn-outline btn-sm w-100">Open Question Bank</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section-padding" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>Frequently Asked Questions About SenaPrep</h2>
            </div>
            
            <div class="faq-accordion reveal">
                @foreach($faqs as $index => $faq)
                    <div class="faq-item {{ $index === 0 ? 'active' : '' }}">
                        <div class="faq-question">
                            <span>{{ $faq['question'] }}</span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>{{ $faq['answer'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Bottom App CTA Banner -->
    <section class="cta section-padding" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: var(--white); text-align: center;">
        <div class="container reveal">
            <span style="color: var(--accent-gold); font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase; font-size: 0.85rem; display: block; margin-bottom: 10px;">START YOUR DEFENCE JOURNEY</span>
            <h2 style="color: var(--white); font-size: clamp(2rem, 4vw, 2.8rem); margin-bottom: 16px;">Ready to Wear the Uniform?</h2>
            <p style="color: rgba(255, 255, 255, 0.85); font-size: 1.15rem; max-width: 650px; margin: 0 auto 30px;">
                Download the SenaPrep Android app today to access full mock test series, chapter-wise MCQs, and daily leaderboard challenges.
            </p>
            <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="font-weight: 800; padding: 14px 32px;">
                <i class="fab fa-google-play"></i> Download Free Android App
            </a>
        </div>
    </section>
@endsection
