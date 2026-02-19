# Quick Start Guide

## Prerequisites

- PHP 8.0 or higher
- Composer
- SQLite (or MySQL/PostgreSQL)

## Installation Steps

### 1. Install Dependencies

```bash
cd C:\Users\1\Desktop\Laravel
composer install
```

### 2. Setup Environment

Copy the example environment file:
```bash
copy .env.example .env
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Create Database

The project is configured to use SQLite by default. The database file will be created automatically.

Alternatively, if you want to use MySQL, update your `.env` file:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Seed Sample Data (Optional)

```bash
php artisan db:seed
```

This will create 5 sample students in the database.

### 7. Start Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Using the Application

### Homepage
Visit the welcome page with information about the system.

### View All Students
- Navigate to "All Students" in the menu
- See all students in a paginated table
- Use the search box to find students by name or email

### Add New Student
- Click "Add New Student" in the menu
- Fill in the student form
- Click "Create Student" to save

### View Student Details
- Click "View" button next to any student
- See all student information

### Edit Student
- Click "Edit" button
- Modify the information
- Click "Update Student" to save

### Delete Student
- Click "Delete" button and confirm
- Student will be removed from the system

## API Routes

The following routes are available:

| Method | Route | Action |
|--------|-------|--------|
| GET | /students | List all students |
| GET | /students/create | Show create form |
| POST | /students | Store new student |
| GET | /students/{id} | Show student details |
| GET | /students/{id}/edit | Show edit form |
| PUT/PATCH | /students/{id} | Update student |
| DELETE | /students/{id} | Delete student |

## Form Validation Rules

When creating or updating a student:

- **Name**: Required, string, max 255 characters
- **Email**: Required, valid email format, unique (except when editing own record)
- **Phone**: Optional, string, max 20 characters
- **Date of Birth**: Optional, valid date format
- **Address**: Optional, string

## Database Schema

### Students Table

| Column | Type | Constraints |
|--------|------|-------------|
| id | Integer | Primary Key, Auto Increment |
| name | String(255) | Not Null |
| email | String(255) | Not Null, Unique |
| phone | String(20) | Nullable |
| date_of_birth | Date | Nullable |
| address | Text | Nullable |
| created_at | Timestamp | Auto |
| updated_at | Timestamp | Auto |

## Troubleshooting

### Port 8000 already in use
```bash
php artisan serve --port=8001
```

### Database not found
Make sure the database directory exists:
```bash
mkdir database
```

### Permission errors on Windows
You may need to run your terminal as Administrator.

### Clear cached files
```bash
php artisan cache:clear
php artisan config:clear
```

## Customization

### Change Database Driver

Edit `.env`:
- SQLite: `DB_CONNECTION=sqlite`
- MySQL: `DB_CONNECTION=mysql`
- PostgreSQL: `DB_CONNECTION=pgsql`

### Add More Features

To add more functionality, you can:
1. Create new migrations for additional tables
2. Create new models for data entities
3. Create new controllers for handling business logic
4. Create new views for UI

### Styling

The application uses inline CSS in `resources/views/app.blade.php`. You can modify the styles or integrate TailwindCSS/Bootstrap for more advanced styling.

## Next Steps

1. Customize the styling to match your brand
2. Add authentication if needed
3. Add file upload for student photos
4. Add reports and exports functionality
5. Deploy to a production server
