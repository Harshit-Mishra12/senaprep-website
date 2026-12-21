@extends('layouts.app')

@php
    $faqs = [
        [
            'question' => 'Can I access the SenaPrep content on multiple devices?',
            'answer' => 'Yes, you can log in to the SenaPrep Android app from any mobile phone or tablet using your registered user account.'
        ],
        [
            'question' => 'Is there a money-back refund guarantee?',
            'answer' => 'Yes, we offer a 7-day no-questions-asked refund policy for all our premium subscription plans if you are not fully satisfied.'
        ],
        [
            'question' => 'Are all NDA mock test series updated as per the latest UPSC pattern?',
            'answer' => 'Absolutely. Our defence academic faculty continuously updates all mock tests, questions, and solution keys to reflect current UPSC NDA standards.'
        ],
        [
            'question' => 'What payment methods are supported on SenaPrep?',
            'answer' => 'We support all major payment gateways including UPI (Google Pay, PhonePe, Paytm), Debit/Credit Cards, and Net Banking.'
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
        title="NDA Test Series Pricing Plans & Subscription | SenaPrep"
        description="Subscribe to SenaPrep's affordable NDA test series. Unlock unlimited mock tests, solved previous year papers (PYQs), and AI analytics from under ₹3/day."
        keywords="NDA mock test app, free NDA online mock test series, NDA test series price, SenaPrep subscription plans, affordable NDA coaching"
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
        “Prepare Today, Crack Tomorrow”
    </div>
@endsection

@section('content')
    <!-- Page Header -->
    <section class="section-padding" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: var(--white); text-align: center; margin-top: 70px; padding: 70px 0;">
        <div class="container">
            <div class="badge-chip badge-white" style="margin-bottom: 16px;">
                <i class="fas fa-tags"></i> API-Powered Live Subscription Gateway
            </div>
            <h1 style="color: var(--white); font-size: 3rem; font-weight: 800; margin-bottom: 12px;">SenaPrep Subscription Plans</h1>
            <p style="color: rgba(255,255,255,0.85); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">Unlock full-length NDA mock test series, solved PYQ banks, and detailed video logic.</p>
        </div>
    </section>

    <!-- Pricing Cards Section -->
    <section class="section-padding">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>Select the Ideal Plan for Your Exam Target</h2>
                <p>Transparent pricing. Synchronized live via SenaPrep Subscription API.</p>
            </div>

            <div id="api-plans-loading" class="text-center" style="display: none; padding: 30px;">
                <div class="loader" style="margin: 0 auto 10px;"></div>
                <p style="color: var(--text-muted); font-size: 0.9rem;">Fetching live subscription plans...</p>
            </div>

            <div id="plans-container" class="features-grid" style="align-items: stretch;">
                @if(isset($plans) && count($plans) > 0)
                    @foreach($plans as $index => $plan)
                        @php
                            $isPopular = Str::contains(strtolower($plan->name), 'pro');
                            $isElite = Str::contains(strtolower($plan->name), 'elite') || Str::contains(strtolower($plan->name), 'unlimited');
                        @endphp
                        <div class="feature-card reveal text-center" 
                             style="display: flex; flex-direction: column; justify-content: space-between; {{ $isPopular ? 'border-color: var(--accent-gold); border-width: 2px; position: relative; transform: scale(1.03); box-shadow: var(--shadow-lg);' : '' }}">
                            
                            @if($isPopular)
                                <div style="position: absolute; top: -14px; left: 50%; transform: translateX(-50%); background: var(--accent-gold); color: var(--primary-color); padding: 5px 18px; border-radius: 20px; font-weight: 800; font-size: 0.8rem; letter-spacing: 1px; box-shadow: 0 4px 12px rgba(255, 204, 0, 0.4);">
                                    MOST POPULAR
                                </div>
                            @endif

                            <div>
                                <div class="badge-chip badge-gold" style="margin-bottom: 15px; {{ $isPopular ? 'margin-top: 10px;' : '' }}">
                                    {{ $isPopular ? 'RECOMMENDED' : ($isElite ? 'BEST VALUE' : 'STARTER') }}
                                </div>
                                
                                <h3 style="font-size: 1.5rem; color: var(--primary-color);">{{ $plan->name }}</h3>
                                
                                <div style="font-size: 2.8rem; font-weight: 800; margin: 18px 0; color: var(--primary-color);">
                                    ₹{{ (int)$plan->price }} 
                                    <span style="font-size: 0.95rem; font-weight: 500; color: var(--text-muted);">
                                        / {{ $plan->duration }} {{ $plan->duration_type == 1 ? 'Month(s)' : 'Year(s)' }}
                                    </span>
                                </div>

                                @if(!empty($plan->social_proof_text))
                                    <div style="background: var(--accent-gold-light); padding: 8px 12px; border-radius: 6px; font-size: 0.85rem; color: var(--primary-color); font-weight: 700; margin-bottom: 18px;">
                                        <i class="fas fa-certificate" style="color: var(--accent-gold); margin-right: 4px;"></i> {{ $plan->social_proof_text }}
                                    </div>
                                @endif

                                <div style="text-align: left; font-size: 0.92rem; color: var(--text-secondary); margin-bottom: 25px; line-height: 1.6;">
                                    {!! $plan->description !!}
                                </div>
                            </div>

                            <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn {{ $isPopular ? 'btn-primary' : 'btn-outline' }} w-100">
                                <i class="fab fa-google-play"></i> Subscribe via App
                            </a>
                        </div>
                    @endforeach
                @else
                    <!-- Default Static Fallback Cards -->
                    <div class="feature-card reveal text-center" style="display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <div class="badge-chip badge-gold" style="margin-bottom: 15px;">STARTER</div>
                            <h3 style="font-size: 1.6rem; color: var(--primary-color);">Sena Basic</h3>
                            <div style="font-size: 2.8rem; font-weight: 800; margin: 20px 0; color: var(--primary-color);">
                                ₹156 <span style="font-size: 1rem; font-weight: 500; color: var(--text-muted);">/ 6 Months</span>
                            </div>
                            <ul style="margin-bottom: 30px; text-align: left; font-size: 0.95rem;">
                                <li style="margin-bottom: 12px;"><i class="fas fa-circle-check" style="color: var(--accent-green);"></i> Chapter-wise Mock Tests</li>
                                <li style="margin-bottom: 12px;"><i class="fas fa-circle-check" style="color: var(--accent-green);"></i> Solved PYQ Papers</li>
                                <li style="margin-bottom: 12px;"><i class="fas fa-circle-check" style="color: var(--accent-green);"></i> Full Question Bank</li>
                            </ul>
                        </div>
                        <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-outline w-100">Get Started</a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- FAQ Accordion Section -->
    <section class="section-padding" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>Pricing &amp; Subscription FAQs</h2>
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

    <!-- Client-Side API Integration for Live Subscriptions -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            fetch('/api/open-gateway/subscriptions')
                .then(response => response.json())
                .then(res => {
                    if (res.success && res.data && res.data.length > 0) {
                        const container = document.getElementById('plans-container');
                        if (!container) return;
                        
                        let html = '';
                        res.data.forEach((plan, index) => {
                            const isPopular = plan.name.toLowerCase().includes('pro');
                            const isElite = plan.name.toLowerCase().includes('elite') || plan.name.toLowerCase().includes('unlimited');
                            const durationLabel = plan.duration_type == 1 ? 'Month(s)' : 'Year(s)';

                            html += `
                                <div class="feature-card reveal text-center" style="display: flex; flex-direction: column; justify-content: space-between; ${isPopular ? 'border-color: var(--accent-gold); border-width: 2px; position: relative; transform: scale(1.03); box-shadow: var(--shadow-lg);' : ''}">
                                    ${isPopular ? '<div style="position: absolute; top: -14px; left: 50%; transform: translateX(-50%); background: var(--accent-gold); color: var(--primary-color); padding: 5px 18px; border-radius: 20px; font-weight: 800; font-size: 0.8rem; letter-spacing: 1px; box-shadow: 0 4px 12px rgba(255, 204, 0, 0.4);">MOST POPULAR</div>' : ''}
                                    <div>
                                        <div class="badge-chip badge-gold" style="margin-bottom: 15px; ${isPopular ? 'margin-top: 10px;' : ''}">
                                            ${isPopular ? 'RECOMMENDED' : (isElite ? 'BEST VALUE' : 'STARTER')}
                                        </div>
                                        <h3 style="font-size: 1.5rem; color: var(--primary-color);">${plan.name}</h3>
                                        <div style="font-size: 2.8rem; font-weight: 800; margin: 18px 0; color: var(--primary-color);">
                                            ₹${parseInt(plan.price)} <span style="font-size: 0.95rem; font-weight: 500; color: var(--text-muted);">/ ${plan.duration} ${durationLabel}</span>
                                        </div>
                                        ${plan.social_proof_text ? `<div style="background: var(--accent-gold-light); padding: 8px 12px; border-radius: 6px; font-size: 0.85rem; color: var(--primary-color); font-weight: 700; margin-bottom: 18px;"><i class="fas fa-certificate" style="color: var(--accent-gold); margin-right: 4px;"></i> ${plan.social_proof_text}</div>` : ''}
                                        <div style="text-align: left; font-size: 0.92rem; color: var(--text-secondary); margin-bottom: 25px; line-height: 1.6;">
                                            ${plan.description}
                                        </div>
                                    </div>
                                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn ${isPopular ? 'btn-primary' : 'btn-outline'} w-100">
                                        <i class="fab fa-google-play"></i> Subscribe via App
                                    </a>
                                </div>
                            `;
                        });

                        container.innerHTML = html;
                        if (typeof window.revealOnScroll === 'function') {
                            window.revealOnScroll();
                        } else {
                            container.querySelectorAll('.reveal').forEach(el => el.classList.add('active'));
                        }
                    }
                })
                .catch(err => console.log('Subscription API info:', err));
        });
    </script>
@endsection
