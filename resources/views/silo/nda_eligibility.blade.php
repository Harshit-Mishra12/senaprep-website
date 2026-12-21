@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            'Eligibility' => route('silo.landing', 'nda-eligibility')
        ]),
        App\Helpers\SEOHelper::getArticleSchema(
            'UPSC NDA Eligibility Criteria 2026 - Age Limit, Qualification & Physical Standards',
            'Detailed guide to UPSC NDA eligibility criteria 2026. Age limit, date of birth calculation, educational qualification stream, height weight charts, and vision standards.',
            route('silo.landing', 'nda-eligibility'),
            asset('assets/images/hero_app_mockup.png'),
            'SenaPrep Academic Faculty',
            '2026-09-30'
        )
    ];
@endphp

@section('seo')
    <x-seo 
        title="UPSC NDA Eligibility Criteria 2026 | Age Limit, Qualification & Height Chart"
        description="Check official UPSC NDA 2026 eligibility rules. Detailed age limit bracket, DOB range, educational qualifications (Army vs Navy/Air Force), height-weight charts, and physical vision standards."
        keywords="nda eligibility, nda age limit 2026, nda qualification, nda height weight chart, nda physical standards, nda vision rules"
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
    .eligibility-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        border: 1px solid var(--border-color);
        background: var(--white);
        border-radius: 8px;
        overflow: hidden;
    }
    .eligibility-table th {
        background-color: var(--primary-color);
        color: var(--white);
        padding: 12px 16px;
        text-align: left;
        font-size: 0.95rem;
    }
    .eligibility-table td {
        padding: 12px 16px;
        border-bottom: 1px solid var(--border-color);
        font-size: 0.92rem;
        color: var(--text-secondary);
    }
    .eligibility-table tr:nth-child(even) {
        background-color: var(--bg-light);
    }
    .crit-box {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        padding: 28px;
        margin-bottom: 24px;
        box-shadow: var(--shadow-sm);
    }
    .crit-box h3 {
        font-size: 1.3rem;
        color: var(--primary-color);
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .crit-box h3 i {
        color: var(--accent-gold);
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
            <span style="color: var(--primary-color); font-weight: 600;">UPSC NDA Eligibility Criteria</span>
        </div>

        <div class="silo-layout">
            <!-- Sidebar Navigation -->
            <aside style="position: sticky; top: 90px;">
                <div style="background: var(--white); padding: 20px; border-radius: var(--border-radius-sm); border: 1px solid var(--border-color); margin-bottom: 20px;">
                    <h3 style="font-size: 1rem; text-transform: uppercase; border-bottom: 2px solid var(--accent-gold); padding-bottom: 6px; margin-bottom: 15px;">Exam Resource Hubs</h3>
                    <ul class="footer-links" style="color: var(--text-primary);">
                        @if(isset($allSilos))
                            @foreach($allSilos as $key => $siloItem)
                                <li><a href="{{ route('silo.landing', $key) }}" style="color: {{ $key === 'nda-eligibility' ? 'var(--primary-color)' : 'inherit' }}; font-weight: {{ $key === 'nda-eligibility' ? '700' : '500' }};">{{ $siloItem['name'] }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </aside>

            <!-- Main Content Area -->
            <div>
                <div style="background: var(--white); padding: 35px; border-radius: var(--border-radius); border: 1px solid var(--border-color); margin-bottom: 30px;">
                    <h1 style="font-size: 2.3rem; margin-bottom: 14px;">UPSC NDA Eligibility Criteria 2026</h1>
                    <p style="font-size: 1.05rem; color: var(--text-secondary); line-height: 1.7;">
                        Before filling out the UPSC NDA application form, candidates must carefully verify their eligibility across 4 primary dimensions: <strong>Age Limit &amp; DOB</strong>, <strong>Educational Qualification</strong>, <strong>Marital Status &amp; Nationality</strong>, and <strong>Physical &amp; Medical Standards</strong>.
                    </p>
                </div>

                <!-- 1. Age Limit & DOB Bracket -->
                <div class="crit-box">
                    <h3><i class="fas fa-calendar-check"></i> 1. Age Limit &amp; Date of Birth Criteria</h3>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 15px;">
                        Candidates must be between <strong>16.5 and 19.5 years of age</strong> at the time of course commencement. UPSC strictly verifies your Class 10/Matriculation certificate for date of birth verification.
                    </p>
                    
                    <table class="eligibility-table">
                        <thead>
                            <tr>
                                <th>Exam Session</th>
                                <th>Target Course Commencement</th>
                                <th>Eligible Date of Birth (DOB) Range</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>NDA 1 2026</strong></td>
                                <td>January 2027 Course</td>
                                <td>July 2, 2007 to July 1, 2010 (Both dates inclusive)</td>
                            </tr>
                            <tr>
                                <td><strong>NDA 2 2026</strong></td>
                                <td>July 2027 Course</td>
                                <td>January 2, 2008 to January 1, 2011 (Both dates inclusive)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- 2. Educational Qualifications -->
                <div class="crit-box">
                    <h3><i class="fas fa-graduation-cap"></i> 2. Educational Qualification Stream</h3>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 15px;">
                        Candidates who are currently appearing in Class 12 (10+2) under the 10+2 pattern of School Education are also eligible to apply.
                    </p>

                    <table class="eligibility-table">
                        <thead>
                            <tr>
                                <th>Defence Wing</th>
                                <th>Required Educational Stream</th>
                                <th>Subject Requirements</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Army Wing</strong></td>
                                <td>12th Pass / Appearing (10+2 Pattern)</td>
                                <td>Any Stream (Science, Commerce, Arts/Humanities)</td>
                            </tr>
                            <tr>
                                <td><strong>Air Force Wing</strong></td>
                                <td>12th Pass / Appearing (10+2 Pattern)</td>
                                <td><strong>Physics, Chemistry &amp; Mathematics (PCM)</strong> Compulsory</td>
                            </tr>
                            <tr>
                                <td><strong>Naval Wing (B.Tech Cadet Entry)</strong></td>
                                <td>12th Pass / Appearing (10+2 Pattern)</td>
                                <td><strong>Physics, Chemistry &amp; Mathematics (PCM)</strong> Compulsory</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- 3. Physical & Height-Weight Standards -->
                <div class="crit-box">
                    <h3><i class="fas fa-child-reaching"></i> 3. Height &amp; Weight Physical Standards</h3>
                    <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 15px;">
                        Physical fitness is mandatory. Candidates who pass the written exam and SSB interview are evaluated by a Medical Board. Below is the minimum height chart:
                    </p>

                    <table class="eligibility-table">
                        <thead>
                            <tr>
                                <th>Candidate Category</th>
                                <th>Minimum Height Required</th>
                                <th>Height Relaxation for Special Regions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Male Candidates (Army / Navy)</strong></td>
                                <td><strong>157 cm</strong></td>
                                <td>152 cm (Gorkhas, Garhwal, Kumaon, Lakshadweep, North-East)</td>
                            </tr>
                            <tr>
                                <td><strong>Male Candidates (Air Force Flying Branch)</strong></td>
                                <td><strong>162.5 cm</strong></td>
                                <td>No height relaxation for Flying Branch</td>
                            </tr>
                            <tr>
                                <td><strong>Female Candidates (All Wings)</strong></td>
                                <td><strong>152 cm</strong></td>
                                <td>147 cm for Gorkhas and North-Eastern Candidates</td>
                            </tr>
                        </tbody>
                    </table>

                    <h4 style="font-size: 1.1rem; color: var(--primary-color); margin: 20px 0 10px 0;">Male Height to Weight Standards Table (Sample)</h4>
                    <table class="eligibility-table">
                        <thead>
                            <tr>
                                <th>Height (in cm)</th>
                                <th>Weight Range for Age 16-17 Yrs</th>
                                <th>Weight Range for Age 17-18 Yrs</th>
                                <th>Weight Range for Age 18-19 Yrs</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>157 cm</strong></td>
                                <td>45.0 kg</td>
                                <td>47.0 kg</td>
                                <td>49.0 kg</td>
                            </tr>
                            <tr>
                                <td><strong>162 cm</strong></td>
                                <td>48.0 kg</td>
                                <td>50.0 kg</td>
                                <td>52.0 kg</td>
                            </tr>
                            <tr>
                                <td><strong>167 cm</strong></td>
                                <td>52.0 kg</td>
                                <td>54.0 kg</td>
                                <td>56.0 kg</td>
                            </tr>
                            <tr>
                                <td><strong>172 cm</strong></td>
                                <td>55.0 kg</td>
                                <td>57.0 kg</td>
                                <td>59.0 kg</td>
                            </tr>
                            <tr>
                                <td><strong>177 cm</strong></td>
                                <td>59.0 kg</td>
                                <td>61.0 kg</td>
                                <td>63.0 kg</td>
                            </tr>
                        </tbody>
                    </table>

                    <h4 style="font-size: 1.1rem; color: var(--primary-color); margin: 20px 0 10px 0;">Chest Expansion &amp; Vision Standards</h4>
                    <ul style="font-size: 0.95rem; color: var(--text-secondary); line-height: 1.8;">
                        <li><strong>Chest Measurement:</strong> Minimum unexpanded chest size of <strong>81 cm</strong> with a compulsory expansion of at least <strong>5 cm</strong>.</li>
                        <li><strong>Vision Standards (Uncorrected):</strong> Better eye <strong>6/6</strong>, Worse eye <strong>6/9</strong>. Myopia must not exceed -1.5D and Hypermetropia must not exceed +1.5D for Flying Branch.</li>
                        <li><strong>Tattoo Policy:</strong> Permanent body tattoos are strictly prohibited on forearms or outer body parts. Small inner arm tattoos may be permitted for candidates belonging to notified tribal communities.</li>
                    </ul>
                </div>

                <!-- CTA Banner -->
                <div class="cta-banner" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: var(--white); padding: 35px; border-radius: var(--border-radius); text-align: center; margin-top: 40px;">
                    <h2 style="color: var(--accent-gold); margin-bottom: 10px; font-size: 1.8rem;">Eligible for NDA 2026? Start Preparation Now</h2>
                    <p style="color: rgba(255,255,255,0.85); font-size: 1rem; max-width: 600px; margin: 0 auto 20px;">Download SenaPrep to practice free mock tests, solved PYQs, and daily target quizzes.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg">
                        <i class="fab fa-google-play"></i> Install Free SenaPrep App
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
