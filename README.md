# Money Tracker API

This is the backend API for the Money Tracker application built with Laravel.

## Features

- User management (create, view)
- Wallet management (create, view, calculate balance)
- Transaction management (income & expense)
- OpenAPI/Swagger documentation for API endpoints

## Installation

1. Clone the repository:

```bash
git clone https://github.com/HILLARYOKELLOH/moneyTracker.git
cd moneyTracker

#Install dependencies
composer install

#Copy .env file and set up database
cp .env.example .env for linux and copy .env.example .env for windows
php artisan key:generate
#Run migrations
php artisan migrate

#Generate Swagger documentation
# php artisan l5-swagger:generate

#Your API will now be available at
http://localhost:8000

#Swagger documentation is available at
http://localhost:8000/api/documentation

## Author
Hillary Okello
