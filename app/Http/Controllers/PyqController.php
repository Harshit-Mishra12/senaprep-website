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
        // Define lists for the landing page quick links
        $quickLinks = [
            ['year' => 2025, 'subject' => 'Mathematics', 'exam' => 'NDA 1', 'label' => 'NDA 1 2025 Mathematics Solved Paper'],
            ['year' => 2025, 'subject' => 'General Ability', 'exam' => 'NDA 1', 'label' => 'NDA 1 2025 General Ability (GAT) Paper'],
            ['year' => 2024, 'subject' => 'Mathematics', 'exam' => 'NDA 1', 'label' => 'NDA 1 2024 Mathematics Solved Paper'],
            ['year' => 2024, 'subject' => 'General Ability', 'exam' => 'NDA 2', 'label' => 'NDA 2 2024 General Ability (GAT) Paper'],
            ['year' => 2023, 'subject' => 'Mathematics', 'exam' => 'NDA 2', 'label' => 'NDA 2 2023 Mathematics Solved Paper'],
            ['year' => 2022, 'subject' => 'General Ability', 'exam' => 'NDA 1', 'label' => 'NDA 1 2022 General Ability (GAT) Paper'],
        ];

        return view('pyqs.index', compact('quickLinks'));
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
                return view('pyqs.show', [
                    'year' => $year,
                    'subject' => $subject,
                    'exam' => $exam,
                    'questions' => collect(),
                    'error' => 'Sorry, this specific paper is not populated in the database yet. Practice thousands of other questions on the app!'
                ]);
            }

            // Fetch first 5 questions from the matched paper
            $questions = DB::connection('senaprep_backend')
                ->table('bulk_questions')
                ->where('year_id', $paper->id)
                ->where('is_live', 1)
                ->whereNull('deleted_at')
                ->orderBy('id', 'asc')
                ->limit(5)
                ->get();

            return view('pyqs.show', [
                'year' => $year,
                'subject' => $subject,
                'exam' => $exam,
                'questions' => $questions,
                'paper' => $paper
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
