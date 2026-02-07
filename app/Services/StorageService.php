<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StorageService
{
    public function processAndStoreUsers(array $usersData)
    {
        $processedUsers = [];
        
        DB::beginTransaction();

        try {
            foreach ($usersData as $userData) {
                $processedUser = $this->processSingleUser($userData);
                
                if ($processedUser) {
                    $processedUsers[] = $processedUser;
                }
            }

            DB::commit();
            Log::info('Successfully stored ' . count($processedUsers) . ' users');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to store users: ' . $e->getMessage());
            throw $e;
        }

        return $processedUsers;
    }

    private function processSingleUser(array $userData)
    {
        try {
            // Validate required fields
            if (empty($userData['id']) || empty($userData['name']) || empty($userData['email'])) {
                Log::warning('User data missing required fields', $userData);
                return null;
            }

            // Prepare data for storage
            $userAttributes = [
                'api_id' => $userData['id'],
                'name' => $userData['name'],
                'username' => $userData['username'] ?? '',
                'email' => $userData['email'],
                'phone' => $userData['phone'] ?? null,
                'website' => $userData['website'] ?? null,
                'company' => json_encode($userData['company'] ?? []),
                'address' => json_encode($userData['address'] ?? []),
            ];

            // Use upsert to handle duplicates
            User::updateOrCreate(
                ['api_id' => $userAttributes['api_id']],
                $userAttributes
            );

            return $userAttributes;

        } catch (\Exception $e) {
            Log::error('Error processing user: ' . $e->getMessage(), [
                'user_data' => $userData
            ]);
            return null;
        }
    }

    public function getStats()
    {
        return [
            'total_users' => User::count(),
            'latest_update' => User::max('updated_at'),
        ];
    }
}