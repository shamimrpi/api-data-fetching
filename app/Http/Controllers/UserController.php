<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->search($searchTerm);
        }

        // Filter by city
        if ($request->has('city') && !empty($request->city)) {
            $query->city($request->city);
        }

        // Filter by company
        if ($request->has('company') && !empty($request->company)) {
            $query->company($request->company);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        
        $query->sortByField($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 50);
        $users = $query->paginate($perPage);

        // Process users data with decoded JSON
        $processedUsers = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'api_id' => $user->api_id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'phone' => $user->phone,
                'website' => $user->website,
                'company' => $this->decodeJsonField($user->company),
                'address' => $this->decodeJsonField($user->address),
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ];
        });

     

        return view('users.index', [
            'users' => $users,
            'processedUsers' => $processedUsers,
            'total_users' => User::count(),
            'last_updated' => User::max('updated_at'),
        ]);
    }

    /**
     * JSON field decode করার helper method
     */
    private function decodeJsonField($field)
    {
        if (is_null($field)) {
            return [];
        }
        
        if (is_array($field)) {
            return $field;
        }
        
        if (is_string($field)) {
            $decoded = json_decode($field, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        
        // Parse JSON fields for display
        $userDetails = [
            'id' => $user->id,
            'api_id' => $user->api_id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'website' => $user->website,
            'company' => $this->decodeJsonField($user->company),
            'address' => $this->decodeJsonField($user->address),
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ];

        // dd($userDetails); // Debugging purpose, remove this line in production

        return view('users.show', [
            'user' => $user,
            'userDetails' => $userDetails
        ]);
    }

    public function fetchData()
    {
        $totalUsers = User::count();
        return view('users.fetch', compact('totalUsers'));
    }
    
    /**
     * Export users to CSV
     */
    public function export(Request $request)
    {
        $query = User::query();
        
        if ($request->has('search') && !empty($request->search)) {
            $query->search($request->search);
        }
        
        $users = $query->get();
        
        // Process users for export
        $processedUsers = $users->map(function ($user) {
            $company = $this->decodeJsonField($user->company);
            $address = $this->decodeJsonField($user->address);
            
            return [
                'ID' => $user->id,
                'Name' => $user->name,
                'Username' => $user->username,
                'Email' => $user->email,
                'Phone' => $user->phone,
                'Website' => $user->website,
                'Company' => $company['name'] ?? null,
                'Company Catch Phrase' => $company['catchPhrase'] ?? null,
                'Company BS' => $company['bs'] ?? null,
                'Street' => $address['street'] ?? null,
                'Suite' => $address['suite'] ?? null,
                'City' => $address['city'] ?? null,
                'Zipcode' => $address['zipcode'] ?? null,
                'Latitude' => $address['geo']['lat'] ?? null,
                'Longitude' => $address['geo']['lng'] ?? null,
                'Created At' => $user->created_at->format('Y-m-d H:i:s'),
                'Updated At' => $user->updated_at->format('Y-m-d H:i:s'),
            ];
        });
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users_' . date('Y-m-d_H-i-s') . '.csv"',
        ];
        
        $callback = function() use ($processedUsers) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            if (count($processedUsers) > 0) {
                fputcsv($file, array_keys($processedUsers[0]));
            }
            
            // Add data rows
            foreach ($processedUsers as $user) {
                fputcsv($file, $user);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}