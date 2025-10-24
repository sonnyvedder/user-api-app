# User API Service

A RESTful Laravel 12 API for managing users.  
Supports user creation with email delivery, role-based access control, and listing users with per-record edit permissions.

---

## Architecture Overview

| Component | Description |
|------------|--------------|
| **Laravel 12 (PHP 8.3)** | Core API and business logic |
| **PostgreSQL 17** | Main database |
| **FrankenPHP + Supervisor** | High-performance runtime and process manager |
| **Docker Compose** | Container orchestration (PHP + Nginx + Postgres) |
| **Sanctum / JWT** | API authentication |
| **Mail** | Email sending on user creation |

---

## Features

- ✅ Create new user (with automatic email sending)  
- ✅ List all users with their roles and edit permissions  
- ✅ Token-based authentication (Sanctum / JWT)  
- ✅ Containerized with Docker for easy setup  
- ✅ Ready for CI/CD and queue integration  

---

## Quick Start (Docker)

```bash
# Clone repository
git clone https://github.com/yourname/user-api.git
cd user-api

# Build and start containers
docker-compose up -d --build

# Access PHP container
docker exec -it user-api-php bash

# Run migrations and seeders
php artisan migrate --seed

# Start Octane through Supervisor (auto-run inside container)
supervisord -c /etc/supervisor/conf.d/supervisord.conf

Access API via → http://localhost:8081/api/users

# API Endpoints
Method	Endpoint	Description	Auth
POST	/api/users	Create new user & send email - Yes
GET	/api/users	List users with role & edit flag - Yes

# Environment Variables (.env)
APP_NAME=UserAPI
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=pgsql
DB_HOST=user-api-db
DB_PORT=5432
DB_DATABASE=user_api
DB_USERNAME=postgres
DB_PASSWORD=secret

MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_FROM_ADDRESS=no-reply@userapi.com

# Running Tests
# Standard PHPUnit
php artisan test
# Or Pest tests
./vendor/bin/pest

# API Documentation (Swagger / Postman)
Swagger UI → http://localhost:8081/api/documentation
Postman Collection → postman/UserAPI.postman_collection.json

# Developer Notes
Use queue:work for email dispatch if Redis is available
Add spatie/laravel-permission for advanced role management
Supports future integration with Kafka / Redis / ElasticSearch

- Author: Sonny Fitriawan
- Version: 1.0.0
- Contact: sonny@example.com
