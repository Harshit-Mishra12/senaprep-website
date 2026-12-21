<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\GeminiQuizService;

class GenerateCurrentAffairsQuiz extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'current-affairs:generate-quiz
                            {--limit=50 : Maximum number of news items to process}
                            {--category= : Specific category to process}
                            {--force : Force regenerate existing quiz_data}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate UPSC NDA/CDS MCQs for current affairs using Google Gemini AI';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $limit = (int)$this->option('limit');
        $category = $this->option('category');
        $force = (bool)$this->option('force');

        $this->info("Starting Gemini AI MCQ generation (Limit: {$limit})...");

        $query = DB::connection('senaprep_backend')
            ->table('current_affairs');

        if (!$force) {
            $query->where(function ($q) {
                $q->whereNull('quiz_data')
                  ->orWhere('quiz_data', '')
                  ->orWhere('quiz_data', 'null');
            });
        }

        if ($category) {
            $query->where('category', 'LIKE', "%{$category}%");
        }

        $items = $query->orderBy('event_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();

        if ($items->isEmpty()) {
            $this->info('No current affairs items found requiring quiz generation.');
            return 0;
        }

        $this->info("Found {$items->count()} items to process. Generating MCQs...");

        $successCount = 0;
        $failedCount = 0;

        foreach ($items as $index => $item) {
            $this->line(sprintf(
                "[%d/%d] Processing ID %d: %s",
                $index + 1,
                $items->count(),
                $item->id,
                \Illuminate\Support\Str::limit($item->title, 60)
            ));

            $mcq = GeminiQuizService::generateMcq(
                $item->title,
                $item->summary,
                $item->category ?? 'National',
                $item->subcategory ?? ''
            );

            if ($mcq) {
                DB::connection('senaprep_backend')
                    ->table('current_affairs')
                    ->where('id', $item->id)
                    ->update([
                        'quiz_data' => json_encode($mcq, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'updated_at' => now(),
                    ]);

                $this->info("   ✓ MCQ generated: " . \Illuminate\Support\Str::limit($mcq['question'], 70));
                $successCount++;
            } else {
                $this->warn("   ✗ Failed to generate MCQ for ID {$item->id}");
                $failedCount++;
            }

            // Respect Gemini Free Tier RPM (max 15 RPM -> 2.5 second delay)
            if ($index + 1 < $items->count()) {
                usleep(2200000); // 2.2 seconds
            }
        }

        $this->newLine();
        $this->info("Done! Successfully generated: {$successCount}, Failed: {$failedCount}");
        return 0;
    }
}
