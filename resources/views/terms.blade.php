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
            <h1>Terms & Conditions</h1>
            <p style="margin-bottom: 20px;">Last updated: May 12, 2026</p>
            
            <h3>1. Terms of Use</h3>
            <p style="margin-bottom: 20px;">By accessing the SenaPrep platform, you are agreeing to be bound by these terms of service, all applicable laws and regulations, and agree that you are responsible for compliance with any applicable local laws. All services, subscriptions, and educational content provided through SenaPrep are managed by Boxinall Softech Pvt Ltd.</p>

            <h3>2. Use License</h3>
            <p style="margin-bottom: 20px;">Permission is granted to temporarily download one copy of the materials (information or software) on SenaPrep's website for personal, non-commercial transitory viewing only.</p>

            <h3>3. Disclaimer</h3>
            <p style="margin-bottom: 20px;">The materials on SenaPrep's website are provided on an 'as is' basis. SenaPrep makes no warranties, expressed or implied, and hereby disclaims and negates all other warranties including, without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.</p>

            <h3>4. Limitations</h3>
            <p style="margin-bottom: 20px;">In no event shall SenaPrep or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on SenaPrep's website.</p>

            <h3>5. Governing Law</h3>
            <p>These terms and conditions are governed by and construed in accordance with the laws of India and you irrevocably submit to the exclusive jurisdiction of the courts in New Delhi.</p>
        </div>
    </section>
@endsection
