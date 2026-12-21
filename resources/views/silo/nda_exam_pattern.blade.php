@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Exam Pattern' => route('silo.landing', 'nda-exam-pattern')
        ]),
        App\Helpers\SEOHelper::getArticleSchema(
            'UPSC NDA Exam Pattern 2026 - Marking Scheme, Papers & 5-Day SSB Interview',
            'Detailed analysis of the UPSC NDA exam pattern 2026. Mathematics (Paper 1), GAT (Paper 2), negative marking rules, written cutoffs, and 5-day SSB interview selection procedure.',
            route('silo.landing', 'nda-exam-pattern'),
            asset('assets/images/hero_app_mockup.png'),
            'SenaPrep Academic Faculty',
            '2026-09-30'
        )
    ];
@endphp

@section('seo')
    <x-seo 
        title="UPSC NDA Exam Pattern 2026 | Papers, Marks & SSB 5-Day Process"
        description="Detailed guide to UPSC NDA 2026 exam pattern. Paper 1 Mathematics (300 Marks), Paper 2 GAT (600 Marks), negative marking calculations, and Day 1 to Day 5 SSB Interview stages."
        keywords="nda exam pattern, nda marking scheme, nda negative marking, nda gat total marks, nda ssb interview stages, ppdt tat wat srt"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

@section('content')
<style>
    .silo-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 35px;
        align-items: start;
    }
    .pattern-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        border: 1px solid var(--border-color);
        background: var(--white);
        border-radius: 8px;
        overflow: hidden;
    }
    .pattern-table th {
        background-color: var(--primary-color);
        color: var(--white);
        padding: 14px 16px;
        text-align: left;
        font-size: 0.95rem;
    }
    .pattern-table td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.92rem;
        color: var(--text-secondary);
    }
    .pattern-table tr:nth-child(even) {
        background-color: var(--bg-light);
    }
    .ssb-day-card {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius-sm);
        padding: 20px;
        margin-bottom: 16px;
        border-left: 4px solid var(--primary-color);
    }
    .ssb-day-card h4 {
        font-size: 1.15rem;
        color: var(--primary-color);
        margin-bottom: 8px;
    }
    @media (max-width: 991px) {
        .silo-layout { grid-template-columns: 1fr; }
    }
</style>

