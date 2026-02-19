# Student Management System - Laravel

A simple student management system built with Laravel.

## Installation

1. Ensure you have PHP 8.0+ and Composer installed
2. Install dependencies:
   ```
   composer install
   ```

3. Create `.env` file from `.env.example`:
   ```
   cp .env.example .env
   ```

4. Generate application key:
   ```
   php artisan key:generate
   ```

5. Configure your database in `.env`

6. Run migrations:
   ```
   php artisan migrate
   ```

7. Seed the database (optional):
   ```
   php artisan db:seed
   ```

8. Start the development server:
   ```
   php artisan serve
   ```

Visit `http://localhost:8000` in your browser.

## Features

- View all students
- Add new students
- Edit student information
- Delete students
- Search students by name or email

## Database Schema

The `students` table includes:
- id (Primary Key)
- name
- email
- phone
- date_of_birth
- address
- created_at
- updated_at
