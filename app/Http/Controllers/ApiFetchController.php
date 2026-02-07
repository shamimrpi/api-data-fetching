<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Jobs\FetchUsersJob;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Services\ApiService;
use App\Services\StorageService;

class ApiFetchController extends Controller
{
    private $apiService;
    private $storageService;
    
    public function __construct()
    {
        $this->apiService = new ApiService();
        $this->storageService = new StorageService();
    }
    
    /**
     * JSONPlaceholder API থেকে ডেটা fetch শুরু করে
     */
    public function startFetching(Request $request)
    {
        try {
            $chunkSize = $request->input('chunk_size', 100);
            $method = $request->input('method', 'sync');
            
            Log::info('Starting JSONPlaceholder API fetch request', [
                'chunk_size' => $chunkSize,
                'method' => $method
            ]);
            
            // Progress cache key
            $progressKey = 'jsonplaceholder_fetch_progress';
            
            if ($method === 'async') {
                // Async processing
                $job = new FetchUsersJob($chunkSize);
                $jobId = $job->dispatch();
                
                Cache::put($progressKey, [
                    'success' => true,
                    'progress' => 10,
                    'message' => 'Starting async fetch from JSONPlaceholder...',
                    'job_id' => $jobId,
                    'total_records' => 0,
                    'timestamp' => now()
                ], now()->addHours(1));
                
                return response()->json([
                    'success' => true,
                    'progress' => 10,
                    'message' => 'Async fetch started from JSONPlaceholder',
                    'job_id' => $jobId
                ]);
            } else {
                // Sync processing - সরাসরি JSONPlaceholder থেকে fetch
                Cache::put($progressKey, [
                    'success' => true,
                    'progress' => 5,
                    'message' => 'Starting sync fetch from JSONPlaceholder API...',
                    'total_records' => 0,
                    'timestamp' => now()
                ], now()->addHours(1));
                
                // Return immediate response, client will poll for progress
                return response()->json([
                    'success' => true,
                    'progress' => 5,
                    'message' => 'Sync fetch started from JSONPlaceholder',
                    'polling' => true
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to start JSONPlaceholder fetch: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to start: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Progress check endpoint
     */
    public function checkProgress(Request $request)
    {
        try {
            $progressKey = 'jsonplaceholder_fetch_progress';
            $progress = Cache::get($progressKey);
            
            if (!$progress) {
                // যদি কোন progress না থাকে, তাহলে নতুন fetch শুরু করুন
                $totalUsers = DB::table('users')->count();
                return response()->json([
                    'success' => true,
                    'progress' => 100,
                    'message' => 'Ready to fetch from JSONPlaceholder. Current users: ' . $totalUsers,
                    'total_records' => $totalUsers,
                    'status' => 'idle'
                ]);
            }
            
            // যদি progress 100 এর কম থাকে, তাহলে simulate progress update
            if ($progress['progress'] < 100) {
                $newProgress = min($progress['progress'] + 20, 100);
                $message = $this->getProgressMessage($newProgress);
                
                $updatedProgress = [
                    'success' => true,
                    'progress' => $newProgress,
                    'message' => $message,
                    'total_records' => $newProgress >= 100 ? DB::table('users')->count() : 0,
                    'timestamp' => now()
                ];
                
                Cache::put($progressKey, $updatedProgress, now()->addHours(1));
                
                // যদি progress 100 হয়, তাহলে actual JSONPlaceholder data fetch করুন
                if ($newProgress >= 100) {
                    $this->fetchActualDataFromJsonPlaceholder();
                }
                
                return response()->json($updatedProgress);
            }
            
            return response()->json($progress);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Progress check failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Progress message generator
     */
    private function getProgressMessage($progress)
    {
        $messages = [
            5 => 'Connecting to JSONPlaceholder API...',
            25 => 'Fetching user data from https://jsonplaceholder.typicode.com/users...',
            45 => 'Processing user data...',
            65 => 'Storing data in local database...',
            85 => 'Finalizing data import...',
            100 => '✅ Successfully fetched data from JSONPlaceholder API!'
        ];
        
        return $messages[$progress] ?? "Processing... {$progress}%";
    }
    
    /**
     * Actual JSONPlaceholder API থেকে ডেটা fetch করে
     */
    private function fetchActualDataFromJsonPlaceholder()
    {
        try {
            Log::info('Fetching actual data from JSONPlaceholder API');
            
            // JSONPlaceholder থেকে ডেটা fetch করুন
            $usersData = $this->apiService->fetchAllUsers();
            
            if (!empty($usersData)) {
                // ডেটা প্রসেস এবং স্টোর করুন
                $processedCount = $this->storageService->processAndStoreUsers($usersData);
                
                Log::info("Successfully fetched {$processedCount} users from JSONPlaceholder");
                
                // Progress update
                $progressKey = 'jsonplaceholder_fetch_progress';
                Cache::put($progressKey, [
                    'success' => true,
                    'progress' => 100,
                    'message' => "✅ Successfully fetched {$processedCount} users from JSONPlaceholder API!",
                    'total_records' => $processedCount,
                    'timestamp' => now(),
                    'redirect' => true,
                    'redirect_url' => route('users.index')
                ], now()->addHours(1));
            }
            
        } catch (\Exception $e) {
            Log::error('Error fetching from JSONPlaceholder: ' . $e->getMessage());
        }
    }
}