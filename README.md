# Simple Task Manager (Laravel + Blade)

A minimal and clean Task Manager application built with Laravel and Blade. No authentication required — anyone can add, view, and delete tasks instantly.

## Preview
![Task Manager Preview](./public/preview_img.png)

## Features
- Add new tasks
- View all tasks
- Delete any task
- Beautiful & responsive UI with Tailwind CSS
- Success messages & delete confirmation
- Zero authentication (public access)

## Tech Stack
- Laravel (10/11)
- Blade Templates
- Tailwind CSS (via CDN)
- MySQL
- Eloquent ORM

## Requirements
- PHP ≥ 8.1
- Composer
- MySQL or any Laravel-supported database
- Node.js & NPM (optional, not used here)

## Installation

```bash
# 1. clone project
cd task-manager_app

# 2. install composer
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager_app
DB_USERNAME=root
DB_PASSWORD=

# 6. Run migrations
php artisan migrate:fresh

# 7. Start the server
php artisan serve