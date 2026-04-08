# Sherazi IT - Official Assessment

> This project showcases improvements and best practices applied to a pre-built Laravel project, including optimized routes, controllers, reports, and authentication.

_Note: The pre-built project required extensive manual setup, so I chose a fresh Laravel install for a cleaner and faster workflow._

## Project Setup

Follow these steps to get the project running locally:

```bash
# 1. Navigate to the project folder
cd sherazi-pos-task

# 2. Install PHP dependencies via Composer
composer install

# 3. Create the environment file
cp .env.example .env

# 4. Generate the application key
php artisan key:generate

# 5. Configure your database credentials in .env
DB_DATABASE=sherazi_pos
DB_USERNAME=root
DB_PASSWORD=

# 6. Run migrations and seed the database
php artisan migrate --seed

# 7. Ensure Redis is running for caching and queues
Update .env: CACHE_STORE=redis, QUEUE_CONNECTION=redis

# 8. Start the development server
php artisan serve
```

## What I Fixed / Improvements

- **Routes:**
    - **Products** (`apiResource`)
        - Search handled in `index` → no extra search route needed
        - Standard CRUD: `index`, `store`, `show`, `update`, `delete`
    - **Orders** (`apiResource`)
        - Filter handled in `index` → no extra filter route needed
        - Standard CRUD: `index`, `store`
    - **Reports** (separate, with `auth:sanctum` middleware)
        - `sales-report`, `dashboard-report`

- **Product Controller**
    - **Index (List) Method**
        - Solved `N+1 problem` using eager loading
        - Added `pagination`
        - Implemented `Redis caching`
        - Integrated `search` functionality
    - **Store Method**
        - Uses `ProductRequest` for validation
    - **Other Improvements**
        - Wrapped all methods in `try-catch` for error handling
        - Returns structured `success/error` responses
        - Removed `salesReport` and `dashboard` methods to keep the controller focused only on products
        - Added `show`, `update`, and `delete` methods to complete CRUD

- **Order Controller**
    - **Index (List) Method**
        - Solved `N+1 problem` using eager loading
        - Added `pagination`
        - Integrated `status` filter
    - **Store Method**
        - Uses `OrderRequest` for validation
        - Uses `DB::transaction` to ensure data consistency
        - Optimized queries by fetching products using `whereIn`
        - Used `keyBy` for efficient product lookup
        - Handles partial failures by skipping invalid items
        - Tracks failed items with reasons (not found / insufficient stock)
        - Updates total amount after processing items
        - Returns success response (including partial success)
    - **Other Improvements**
        - Wrapped all methods in `try-catch` for error handling
        - Returns structured `success/error` responses
        - Removed `filterByStatus` and handled filtering in index to avoid duplication and improve efficiency

- **Report Controller**

    _Note: Moved salesReport and dashboard from ProductController to ReportController for separation of concerns._
    - **Sales Report**
        - Used `OrderItem` with eager loading instead of looping orders (solved N+1)
        - Added `pagination`
        - Handled null safety using optional chaining (`?->`)
        - Formatted total with `round()`

    - **Dashboard Report**
        - Implemented `Redis caching`
        - Used aggregate methods: `count`, `sum`
        - Calculated revenue only for `completed` orders

- **Migration**
    - Indexed product fields: `name`, `sold_count`
    - Indexed category fields: `name`
    - Indexed customer fields: `name`, `phone`
    - Indexed order fields: `status`

- **Additional Improvements**
    - Added helper functions (`serverError`, `validateError`, `messageResponse`, `entityResponse`, `cPaginate`)
    - Implemented authentication using `sanctum`and routes: `login`, `logout`
    - Only authenticated users can access `report` routes

    _Note: The Postman collection at `Sherazi IT.postman_collection.json`._
