<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\FetchUsersJob;

class FetchDataCommand extends Command
{
    protected $signature = 'data:fetch {resource=users} {--chunk=100} {--async}';
    protected $description = 'Fetch data from external API';

    public function handle()
    {
        $resource = $this->argument('resource');
        $chunkSize = (int) $this->option('chunk');
        $async = $this->option('async');

        $this->info("Fetching {$resource} data...");

        if ($async) {
            FetchUsersJob::dispatch($chunkSize);
            $this->info('Data fetching job dispatched to queue.');
        } else {
            $job = new FetchUsersJob($chunkSize);
            $job->handle();
            $this->info('Data fetched successfully.');
        }

        $this->info('Operation completed.');
    }
}