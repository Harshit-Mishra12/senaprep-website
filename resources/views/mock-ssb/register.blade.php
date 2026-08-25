@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Mock SSB Interview' => route('mock-ssb.register')
        ])
    ];
@endphp

@section('seo')
    <x-seo 
        title="Mock SSB Interview Registration | SenaPrep"
        description="Register your details to participate in the SenaPrep Mock SSB Interview program. Prepare yourself for the SSB stage with our expert guidance."
        keywords="mock ssb interview, ssb registration, ssb preparation, nda ssb, senaprep ssb, defence ssb prep"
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
    <style>
        .silo-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px;
            align-items: start;
            min-width: 0;
        }
        .silo-content {
            min-width: 0;
        }
        .silo-sidebar h3 {
            font-size: 1rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid var(--accent-gold);
            padding-bottom: 5px;
            font-weight: 700;
        }
        .sidebar-card {
            background: var(--white);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border: 1px solid #eee;
        }
        .sidebar-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-links li {
            margin-bottom: 6px;
        }
        .sidebar-links a {
            color: var(--text-primary);
            text-decoration: none;
            font-size: 0.9rem;
            display: block;
            padding: 8px 12px;
            border-radius: 4px;
            transition: all 0.2s ease-in-out;
        }
        .sidebar-links a:hover {
            background: var(--bg-light);
            color: var(--primary-color);
            padding-left: 16px;
        }
        @media (max-width: 991px) {
            .silo-layout {
                grid-template-columns: 1fr;
            }
            .silo-sidebar {
                position: relative !important;
                top: 0 !important;
                margin-bottom: 30px;
            }
        }
        .ssb-back-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 15px;
            text-decoration: none;
            font-size: 0.95rem;
            transition: var(--transition);
        }
        .ssb-back-link i {
            margin-right: 8px;
            font-size: 0.85rem;
            transition: var(--transition);
        }
        .ssb-back-link:hover {
            color: var(--accent-gold);
        }
        .ssb-back-link:hover i {
            transform: translateX(-4px);
        }
        .ssb-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .ssb-badge {
            display: inline-flex;
            align-items: center;
            background-color: rgba(0, 31, 63, 0.05);
            color: var(--primary-color);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 700;
            border: 1.5px solid var(--primary-color);
            margin-bottom: 15px;
            letter-spacing: 0.5px;
            box-shadow: var(--shadow-sm);
        }
        .ssb-title {
            font-size: 2.8rem;
            color: var(--primary-color);
            margin-bottom: 10px;
            line-height: 1.2;
        }
        .ssb-subtitle {
            font-size: 1.15rem;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .ssb-feature-section {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin-bottom: 30px;
            border: 1px solid rgba(0, 31, 63, 0.08);
        }
        .ssb-feature-grid {
            display: grid;
            grid-template-columns: 1.1fr 1.3fr;
            align-items: stretch;
        }
        .ssb-feature-image {
            position: relative;
            min-height: 250px;
        }
        .optimized-ssb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            position: absolute;
            top: 0;
            left: 0;
        }
        .ssb-feature-content {
            padding: 30px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .ssb-marketing-badge {
            display: inline-flex;
            align-items: center;
            background-color: rgba(255, 204, 0, 0.1);
            color: var(--primary-color);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-bottom: 12px;
            border: 1px solid rgba(255, 204, 0, 0.5);
            align-self: flex-start;
        }
        .ssb-marketing-badge i {
            margin-right: 6px;
            color: #d4af37;
        }
        .ssb-feature-content h2 {
            font-size: 1.4rem;
            color: var(--primary-color);
            margin-bottom: 10px;
            line-height: 1.3;
        }
        .ssb-feature-content p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        .ssb-feature-stats {
            display: flex;
            gap: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            padding-top: 12px;
        }
        .stat-item {
            display: flex;
            flex-direction: column;
        }
        .stat-num {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary-color);
        }
        .stat-label {
            font-size: 0.75rem;
            color: var(--text-secondary);
            font-weight: 500;
        }
        .ssb-form-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(0, 0, 0, 0.05);
            padding: 15px;
            position: relative;
            margin-bottom: 30px;
            overflow: hidden;
            min-height: 600px;
        }
        .ssb-iframe-container {
            width: 100%;
            height: 900px;
            position: relative;
            border-radius: 12px;
            overflow: hidden;
        }
        .ssb-iframe {
            width: 100%;
            height: 100%;
            border: none;
            opacity: 0;
            transition: opacity 0.4s ease-in-out;
        }
        .ssb-loader-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: var(--white);
            z-index: 10;
            transition: opacity 0.4s ease;
        }
        .ssb-spinner {
            width: 60px;
            height: 60px;
            border: 6px solid var(--bg-light);
            border-top: 6px solid var(--primary-color);
            border-bottom: 6px solid var(--accent-gold);
            border-radius: 50%;
            animation: ssb-spin 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
            margin-bottom: 20px;
        }
        @keyframes ssb-spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .ssb-loader-text {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }
        .ssb-note-box {
            text-align: center;
            padding: 20px;
            background-color: rgba(0, 31, 63, 0.03);
            border-radius: 12px;
            margin-bottom: 40px;
            border: 1px dashed rgba(0, 31, 63, 0.2);
        }
        .ssb-note-box p {
            margin: 0;
            font-size: 0.95rem;
            color: var(--text-secondary);
            font-weight: 500;
        }
        .ssb-note-box p i {
            color: #d9534f;
            margin-right: 6px;
        }
        .ssb-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 60px;
        }
        .fallback-card {
            background-color: var(--bg-light);
            border-radius: var(--border-radius);
            padding: 40px 20px;
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
            display: none;
        }
        @media (max-width: 768px) {
            .ssb-title {
                font-size: 2.2rem;
            }
            .ssb-iframe-container {
                height: 1050px;
            }
            .ssb-feature-grid {
                grid-template-columns: 1fr;
            }
            .ssb-feature-image {
                min-height: 200px;
                height: 200px;
            }
            .optimized-ssb-img {
                position: relative;
            }
            .ssb-feature-content {
                padding: 20px 20px;
            }
        }
        @media (max-width: 480px) {
            .ssb-title {
                font-size: 1.8rem;
            }
            .ssb-iframe-container {
                display: none;
            }
            .fallback-card {
                display: block;
            }
            .ssb-form-card {
                min-height: auto;
                background: transparent;
                box-shadow: none;
                border: none;
                padding: 0;
            }
            .ssb-actions {
                flex-direction: column;
            }
        }
    </style>

    <section style="background-color: var(--bg-light); padding: 40px 0 60px 0; margin-top: 75px;">
        <div class="container">
            <div class="silo-layout">
                <!-- Left Sidebar Directory -->
                <aside class="silo-sidebar" style="position: sticky; top: 90px;">
                    <div class="sidebar-card">
                        <h3>NDA Resource Hubs</h3>
                        <ul class="sidebar-links" style="max-height: 400px; overflow-y: auto; padding-right: 5px;">
                            @if(isset($allSilos))
                                @foreach($allSilos as $key => $siloItem)
                                    <li>
                                        <a href="{{ route('silo.landing', $key) }}">
                                            {{ $siloItem['name'] }}
                                        </a>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </aside>

                <!-- Main Content Area -->
                <div class="silo-content">
                    <!-- Back Navigation -->
            <a href="{{ route('home') }}" class="ssb-back-link">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>

            <!-- Header Section -->
            <div class="ssb-header">
                <span class="ssb-badge">
                    🎖️ Mock SSB Interview
                </span>
                <h1 class="ssb-title">Mock SSB Interview Registration</h1>
                <p class="ssb-subtitle">Register your details to participate in the SenaPrep Mock SSB Interview program.</p>
            </div>

            <!-- Optimized Image & Premium Marketing Card -->
            <div class="ssb-feature-section">
                <div class="ssb-feature-grid">
                    <div class="ssb-feature-image">
                        <img src="{{ asset('assets/images/mock_interview_faculty.png') }}" alt="SenaPrep Mock SSB Interview with Faculty Panel" class="optimized-ssb-img">
                    </div>
                    <div class="ssb-feature-content">
                        <div class="ssb-marketing-badge">
                            <i class="fas fa-check-circle"></i> Join 1,000+ defence aspirants already registered
                        </div>
                        <h2>Get Assessed by Our Expert Panel</h2>
                        <p>Prepare under the guidance of expert NDA faculty and experienced assessors. Fill out the form below to book your one-on-one Online Mock SSB Interview slot.</p>
                        <div class="ssb-feature-stats">
                            <div class="stat-item">
                                <span class="stat-num">1,000+</span>
                                <span class="stat-label">Students Registered</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-num">100%</span>
                                <span class="stat-label">Realistic Simulation</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Card / Wrapper -->
            <div class="ssb-form-card">
                <!-- Loading Animation -->
                <div id="iframe-loader" class="ssb-loader-container">
                    <div class="ssb-spinner"></div>
                    <div class="ssb-loader-text">Loading Registration Form...</div>
                </div>

                <!-- Google Form Frame -->
                <div class="ssb-iframe-container">
                    <iframe 
                        id="ssb-google-form"
                        class="ssb-iframe"
                        src="{{ $googleFormUrl }}" 
                        width="100%" 
                        height="100%" 
                        frameborder="0" 
                        marginheight="0" 
                        marginwidth="0"
                        onload="onIframeLoad()"
                    >Loading…</iframe>
                </div>

                <!-- Fallback view for tiny screens or browser blockages -->
                <div class="fallback-card">
                    <i class="fas fa-clipboard-list" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 20px;"></i>
                    <h3 style="margin-bottom: 10px; color: var(--primary-color);">Mock SSB Interview Form</h3>
                    <p style="margin-bottom: 25px; color: var(--text-secondary); line-height: 1.6;">Register directly using Google Forms to save your slot for the Mock SSB preparation session.</p>
                    <a href="{{ $googleFormUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-accent" style="width: 100%; font-weight: 700; text-align: center;">
                        <i class="fab fa-google" style="margin-right: 8px;"></i> Open Google Form
                    </a>
                </div>
            </div>

            <!-- Form footer note -->
            <div class="ssb-note-box">
                <p><i class="fas fa-info-circle"></i> Please make sure the information provided matches your SenaPrep account and NDA application details.</p>
            </div>

            <!-- Action buttons -->
            <div class="ssb-actions">
                <a href="{{ route('home') }}" class="btn btn-primary" style="padding: 14px 40px; text-align: center;">
                    <i class="fas fa-home" style="margin-right: 8px;"></i> Back to Home
                </a>
                <a href="{{ route('plans') }}" class="btn btn-outline" style="padding: 14px 40px; text-align: center;">
                    <i class="fas fa-tags" style="margin-right: 8px;"></i> Explore Plans
                </a>
            </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function onIframeLoad() {
            const loader = document.getElementById('iframe-loader');
            const iframe = document.getElementById('ssb-google-form');
            if (loader) {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 400);
            }
            if (iframe) {
                iframe.style.opacity = '1';
            }
        }

        // Safe fallback in case of loading error
        setTimeout(() => {
            onIframeLoad();
        }, 6000);
    </script>
@endsection
