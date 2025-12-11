Task Management API (Laravel 12 + Postgres + Redis + Docker)
============================================================

Backend-only task management system with role-based access control, Sanctum token auth, Redis caching, and activity logging (Spatie).

Requirements
------------
- Docker + Docker Compose
- PHP 8.3+ and Composer (if running outside Docker)

Quick Start (Docker)
--------------------
1. Copy env: `cp .env.example .env`
2. Bring services up: `docker compose up --build -d`
3. Generate key: `docker compose exec app php artisan key:generate`
4. Migrate & seed roles/admin: `docker compose exec app php artisan migrate --seed`
5. Login/register via API (Sanctum). Auth endpoints are rate-limited (login 5/min, register 3/min by IP).

Configuration
-------------
Key env vars to review in `.env`:
- `DB_CONNECTION=pgsql`, `DB_HOST=db`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `REDIS_HOST=cache`,`REDIS_PASSWORD`
- `APP_URL`, `SANCTUM_STATEFUL_DOMAINS` (if needed)
- `ADMIN_EMAIL`, `ADMIN_PASSWORD` (used by seeder)

API Overview
------------
- Auth (prefix `/api/auth`, throttled):
  - `POST /login`, `POST /register`, `POST /logout`, `GET /me`
- Users (requires `users.manage`):
  - `GET /api/users`, `POST /api/users`, `GET /api/users/{id}`, `PUT/PATCH /api/users/{id}`, `DELETE /api/users/{id}`
- Tasks (requires `tasks.view` or higher):
  - `GET /api/tasks` (filters: `status`, `assigned_to`, `created_by`, `due_from`, `due_to`, `search`, `per_page`)
  - `POST /api/tasks`, `GET /api/tasks/{id}`, `PUT/PATCH /api/tasks/{id}`, `DELETE /api/tasks/{id}`
- Activity Logs (requires `users.manage`):
  - `GET /api/activity-logs` (filters: `log_name`, `causer_id`, `subject_type`, `search`, `per_page`)

Roles & Permissions
-------------------
- `admin`: all permissions (via Gate::before)
- `user`: can view/create tasks by default
- Permissions seeded: `tasks.view`, `tasks.create`, `tasks.update`, `tasks.delete`, `tasks.manage`, `users.manage`

Caching
-------
- Redis-backed caches with tags:
  - Task listings
  - User listings
  - Activity log listings
- Cache is flushed via observers on create/update/delete of tasks and users.

Security & Logging
------------------
- Sanctum token auth; all mutating endpoints behind `auth:sanctum`.
- Validation on all requests via FormRequests.
- Policies on tasks/users/activity logs enforce role/ownership rules.
- Rate limiting on login/register.
- Activity logging (Spatie) for audit; accessible via `/api/activity-logs`.

Docker Services
---------------
- `app`: php-fpm
- `nginx`: serves `/public`
- `db`: Postgres
- `cache`: Redis

Postman Collection
------------------
- Import collection from `docs/postman/`.
