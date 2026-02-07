# Laravel Data Fetching System

A Laravel application that fetches user data from the JSONPlaceholder API, stores it in the database, and displays it in a clean interface.

## Features

✅ Large dataset handling
✅ API rate limit management
✅ Memory optimization
✅ Background processing
✅ Search and pagination
✅ Responsive design
✅ Error handling

## Installation

### 1. Requirement Softwares
- PHP 8.2+
- Composer
- MySQL 5.7+
- Node.js (optional)

### 2. Clone and setup
```bash
git clone https://github.com/shamimrpi/api-data-fetching
cd api-data-fetching
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Large Data Fetching, Storage & Optimization

✅ External data is fetched from the JSONPlaceholder API using a dedicated ApiService.

✅ Data fetching is executed via an Artisan command to avoid request timeouts.

✅ API calls are wrapped in retry and exception handling with graceful fallbacks.

✅ Data is processed and stored using a StorageService with:

✅ Database transactions for consistency

✅ updateOrCreate / upsert logic to prevent duplicates

✅ Frequently queried columns are indexed to improve performance.

✅ Pagination is used in the UI to efficiently display large datasets.

### Challenges & Solutions

✅ Challenge: Handling API failures and unstable network conditions

✅ Solution: Implemented try-catch blocks, retry logic, and fallback sample data.

✅ Challenge: Preventing duplicate records during repeated fetch operations

✅ Solution: Used a unique API identifier and upsert-based storage.

✅ Challenge: Managing large datasets without performance issues

✅ Solution: Background processing via Artisan commands, batch operations, and database indexing.