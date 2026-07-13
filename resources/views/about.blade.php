@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'About Us' => route('about')
        ]),
        App\Helpers\SEOHelper::getArticleSchema(
            'About SenaPrep - Our Mission & Advantage',
            'SenaPrep is an NDA preparation platform developed by Boxinall Softech Pvt Ltd to help students prepare smarter and crack NDA exams efficiently.',
            route('about')
        )
    ];
@endphp

@section('seo')
    <x-seo 
        title="About SenaPrep | The Best App for NDA Preparation"
        description="Learn about SenaPrep's mission to provide the best NDA preparation app experience. Developed by Boxinall Softech, we empower defence leaders of tomorrow."
        keywords="about SenaPrep, best app for NDA preparation, Boxinall Softech Pvt Ltd, NDA study app, defence education"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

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
    <!-- Page Header -->
    <section class="section-padding" style="background-color: var(--primary-color); color: var(--white); text-align: center; margin-top: 70px;">
        <div class="container">
            <h1 style="color: var(--white); font-size: 3rem;">About SenaPrep</h1>
            <p style="color: var(--text-secondary);">Empowering the next generation of defence leaders.</p>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="section-padding">
        <div class="container">
            <div class="hero-content" style="grid-template-columns: 1fr; text-align: center;">
                <div class="hero-text reveal" style="max-width: 800px; margin: 0 auto;">
                    <h2>Our Mission</h2>
                    <p>SenaPrep is the best NDA preparation app and web platform, developed by Boxinall Softech Pvt Ltd to help students prepare smarter, practice mock tests, and crack NDA exams efficiently.</p>
                    <p>We understand the discipline, dedication, and determination required to join the National Defence Academy. Our platform combines technology with expert pedagogy to provide a structured learning path that goes beyond just books.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section class="section-padding" style="background-color: var(--bg-light);">
        <div class="container">
            <div class="section-title text-center reveal">
                <h2>The SenaPrep Advantage</h2>
                <p>What sets us apart in the field of defence education.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card reveal">
                    <h3>Student-First Approach</h3>
                    <p>Every feature in the SenaPrep app is designed based on feedback from real NDA aspirants. We iterate fast to solve your preparation hurdles.</p>
                </div>
                <div class="feature-card reveal">
                    <h3>Quality Over Quantity</h3>
                    <p>We don't overwhelm you with content. We provide high-yield notes and questions that actually appear in the exam.</p>
                </div>
                <div class="feature-card reveal">
                    <h3>Affordable Excellence</h3>
                    <p>Top-tier coaching shouldn't cost a fortune. We keep our plans affordable so that money never stops a dreamer.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
