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
        .ssb-container {
            max-width: 850px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .ssb-back-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 30px;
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
            margin-bottom: 40px;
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
            margin-bottom: 20px;
            letter-spacing: 0.5px;
            box-shadow: var(--shadow-sm);
        }
        .ssb-title {
            font-size: 2.8rem;
            color: var(--primary-color);
            margin-bottom: 12px;
            line-height: 1.2;
        }
        .ssb-subtitle {
            font-size: 1.15rem;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }
        .ssb-info-card {
            background-color: var(--primary-color);
            color: var(--white);
            border-radius: var(--border-radius);
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
            border-left: 5px solid var(--accent-gold);
        }
        .ssb-info-card h3 {
            color: var(--white);
            font-size: 1.3rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        .ssb-info-card h3 i {
            color: var(--accent-gold);
            margin-right: 10px;
            font-size: 1.4rem;
        }
        .ssb-info-card p {
            color: var(--white);
            font-size: 1rem;
            line-height: 1.6;
            margin: 0;
            opacity: 0.9;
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

    <section class="section-padding" style="background-color: var(--bg-light); margin-top: 70px;">
        <div class="ssb-container">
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

            <!-- Info Card -->
            <div class="ssb-info-card">
                <h3><i class="fas fa-shield-alt"></i> Prepare yourself for the next stage</h3>
                <p>Complete the registration form below. Our team will use these details to contact you regarding the Mock SSB Interview.</p>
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
