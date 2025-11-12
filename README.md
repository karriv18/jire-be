<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Project Setup

### 1. Create the Database

#### Make sure PostgreSQL (or MySQL) is installed and running.

- CREATE DATABASE hipe_hris; 

### 2. Configure the .env file

- DB_CONNECTION=pgsql
- DB_HOST=your_host
- DB_PORT=your_port
- DB_DATABASE=hipe_hris
- DB_USERNAME=your_username
- DB_PASSWORD=your_password

### 3. Use the migration files 

- php artisan migrate:fresh



# Entity Relationship Diagram (ERD)

## Project 
- INT id primary key
- VARCHAR (255) name 
- VARCHAR (255) status
- TIMESTAMP created_at?
- TIMESTAMP updated_at?
- VARCHAR (255) title?
- BOOLEAN is_active?
- DATE start_date? 
- DATE expiration_date?

## Sprint
- INT id primary key 
- VARCHAR (255) name
- VARCHAR (255) description
- VARCHAR (255) title
- VARCHAR (255) status
- INT project_id FK project
- TIMESTAMP (255) created_at?
- TIMESTAMP (255) updated_at?
- BOOLEAN is_active?
- DATE start_date?
- DATE expiration_date? 

## Tasks
- INT id primary 
- VARCHAR (255) name
- VARCHAR (255) description
- VARCHAR (255) status
- VARCHAR (255) user_type
- INT employee_id FK users
- TIMESTAMP (255) created_at?
- TIMESTAMP (255) updated_at?
- VARCHAR (255) title?
- INT story_points
- VARCHAR (255) comments
- INT sprint_id FK sprint?
- INT project_id FK project?
 
## Teams 
- INT id primary 
- VARCHAR (255) name
- VARCHAR (255) description
- TIMESTAMP created_at?
- TIMESTAMP updated_at?

## Users
- INT id primary 
- VARCHAR (255) name
- VARCHAR (255) email
- TIMESTAMP email_verified_at? 
- VARCHAR (255) password
- VARCHAR (100) remember_token?
- TIMESTAMP created_at?
- TIMESTAMP updated_at?
- INT team_id FK teams?
- INT position_id FK position?



## Modules Description

### 1. Sign Up
    - Creation of User account before going to Logging in and making account active

### 2. Login
    - User validation and accessing into all modules 

### 3. Users 
    - List of users. Managing positions and if the users is active, basically Users Management

### 4. Projects
    - Handling projects management through Status of that project and Project creation 
 
### 5. Sprint 
    - Listing of Sprint and Task creation upon the related sprint (assigning not included yet)

### 6. Teams
    - Listing of Teams and managable of teams 
