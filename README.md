# TAU-SEN 305 Holiday Assignment: Multi-User Blog

- Name: Oladoye Micheal
- Matric no: 2410mss051
- PHP 8.1, Laravel 10, MySQL, php-open-source-saver/jwt-auth

## Setup
1. `composer install`
2. `copy .env.example .env`, then set `DB_DATABASE=blog` and create that database
3. `php artisan key:generate` and `php artisan jwt:secret`
4. `php artisan migrate --seed`
5. `php artisan serve`

Demo login: demo@example.com / password

## API (/api/v1)
Send `Accept: application/json`. Protected routes need `Authorization: Bearer <token>`.

- Public: GET /categories, GET /posts?category=&search=, GET /posts/{id}
- Auth: POST /auth/register, /auth/login, /auth/refresh, /auth/logout, GET /auth/me
- Protected: POST /posts, PUT/PATCH/DELETE /posts/{id}, POST /posts/{id}/comments, DELETE /comments/{id}

## Note
Laravel 10 no longer receives security updates; this project is for local coursework only.
