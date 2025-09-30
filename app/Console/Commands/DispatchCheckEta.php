<?php
namespace App\Console\Commands;

use App\Jobs\CheckEtaJob;
use Illuminate\Console\Command;

class DispatchCheckEta extends Command
{
    protected $signature   = 'orders:check-eta';
    protected $description = 'Dispatch the job to check order ETAs and send alerts';

    public function handle(): int
    {
        CheckEtaJob::dispatch();

        $this->info('CheckEtaJob dispatched successfully.');

        return self::SUCCESS;
    }
}