<section class="section-padding" style="margin-top: 70px; background-color: var(--bg-light);">
    <div class="container">
        <!-- Breadcrumbs -->
        <div style="margin-bottom: 20px; font-size: 0.88rem; color: var(--text-muted);">
            <a href="{{ route('home') }}">Home</a> &raquo; 
            <span style="color: var(--primary-color); font-weight: 600;">UPSC NDA Exam Pattern &amp; Selection Process</span>
        </div>

        <div class="silo-layout">
            <!-- Sidebar Navigation -->
            <aside style="position: sticky; top: 90px;">
                <div style="background: var(--white); padding: 20px; border-radius: var(--border-radius-sm); border: 1px solid var(--border-color); margin-bottom: 20px;">
                    <h3 style="font-size: 1rem; text-transform: uppercase; border-bottom: 2px solid var(--accent-gold); padding-bottom: 6px; margin-bottom: 15px;">Exam Resource Hubs</h3>
                    <ul class="footer-links" style="color: var(--text-primary);">
                        @if(isset($allSilos))
                            @foreach($allSilos as $key => $siloItem)
                                <li><a href="{{ route('silo.landing', $key) }}" style="color: {{ $key === 'nda-exam-pattern' ? 'var(--primary-color)' : 'inherit' }}; font-weight: {{ $key === 'nda-exam-pattern' ? '700' : '500' }};">{{ $siloItem['name'] }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div>
                <div style="background: var(--white); padding: 35px; border-radius: var(--border-radius); border: 1px solid var(--border-color); margin-bottom: 30px;">
                    <h1 style="font-size: 2.3rem; margin-bottom: 14px;">UPSC NDA Exam Pattern &amp; Marking Scheme 2026</h1>
                    <p style="font-size: 1.05rem; color: var(--text-secondary); line-height: 1.7;">
                        The UPSC National Defence Academy (NDA) examination selection consists of two primary stages: a <strong>Written Examination (900 Marks)</strong> followed by the <strong>Services Selection Board (SSB) Interview (900 Marks)</strong>, making the total selection score <strong>1,800 Marks</strong>.
                    </p>
                </div>

                <!-- 1. Written Examination Pattern Table -->
                <div style="background: var(--white); padding: 28px; border-radius: var(--border-radius); border: 1px solid var(--border-color); margin-bottom: 30px;">
                    <h2 style="font-size: 1.6rem; color: var(--primary-color); margin-bottom: 16px;">1. Written Examination Structure (900 Marks)</h2>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 15px;">
                        The written exam is conducted offline (pen-and-paper mode) using OMR sheets with multiple-choice questions (MCQs).
                    </p>

                    <table class="pattern-table">
                        <thead>
                            <tr>
                                <th>Paper Code</th>
                                <th>Subject</th>
                                <th>No. of Questions</th>
                                <th>Maximum Marks</th>
                                <th>Exam Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Paper I</strong></td>
                                <td>Mathematics</td>
                                <td>120 Questions</td>
                                <td><strong>300 Marks</strong></td>
                                <td>2 Hours 30 Minutes</td>
                            </tr>
                            <tr>
                                <td><strong>Paper II</strong></td>
                                <td>General Ability Test (GAT)</td>
                                <td>150 Questions</td>
                                <td><strong>600 Marks</strong></td>
                                <td>2 Hours 30 Minutes</td>
                            </tr>
                            <tr style="background-color: var(--accent-gold-light); font-weight: bold;">
                                <td colspan="2">TOTAL WRITTEN EXAM SCORE</td>
                                <td>270 Questions</td>
                                <td>900 Marks</td>
                                <td>5 Hours Total</td>
                            </tr>
                        </tbody>
                    </table>

                    <h3 style="font-size: 1.25rem; color: var(--primary-color); margin: 24px 0 12px 0;">Negative Marking &amp; Penalty Scheme</h3>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.7; margin-bottom: 15px;">
                        UPSC applies a strict <strong>1/3rd (one-third) negative marking penalty</strong> for every wrong answer. Unattempted questions carry zero penalty.
                    </p>

                    <ul style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.8;">
                        <li><strong>Paper I (Mathematics):</strong> Each correct answer awards <strong>+2.5 Marks</strong>. Each wrong answer deducts <strong>-0.83 Marks</strong>.</li>
                        <li><strong>Paper II (GAT):</strong> Each correct answer awards <strong>+4.0 Marks</strong>. Each wrong answer deducts <strong>-1.33 Marks</strong>.</li>
                        <li><strong>Sectional Qualifying Cutoff:</strong> Candidates must score at least <strong>25% qualifying marks in each paper independently</strong> to be evaluated for final recommendation.</li>
                    </ul>
                </div>

                <!-- 2. GAT Subject Breakdown Table -->
                <div style="background: var(--white); padding: 28px; border-radius: var(--border-radius); border: 1px solid var(--border-color); margin-bottom: 30px;">
                    <h2 style="font-size: 1.6rem; color: var(--primary-color); margin-bottom: 16px;">2. Paper II: GAT Subject-Wise Weightage</h2>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 15px;">
                        Paper II (GAT) is divided into Part A (English) and Part B (General Knowledge).
                    </p>

                    <table class="pattern-table">
                        <thead>
                            <tr>
                                <th>GAT Section</th>
                                <th>Subject Domain</th>
                                <th>Approx. Questions</th>
                                <th>Marks Allocation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Part A</strong></td>
                                <td>English (Grammar, Vocab, Comprehension)</td>
                                <td>50 Questions</td>
                                <td>200 Marks</td>
                            </tr>
                            <tr>
                                <td><strong>Part B (Physics)</strong></td>
                                <td>Mechanics, Optics, Electricity, Heat</td>
                                <td>23-25 Questions</td>
                                <td>100 Marks</td>
                            </tr>
                            <tr>
                                <td><strong>Part B (Chemistry)</strong></td>
                                <td>Acids, Bases, Atoms, Reactions, Gases</td>
                                <td>15 Questions</td>
                                <td>60 Marks</td>
                            </tr>
                            <tr>
                                <td><strong>Part B (General Science)</strong></td>
                                <td>Biology, Human Diseases, Health</td>
                                <td>10 Questions</td>
                                <td>40 Marks</td>
                            </tr>
                            <tr>
                                <td><strong>Part B (History &amp; Freedom)</strong></td>
                                <td>Modern History &amp; Indian National Movement</td>
                                <td>20 Questions</td>
                                <td>80 Marks</td>
                            </tr>
                            <tr>
                                <td><strong>Part B (Geography)</strong></td>
                                <td>Indian &amp; World Physical Geography</td>
                                <td>20 Questions</td>
                                <td>80 Marks</td>
                            </tr>
                            <tr>
                                <td><strong>Part B (Polity &amp; CA)</strong></td>
                                <td>Constitution &amp; Defence Current Affairs</td>
                                <td>10 Questions</td>
                                <td>40 Marks</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- 3. 5-Day SSB Interview Selection Process -->
                <div style="background: var(--white); padding: 28px; border-radius: var(--border-radius); border: 1px solid var(--border-color); margin-bottom: 30px;">
                    <h2 style="font-size: 1.6rem; color: var(--primary-color); margin-bottom: 16px;">3. 5-Day SSB Interview Selection Stage (900 Marks)</h2>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 20px;">
                        Candidates who clear the written exam cutoff are invited to one of the Services Selection Boards (SSB) across India for a 5-day assessment of Officer Like Qualities (OLQs).
                    </p>

                    <div class="ssb-day-card">
                        <h4>Day 1: Screening Test (Stage 1)</h4>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);">Includes Officer Intelligence Rating (OIR) verbal &amp; non-verbal tests followed by Picture Perception &amp; Description Test (PPDT) group story narration. Candidates who fail Stage 1 are screened out on Day 1.</p>
                    </div>

                    <div class="ssb-day-card">
                        <h4>Day 2: Psychological Test (Stage 2)</h4>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);">Written psychometric tests including Thematic Apperception Test (TAT), Word Association Test (WAT), Situation Reaction Test (SRT), and Self-Description Test (SD).</p>
                    </div>

                    <div class="ssb-day-card">
                        <h4>Day 3 &amp; Day 4: Group Testing Officer (GTO) Tasks &amp; Personal Interview</h4>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);">Outdoor group activities including Group Discussion (GD), Group Planning Exercise (GPE), Progressive Group Task (PGT), Snake Race/Group Obstacle, Command Task, Individual Obstacles, and One-on-One Interview with the Board Officer.</p>
                    </div>

                    <div class="ssb-day-card">
                        <h4>Day 5: Final Board Conference</h4>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);">All assessors gather to review the candidate's performance. Final recommended candidates proceed to the 5-7 day Special Medical Board examination.</p>
                    </div>
                </div>

                <!-- CTA Banner -->
                <div class="cta-banner" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: var(--white); padding: 35px; border-radius: var(--border-radius); text-align: center; margin-top: 40px;">
                    <h2 style="color: var(--accent-gold); margin-bottom: 10px; font-size: 1.8rem;">Master the NDA Exam Pattern with SenaPrep</h2>
                    <p style="color: rgba(255,255,255,0.85); font-size: 1rem; max-width: 600px; margin: 0 auto 20px;">Attempt full-length timed mock tests matching exact UPSC marks and negative marking logic.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg">
                        <i class="fab fa-google-play"></i> Install Free SenaPrep App
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
