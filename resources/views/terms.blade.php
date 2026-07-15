@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Terms & Conditions' => route('terms')
        ])
    ];
@endphp

@section('seo')
    <x-seo 
        title="Terms & Conditions | SenaPrep"
        description="Review the terms and conditions for using SenaPrep. Learn about our service terms, disclaimer of warranties, and governing law."
        keywords="SenaPrep terms of service, terms and conditions, terms of use"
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
                <img src="{{ asset('assets/images/logo.png') }}" alt="SenaPrep Logo representing Terms and Conditions compliance and user agreement guidelines" style="max-height: 90px; object-fit: contain;">
            </div>
            
            <h1>Terms & Conditions</h1>
            <p style="margin-bottom: 20px;">Last updated: May 12, 2026</p>
            
            <h2>1. Terms of Use</h2>
            <p style="margin-bottom: 20px;">By accessing the SenaPrep platform, you are agreeing to be bound by these terms of service, all applicable laws and regulations, and agree that you are responsible for compliance with any applicable local laws. All services, subscriptions, and educational content provided through SenaPrep are managed by Boxinall Softech Pvt Ltd.</p>

            <h2>2. Use License</h2>
            <p style="margin-bottom: 20px;">Permission is granted to temporarily download one copy of the materials (information or software) on SenaPrep's website for personal, non-commercial transitory viewing only.</p>

            <h2>3. Disclaimer</h2>
            <p style="margin-bottom: 20px;">The materials on SenaPrep's website are provided on an 'as is' basis. SenaPrep makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties including, without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.</p>

            <h2>4. Limitations</h2>
            <p style="margin-bottom: 20px;">In no event shall SenaPrep or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on SenaPrep's website.</p>

            <h2>5. Governing Law</h2>
            <p style="margin-bottom: 30px;">These terms and conditions are governed by and construed in accordance with the laws of India and you irrevocably submit to the exclusive jurisdiction of the courts in New Delhi. For information on data collection, view our <a href="{{ route('privacy') }}" style="color: var(--primary-color); font-weight: 700; text-decoration: none;">Privacy Policy</a>, or resolve your questions through the <a href="{{ route('contact') }}" style="color: var(--primary-color); font-weight: 700; text-decoration: none;">Contact Page</a>.</p>

            <!-- CTA Banner -->
            <div class="cta-banner" style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); padding: 40px; border-radius: 8px; text-align: center; margin-top: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
                <h2 style="color: var(--accent-gold); margin-bottom: 12px; font-size: 1.8rem; font-weight: 800;">Get the Official SenaPrep App</h2>
                <p style="margin-bottom: 25px; color: #cbd5e0; font-size: 1rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">Access safe, secure, and expert-designed study programs directly on your Android phone.</p>
                <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="padding: 12px 30px; font-weight: 700;"><i class="fab fa-google-play" style="margin-right: 8px;"></i> Install Free Android App</a>
            </div>
        </div>
    </section>
@endsection
