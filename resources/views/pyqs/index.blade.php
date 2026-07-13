@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'PYQs' => route('pyqs.index')
        ])
    ];
@endphp

@section('seo')
    <x-seo 
        title="NDA Previous Year Questions (PYQs): Solved Papers (2020-2026)"
        description="Free NDA Previous Year Questions (PYQs) solved online. Practice Mathematics & General Ability Test (GAT) from NDA 1 & NDA 2 exams (2020 to 2026) with detailed explanations."
        keywords="NDA pyq, NDA previous year question papers, NDA Maths PYQ, NDA General Ability solved papers"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('content')
<style>
    .pyq-layout {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 30px;
        align-items: start;
        margin-top: 40px;
    }
    .pyq-card-col {
        width: 100%;
        max-width: 700px;
        margin: 0 auto;
    }
    .pyq-promo-col {
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 30px;
    }
    @media (max-width: 991px) {
        .pyq-layout {
            grid-template-columns: 1fr;
            gap: 40px;
        }
        .pyq-card-col, .pyq-promo-col {
            max-width: 100%;
        }
    }
</style>

<section class="section-padding" style="margin-top: 70px; background-color: var(--bg-light); min-height: 80vh;">
    <div class="container">
        
        <!-- Hero/Header Section -->
        <div style="text-align: center; max-width: 800px; margin: 0 auto 50px auto;">
            <span style="background-color: var(--accent-gold); color: var(--primary-color); font-weight: 800; font-size: 0.8rem; padding: 6px 14px; border-radius: 40px; text-transform: uppercase; letter-spacing: 1px; display: inline-block; margin-bottom: 15px;">Exam Prep Archives</span>
            <h1 style="color: var(--primary-color); font-size: clamp(2rem, 5vw, 3rem); font-weight: 900; line-height: 1.15; margin-bottom: 20px;">NDA Previous Year Questions (PYQs)</h1>
            <p style="font-size: 1.1rem; color: var(--text-secondary); line-height: 1.6;">Maximize your NDA written score by practicing authentic UPSC previous year questions from 2020 to 2026. Select a paper below to view 5 high-yield solved questions instantly.</p>
        </div>

        <div class="pyq-layout">
            
            <!-- Left Column: Filter Card -->
            <div class="pyq-card-col">
                <div style="background: var(--white); border-radius: 12px; border: 1px solid #edf2f7; padding: clamp(20px, 5vw, 35px); box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                    <h3 style="color: var(--primary-color); font-weight: 800; margin-bottom: 25px; font-size: 1.4rem; border-bottom: 2px solid #edf2f7; padding-bottom: 12px; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-filter" style="color: var(--accent-gold);"></i> Select PYQ Paper
                    </h3>
                    
                    <form action="{{ route('pyqs.show') }}" method="GET" style="display: flex; flex-direction: column; gap: 20px;">
                        <!-- Select Year -->
                        <div>
                            <label for="year" style="display: block; font-weight: 700; margin-bottom: 8px; color: var(--text-primary); font-size: 0.95rem;">Select Year</label>
                            <select name="year" id="year" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e0; border-radius: 6px; font-size: 1rem; color: var(--text-primary); background-color: var(--white);">
                                <option value="" disabled selected>Choose Year</option>
                                <option value="2026">2026</option>
                                <option value="2025">2025</option>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                                <option value="2022">2022</option>
                                <option value="2021">2021</option>
                                <option value="2020">2020</option>
                            </select>
                        </div>

                        <!-- Select Subject -->
                        <div>
                            <label for="subject" style="display: block; font-weight: 700; margin-bottom: 8px; color: var(--text-primary); font-size: 0.95rem;">Select Subject</label>
                            <select name="subject" id="subject" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e0; border-radius: 6px; font-size: 1rem; color: var(--text-primary); background-color: var(--white);">
                                <option value="" disabled selected>Choose Subject</option>
                                <option value="Mathematics">Mathematics</option>
                                <option value="General Ability">General Ability Test (GAT)</option>
                            </select>
                        </div>

                        <!-- Select Exam -->
                        <div>
                            <label for="exam" style="display: block; font-weight: 700; margin-bottom: 8px; color: var(--text-primary); font-size: 0.95rem;">Select Exam Edition</label>
                            <select name="exam" id="exam" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e0; border-radius: 6px; font-size: 1rem; color: var(--text-primary); background-color: var(--white);">
                                <option value="" disabled selected>Choose Exam</option>
                                <option value="NDA 1">NDA 1 (April Session)</option>
                                <option value="NDA 2">NDA 2 (September Session)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary" style="margin-top: 10px; padding: 14px; font-weight: 700; text-align: center; justify-content: center; font-size: 1.05rem;">
                            <i class="fas fa-bolt" style="margin-right: 6px;"></i> Load Solved PYQ Questions
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Column: Quick Links & App Download Promo -->
            <div class="pyq-promo-col">
                <!-- Quick links -->
                <div style="background: var(--white); border-radius: 12px; border: 1px solid #edf2f7; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <h4 style="color: var(--primary-color); font-weight: 800; font-size: 1.15rem; margin-bottom: 15px; border-bottom: 2px solid #edf2f7; padding-bottom: 10px;">
                        Quick Access Solved Papers
                    </h4>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach($quickLinks as $link)
                            <a href="{{ route('pyqs.show', ['year' => $link['year'], 'subject' => $link['subject'], 'exam' => $link['exam']]) }}" 
                               style="color: var(--primary-color); text-decoration: none; font-size: 0.95rem; font-weight: 600; display: flex; align-items: center; gap: 8px; padding: 10px; border-radius: 6px; border: 1px solid #edf2f7; background: #f8fafc; transition: all 0.2s ease;">
                                <i class="fas fa-chevron-right" style="color: var(--accent-gold); font-size: 0.8rem;"></i>
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Google Play card -->
                <div style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); border-radius: 12px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center;">
                    <h4 style="color: var(--accent-gold); font-weight: 800; font-size: 1.3rem; margin-bottom: 12px;">Solve 10+ Years of Full PYQs</h4>
                    <p style="font-size: 0.9rem; color: #cbd5e0; line-height: 1.6; margin-bottom: 20px;">The SenaPrep App contains all 120 math and 150 GAT questions for every year from 2015 to 2026. Complete with timers, doubt solving, and analytics.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent" style="width: 100%; justify-content: center; font-weight: 700;">
                        <i class="fab fa-google-play" style="margin-right: 6px;"></i> Install Free App
                    </a>
                </div>
            </div>
            
        </div>

        <!-- FAQ Section for SEO Rich Snippets -->
        <div style="max-width: 800px; margin: 80px auto 0 auto; background: var(--white); padding: clamp(20px, 5vw, 40px); border-radius: 12px; border: 1px solid #edf2f7; box-shadow: 0 5px 15px rgba(0,0,0,0.01);">
            <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.6rem; text-align: center; margin-bottom: 30px;">NDA Previous Year Questions FAQ</h2>
            
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <h4 style="color: var(--primary-color); font-weight: 700; margin-bottom: 8px;">1. Are these PYQs official UPSC questions?</h4>
                    <p style="color: #4a5568; line-height: 1.6; margin-bottom: 0;">Yes, all questions shown on SenaPrep are retrieved directly from the official UPSC NDA previous year papers. The solutions and explanations have been curated by our expert SenaPrep exam faculty.</p>
                </div>
                <div style="border-top: 1px solid #edf2f7; padding-top: 20px;">
                    <h4 style="color: var(--primary-color); font-weight: 700; margin-bottom: 8px;">2. How does solving PYQs help in the NDA written exam?</h4>
                    <p style="color: #4a5568; line-height: 1.6; margin-bottom: 0;">PYQs help you understand the exam pattern, the distribution of marks, and the types of questions UPSC typically asks. For instance, Calculus holds a 20-25 question weightage, and Trigonometry holds 15-20 questions. Practicing PYQs helps you master these high-yield topics.</p>
                </div>
                <div style="border-top: 1px solid #edf2f7; padding-top: 20px;">
                    <h4 style="color: var(--primary-color); font-weight: 700; margin-bottom: 8px;">3. Can I take the full PYQ test with timers?</h4>
                    <p style="color: #4a5568; line-height: 1.6; margin-bottom: 0;">To simulate the actual exam hall experience, you can download the SenaPrep Android App. The app offers full-length PYQ tests with a countdown timer, automatic scoring, and detailed performance insights.</p>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
