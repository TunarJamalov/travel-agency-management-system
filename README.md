# Travel Agency Management System

Travel Agency Management System is a Laravel portfolio project for managing travel destinations, tour packages, customers, and bookings. It was created to practice junior back-end development requirements such as MVC, OOP, CRUD, MySQL, validation, REST API routes, and GitHub project presentation.

## Features

- Dashboard with basic business statistics
- Destination CRUD
- Customer CRUD
- Tour package CRUD
- Booking CRUD with status management
- Eloquent relationships between destinations, packages, customers, and bookings
- Form Request validation
- REST API endpoint for active tour packages
- Database migrations and seed data
- Basic feature test for the API
- Responsive Blade admin interface

## Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL or SQLite
- Blade
- Eloquent ORM
- PHPUnit
- HTML5/CSS3

## Database Structure

- `destinations`
- `tour_packages`
- `customers`
- `bookings`

Main relationships:

- A destination has many tour packages
- A tour package belongs to a destination
- A customer has many bookings
- A booking belongs to a customer and a tour package

## Installation

```bash
git clone https://github.com/TunarJamalov/travel-agency-management-system.git
cd travel-agency-management-system
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open the project:

```text
http://localhost:8000
```

## REST API

List active packages:

```http
GET /api/packages
```

Filter by destination country:

```http
GET /api/packages?country=Turkey
```

Show package details:

```http
GET /api/packages/{id}
```

## Testing

```bash
php artisan test
```

## Purpose

This project is not a commercial product. It is a focused Laravel portfolio project built to demonstrate junior PHP/Laravel skills for job applications.

## Author

Tunar Camalov  
Junior PHP/Laravel Developer from Azerbaijan
