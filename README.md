# Laravel Website-Wide Search System

## Setup Instructions
1. Clone repo
2. Run Docker: `docker-compose up -d`
3. Install dependencies: `composer install`
4. Migrate & seed: `php artisan migrate --seed`
5. Serve app: `php artisan serve`

## Search Logic
- Unified search using Laravel Scout (database driver)
- Indexing updates on create/update/delete
- Queue-based index syncing for large datasets

# Install Laravel Scout
composer require laravel/scout

# Install faker for seeding sample content
composer require fakerphp/faker --dev

# Install Laravel queue driver (DB)
php artisan queue:table
php artisan migrate

# Scout Configuration:
    # In .env:
        SCOUT_DRIVER=database
        QUEUE_CONNECTION=database

    # In config/scout.php:
        'driver' => env('SCOUT_DRIVER', 'database'),

## API Endpoints
- `GET /api/search?q=...` — unified search


## Queue & Scheduler
- Queue connection: `database`
- Run queue worker: `php artisan queue:work`
- Scheduler example: daily index import

## Sample Queries
```bash
curl http://127.0.0.1:8000/api/search?q=Accessories&page=1

