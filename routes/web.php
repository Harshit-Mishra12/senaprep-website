<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\OpenGatewayController;
use App\Http\Controllers\PyqController;
use App\Http\Controllers\SiloController;
use App\Http\Controllers\MockSsbRegistrationController;
use App\Http\Controllers\AccountDeletionController;

// Open Gateway API routes (requiring no authentication)
Route::prefix('api/open-gateway')->group(function () {
    Route::get('/subjects', [OpenGatewayController::class, 'subjects']);
    Route::get('/chapters', [OpenGatewayController::class, 'chapters']);
    Route::get('/questions', [OpenGatewayController::class, 'questions']);
    Route::get('/topic-questions', [OpenGatewayController::class, 'topicQuestions']);
    Route::get('/subscriptions', [OpenGatewayController::class, 'subscriptions']);
    Route::get('/mock-tests', [OpenGatewayController::class, 'mockTests']);
});

// NDA Previous Year Questions (PYQs)
Route::get('/nda-pyq', [PyqController::class, 'index']);
Route::get('/nda-pyqs', [PyqController::class, 'index'])->name('pyqs.index');
Route::get('/nda-pyqs/solve', [PyqController::class, 'show'])->name('pyqs.show');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/plans', [PageController::class, 'plans'])->name('plans');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/current-affairs', [PageController::class, 'currentAffairs'])->name('current-affairs');
Route::get('/current-affairs/{categorySlug}', [PageController::class, 'currentAffairs'])->name('current-affairs.category');
Route::get('/current-affairs/{categorySlug}/{subcategorySlug}', [PageController::class, 'currentAffairs'])->name('current-affairs.subcategory');
Route::get('/mock-ssb-registration', [MockSsbRegistrationController::class, 'index'])->name('mock-ssb.register');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/delete-account', [AccountDeletionController::class, 'index'])->name('account.delete');
Route::post('/delete-account', [AccountDeletionController::class, 'submit'])->name('account.delete.submit');
Route::get('/data-deletion', [AccountDeletionController::class, 'index'])->name('data.deletion');
Route::post('/data-deletion', [AccountDeletionController::class, 'submit'])->name('data.deletion.submit');

// SEO Routing
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/og-image', [SeoController::class, 'ogImage'])->name('og-image');
Route::get('/app-ads.txt', [SeoController::class, 'appAds'])->name('app-ads');

// Content Marketing Hub (Blog)
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// NDA Question Bank Interactive Portal
Route::get('/nda-question-bank', [SiloController::class, 'showQuestionBankIndex'])->name('qbank.index');

// SEO Friendly Question Bank Route (e.g. /nda-question-bank/english/vocabulary/synonyms)
Route::get('/nda-question-bank/{courseSlug}/{chapterSlug}/{topicSlug}', [SiloController::class, 'showQuestionBankSeoTopic'])
    ->name('qbank.seo_topic');

Route::get('/nda-question-bank/{topicId}', [SiloController::class, 'showQuestionBankTopic'])
    ->where('topicId', '[0-9]+')
    ->name('qbank.topic');

// NDA Content Silo Routing
Route::get('/{silo}', [SiloController::class, 'showSiloLanding'])
    ->where('silo', 'nda|nda-mock-test|nda-pyq|nda-question-bank|nda-study-material|nda-syllabus|nda-maths|nda-english|nda-gat|nda-physics|nda-chemistry|nda-biology|nda-history|nda-geography|nda-current-affairs|nda-books|nda-cutoff|nda-eligibility|nda-exam-pattern')
    ->name('silo.landing');

Route::get('/{silo}/{slug}', [SiloController::class, 'showSiloArticle'])
    ->where('silo', 'nda|nda-mock-test|nda-pyq|nda-question-bank|nda-study-material|nda-syllabus|nda-maths|nda-english|nda-gat|nda-physics|nda-chemistry|nda-biology|nda-history|nda-geography|nda-current-affairs|nda-books|nda-cutoff|nda-eligibility|nda-exam-pattern')
    ->name('silo.article');

// NDA Exam Informational Resources
Route::get('/{slug}', [ResourceController::class, 'show'])
    ->where('slug', 'nda-exam|nda-preparation-app|nda-exam-app|best-nda-app|nda-syllabus|nda-weightage|nda-exam-pattern|nda-cutoff|nda-eligibility|nda-selection-process|nda-salary|nda-books|nda-notes|nda-pyq|nda-mock-test|nda-current-affairs|nda-gk|nda-maths|nda-english|nda-physics|nda-chemistry|nda-biology|nda-history|nda-geography|nda-polity|nda-ssb|nda-medical-test')
    ->name('resources.show');


