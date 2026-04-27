# Post System

A Laravel-based post management system with role-based access control.

## Features

- User authentication (Register & Login)
- Two roles: **Admin** and **Author**
- Role-based dashboards and permissions
- Post creation, viewing, and deletion

## Roles & Permissions

| Action         | Admin | Author       |
|----------------|-------|--------------|
| Create posts   | ✅    | ✅           |
| View posts     | All   | Own only     |
| Delete posts   | ✅    | ❌           |

## Database Tables

**users**
- id, name, email, password, role (`admin` / `author`), timestamps

**posts**
- id, user_id, title, content, timestamps

## Relationships

- `User` → hasMany `Post`
- `Post` → belongsTo `User`

## Setup

```bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Configure your database in .env
DB_DATABASE=post-sys
DB_USERNAME=root
DB_PASSWORD=

# Run migrations
php artisan migrate

# Start the server
php artisan serve
```

## Routes

| Method | URI                  | Description            | Access        |
|--------|----------------------|------------------------|---------------|
| GET    | /register            | Show register form     | Guest         |
| POST   | /register            | Handle registration    | Guest         |
| GET    | /login               | Show login form        | Guest         |
| POST   | /login               | Handle login           | Guest         |
| POST   | /logout              | Logout                 | Auth          |
| GET    | /admin/dashboard     | Admin dashboard        | Admin only    |
| GET    | /author/dashboard    | Author dashboard       | Author only   |
| GET    | /posts/create        | Create post form       | Auth          |
| POST   | /posts               | Store new post         | Auth          |
| DELETE | /posts/{post}        | Delete a post          | Admin only    |

## Tech Stack

- **Framework:** Laravel 11
- **Auth:** Laravel built-in session auth
- **Database:** MySQL
- **Frontend:** Blade templates (plain CSS, no dependencies)
