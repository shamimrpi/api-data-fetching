<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\ApiService;
use App\Services\StorageService;
use Illuminate\Support\Facades\Log;

class FetchUsersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $chunkSize;

    public function __construct($chunkSize = 100)
    {
        $this->chunkSize = $chunkSize;
    }

    public function handle()
    {
        $apiService = new ApiService();
        $storageService = new StorageService();

        try {
            Log::info('Starting users data fetch job');
            
            $totalUsers = 0;
            $page = 1;
            $hasMoreData = true;

            while ($hasMoreData) {
                $users = $apiService->fetchUsers($page, $this->chunkSize);
                
                if (empty($users)) {
                    $hasMoreData = false;
                    continue;
                }

                $processedUsers = $storageService->processAndStoreUsers($users);
                $totalUsers += count($processedUsers);

                Log::info("Processed page {$page}: " . count($users) . " users");

                // Delay to respect API rate limits
                sleep(1);
                $page++;
            }

            Log::info("Total users fetched and stored: {$totalUsers}");
            
        } catch (\Exception $e) {
            Log::error('Error in FetchUsersJob: ' . $e->getMessage());
            $this->fail($e);
        }
    }

    public function failed(\Throwable $exception)
    {
        Log::error('FetchUsersJob failed: ' . $exception->getMessage());
    }
}