@extends('layouts.app')

@php
    $faqs = [
        [
            'question' => 'Can I access the content on multiple devices?',
            'answer' => 'Yes, you can log in to the SenaPrep app from any of your mobile devices using your registered account.'
        ],
        [
            'question' => 'Is there a refund policy?',
            'answer' => 'We offer a 7-day no-questions-asked refund policy for our premium plans if you are not satisfied.'
        ],
        [
            'question' => 'Are the mock tests updated as per the latest pattern?',
            'answer' => 'Absolutely. Our academic team ensures that all mock tests align perfectly with the current UPSC NDA exam pattern.'
        ]
    ];

    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Plans & Pricing' => route('plans')
        ]),
        App\Helpers\SEOHelper::getFAQSchema($faqs)
    ];
@endphp

@section('seo')
    <x-seo 
        title="NDA Mock Test Series Pricing Plans | SenaPrep App"
        description="Access SenaPrep's premium NDA mock test series, solved previous year papers (PYQs), and comprehensive study plans. Choose basic, pro, or unlimited options."
        keywords="NDA mock test app, free NDA online mock test series, NDA test series price, SenaPrep subscription plans"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('footer_tagline')
    <div class="brand-tagline" style="margin-top: 10px; font-style: italic; color: var(--accent-gold); font-size: 0.9rem;">
        “Prepare Today, Crack Tomorrow”
    </div>
@endsection

@section('content')
    <!-- Page Header -->
    <section class="section-padding"
        style="background-color: var(--primary-color); color: var(--white); text-align: center; margin-top: 70px;">
        <div class="container">
            <h1 style="color: var(--white); font-size: 3rem;">NDA Test Series Plans & Pricing</h1>
            <p style="color: var(--text-secondary);">Subscribe to SenaPrep's premium NDA mock test series and unlock solved previous year papers (PYQs).</p>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="section-padding">
        <div class="container">
            <div class="split-grid" style="margin-bottom: 50px;">
                <div class="hero-text reveal">
                    <h2>Select Your SenaPrep Premium Plan</h2>
                    <p>Unlock thousands of expert-crafted NDA practice questions, comprehensive mock test series, and detailed step-by-step solved previous year papers (PYQs). Choose the membership plan that best fits your study schedule.</p>
                    <p>Have questions before subscribing? Reach out to us via our <a href="{{ route('contact') }}" style="color: var(--primary-color); font-weight: 700; text-decoration: none;">contact page</a> or read about our mission on the <a href="{{ route('about') }}" style="color: var(--primary-color); font-weight: 700; text-decoration: none;">about page</a>.</p>
                </div>
                <div class="hero-image reveal" style="text-align: center;">
                    <img src="{{ asset('assets/images/portfolio2.jpeg') }}" alt="SenaPrep Premium Mock Test Series features, performance analytics and practice questions list mockup" style="width: 100%; max-width: 450px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); object-fit: cover;">
                </div>
            </div>

            <div class="features-grid">
                <!-- Sena Basic Plan -->
                <div class="feature-card reveal text-center">
                    <h3>Sena Basic</h3>
                    <div style="font-size: 2.5rem; font-weight: 800; margin: 20px 0;">₹199 <span
                            style="font-size: 1rem; font-weight: 400; color: var(--text-secondary);">/month</span></div>
                    <ul style="margin-bottom: 30px; text-align: left;">
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> Perfect for
                            last-minute revision</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> Complete access to
                            NDA Mock Tests</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> Full Question Bank
                            access</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> Under ₹7/day</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> 1 Month Validity</li>
                    </ul>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank"
                        rel="noopener noreferrer" class="btn btn-outline" style="width: 100%;">Get Started</a>
                </div>

                <!-- Sena Pro Plan -->
                <div class="feature-card reveal text-center"
                    style="border-color: var(--accent-gold); position: relative; transform: scale(1.05);">
                    <div
                        style="position: absolute; top: -15px; left: 50%; transform: translateX(-50%); background: var(--accent-gold); color: var(--primary-color); padding: 5px 15px; border-radius: 20px; font-weight: 700; font-size: 0.8rem;">
                        MOST POPULAR</div>
                    <h3>Sena Pro</h3>
                    <div style="font-size: 2.5rem; font-weight: 800; margin: 20px 0;">₹399 <span
                            style="font-size: 1rem; font-weight: 400; color: var(--text-secondary);">/3 months</span>
                    </div>
                    <ul style="margin-bottom: 30px; text-align: left;">
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> Prep till exam
                            (₹133/month)</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> Full access + Premium
                            explanations</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> All Mock Tests &
                            Q-Bank</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> AI Progress Tracking
                            & AIR</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> 3 Months Validity
                        </li>
                    </ul>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank"
                        rel="noopener noreferrer" class="btn btn-primary" style="width: 100%;">Buy Now</a>
                </div>

                <!-- Sena Unlimited Plan -->
                <div class="feature-card reveal text-center">
                    <h3>Sena Unlimited</h3>
                    <div style="font-size: 2.5rem; font-weight: 800; margin: 20px 0;">₹999 <span
                            style="font-size: 1rem; font-weight: 400; color: var(--text-secondary);">/year</span></div>
                    <ul style="margin-bottom: 30px; text-align: left;">
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> Best Value! Under
                            ₹3/day</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> Complete 1-year
                            coverage</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> Access to NDA 1 & NDA
                            2</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> Comprehensive Notes &
                            Materials</li>
                        <li><i class="fas fa-check" style="color: green; margin-right: 10px;"></i> 12 Months Validity
                        </li>
                    </ul>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank"
                        rel="noopener noreferrer" class="btn btn-outline" style="width: 100%;">Join Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section-padding" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>Frequently Asked Questions</h2>
            </div>
            <div style="max-width: 800px; margin: 0 auto;">
                <div class="feature-card reveal" style="margin-bottom: 20px;">
                    <h4 style="margin-bottom: 10px;">Can I access the content on multiple devices?</h4>
                    <p>Yes, you can log in to the SenaPrep app from any of your mobile devices using your registered
                        account.</p>
                </div>
                <div class="feature-card reveal" style="margin-bottom: 20px;">
                    <h4 style="margin-bottom: 10px;">Is there a refund policy?</h4>
                    <p>We offer a 7-day no-questions-asked refund policy for our premium plans if you are not satisfied.</p>
                </div>
                <div class="feature-card reveal" style="margin-bottom: 20px;">
                    <h4 style="margin-bottom: 10px;">Are the mock tests updated as per the latest pattern?</h4>
                    <p>Absolutely. Our academic team ensures that all mock tests align perfectly with the current UPSC
                        NDA exam pattern.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-padding" style="background-color: var(--primary-color); color: var(--white); text-align: center;">
        <div class="container reveal">
            <h2>Access Premium NDA Content on Your Mobile Device</h2>
            <p style="color: var(--text-secondary); margin-bottom: 30px; font-size: 1.15rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">Practice chapter-wise tests, monitor progress, and learn anytime, anywhere. Install the SenaPrep app for free.</p>
            <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="font-weight: 700; padding: 12px 30px;"><i class="fab fa-google-play" style="margin-right: 8px;"></i> Install Free Android App</a>
        </div>
    </section>
@endsection
