@extends('layouts.app')

@php
    $schemas = [
        App\Helpers\SEOHelper::getBreadcrumbSchema([
            $siloData['name'] => route('silo.landing', $siloData['slug'])
        ]),
        App\Helpers\SEOHelper::getWebsiteSchema(),
        App\Helpers\SEOHelper::getEducationalOrganizationSchema()
    ];

    if (!empty($siloData['faqs'])) {
        $schemas[] = App\Helpers\SEOHelper::getFAQSchema($siloData['faqs']);
    }
@endphp

@section('seo')
    <x-seo 
        :title="$siloData['title']"
        :description="$siloData['meta_description']"
        :keywords="$siloData['keywords']"
        :schemas="$schemas"
    />
@endsection

@section('header_class', 'scrolled')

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
    .sidebar-links li.active a {
        background: var(--primary-color);
        color: var(--white);
        font-weight: 600;
    }

    /* Syllabus layout styles */
    .pattern-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        border-radius: 8px;
        overflow: hidden;
    }
    .pattern-table th {
        background-color: var(--primary-color);
        color: var(--white);
        padding: 14px;
        font-weight: 700;
        text-align: left;
        font-size: 0.95rem;
        white-space: nowrap;
    }
    .pattern-table td {
        padding: 12px 14px;
        border: 1px solid #e2e8f0;
        font-size: 0.9rem;
        color: #4a5568;
    }
    .pattern-table tr:nth-child(even) {
        background-color: #f8fafc;
    }

    .subject-tabs {
        display: flex;
        gap: 6px;
        border-bottom: 2px solid #e2e8f0;
        margin: 30px 0 25px 0;
        overflow-x: auto;
        padding-bottom: 10px;
        -webkit-overflow-scrolling: touch;
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .subject-tabs::-webkit-scrollbar {
        display: none;
    }
    .tab-btn {
        background: #f1f5f9;
        border: 1.5px solid #e2e8f0;
        border-radius: 30px;
        padding: 9px 22px;
        font-weight: 700;
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.22s ease;
        white-space: nowrap;
        font-size: 0.9rem;
        flex-shrink: 0;
        letter-spacing: 0.01em;
    }
    .tab-btn:hover {
        background: #e2e8f0;
        color: var(--primary-color);
        border-color: #c8d2dc;
    }
    .tab-btn.active {
        background: var(--primary-color);
        color: #ffffff;
        border-color: var(--primary-color);
        box-shadow: 0 4px 14px rgba(15, 37, 75, 0.25);
        transform: translateY(-1px);
    }

    .syllabus-box {
        background: var(--white);
        border: 1px solid #edf2f7;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.01);
        margin-bottom: 25px;
    }
    .syllabus-box h3 {
        color: var(--primary-color);
        font-size: 1.25rem;
        font-weight: 800;
        margin-bottom: 12px;
        border-bottom: 2px solid var(--accent-gold);
        padding-bottom: 6px;
        display: inline-block;
    }
    .syllabus-box ul {
        padding-left: 20px;
        line-height: 1.7;
        margin-bottom: 0;
    }
    .syllabus-box li {
        margin-bottom: 8px;
        font-size: 0.92rem;
        color: #4a5568;
    }

    /* Sub-tabs inside GAT */
    .sub-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
        overflow-x: auto;
        padding-bottom: 8px;
        -webkit-overflow-scrolling: touch;
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
        white-space: nowrap;
    }
    .sub-tabs::-webkit-scrollbar {
        display: none;
    }
    .sub-tab-btn {
        background: #edf2f7;
        border: 1px solid #e2e8f0;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #4a5568;
        cursor: pointer;
        transition: all 0.15s ease;
        flex-shrink: 0;
    }
    .sub-tab-btn:hover {
        background: #e2e8f0;
    }
    .sub-tab-btn.active {
        background: var(--primary-color);
        color: var(--white);
        border-color: var(--primary-color);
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
    @media (max-width: 768px) {
        .silo-content h1 {
            font-size: 1.7rem !important;
        }
        .silo-content h2 {
            font-size: 1.25rem !important;
        }
        .silo-content div[style*="padding: 40px"] {
            padding: 25px 20px !important;
        }
        .syllabus-box {
            padding: 20px;
        }
    }
</style>

<section class="section-padding" style="margin-top: 70px; background-color: var(--bg-light);">
    <div class="container">
        <!-- Breadcrumbs -->
        <div class="breadcrumbs" style="margin-bottom: 25px; font-size: 0.85rem; color: var(--text-secondary);">
            <a href="{{ route('home') }}" style="color: var(--text-secondary); text-decoration: none;">Home</a> 
            <span style="margin: 0 8px;">&raquo;</span> 
            <span style="color: var(--primary-color); font-weight: 600;">{{ $siloData['name'] }}</span>
        </div>
        
        <div class="silo-layout">
            <!-- Left Sidebar Directory -->
            <aside class="silo-sidebar" style="position: sticky; top: 90px;">
                <div class="sidebar-card">
                    <h3>NDA Resource Hubs</h3>
                    <ul class="sidebar-links" style="max-height: 400px; overflow-y: auto; padding-right: 5px;">
                        @foreach($allSilos as $key => $siloItem)
                            <li class="{{ $siloData['slug'] === $key ? 'active' : '' }}">
                                <a href="{{ route('silo.landing', $key) }}">
                                    {{ $siloItem['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                
                <div class="sidebar-card" style="margin-top: 20px; background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); border: none;">
                    <h3 style="color: var(--accent-gold); border-color: var(--accent-gold);">Practice Offline</h3>
                    <p style="font-size: 0.85rem; color: #cbd5e0; margin-bottom: 15px; line-height: 1.6;">Practice 10,000+ chapter-wise questions, attempt full mock tests, and get real-time analytical reports on the SenaPrep App.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-sm w-100" style="font-weight: 700; text-align: center;"><i class="fab fa-google-play" style="margin-right: 5px;"></i> Install Free App</a>
                </div>
            </aside>
            
            <!-- Main Content Area -->
            <div class="silo-content">
                <!-- Header Banner -->
                <div style="background: var(--white); padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #eee; margin-bottom: 30px;">
                    <span class="badge" style="background-color: var(--accent-gold); color: var(--primary-color); font-weight: 700; font-size: 0.75rem; padding: 4px 10px; border-radius: 4px; text-transform: uppercase;">UPSC Official Mapped</span>
                    <h1 style="color: var(--primary-color); font-size: 2.2rem; font-weight: 800; line-height: 1.2; margin-top: 10px; margin-bottom: 15px;">{{ $siloData['h1'] }}</h1>
                    <p class="lead" style="font-size: 1.05rem; color: #4a5568; line-height: 1.7; margin-bottom: 0;">
                        Analyze every minute details of the UPSC NDA syllabus for Mathematics and GAT. Review topic distributions, marking weights, and sectional cutoff guidelines.
                    </p>
                </div>

                <!-- Part 1: NDA Written Exam Pattern -->
                <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.5rem; margin-top: 35px; margin-bottom: 15px;">NDA Exam Pattern & Marking Scheme</h2>
                <p>The UPSC NDA written exam consists of two papers. Both papers feature multiple-choice questions (MCQs) and are conducted on the same day in offline mode. Candidates must clear the individual sectional cutoff (typically 25%) in both papers to be eligible for SSB evaluation.</p>
                
                <div style="overflow-x: auto; -webkit-overflow-scrolling: touch; margin: 20px 0; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
                    <table class="pattern-table" style="margin: 0; border: none; box-shadow: none; min-width: 560px;">
                        <thead>
                            <tr>
                                <th>Parameter</th>
                                <th>Paper 1: Mathematics</th>
                                <th>Paper 2: General Ability Test (GAT)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Total Questions</strong></td>
                                <td>120 Questions</td>
                                <td>150 Questions</td>
                            </tr>
                            <tr>
                                <td><strong>Maximum Marks</strong></td>
                                <td>300 Marks</td>
                                <td>600 Marks</td>
                            </tr>
                            <tr>
                                <td><strong>Correct Answer Weight</strong></td>
                                <td>+2.5 Marks</td>
                                <td>+4.0 Marks</td>
                            </tr>
                            <tr>
                                <td><strong>Negative Marking (1/3rd)</strong></td>
                                <td>-0.83 Marks</td>
                                <td>-1.33 Marks</td>
                            </tr>
                            <tr>
                                <td><strong>Duration</strong></td>
                                <td>2.5 Hours (150 Mins)</td>
                                <td>2.5 Hours (150 Mins)</td>
                            </tr>
                            <tr>
                                <td><strong>Sectional Cutoff</strong></td>
                                <td>25% (75 Marks)</td>
                                <td>25% (150 Marks)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Part 2: Detailed Syllabus Breakdown -->
                <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.5rem; margin-top: 40px; margin-bottom: 15px; border-top: 1px solid #e2e8f0; padding-top: 30px;">Detailed Topic-wise NDA Syllabus</h2>
                <p style="margin-bottom: 25px;">Select a subject tab below to explore the minute, official UPSC syllabus guidelines. All subtopics listed here are fully covered in SenaPrep's study material modules and practice quizzes.</p>

                <!-- Subject Tabs -->
                <div class="subject-tabs">
                    <button class="tab-btn active" onclick="switchSyllabusSubject('maths')" id="sys-tab-maths">Mathematics (Paper 1)</button>
                    <button class="tab-btn" onclick="switchSyllabusSubject('english')" id="sys-tab-english">GAT English (Paper 2)</button>
                    <button class="tab-btn" onclick="switchSyllabusSubject('gk-science')" id="sys-tab-gk-science">GAT Science (Paper 2)</button>
                    <button class="tab-btn" onclick="switchSyllabusSubject('gk-social')" id="sys-tab-gk-social">GAT GK & Social Science</button>
                </div>

                <!-- Mathematics Content -->
                <div class="syllabus-subject-content active" id="sys-content-maths" style="display: block;">
                    <div class="syllabus-box">
                        <h3>1. Algebra</h3>
                        <ul>
                            <li><strong>Sets & Operations:</strong> Venn diagrams, set operations (union, intersection, difference), De Morgan laws, Cartesian product, relation, equivalence relations.</li>
                            <li><strong>Real & Complex Numbers:</strong> Representation of real numbers on a line. Complex numbers—basic properties, modulus, argument, polar form, cube roots of unity.</li>
                            <li><strong>Sequences & Series:</strong> Binary system of numbers (decimal to binary conversion & vice versa). Arithmetic Progression (AP), Geometric Progression (GP), and Harmonic Progression (HP).</li>
                            <li><strong>Quadratic Equations & Inequalities:</strong> Solutions of quadratic equations with real coefficients, relations between roots and coefficients. Graphical solution of linear inequations in two variables.</li>
                            <li><strong>Permutations, Combinations & Theorem:</strong> Permutations and Combinations. Binomial theorem and its applications. Logarithms and their algebraic properties.</li>
                        </ul>
                    </div>

                    <div class="syllabus-box">
                        <h3>2. Matrices and Determinants</h3>
                        <ul>
                            <li><strong>Matrix Types & Operations:</strong> Transpose, symmetric and skew-symmetric matrices, orthogonal matrices. Addition, scalar multiplication, and multiplication of matrices.</li>
                            <li><strong>Determinants & Inverses:</strong> Determinants of a square matrix, properties of determinants. Adjoint and inverse of a square matrix.</li>
                            <li><strong>Linear Equation Systems:</strong> Solving linear equations in 2 or 3 variables using Cramer's Rule and Matrix Inverse Method.</li>
                        </ul>
                    </div>

                    <div class="syllabus-box">
                        <h3>3. Trigonometry</h3>
                        <ul>
                            <li><strong>Trigonometric Ratios & Identities:</strong> Radian and degree measurements. Trigonometric functions, standard identities, sum and difference formulas.</li>
                            <li><strong>Multiple Angles & Inverse functions:</strong> Multiple and sub-multiple angle values. Inverse trigonometric functions (domain, range, principal value branch).</li>
                            <li><strong>Applications:</strong> Heights and distances, properties of triangles (sine formula, cosine formula, area of triangles).</li>
                        </ul>
                    </div>

                    <div class="syllabus-box">
                        <h3>4. Analytical Geometry (2D and 3D)</h3>
                        <ul>
                            <li><strong>2D Coordinate Geometry:</strong> Distance formula, section formula, midpoint. Equations of a straight line in intercept, slope-intercept, normal, and parametric forms. Angle between two lines. Distance of a point from a line.</li>
                            <li><strong>Conic Sections:</strong> Circles in standard and general form. Standard equations of Parabola, Ellipse, and Hyperbola, including eccentricity, directrix, and latus rectum.</li>
                            <li><strong>3D Geometry:</strong> Coordinate axes in 3D space, distance between two points. Direction cosines and direction ratios. Equation of a plane and a straight line in vector and Cartesian forms. Angle between two planes and lines. Sphere equations.</li>
                        </ul>
                    </div>

                    <div class="syllabus-box">
                        <h3>5. Differential Calculus</h3>
                        <ul>
                            <li><strong>Functions:</strong> Real-valued functions, domain, range, graphs. Composite functions, one-to-one, onto, and inverse functions.</li>
                            <li><strong>Limits, Continuity & Derivatives:</strong> Standard limits, continuity, algebraic operations on continuous functions. Derivative of a function, geometrical and physical interpretations. Derivatives of sum, product, quotient, composite functions (Chain Rule).</li>
                            <li><strong>Applications:</strong> Second-order derivatives. Increasing and decreasing functions. Maxima and minima of single variable functions.</li>
                        </ul>
                    </div>

                    <div class="syllabus-box">
                        <h3>6. Integral Calculus & Differential Equations</h3>
                        <ul>
                            <li><strong>Integration:</strong> Integration as the inverse of differentiation. Integration by parts, substitution, and partial fractions. Standard integrals. Definite integrals and area under simple curves.</li>
                            <li><strong>Differential Equations:</strong> Definition of order and degree. Formation of differential equations. Solution of first-order, first-degree differential equations (variable separable, homogeneous, and linear forms).</li>
                        </ul>
                    </div>

                    <div class="syllabus-box">
                        <h3>7. Vector Algebra</h3>
                        <ul>
                            <li><strong>Vector Operations:</strong> Vectors in 2D and 3D space, magnitude and direction. Unit and null vectors. Addition, scalar multiplication.</li>
                            <li><strong>Dot & Cross Products:</strong> Scalar (dot) product and vector (cross) product of two vectors. Applications in geometry, work done, and moment of a force.</li>
                        </ul>
                    </div>

                    <div class="syllabus-box">
                        <h3>8. Statistics and Probability</h3>
                        <ul>
                            <li><strong>Statistics:</strong> Graphical representation of data (Histogram, Pie Chart, frequency polygon). Measures of central tendency (Mean, Median, Mode). Variance and standard deviation. Correlation and regression lines.</li>
                            <li><strong>Probability:</strong> Sample space, mutually exclusive and exhaustive events. Probability theorems (union, intersection). Conditional probability, Bayes' Theorem. Random variables, binomial distributions.</li>
                        </ul>
                    </div>
                </div>

                <!-- English Content -->
                <div class="syllabus-subject-content" id="sys-content-english" style="display: none;">
                    <div class="syllabus-box">
                        <h3>NDA GAT English Syllabus (200 Marks)</h3>
                        <p>The English syllabus tests grammar proficiency, vocabulary depth, and reading comprehension. It consists of 50 questions worth 4 marks each.</p>
                        <ul>
                            <li><strong>Grammar & Usage:</strong> Subject-Verb agreement, parts of speech (nouns, pronouns, adjectives, adverbs), tenses, voice (active/passive), narration (direct/indirect speech), preposition usage, and articles.</li>
                            <li><strong>Spotting Errors:</strong> Finding grammatical inconsistencies in sentences.</li>
                            <li><strong>Vocabulary:</strong> Synonyms, Antonyms, Idioms and Phrases, word meanings, and contextual vocabulary.</li>
                            <li><strong>Comprehension:</strong> Passage reading, summarizing, and answer retrieval.</li>
                            <li><strong>Sentence Structuring:</strong> Ordering of words in a sentence, sentence improvement, and cloze tests.</li>
                        </ul>
                    </div>
                </div>

                <!-- GAT Science Content -->
                <div class="syllabus-subject-content" id="sys-content-gk-science" style="display: none;">
                    <div class="sub-tabs">
                        <button class="sub-tab-btn active" onclick="switchGatScience('physics')" id="science-tab-physics">Physics (100 Marks)</button>
                        <button class="sub-tab-btn" onclick="switchGatScience('chemistry')" id="science-tab-chemistry">Chemistry (60 Marks)</button>
                        <button class="sub-tab-btn" onclick="switchGatScience('biology')" id="science-tab-biology">General Biology (40 Marks)</button>
                    </div>

                    <!-- Physics -->
                    <div class="science-sub-content" id="science-sub-physics" style="display: block;">
                        <div class="syllabus-box">
                            <h3>NDA Physics Syllabus</h3>
                            <ul>
                                <li><strong>Properties of Matter:</strong> Mass, weight, volume, density, specific gravity. Archimedes Principle, floatation, barometer, atmospheric pressure.</li>
                                <li><strong>Mechanics:</strong> Velocity, acceleration, Newton's Laws of Motion. Force, momentum, work, power, energy. Gravitation, center of gravity, equilibrium. Simple pendulum, pulleys, levers.</li>
                                <li><strong>Heat & Sound:</strong> Transfer of heat (conduction, convection, radiation). Temperature measurement, latent heat, changes of state. Sound waves and their properties, musical instruments.</li>
                                <li><strong>Optics:</strong> Rectilinear propagation of light. Reflection and refraction. Spherical mirrors, lenses, optical instruments (periscopes, microscopes, telescopes), human eye.</li>
                                <li><strong>Electricity & Magnetism:</strong> Static and current electricity, Ohm's law, electrical power. Magnets (natural and artificial), magnetic field, compass, heating and magnetic effects of current.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Chemistry -->
                    <div class="science-sub-content" id="science-sub-chemistry" style="display: none;">
                        <div class="syllabus-box">
                            <h3>NDA Chemistry Syllabus</h3>
                            <ul>
                                <li><strong>Basic Concepts:</strong> Physical and chemical changes. Elements, mixtures, compounds. Chemical formulas, symbols, and simple equations. Laws of chemical combination.</li>
                                <li><strong>Gases & Water:</strong> Properties of air and water. Preparation and properties of Hydrogen, Oxygen, Nitrogen, Carbon Dioxide. Oxidation and reduction.</li>
                                <li><strong>Acids, Bases & Salts:</strong> pH scale, neutralization, properties of common acids and bases. Forms of carbon (graphite, diamond, coal).</li>
                                <li><strong>Industrial Chemistry:</strong> Chemical compositions of Soap, Glass, Ink, Paper, Cement, Paint, Matches, and Gunpowder.</li>
                                <li><strong>Atomic Theory:</strong> Structure of an atom, atomic equivalent weight, molecular weights, valency.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Biology -->
                    <div class="science-sub-content" id="science-sub-biology" style="display: none;">
                        <div class="syllabus-box">
                            <h3>NDA Biology Syllabus</h3>
                            <ul>
                                <li><strong>Cell Biology:</strong> Cell structure, protoplasm, tissues. Differences between plant and animal cells. Cell functions.</li>
                                <li><strong>Human Anatomy & Physiology:</strong> Vital organs (Heart, lungs, brain, digestive system). Growth, reproduction, and nervous system functions.</li>
                                <li><strong>Health & Disease:</strong> Common epidemic diseases, pathogens, prevention. Nutrition, balanced diet, vitamins and deficiency diseases.</li>
                                <li><strong>Ecology & Space:</strong> Solar system, eclipses. Famous scientists and their achievements.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- GK & Social Science Content -->
                <div class="syllabus-subject-content" id="sys-content-gk-social" style="display: none;">
                    <div class="sub-tabs">
                        <button class="sub-tab-btn active" onclick="switchGatSocial('history')" id="social-tab-history">History & Culture (80 Marks)</button>
                        <button class="sub-tab-btn" onclick="switchGatSocial('geography')" id="social-tab-geography">Geography (80 Marks)</button>
                        <button class="sub-tab-btn" onclick="switchGatSocial('current')" id="social-tab-current">Current Events (40 Marks)</button>
                    </div>

                    <!-- History -->
                    <div class="social-sub-content" id="social-sub-history" style="display: block;">
                        <div class="syllabus-box">
                            <h3>NDA History Syllabus</h3>
                            <ul>
                                <li><strong>Indian History:</strong> Ancient, medieval, and modern Indian history, civilization, culture.</li>
                                <li><strong>Freedom Struggle:</strong> Revolt of 1857, Indian National Congress (1885), partition of Bengal, Gandhian movements (Non-Cooperation, Civil Disobedience, Quit India).</li>
                                <li><strong>Polity & Constitution:</strong> Indian constitution preamble, structure, Panchayati Raj, administration, community development.</li>
                                <li><strong>World History:</strong> Renaissance, explorations. American War of Independence, French Revolution, Russian Revolution, Industrial Revolution. United Nations, Panchsheel, democracy, and socialism.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Geography -->
                    <div class="social-sub-content" id="social-sub-geography" style="display: none;">
                        <div class="syllabus-box">
                            <h3>NDA Geography Syllabus</h3>
                            <ul>
                                <li><strong>Physical Geography:</strong> Earth shape, size, movements, latitudes, longitudes, time zones. Weathering, rock classifications, earthquakes, volcanoes. Atmospheric composition, pressure, winds, cyclones, cyclones. Ocean currents and tides.</li>
                                <li><strong>Indian Geography:</strong> Climate, natural vegetation, river basins (Himalayan vs Peninsular). Mineral and power resources. Soils, crops, agricultural zones. Sea ports, transport routes, and import/export trades.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Current Events -->
                    <div class="social-sub-content" id="social-sub-current" style="display: none;">
                        <div class="syllabus-box">
                            <h3>NDA Current Events Syllabus</h3>
                            <ul>
                                <li><strong>National & International Events:</strong> Important military and strategic news of recent years. Bilateral defense exercises. National achievements.</li>
                                <li><strong>Personalities & Sports:</strong> Prominent personalities, sports tournaments (Olympics, ICC, etc.), civilian and military awards, cultural milestones.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Part 3: Interactive Practice Syllabus Maps -->
                <h2 style="color: var(--primary-color); font-weight: 800; font-size: 1.5rem; margin-top: 40px; margin-bottom: 15px; border-top: 1px solid #e2e8f0; padding-top: 30px;">Practice Syllabus Chapter-by-Chapter</h2>
                <p>Ensure you are thoroughly prepared for every topic in the UPSC syllabus. Click on any of the chapters below from SenaPrep's interactive database to test your knowledge with free live questions.</p>

                <!-- Subject Tabs for dynamic DB links -->
                <div class="subject-tabs">
                    @foreach($courses as $index => $course)
                        <button class="tab-btn {{ $index === 0 ? 'active' : '' }}" onclick="switchDbSyllabusSubject({{ $course->id }})" id="db-tab-btn-{{ $course->id }}">
                            {{ $course->name }}
                        </button>
                    @endforeach
                </div>

                <!-- Dynamic DB links content -->
                @foreach($courses as $index => $course)
                    <div class="db-syllabus-content {{ $index === 0 ? 'active' : '' }}" id="db-subject-{{ $course->id }}" style="display: {{ $index === 0 ? 'block' : 'none' }};">
                        @if(isset($chapters[$course->id]) && count($chapters[$course->id]) > 0)
                            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
                                @foreach($chapters[$course->id] as $chapter)
                                    <div style="background: var(--white); border: 1px solid #edf2f7; border-radius: 8px; padding: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.01);">
                                        <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--primary-color); margin-bottom: 10px;">{{ $chapter->name }}</h4>
                                        <div style="display: flex; flex-direction: column; gap: 6px;">
                                            @if(isset($topics[$chapter->id]) && count($topics[$chapter->id]) > 0)
                                                @foreach($topics[$chapter->id]->take(3) as $topic)
                                                    <a href="{{ route('qbank.topic', $topic->id) }}" style="font-size: 0.85rem; color: #4a5568; text-decoration: none; display: flex; align-items: center; gap: 5px;">
                                                        <i class="fas fa-play" style="font-size: 0.65rem; color: var(--accent-gold);"></i> {{ $topic->topic }}
                                                    </a>
                                                @endforeach
                                                @if(count($topics[$chapter->id]) > 3)
                                                    <span style="font-size: 0.8rem; color: var(--text-secondary); font-style: italic;">+ {{ count($topics[$chapter->id]) - 3 }} more topics</span>
                                                @endif
                                            @else
                                                <span style="font-size: 0.8rem; color: var(--text-secondary); font-style: italic;">No interactive topics yet</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p style="color: var(--text-secondary); font-style: italic;">No database records available for this subject.</p>
                        @endif
                    </div>
                @endforeach

                <!-- FAQ Section -->
                @if(!empty($siloData['faqs']))
                    <div class="faq-section" style="margin-top: 50px; border-top: 1px solid #eee; padding-top: 35px; background: var(--white); padding: 40px; border-radius: 8px; border: 1px solid #eee; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                        <h2 style="margin-bottom: 25px; color: var(--primary-color); font-weight: 800; border: none; padding-bottom: 0;">Frequently Asked Questions</h2>
                        @foreach($siloData['faqs'] as $faq)
                            <div class="faq-card" style="background: var(--bg-light); padding: 20px; border-radius: 6px; margin-bottom: 15px; border-left: 4px solid var(--accent-gold);">
                                <h4 style="margin-bottom: 8px; color: var(--primary-color); font-weight: 700; font-size: 1.05rem;">{{ $faq['question'] }}</h4>
                                <p style="margin-bottom: 0; color: #4a5568; line-height: 1.6;">{{ $faq['answer'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
                
                <!-- Bottom CTA -->
                <div class="cta-banner" style="background: linear-gradient(135deg, var(--primary-color) 0%, #1a365d 100%); color: var(--white); padding: 40px; border-radius: 8px; text-align: center; margin-top: 50px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
                    <h2 style="color: var(--accent-gold); margin-bottom: 12px; font-size: 1.8rem; font-weight: 800; border: none; padding-bottom: 0;">Accelerate Your NDA written prep</h2>
                    <p style="margin-bottom: 25px; color: #cbd5e0; font-size: 1rem; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">Get access to subject-wise structured practice sets, dynamic mock tests, and a daily leaderboard right on your phone.</p>
                    <a href="https://play.google.com/store/apps/details?id=com.senaprep" target="_blank" rel="noopener noreferrer" class="btn btn-accent btn-lg" style="padding: 12px 30px; font-weight: 700;"><i class="fab fa-google-play" style="margin-right: 8px;"></i> Download SenaPrep Android App</a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Tab switching for primary subject syllabus (Maths, English, Science, GK)
    function switchSyllabusSubject(subId) {
        document.querySelectorAll('#sys-content-maths, #sys-content-english, #sys-content-gk-science, #sys-content-gk-social').forEach(content => {
            content.style.display = 'none';
        });
        document.querySelectorAll('#sys-tab-maths, #sys-tab-english, #sys-tab-gk-science, #sys-tab-gk-social').forEach(tab => {
            tab.classList.remove('active');
        });

        const activeContent = document.getElementById('sys-content-' + subId);
        if (activeContent) activeContent.style.display = 'block';

        const activeTab = document.getElementById('sys-tab-' + subId);
        if (activeTab) activeTab.classList.add('active');
    }

    // Tab switching for inner GAT Science tabs
    function switchGatScience(sciSubId) {
        document.querySelectorAll('#science-sub-physics, #science-sub-chemistry, #science-sub-biology').forEach(content => {
            content.style.display = 'none';
        });
        document.querySelectorAll('#science-tab-physics, #science-tab-chemistry, #science-tab-biology').forEach(tab => {
            tab.classList.remove('active');
        });

        const activeContent = document.getElementById('science-sub-' + sciSubId);
        if (activeContent) activeContent.style.display = 'block';

        const activeTab = document.getElementById('science-tab-' + sciSubId);
        if (activeTab) activeTab.classList.add('active');
    }

    // Tab switching for inner GAT GK/Social tabs
    function switchGatSocial(socSubId) {
        document.querySelectorAll('#science-sub-physics, #science-sub-chemistry, #science-sub-biology').forEach(content => {
            content.style.display = 'none';
        });
        document.querySelectorAll('#social-sub-history, #social-sub-geography, #social-sub-current').forEach(content => {
            content.style.display = 'none';
        });
        document.querySelectorAll('#social-tab-history, #social-tab-geography, #social-tab-current').forEach(tab => {
            tab.classList.remove('active');
        });

        const activeContent = document.getElementById('social-sub-' + socSubId);
        if (activeContent) activeContent.style.display = 'block';

        const activeTab = document.getElementById('social-tab-' + socSubId);
        if (activeTab) activeTab.classList.add('active');
    }

    // Tab switching for interactive DB syllabus links
    function switchDbSyllabusSubject(courseId) {
        document.querySelectorAll('.db-syllabus-content').forEach(content => {
            content.style.display = 'none';
        });
        document.querySelectorAll('[id^="db-tab-btn-"]').forEach(tab => {
            tab.classList.remove('active');
        });

        const activeContent = document.getElementById('db-subject-' + courseId);
        if (activeContent) activeContent.style.display = 'block';

        const activeTab = document.getElementById('db-tab-btn-' + courseId);
        if (activeTab) activeTab.classList.add('active');
    }
</script>
@endsection
