<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class ApiService
{
    protected $client;
    protected $baseUrl;

    public function __construct()
    {
        // JSONPlaceholder API URL
        $this->baseUrl = 'https://jsonplaceholder.typicode.com';
        
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => 30,
            'headers' => [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * JSONPlaceholder API থেকে সব ইউজার fetch করে
     */
    public function fetchAllUsers()
    {
        try {
            Log::info('Fetching all users from JSONPlaceholder API');
            
            $response = $this->client->get('/users');
            
            if ($response->getStatusCode() === 200) {
                $users = json_decode($response->getBody(), true);
                
                Log::info("Successfully fetched " . count($users) . " users from JSONPlaceholder");
               
                
                return $users;
            }
            
        } catch (RequestException $e) {
            Log::error('Failed to fetch from JSONPlaceholder: ' . $e->getMessage());
            
            // Fallback: যদি API fail হয়, তাহলে sample data return করুন
            return $this->getSampleData();
        } catch (\Exception $e) {
            Log::error('Unexpected error fetching from JSONPlaceholder: ' . $e->getMessage());
            return $this->getSampleData();
        }
        
        return [];
    }
    
    /**
     * Sample data for testing (যদি API fail হয়)
     */
    private function getSampleData()
    {
        Log::info('Using sample data as JSONPlaceholder API failed');
        
        return [
            [
                'id' => 1,
                'name' => 'Leanne Graham',
                'username' => 'Bret',
                'email' => 'Sincere@april.biz',
                'address' => [
                    'street' => 'Kulas Light',
                    'suite' => 'Apt. 556',
                    'city' => 'Gwenborough',
                    'zipcode' => '92998-3874',
                    'geo' => ['lat' => '-37.3159', 'lng' => '81.1496']
                ],
                'phone' => '1-770-736-8031 x56442',
                'website' => 'hildegard.org',
                'company' => [
                    'name' => 'Romaguera-Crona',
                    'catchPhrase' => 'Multi-layered client-server neural-net',
                    'bs' => 'harness real-time e-markets'
                ]
            ],
            [
                'id' => 2,
                'name' => 'Ervin Howell',
                'username' => 'Antonette',
                'email' => 'Shanna@melissa.tv',
                'address' => [
                    'street' => 'Victor Plains',
                    'suite' => 'Suite 879',
                    'city' => 'Wisokyburgh',
                    'zipcode' => '90566-7771',
                    'geo' => ['lat' => '-43.9509', 'lng' => '-34.4618']
                ],
                'phone' => '010-692-6593 x09125',
                'website' => 'anastasia.net',
                'company' => [
                    'name' => 'Deckow-Crist',
                    'catchPhrase' => 'Proactive didactic contingency',
                    'bs' => 'synergize scalable supply-chains'
                ]
            ]
        ];
    }
    
    /**
     * API health check
     */
    public function checkApiHealth()
    {
        try {
            $response = $this->client->get('/users/1', ['timeout' => 5]);
            return $response->getStatusCode() === 200;
        } catch (\Exception $e) {
            Log::error('JSONPlaceholder API health check failed: ' . $e->getMessage());
            return false;
        }
    }
}