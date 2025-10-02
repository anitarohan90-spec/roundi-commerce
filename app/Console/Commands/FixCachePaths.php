<?php

// namespace App\Console\Commands;

// use Illuminate\Console\Command;
// use Illuminate\Support\Facades\Artisan;
// use Illuminate\Support\Facades\File;

// class FixCachePaths extends Command
// {
//     /**
//      * The name and signature of the console command.
//      *
//      * @var string
//      */
//     protected $signature = 'fix:cache-paths';

//     /**
//      * The console command description.
//      *
//      * @var string
//      */
//     protected $description = 'Ensure Laravel cache directories exist and refresh caches (config, route, view, event)';

//     /**
//      * Execute the console command.
//      */
//     public function handle()
//     {
//         $paths = [
//             storage_path('framework/views'),
//             storage_path('framework/cache'),
//             storage_path('framework/sessions'),
//             storage_path('framework/testing'),
//         ];

//         foreach ($paths as $path) {
//             if (! File::exists($path)) {
//                 File::makeDirectory($path, 0775, true);
//                 $this->info("✅ Created missing directory: {$path}");
//             } else {
//                 $this->line("✔ Directory exists: {$path}");
//             }
//         }

//         $this->newLine();
//         $this->info('♻ Clearing and regenerating caches...');

//         Artisan::call('config:clear');
//         Artisan::call('route:clear');
//         Artisan::call('view:clear');
//         Artisan::call('event:clear');
//         Artisan::call('cache:clear');

//         Artisan::call('config:cache');
//         Artisan::call('route:cache');
//         Artisan::call('event:cache');

//         $this->newLine();
//         $this->info('🎉 All cache paths fixed and caches refreshed!');
//         return self::SUCCESS;
//     }
// }
