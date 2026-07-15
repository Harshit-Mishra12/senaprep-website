@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Privacy Policy' => route('privacy')
        ])
    ];
@endphp

@section('seo')
    <x-seo 
        title="Privacy Policy | SenaPrep"
        description="Read the privacy policy of SenaPrep to understand how we collect, store, and protect your personal data when using our website and application."
        keywords="SenaPrep privacy policy, data safety, privacy practices"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('footer_tagline', '')

@section('content')
    <!-- Content -->
    <section class="section-padding" style="margin-top: 70px;">
        <div class="container" style="max-width: 900px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <img src="{{ asset('assets/images/logo.png') }}" alt="SenaPrep Logo representing Data Protection, Privacy Policy and Security Compliance" style="max-height: 90px; object-fit: contain;">
            </div>
            
            <h1>Privacy Policy</h1>
            <p style="margin-bottom: 20px;">Last updated: May 12, 2026</p>
            
            <h2>1. Introduction</h2>
            <p style="margin-bottom: 20px;">Welcome to SenaPrep. SenaPrep is owned and operated by Boxinall Softech Pvt Ltd. We respect your privacy and are committed to protecting your personal data. This privacy policy will inform you as to how we look after your personal data when you visit our website or use our mobile application.</p>

            <h2>2. Data We Collect</h2>
            <div style="margin-bottom: 20px;">
                <p style="margin-bottom: 10px;">We may collect, use, store and transfer different kinds of personal data about you which we have grouped together as follows:</p>
                <ul style="margin-left: 20px; margin-bottom: 20px; list-style: disc;">
                    <li>Identity Data: Includes first name, last name, username or similar identifier.</li>
                    <li>Contact Data: Includes email address and telephone numbers.</li>
                    <li>Technical Data: Includes internet protocol (IP) address, login data, browser type and version.</li>
                    <li>Usage Data: Includes information about how you use our website, app, and services.</li>
                </ul>
            </div>

            <h2>3. How We Use Your Data</h2>
            <div style="margin-bottom: 20px;">
                <p style="margin-bottom: 10px;">We will only use your personal data when the law allows us to. Most commonly, we will use your personal data in the following circumstances:</p>
                <ul style="margin-left: 20px; margin-bottom: 20px; list-style: disc;">
                    <li>To register you as a new customer.</li>
                    <li>To provide the services you requested.</li>
                    <li>To manage our relationship with you.</li>
                    <li>To improve our website, products/services, and marketing.</li>
                </ul>
            </div>

            <h2>4. Data Security</h2>
            <p style="margin-bottom: 20px;">We have put in place appropriate security measures to prevent your personal data from being accidentally lost, used or accessed in an unauthorized way, altered or disclosed.</p>

            <h2>5. Contact Us</h2>
            <p style="margin-bottom: 30px;">If you have any questions about this privacy policy or our privacy practices, please contact us at: support@senaprep.in. For more details on your rights, please read our <a href="{{ route('terms') }}" style="color: var(--primary-color); font-weight: 700; text-decoration: none;">Terms & Conditions</a> page, or reach out to us directly through the <a href="{{ route('contact') }}" style="color: var(--primary-color); font-weight: 700; text-decoration: none;">Contact Page</a>.</p>

            <!-- CTA Banner -->
            <div class="cta-banner" style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); padding: 40px; border-radius: 8px; text-align: center; margin-top: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
                <h2 style="color: var(--accent-gold); margin-bottom: 12px; font-size: 1.8rem; font-weight: 800;">Get the Official SenaPrep App</h2>
                <p style="margin-bottom: 25px; color: #cbd5e0; font-size: 1rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">Access safe, secure, and expert-designed study programs directly on your Android phone.</p>
                <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="padding: 12px 30px; font-weight: 700;"><i class="fab fa-google-play" style="margin-right: 8px;"></i> Install Free Android App</a>
            </div>
        </div>
    </section>
@endsection
