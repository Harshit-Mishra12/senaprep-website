@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Contact Us' => route('contact')
        ]),
        App\Helpers\SEOHelper::getOrganizationSchema()
    ];
@endphp

@section('seo')
    <x-seo 
        title="Contact SenaPrep Support | NDA Prep Assistance"
        description="Have questions regarding SenaPrep NDA mock tests, subscriptions, or app features? Contact our support team at senaprep@gmail.com."
        keywords="contact SenaPrep, SenaPrep email, senaprep@gmail.com, NDA app support"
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
                <i class="fas fa-headset"></i> 24/7 Support Desk
            </div>
            <h1 style="color: var(--white); font-size: 3rem; font-weight: 800; margin-bottom: 12px;">Get in Touch with SenaPrep</h1>
            <p style="color: rgba(255,255,255,0.85); font-size: 1.15rem; max-width: 600px; margin: 0 auto;">We are here to assist you with any questions regarding test series, accounts, or study plans.</p>
        </div>
    </section>

    <!-- Contact Form & Info Grid -->
    <section class="section-padding">
        <div class="container">
            <div class="hero-content" style="grid-template-columns: 1fr 1.2fr; align-items: start;">
                <div class="reveal">
                    <span style="color: var(--accent-gold); font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; font-size: 0.85rem; display: block; margin-bottom: 8px;">CONTACT INFORMATION</span>
                    <h2 style="font-size: 2.2rem; margin-bottom: 20px;">Reach Out to Our Exam Support Team</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px; font-size: 1.05rem;">Whether you need guidance choosing the right <a href="{{ route('plans') }}" style="color: var(--primary-color); font-weight: 700;">membership plan</a>, reporting a technical issue, or inquiring about <a href="{{ route('mock-ssb.register') }}" style="color: var(--primary-color); font-weight: 700;">Mock SSB registration</a>, we are ready to assist.</p>

                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div class="feature-card" style="padding: 20px 24px; display: flex; align-items: center; gap: 16px;">
                            <div class="floating-icon" style="background: var(--accent-gold-light); color: var(--primary-color);"><i class="fas fa-shield-halved"></i></div>
                            <div>
                                <h4 style="font-size: 0.95rem; color: var(--primary-color); margin-bottom: 2px;">Platform</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary); margin: 0;">SenaPrep Defence Academy</p>
                            </div>
                        </div>

                        <div class="feature-card" style="padding: 20px 24px; display: flex; align-items: center; gap: 16px;">
                            <div class="floating-icon" style="background: var(--accent-gold-light); color: var(--primary-color);"><i class="fas fa-envelope"></i></div>
                            <div>
                                <h4 style="font-size: 0.95rem; color: var(--primary-color); margin-bottom: 2px;">Official Support Email</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary); margin: 0;"><a href="mailto:senaprep@gmail.com" style="color: var(--primary-color); font-weight: 600;">senaprep@gmail.com</a></p>
                            </div>
                        </div>

                        <div class="feature-card" style="padding: 20px 24px; display: flex; align-items: center; gap: 16px;">
                            <div class="floating-icon" style="background: var(--accent-gold-light); color: var(--primary-color);"><i class="fas fa-map-location-dot"></i></div>
                            <div>
                                <h4 style="font-size: 0.95rem; color: var(--primary-color); margin-bottom: 2px;">Headquarters Address</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary); margin: 0;">Bandra Kurla Complex (BKC), Mumbai, Maharashtra 400051, India</p>
                            </div>
                        </div>

                        <div class="feature-card" style="padding: 20px 24px; display: flex; align-items: center; gap: 16px;">
                            <div class="floating-icon" style="background: var(--accent-gold-light); color: var(--primary-color);"><i class="fas fa-clock"></i></div>
                            <div>
                                <h4 style="font-size: 0.95rem; color: var(--primary-color); margin-bottom: 2px;">Support Hours</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary); margin: 0;">Mon – Sat: 9:00 AM – 7:00 PM IST</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reveal">
                    <form action="#" class="contact-form" onsubmit="event.preventDefault(); alert('Thank you for reaching out! Our support team will get back to you shortly.');">
                        <h3 style="font-size: 1.5rem; margin-bottom: 24px; color: var(--primary-color);">Send Us a Message</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fullname">Full Name *</label>
                                <input type="text" id="fullname" placeholder="e.g. Rahul Sharma" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" placeholder="e.g. rahul@example.com" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" placeholder="e.g. Inquiry regarding Pro Subscription Plan" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" rows="5" placeholder="How can we help you on your NDA preparation journey?" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <i class="fas fa-paper-plane"></i> Submit Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom Banner -->
    <section class="cta section-padding">
        <div class="container text-center reveal">
            <h2>Download SenaPrep for Instant NDA Practice</h2>
            <p>Access free mock tests, solved PYQ solutions, and daily quizzes on your phone.</p>
            <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg">
                <i class="fab fa-google-play"></i> Install Free Android App
            </a>
        </div>
    </section>
@endsection
