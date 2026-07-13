<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    /**
     * Display a listing of the blog articles.
     */
    public function index()
    {
        $articles = require config_path('nda_blog.php');
        
        return view('blog.index', compact('articles'));
    }

    /**
     * Display the specified blog article.
     */
    public function show($slug)
    {
        $articles = require config_path('nda_blog.php');

        if (!array_key_exists($slug, $articles)) {
            abort(404);
        }

        $article = $articles[$slug];
        $questions = [];

        try {
            if ($slug === 'nda-trigonometry-practice-questions') {
                $questions = DB::connection('senaprep_backend')
                    ->table('questions as q')
                    ->join('bulk_questions as bq', 'q.question_id', '=', 'bq.id')
                    ->where('q.chapter_id', 59) // Trigonometry
                    ->where('bq.is_live', 1)
                    ->whereNull('bq.deleted_at')
                    ->select('bq.id', 'bq.question', 'bq.option1', 'bq.option2', 'bq.option3', 'bq.option4', 'bq.right_option', 'bq.explaination')
                    ->orderBy('q.sort_order', 'asc')
                    ->limit(10)
                    ->get();
            } elseif ($slug === 'nda-calculus-practice-questions') {
                $questions = DB::connection('senaprep_backend')
                    ->table('questions as q')
                    ->join('bulk_questions as bq', 'q.question_id', '=', 'bq.id')
                    ->whereIn('q.chapter_id', [61, 62]) // Calculus and Integral Calculus
                    ->where('bq.is_live', 1)
                    ->whereNull('bq.deleted_at')
                    ->select('bq.id', 'bq.question', 'bq.option1', 'bq.option2', 'bq.option3', 'bq.option4', 'bq.right_option', 'bq.explaination')
                    ->orderBy('q.sort_order', 'asc')
                    ->limit(10)
                    ->get();
            }
        } catch (\Exception $e) {
            // Fail-safe: fallback to static placeholders if DB connection fails
            $questions = [];
        }

        // Cut off the static preview questions from the content if live questions are available
        if (count($questions) > 0) {
            $pos = strpos($article['content_html'], '<h2 style="color: var(--primary-color);">Practice Questions Preview</h2>');
            if ($pos === false) {
                $pos = strpos($article['content_html'], '<h2>Practice Questions Preview</h2>');
            }
            if ($pos !== false) {
                $article['content_html'] = substr($article['content_html'], 0, $pos);
            }
        }

        $allArticles = $articles;
        
        return view('blog.show', compact('article', 'slug', 'questions', 'allArticles'));
    }
}

