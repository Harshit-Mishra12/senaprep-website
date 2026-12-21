<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SiloController extends Controller
{
    /**
     * Display the landing/category page for a content silo.
     */
    public function showSiloLanding($silo)
    {
        $silosConfig = require config_path('nda_silos.php');

        if (!array_key_exists($silo, $silosConfig['silos'])) {
            abort(404);
        }

        $siloData = $silosConfig['silos'][$silo];
        $siloData['slug'] = $silo;

        // Load all silos for sidebar/directory navigation
        $allSilos = $silosConfig['silos'];

        // Query database content for dynamic syllabus and question bank links
        $courses = collect();
        $chapters = collect();
        $topics = collect();
        $siloChapters = collect();
        $siloTopics = collect();

        try {
            $courses = DB::connection('senaprep_backend')
                ->table('courses')
                ->where('status', '1')
                ->get();

            $chapters = DB::connection('senaprep_backend')
                ->table('chapters')
                ->where('is_live', 1)
                // Exclude Chemistry chapter (id=4) from General Science — it has its own dedicated course (id=5)
                ->whereNotIn('id', [4])
                ->orderBy('sort_order', 'asc')
                ->get()
                ->groupBy('course_id');

            $topics = DB::connection('senaprep_backend')
                ->table('topic_materials')
                ->where('is_live', 1)
                ->where('status', '1')
                ->orderBy('id', 'asc')
                ->get()
                ->groupBy('batch_id'); // batch_id is chapter_id

            $allChaptersList = DB::connection('senaprep_backend')
                ->table('chapters')
                ->where('is_live', 1)
                ->whereNotIn('id', [4])
                ->orderBy('sort_order', 'asc')
                ->get();

            $siloLower = strtolower($silo);

            if ($siloLower === 'nda-maths') {
                $siloChapters = $allChaptersList->where('course_id', 1);
            } elseif ($siloLower === 'nda-english') {
                $siloChapters = $allChaptersList->where('course_id', 2);
            } elseif ($siloLower === 'nda-physics') {
                $siloChapters = $allChaptersList->where('course_id', 4);
            } elseif ($siloLower === 'nda-chemistry') {
                $siloChapters = $allChaptersList->where('course_id', 5);
            } elseif ($siloLower === 'nda-biology') {
                $siloChapters = $allChaptersList->where('course_id', 3);
            } elseif ($siloLower === 'nda-history') {
                $siloChapters = $allChaptersList->whereIn('id', [27]);
            } elseif ($siloLower === 'nda-geography') {
                $siloChapters = $allChaptersList->whereIn('id', [28]);
            } elseif ($siloLower === 'nda-polity') {
                $siloChapters = $allChaptersList->whereIn('id', [29]);
            } elseif ($siloLower === 'nda-economy') {
                $siloChapters = $allChaptersList->whereIn('id', [30]);
            } elseif ($siloLower === 'nda-current-affairs') {
                $siloChapters = $allChaptersList->whereIn('id', [40, 41, 42, 43]);
            } elseif ($siloLower === 'nda-gat') {
                $siloChapters = $allChaptersList->whereIn('course_id', [2, 3, 4, 5, 6]);
            } else {
                $siloChapters = $allChaptersList;
            }

            $siloTopics = $topics;
        } catch (\Exception $e) {
            // Fail-safe if DB is offline or not configured
        }

        $viewName = 'silo.' . str_replace('-', '_', $silo);
        if (view()->exists($viewName)) {
            return view($viewName, compact('siloData', 'allSilos', 'courses', 'chapters', 'topics', 'siloChapters', 'siloTopics'));
        }

        return view('silo.landing', compact('siloData', 'allSilos', 'courses', 'chapters', 'topics', 'siloChapters', 'siloTopics'));
    }

    /**
     * Display a specific pillar or supporting article inside a silo.
     */
    public function showSiloArticle($silo, $slug)
    {
        $silosConfig = require config_path('nda_silos.php');

        if (!array_key_exists($silo, $silosConfig['silos'])) {
            abort(404);
        }

        $siloData = $silosConfig['silos'][$silo];
        $siloData['slug'] = $silo;
        $article = null;
        $isPillar = false;

        if (array_key_exists($slug, $siloData['pillars'])) {
            $article = $siloData['pillars'][$slug];
            $isPillar = true;
        } elseif (array_key_exists($slug, $siloData['supporting'])) {
            $article = $siloData['supporting'][$slug];
        }

        if (!$article) {
            abort(404);
        }

        // Add slug and silo fields
        $article['slug'] = $slug;
        $article['silo'] = $silo;

        // Fetch live practice questions from database as a fail-safe
        $questions = $this->getLiveQuestionsForArticle($silo, $slug);

        // Dynamically generate the full article HTML structure if not manually defined
        if (!isset($article['content_html'])) {
            $article['content_html'] = $this->generateArticleContentHtml($silo, $slug, $article, $questions);
        }

        $allSilos = $silosConfig['silos'];

        return view('silo.article', compact('article', 'siloData', 'questions', 'allSilos'));
    }

    /**
     * Fetch relevant live questions from the database for the dynamic practice section.
     */
    protected function getLiveQuestionsForArticle($silo, $slug)
    {
        $questions = [];
        $slugLower = strtolower($slug);
        $siloLower = strtolower($silo);

        try {
            $query = DB::connection('senaprep_backend')
                ->table('questions as q')
                ->join('bulk_questions as bq', 'q.question_id', '=', 'bq.id')
                ->where('bq.is_live', 1)
                ->whereNull('bq.deleted_at')
                ->select('bq.id', 'bq.question', 'bq.option1', 'bq.option2', 'bq.option3', 'bq.option4', 'bq.right_option', 'bq.explaination');

            // Apply filters based on Silo or Slug topic
            if ($siloLower === 'nda-maths' || Str::contains($slugLower, 'math') || Str::contains($slugLower, 'trigonometry') || Str::contains($slugLower, 'calculus') || Str::contains($slugLower, 'algebra') || Str::contains($slugLower, 'probability') || Str::contains($slugLower, 'statistics') || Str::contains($slugLower, 'geometry') || Str::contains($slugLower, 'matrices') || Str::contains($slugLower, 'determinant') || Str::contains($slugLower, 'vector')) {
                if (Str::contains($slugLower, 'trigonometry')) {
                    $query->where('q.chapter_id', 59); // Trigonometry chapter
                } elseif (Str::contains($slugLower, 'calculus') || Str::contains($slugLower, 'derivative') || Str::contains($slugLower, 'limit') || Str::contains($slugLower, 'integral')) {
                    $query->whereIn('q.chapter_id', [61, 62]); // Calculus / Integral
                } elseif (Str::contains($slugLower, 'algebra')) {
                    $query->where('q.chapter_id', 57); // Algebra
                } elseif (Str::contains($slugLower, 'matrices') || Str::contains($slugLower, 'determinant')) {
                    $query->where('q.chapter_id', 58); // Matrices
                } elseif (Str::contains($slugLower, 'probability') || Str::contains($slugLower, 'statistics')) {
                    $query->where('q.chapter_id', 64); // Probability & Stats
                } elseif (Str::contains($slugLower, 'geometry') || Str::contains($slugLower, 'vector')) {
                    $query->whereIn('q.chapter_id', [60, 63]); // Geometry / Vectors
                } else {
                    $query->whereIn('q.chapter_id', [57, 58, 59, 60, 61, 62, 63, 64]); // General Maths
                }
            } elseif ($siloLower === 'nda-english' || Str::contains($slugLower, 'english') || Str::contains($slugLower, 'spotting') || Str::contains($slugLower, 'vocab') || Str::contains($slugLower, 'grammar') || Str::contains($slugLower, 'synonym') || Str::contains($slugLower, 'antonym') || Str::contains($slugLower, 'idiom') || Str::contains($slugLower, 'comprehension')) {
                if (Str::contains($slugLower, 'vocab') || Str::contains($slugLower, 'synonym') || Str::contains($slugLower, 'antonym') || Str::contains($slugLower, 'idiom')) {
                    $query->where('q.chapter_id', 23); // Vocabulary
                } elseif (Str::contains($slugLower, 'comprehension')) {
                    $query->where('q.chapter_id', 24); // Reading Comprehension
                } else {
                    $query->where('q.chapter_id', 22); // Grammar & Usage / Spotting Errors
                }
            } elseif ($siloLower === 'nda-physics' || Str::contains($slugLower, 'physics') || Str::contains($slugLower, 'optics') || Str::contains($slugLower, 'mechanics') || Str::contains($slugLower, 'electricity') || Str::contains($slugLower, 'magnetism') || Str::contains($slugLower, 'heat') || Str::contains($slugLower, 'wave') || Str::contains($slugLower, 'matter')) {
                if (Str::contains($slugLower, 'optics')) {
                    $query->where('q.chapter_id', 10); // Optics
                } elseif (Str::contains($slugLower, 'mechanics')) {
                    $query->where('q.chapter_id', 6); // Mechanics
                } elseif (Str::contains($slugLower, 'electricity') || Str::contains($slugLower, 'magnetism')) {
                    $query->where('q.chapter_id', 11); // Electricity and Magnetism
                } elseif (Str::contains($slugLower, 'heat')) {
                    $query->where('q.chapter_id', 9); // Heat
                } else {
                    $query->whereIn('q.chapter_id', [6, 7, 8, 9, 10, 11, 12]); // Physics chapters
                }
            } elseif ($siloLower === 'nda-chemistry' || Str::contains($slugLower, 'chemistry') || Str::contains($slugLower, 'acid') || Str::contains($slugLower, 'base') || Str::contains($slugLower, 'salt') || Str::contains($slugLower, 'gas') || Str::contains($slugLower, 'atomic') || Str::contains($slugLower, 'carbon') || Str::contains($slugLower, 'reaction') || Str::contains($slugLower, 'metal') || Str::contains($slugLower, 'alloy')) {
                if (Str::contains($slugLower, 'acid') || Str::contains($slugLower, 'base') || Str::contains($slugLower, 'salt')) {
                    $query->where('q.chapter_id', 17); // Acids, Bases, Salts
                } elseif (Str::contains($slugLower, 'atomic') || Str::contains($slugLower, 'law')) {
                    $query->where('q.chapter_id', 14); // Atomic Structure
                } elseif (Str::contains($slugLower, 'reaction') || Str::contains($slugLower, 'equation')) {
                    $query->where('q.chapter_id', 15); // Chemical Reactions
                } elseif (Str::contains($slugLower, 'gas')) {
                    $query->where('q.chapter_id', 16); // Gases
                } else {
                    $query->whereIn('q.chapter_id', [13, 14, 15, 16, 17, 18, 19, 20, 21]); // Chemistry chapters
                }
            } elseif ($siloLower === 'nda-biology' || Str::contains($slugLower, 'biology') || Str::contains($slugLower, 'cell') || Str::contains($slugLower, 'disease') || Str::contains($slugLower, 'vitamin') || Str::contains($slugLower, 'health') || Str::contains($slugLower, 'anatomy') || Str::contains($slugLower, 'physiology') || Str::contains($slugLower, 'plant') || Str::contains($slugLower, 'animal')) {
                $query->whereIn('q.chapter_id', [44, 45]); // Life Sciences / Diseases & Health
            } elseif ($siloLower === 'nda-history' || Str::contains($slugLower, 'history') || Str::contains($slugLower, 'freedom') || Str::contains($slugLower, 'revolt') || Str::contains($slugLower, 'gandhi') || Str::contains($slugLower, 'viceroy') || Str::contains($slugLower, 'mutiny')) {
                $query->where('q.chapter_id', 27); // History
            } elseif ($siloLower === 'nda-geography' || Str::contains($slugLower, 'geography') || Str::contains($slugLower, 'river') || Str::contains($slugLower, 'mountain') || Str::contains($slugLower, 'soil') || Str::contains($slugLower, 'earth') || Str::contains($slugLower, 'climate') || Str::contains($slugLower, 'rock') || Str::contains($slugLower, 'atmosphere')) {
                $query->where('q.chapter_id', 28); // Geography
            } elseif ($siloLower === 'nda-polity' || Str::contains($slugLower, 'polity') || Str::contains($slugLower, 'constitution') || Str::contains($slugLower, 'parliament') || Str::contains($slugLower, 'article') || Str::contains($slugLower, 'law')) {
                $query->where('q.chapter_id', 29); // Polity
            } elseif ($siloLower === 'nda-economy' || Str::contains($slugLower, 'economy') || Str::contains($slugLower, 'economic') || Str::contains($slugLower, 'budget') || Str::contains($slugLower, 'gdp')) {
                $query->where('q.chapter_id', 30); // Economy
            } elseif ($siloLower === 'nda-current-affairs' || Str::contains($slugLower, 'current') || Str::contains($slugLower, 'affairs') || Str::contains($slugLower, 'military') || Str::contains($slugLower, 'exercise') || Str::contains($slugLower, 'defence') || Str::contains($slugLower, 'deal') || Str::contains($slugLower, 'acquisition') || Str::contains($slugLower, 'news')) {
                $query->where('q.chapter_id', 40); // Current Affairs
            } else {
                $query->whereIn('q.chapter_id', [27, 28, 29, 31, 40]); // GK chapters
            }

            $questions = $query->orderBy('q.sort_order', 'asc')
                ->limit(5)
                ->get();

            // Course-level fallback if chapter is empty
            if (count($questions) === 0) {
                $courseId = 1;
                if ($siloLower === 'nda-english' || Str::contains($slugLower, 'english') || Str::contains($slugLower, 'vocab') || Str::contains($slugLower, 'grammar')) {
                    $courseId = 2;
                } elseif ($siloLower === 'nda-physics' || Str::contains($slugLower, 'physics')) {
                    $courseId = 4;
                } elseif ($siloLower === 'nda-chemistry' || Str::contains($slugLower, 'chemistry')) {
                    $courseId = 5;
                } elseif ($siloLower === 'nda-biology' || Str::contains($slugLower, 'biology') || Str::contains($slugLower, 'cell') || Str::contains($slugLower, 'disease') || Str::contains($slugLower, 'vitamin')) {
                    $courseId = 3;
                } elseif ($siloLower === 'nda-history' || Str::contains($slugLower, 'history') || $siloLower === 'nda-geography' || Str::contains($slugLower, 'geography') || Str::contains($slugLower, 'polity') || Str::contains($slugLower, 'current-affairs')) {
                    $courseId = 6;
                }

                $questions = DB::connection('senaprep_backend')
                    ->table('questions as q')
                    ->join('bulk_questions as bq', 'q.question_id', '=', 'bq.id')
                    ->join('chapters as c', 'q.chapter_id', '=', 'c.id')
                    ->where('c.course_id', $courseId)
                    ->where('bq.is_live', 1)
                    ->whereNull('bq.deleted_at')
                    ->select('bq.id', 'bq.question', 'bq.option1', 'bq.option2', 'bq.option3', 'bq.option4', 'bq.right_option', 'bq.explaination')
                    ->orderBy('q.sort_order', 'asc')
                    ->limit(5)
                    ->get();
            }

            // Absolute fallback to chapter 59 (Trigonometry) which is always populated
            if (count($questions) === 0) {
                $questions = DB::connection('senaprep_backend')
                    ->table('questions as q')
                    ->join('bulk_questions as bq', 'q.question_id', '=', 'bq.id')
                    ->where('q.chapter_id', 59)
                    ->where('bq.is_live', 1)
                    ->whereNull('bq.deleted_at')
                    ->select('bq.id', 'bq.question', 'bq.option1', 'bq.option2', 'bq.option3', 'bq.option4', 'bq.right_option', 'bq.explaination')
                    ->orderBy('q.sort_order', 'asc')
                    ->limit(5)
                    ->get();
            }

        } catch (\Exception $e) {
            $questions = [];
        }

        return $questions;
    }

    /**
     * Generate structured, high-value, E-E-A-T friendly body content HTML dynamically.
     */
    protected function generateArticleContentHtml($silo, $slug, $article, $questions)
    {
        $primaryKeyword = $article['keywords'];
        $title = $article['title'];
        $slugLower = strtolower($slug);

        $html = '<p class="lead" style="font-size: 1.15rem; color: #4a5568; line-height: 1.8; margin-bottom: 25px;">';
        $html .= 'Cracking the UPSC National Defence Academy (NDA) written examination requires a highly focused preparation timeline. In this comprehensive study guide, our defence education experts analyze the core concepts of <strong>' . htmlspecialchars($primaryKeyword) . '</strong>, outline high-yield preparation tips, and provide step-by-step examples.</p>';

        // 1. Topic Specific Content Generation
        if ($slugLower === 'nda-english-spotting-errors-rules-practice') {
            $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Key Grammar Rules for Spotting Errors</h2>';
            $html .= '<p>Spotting errors is a highly scoring segment in Paper 2 (GAT) English, carrying 50 questions worth 200 marks. By mastering a few core grammatical principles, you can secure maximum marks in this section. Here are the most common rules frequently tested by UPSC:</p>';
            
            $html .= '<h3 style="color: var(--text-primary); margin-top: 25px;">Rule 1: Subject-Verb Agreement with Connective Phrases</h3>';
            $html .= '<p>When two subjects are connected using phrases like <em>"as well as"</em>, <em>"along with"</em>, <em>"together with"</em>, or <em>"accompanied by"</em>, the verb always agrees with the <strong>first subject</strong>.</p>';
            $html .= '<div style="background: #f7fafc; padding: 15px; border-left: 4px solid var(--accent-gold); margin-bottom: 20px;">';
            $html .= '<strong>Incorrect:</strong> The Captain along with his crew members were lost in the storm.<br>';
            $html .= '<strong>Correct:</strong> The Captain along with his crew members <strong>was</strong> lost in the storm.</div>';

            $html .= '<h3 style="color: var(--text-primary);">Rule 2: Correlative Conjunctions (Either... or, Neither... nor)</h3>';
            $html .= '<p>When two subjects are joined by <em>"neither... nor"</em> or <em>"either... or"</em>, the verb agrees with the <strong>nearest subject</strong>.</p>';
            $html .= '<div style="background: #f7fafc; padding: 15px; border-left: 4px solid var(--accent-gold); margin-bottom: 20px;">';
            $html .= '<strong>Incorrect:</strong> Neither the teacher nor the students was present in the hall.<br>';
            $html .= '<strong>Correct:</strong> Neither the teacher nor the students <strong>were</strong> present in the hall.</div>';

            $html .= '<h3 style="color: var(--text-primary);">Rule 3: Pronoun Consistency with "One"</h3>';
            $html .= '<p>If the pronoun <em>"one"</em> is used as a subject, it must be followed by <em>"one\'s"</em> or <em>"one"</em> throughout the sentence, not <em>"his"</em> or <em>"their"</em>.</p>';
            $html .= '<div style="background: #f7fafc; padding: 15px; border-left: 4px solid var(--accent-gold); margin-bottom: 20px;">';
            $html .= '<strong>Incorrect:</strong> One must perform his duty towards the nation.<br>';
            $html .= '<strong>Correct:</strong> One must perform <strong>one\'s</strong> duty towards the nation.</div>';

            $html .= '<h3 style="color: var(--text-primary);">Rule 4: Standard Prepositions after Specific Words</h3>';
            $html .= '<p>Certain adjectives and verbs require fixed prepositions (e.g., <em>"senior to"</em> instead of <em>"senior than"</em>, <em>"prevented from"</em>, <em>"abstain from"</em>).</p>';
            $html .= '<div style="background: #f7fafc; padding: 15px; border-left: 4px solid var(--accent-gold); margin-bottom: 20px;">';
            $html .= '<strong>Incorrect:</strong> Officer Rawat is senior than Colonel Gupta.<br>';
            $html .= '<strong>Correct:</strong> Officer Rawat is senior <strong>to</strong> Colonel Gupta.</div>';

        } elseif ($slugLower === 'nda-physics-optics-lens-mirror-formulas') {
            $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Key Optics Laws and Formulas</h2>';
            $html .= '<p>Optics is one of the highest-yield chapters in the NDA Physics section (General Science). It deals with the behavior of light, reflection, refraction, and optical devices. Memorize the following formula cheat-sheet:</p>';
            
            $html .= '<h3 style="color: var(--text-primary); margin-top: 25px;">1. Mirror Formula and Magnification</h3>';
            $html .= '<p>Used for spherical mirrors (concave and convex). Sign convention is critical: object distance ($u$) is always negative.</p>';
            $html .= '<div style="background: #f8fafc; padding: 15px; border-radius: 6px; font-family: monospace; font-size: 1.1rem; text-align: center; margin-bottom: 15px;">';
            $html .= '$$\frac{1}{f} = \frac{1}{v} + \frac{1}{u}$$';
            $html .= '$$m = -\frac{v}{u}$$';
            $html .= '</div>';
            $html .= '<p>Where $f$ is focal length, $v$ is image distance, $u$ is object distance, and $m$ is magnification.</p>';

            $html .= '<h3 style="color: var(--text-primary); margin-top: 25px;">2. Lens Formula and Power</h3>';
            $html .= '<p>Used for thin lenses. The power of a lens ($P$) is the reciprocal of its focal length in meters.</p>';
            $html .= '<div style="background: #f8fafc; padding: 15px; border-radius: 6px; font-family: monospace; font-size: 1.1rem; text-align: center; margin-bottom: 15px;">';
            $html .= '$$\frac{1}{f} = \frac{1}{v} - \frac{1}{u}$$';
            $html .= '$$P = \frac{1}{f \text{ (in meters)}} \text{ (Dioptres, D)}$$';
            $html .= '</div>';

            $html .= '<h3 style="color: var(--text-primary); margin-top: 25px;">3. Refractive Index and Snell\'s Law</h3>';
            $html .= '<p>Refractive index ($\mu$) measures light bending capability when moving between two mediums.</p>';
            $html .= '<div style="background: #f8fafc; padding: 15px; border-radius: 6px; font-family: monospace; font-size: 1.1rem; text-align: center; margin-bottom: 15px;">';
            $html .= '$$\mu = \frac{\sin i}{\sin r} = \frac{v_1}{v_2}$$';
            $html .= '</div>';

        } elseif ($slugLower === 'nda-calculus-shortcuts-limits-derivatives') {
            $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Master Calculus Shortcuts</h2>';
            $html .= '<p>Calculus contributes 25-30 questions in Paper 1 Mathematics. Speed is key to completing all 120 questions. Implement the following shortcuts in the exam:</p>';

            $html .= '<h3 style="color: var(--text-primary); margin-top: 25px;">1. L\'Hopital\'s Rule for Limits</h3>';
            $html .= '<p>If evaluating $\lim_{x\to a} \frac{f(x)}{g(x)}$ yields indeterminate form $\frac{0}{0}$ or $\frac{\infty}{\infty}$, differentiate the numerator and denominator separately:</p>';
            $html .= '<div style="background: #f8fafc; padding: 15px; border-radius: 6px; font-family: monospace; font-size: 1.1rem; text-align: center; margin-bottom: 15px;">';
            $html .= '$$\lim_{x\to a} \frac{f(x)}{g(x)} = \lim_{x\to a} \frac{f\'(x)}{g\'(x)}$$';
            $html .= '</div>';

            $html .= '<h3 style="color: var(--text-primary); margin-top: 25px;">2. Definite Integral Area Shortcuts</h3>';
            $html .= '<p>The area bounded by the parabola $y^2 = 4ax$ and its latus rectum $x = a$ is given by:</p>';
            $html .= '<div style="background: #f8fafc; padding: 15px; border-radius: 6px; font-family: monospace; font-size: 1.1rem; text-align: center; margin-bottom: 15px;">';
            $html .= '$$\text{Area} = \frac{8}{3}a^2$$';
            $html .= '</div>';

        } elseif ($slugLower === 'nda-trigonometry-formulas-heights-distances') {
            $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Key Trigonometry Formulas</h2>';
            $html .= '<p>Trigonometry forms the backbone of Paper 1 Maths (approx. 15-20 questions). Memorize these compound angle formulas:</p>';

            $html .= '<div style="background: #f8fafc; padding: 15px; border-radius: 6px; font-family: monospace; font-size: 1.05rem; margin-bottom: 20px; line-height: 1.8;">';
            $html .= '$$\sin(A \pm B) = \sin A\cos B \pm \cos A\sin B$$<br>';
            $html .= '$$\cos(A \pm B) = \cos A\cos B \mp \sin A\sin B$$<br>';
            $html .= '$$\sin 2\theta = 2\sin\theta\cos\theta = \frac{2\tan\theta}{1+\tan^2\theta}$$<br>';
            $html .= '$$\cos 2\theta = \cos^2\theta - \sin^2\theta = 2\cos^2\theta - 1 = 1 - 2\sin^2\theta$$';
            $html .= '</div>';

            $html .= '<h3 style="color: var(--text-primary);">Heights and Distances Quick Ratios</h3>';
            $html .= '<p>For angles of $30^\circ$, $45^\circ$, and $60^\circ$, the ratios of base to height are:</p>';
            $html .= '<ul>';
            $html .= '<li>At $30^\circ$: Base = $\sqrt{3} \times$ Height</li>';
            $html .= '<li>At $45^\circ$: Base = Height</li>';
            $html .= '<li>At $60^\circ$: Base = $\frac{\text{Height}}{\sqrt{3}}$</li>';
            $html .= '</ul>';

        } elseif ($slugLower === 'nda-history-freedom-movement-timeline') {
            $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Indian Freedom Struggle Timeline (1857-1947)</h2>';
            $html .= '<p>Modern Indian History is the highest-scoring segment of Paper 2 GAT GK. Study the major milestones chronologically:</p>';

            $html .= '<table class="table" style="width: 100%; border-collapse: collapse; margin: 20px 0; border: 1px solid #e2e8f0;">';
            $html .= '<thead><tr style="background-color: var(--primary-color); color: var(--white);"><th style="padding:10px;">Year</th><th style="padding:10px;">Event</th><th style="padding:10px;">Significance</th></tr></thead>';
            $html .= '<tbody>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">1857</td><td style="padding:10px;border:1px solid #ddd;">Revolt of 1857</td><td style="padding:10px;border:1px solid #ddd;">First War of Independence initiated at Meerut.</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">1885</td><td style="padding:10px;border:1px solid #ddd;">Establishment of INC</td><td style="padding:10px;border:1px solid #ddd;">Indian National Congress founded by A.O. Hume.</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">1905</td><td style="padding:10px;border:1px solid #ddd;">Partition of Bengal</td><td style="padding:10px;border:1px solid #ddd;">Announced by Lord Curzon; Swadeshi Movement starts.</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">1920</td><td style="padding:10px;border:1px solid #ddd;">Non-Cooperation Movement</td><td style="padding:10px;border:1px solid #ddd;">Launched by Mahatma Gandhi; called off after Chauri Chaura (1922).</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">1930</td><td style="padding:10px;border:1px solid #ddd;">Dandi March</td><td style="padding:10px;border:1px solid #ddd;">Civil Disobedience Movement launched to break salt laws.</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">1942</td><td style="padding:10px;border:1px solid #ddd;">Quit India Movement</td><td style="padding:10px;border:1px solid #ddd;">"Do or Die" slogan coined by Mahatma Gandhi.</td></tr>';
            $html .= '</tbody></table>';

        } elseif ($slugLower === 'nda-geography-indian-river-systems-map') {
            $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Himalayan and Peninsular River Systems</h2>';
            $html .= '<p>Geography questions in GAT GK test your map awareness of rivers, tributaries, and dams. The drainage systems are divided into two main categories:</p>';

            $html .= '<h3 style="color: var(--text-primary); margin-top: 25px;">1. Himalayan Rivers (Perennial)</h3>';
            $html .= '<ul>';
            $html .= '<li><strong>The Indus:</strong> Originates near Mansarovar lake. Major tributaries: Jhelum, Chenab, Ravi, Beas, Sutlej.</li>';
            $html .= '<li><strong>The Ganges:</strong> Originates from Gangotri glacier (Bhagirathi). Meets Alaknanda at Devprayag to form Ganga. Tributaries: Yamuna, Son, Kosi, Gandak.</li>';
            $html .= '<li><strong>The Brahmaputra:</strong> Known as Tsangpo in Tibet and Dihang in Arunachal Pradesh.</li>';
            $html .= '</ul>';

            $html .= '<h3 style="color: var(--text-primary); margin-top: 20px;">2. Peninsular Rivers (Seasonal)</h3>';
            $html .= '<ul>';
            $html .= '<li><strong>West Flowing (Drains into Arabian Sea):</strong> Narmada (originates at Amarkantak), Tapi. They form estuaries, not deltas.</li>';
            $html .= '<li><strong>East Flowing (Drains into Bay of Bengal):</strong> Godavari (longest peninsular river - Dakshin Ganga), Krishna, Mahanadi, Cauvery.</li>';
            $html .= '</ul>';

        } elseif ($slugLower === 'nda-chemistry-acids-bases-salts-properties') {
            $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Chemical Properties of Acids, Bases and Salts</h2>';
            $html .= '<p>Chemistry in GAT General Science is mostly based on CBSE Class 9 and 10 concepts. Memorize these important definitions and formulas:</p>';

            $html .= '<h3 style="color: var(--text-primary); margin-top: 20px;">Acid-Base Theories</h3>';
            $html .= '<ul>';
            $html .= '<li><strong>Arrhenius Theory:</strong> Acids release $H^+$ ions in aqueous solution; Bases release $OH^-$ ions.</li>';
            $html .= '<li><strong>Bronsted-Lowry Theory:</strong> Acids are proton donors; Bases are proton acceptors.</li>';
            $html .= '<li><strong>Lewis Theory:</strong> Acids are electron-pair acceptors; Bases are electron-pair donors.</li>';
            $html .= '</ul>';

            $html .= '<h3 style="color: var(--text-primary); margin-top: 25px;">Chemical Formulas of Common Salts</h3>';
            $html .= '<table class="table" style="width: 100%; border-collapse: collapse; margin: 15px 0; border: 1px solid #e2e8f0;">';
            $html .= '<thead><tr style="background-color: var(--primary-color); color: var(--white);"><th style="padding:10px;">Common Name</th><th style="padding:10px;">Chemical Name</th><th style="padding:10px;">Formula</th></tr></thead>';
            $html .= '<tbody>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;">Baking Soda</td><td style="padding:10px;border:1px solid #ddd;">Sodium Bicarbonate</td><td style="padding:10px;border:1px solid #ddd;">$NaHCO_3$</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;">Washing Soda</td><td style="padding:10px;border:1px solid #ddd;">Sodium Carbonate Decahydrate</td><td style="padding:10px;border:1px solid #ddd;">$Na_2CO_3 \cdot 10H_2O$</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;">Plaster of Paris</td><td style="padding:10px;border:1px solid #ddd;">Calcium Sulphate Hemihydrate</td><td style="padding:10px;border:1px solid #ddd;">$CaSO_4 \cdot \frac{1}{2}H_2O$</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;">Bleaching Powder</td><td style="padding:10px;border:1px solid #ddd;">Calcium Oxychloride</td><td style="padding:10px;border:1px solid #ddd;">$CaOCl_2$</td></tr>';
            $html .= '</tbody></table>';

        } elseif ($slugLower === 'nda-biology-human-diseases-vitamins-deficiency') {
            $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Human Nutrition and Deficiency Disorders</h2>';
            $html .= '<p>UPSC frequently asks questions about vitamins, chemical nomenclature, and corresponding diseases. Use this chart for revision:</p>';

            $html .= '<table class="table" style="width: 100%; border-collapse: collapse; margin: 15px 0; border: 1px solid #e2e8f0;">';
            $html .= '<thead><tr style="background-color: var(--primary-color); color: var(--white);"><th style="padding:10px;">Vitamin</th><th style="padding:10px;">Chemical Name</th><th style="padding:10px;">Deficiency Disease</th></tr></thead>';
            $html .= '<tbody>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">Vitamin A</td><td style="padding:10px;border:1px solid #ddd;">Retinol</td><td style="padding:10px;border:1px solid #ddd;">Night Blindness / Xerophthalmia</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">Vitamin B1</td><td style="padding:10px;border:1px solid #ddd;">Thiamine</td><td style="padding:10px;border:1px solid #ddd;">Beriberi</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">Vitamin B12</td><td style="padding:10px;border:1px solid #ddd;">Cyanocobalamin</td><td style="padding:10px;border:1px solid #ddd;">Pernicious Anemia</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">Vitamin C</td><td style="padding:10px;border:1px solid #ddd;">Ascorbic Acid</td><td style="padding:10px;border:1px solid #ddd;">Scurvy (Bleeding Gums)</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">Vitamin D</td><td style="padding:10px;border:1px solid #ddd;">Calciferol</td><td style="padding:10px;border:1px solid #ddd;">Rickets (Children) / Osteomalacia (Adults)</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">Vitamin K</td><td style="padding:10px;border:1px solid #ddd;">Phylloquinone</td><td style="padding:10px;border:1px solid #ddd;">Delayed Blood Clotting / Hemorrhage</td></tr>';
            $html .= '</tbody></table>';

        } elseif ($slugLower === 'nda-cutoff-written-final-cutoff-trends-analysis') {
            $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: UPSC NDA Cutoff Marks Trends (2020-2024)</h2>';
            $html .= '<p>Analyzing past written and final cutoffs helps you set realistic targets in your mock exams. Below are the official qualifying scores:</p>';

            $html .= '<table class="table" style="width: 100%; border-collapse: collapse; margin: 15px 0; border: 1px solid #e2e8f0;">';
            $html .= '<thead><tr style="background-color: var(--primary-color); color: var(--white);"><th style="padding:10px;">Exam Session</th><th style="padding:10px;">Written Cutoff (Out of 900)</th><th style="padding:10px;">Final Cutoff (Out of 1800)</th><th style="padding:10px;">Sectional Cutoff</th></tr></thead>';
            $html .= '<tbody>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">NDA I 2024</td><td style="padding:10px;border:1px solid #ddd;">351 Marks</td><td style="padding:10px;border:1px solid #ddd;">693 Marks</td><td style="padding:10px;border:1px solid #ddd;">25% in each paper</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">NDA II 2023</td><td style="padding:10px;border:1px solid #ddd;">292 Marks</td><td style="padding:10px;border:1px solid #ddd;">654 Marks</td><td style="padding:10px;border:1px solid #ddd;">20% in each paper</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">NDA I 2023</td><td style="padding:10px;border:1px solid #ddd;">301 Marks</td><td style="padding:10px;border:1px solid #ddd;">664 Marks</td><td style="padding:10px;border:1px solid #ddd;">25% in each paper</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">NDA II 2022</td><td style="padding:10px;border:1px solid #ddd;">316 Marks</td><td style="padding:10px;border:1px solid #ddd;">678 Marks</td><td style="padding:10px;border:1px solid #ddd;">25% in each paper</td></tr>';
            $html .= '<tr><td style="padding:10px;border:1px solid #ddd;font-weight:bold;">NDA I 2022</td><td style="padding:10px;border:1px solid #ddd;">360 Marks</td><td style="padding:10px;border:1px solid #ddd;">720 Marks</td><td style="padding:10px;border:1px solid #ddd;">25% in each paper</td></tr>';
            $html .= '</tbody></table>';

        } elseif ($slugLower === 'nda-eligibility-complete-eligibility-criteria-guide') {
            $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Official UPSC NDA Eligibility Conditions</h2>';
            $html .= '<p>Before initiating registration, make sure you meet the strict nationality, age, educational, and physical criteria enforced by UPSC:</p>';
            $html .= '<ul>';
            $html .= '<li><strong>Age Limits:</strong> Only unmarried male/female candidates aged between 16.5 and 19.5 years during the course commencement are eligible.</li>';
            $html .= '<li><strong>Educational Qualifications:</strong>';
            $html .= '  <ul>';
            $html .= '    <li><em>Army Wing:</em> Class 12 pass (or appearing) in any stream (Science, Commerce, Arts).</li>';
            $html .= '    <li><em>Air Force & Navy Wing:</em> Class 12 pass (or appearing) with <strong>Physics and Mathematics</strong> compulsory.</li>';
            $html .= '  </ul>';
            $html .= '</li>';
            $html .= '<li><strong>Marital Status:</strong> Only unmarried candidates can apply. You cannot marry during the course training period.</li>';
            $html .= '</ul>';

        } else {
            // General intelligence fallback by Subject/Silo
            $siloLower = strtolower($silo);
            if (Str::contains($siloLower, 'maths') || Str::contains($slugLower, 'math')) {
                $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Mathematics syllabus structure</h2>';
                $html .= '<p>Mathematics (Paper 1) carries 300 marks and features 120 questions. Speed and formula revision are critical. NCERT Class 11 and 12 textbooks form the core syllabus base, including Algebra, Matrices, Trigonometry, Analytical Geometry, Calculus, Vectors, and Probability.</p>';
            } elseif (Str::contains($siloLower, 'english') || Str::contains($slugLower, 'english')) {
                $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: English grammar and GAT vocabulary</h2>';
                $html .= '<p>English is the largest subject block in GAT, carrying 50 questions worth 200 marks. The syllabus tests error spotting, idioms, synonyms/antonyms, prepositions, and reading comprehension. Regular revision of active rule lists is essential.</p>';
            } elseif (Str::contains($siloLower, 'physics') || Str::contains($slugLower, 'physics')) {
                $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Physics core concepts & weightage</h2>';
                $html .= '<p>Physics contributes 23-25 questions in the General Science segment. Key areas include Mechanics, Properties of Matter, Oscillations/Waves, Optics, Heat/Thermodynamics, Electricity/Magnetism, and Modern Physics applications.</p>';
            } else {
                $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 1: Understanding ' . htmlspecialchars($article['h1']) . '</h2>';
                $html .= '<p>The written examination conducted by the Union Public Service Commission (UPSC) is highly competitive. Every year, over 3 lakh candidates compete for less than 400 vacancies. To secure your name in the final recommendation list, you must clear the sectional cutoffs and score highly in both Papers.</p>';
            }
        }

        // 2. Syllabus / Marks breakdown table
        $html .= '<h3 style="color: var(--text-primary); margin-top: 30px;">Syllabus Breakdown & Marks Allocation</h3>';
        $html .= '<table class="table" style="width: 100%; border-collapse: collapse; margin: 20px 0; border: 1px solid #e2e8f0;">';
        $html .= '<thead>';
        $html .= '<tr style="background-color: var(--primary-color); color: var(--white); text-align: left;">';
        $html .= '<th style="padding: 12px; border: 1px solid #cbd5e1;">Subject Segment</th>';
        $html .= '<th style="padding: 12px; border: 1px solid #cbd5e1;">Total Questions</th>';
        $html .= '<th style="padding: 12px; border: 1px solid #cbd5e1;">Weightage (Marks)</th>';
        $html .= '<th style="padding: 12px; border: 1px solid #cbd5e1;">Preparation Priority</th>';
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '<tbody>';
        $html .= '<tr>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1; font-weight: bold;">Paper 1: Mathematics</td>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1;">120 Questions</td>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1;">300 Marks</td>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1; color: #e53e3e; font-weight: bold;">Critical (Sectional Cutoff)</td>';
        $html .= '</tr>';
        $html .= '<tr>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1; font-weight: bold;">Paper 2: GAT (English)</td>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1;">50 Questions</td>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1;">200 Marks</td>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1; color: #dd6b20; font-weight: bold;">High Yield (4 Marks/Q)</td>';
        $html .= '</tr>';
        $html .= '<tr>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1; font-weight: bold;">Paper 2: GAT (General Knowledge)</td>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1;">100 Questions</td>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1;">400 Marks</td>';
        $html .= '<td style="padding: 12px; border: 1px solid #cbd5e1; color: #3182ce; font-weight: bold;">High Scoring (Science & GS)</td>';
        $html .= '</tr>';
        $html .= '</tbody>';
        $html .= '</table>';

        // 3. Revision Strategies
        $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 2: Key Revision Strategies for ' . htmlspecialchars($primaryKeyword) . '</h2>';
        $html .= '<p>Success in this topic requires consistent daily practice. Here are the core routines recommended by top defence educators:</p>';
        $html .= '<ul style="line-height: 1.8;">';
        $html .= '<li><strong>Build Foundational Concepts:</strong> Rely on Class 11 and 12 NCERT books for math/science topics, and read standard grammar texts for English.</li>';
        $html .= '<li><strong>Solve Previous Year Papers (PYQs):</strong> Go through at least the last 5-10 years of UPSC question sets to analyze repeat question structures.</li>';
        $html .= '<li><strong>Speed & Time Management:</strong> Practice mock tests with a timer to improve your answering speed. You have only 75 seconds per math question in the real exam.</li>';
        $html .= '<li><strong>Track Weak Areas:</strong> Bookmark difficult problems and review your mistake history to continuously raise your score.</li>';
        $html .= '</ul>';

        // 4. Solved Examples & Live Questions intro
        $html .= '<h2 style="margin-top: 35px; color: var(--primary-color);">Part 3: Practical Questions & Solved Examples</h2>';
        $html .= '<p>Below is a preview of the type of questions asked by the UPSC. Test your current understanding of ' . htmlspecialchars($primaryKeyword) . ' and review the step-by-step methods:</p>';

        if (count($questions) === 0) {
            $html .= '
            <div class="question-block" style="background: #fff; border: 1px solid #e2e8f0; padding: 20px; border-radius: 6px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
                <span class="badge" style="background-color: var(--primary-color); color: #fff; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem;">Practice Example 1</span>
                <p style="margin-top: 15px; font-weight: bold; font-size: 1.05rem;">Which of the following elements is highly resistant to corrosion in seawater?</p>
                <div class="options" style="margin-left: 20px; margin-bottom: 15px; display: flex; flex-direction: column; gap: 8px;">
                    <p>A) Iron</p>
                    <p>B) Titanium</p>
                    <p>C) Copper</p>
                    <p>D) Zinc</p>
                </div>
                <div style="background: #f7fafc; padding: 15px; border-radius: 4px; margin-top: 15px; border-left: 3px solid var(--accent-gold);">
                    <strong>Solution (B):</strong> Titanium forms a stable protective oxide layer that resists saline corrosion, making it widely used in maritime and military naval engineering.
                </div>
            </div>';
        } else {
            $html .= '<p style="color: var(--text-secondary); margin-bottom: 20px;">Use the interactive test panel below to solve live questions pulled directly from the SenaPrep exam bank.</p>';
        }

        return $html;
    }

    /**
     * Display all subjects with their chapters and topics.
     */
    public function showQuestionBankIndex()
    {
        try {
            $courses = DB::connection('senaprep_backend')
                ->table('courses')
                ->where('status', '1')
                ->get();

            $chapters = DB::connection('senaprep_backend')
                ->table('chapters')
                ->where('is_live', 1)
                // Exclude Chemistry chapter (id=4) from General Science — it has its own dedicated course (id=5)
                ->whereNotIn('id', [4])
                ->orderBy('sort_order', 'asc')
                ->get()
                ->groupBy('course_id');

            $topics = DB::connection('senaprep_backend')
                ->table('topic_materials')
                ->where('is_live', 1)
                ->where('status', '1')
                ->orderBy('id', 'asc')
                ->get()
                ->groupBy('batch_id'); // batch_id is chapter_id

            $siloData = [
                'title' => 'NDA Question Bank - Topic-wise Practice Questions',
                'meta_description' => 'Practice chapter-wise and topic-wise questions for UPSC NDA exam. Access mathematics, English, physics, chemistry, history, and GAT questions with solutions.',
                'h1' => 'NDA Question Bank',
                'keywords' => 'nda question bank, nda topic wise questions, nda practice questions',
                'name' => 'Question Bank',
                'slug' => 'nda-question-bank'
            ];

            $silosConfig = require config_path('nda_silos.php');
            $allSilos = $silosConfig['silos'];

            return view('qbank.index', compact('courses', 'chapters', 'topics', 'siloData', 'allSilos'));
        } catch (\Exception $e) {
            abort(500, 'Database connection error: ' . $e->getMessage());
        }
    }

    /**
     * Display questions for a specific topic using SEO-friendly URL: /nda-question-bank/{courseSlug}/{chapterSlug}/{topicSlug}
     */
    public function showQuestionBankSeoTopic($courseSlug, $chapterSlug, $topicSlug)
    {
        try {
            $courses = DB::connection('senaprep_backend')->table('courses')->get();
            $course = $courses->first(fn($c) => Str::slug($c->name) === strtolower($courseSlug) || Str::slug($c->slug ?? '') === strtolower($courseSlug));
            
            if (!$course) {
                $course = $courses->first();
            }

            $chapters = DB::connection('senaprep_backend')->table('chapters')->get();
            $chapter = $chapters->first(fn($ch) => Str::slug($ch->name) === strtolower($chapterSlug));

            $topicsQuery = DB::connection('senaprep_backend')->table('topic_materials');
            if ($chapter) {
                $topicsQuery->where('batch_id', $chapter->id);
            }
            $allTopics = $topicsQuery->get();
            $topic = $allTopics->first(fn($t) => Str::slug($t->topic) === strtolower($topicSlug));

            if (!$topic && count($allTopics) > 0) {
                $topic = $allTopics->first();
            }

            if (!$topic) {
                // Try finding by id if topicSlug is numeric
                if (is_numeric($topicSlug)) {
                    $topic = DB::connection('senaprep_backend')->table('topic_materials')->where('id', $topicSlug)->first();
                }
            }

            if (!$topic) {
                abort(404, 'Topic not found');
            }

            return $this->renderTopicView($topic, $chapter, $course, $courseSlug, $chapterSlug, $topicSlug);
        } catch (\Exception $e) {
            abort(500, 'Database error: ' . $e->getMessage());
        }
    }

    /**
     * Legacy route handler for /nda-question-bank/{topicId} - 301 Redirects to SEO friendly URL.
     */
    public function showQuestionBankTopic($topicId)
    {
        try {
            $topic = DB::connection('senaprep_backend')->table('topic_materials')->where('id', $topicId)->first();
            if (!$topic) {
                abort(404);
            }

            $chapter = DB::connection('senaprep_backend')->table('chapters')->where('id', $topic->batch_id)->first();
            $course = DB::connection('senaprep_backend')->table('courses')->where('id', $topic->course_id)->first();

            $courseSlug = Str::slug($course->name ?? 'course');
            $chapterSlug = Str::slug($chapter->name ?? 'chapter');
            $topicSlug = Str::slug($topic->topic ?? 'topic');

            return redirect()->route('qbank.seo_topic', [
                'courseSlug' => $courseSlug,
                'chapterSlug' => $chapterSlug,
                'topicSlug' => $topicSlug
            ], 301);
        } catch (\Exception $e) {
            abort(500, 'Database error: ' . $e->getMessage());
        }
    }

    protected function renderTopicView($topic, $chapter, $course, $courseSlug, $chapterSlug, $topicSlug)
    {
        $baseQuery = DB::connection('senaprep_backend')
            ->table('questions as q')
            ->join('bulk_questions as bq', 'q.question_id', '=', 'bq.id')
            ->where('q.topic_id', $topic->id)
            ->where('bq.is_live', 1)
            ->whereNull('bq.deleted_at');

        $totalQuestions = $baseQuery->count();

        $questions = (clone $baseQuery)
            ->select('bq.id', 'bq.question', 'bq.option1', 'bq.option2', 'bq.option3', 'bq.option4', 'bq.right_option', 'bq.explaination')
            ->orderBy('q.sort_order', 'asc')
            ->limit(10)
            ->get();

        if (count($questions) < 10 && $chapter) {
            $chapterQuestions = DB::connection('senaprep_backend')
                ->table('questions as q')
                ->join('bulk_questions as bq', 'q.question_id', '=', 'bq.id')
                ->where('q.chapter_id', $chapter->id)
                ->where('bq.is_live', 1)
                ->whereNull('bq.deleted_at')
                ->select('bq.id', 'bq.question', 'bq.option1', 'bq.option2', 'bq.option3', 'bq.option4', 'bq.right_option', 'bq.explaination')
                ->orderBy('q.sort_order', 'asc')
                ->limit(10)
                ->get();

            if (count($chapterQuestions) > count($questions)) {
                $questions = $chapterQuestions;
                $totalQuestions = DB::connection('senaprep_backend')
                    ->table('questions as q')
                    ->join('bulk_questions as bq', 'q.question_id', '=', 'bq.id')
                    ->where('q.chapter_id', $chapter->id)
                    ->where('bq.is_live', 1)
                    ->whereNull('bq.deleted_at')
                    ->count();
            }
        }

        $canonicalUrl = url("/nda-question-bank/{$courseSlug}/{$chapterSlug}/{$topicSlug}");

        $siloData = [
            'title' => htmlspecialchars($topic->topic) . ' Practice Questions - NDA ' . htmlspecialchars($course->name ?? 'GAT') . ' Question Bank',
            'meta_description' => 'Practice 10+ authentic exam questions for ' . htmlspecialchars($topic->topic) . ' under NDA ' . htmlspecialchars($course->name ?? 'GAT') . '. View detailed explanations and step-by-step solutions.',
            'h1' => htmlspecialchars($topic->topic) . ' Questions',
            'keywords' => htmlspecialchars($topic->topic) . ' questions, nda ' . strtolower($topic->topic) . ', nda qbank',
            'name' => htmlspecialchars($topic->topic),
            'slug' => 'nda-question-bank',
            'canonical' => $canonicalUrl
        ];

        return view('qbank.topic', compact('topic', 'chapter', 'course', 'questions', 'siloData', 'totalQuestions', 'courseSlug', 'chapterSlug', 'topicSlug'));
    }
}
