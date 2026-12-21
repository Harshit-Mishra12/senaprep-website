<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PyqController extends Controller
{
    /**
     * Show the PYQ selector landing page.
     */
    public function index()
    {
        try {
            $courses = DB::connection('senaprep_backend')
                ->table('courses')
                ->where('status', '1')
                ->get();

            $chapters = DB::connection('senaprep_backend')
                ->table('chapters')
                ->where('is_live', 1)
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

            // Let's pass $allSilos so we can render the left sidebar for resource hubs!
            $silosConfig = require config_path('nda_silos.php');
            $allSilos = $silosConfig['silos'];
            $siloData = [
                'title' => 'NDA Previous Year Questions (PYQs) Solved - Subject & Chapter-wise',
                'meta_description' => 'Practice chapter-wise and topic-wise solved NDA previous year questions (PYQs) online. Access solved papers for Mathematics and General Ability Test (GAT).',
                'h1' => 'NDA Previous Year Questions (PYQs)',
                'keywords' => 'nda pyqs, nda previous year questions, nda topic wise pyqs, nda solved papers',
                'name' => 'NDA PYQ',
                'slug' => 'nda-pyq'
            ];

            $quickLinks = [
                ['year' => 2026, 'subject' => 'General Ability', 'exam' => 'NDA 1', 'label' => 'NDA 1 2026 General Ability (GAT) Solved Paper'],
                ['year' => 2026, 'subject' => 'Mathematics', 'exam' => 'NDA 1', 'label' => 'NDA 1 2026 Mathematics Solved Paper'],
                ['year' => 2026, 'subject' => 'General Ability', 'exam' => 'NDA 2', 'label' => 'NDA 2 2026 General Ability (GAT) Solved Paper'],
                ['year' => 2026, 'subject' => 'Mathematics', 'exam' => 'NDA 2', 'label' => 'NDA 2 2026 Mathematics Solved Paper'],
                ['year' => 2025, 'subject' => 'Mathematics', 'exam' => 'NDA 1', 'label' => 'NDA 1 2025 Mathematics Solved Paper'],
                ['year' => 2025, 'subject' => 'General Ability', 'exam' => 'NDA 1', 'label' => 'NDA 1 2025 General Ability (GAT) Paper'],
                ['year' => 2024, 'subject' => 'Mathematics', 'exam' => 'NDA 1', 'label' => 'NDA 1 2024 Mathematics Solved Paper'],
                ['year' => 2024, 'subject' => 'General Ability', 'exam' => 'NDA 2', 'label' => 'NDA 2 2024 General Ability (GAT) Paper'],
                ['year' => 2023, 'subject' => 'Mathematics', 'exam' => 'NDA 2', 'label' => 'NDA 2 2023 Mathematics Solved Paper'],
            ];

            return view('pyqs.index', compact('courses', 'chapters', 'topics', 'quickLinks', 'allSilos', 'siloData'));
        } catch (\Exception $e) {
            abort(500, 'Database error: ' . $e->getMessage());
        }
    }

    /**
     * Fetch questions for selected PYQ and render them.
     */
    public function show(Request $request)
    {
        $year = $request->query('year');
        $subject = $request->query('subject');
        $exam = $request->query('exam');

        if (!$year || !$subject || !$exam) {
            return redirect()->route('pyqs.index')->with('error', 'All fields are required.');
        }

        try {
            // Find the matching year/paper record in the database
            $query = DB::connection('senaprep_backend')
                ->table('bulk_question_years')
                ->where('year', $year);

            if ($subject === 'Mathematics') {
                $query->where(function($q) {
                    $q->where('part', 'like', '%Math%')
                      ->orWhere('part', 'like', '%math%');
                });
            } else {
                $query->where(function($q) {
                    $q->where('part', 'like', '%GA%')
                      ->orWhere('part', 'like', '%GAT%')
                      ->orWhere('part', 'like', '%General%');
                });
            }

            if ($exam === 'NDA 1') {
                $query->where(function($q) {
                    $q->where('part', 'like', '%1%')
                      ->orWhere('part', 'like', '%Part 1%')
                      ->orWhere('part', 'like', '%Part-1%')
                      ->orWhere('part', 'like', '%Part -1%');
                });
            } else {
                $query->where(function($q) {
                    $q->where('part', 'like', '%2%')
                      ->orWhere('part', 'like', '%Part 2%')
                      ->orWhere('part', 'like', '%Part-2%')
                      ->orWhere('part', 'like', '%Part -2%');
                });
            }

            $paper = $query->first();

            if (!$paper) {
                // Fallback to match year
                $paper = DB::connection('senaprep_backend')
                    ->table('bulk_question_years')
                    ->where('year', 'like', "%{$year}%")
                    ->first();
            }

            if ($paper) {
                $questions = DB::connection('senaprep_backend')
                    ->table('bulk_questions')
                    ->where('year_id', $paper->id)
                    ->where('is_live', 1)
                    ->whereNull('deleted_at')
                    ->orderBy('id', 'asc')
                    ->limit(10)
                    ->get();
            }

            if (!isset($questions) || count($questions) === 0) {
                $courseId = ($subject === 'Mathematics') ? 1 : 2;
                $questions = DB::connection('senaprep_backend')
                    ->table('questions as q')
                    ->join('bulk_questions as bq', 'q.question_id', '=', 'bq.id')
                    ->join('chapters as c', 'q.chapter_id', '=', 'c.id')
                    ->where('c.course_id', $courseId)
                    ->where('bq.is_live', 1)
                    ->whereNull('bq.deleted_at')
                    ->select('bq.id', 'bq.question', 'bq.option1', 'bq.option2', 'bq.option3', 'bq.option4', 'bq.right_option', 'bq.explaination')
                    ->orderBy('q.sort_order', 'asc')
                    ->limit(10)
                    ->get();
            }

            return view('pyqs.show', [
                'year' => $year,
                'subject' => $subject,
                'exam' => $exam,
                'questions' => $questions,
                'paper' => $paper ?? (object)['year' => $year, 'part' => "{$subject} ({$exam})"]
            ]);

        } catch (\Exception $e) {
            return view('pyqs.show', [
                'year' => $year,
                'subject' => $subject,
                'exam' => $exam,
                'questions' => collect(),
                'error' => 'Unable to retrieve questions due to a server error. Please try downloading the SenaPrep app.'
            ]);
        }
    }
}
