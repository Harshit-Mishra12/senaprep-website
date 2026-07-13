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
            <h1>Privacy Policy</h1>
            <p style="margin-bottom: 20px;">Last updated: May 12, 2026</p>
            
            <h3>1. Introduction</h3>
            <p style="margin-bottom: 20px;">Welcome to SenaPrep. SenaPrep is owned and operated by Boxinall Softech Pvt Ltd. We respect your privacy and are committed to protecting your personal data. This privacy policy will inform you as to how we look after your personal data when you visit our website or use our mobile application.</p>

            <h3>2. Data We Collect</h3>
            <div style="margin-bottom: 20px;">
                <p style="margin-bottom: 10px;">We may collect, use, store and transfer different kinds of personal data about you which we have grouped together as follows:</p>
                <ul style="margin-left: 20px; margin-bottom: 20px; list-style: disc;">
                    <li>Identity Data: Includes first name, last name, username or similar identifier.</li>
                    <li>Contact Data: Includes email address and telephone numbers.</li>
                    <li>Technical Data: Includes internet protocol (IP) address, login data, browser type and version.</li>
                    <li>Usage Data: Includes information about how you use our website, app, and services.</li>
                </ul>
            </div>

            <h3>3. How We Use Your Data</h3>
            <div style="margin-bottom: 20px;">
                <p style="margin-bottom: 10px;">We will only use your personal data when the law allows us to. Most commonly, we will use your personal data in the following circumstances:</p>
                <ul style="margin-left: 20px; margin-bottom: 20px; list-style: disc;">
                    <li>To register you as a new customer.</li>
                    <li>To provide the services you requested.</li>
                    <li>To manage our relationship with you.</li>
                    <li>To improve our website, products/services, and marketing.</li>
                </ul>
            </div>

            <h3>4. Data Security</h3>
            <p style="margin-bottom: 20px;">We have put in place appropriate security measures to prevent your personal data from being accidentally lost, used or accessed in an unauthorized way, altered or disclosed.</p>

            <h3>5. Contact Us</h3>
            <p>If you have any questions about this privacy policy or our privacy practices, please contact us at: support@senaprep.in</p>
        </div>
    </section>
@endsection
