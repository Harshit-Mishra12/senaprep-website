@extends('layouts.app')

@php
    $faqs = [
        [
            'question' => 'Is the SenaPrep app free for NDA preparation?',
            'answer' => 'Yes! SenaPrep offers free online NDA mock test series, chapter-wise solved PYQs, daily practice quizzes, and essential study notes on Android.'
        ],
        [
            'question' => 'Which NDA subjects are covered in SenaPrep?',
            'answer' => 'SenaPrep covers all NDA examination subjects including Paper I Mathematics (Algebra, Trigonometry, Calculus, Statistics) and Paper II General Ability Test (English, Physics, Chemistry, General Science, History, Geography, Polity, and Current Affairs).'
        ],
        [
            'question' => 'Does SenaPrep provide authentic UPSC NDA solved PYQs?',
            'answer' => 'Yes, SenaPrep provides 10+ years of official UPSC NDA previous year question papers (NDA 1 & NDA 2) with detailed step-by-step solutions verified by expert defence educators.'
        ],
        [
            'question' => 'Can I practice NDA mock tests under real exam conditions?',
            'answer' => 'Absolutely. The SenaPrep mobile app features real-time test timers, negative marking calculators, sectional analysis, and All India Rank (AIR) performance insights.'
        ],
        [
            'question' => 'How can SenaPrep help me prepare for the SSB Interview?',
            'answer' => 'SenaPrep offers specialized Online Mock SSB Interview sessions conducted by experienced defence assessors and former board officers to help you clear the 5-day SSB interview selection process.'
        ]
    ];

    $schemas = [
        App\Helpers\SEOHelper::getOrganizationSchema(),
        App\Helpers\SEOHelper::getMobileApplicationSchema(),
        App\Helpers\SEOHelper::getWebsiteSchema(),
        App\Helpers\SEOHelper::getFAQSchema($faqs)
    ];
@endphp

@section('seo')
    <x-seo 
        title="SenaPrep | #1 NDA Preparation App - Free Online Mock Tests & PYQs"
        description="Crack the UPSC NDA exam with SenaPrep. Access free online mock test series, solved previous year papers (PYQs), chapter-wise study notes, and expert SSB guidance."
        keywords="best app for NDA preparation, NDA mock test app, free NDA online mock test series, NDA solved previous year papers, NDA syllabus practice app, SenaPrep app"
        :schemas="$schemas"
    />
@endsection

@section('preloader')
    <div id="preloader">
        <div class="loader"></div>
        <div class="loader-text">SENAPREP</div>
    </div>
@endsection

@section('footer_tagline')
    <div class="brand-tagline" style="margin-top: 10px; font-style: italic; color: var(--accent-gold); font-size: 0.9rem;">
        “Prepare Today, Crack Tomorrow”
    </div>
