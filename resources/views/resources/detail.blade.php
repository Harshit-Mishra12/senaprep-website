@extends('layouts.app')

@php
    $allResources = require config_path('nda_resources.php');
    
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'NDA Resources' => route('resources.show', $slug)
        ]),
        App\Helpers\SEOHelper::getArticleSchema(
            $data['title'],
            $data['meta_description'],
            route('resources.show', $slug),
            asset('assets/images/logo.png'),
            'SenaPrep Defence Team',
            '2026-07-01'
        )
    ];

    if (!empty($data['faqs'])) {
        $schemas[] = App\Helpers\SEOHelper::getFAQSchema($data['faqs']);
    }
@endphp

@section('seo')
    <x-seo 
        :title="$data['title']"
        :description="$data['meta_description']"
        :keywords="$data['keywords']"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('content')
<style>
    .resource-sidebar h3 {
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
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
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
    .sidebar-links li.active a {
        background: var(--primary-color);
        color: var(--white);
        font-weight: 600;
    }
    .article-body h2 {
        color: var(--primary-color);
        margin-top: 35px;
        margin-bottom: 15px;
        font-size: 1.6rem;
        border-bottom: 1px solid #eee;
        padding-bottom: 8px;
    }
    .article-body h3 {
        color: var(--text-primary);
        margin-top: 25px;
        margin-bottom: 10px;
        font-size: 1.25rem;
    }
    .article-body p {
        line-height: 1.75;
        margin-bottom: 15px;
        color: #4a5568;
    }
    .article-body ul, .article-body ol {
        margin-left: 25px;
        margin-bottom: 20px;
        line-height: 1.75;
        color: #4a5568;
    }
    .article-body li {
        margin-bottom: 8px;
    }
    .resource-layout {
        min-width: 0;
    }
    .resource-content {
        min-width: 0;
    }
    @media (max-width: 991px) {
        .resource-layout {
            grid-template-columns: 1fr !important;
        }
        .resource-sidebar {
            position: relative !important;
            top: 0 !important;
            margin-bottom: 30px;
        }
    }
    @media (max-width: 768px) {
        .resource-content {
            padding: 25px 20px !important;
        }
        .resource-content h1 {
            font-size: 1.8rem !important;
        }
        .article-body h2 {
            font-size: 1.35rem !important;
        }
        .cta-banner {
            padding: 30px 20px !important;
        }
        .cta-banner h2 {
            font-size: 1.4rem !important;
        }
    }
</style>

<section class="section-padding" style="margin-top: 70px; background-color: var(--bg-light);">
    <div class="container">
        <!-- Breadcrumbs -->
        <div class="breadcrumbs" style="margin-bottom: 25px; font-size: 0.85rem; color: var(--text-secondary);">
            <a href="{{ route('home') }}" style="color: var(--text-secondary); text-decoration: none;">Home</a> 
            <span style="margin: 0 8px;">&raquo;</span> 
            <span style="color: var(--text-secondary);">NDA Resources</span> 
            <span style="margin: 0 8px;">&raquo;</span> 
            <span style="color: var(--primary-color); font-weight: 600;">{{ $data['h1'] }}</span>
        </div>
        
        <div class="resource-layout" style="display: grid; grid-template-columns: 300px 1fr; gap: 40px; align-items: start;">
            <!-- Left Sidebar -->
            <aside class="resource-sidebar" style="position: sticky; top: 90px;">
                <div class="sidebar-card">
                    <h3>Related Topics</h3>
                    <ul class="sidebar-links">
                        @foreach($data['sidebar_links'] as $linkSlug)
                            @if(isset($allResources[$linkSlug]))
                                <li class="{{ $slug === $linkSlug ? 'active' : '' }}">
                                    <a href="{{ route('resources.show', $linkSlug) }}">
                                        {{ $allResources[$linkSlug]['h1'] }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
                
                <div class="sidebar-card" style="margin-top: 20px;">
                    <h3>NDA Directory</h3>
                    <ul class="sidebar-links" style="max-height: 350px; overflow-y: auto; padding-right: 5px;">
                        @foreach($allResources as $key => $res)
                            <li class="{{ $slug === $key ? 'active' : '' }}">
                                <a href="{{ route('resources.show', $key) }}" style="font-size: 0.85rem; padding: 6px 10px;">
                                    {{ $res['h1'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
            
            <!-- Main Content Area -->
            <article class="resource-content" style="background: var(--white); padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eee;">
                <h1 style="margin-bottom: 15px; color: var(--primary-color); font-size: 2.4rem; line-height: 1.2; font-weight: 800;">{{ $data['h1'] }}</h1>
                
                <div class="meta-info" style="display: flex; gap: 20px; margin-bottom: 30px; font-size: 0.8rem; color: var(--text-secondary); border-bottom: 1px solid #eee; padding-bottom: 15px;">
                    <span><i class="far fa-calendar-alt" style="margin-right: 5px;"></i> Updated: July 2026</span>
                    <span><i class="far fa-check-circle" style="margin-right: 5px;"></i> Verified Expert Study Material</span>
                </div>

                <div class="featured-image" style="margin-bottom: 25px; border-radius: 8px; overflow: hidden; max-height: 350px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                    <img src="{{ asset('assets/images/portfolio3.jpeg') }}" alt="{{ $data['h1'] }} Featured Study Guide - SenaPrep UPSC NDA Preparation Material" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                
                <div class="article-body">
                    {!! $data['content_html'] !!}
                </div>
                
                @if(!empty($data['faqs']))
                    <div class="faq-section" style="margin-top: 50px; border-top: 1px solid #eee; padding-top: 35px;">
                        <h2 style="margin-bottom: 25px; color: var(--primary-color); font-weight: 700;">Frequently Asked Questions</h2>
                        @foreach($data['faqs'] as $faq)
                            <div class="faq-card" style="background: var(--bg-light); padding: 20px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid var(--accent-gold);">
                                <h4 style="margin-bottom: 8px; color: var(--primary-color); font-weight: 700; font-size: 1.05rem;">{{ $faq['question'] }}</h4>
                                <p style="margin-bottom: 0; color: #4a5568; line-height: 1.6;">{{ $faq['answer'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
                
                <!-- CTA Banner -->
                <div class="cta-banner" style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); padding: 40px; border-radius: 8px; text-align: center; margin-top: 50px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
                    <h2 style="color: var(--accent-gold); margin-bottom: 12px; font-size: 1.8rem; font-weight: 800; border: none; padding-bottom: 0;">Ace Your NDA Exam with SenaPrep</h2>
                    <p style="margin-bottom: 25px; color: #cbd5e0; font-size: 1rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">Practice chapter-wise quizzes, study notes, access previous year papers and mock tests directly on your phone.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="padding: 12px 30px; font-weight: 700;"><i class="fab fa-google-play" style="margin-right: 8px;"></i> Download Free Android App</a>
                </div>
            </article>
        </div>
    </div>
</section>
@endsection
