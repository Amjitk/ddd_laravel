#!/bin/bash

# Update .env file with correct MySQL credentials
cd /home/c797/projects/techleague/ddd_laravel

# Backup .env
cp .env .env.backup

# Update database credentials
sed -i 's/DB_CONNECTION=.*/DB_CONNECTION=mysql/' .env
sed -i 's/DB_HOST=.*/DB_HOST=127.0.0.1/' .env
sed -i 's/DB_PORT=.*/DB_PORT=3306/' .env
sed -i 's/DB_DATABASE=.*/DB_DATABASE=techleague/' .env
sed -i 's/DB_USERNAME=.*/DB_USERNAME=techleague/' .env
sed -i 's/DB_PASSWORD=.*/DB_PASSWORD=password/' .env

echo "✅ .env file updated successfully!"
echo ""
echo "Database Configuration:"
echo "  DB_CONNECTION=mysql"
echo "  DB_HOST=127.0.0.1"
echo "  DB_PORT=3306"
echo "  DB_DATABASE=techleague"
echo "  DB_USERNAME=techleague"
echo "  DB_PASSWORD=password"