@endsection

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <div class="hero-text reveal">
                <div class="badge-chip badge-gold" style="margin-bottom: 20px;">
                    <i class="fas fa-trophy"></i> #1 Rated NDA Exam Preparation App
                </div>
                <h1>Crack NDA with the Best <span class="highlight-gold">Preparation App</span></h1>
                <p>Master the UPSC NDA exam with SenaPrep. Gain instant access to high-yield chapter notes, authentic solved previous year papers (PYQs), and timed online mock test series—all optimized for maximum retention.</p>
                <div class="hero-btns">
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-lg">
                        <i class="fab fa-google-play" style="color: var(--accent-gold); font-size: 1.2rem;"></i> Download Free App
                    </a>
                    <a href="{{ route('plans') }}" class="btn btn-outline btn-lg">View Test Series Plans</a>
                </div>
                <div class="rating-badge">
                    <span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span>
                    <span><strong>4.8 / 5.0</strong> rating on Google Play Store (10,000+ Aspirants)</span>
                </div>
            </div>
            <div class="hero-image reveal">
                <img src="{{ asset('assets/images/hero_app_mockup.png') }}" alt="SenaPrep NDA Preparation Mobile App Interface showing mock test results, solved PYQs and analytics dashboard">
                
                <div class="floating-card floating-card-1">
                    <div class="floating-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="floating-info">
                        <h4>100% Verified PYQs</h4>
                        <p>Detailed step-by-step logic</p>
                    </div>
                </div>

                <div class="floating-card floating-card-2">
                    <div class="floating-icon"><i class="fas fa-chart-line"></i></div>
                    <div class="floating-info">
                        <h4>Live AIR Ranking</h4>
                        <p>Real-time analytics & speed insights</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="stats-strip">
        <div class="container">
            <div class="stats-grid reveal">
                <div class="stat-card">
                    <div class="stat-num">10,000+</div>
                    <div class="stat-desc">Active NDA Aspirants</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num">100+</div>
                    <div class="stat-desc">Full & Chapter Mock Tests</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num">10+ Yrs</div>
                    <div class="stat-desc">Solved UPSC NDA PYQs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-num">98%</div>
                    <div class="stat-desc">Syllabus Coverage</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Features Section -->
    <section class="features section-padding" id="features">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>Why SenaPrep is the #1 NDA App</h2>
                <p>Designed specifically for National Defence Academy candidates to optimize time, focus on high-weightage topics, and maximize scores.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-laptop-code"></i></div>
                    <h3>Real-Time NDA Mock Tests</h3>
                    <p>Simulate actual UPSC NDA exam hall conditions with timed countdowns, negative marking logic, and AIR leaderboards.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-clock-rotate-left"></i></div>
                    <h3>Chapter-Wise Solved PYQs</h3>
                    <p>Practice authentic NDA 1 & NDA 2 previous year questions categorized by subject, chapter, and difficulty level.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-book-bookmark"></i></div>
                    <h3>High-Yield Study Material</h3>
                    <p>Crisp, exam-oriented study notes for Mathematics, English, General Science, History, Geography, and Current Affairs.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Daily Quizzes & Practice Sets</h3>
                    <p>Build daily consistency with 15-minute quick practice quizzes across GS, English grammar, and formulas.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-brain"></i></div>
                    <h3>AI-Powered Weak Area Analytics</h3>
                    <p>Pinpoint exact calculation traps, time sinks, and weak chapters with automated progress insights.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-user-shield"></i></div>
                    <h3>Mock SSB Interview Guidance</h3>
                    <p>One-on-one virtual interview sessions and assessment feedback from former defence officers and expert faculty.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Syllabus & Exam Pattern Overview Section -->
    <section class="section-padding" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>UPSC NDA Exam Structure Covered</h2>
                <p>Complete topic-wise preparation alignment for both NDA Written Papers.</p>
            </div>
            <div class="syllabus-grid reveal">
                <div class="syllabus-card">
                    <div class="syllabus-card-header">
                        <div>
                            <h3>Paper I: Mathematics</h3>
                            <span style="font-size: 0.9rem; color: var(--text-muted);">Duration: 2.5 Hours (120 Questions)</span>
                        </div>
                        <span class="marks-badge">300 Marks</span>
                    </div>
                    <ul class="syllabus-list">
                        <li><i class="fas fa-circle-check"></i> Algebra, Matrices & Determinants</li>
                        <li><i class="fas fa-circle-check"></i> Trigonometry & Height & Distances</li>
                        <li><i class="fas fa-circle-check"></i> Analytical Geometry (2D & 3D)</li>
                        <li><i class="fas fa-circle-check"></i> Differential & Integral Calculus</li>
                        <li><i class="fas fa-circle-check"></i> Vector Algebra, Probability & Statistics</li>
                    </ul>
                    <div style="margin-top: 20px;">
                        <a href="{{ route('qbank.index') }}" style="color: var(--primary-color); font-weight: 700; font-size: 0.95rem;">
                            Practice Mathematics Question Bank <i class="fas fa-arrow-right" style="margin-left: 6px;"></i>
                        </a>
                    </div>
                </div>

                <div class="syllabus-card">
                    <div class="syllabus-card-header">
                        <div>
                            <h3>Paper II: General Ability Test (GAT)</h3>
                            <span style="font-size: 0.9rem; color: var(--text-muted);">Duration: 2.5 Hours (150 Questions)</span>
                        </div>
                        <span class="marks-badge">600 Marks</span>
                    </div>
                    <ul class="syllabus-list">
                        <li><i class="fas fa-circle-check"></i> Part A: English Vocabulary, Grammar & Comprehension (200 Marks)</li>
                        <li><i class="fas fa-circle-check"></i> Part B: Physics, Chemistry & General Science (200 Marks)</li>
                        <li><i class="fas fa-circle-check"></i> Part B: Indian History, Freedom Movement & Geography (120 Marks)</li>
                        <li><i class="fas fa-circle-check"></i> Part B: Indian Polity, Economy & Defence Current Affairs (80 Marks)</li>
                    </ul>
                    <div style="margin-top: 20px;">
                        <a href="{{ route('pyqs.index') }}" style="color: var(--primary-color); font-weight: 700; font-size: 0.95rem;">
                            Explore GAT Previous Year Papers <i class="fas fa-arrow-right" style="margin-left: 6px;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- App Showcase Gallery -->
    <section class="app-showcase section-padding" style="background-color: var(--bg-light);">
        <div class="container text-center">
            <div class="section-title reveal">
                <h2>Seamless Mobile Learning Interface</h2>
                <p>Designed for rapid learning, exam simulation, and deep analysis on Android smartphones and tablets.</p>
            </div>
            <div class="showcase-grid reveal" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(310px, 1fr)); gap: 30px;">
                
                <!-- Feature 1: Real-Time Mock Test -->
                <div class="showcase-card" style="background: var(--white); border-radius: 20px; padding: 20px; box-shadow: var(--shadow-md); border: 1px solid var(--border-color); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='var(--shadow-lg)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                    <div style="border-radius: 16px; overflow: hidden; border: 4px solid #0f172a; margin-bottom: 16px; background: #0f172a;">
                        <img src="{{ asset('assets/images/app_mockup_mock_test.svg') }}" alt="SenaPrep Real-Time NDA Mock Test Simulator UI" loading="lazy" style="width: 100%; height: auto; display: block;">
                    </div>
                    <span class="badge" style="background: var(--accent-gold-light); color: var(--primary-color); font-weight: 800; font-size: 0.75rem; padding: 4px 12px; border-radius: 12px; text-transform: uppercase;">MOCK TEST SIMULATOR</span>
                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin: 10px 0 6px 0;">Timed Exam Simulation</h3>
                    <p style="font-size: 0.88rem; color: var(--text-secondary); line-height: 1.5; margin: 0;">2.5-hour countdown timer, negative marking calculator, and single-tap question navigation.</p>
                </div>

                <!-- Feature 2: Question Bank -->
                <div class="showcase-card" style="background: var(--white); border-radius: 20px; padding: 20px; box-shadow: var(--shadow-md); border: 1px solid var(--border-color); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='var(--shadow-lg)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                    <div style="border-radius: 16px; overflow: hidden; border: 4px solid #0f172a; margin-bottom: 16px; background: #0f172a;">
                        <img src="{{ asset('assets/images/app_mockup_qbank.svg') }}" alt="SenaPrep Chapter-wise Question Bank Screen" loading="lazy" style="width: 100%; height: auto; display: block;">
                    </div>
                    <span class="badge" style="background: var(--accent-gold-light); color: var(--primary-color); font-weight: 800; font-size: 0.75rem; padding: 4px 12px; border-radius: 12px; text-transform: uppercase;">QUESTION BANK</span>
                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin: 10px 0 6px 0;">Topic-Wise Practice Hub</h3>
                    <p style="font-size: 0.88rem; color: var(--text-secondary); line-height: 1.5; margin: 0;">Filter 10,000+ questions by topic, difficulty level, and subject weightage.</p>
                </div>

                <!-- Feature 3: NDA Test Series -->
                <div class="showcase-card" style="background: var(--white); border-radius: 20px; padding: 20px; box-shadow: var(--shadow-md); border: 1px solid var(--border-color); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='var(--shadow-lg)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                    <div style="border-radius: 16px; overflow: hidden; border: 4px solid #0f172a; margin-bottom: 16px; background: #0f172a;">
                        <img src="{{ asset('assets/images/app_mockup_test_series.svg') }}" alt="SenaPrep NDA Test Series Portal Dashboard" loading="lazy" style="width: 100%; height: auto; display: block;">
                    </div>
                    <span class="badge" style="background: var(--accent-gold-light); color: var(--primary-color); font-weight: 800; font-size: 0.75rem; padding: 4px 12px; border-radius: 12px; text-transform: uppercase;">TEST SERIES</span>
                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin: 10px 0 6px 0;">Full-Length Grand Mocks</h3>
                    <p style="font-size: 0.88rem; color: var(--text-secondary); line-height: 1.5; margin: 0;">Comprehensive Paper 1 &amp; Paper 2 test series updated as per UPSC 2026 guidelines.</p>
                </div>

                <!-- Feature 4: Solved Past Year Papers (PYQs) -->
                <div class="showcase-card" style="background: var(--white); border-radius: 20px; padding: 20px; box-shadow: var(--shadow-md); border: 1px solid var(--border-color); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='var(--shadow-lg)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                    <div style="border-radius: 16px; overflow: hidden; border: 4px solid #0f172a; margin-bottom: 16px; background: #0f172a;">
                        <img src="{{ asset('assets/images/app_mockup_pyq.svg') }}" alt="SenaPrep 10-Year Solved NDA PYQs Interface" loading="lazy" style="width: 100%; height: auto; display: block;">
                    </div>
                    <span class="badge" style="background: var(--accent-gold-light); color: var(--primary-color); font-weight: 800; font-size: 0.75rem; padding: 4px 12px; border-radius: 12px; text-transform: uppercase;">PREVIOUS YEAR PAPERS</span>
                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin: 10px 0 6px 0;">10-Year Solved PYQ Archives</h3>
                    <p style="font-size: 0.88rem; color: var(--text-secondary); line-height: 1.5; margin: 0;">Authentic UPSC NDA 1 &amp; 2 past paper sets with official answer keys and PDF downloads.</p>
                </div>

                <!-- Feature 5: All India Rank (AIR) Analytics -->
                <div class="showcase-card" style="background: var(--white); border-radius: 20px; padding: 20px; box-shadow: var(--shadow-md); border: 1px solid var(--border-color); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='var(--shadow-lg)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                    <div style="border-radius: 16px; overflow: hidden; border: 4px solid #0f172a; margin-bottom: 16px; background: #0f172a;">
                        <img src="{{ asset('assets/images/app_mockup_air_rank.svg') }}" alt="SenaPrep All India Rank AIR Leaderboard &amp; Analytics" loading="lazy" style="width: 100%; height: auto; display: block;">
                    </div>
                    <span class="badge" style="background: var(--accent-gold-light); color: var(--primary-color); font-weight: 800; font-size: 0.75rem; padding: 4px 12px; border-radius: 12px; text-transform: uppercase;">AIR RANK &amp; ANALYTICS</span>
                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin: 10px 0 6px 0;">Live AIR Leaderboard</h3>
                    <p style="font-size: 0.88rem; color: var(--text-secondary); line-height: 1.5; margin: 0;">Compare your score against 14,000+ candidates nationwide with AI weak area alerts.</p>
                </div>

                <!-- Feature 6: Detailed Explanations & Solutions -->
                <div class="showcase-card" style="background: var(--white); border-radius: 20px; padding: 20px; box-shadow: var(--shadow-md); border: 1px solid var(--border-color); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='var(--shadow-lg)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='var(--shadow-md)';">
                    <div style="border-radius: 16px; overflow: hidden; border: 4px solid #0f172a; margin-bottom: 16px; background: #0f172a;">
                        <img src="{{ asset('assets/images/app_mockup_explanations.svg') }}" alt="SenaPrep Detailed Step-by-Step Question Explanations" loading="lazy" style="width: 100%; height: auto; display: block;">
                    </div>
                    <span class="badge" style="background: var(--accent-gold-light); color: var(--primary-color); font-weight: 800; font-size: 0.75rem; padding: 4px 12px; border-radius: 12px; text-transform: uppercase;">SOLUTION LOGIC</span>
                    <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin: 10px 0 6px 0;">Step-by-Step Logic</h3>
                    <p style="font-size: 0.88rem; color: var(--text-secondary); line-height: 1.5; margin: 0;">Comprehensive step explanations, shortcut formulas, and expert faculty notes.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Testimonials / Success Stories -->
    <section class="testimonials section-padding" style="background: linear-gradient(180deg, var(--white) 0%, var(--bg-light) 100%);">
        <div class="container">
            <div class="section-title text-center reveal">
                <span class="badge" style="background: var(--accent-gold-light); color: var(--primary-color); font-weight: 800; font-size: 0.8rem; padding: 6px 16px; border-radius: 20px; text-transform: uppercase; letter-spacing: 1.5px; display: inline-block; margin-bottom: 12px;">
                    <i class="fas fa-trophy" style="color: var(--accent-gold); margin-right: 6px;"></i> HALL OF FAME
                </span>
                <h2 style="font-size: clamp(1.8rem, 4vw, 2.6rem); font-weight: 800; color: var(--primary-color);">
                    Candidate Success Stories &amp; Recommended Cadets
                </h2>
                <p style="font-size: 1.05rem; color: var(--text-secondary); max-width: 680px; margin: 0 auto;">
                    Real stories from defence aspirants who cleared the written examination and joined the National Defence Academy with SenaPrep.
                </p>
            </div>

            <div class="features-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
                
                <!-- Story 1: Army Wing -->
                <div class="testimonial-card reveal" style="background: var(--white); border-radius: 16px; padding: 32px 26px; border: 1.5px solid var(--border-color); box-shadow: var(--shadow-sm); position: relative; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.borderColor='var(--primary-color)'; this.style.boxShadow='var(--shadow-md)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                        <span class="badge" style="background: var(--primary-color); color: var(--accent-gold); font-weight: 800; font-size: 0.75rem; padding: 4px 12px; border-radius: 12px;">
                            <i class="fas fa-shield-halved" style="margin-right: 4px;"></i> AIR 42 • ARMY WING
                        </span>
                        <span style="font-size: 0.78rem; font-weight: 700; color: var(--accent-green); display: flex; align-items: center; gap: 4px;">
                            <i class="fas fa-circle-check"></i> Verified Cadet
                        </span>
                    </div>

                    <div class="testimonial-header" style="display: flex; align-items: center; gap: 14px; margin-bottom: 16px;">
                        <div class="user-avatar" style="width: 52px; height: 52px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--accent-gold); font-weight: 800; font-size: 1.2rem; border: 2px solid var(--accent-gold); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            RS
                        </div>
                        <div class="user-meta">
                            <h4 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin: 0 0 2px 0;">Rahul Singh</h4>
                            <span style="font-size: 0.82rem; color: var(--text-muted); font-weight: 600;">Recommended • NDA 1 Course</span>
                        </div>
                    </div>

                    <!-- Score Breakdown Badge -->
                    <div style="background: var(--bg-light); border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px; margin-bottom: 16px; font-size: 0.82rem; color: var(--primary-color); font-weight: 700; display: flex; justify-content: space-between;">
                        <span>Maths: <strong>215/300</strong></span>
                        <span>GAT: <strong>420/600</strong></span>
                        <span>Total: <strong style="color: var(--primary-color);">635/900</strong></span>
                    </div>

                    <div class="stars" style="color: var(--accent-gold); font-size: 0.88rem; margin-bottom: 12px;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>

                    <p class="testimonial-text" style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.65; font-style: normal; margin: 0;">
                        "The chapter-wise PYQ breakdown in SenaPrep was the single biggest reason I cleared Maths with 215 marks. Solving Trigonometry and Calculus questions with step-by-step logic gave me the speed needed to attempt 95+ questions in Paper 1."
                    </p>
                </div>

                <!-- Story 2: Air Force Wing -->
                <div class="testimonial-card reveal" style="background: var(--white); border-radius: 16px; padding: 32px 26px; border: 1.5px solid var(--border-color); box-shadow: var(--shadow-sm); position: relative; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.borderColor='var(--primary-color)'; this.style.boxShadow='var(--shadow-md)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                        <span class="badge" style="background: var(--primary-color); color: var(--accent-gold); font-weight: 800; font-size: 0.75rem; padding: 4px 12px; border-radius: 12px;">
                            <i class="fas fa-plane-departure" style="margin-right: 4px;"></i> AIR 18 • AIR FORCE WING
                        </span>
                        <span style="font-size: 0.78rem; font-weight: 700; color: var(--accent-green); display: flex; align-items: center; gap: 4px;">
                            <i class="fas fa-circle-check"></i> Verified Cadet
                        </span>
                    </div>

                    <div class="testimonial-header" style="display: flex; align-items: center; gap: 14px; margin-bottom: 16px;">
                        <div class="user-avatar" style="width: 52px; height: 52px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--accent-gold); font-weight: 800; font-size: 1.2rem; border: 2px solid var(--accent-gold); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            AR
                        </div>
                        <div class="user-meta">
                            <h4 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin: 0 0 2px 0;">Ananya Roy</h4>
                            <span style="font-size: 0.82rem; color: var(--text-muted); font-weight: 600;">Recommended • Flying Branch</span>
                        </div>
                    </div>

                    <!-- Score Breakdown Badge -->
                    <div style="background: var(--bg-light); border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px; margin-bottom: 16px; font-size: 0.82rem; color: var(--primary-color); font-weight: 700; display: flex; justify-content: space-between;">
                        <span>Maths: <strong>228/300</strong></span>
                        <span>GAT: <strong>445/600</strong></span>
                        <span>Total: <strong style="color: var(--primary-color);">673/900</strong></span>
                    </div>

                    <div class="stars" style="color: var(--accent-gold); font-size: 0.88rem; margin-bottom: 12px;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>

                    <p class="testimonial-text" style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.65; font-style: normal; margin: 0;">
                        "SenaPrep’s timed mock test simulator matches the exact difficulty of UPSC papers. The AIR ranking feature motivated me to reduce negative marking penalties and secure 673 marks in the written exam!"
                    </p>
                </div>

                <!-- Story 3: Naval Wing -->
                <div class="testimonial-card reveal" style="background: var(--white); border-radius: 16px; padding: 32px 26px; border: 1.5px solid var(--border-color); box-shadow: var(--shadow-sm); position: relative; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-6px)'; this.style.borderColor='var(--primary-color)'; this.style.boxShadow='var(--shadow-md)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='var(--border-color)'; this.style.boxShadow='var(--shadow-sm)';">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                        <span class="badge" style="background: var(--primary-color); color: var(--accent-gold); font-weight: 800; font-size: 0.75rem; padding: 4px 12px; border-radius: 12px;">
                            <i class="fas fa-anchor" style="margin-right: 4px;"></i> AIR 85 • NAVY WING
                        </span>
                        <span style="font-size: 0.78rem; font-weight: 700; color: var(--accent-green); display: flex; align-items: center; gap: 4px;">
                            <i class="fas fa-circle-check"></i> Verified Cadet
                        </span>
                    </div>

                    <div class="testimonial-header" style="display: flex; align-items: center; gap: 14px; margin-bottom: 16px;">
                        <div class="user-avatar" style="width: 52px; height: 52px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--accent-gold); font-weight: 800; font-size: 1.2rem; border: 2px solid var(--accent-gold); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            DR
                        </div>
                        <div class="user-meta">
                            <h4 style="font-size: 1.15rem; font-weight: 800; color: var(--primary-color); margin: 0 0 2px 0;">Devansh Rathi</h4>
                            <span style="font-size: 0.82rem; color: var(--text-muted); font-weight: 600;">Recommended • Naval Academy</span>
                        </div>
                    </div>

                    <!-- Score Breakdown Badge -->
                    <div style="background: var(--bg-light); border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px 12px; margin-bottom: 16px; font-size: 0.82rem; color: var(--primary-color); font-weight: 700; display: flex; justify-content: space-between;">
                        <span>Maths: <strong>202/300</strong></span>
                        <span>GAT: <strong>412/600</strong></span>
                        <span>Total: <strong style="color: var(--primary-color);">614/900</strong></span>
                    </div>

                    <div class="stars" style="color: var(--accent-gold); font-size: 0.88rem; margin-bottom: 12px;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>

                    <p class="testimonial-text" style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.65; font-style: normal; margin: 0;">
                        "The GAT General Science &amp; Physics formula cheat-sheets on SenaPrep saved me weeks of manual note-making. The 1-on-1 Mock SSB interview module prepared me thoroughly for Stage 1 PPDT."
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- FAQ Accordion Section -->
    <section class="section-padding" style="background-color: var(--bg-light);" id="faqs">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>Frequently Asked Questions</h2>
                <p>Everything you need to know about the SenaPrep platform and NDA preparation.</p>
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

    <!-- Call to Action Banner -->
    <section class="cta section-padding">
        <div class="container text-center reveal">
            <h2>Start Your NDA Preparation Today</h2>
            <p>Don't wait for the exam date to draw near. Download SenaPrep on Android, attempt free mock tests, and build your confidence step by step.</p>
            <div style="display: flex; justify-content: center; gap: 16px; flex-wrap: wrap;">
                <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg">
                    <i class="fab fa-google-play"></i> Install Free Android App
                </a>
                <a href="{{ route('plans') }}" class="btn btn-outline btn-lg" style="color: var(--white); border-color: var(--white);">
                    Browse Membership Plans
                </a>
            </div>
        </div>
    </section>
@endsection
