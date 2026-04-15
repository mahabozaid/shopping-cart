#!/bin/sh

# Copy .env from example if it doesn't exist
if [ ! -f .env ]; then
    echo "Creating .env from .env.example..."
    cp .env.example .env
fi

# Ensure vendor directory exists
if [ ! -d vendor ]; then
    echo "Vendor directory not found, installing dependencies..."
    composer install --no-interaction --no-progress
fi

# Generate APP_KEY if it is empty in .env
if ! grep -q "^APP_KEY=base64:" .env; then
    echo "Generating application key..."
    php artisan key:generate
fi

# Try to run migrations
echo "Running migrations..."
php artisan migrate --force

# Seed if empty
COUNT=$(php artisan tinker --execute="echo \Modules\Product\Models\Product::count();")
if [ "$COUNT" -eq 0 ]; then
    echo "Seeding database..."
    php artisan db:seed --force
fi

php artisan products:sync-embeddings
# Clear all caches to avoid local host "leaks"
echo "Clearing caches..."
php artisan optimize:clear

# Execute the main container process (e.g., php-fpm)
echo "Starting application process: $@"
exec "$@"