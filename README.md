📌 Task Management API – Setup Guide
🚀 Requirements

PHP >= 8.1

Composer

MySQL or PostgreSQL database

Laravel 10+

Node.js & npm (only if using front-end, optional)  

⚙️ Installation Steps

1-Clone Repository

    git clone https://github.com/mohamedhasona61/Softxpert.git
    cd task-management-api

2-Install Dependencies

    composer install

3-Environment Setup

Copy .env.example → .env

    cp .env.example .env

4-Generate App Key
    php artisan key:generate

5-Run Migrations & Seeders
    php artisan migrate --seed
    This creates:

    Manager: manager@example.com / password

    User: user@example.com / password 

6-Serve the Application 
    php artisan serve
