<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'api_id',
        'name',
        'username',
        'email',
        'phone',
        'website',
        'company',
        'address',
    ];

    protected $casts = [
        'company' => 'array',
        'address' => 'array',
        'updated_at' => 'datetime:d M Y H:i',
    ];

    /**
     * Search scope for all fields
     */
    public function scopeSearch($query, $searchTerm)
    {
        if (empty($searchTerm)) {
            return $query;
        }

        return $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', "%{$searchTerm}%")
              ->orWhere('email', 'like', "%{$searchTerm}%")
              ->orWhere('username', 'like', "%{$searchTerm}%");
            
            // Search in JSON fields (MySQL specific)
            if (config('database.default') === 'mysql') {
                $q->orWhereRaw("JSON_EXTRACT(company, '$.name') LIKE ?", ["%{$searchTerm}%"])
                  ->orWhereRaw("JSON_EXTRACT(address, '$.city') LIKE ?", ["%{$searchTerm}%"])
                  ->orWhereRaw("JSON_EXTRACT(address, '$.street') LIKE ?", ["%{$searchTerm}%"]);
            }
        });
    }

    /**
     * Filter by city scope
     */
    public function scopeCity($query, $city)
    {
        if (empty($city)) {
            return $query;
        }

        if (config('database.default') === 'mysql') {
            return $query->whereRaw("JSON_EXTRACT(address, '$.city') LIKE ?", ["%{$city}%"]);
        }
        
        return $query;
    }

    /**
     * Filter by company scope
     */
    public function scopeCompany($query, $company)
    {
        if (empty($company)) {
            return $query;
        }

        if (config('database.default') === 'mysql') {
            return $query->whereRaw("JSON_EXTRACT(company, '$.name') LIKE ?", ["%{$company}%"]);
        }
        
        return $query;
    }

    /**
     * Dynamic sorting scope
     */
    public function scopeSortByField($query, $field, $direction = 'asc')
    {
        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'asc';
        }

        switch ($field) {
            case 'id':
                return $query->orderBy('id', $direction);
            
            case 'name':
                return $query->orderBy('name', $direction);
            
            case 'email':
                return $query->orderBy('email', $direction);
            
            case 'username':
                return $query->orderBy('username', $direction);
            
            case 'company':
                // Sort by company name from JSON (MySQL specific)
                if (config('database.default') === 'mysql') {
                    return $query->orderByRaw("JSON_EXTRACT(company, '$.name') {$direction}");
                } else {
                    return $query->orderBy('company', $direction);
                }
            
            case 'city':
                // Sort by city from JSON address (MySQL specific)
                if (config('database.default') === 'mysql') {
                    return $query->orderByRaw("JSON_EXTRACT(address, '$.city') {$direction}");
                } else {
                    return $query->orderBy('address', $direction);
                }
            
            case 'created_at':
                return $query->orderBy('created_at', $direction);
            
            case 'updated_at':
                return $query->orderBy('updated_at', $direction);
            
            default:
                return $query->orderBy('id', $direction);
        }
    }

    /**
     * Get company name from JSON
     */
    public function getCompanyNameAttribute()
    {
        $company = $this->company;
        
        if (is_string($company)) {
            $company = json_decode($company, true);
        }
        
        return $company['name'] ?? null;
    }

    /**
     * Get company catch phrase
     */
    public function getCompanyCatchPhraseAttribute()
    {
        $company = $this->company;
        
        if (is_string($company)) {
            $company = json_decode($company, true);
        }
        
        return $company['catchPhrase'] ?? null;
    }

    /**
     * Get company bs
     */
    public function getCompanyBsAttribute()
    {
        $company = $this->company;
        
        if (is_string($company)) {
            $company = json_decode($company, true);
        }
        
        return $company['bs'] ?? null;
    }

    /**
     * Get city from JSON address
     */
    public function getCityAttribute()
    {
        $address = $this->address;
        
        if (is_string($address)) {
            $address = json_decode($address, true);
        }
        
        return $address['city'] ?? null;
    }

    /**
     * Get street from JSON address
     */
    public function getStreetAttribute()
    {
        $address = $this->address;
        
        if (is_string($address)) {
            $address = json_decode($address, true);
        }
        
        return $address['street'] ?? null;
    }

    /**
     * Get suite from JSON address
     */
    public function getSuiteAttribute()
    {
        $address = $this->address;
        
        if (is_string($address)) {
            $address = json_decode($address, true);
        }
        
        return $address['suite'] ?? null;
    }

    /**
     * Get zipcode from JSON address
     */
    public function getZipcodeAttribute()
    {
        $address = $this->address;
        
        if (is_string($address)) {
            $address = json_decode($address, true);
        }
        
        return $address['zipcode'] ?? null;
    }

    /**
     * Get latitude from JSON address
     */
    public function getLatAttribute()
    {
        $address = $this->address;
        
        if (is_string($address)) {
            $address = json_decode($address, true);
        }
        
        return $address['geo']['lat'] ?? null;
    }

    /**
     * Get longitude from JSON address
     */
    public function getLngAttribute()
    {
        $address = $this->address;
        
        if (is_string($address)) {
            $address = json_decode($address, true);
        }
        
        return $address['geo']['lng'] ?? null;
    }
}