<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ClassifyCurrentAffairs extends Command
{
    protected $signature = 'classify:current-affairs';
    protected $description = 'Classify subcategories for all current affairs items in the database';

    public function handle()
    {
        $this->info('Starting Current Affairs Subcategory Classification...');
        
        $items = DB::connection('senaprep_backend')->table('current_affairs')->get();
        $updated = 0;

        foreach ($items as $item) {
            $sub = FetchCurrentAffairs::classifySubcategory($item->category, $item->title, $item->summary);
            DB::connection('senaprep_backend')
                ->table('current_affairs')
                ->where('id', $item->id)
                ->update(['subcategory' => $sub]);
            $updated++;
        }

        $this->info("Successfully classified {$updated} current affairs items!");
        return 0;
    }
}
