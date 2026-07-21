# Product Management System

A full-stack Product Management System with a PHP backend API and a Vue frontend UI. The application supports JWT authentication and CRUD operations for product management.


## Requirements

- Docker & Docker Compose (recommended)
- PHP 8.1+ and Composer
- MySQL 8+
- Node.js and npm (for frontend local development)

## Getting Started

### Option 1: Run locally without Docker

1. Create a MySQL database named `jenis_test`.
2. Update `Backend-php/config/db.php` if your local MySQL credentials differ.

Start the backend:

```bash
cd Backend-php
composer install
php migrate.php
php -S localhost:8000
```

Start the frontend:

```bash
cd ../frontend-vue
npm install
npm run serve
```

### Option 2: Run with Docker

From the project root:

```bash
docker-compose up --build
```

Open the application in your browser:

- Frontend UI: http://localhost:3001
- Backend API: http://localhost:8000

MySQL credentials inside Docker:

- Host: db
- User: root
- Password: root
- Database: jenis_test


## Default Admin Login

- Email: `admin@test.com`
- Password: `admin123`

## API Endpoints

### Authentication

- `POST /auth/login` — Login and acquire a JWT token.

### Products

- `GET /products` — List all products
- `GET /products/search?q={query}` — Search products by keyword
- `POST /products` — Create a new product (requires authorization)
- `PUT /products/{id}` — Update a product (requires authorization)
- `DELETE /products/{id}` — Delete a product (requires authorization)

Protected endpoints require the header:

```http
Authorization: Bearer <your_jwt_token>
```

## Notes

- Database configuration is stored in `Backend-php/config/db.php`.
- The JWT secret is hardcoded in `Backend-php/src/AuthController.php`; change it before production.
