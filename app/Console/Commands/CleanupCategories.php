<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CleanupCategories extends Command
{
    protected $signature = 'categories:cleanup';
    protected $description = 'Remove duplicate categories per shop and keep only the first one';

    public function handle()
    {
        $this->info('Cleaning up duplicate categories...');

        $duplicates = DB::table('categories')
            ->select('shop_id', 'slug', DB::raw('MIN(id) as keep_id'))
            ->groupBy('shop_id', 'slug')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        $totalRemoved = 0;

        foreach ($duplicates as $dup) {
            $removed = Category::where('shop_id', $dup->shop_id)
                ->where('slug', $dup->slug)
                ->where('id', '!=', $dup->keep_id)
                ->delete();

            $totalRemoved += $removed;
        }

        $this->info("✅ Cleanup finished. Removed {$totalRemoved} duplicates.");
    }
}
