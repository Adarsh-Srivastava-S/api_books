# Laravel Books API

A RESTful backend API built with **Laravel 11**, **MySQL**, and **JWT Authentication**. Implements a complete Books management system with authentication, CRUD operations, soft delete, pagination, and search.

---

## Tech Stack

- PHP 8.2+
- Laravel 11
- MySQL 8.0+
- JWT Auth (`tymon/jwt-auth`)

---

## Installation Steps

### 1. Clone / Extract the project

```bash
git clone https://github.com/your-username/laravel-books-api.git
cd laravel-books-api
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_books_api
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

## Database Setup

### Option A — Migrations + Seeder (recommended)

```bash
# Create the database first
mysql -u root -p -e "CREATE DATABASE laravel_books_api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run migrations
php artisan migrate

# Seed sample data
php artisan db:seed
```

### Option B — SQL Dump

```bash
mysql -u root -p laravel_books_api < database/dump.sql
```

---

## JWT Setup

```bash
php artisan jwt:secret
```

This generates `JWT_SECRET` in your `.env`. Optional JWT settings in `.env`:

```env
JWT_TTL=60          # Token expiry in minutes (default: 60)
JWT_REFRESH_TTL=20160  # Refresh window in minutes (default: 2 weeks)
JWT_ALGO=HS256
```

---

## Running the Server

```bash
# Create storage symlink for cover images
php artisan storage:link

# Start dev server
php artisan serve
```

API is available at: `http://localhost:8000/api`

---

## API Documentation

All responses follow this JSON structure:

```json
{
  "success": true | false,
  "message": "Human-readable message",
  "data": { ... }
}
```

### Authentication Header

Protected routes require:
```
Authorization: Bearer <your_jwt_token>
```

---

### Auth Endpoints

#### `POST /api/auth/register`

Register a new user.

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}
```

**Response `201`:**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": { "id": 1, "name": "John Doe", "email": "john@example.com" }
}
```

---

#### `POST /api/auth/login`

Login and receive JWT token.

**Request Body:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response `200`:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "token": "eyJ0eXAiOiJKV1Qi...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": { "id": 1, "name": "John Doe", "email": "john@example.com" }
  }
}
```

---

#### `GET /api/auth/profile` 🔒

Get authenticated user's profile.

**Response `200`:**
```json
{
  "success": true,
  "message": "Profile fetched successfully",
  "data": { "id": 1, "name": "John Doe", "email": "john@example.com", "created_at": "..." }
}
```

---

#### `POST /api/auth/logout` 🔒

Invalidate the current JWT token.

---

### Books Endpoints (all protected 🔒)

#### `GET /api/books`

List books with pagination and search.

**Query Parameters:**

| Parameter  | Type   | Default      | Description                         |
|------------|--------|--------------|-------------------------------------|
| page       | int    | 1            | Page number                         |
| per_page   | int    | 10           | Results per page (max 100)          |
| search     | string | —            | Search by title or author           |
| author     | string | —            | Filter by author name               |
| sort_by    | string | created_at   | Field to sort by                    |
| sort_order | string | desc         | `asc` or `desc`                     |

**Response `200`:**
```json
{
  "success": true,
  "message": "Books fetched successfully",
  "data": [ { "id": 1, "title": "Clean Code", ... } ],
  "meta": {
    "current_page": 1,
    "per_page": 10,
    "total": 5,
    "last_page": 1
  }
}
```

---

#### `POST /api/books`

Create a new book. Supports `multipart/form-data` for cover image upload.

**Fields:**

| Field          | Type    | Required |
|----------------|---------|----------|
| title          | string  | ✅        |
| author         | string  | ✅        |
| price          | decimal | ✅        |
| published_date | date    | ✅        |
| cover_image    | file    | ❌        |

---

#### `GET /api/books/{id}`

Fetch a single book.

---

#### `PUT /api/books/{id}`

Update a book. All fields are optional (partial update supported).

---

#### `DELETE /api/books/{id}`

Soft delete a book (`_deleted = 1`). The record is NOT physically removed.

---

## Error Responses

| Status | Meaning              |
|--------|----------------------|
| 401    | Unauthenticated / invalid token |
| 404    | Resource not found   |
| 422    | Validation failed    |
| 500    | Server error         |

**Validation Error Example:**
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email has already been taken."],
    "price": ["The price field is required."]
  }
}
```

---

## Postman Collection

Import `postman_collection.json` into Postman. The collection automatically saves the JWT token after login via a test script.

---

## Demo Credentials (after seeding)

```
Email:    admin@example.com
Password: password123
```

---

## Security Features

- Passwords hashed with `bcrypt` via `Hash::make()`
- JWT tokens verified on every protected request via middleware
- All inputs validated with Laravel Validator
- Eloquent ORM used throughout (prevents SQL injection)
- Soft delete preserves data integrity
- Proper HTTP status codes returned
