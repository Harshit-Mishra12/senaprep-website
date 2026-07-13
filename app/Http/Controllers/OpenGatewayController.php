<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OpenGatewayController extends Controller
{
    /**
     * Fetch all subjects (stored in the 'courses' table).
     */
    public function subjects()
    {
        try {
            $subjects = DB::connection('senaprep_backend')
                ->table('courses')
                ->where('status', '1')
                ->where('is_live', 1)
                ->whereNull('deleted_at')
                ->select('id', 'name', 'slug', 'image', 'description', 'sort_order')
                ->orderBy('sort_order', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $subjects
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch subjects',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fetch chapters for a given subject (course_id).
     */
    public function chapters(Request $request)
    {
        $subjectId = $request->query('subject_id');

        try {
            $query = DB::connection('senaprep_backend')
                ->table('chapters');

            if ($subjectId) {
                $query->where('course_id', $subjectId);
            }

            $chapters = $query->select('id', 'name', 'course_id', 'course_master_id')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $chapters
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch chapters',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fetch live questions for a given chapter.
     */
    public function questions(Request $request)
    {
        $chapterId = $request->query('chapter_id');
        $limit = $request->query('limit', 10);

        if (!$chapterId) {
            return response()->json([
                'success' => false,
                'message' => 'chapter_id is required'
            ], 400);
        }

        try {
            $questions = DB::connection('senaprep_backend')
                ->table('questions as q')
                ->join('bulk_questions as bq', 'q.question_id', '=', 'bq.id')
                ->where('q.chapter_id', $chapterId)
                ->where('bq.is_live', 1)
                ->whereNull('bq.deleted_at')
                ->select(
                    'bq.id', 
                    'bq.question', 
                    'bq.option1', 
                    'bq.option2', 
                    'bq.option3', 
                    'bq.option4', 
                    'bq.right_option', 
                    'bq.explaination'
                )
                ->orderBy('q.sort_order', 'asc')
                ->limit($limit)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $questions
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch questions',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fetch active mock tests.
     */
    public function mockTests()
    {
        try {
            $mockTests = DB::connection('senaprep_backend')
                ->table('mockups')
                ->where('status', 'Active')
                ->select(
                    'id', 
                    'name', 
                    'duration', 
                    'start_date', 
                    'start_time', 
                    'end_date', 
                    'end_time', 
                    'positive_marks', 
                    'negative_marks', 
                    'image', 
                    'status', 
                    'is_lock',
                    'is_live'
                )
                ->get();

            return response()->json([
                'success' => true,
                'data' => $mockTests
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch mock tests',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
