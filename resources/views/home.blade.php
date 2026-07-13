@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getOrganizationSchema(),
        App\Helpers\SEOHelper::getMobileApplicationSchema()
    ];
@endphp

@section('seo')
    <x-seo 
        title="SenaPrep | Best App for NDA Preparation & Mock Tests"
        description="SenaPrep is the ultimate NDA exam preparation app. Access free online mock tests, solved previous year question papers (PYQs), and comprehensive study material."
        keywords="best app for NDA preparation, NDA mock test app, NDA syllabus practice app, free NDA online mock test series, SenaPrep app"
        :schemas="$schemas"
    />
@endsection

@section('preloader')
    <!-- Preloader -->
    <div id="preloader">
        <div class="loader"></div>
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
                <h1>Crack NDA with the Best <span style="color: var(--accent-gold);">Preparation</span> App</h1>
                <p>Join thousands of aspirants using SenaPrep to master the NDA exam. Access high-yield study material, free online mock test series, and solved previous year papers all in one place.</p>
                <div class="hero-btns">
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-primary"><i class="fab fa-google-play"></i> Download App</a>
                    <a href="{{ route('plans') }}" class="btn btn-outline">Explore Plans</a>
                </div>
            </div>
            <div class="hero-image reveal">
                <img src="{{ asset('assets/images/hero.png') }}" alt="SenaPrep Mobile App Interface Mockup representing NDA smart preparation study platform">
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features section-padding" id="features">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>Why SenaPrep?</h2>
                <p>Everything you need to ace the NDA exam, simplified.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-file-alt"></i></div>
                    <h3>NDA Mock Tests</h3>
                    <p>Real-time exam experience with detailed performance analysis and AIR.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-history"></i></div>
                    <h3>PYQ Practice</h3>
                    <p>Chapter-wise previous year questions with detailed video solutions.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-book-open"></i></div>
                    <h3>Study Material</h3>
                    <p>Concise and high-yield notes designed specifically for the NDA syllabus.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-tasks"></i></div>
                    <h3>Daily Quizzes</h3>
                    <p>Stay sharp with daily practice sets across GS, Maths, and English.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Progress Tracking</h3>
                    <p>AI-powered insights into your strengths and weak areas.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-chess-knight"></i></div>
                    <h3>Expert Strategy</h3>
                    <p>Guidance from toppers and defence experts on how to approach the exam.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- App Showcase Section -->
    <section class="app-showcase section-padding" style="background-color: var(--bg-light);">
        <div class="container text-center">
            <div class="section-title reveal">
                <h2>Modern App Experience</h2>
                <p>Learning on the go has never been this smooth.</p>
            </div>
            <div class="showcase-grid reveal">
                <img src="{{ asset('assets/images/portfolio1.jpeg') }}" alt="SenaPrep App - Practice NDA Mock Tests on Android" loading="lazy">
                <img src="{{ asset('assets/images/portfolio2.jpeg') }}" alt="SenaPrep App - Detailed Explanations & Progress Tracking" loading="lazy">
                <img src="{{ asset('assets/images/portfolio3.jpeg') }}" alt="SenaPrep App - Syllabus Chapter-wise Notes & Material" loading="lazy">
                <img src="{{ asset('assets/images/portfolio4.jpeg') }}" alt="SenaPrep App - Expert Study Strategy & Daily Quizzes" loading="lazy">
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials section-padding">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>Student Success Stories</h2>
                <p>Hear from students who cracked NDA with SenaPrep.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card reveal">
                    <p>"The mock tests are very close to the actual exam. Helped me manage time efficiently."</p>
                    <div style="margin-top: 20px; font-weight: 700;">- Rahul Singh (NDA 1 2025)</div>
                </div>
                <div class="feature-card reveal">
                    <p>"Chapter-wise PYQs and strategy sessions are a game changer for NDA aspirants."</p>
                    <div style="margin-top: 20px; font-weight: 700;">- Amit Verma (NDA 2 2024)</div>
                </div>
                <div class="feature-card reveal">
                    <p>"Best app for NDA preparation. The content is very structured and easy to follow."</p>
                    <div style="margin-top: 20px; font-weight: 700;">- Priya Sharma (NDA 1 2025)</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta section-padding" style="background-color: var(--primary-color); color: var(--white);">
        <div class="container text-center reveal">
            <h2>Start Your NDA Journey Today</h2>
            <p style="color: var(--text-secondary); margin-bottom: 40px; font-size: 1.2rem;">Don't wait for the right moment. Create it. Download SenaPrep and start preparing.</p>
            <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg">Get Started for Free</a>
        </div>
    </section>
@endsection
