@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Current Affairs' => route('current-affairs')
        ]),
        App\Helpers\SEOHelper::getArticleSchema(
            'UPSC NDA & CDS Daily Current Affairs Hub - PIB & Defence Digest',
            '100% Factually accurate daily current affairs for UPSC NDA, CDS and AFCAT aspirants curated from PIB and Ministry of Defence.',
            route('current-affairs'),
            asset('assets/images/hero_app_mockup.png'),
            'SenaPrep Defence Editorial Team',
            date('Y-m-d')
        ),
        App\Helpers\SEOHelper::getEducationalOrganizationSchema()
    ];
@endphp

@section('seo')
    <x-seo 
        title="UPSC NDA & CDS Daily Current Affairs | PIB Defence Digest | SenaPrep"
        description="Daily fact-checked current affairs for UPSC NDA 1 & 2, CDS, and AFCAT exams. Defence news, national updates, science & tech, and economy summaries from PIB."
        keywords="NDA current affairs, CDS current affairs 2026, defence current affairs, PIB defence news, UPSC NDA general awareness, daily current affairs digest"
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

@section('content')
<style>
    /* Hero Banner */
    .ca-hero {
        background: linear-gradient(135deg, #001f3f 0%, #001226 100%);
        padding: 110px 0 22px 0;
        text-align: center;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .ca-hero h1 {
        font-size: 1.75rem;
        font-weight: 800;
        margin-top: 10px;
        margin-bottom: 14px;
        letter-spacing: -0.3px;
        line-height: 1.3;
    }
    .ticker-bar-compact {
        max-width: 850px;
        margin: 10px auto 0 auto;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 50px;
        padding: 6px 16px;
        display: flex;
        align-items: center;
        text-align: left;
        gap: 8px;
    }

    /* 2-Column Desktop Grid Layout */
    .ca-layout {
        display: grid;
        grid-template-columns: 310px 1fr;
        gap: 30px;
        align-items: start;
    }
    .ca-sidebar-desktop {
        display: flex;
        flex-direction: column;
        gap: 20px;
        position: sticky;
        top: 90px;
    }
    .ca-sidebar-card {
        background: #ffffff;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        border: 1px solid #e2e8f0;
    }
    .ca-sidebar-card h4 {
        font-size: 0.92rem;
        font-weight: 800;
        color: #001f3f;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 2px solid var(--accent-gold, #d4af37);
        padding-bottom: 6px;
    }

    /* Category Navigation Links */
    .cat-nav-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .cat-nav-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 0.88rem;
        font-weight: 600;
        color: #334155;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .cat-nav-link.active {
        background: #001f3f;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(0,31,63,0.2);
    }
    .cat-nav-link:not(.active):hover {
        background: #f1f5f9;
        color: #001f3f;
    }

    /* Subcategory List Items */
    .subcat-menu-list {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-top: 10px;
    }
    .subcat-menu-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        transition: all 0.2s ease;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    .subcat-menu-item.active {
        background: var(--accent-gold, #d4af37);
        color: #001f3f !important;
        border-color: var(--accent-gold, #d4af37);
        font-weight: 800;
    }
    .subcat-menu-item:not(.active):hover {
        background: #e2e8f0;
        color: #001f3f;
    }
    .subcat-badge-count {
        background: rgba(0,0,0,0.06);
        padding: 2px 7px;
        border-radius: 20px;
        font-size: 0.72rem;
    }

    /* Date Filter Pills */
    .date-preset-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }
    .date-pill-btn {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .date-pill-btn.active {
        background: #001f3f;
        color: #ffffff !important;
    }
    .date-pill-btn:not(.active) {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    /* Standout Action Header & Controls */
    .ca-action-toolbar {
        background: #ffffff;
        padding: 12px 18px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
    }
    .ca-toolbar-status-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .ca-toolbar-actions-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .ca-toolbar-tools-group {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .ca-mode-toggle {
        display: inline-flex;
        background: #f1f5f9;
        padding: 3px;
        border-radius: 50px;
        border: 1px solid #cbd5e1;
    }
    .ca-mode-btn {
        padding: 6px 14px;
        border-radius: 50px;
        border: none;
        background: transparent;
        font-size: 0.8rem;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .ca-mode-btn.active {
        background: #001f3f;
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(0,31,63,0.25);
    }
    .ca-tool-btn {
        padding: 7px 14px;
        border-radius: 50px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #001f3f;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .ca-tool-btn:hover {
        background: #f8fafc;
        border-color: #001f3f;
    }
    .ca-tool-btn-gold {
        background: linear-gradient(135deg, #d4af37 0%, #c59b27 100%);
        color: #001f3f;
        border: none;
        box-shadow: 0 2px 10px rgba(212,175,55,0.3);
    }
    .ca-tool-btn-gold:hover {
        filter: brightness(1.06);
    }

    /* Audio Pod Player Bar */
    .ca-audio-player {
        background: linear-gradient(135deg, #001f3f 0%, #0a2d54 100%);
        color: #ffffff;
        padding: 14px 20px;
        border-radius: 14px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        box-shadow: 0 6px 20px rgba(0,31,63,0.15);
        border: 1px solid rgba(255,255,255,0.12);
    }
    .ca-audio-info {
        display: flex;
        align-items: center;
        gap: 14px;
        flex: 1;
        min-width: 260px;
    }
    .ca-audio-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(212,175,55,0.2);
        color: var(--accent-gold, #d4af37);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .ca-audio-controls {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ca-audio-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,0.2);
        background: rgba(255,255,255,0.1);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 0.85rem;
        transition: all 0.2s ease;
    }
    .ca-audio-btn:hover {
        background: rgba(255,255,255,0.25);
        transform: scale(1.05);
    }
    .ca-audio-btn-play {
        width: 42px;
        height: 42px;
        background: var(--accent-gold, #d4af37);
        color: #001f3f;
        border: none;
        font-size: 1.05rem;
        font-weight: 800;
    }
    .ca-audio-btn-play:hover {
        background: #f1c40f;
        color: #000;
    }
    .ca-audio-speed-btn {
        padding: 4px 10px;
        border-radius: 50px;
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.2);
        color: #e2e8f0;
        font-size: 0.75rem;
        font-weight: 700;
        cursor: pointer;
    }
    .ca-soundwave {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        height: 14px;
        margin-left: 6px;
    }
    .ca-soundwave-bar {
        width: 3px;
        height: 100%;
        background: var(--accent-gold, #d4af37);
        border-radius: 3px;
        animation: caWave 1s ease-in-out infinite;
    }
    .ca-soundwave-bar:nth-child(2) { animation-delay: 0.2s; }
    .ca-soundwave-bar:nth-child(3) { animation-delay: 0.4s; }
    .ca-soundwave-bar:nth-child(4) { animation-delay: 0.6s; }
    @keyframes caWave {
        0%, 100% { height: 4px; }
        50% { height: 14px; }
    }

    /* Right Main Feed Cards */
    .ca-card-grid {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .ca-item-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 24px;
        width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(0,0,0,0.03);
    }
    .ca-item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(0,0,0,0.06);
        border-color: #cbd5e1;
    }
    .ca-summary-text {
        font-size: 0.96rem;
        color: #334155;
        line-height: 1.65;
        margin-bottom: 16px;
    }

    /* Interactive Feature Accordions on Cards */
    .ca-interactive-tools {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
    }
    .ca-badge-toggle-btn {
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
    }
    .ca-badge-toggle-btn:hover {
        background: #edf2f7;
    }
    .ca-badge-toggle-btn.btn-mcq-active {
        background: #e0f2fe;
        color: #0369a1;
        border-color: #7dd3fc;
    }
    .ca-badge-toggle-btn.btn-ssb-active {
        background: #fef3c7;
        color: #92400e;
        border-color: #fde68a;
    }

    /* Expandable MCQ Box */
    .ca-mcq-box {
        display: none;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 14px;
    }
    .ca-mcq-option {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 12px;
        margin-bottom: 6px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }
    .ca-mcq-option:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }
    .ca-mcq-option.correct {
        background: #dcfce7 !important;
        border-color: #22c55e !important;
        color: #15803d !important;
        font-weight: 700;
    }
    .ca-mcq-option.incorrect {
        background: #fee2e2 !important;
        border-color: #ef4444 !important;
        color: #b91c1c !important;
    }
    .ca-mcq-explanation {
        display: none;
        background: #ffffff;
        border-left: 4px solid #0284c7;
        padding: 10px 14px;
        border-radius: 6px;
        margin-top: 10px;
        font-size: 0.82rem;
        color: #334155;
        line-height: 1.5;
    }

    /* Expandable SSB Box */
    .ca-ssb-box {
        display: none;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 14px;
    }
    .ca-ssb-point {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
        font-size: 0.84rem;
        color: #451a03;
        line-height: 1.5;
    }
    .ca-ssb-point:last-child {
        margin-bottom: 0;
    }
    .ca-ssb-icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #fef3c7;
        border: 1px solid #fcd34d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        color: #b45309;
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* Flashcard Mode Styles */
    .ca-flashcard-deck {
        display: none;
    }
    .ca-flashcard-container {
        perspective: 1200px;
        max-width: 680px;
        margin: 0 auto;
    }
    .ca-flashcard {
        position: relative;
        width: 100%;
        min-height: 380px;
        transform-style: preserve-3d;
        transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .ca-flashcard.flipped {
        transform: rotateY(180deg);
    }
    .ca-flashcard-face {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        border-radius: 20px;
        padding: 30px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    .ca-flashcard-front {
        background: #ffffff;
    }
    .ca-flashcard-back {
        background: #001f3f;
        color: #ffffff;
        transform: rotateY(180deg);
    }
    .ca-flashcard-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        margin-top: 24px;
    }

    /* Modal for Military Exercises Matrix */
    .ca-modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 31, 63, 0.7);
        backdrop-filter: blur(4px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .ca-modal-overlay.active {
        display: flex;
    }
    .ca-modal-box {
        background: #ffffff;
        border-radius: 20px;
        max-width: 900px;
        width: 100%;
        max-height: 85vh;
        overflow-y: auto;
        padding: 26px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        position: relative;
        animation: caModalPop 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes caModalPop {
        0% { transform: scale(0.92); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
    .ca-matrix-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 14px;
        font-size: 0.85rem;
    }
    .ca-matrix-table th {
        background: #001f3f;
        color: #ffffff;
        padding: 10px 14px;
        text-align: left;
        font-weight: 700;
        font-size: 0.82rem;
    }
    .ca-matrix-table td {
        padding: 10px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .ca-matrix-table tr:hover td {
        background: #f8fafc;
    }

    /* Mobile Responsive Controls */
    .mobile-filter-wrapper {
        display: none;
    }
    
    @media (max-width: 991px) {
        /* Container & Page Base Adjustments */
        #feed-list .container, 
        .ca-hero .container {
            padding-left: 12px !important;
            padding-right: 12px !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
        }
        #feed-list {
            padding: 10px 0 35px 0 !important;
            overflow-x: hidden !important;
        }
        .ca-layout {
            grid-template-columns: 1fr !important;
            gap: 12px !important;
            width: 100% !important;
        }
        .ca-main-content {
            width: 100% !important;
            min-width: 0 !important;
            overflow-x: hidden !important;
        }
        .ca-sidebar-desktop {
            display: none !important;
        }

        /* Hero Header */
        .ca-hero {
            padding: 76px 0 12px 0 !important;
        }
        .ca-hero h1 {
            font-size: 1.25rem !important;
            margin-top: 4px !important;
            margin-bottom: 6px !important;
            letter-spacing: -0.2px !important;
            line-height: 1.3 !important;
        }
        .ticker-bar-compact {
            margin: 6px auto 0 auto !important;
            padding: 5px 10px !important;
            font-size: 0.74rem !important;
            gap: 6px !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        /* Mobile Categories Horizontal Scroller */
        .mobile-filter-wrapper {
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
            margin-bottom: 12px !important;
            width: 100% !important;
        }
        .mobile-cat-scroll {
            display: flex !important;
            overflow-x: auto !important;
            white-space: nowrap !important;
            gap: 6px !important;
            padding: 2px 2px 6px 2px !important;
            width: 100% !important;
            -webkit-overflow-scrolling: touch !important;
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
        }
        .mobile-cat-scroll::-webkit-scrollbar {
            display: none !important;
        }
        .mobile-cat-btn {
            padding: 6px 14px !important;
            border-radius: 50px !important;
            font-size: 0.78rem !important;
            font-weight: 700 !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 5px !important;
            flex-shrink: 0 !important;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04) !important;
        }
        .mobile-cat-btn.active {
            background: #001f3f !important;
            color: #ffffff !important;
        }
        .mobile-cat-btn:not(.active) {
            background: #ffffff !important;
            color: #475569 !important;
            border: 1px solid #e2e8f0 !important;
        }
        .mobile-expand-panel {
            display: none;
            background: #ffffff !important;
            padding: 12px !important;
            border-radius: 12px !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04) !important;
            margin-top: 6px !important;
        }

        /* Action Toolbar Mobile Styling (No Horizontal Overflow) */
        .ca-action-toolbar {
            padding: 10px 12px !important;
            border-radius: 14px !important;
            margin-bottom: 12px !important;
            gap: 10px !important;
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100% !important;
            box-sizing: border-box !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02) !important;
        }
        .ca-toolbar-status-row {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            width: 100% !important;
            font-size: 0.78rem !important;
            flex-wrap: wrap !important;
            gap: 6px !important;
        }
        .ca-toolbar-actions-row {
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
            width: 100% !important;
        }
        .ca-mode-toggle {
            width: 100% !important;
            display: flex !important;
            padding: 2px !important;
            background: #f1f5f9 !important;
            border-radius: 50px !important;
            box-sizing: border-box !important;
        }
        .ca-mode-btn {
            flex: 1 !important;
            justify-content: center !important;
            text-align: center !important;
            padding: 7px 4px !important;
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            border-radius: 50px !important;
            white-space: nowrap !important;
        }
        .ca-toolbar-tools-group {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 8px !important;
            width: 100% !important;
        }
        .ca-tool-btn {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
            padding: 7px 6px !important;
            font-size: 0.75rem !important;
            white-space: nowrap !important;
            border-radius: 50px !important;
        }

        /* Audio Player Mobile Styling */
        .ca-audio-player {
            padding: 12px 14px !important;
            border-radius: 14px !important;
            margin-bottom: 14px !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
            width: 100% !important;
            box-sizing: border-box !important;
            box-shadow: 0 4px 16px rgba(0,31,63,0.12) !important;
        }
        .ca-audio-info {
            min-width: 0 !important;
            width: 100% !important;
            justify-content: flex-start !important;
            gap: 10px !important;
            display: flex !important;
            align-items: center !important;
        }
        .ca-audio-info > div:last-child {
            min-width: 0 !important;
            flex: 1 !important;
            overflow: hidden !important;
        }
        .ca-audio-icon-box {
            width: 36px !important;
            height: 36px !important;
            min-width: 36px !important;
            font-size: 0.95rem !important;
        }
        #caAudioTitle {
            font-size: 0.8rem !important;
            max-width: 100% !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
            display: block !important;
        }
        .ca-audio-controls {
            justify-content: center !important;
            gap: 8px !important;
            width: 100% !important;
            padding-top: 8px !important;
            border-top: 1px solid rgba(255,255,255,0.1) !important;
            display: flex !important;
            align-items: center !important;
        }
        .ca-audio-btn {
            width: 34px !important;
            height: 34px !important;
            font-size: 0.8rem !important;
        }
        .ca-audio-btn-play {
            width: 38px !important;
            height: 38px !important;
            font-size: 0.95rem !important;
        }
        .ca-audio-speed-btn {
            padding: 4px 8px !important;
            font-size: 0.72rem !important;
        }

        /* News Cards Mobile Styling */
        .ca-card-grid {
            display: flex !important;
            flex-direction: column !important;
            gap: 12px !important;
            width: 100% !important;
        }
        .ca-item-card {
            padding: 14px 12px !important;
            border-radius: 14px !important;
            box-sizing: border-box !important;
            width: 100% !important;
            border: 1px solid #e2e8f0 !important;
        }
        .ca-item-card h3 {
            font-size: 1.02rem !important;
            line-height: 1.38 !important;
            margin-bottom: 8px !important;
        }
        .ca-summary-text {
            font-size: 0.86rem !important;
            line-height: 1.55 !important;
            margin-bottom: 12px !important;
            color: #475569 !important;
        }
        .ca-interactive-tools {
            display: flex !important;
            flex-direction: column !important;
            gap: 6px !important;
            padding-top: 8px !important;
            margin-bottom: 10px !important;
            width: 100% !important;
        }
        .ca-badge-toggle-btn {
            width: 100% !important;
            padding: 8px 10px !important;
            font-size: 0.76rem !important;
            font-weight: 700 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            border-radius: 8px !important;
            box-sizing: border-box !important;
            min-height: 36px !important;
        }
        .ca-mcq-box, .ca-ssb-box {
            padding: 12px 10px !important;
            border-radius: 12px !important;
            margin-top: 8px !important;
            margin-bottom: 10px !important;
            box-sizing: border-box !important;
            width: 100% !important;
        }
        .ca-mcq-option {
            padding: 8px 10px !important;
            font-size: 0.8rem !important;
            line-height: 1.4 !important;
            margin-bottom: 6px !important;
            border-radius: 8px !important;
        }
        .ca-mcq-explanation {
            padding: 10px !important;
            font-size: 0.8rem !important;
            line-height: 1.45 !important;
            border-radius: 8px !important;
        }
        .ca-ssb-point {
            gap: 8px !important;
            font-size: 0.8rem !important;
            line-height: 1.45 !important;
            margin-bottom: 8px !important;
        }

        /* Flashcard Deck Mobile Styling */
        .ca-flashcard {
            min-height: 380px !important;
            perspective: 1000px !important;
        }
        .ca-flashcard-face {
            padding: 16px 12px !important;
            border-radius: 14px !important;
        }
        #fcTitle {
            font-size: 1.02rem !important;
            margin-bottom: 10px !important;
            line-height: 1.35 !important;
        }
        #fcSummary {
            font-size: 0.84rem !important;
            line-height: 1.5 !important;
        }
        .ca-flashcard-nav {
            display: grid !important;
            grid-template-columns: 1fr 1.2fr 1fr !important;
            gap: 6px !important;
            margin-top: 14px !important;
            width: 100% !important;
        }
        .ca-flashcard-nav button {
            padding: 8px 4px !important;
            font-size: 0.74rem !important;
            font-weight: 700 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            border-radius: 50px !important;
        }

        /* Military Exercises Modal Mobile Styling */
        .ca-modal-overlay {
            padding: 10px !important;
        }
        .ca-modal-box {
            padding: 16px 12px !important;
            max-width: 100% !important;
            width: 100% !important;
            max-height: 88vh !important;
            border-radius: 16px !important;
            box-sizing: border-box !important;
        }
        .ca-matrix-table th, .ca-matrix-table td {
            padding: 8px 6px !important;
            font-size: 0.74rem !important;
        }

        /* Pagination Mobile Styling */
        .pagination-wrapper {
            margin-top: 24px !important;
            width: 100% !important;
        }
        .pagination-wrapper nav {
            padding: 4px 8px !important;
            gap: 4px !important;
            flex-wrap: wrap !important;
            justify-content: center !important;
            max-width: 100% !important;
        }
        .pagination-wrapper span, .pagination-wrapper a {
            padding: 4px 8px !important;
            font-size: 0.78rem !important;
            min-width: 26px !important;
            height: 28px !important;
        }
    }

    /* Pagination Fix */
    .pagination-wrapper {
        margin-top: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .pagination-wrapper nav {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        padding: 6px 14px;
        border-radius: 50px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        border: 1px solid #e2e8f0;
    }
    .pagination-wrapper svg {
        width: 14px !important;
        height: 14px !important;
        display: inline-block !important;
        vertical-align: middle;
    }
    .pagination-wrapper div:first-child {
        display: none !important;
    }
    .pagination-wrapper span, .pagination-wrapper a {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 5px 12px !important;
        border-radius: 50px !important;
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        color: #334155;
        text-decoration: none !important;
    }
    .pagination-wrapper a:hover {
        background: #f1f5f9 !important;
        color: #001f3f !important;
    }
    .pagination-wrapper [aria-current="page"],
    .pagination-wrapper [aria-current="page"] span,
    .pagination-wrapper .active,
    .pagination-wrapper .active span {
        background-color: #001f3f !important;
        color: #ffffff !important;
        border-radius: 50px !important;
    }

    /* Print / PDF Compendium Specific Rules */
    @media print {
        header, footer, .ca-hero, .ca-sidebar-desktop, .mobile-filter-wrapper,
        .ca-action-toolbar, .ca-audio-player, .pagination-wrapper, .floating-ca-pill,
        .ca-interactive-tools, #preloader, section:last-of-type {
            display: none !important;
        }
        body, #main-content, #feed-list, .container, .ca-layout, .ca-main-content {
            background: #ffffff !important;
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            display: block !important;
        }
        .print-header-banner {
            display: block !important;
            border-bottom: 3px solid #001f3f;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .print-watermark {
            display: block !important;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 5rem;
            font-weight: 900;
            color: rgba(0, 31, 63, 0.05) !important;
            text-transform: uppercase;
            letter-spacing: 8px;
            pointer-events: none;
            z-index: 0;
            white-space: nowrap;
            user-select: none;
            text-align: center;
            line-height: 1.2;
        }
        .print-footer-copyright {
            display: block !important;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 0.72rem;
            color: #64748b;
            border-top: 1px solid #cbd5e1;
            padding: 6px 0;
            background: #ffffff;
            z-index: 10;
        }
        .ca-item-card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
            page-break-inside: avoid;
            margin-bottom: 18px !important;
            padding: 16px !important;
            position: relative;
            z-index: 1;
        }
        .ca-mcq-box, .ca-ssb-box {
            display: block !important;
            border: 1px solid #ccc !important;
            margin-top: 10px !important;
        }
    }
    .print-header-banner, .print-watermark, .print-footer-copyright {
        display: none;
    }
</style>

<!-- Ultra-Compact Page Hero Banner -->
<section class="ca-hero">
    <div class="container" style="position: relative; z-index: 2;">
        <h1>
            UPSC <span style="color: var(--accent-gold, #d4af37);">Current Affairs</span> Digest
        </h1>

        <!-- Breaking News Live Ticker Bar -->
        @if(isset($breakingNews) && count($breakingNews) > 0)
        <div class="ticker-bar-compact">
            <div style="background: #e63946; color: #fff; font-size: 0.68rem; font-weight: 800; text-transform: uppercase; padding: 2px 7px; border-radius: 50px; white-space: nowrap;">
                <i class="fas fa-bolt"></i> Live
            </div>
            <div style="flex: 1; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; color: #e2e8f0; font-size: 0.82rem; font-weight: 500;">
                <span id="ticker-content">{{ $breakingNews[0]->title }} — <strong style="color: var(--accent-gold, #d4af37);">{{ $breakingNews[0]->category }}</strong></span>
            </div>
            <a href="#feed-list" style="color: var(--accent-gold, #d4af37); font-size: 0.78rem; font-weight: 700; text-decoration: none; white-space: nowrap;">
                Explore <i class="fas fa-arrow-down"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Print Only Official Header Banner -->
<div class="print-header-banner text-center">
    <div style="font-size: 1.5rem; font-weight: 800; color: #001f3f; letter-spacing: 1px;">SENAPREP</div>
    <div style="font-size: 0.95rem; font-weight: 700; color: #d4af37;">UPSC NDA, CDS & AFCAT Current Affairs Compendium</div>
    <div style="font-size: 0.8rem; color: #64748b; margin-top: 4px;">Curated from PIB & Ministry of Defence • Printed on {{ date('d M, Y') }}</div>
</div>

<!-- Print Only Watermark -->
<div class="print-watermark">
    SENAPREP
</div>

<!-- Print Only Footer Copyright -->
<div class="print-footer-copyright">
    © {{ date('Y') }} SENAPREP (senaprep.com) • All Rights Reserved • PIB Verified Compendium
</div>

<!-- Main Content Section: Responsive Grid Layout -->
<section id="feed-list" style="padding: 30px 0 70px 0; background-color: #f8fafc;">
    <div class="container">
        
        <!-- MOBILE COMPACT HEADER (Visible on Mobile < 992px) -->
        <div class="mobile-filter-wrapper">
            <!-- Mobile Horizontal Category Scroll Bar -->
            <div class="mobile-cat-scroll">
                @php
                    $catSlugMap = [
                        'All' => '',
                        'Defence' => 'defence',
                        'National' => 'national',
                        'International' => 'international',
                        'Science & Tech' => 'science-tech',
                        'Economy' => 'economy',
                        'Environment' => 'environment',
                        'Sports' => 'sports',
                        'Awards & Persons' => 'awards-persons',
                    ];
                @endphp
                @foreach(['All', 'Defence', 'National', 'International', 'Science & Tech', 'Economy', 'Environment', 'Sports', 'Awards & Persons'] as $cat)
                    @php
                        $cSlug = $catSlugMap[$cat] ?? '';
                        $catUrl = !empty($cSlug) ? route('current-affairs.category', $cSlug) : route('current-affairs');
                        if ($search) { $catUrl .= '?search=' . urlencode($search); }
                        $curCat = strtolower($category ?? 'all');
                        $isCatActive = ($curCat == strtolower($cat) || ($cat == 'All' && ($curCat == 'all' || empty($curCat))));
                    @endphp
                    <a href="{{ $catUrl }}" class="mobile-cat-btn {{ $isCatActive ? 'active' : '' }}">
                        @if($cat == 'Defence') <i class="fas fa-shield-alt"></i>
                        @elseif($cat == 'National') <i class="fas fa-flag"></i>
                        @elseif($cat == 'International') <i class="fas fa-globe"></i>
                        @elseif($cat == 'Science & Tech') <i class="fas fa-microchip"></i>
                        @elseif($cat == 'Economy') <i class="fas fa-chart-line"></i>
                        @elseif($cat == 'Environment') <i class="fas fa-leaf"></i>
                        @elseif($cat == 'Sports') <i class="fas fa-trophy"></i>
                        @elseif($cat == 'Awards & Persons') <i class="fas fa-medal"></i>
                        @else <i class="fas fa-layer-group"></i>
                        @endif
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <!-- Mobile Compact Toggle Button for Search, Subcategories & Dates -->
            <div style="display: flex; gap: 8px;">
                <button type="button" onclick="toggleMobileFilters()" 
                        style="flex: 1; padding: 8px 16px; border-radius: 50px; background: #ffffff; border: 1px solid #cbd5e1; color: #001f3f; font-size: 0.82rem; font-weight: 700; display: flex; align-items: center; justify-content: space-between; cursor: pointer;">
                    <span><i class="fas fa-sliders-h" style="color: var(--accent-gold, #d4af37); margin-right: 6px;"></i> Search, Subcategories & Date Filters</span>
                    <i class="fas fa-chevron-down" id="mobileFilterArrow" style="font-size: 0.75rem;"></i>
                </button>
            </div>

            <!-- Collapsible Filter Drawer on Mobile -->
            <div class="mobile-expand-panel" id="mobileFilterPanel">
                <!-- Mobile Search Input -->
                <form method="GET" action="{{ route('current-affairs') }}" style="position: relative; margin-bottom: 12px;">
                    @if(!empty($category) && strtolower($category) !== 'all')
                        <input type="hidden" name="category" value="{{ $category }}">
                    @endif
                    @if(!empty($subcategory))
                        <input type="hidden" name="subcategory" value="{{ $subcategory }}">
                    @endif
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search exercises, space..." 
                           style="width: 100%; padding: 8px 38px 8px 12px; border-radius: 50px; border: 1px solid #cbd5e1; outline: none; font-size: 0.83rem;">
                    <button type="submit" style="position: absolute; right: 5px; top: 50%; transform: translateY(-50%); background: #001f3f; border: none; color: #fff; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <i class="fas fa-search" style="font-size: 0.7rem;"></i>
                    </button>
                </form>

                <!-- Mobile Subcategory Dropdown -->
                <form method="GET" action="{{ route('current-affairs') }}" style="margin-bottom: 12px;">
                    @if(!empty($category) && strtolower($category) !== 'all')
                        <input type="hidden" name="category" value="{{ $category }}">
                    @endif
                    <select name="subcategory" onchange="this.form.submit()" 
                            style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; font-size: 0.82rem; color: #334155; background: #f8fafc; font-weight: 600;">
                        <option value="">-- Jump to Subcategory --</option>
                        @foreach($categoryTree as $catName => $catData)
                            <optgroup label="{{ $catData['name'] }}">
                                @foreach($catData['subcategories'] as $sName => $sSlug)
                                    @php $cnt = $subcategoryCounts[$sName] ?? 0; @endphp
                                    <option value="{{ $sName }}" {{ (strtolower($subcategory ?? '') == strtolower($sName)) ? 'selected' : '' }}>
                                        {{ $sName }} {{ $cnt > 0 ? "({$cnt})" : "" }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </form>

                <!-- Mobile Date Filter Presets -->
                <div style="font-size: 0.78rem; font-weight: 700; color: #001f3f; margin-bottom: 6px;">Date Filter:</div>
                <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px;">
                    @php
                        $buildDateUrl = function($preset, $fDate = null, $tDate = null) use ($category, $subcategory, $search, $categoryTree) {
                            if (!empty($category) && strtolower($category) !== 'all' && isset($categoryTree[$category])) {
                                $cSlug = $categoryTree[$category]['slug'];
                                if (!empty($subcategory)) {
                                    $subSlug = array_search($subcategory, $categoryTree[$category]['subcategories']) ?: Str::slug($subcategory);
                                    $url = route('current-affairs.subcategory', [$cSlug, $subSlug]);
                                } else {
                                    $url = route('current-affairs.category', $cSlug);
                                }
                            } else {
                                $url = route('current-affairs');
                            }
                            $params = [];
                            if ($search) { $params['search'] = $search; }
                            if ($preset && $preset !== 'all') { $params['date_preset'] = $preset; }
                            if ($fDate) { $params['from_date'] = $fDate; }
                            if ($tDate) { $params['to_date'] = $tDate; }
                            return $url . (!empty($params) ? '?' . http_build_query($params) : '');
                        };
                    @endphp
                    <a href="{{ $buildDateUrl('all') }}" class="date-pill-btn {{ (empty($datePreset) && empty($fromDate) && empty($toDate)) ? 'active' : '' }}">All Dates</a>
                    <a href="{{ $buildDateUrl('today') }}" class="date-pill-btn {{ $datePreset == 'today' ? 'active' : '' }}">Today</a>
                    <a href="{{ $buildDateUrl('7days') }}" class="date-pill-btn {{ $datePreset == '7days' ? 'active' : '' }}">Last 7 Days</a>
                    <a href="{{ $buildDateUrl('30days') }}" class="date-pill-btn {{ $datePreset == '30days' ? 'active' : '' }}">Last 30 Days</a>
                </div>
            </div>
        </div>

        <div class="ca-layout">
            
            <!-- LEFT COLUMN: Desktop Filter Sidebar (Visible on Desktop ≥ 992px) -->
            <aside class="ca-sidebar-desktop">
                
                <!-- 1. Search Box Card -->
                <div class="ca-sidebar-card">
                    <h4><i class="fas fa-search" style="color: var(--accent-gold, #d4af37);"></i> Search News</h4>
                    <form method="GET" action="{{ route('current-affairs') }}" style="position: relative;">
                        @if(!empty($category) && strtolower($category) !== 'all')
                            <input type="hidden" name="category" value="{{ $category }}">
                        @endif
                        @if(!empty($subcategory))
                            <input type="hidden" name="subcategory" value="{{ $subcategory }}">
                        @endif
                        <input type="text" name="search" value="{{ $search }}" placeholder="Search exercises, space..." 
                               style="width: 100%; padding: 9px 40px 9px 14px; border-radius: 50px; border: 1px solid #cbd5e1; outline: none; font-size: 0.85rem;"
                               onfocus="this.style.borderColor='#001f3f'">
                        <button type="submit" style="position: absolute; right: 5px; top: 50%; transform: translateY(-50%); background: #001f3f; border: none; color: #fff; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                            <i class="fas fa-search" style="font-size: 0.75rem;"></i>
                        </button>
                    </form>
                </div>

                <!-- 2. Categories Sidebar Navigation Card -->
                <div class="ca-sidebar-card">
                    <h4><i class="fas fa-layer-group" style="color: var(--accent-gold, #d4af37);"></i> Exam Categories</h4>
                    <ul class="cat-nav-list">
                        @foreach(['All', 'Defence', 'National', 'International', 'Science & Tech', 'Economy', 'Environment', 'Sports', 'Awards & Persons'] as $cat)
                            @php
                                $cSlug = $catSlugMap[$cat] ?? '';
                                $catUrl = !empty($cSlug) ? route('current-affairs.category', $cSlug) : route('current-affairs');
                                if ($search) { $catUrl .= '?search=' . urlencode($search); }
                                $curCat = strtolower($category ?? 'all');
                                $isCatActive = ($curCat == strtolower($cat) || ($cat == 'All' && ($curCat == 'all' || empty($curCat))));
                            @endphp
                            <li>
                                <a href="{{ $catUrl }}" class="cat-nav-link {{ $isCatActive ? 'active' : '' }}">
                                    <span>
                                        @if($cat == 'Defence') <i class="fas fa-shield-alt me-2"></i>
                                        @elseif($cat == 'National') <i class="fas fa-flag me-2"></i>
                                        @elseif($cat == 'International') <i class="fas fa-globe me-2"></i>
                                        @elseif($cat == 'Science & Tech') <i class="fas fa-microchip me-2"></i>
                                        @elseif($cat == 'Economy') <i class="fas fa-chart-line me-2"></i>
                                        @elseif($cat == 'Environment') <i class="fas fa-leaf me-2"></i>
                                        @elseif($cat == 'Sports') <i class="fas fa-trophy me-2"></i>
                                        @elseif($cat == 'Awards & Persons') <i class="fas fa-medal me-2"></i>
                                        @else <i class="fas fa-th-large me-2"></i>
                                        @endif
                                        {{ $cat }}
                                    </span>
                                    <i class="fas fa-chevron-right" style="font-size: 0.7rem; opacity: 0.7;"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- 3. Subcategories Filter Card -->
                <div class="ca-sidebar-card">
                    <h4><i class="fas fa-filter" style="color: var(--accent-gold, #d4af37);"></i> Subcategories</h4>
                    
                    <form method="GET" action="{{ route('current-affairs') }}" style="margin-bottom: 10px;">
                        @if(!empty($category) && strtolower($category) !== 'all')
                            <input type="hidden" name="category" value="{{ $category }}">
                        @endif
                        <select name="subcategory" onchange="this.form.submit()" 
                                style="width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; font-size: 0.82rem; color: #334155; background: #f8fafc; font-weight: 600; cursor: pointer;">
                            <option value="">-- Jump to Subcategory --</option>
                            @foreach($categoryTree as $catName => $catData)
                                <optgroup label="{{ $catData['name'] }}">
                                    @foreach($catData['subcategories'] as $sName => $sSlug)
                                        @php $cnt = $subcategoryCounts[$sName] ?? 0; @endphp
                                        <option value="{{ $sName }}" {{ (strtolower($subcategory ?? '') == strtolower($sName)) ? 'selected' : '' }}>
                                            {{ $sName }} {{ $cnt > 0 ? "({$cnt})" : "" }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </form>

                    @if(!empty($category) && strtolower($category) !== 'all' && isset($categoryTree[$category]))
                        <div class="subcat-menu-list">
                            @php
                                $mainCatSlug = $categoryTree[$category]['slug'];
                                $allSubUrl = route('current-affairs.category', $mainCatSlug);
                                if ($search) { $allSubUrl .= '?search=' . urlencode($search); }
                            @endphp
                            
                            <a href="{{ $allSubUrl }}" class="subcat-menu-item {{ empty($subcategory) ? 'active' : '' }}">
                                <span>All {{ $categoryTree[$category]['name'] }}</span>
                            </a>

                            @foreach($categoryTree[$category]['subcategories'] as $subName => $subSlug)
                                @php
                                    $subUrl = route('current-affairs.subcategory', [$mainCatSlug, $subSlug]);
                                    if ($search) { $subUrl .= '?search=' . urlencode($search); }
                                    $isSubActive = (strtolower($subcategory ?? '') == strtolower($subName));
                                    $itemCount = $subcategoryCounts[$subName] ?? 0;
                                @endphp
                                <a href="{{ $subUrl }}" class="subcat-menu-item {{ $isSubActive ? 'active' : '' }}">
                                    <span>{{ $subName }}</span>
                                    @if($itemCount > 0)
                                        <span class="subcat-badge-count">{{ $itemCount }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- 4. Date Filter Card -->
                <div class="ca-sidebar-card">
                    <h4><i class="far fa-calendar-alt" style="color: var(--accent-gold, #d4af37);"></i> Date Filter</h4>

                    <div class="date-preset-grid">
                        <a href="{{ $buildDateUrl('all') }}" class="date-pill-btn {{ (empty($datePreset) && empty($fromDate) && empty($toDate)) ? 'active' : '' }}">All Dates</a>
                        <a href="{{ $buildDateUrl('today') }}" class="date-pill-btn {{ $datePreset == 'today' ? 'active' : '' }}">Today</a>
                        <a href="{{ $buildDateUrl('7days') }}" class="date-pill-btn {{ $datePreset == '7days' ? 'active' : '' }}">Last 7 Days</a>
                        <a href="{{ $buildDateUrl('30days') }}" class="date-pill-btn {{ $datePreset == '30days' ? 'active' : '' }}">Last 30 Days</a>
                        <a href="{{ $buildDateUrl('3months') }}" class="date-pill-btn {{ $datePreset == '3months' ? 'active' : '' }}">3 Months</a>
                    </div>

                    <form method="GET" action="{{ route('current-affairs') }}" style="display: flex; flex-direction: column; gap: 8px; margin-top: 10px;">
                        @if(!empty($category) && strtolower($category) !== 'all')
                            <input type="hidden" name="category" value="{{ $category }}">
                        @endif
                        @if(!empty($subcategory))
                            <input type="hidden" name="subcategory" value="{{ $subcategory }}">
                        @endif
                        @if(!empty($search))
                            <input type="hidden" name="search" value="{{ $search }}">
                        @endif
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 0.75rem; font-weight: 600; color: #475569;">From Date:</label>
                            <input type="date" name="from_date" value="{{ $fromDate }}" style="padding: 5px 10px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 0.8rem; outline: none; background: #ffffff;">
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 4px;">
                            <label style="font-size: 0.75rem; font-weight: 600; color: #475569;">To Date:</label>
                            <input type="date" name="to_date" value="{{ $toDate }}" style="padding: 5px 10px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 0.8rem; outline: none; background: #ffffff;">
                        </div>
                        <button type="submit" style="padding: 6px; border-radius: 50px; background: #001f3f; color: #fff; border: none; font-size: 0.8rem; font-weight: 700; cursor: pointer; margin-top: 4px;">
                            Apply Range
                        </button>
                    </form>
                </div>

                <!-- 5. Quick Shortcut: Exercises Matrix -->
                <div class="ca-sidebar-card" style="background: linear-gradient(135deg, #001f3f 0%, #082448 100%); color: #fff; border: 1px solid rgba(212,175,55,0.4);">
                    <div style="font-size: 0.82rem; font-weight: 800; color: var(--accent-gold, #d4af37); text-transform: uppercase; margin-bottom: 6px;">
                        <i class="fas fa-crosshairs"></i> High-Yield Cheat Sheet
                    </div>
                    <div style="font-size: 0.95rem; font-weight: 700; margin-bottom: 10px;">
                        Joint Military Exercises Matrix
                    </div>
                    <p style="font-size: 0.78rem; color: #cbd5e1; line-height: 1.4; margin-bottom: 14px;">
                        Quick reference for all Indian Army, Navy & IAF bilateral war games (Malabar, Yudh Abhyas, Garuda, etc.)
                    </p>
                    <button type="button" onclick="openExerciseModal()" class="btn btn-accent" style="width: 100%; padding: 8px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; background: var(--accent-gold, #d4af37); color: #001f3f; border: none; cursor: pointer;">
                        <i class="fas fa-table me-1"></i> Open Exercises Matrix
                    </button>
                </div>

            </aside>

            <!-- RIGHT COLUMN: Main Feed & Interactive Suite -->
            <main class="ca-main-content">
                
                <!-- STANDOUT ACTION TOOLBAR: Filters Indicator + View Switcher + Quick Tools -->
                <div class="ca-action-toolbar">
                    <!-- Left: Showing Status -->
                    <div class="ca-toolbar-status-row" style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; font-weight: 700; color: #001f3f; flex-wrap: wrap;">
                        <span><i class="fas fa-rss" style="color: #e63946; margin-right: 4px;"></i> Showing:</span>
                        <span style="background: #e0f2fe; color: #0369a1; padding: 2px 10px; border-radius: 20px; font-size: 0.78rem;">
                            {{ ($category == 'All' || empty($category)) ? 'All Exam Categories' : $category }}
                        </span>
                        @if(!empty($subcategory))
                            <span style="color: #94a3b8;">/</span>
                            <span style="background: #fef9c3; color: #854d0e; padding: 2px 10px; border-radius: 20px; font-size: 0.78rem;">
                                {{ $subcategory }}
                            </span>
                        @endif
                        @if(!empty($search))
                            <span style="color: #94a3b8;">/</span>
                            <span style="background: #f3e8ff; color: #6b21a8; padding: 2px 10px; border-radius: 20px; font-size: 0.78rem;">
                                "{{ $search }}"
                            </span>
                        @endif
                        @if((!empty($category) && $category !== 'All') || !empty($subcategory) || !empty($search) || !empty($datePreset) || !empty($fromDate) || !empty($toDate))
                            <a href="{{ route('current-affairs') }}" style="font-size: 0.78rem; color: #e63946; font-weight: 700; text-decoration: none; margin-left: 6px; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fas fa-undo"></i> Reset
                            </a>
                        @endif
                    </div>

                    <!-- Right: Mode Switcher & Tools -->
                    <div class="ca-toolbar-actions-row">
                        <!-- Mode Switcher -->
                        <div class="ca-mode-toggle">
                            <button type="button" class="ca-mode-btn active" id="btnModeFeed" onclick="switchViewMode('feed')">
                                <i class="fas fa-th-list"></i> Feed View
                            </button>
                            <button type="button" class="ca-mode-btn" id="btnModeFlashcard" onclick="switchViewMode('flashcard')">
                                <i class="fas fa-clone"></i> Flashcards Deck
                            </button>
                        </div>

                        <div class="ca-toolbar-tools-group">
                            <!-- Exercises Cheat-Sheet Trigger -->
                            <button type="button" class="ca-tool-btn ca-tool-btn-gold" onclick="openExerciseModal()" title="View Joint Military Exercises Matrix">
                                <i class="fas fa-crosshairs"></i> Matrix
                            </button>

                            <!-- Print / Compendium Trigger -->
                            <button type="button" class="ca-tool-btn" onclick="window.print()" title="Print or Download PDF Compendium">
                                <i class="fas fa-print"></i> Print PDF
                            </button>
                        </div>
                    </div>
                </div>

                <!-- FEATURE 1: Built-in Daily Audio Pod Digest (SpeechSynthesis) -->
                @if(count($items) > 0)
                <div class="ca-audio-player" id="caAudioPlayer">
                    <div class="ca-audio-info">
                        <div class="ca-audio-icon-box">
                            <i class="fas fa-headphones" id="caAudioIcon"></i>
                        </div>
                        <div>
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <span style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: var(--accent-gold, #d4af37); letter-spacing: 0.5px;">
                                    Daily Audio Digest
                                </span>
                                <span class="ca-soundwave" id="caSoundwave" style="display: none;">
                                    <span class="ca-soundwave-bar"></span>
                                    <span class="ca-soundwave-bar"></span>
                                    <span class="ca-soundwave-bar"></span>
                                    <span class="ca-soundwave-bar"></span>
                                </span>
                            </div>
                            <div style="font-size: 0.88rem; font-weight: 700; color: #ffffff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 380px;" id="caAudioTitle">
                                Click play to listen to today's top headlines
                            </div>
                        </div>
                    </div>

                    <div class="ca-audio-controls">
                        <button type="button" class="ca-audio-btn" onclick="audioPrev()" title="Previous Headline">
                            <i class="fas fa-backward-step"></i>
                        </button>
                        <button type="button" class="ca-audio-btn ca-audio-btn-play" id="caAudioPlayBtn" onclick="toggleAudioDigest()" title="Play / Pause Audio Digest">
                            <i class="fas fa-play" id="caPlayIcon"></i>
                        </button>
                        <button type="button" class="ca-audio-btn" onclick="audioStop()" title="Stop Audio Digest">
                            <i class="fas fa-stop" style="font-size: 0.75rem;"></i>
                        </button>
                        <button type="button" class="ca-audio-btn" onclick="audioNext()" title="Next Headline">
                            <i class="fas fa-forward-step"></i>
                        </button>
                        <button type="button" class="ca-audio-speed-btn" id="caSpeedBtn" onclick="cycleAudioSpeed()" title="Playback Speed">
                            1.0x
                        </button>
                    </div>
                </div>
                @endif

                <!-- FEATURE 2: Flashcards Deck View Container (Hidden in Feed mode) -->
                <div class="ca-flashcard-deck" id="caFlashcardDeck">
                    @if(count($items) > 0)
                    <div class="ca-flashcard-container">
                        <!-- Progress Indicator -->
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; font-size: 0.82rem; font-weight: 700; color: #475569;">
                            <span id="fcProgressText">Card 1 of {{ count($items) }}</span>
                            <span style="color: var(--accent-gold, #d4af37);"><i class="fas fa-lightbulb"></i> Tap card to flip for SSB & exam notes</span>
                        </div>

                        <!-- 3D Interactive Flip Card -->
                        <div class="ca-flashcard" id="activeFlashcard" onclick="flipCurrentCard()">
                            <!-- Card Front Face -->
                            <div class="ca-flashcard-face ca-flashcard-front">
                                <div>
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                                        <span id="fcCategory" style="background: #001f3f; color: #fff; padding: 4px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">
                                            Defence
                                        </span>
                                        <span id="fcDate" style="font-size: 0.8rem; color: #64748b; font-weight: 600;">
                                            Date
                                        </span>
                                    </div>
                                    <div style="font-size: 0.75rem; font-weight: 800; color: #0284c7; text-transform: uppercase; margin-bottom: 6px;">
                                        Question / Core Topic
                                    </div>
                                    <h3 id="fcTitle" style="font-size: 1.25rem; font-weight: 800; color: #0f172a; line-height: 1.4; margin-bottom: 14px;">
                                        Headline
                                    </h3>
                                    <p id="fcSummary" style="font-size: 0.92rem; color: #475569; line-height: 1.6;">
                                        Summary description...
                                    </p>
                                </div>
                                <div style="border-top: 1px dashed #cbd5e1; padding-top: 12px; display: flex; justify-content: space-between; align-items: center; font-size: 0.8rem; color: #64748b;">
                                    <span><i class="fas fa-sync-alt me-1"></i> Tap to see SSB & Revision takeaways</span>
                                    <span style="font-weight: 700; color: #001f3f;">SenaPrep Deck</span>
                                </div>
                            </div>

                            <!-- Card Back Face -->
                            <div class="ca-flashcard-face ca-flashcard-back">
                                <div>
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid rgba(255,255,255,0.15); padding-bottom: 10px;">
                                        <span style="color: var(--accent-gold, #d4af37); font-size: 0.8rem; font-weight: 800; text-transform: uppercase;">
                                            <i class="fas fa-medal me-1"></i> High-Yield Exam & SSB Takeaways
                                        </span>
                                        <span style="font-size: 0.75rem; color: #94a3b8;" id="fcBackSource">PIB Verified</span>
                                    </div>
                                    <div style="font-size: 0.95rem; font-weight: 700; color: #f1f5f9; margin-bottom: 12px; line-height: 1.4;" id="fcBackTitle">
                                        Back Title
                                    </div>
                                    <div style="background: rgba(255,255,255,0.06); padding: 12px; border-radius: 10px; border-left: 3px solid var(--accent-gold, #d4af37); margin-bottom: 12px;">
                                        <div style="font-size: 0.78rem; font-weight: 800; color: var(--accent-gold, #d4af37); margin-bottom: 4px;">UPSC PRELIMS / WRITTEN FOCUS:</div>
                                        <div style="font-size: 0.85rem; color: #e2e8f0; line-height: 1.5;" id="fcBackWritten">
                                            Key factual data, participating nations, ranges, and organizations.
                                        </div>
                                    </div>
                                    <div style="background: rgba(255,255,255,0.06); padding: 12px; border-radius: 10px; border-left: 3px solid #38bdf8;">
                                        <div style="font-size: 0.78rem; font-weight: 800; color: #38bdf8; margin-bottom: 4px;">SSB GD & LECTURETTE ANGLE:</div>
                                        <div style="font-size: 0.85rem; color: #e2e8f0; line-height: 1.5;" id="fcBackSSB">
                                            Geopolitical impact, operational readiness, and strategic deterrence.
                                        </div>
                                    </div>
                                </div>
                                <div style="border-top: 1px solid rgba(255,255,255,0.15); padding-top: 12px; display: flex; justify-content: space-between; align-items: center; font-size: 0.8rem; color: #94a3b8;">
                                    <span><i class="fas fa-undo me-1"></i> Tap to flip back</span>
                                    <span style="color: var(--accent-gold, #d4af37); font-weight: 700;">SenaPrep Daily Flash</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Deck Navigation Controls -->
                        <div class="ca-flashcard-nav">
                            <button type="button" class="btn btn-secondary" onclick="prevFlashcard()" style="padding: 10px 22px; border-radius: 50px; font-weight: 700; background: #ffffff; color: #001f3f; border: 1px solid #cbd5e1;">
                                <i class="fas fa-arrow-left me-1"></i> Previous
                            </button>
                            <button type="button" class="btn btn-outline-primary" onclick="flipCurrentCard()" style="padding: 10px 22px; border-radius: 50px; font-weight: 700; border: 2px solid #001f3f; color: #001f3f; background: #fff;">
                                <i class="fas fa-sync-alt me-1"></i> Flip Card
                            </button>
                            <button type="button" class="btn btn-primary" onclick="nextFlashcard()" style="padding: 10px 26px; border-radius: 50px; font-weight: 700; background: #001f3f; color: #fff; border: none;">
                                Next <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- STANDARD FEED VIEW CARDS LIST -->
                <div id="caStandardFeed">
                    @if(count($items) > 0)
                    <div class="ca-card-grid">
                        @foreach($items as $index => $item)
                        <div class="ca-item-card" id="card-item-{{ $index }}">
                            <div>
                                <!-- Card Header Metadata -->
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <span style="padding: 4px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;
                                            @if($item->category == 'Defence') background: #dbeafe; color: #1e40af;
                                            @elseif($item->category == 'National') background: #dcfce7; color: #166534;
                                            @elseif($item->category == 'International') background: #e0e7ff; color: #3730a3;
                                            @elseif($item->category == 'Science & Tech') background: #f3e8ff; color: #6b21a8;
                                            @elseif($item->category == 'Economy') background: #fee2e2; color: #991b1b;
                                            @elseif($item->category == 'Environment') background: #ccfbf1; color: #115e59;
                                            @elseif($item->category == 'Sports') background: #ffedd5; color: #9a3412;
                                            @elseif($item->category == 'Awards & Persons') background: #fef9c3; color: #854d0e;
                                            @else background: #f1f5f9; color: #334155; @endif">
                                            {{ $item->category }}
                                        </span>

                                        @if(!empty($item->subcategory))
                                        <span style="padding: 3px 10px; border-radius: 50px; font-size: 0.72rem; font-weight: 600; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">
                                            <i class="fas fa-tag" style="font-size: 0.65rem; margin-right: 3px;"></i> {{ $item->subcategory }}
                                        </span>
                                        @endif
                                    </div>

                                    <span style="font-size: 0.8rem; color: #64748b; font-weight: 500;">
                                        <i class="far fa-calendar-alt" style="margin-right: 4px;"></i> {{ \Carbon\Carbon::parse($item->event_date)->format('d M, Y') }}
                                    </span>
                                </div>

                                <!-- Title -->
                                <h3 style="font-size: 1.15rem; font-weight: 800; color: #0f172a; margin-bottom: 10px; line-height: 1.4;">
                                    {{ $item->title }}
                                </h3>

                                <!-- Summary -->
                                <p class="ca-summary-text">
                                    {{ $item->summary }}
                                </p>

                                <!-- FEATURE 3 & 4: Interactive MCQ & SSB Takeaway Toggles -->
                                <div class="ca-interactive-tools">
                                    <button type="button" class="ca-badge-toggle-btn" onclick="toggleCardMCQ({{ $index }})" id="btnToggleMCQ-{{ $index }}">
                                        <i class="fas fa-check-circle" style="color: #0284c7;"></i> Expected NDA/CDS/AFCAT Question
                                    </button>
                                    <button type="button" class="ca-badge-toggle-btn" onclick="toggleCardSSB({{ $index }})" id="btnToggleSSB-{{ $index }}">
                                        <i class="fas fa-medal" style="color: #d97706;"></i> SSB & GD Speaking Points
                                    </button>
                                </div>

                                @php
                                    $intel = $item->intel ?? App\Helpers\CurrentAffairsIntelligenceHelper::generateIntelligence($item);
                                @endphp

                                <!-- Expandable MCQ Section -->
                                <div class="ca-mcq-box" id="mcqBox-{{ $index }}">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; flex-wrap: wrap; gap: 4px;">
                                        <div style="font-size: 0.82rem; font-weight: 800; color: #0369a1; text-transform: uppercase;">
                                            <i class="fas fa-question-circle me-1"></i> Expected NDA/CDS/AFCAT MCQ:
                                        </div>
                                        @if(!empty($intel['is_ai_generated']))
                                            <span style="font-size: 0.7rem; font-weight: 700; background: #e0f2fe; color: #0284c7; padding: 2px 8px; border-radius: 50px; border: 1px solid #bae6fd;">
                                                <i class="fas fa-bolt me-1"></i> AI Exam Standard
                                            </span>
                                        @endif
                                    </div>
                                    <div style="font-size: 0.9rem; font-weight: 700; color: #0f172a; margin-bottom: 10px; line-height: 1.4;">
                                        {{ $intel['question'] }}
                                    </div>
                                    @foreach(['A', 'B', 'C', 'D'] as $optKey)
                                        <div class="ca-mcq-option" data-choice="{{ $optKey }}" onclick="checkCardMCQ({{ $index }}, '{{ $optKey }}', '{{ $intel['correct_option'] }}')">
                                            <span>({{ $optKey }}) {{ $intel['options'][$optKey] }}</span>
                                        </div>
                                    @endforeach
                                    
                                    <div class="ca-mcq-explanation" id="mcqExpl-{{ $index }}">
                                        <div style="font-weight: 800; color: #0284c7; margin-bottom: 4px;">
                                            <i class="fas fa-info-circle me-1"></i> Correct Answer: ({{ $intel['correct_option'] }}) — NDA/CDS/AFCAT Exam Pointer:
                                        </div>
                                        <div>
                                            {{ $intel['explanation'] }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Expandable SSB Speaking Points Section -->
                                <div class="ca-ssb-box" id="ssbBox-{{ $index }}">
                                    <div style="font-size: 0.82rem; font-weight: 800; color: #92400e; text-transform: uppercase; margin-bottom: 10px;">
                                        <i class="fas fa-shield-alt me-1"></i> SSB Interview & Lecturette Framework:
                                    </div>
                                    
                                    <div class="ca-ssb-point">
                                        <div class="ca-ssb-icon"><i class="fas fa-crosshairs"></i></div>
                                        <div>
                                            <strong>Strategic Significance:</strong> {{ $intel['ssb_strategic'] }}
                                        </div>
                                    </div>

                                    <div class="ca-ssb-point">
                                        <div class="ca-ssb-icon"><i class="fas fa-comments"></i></div>
                                        <div>
                                            <strong>Group Discussion (GD) Angle:</strong> {{ $intel['ssb_gd'] }}
                                        </div>
                                    </div>

                                    <div class="ca-ssb-point">
                                        <div class="ca-ssb-icon"><i class="fas fa-user-shield"></i></div>
                                        <div>
                                            <strong>IO Cross-Question Tip:</strong> {{ $intel['ssb_io_question'] }}
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Card Footer -->
                            <div style="border-top: 1px solid #f1f5f9; padding-top: 12px; display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-size: 0.78rem; font-weight: 700; color: #475569; background: #f1f5f9; padding: 4px 10px; border-radius: 6px;">
                                    <i class="fas fa-building" style="margin-right: 4px;"></i> {{ $item->source }}
                                </span>

                                @if($item->url)
                                    <a href="{{ $item->url }}" target="_blank" rel="noopener noreferrer" style="color: #001f3f; font-size: 0.82rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                        Original Source <i class="fas fa-external-link-alt" style="font-size: 0.75rem;"></i>
                                    </a>
                                @else
                                    <span style="color: var(--accent-gold, #d4af37); font-size: 0.82rem; font-weight: 700;">
                                        <i class="fas fa-check-circle" style="margin-right: 3px;"></i> PIB Verified
                                    </span>
                                @endif
                            </div>

                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination Bar -->
                    <div class="pagination-wrapper">
                        {{ $items->links() }}
                    </div>
                    @else
                    <!-- Empty State -->
                    <div style="text-align: center; padding: 60px 20px; background: #ffffff; border-radius: 16px; border: 1px dashed #cbd5e1;">
                        <div style="width: 60px; height: 60px; background: #f1f5f9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px auto; color: #64748b; font-size: 1.5rem;">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h3 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-bottom: 8px;">No Current Affairs Found</h3>
                        <p style="color: #64748b; max-width: 450px; margin: 0 auto 16px auto; font-size: 0.9rem;">
                            We couldn't find any articles matching your selected criteria. Try adjusting your filters or clearing search terms.
                        </p>
                        <a href="{{ route('current-affairs') }}" class="btn btn-primary" style="padding: 8px 20px; border-radius: 50px; font-weight: 600; text-decoration: none; background: #001f3f; border: none; color: #fff; font-size: 0.85rem;">
                            <i class="fas fa-undo" style="margin-right: 6px;"></i> Clear All Filters
                        </a>
                    </div>
                    @endif
                </div>

            </main>

        </div>

    </div>
</section>

<!-- FEATURE 5: Joint Military Exercises Matrix Modal -->
<div class="ca-modal-overlay" id="exerciseModal" onclick="handleModalBackdropClick(event)">
    <div class="ca-modal-box">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 14px; margin-bottom: 16px;">
            <div>
                <span style="font-size: 0.75rem; font-weight: 800; color: var(--accent-gold, #d4af37); text-transform: uppercase;">
                    <i class="fas fa-shield-alt me-1"></i> UPSC NDA & CDS High-Yield Matrix
                </span>
                <h3 style="font-size: 1.3rem; font-weight: 800; color: #001f3f; margin: 2px 0 0 0;">
                    Major Joint Military Exercises of India
                </h3>
            </div>
            <button type="button" onclick="closeExerciseModal()" style="background: #f1f5f9; border: none; width: 34px; height: 34px; border-radius: 50%; font-size: 1rem; color: #475569; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Matrix Search & Filters -->
        <div style="display: flex; gap: 10px; margin-bottom: 14px; flex-wrap: wrap;">
            <input type="text" id="exerciseSearchInput" onkeyup="filterExercisesTable()" placeholder="Search by exercise name (e.g. Malabar) or country (USA, France)..." 
                   style="flex: 1; min-width: 240px; padding: 8px 14px; border-radius: 50px; border: 1px solid #cbd5e1; font-size: 0.85rem; outline: none;">
            
            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                <button type="button" class="btn btn-sm" onclick="filterBranch('all')" id="btnBranchAll" style="padding: 5px 12px; border-radius: 50px; font-weight: 700; background: #001f3f; color: #fff; border: none; font-size: 0.78rem;">All</button>
                <button type="button" class="btn btn-sm" onclick="filterBranch('Army')" id="btnBranchArmy" style="padding: 5px 12px; border-radius: 50px; font-weight: 700; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 0.78rem;">Army</button>
                <button type="button" class="btn btn-sm" onclick="filterBranch('Navy')" id="btnBranchNavy" style="padding: 5px 12px; border-radius: 50px; font-weight: 700; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 0.78rem;">Navy</button>
                <button type="button" class="btn btn-sm" onclick="filterBranch('Air Force')" id="btnBranchAir" style="padding: 5px 12px; border-radius: 50px; font-weight: 700; background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; font-size: 0.78rem;">Air Force</button>
            </div>
        </div>

        <!-- Responsive Table -->
        <div style="overflow-x: auto;">
            <table class="ca-matrix-table" id="exerciseTable">
                <thead>
                    <tr>
                        <th>Exercise Name</th>
                        <th>Participating Country / Group</th>
                        <th>Defence Branch</th>
                        <th>Type & Nature</th>
                        <th>UPSC Exam Key Focus</th>
                    </tr>
                </thead>
                <tbody>
                    <tr data-branch="Navy">
                        <td><strong>MALABAR</strong></td>
                        <td>India, USA, Japan, Australia (QUAD)</td>
                        <td><span style="background:#e0f2fe;color:#0369a1;padding:2px 8px;border-radius:20px;font-weight:700;">Navy</span></td>
                        <td>Multilateral Naval</td>
                        <td>High-intensity maritime interoperability, anti-submarine warfare (ASW) in Indo-Pacific.</td>
                    </tr>
                    <tr data-branch="Army">
                        <td><strong>YUDH ABHYAS</strong></td>
                        <td>India & United States</td>
                        <td><span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-weight:700;">Army</span></td>
                        <td>Bilateral Wargame</td>
                        <td>High-altitude counter-insurgency and cold-weather mountain warfare.</td>
                    </tr>
                    <tr data-branch="Army">
                        <td><strong>VAJRA PRAHAR</strong></td>
                        <td>India & United States</td>
                        <td><span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-weight:700;">Army (Special Forces)</span></td>
                        <td>Bilateral Special Forces</td>
                        <td>Urban counter-terrorism, hostage rescue, and airborne tactical raids.</td>
                    </tr>
                    <tr data-branch="Army">
                        <td><strong>SURYA KIRAN</strong></td>
                        <td>India & Nepal</td>
                        <td><span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-weight:700;">Army</span></td>
                        <td>Bilateral Mountain</td>
                        <td>Jungle warfare, counter-terrorism operations, and disaster relief drills.</td>
                    </tr>
                    <tr data-branch="Air Force">
                        <td><strong>GARUDA</strong></td>
                        <td>India & France</td>
                        <td><span style="background:#f3e8ff;color:#6b21a8;padding:2px 8px;border-radius:20px;font-weight:700;">Air Force</span></td>
                        <td>Bilateral Air Combat</td>
                        <td>Air defence simulation, aerial dogfights, Rafale & Sukhoi-30MKI interoperability.</td>
                    </tr>
                    <tr data-branch="Navy">
                        <td><strong>VARUNA</strong></td>
                        <td>India & France</td>
                        <td><span style="background:#e0f2fe;color:#0369a1;padding:2px 8px;border-radius:20px;font-weight:700;">Navy</span></td>
                        <td>Bilateral Maritime</td>
                        <td>Carrier strike group operations, cross-deck landings, tactical surface drills.</td>
                    </tr>
                    <tr data-branch="Army">
                        <td><strong>SHAKTI</strong></td>
                        <td>India & France</td>
                        <td><span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-weight:700;">Army</span></td>
                        <td>Bilateral Army</td>
                        <td>Semi-urban and mountainous counter-terror drills under UN Chapter VII mandate.</td>
                    </tr>
                    <tr data-branch="Navy">
                        <td><strong>JIMEX</strong></td>
                        <td>India & Japan</td>
                        <td><span style="background:#e0f2fe;color:#0369a1;padding:2px 8px;border-radius:20px;font-weight:700;">Navy</span></td>
                        <td>Bilateral Maritime</td>
                        <td>Complex maritime warfare, replenishment at sea, and Indo-Pacific security.</td>
                    </tr>
                    <tr data-branch="Army">
                        <td><strong>DHARMA GUARDIAN</strong></td>
                        <td>India & Japan</td>
                        <td><span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-weight:700;">Army</span></td>
                        <td>Bilateral Army</td>
                        <td>Tactical drills in built-up areas and anti-terrorist tactical interoperability.</td>
                    </tr>
                    <tr data-branch="Army">
                        <td><strong>SAMPRITI</strong></td>
                        <td>India & Bangladesh</td>
                        <td><span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-weight:700;">Army</span></td>
                        <td>Bilateral Border</td>
                        <td>Counter-insurgency and riverine terrain operational doctrine.</td>
                    </tr>
                    <tr data-branch="Navy">
                        <td><strong>BONGOSAGAR</strong></td>
                        <td>India & Bangladesh</td>
                        <td><span style="background:#e0f2fe;color:#0369a1;padding:2px 8px;border-radius:20px;font-weight:700;">Navy</span></td>
                        <td>Bilateral Maritime</td>
                        <td>Bay of Bengal joint maritime patrol (CORPAT) and anti-piracy operations.</td>
                    </tr>
                    <tr data-branch="Army">
                        <td><strong>MITRA SHAKTI</strong></td>
                        <td>India & Sri Lanka</td>
                        <td><span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-weight:700;">Army</span></td>
                        <td>Bilateral Army</td>
                        <td>Sub-conventional operations in semi-urban terrain under UN mandate.</td>
                    </tr>
                    <tr data-branch="Navy">
                        <td><strong>SLINEX</strong></td>
                        <td>India & Sri Lanka</td>
                        <td><span style="background:#e0f2fe;color:#0369a1;padding:2px 8px;border-radius:20px;font-weight:700;">Navy</span></td>
                        <td>Bilateral Maritime</td>
                        <td>Surface weapon firing, helicopter operations, and search & rescue (SAR).</td>
                    </tr>
                    <tr data-branch="Army">
                        <td><strong>NOMADIC ELEPHANT</strong></td>
                        <td>India & Mongolia</td>
                        <td><span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-weight:700;">Army</span></td>
                        <td>Bilateral Army</td>
                        <td>Mountain warfare, high-altitude survival, and counter-terror tactics.</td>
                    </tr>
                    <tr data-branch="Army">
                        <td><strong>DUSTLIK</strong></td>
                        <td>India & Uzbekistan</td>
                        <td><span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-weight:700;">Army</span></td>
                        <td>Bilateral Central Asia</td>
                        <td>Special operation tactics, unmanned aerial vehicle (UAV) reconnaissance.</td>
                    </tr>
                    <tr data-branch="Army">
                        <td><strong>KAZIND</strong></td>
                        <td>India & Kazakhstan</td>
                        <td><span style="background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:20px;font-weight:700;">Army (Joint)</span></td>
                        <td>Bilateral Army/Air</td>
                        <td>Counter-insurgency and counter-terrorist operations in sub-mountainous region.</td>
                    </tr>
                    <tr data-branch="Air Force">
                        <td><strong>TARANG SHAKTI</strong></td>
                        <td>India + 10+ Allied Air Forces</td>
                        <td><span style="background:#f3e8ff;color:#6b21a8;padding:2px 8px;border-radius:20px;font-weight:700;">Air Force</span></td>
                        <td>Mega Multilateral Air</td>
                        <td>India's largest multilateral air combat exercise demonstrating IAF global deterrence.</td>
                    </tr>
                    <tr data-branch="Navy">
                        <td><strong>MILAN</strong></td>
                        <td>India + 50+ Global Navies</td>
                        <td><span style="background:#e0f2fe;color:#0369a1;padding:2px 8px;border-radius:20px;font-weight:700;">Navy</span></td>
                        <td>Flagship Multilateral</td>
                        <td>Indian Navy's biennial congregation in Visakhapatnam for global maritime security.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px; text-align: right;">
            <button type="button" onclick="closeExerciseModal()" class="btn btn-primary" style="padding: 6px 18px; border-radius: 50px; background: #001f3f; color: #fff; font-weight: 700; border: none; font-size: 0.82rem;">
                Close Matrix
            </button>
        </div>
    </div>
</div>

<!-- Mobile App Promo Banner -->
<section style="background: linear-gradient(135deg, #001f3f 0%, #0a2540 100%); padding: 50px 0; color: white; border-top: 4px solid var(--accent-gold, #d4af37);">
    <div class="container text-center" style="max-width: 800px;">
        <h2 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 12px;">Get Daily Live Current Affairs Alerts on Mobile</h2>
        <p style="font-size: 1rem; color: rgba(255,255,255,0.85); margin-bottom: 24px; line-height: 1.5;">
            Download the SenaPrep Android app for daily revision quizzes, audio summaries, and instant notifications for UPSC NDA & CDS current affairs!
        </p>
        <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" 
           class="btn btn-accent" style="padding: 12px 28px; border-radius: 50px; font-weight: 800; font-size: 0.95rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; background: var(--accent-gold, #d4af37); color: #001f3f;">
            <i class="fab fa-google-play" style="font-size: 1.15rem;"></i> Download SenaPrep Mobile App
        </a>
    </div>
</section>

<!-- Client-side Scripts for Audio Digest, Flashcards Deck, Accordions, Modal & Ticker -->
<script>
// --- 1. Mobile Filter Toggle ---
function toggleMobileFilters() {
    const panel = document.getElementById('mobileFilterPanel');
    const arrow = document.getElementById('mobileFilterArrow');
    if (panel) {
        if (panel.style.display === 'block') {
            panel.style.display = 'none';
            if (arrow) arrow.style.transform = 'rotate(0deg)';
        } else {
            panel.style.display = 'block';
            if (arrow) arrow.style.transform = 'rotate(180deg)';
        }
    }
}

// --- 2. Live Breaking News Ticker ---
document.addEventListener('DOMContentLoaded', function() {
    const news = @json($breakingNews);
    let index = 0;
    const tickerEl = document.getElementById('ticker-content');
    if (tickerEl && news.length > 1) {
        setInterval(function() {
            index = (index + 1) % news.length;
            tickerEl.style.opacity = 0;
            setTimeout(function() {
                tickerEl.innerHTML = news[index].title + ' — <strong style="color: var(--accent-gold, #d4af37);">' + news[index].category + '</strong>';
                tickerEl.style.opacity = 1;
            }, 300);
        }, 4500);
    }
    
    // Initialize Flashcard first item if available
    initFlashcards();
});

// --- 3. View Mode Switcher (Feed vs Flashcard Deck) ---
let currentViewMode = 'feed';
function switchViewMode(mode) {
    currentViewMode = mode;
    const feedEl = document.getElementById('caStandardFeed');
    const fcEl = document.getElementById('caFlashcardDeck');
    const btnFeed = document.getElementById('btnModeFeed');
    const btnFc = document.getElementById('btnModeFlashcard');

    if (mode === 'flashcard') {
        if (feedEl) feedEl.style.display = 'none';
        if (fcEl) fcEl.style.display = 'block';
        if (btnFeed) btnFeed.classList.remove('active');
        if (btnFc) btnFc.classList.add('active');
        renderCurrentFlashcard();
    } else {
        if (fcEl) fcEl.style.display = 'none';
        if (feedEl) feedEl.style.display = 'block';
        if (btnFc) btnFc.classList.remove('active');
        if (btnFeed) btnFeed.classList.add('active');
    }
}

// --- 4. Flashcard Deck Engine ---
const rawArticles = @json($items->items() ?? []);
let currentCardIndex = 0;
let isCardFlipped = false;

function initFlashcards() {
    if (rawArticles && rawArticles.length > 0) {
        renderCurrentFlashcard();
    }
}

function renderCurrentFlashcard() {
    if (!rawArticles || rawArticles.length === 0) return;
    const item = rawArticles[currentCardIndex];
    const cardEl = document.getElementById('activeFlashcard');
    if (cardEl) {
        cardEl.classList.remove('flipped');
        isCardFlipped = false;
    }

    const catEl = document.getElementById('fcCategory');
    const dateEl = document.getElementById('fcDate');
    const titleEl = document.getElementById('fcTitle');
    const summaryEl = document.getElementById('fcSummary');
    const progText = document.getElementById('fcProgressText');
    const backTitle = document.getElementById('fcBackTitle');
    const backWritten = document.getElementById('fcBackWritten');
    const backSSB = document.getElementById('fcBackSSB');
    const backSource = document.getElementById('fcBackSource');

    if (catEl) catEl.textContent = item.category || 'Defence';
    if (dateEl) {
        const d = new Date(item.event_date);
        dateEl.textContent = d.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });
    }
    if (titleEl) titleEl.textContent = item.title;
    if (summaryEl) summaryEl.textContent = item.summary;
    if (progText) progText.textContent = `Card ${currentCardIndex + 1} of ${rawArticles.length}`;
    if (backTitle) backTitle.textContent = item.title;
    if (backSource) backSource.textContent = item.source ? item.source + ' Verified' : 'PIB Verified';

    const intel = item.intel || {};
    if (backWritten) {
        backWritten.textContent = intel.explanation || `High-yield exam syllabus connection: Focus on operational mandate, specifications, and regulatory frameworks related to "${item.title}".`;
    }
    if (backSSB) {
        backSSB.textContent = intel.ssb_gd || `SSB GD/Lecturette perspective: Analyze strategic significance, policy impact, and national development quotient.`;
    }
}

function flipCurrentCard() {
    const cardEl = document.getElementById('activeFlashcard');
    if (cardEl) {
        cardEl.classList.toggle('flipped');
        isCardFlipped = !isCardFlipped;
    }
}

function nextFlashcard() {
    if (!rawArticles || rawArticles.length === 0) return;
    currentCardIndex = (currentCardIndex + 1) % rawArticles.length;
    renderCurrentFlashcard();
}

function prevFlashcard() {
    if (!rawArticles || rawArticles.length === 0) return;
    currentCardIndex = (currentCardIndex - 1 + rawArticles.length) % rawArticles.length;
    renderCurrentFlashcard();
}

// Keyboard shortcuts for flashcards (Left, Right, Space)
document.addEventListener('keydown', function(e) {
    if (currentViewMode === 'flashcard') {
        if (e.code === 'ArrowRight') {
            nextFlashcard();
        } else if (e.code === 'ArrowLeft') {
            prevFlashcard();
        } else if (e.code === 'Space') {
            e.preventDefault();
            flipCurrentCard();
        }
    }
});

// --- 5. Built-in Daily Audio Pod (SpeechSynthesis) ---
let audioState = 'stopped'; // 'playing' | 'paused' | 'stopped'
let audioArticleIndex = 0;
let currentSpeed = 1.0;
const speedSteps = [1.0, 1.25, 1.5, 2.0];
let speedIndex = 0;
window._activeSpeechUtterance = null; // Prevent Chrome garbage collection bug

function toggleAudioDigest() {
    if (!('speechSynthesis' in window)) {
        alert('Text-to-speech audio is not supported in your browser.');
        return;
    }

    const synth = window.speechSynthesis;

    if (audioState === 'playing') {
        // Pause playback
        synth.pause();
        audioState = 'paused';
        const currentItem = rawArticles[audioArticleIndex];
        updateAudioUI('paused', currentItem ? currentItem.title : '', audioArticleIndex);
    } else if (audioState === 'paused') {
        // Resume playback
        if (synth.paused) {
            synth.resume();
        } else {
            // Fallback if browser dropped paused queue
            playArticleAudio(audioArticleIndex);
            return;
        }
        audioState = 'playing';
        const currentItem = rawArticles[audioArticleIndex];
        updateAudioUI('playing', currentItem ? currentItem.title : '', audioArticleIndex);
    } else {
        // Start from beginning or current index
        playArticleAudio(audioArticleIndex);
    }
}

function playArticleAudio(index) {
    if (!rawArticles || rawArticles.length === 0) return;
    if (index >= rawArticles.length) {
        index = 0;
    }
    audioArticleIndex = index;
    const synth = window.speechSynthesis;
    
    // Clear any previous speech
    synth.cancel();

    const item = rawArticles[audioArticleIndex];
    const textToRead = `Item ${audioArticleIndex + 1} of ${rawArticles.length}. ${item.category} update. Headline: ${item.title}. Summary: ${item.summary}`;

    const utterance = new SpeechSynthesisUtterance(textToRead);
    utterance.rate = currentSpeed;
    utterance.pitch = 1.0;
    
    // Keep reference on window to prevent GC in Chrome/Edge
    window._activeSpeechUtterance = utterance;

    utterance.onstart = function() {
        audioState = 'playing';
        updateAudioUI('playing', item.title, audioArticleIndex);
    };

    utterance.onpause = function() {
        audioState = 'paused';
        updateAudioUI('paused', item.title, audioArticleIndex);
    };

    utterance.onresume = function() {
        audioState = 'playing';
        updateAudioUI('playing', item.title, audioArticleIndex);
    };

    utterance.onend = function() {
        // Automatically play next if not stopped intentionally
        if (audioState === 'playing') {
            if (audioArticleIndex + 1 < rawArticles.length) {
                playArticleAudio(audioArticleIndex + 1);
            } else {
                audioState = 'stopped';
                audioArticleIndex = 0;
                updateAudioUI('stopped');
            }
        }
    };

    utterance.onerror = function(e) {
        if (e.error !== 'canceled' && e.error !== 'interrupted') {
            audioState = 'stopped';
            updateAudioUI('stopped');
        }
    };

    synth.speak(utterance);
}

function audioStop() {
    const synth = window.speechSynthesis;
    if (synth) {
        synth.cancel();
    }
    audioState = 'stopped';
    const item = rawArticles[audioArticleIndex];
    updateAudioUI('stopped', item ? item.title : '', audioArticleIndex);
}

function audioNext() {
    if (!rawArticles || rawArticles.length === 0) return;
    audioArticleIndex = (audioArticleIndex + 1) % rawArticles.length;
    if (audioState === 'playing') {
        playArticleAudio(audioArticleIndex);
    } else {
        const item = rawArticles[audioArticleIndex];
        updateAudioUI('stopped', item ? item.title : '', audioArticleIndex);
    }
}

function audioPrev() {
    if (!rawArticles || rawArticles.length === 0) return;
    audioArticleIndex = (audioArticleIndex - 1 + rawArticles.length) % rawArticles.length;
    if (audioState === 'playing') {
        playArticleAudio(audioArticleIndex);
    } else {
        const item = rawArticles[audioArticleIndex];
        updateAudioUI('stopped', item ? item.title : '', audioArticleIndex);
    }
}

function cycleAudioSpeed() {
    speedIndex = (speedIndex + 1) % speedSteps.length;
    currentSpeed = speedSteps[speedIndex];
    const speedBtn = document.getElementById('caSpeedBtn');
    if (speedBtn) speedBtn.textContent = currentSpeed.toFixed(1) + 'x';
    
    if (audioState === 'playing') {
        playArticleAudio(audioArticleIndex);
    }
}

function updateAudioUI(state, title = '', idx = 0) {
    const playIcon = document.getElementById('caPlayIcon');
    const titleEl = document.getElementById('caAudioTitle');
    const waveEl = document.getElementById('caSoundwave');

    if (state === 'playing') {
        if (playIcon) playIcon.className = 'fas fa-pause';
        if (waveEl) waveEl.style.display = 'inline-flex';
        if (titleEl && title) {
            titleEl.textContent = `Playing ${idx + 1}/${rawArticles.length}: ${title}`;
        }
    } else if (state === 'paused') {
        if (playIcon) playIcon.className = 'fas fa-play';
        if (waveEl) waveEl.style.display = 'none';
        if (titleEl && title) {
            titleEl.textContent = `Paused (${idx + 1}/${rawArticles.length}): ${title}`;
        }
    } else { // stopped
        if (playIcon) playIcon.className = 'fas fa-play';
        if (waveEl) waveEl.style.display = 'none';
        if (titleEl) {
            titleEl.textContent = title ? `Ready: ${title}` : `Click play to listen to today's top headlines`;
        }
    }
}

// Clean up speech when navigating away
window.addEventListener('beforeunload', function() {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
    }
});

// --- 6. Card Accordions: MCQ & SSB ---
function toggleCardMCQ(index) {
    const box = document.getElementById('mcqBox-' + index);
    const btn = document.getElementById('btnToggleMCQ-' + index);
    if (!box) return;

    if (box.style.display === 'block') {
        box.style.display = 'none';
        if (btn) btn.classList.remove('btn-mcq-active');
    } else {
        box.style.display = 'block';
        if (btn) btn.classList.add('btn-mcq-active');
    }
}

function toggleCardSSB(index) {
    const box = document.getElementById('ssbBox-' + index);
    const btn = document.getElementById('btnToggleSSB-' + index);
    if (!box) return;

    if (box.style.display === 'block') {
        box.style.display = 'none';
        if (btn) btn.classList.remove('btn-ssb-active');
    } else {
        box.style.display = 'block';
        if (btn) btn.classList.add('btn-ssb-active');
    }
}

function checkCardMCQ(index, choice, correctChoice) {
    const box = document.getElementById('mcqBox-' + index);
    const expl = document.getElementById('mcqExpl-' + index);
    if (!box) return;

    const options = box.querySelectorAll('.ca-mcq-option');
    options.forEach(opt => {
        opt.style.pointerEvents = 'none'; // prevent re-clicking
        const optChoice = opt.getAttribute('data-choice');
        
        if (optChoice === correctChoice) {
            opt.classList.add('correct');
        } else if (optChoice === choice && choice !== correctChoice) {
            opt.classList.add('incorrect');
        }
    });

    if (expl) expl.style.display = 'block';
}

// --- 7. Military Exercises Matrix Modal & Filtering ---
function openExerciseModal() {
    const modal = document.getElementById('exerciseModal');
    if (modal) modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeExerciseModal() {
    const modal = document.getElementById('exerciseModal');
    if (modal) modal.classList.remove('active');
    document.body.style.overflow = '';
}

function handleModalBackdropClick(e) {
    if (e.target.id === 'exerciseModal') {
        closeExerciseModal();
    }
}

let activeBranchFilter = 'all';
function filterBranch(branch) {
    activeBranchFilter = branch;
    const btns = {
        'all': document.getElementById('btnBranchAll'),
        'Army': document.getElementById('btnBranchArmy'),
        'Navy': document.getElementById('btnBranchNavy'),
        'Air Force': document.getElementById('btnBranchAir')
    };

    Object.keys(btns).forEach(b => {
        if (btns[b]) {
            if (b === branch) {
                btns[b].style.background = '#001f3f';
                btns[b].style.color = '#fff';
            } else {
                btns[b].style.background = '#f1f5f9';
                btns[b].style.color = '#475569';
            }
        }
    });

    filterExercisesTable();
}

function filterExercisesTable() {
    const searchVal = (document.getElementById('exerciseSearchInput')?.value || '').toLowerCase();
    const rows = document.querySelectorAll('#exerciseTable tbody tr');

    rows.forEach(row => {
        const branch = row.getAttribute('data-branch') || '';
        const text = row.innerText.toLowerCase();

        const matchesBranch = (activeBranchFilter === 'all' || branch.toLowerCase().includes(activeBranchFilter.toLowerCase()));
        const matchesSearch = text.includes(searchVal);

        if (matchesBranch && matchesSearch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
@endsection
