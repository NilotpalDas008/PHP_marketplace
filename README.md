# Marketplace

A local classifieds and marketplace web application built with **Laravel 13** and **Tailwind CSS**, allowing users to browse, filter, and post product and service listings by category and location.

**Live Demo:** https://php-marketplace.onrender.com/

---

## About the Project

Marketplace provides a streamlined platform for buying, selling, and discovering local services. Visitors can browse listings filtered by city and category, while registered users can create, edit, and manage their own listings with structured location and category hierarchies.

### Key Features

- **User Authentication**: Session-based registration, login, and logout (`AuthController`) protected by `guest` and `auth` middleware.
- **Public Listing Feed & Filtering**: Paginated listings (9 per page) with clean slug-based filtering by **City** (`/city/{city}`), **Category** (`/category/{category}`), or **City + Category** (`/city/{city}/{category}`).
- **Product & Service Listings**: Supports both `product` and `service` types with INR (`₹`) pricing and detailed listing pages (`/listings/{listing}`).
- **Listing Management (CRUD)**: Authenticated users can create, view under **My Listings** (`/my-listings`), edit, and delete their own listings, enforced with server-side ownership checks (`403` on unauthorized access).
- **Cascading Categories & Locations**: Dynamic client-side cascading dropdowns (`Category → Subcategory` and `Country → State → City → Area`) paired with relational server-side validation.
- **Database Seeding & SQL Dump**: Includes `DatabaseSeeder` with sample Indian states, cities, areas, and categories, as well as a `database/marketplace.sql` dump.

---

## Tech Stack

- **Backend**: PHP `^8.3`, Laravel Framework `^13.17`
- **Frontend**: Blade Templates, Tailwind CSS (Play CDN), Vanilla JavaScript
- **Database**: SQLite (default in `.env.example`) or MySQL

---

## Setup Guide

### Prerequisites

- PHP `>= 8.3` with required Laravel extensions (`pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`)
- [Composer](https://getcomposer.org/)
- SQLite or MySQL

### Installation

1. **Navigate to the project directory**
   ```bash
   cd marketplace
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Create the environment file and application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure `.env` and the database**

   Open `.env` and choose your database driver:

   - **Option A: SQLite (quickest for local development)**
     Ensure `.env` has `DB_CONNECTION=sqlite` (comment out any `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` lines), then create the database file:
     ```bash
     touch database/database.sqlite
     ```
   - **Option B: MySQL**
     Start your local MySQL server first (e.g. on Ubuntu/WSL: `sudo service mysql start`), create the `marketplace` database if it does not exist, and set `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=marketplace
     DB_USERNAME=root
     DB_PASSWORD=your_password
     ```
     *(Optional)* Import the provided SQL dump into your MySQL database instead of running migrations/seeders:
     ```bash
     mysql -u root -p marketplace < database/marketplace.sql
     ```

5. **Run migrations and seed sample data**
   ```bash
   php artisan migrate --seed
   ```

6. **Start the local development server**
   ```bash
   php artisan serve
   ```
   Open `http://localhost:8000` in your browser (or view the live deployment at https://php-marketplace.onrender.com/).



---

## Folder Structure

```text
marketplace/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php        # Registration, login, and logout
│   │       ├── Controller.php            # Base controller
│   │       └── ListingController.php     # Public browsing, filtering, and CRUD
│   ├── Models/
│   │   ├── Area.php
│   │   ├── Category.php
│   │   ├── City.php
│   │   ├── Country.php
│   │   ├── Listing.php                   # Core listing model and relationships
│   │   ├── State.php
│   │   ├── Subcategory.php
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/                            # Application bootstrap and cache
├── config/                               # App, auth, database, session, and mail configs
├── database/
│   ├── factories/
│   │   └── UserFactory.php
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   └── 2026_12_29_000000_create_marketplace_tables.php
│   ├── seeders/
│   │   └── DatabaseSeeder.php            # Seeds countries, states, cities, areas, categories
│   └── marketplace.sql                   # MySQL database dump
├── public/                               # Web server entry point (index.php)
├── resources/
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── layouts/
│       │   └── app.blade.php             # Shared layout, navbar, Bootstrap 5.3, flash messages
│       └── listings/
│           ├── form.blade.php            # Create/edit form with cascading JS dropdowns
│           ├── index.blade.php           # Home & filtered listing grid
│           ├── mine.blade.php            # Authenticated user's listings
│           └── show.blade.php            # Listing detail view
├── routes/
│   ├── console.php
│   └── web.php                           # Public, guest, and auth route definitions
├── storage/                              # Logs, compiled views, and framework cache
├── .env.example                          # Environment configuration template
├── artisan                               # Laravel CLI entry point
└── composer.json                         # PHP dependencies and scripts
```

---

## High-Level Architecture Design

The application follows Laravel's **MVC (Model–View–Controller)** architecture with server-rendered Blade views and relational Eloquent models.

### System Flow

```mermaid
flowchart TD
    Browser["Browser"] -->|"HTTP Request"| Routes["Routes"]

    subgraph MVC["MVC Architecture"]
        Routes --> Middlewares["Middlewares"]
        Middlewares --> Controllers["Controllers"]
        Controllers -->|"read/write"| Model["Model"]
        Controllers -->|"data"| View["View"]
    end

    Middlewares -->|"Session"| SQL[("SQL")]
    Model --> SQL
    View -->|"HTML response"| Browser
```

### Architectural Layers

1. **Routing & Middleware (`routes/web.php`)**
   - **Public routes**: `/` (`home`), `/listings/{listing}`, `/category/{category:slug}`, `/city/{city:slug}`, and `/city/{city:slug}/{category:slug}` using route model binding.
   - **Guest routes**: `/register` and `/login` guarded by `guest` middleware.
   - **Authenticated routes**: `/logout`, `/my-listings`, and resource routes for `listings` (`create`, `store`, `edit`, `update`, `destroy`) guarded by `auth` middleware.

2. **Controllers (`app/Http/Controllers/`)**
   - `AuthController`: Validates credentials, creates users, manages session regeneration/invalidation.
   - `ListingController`: Consolidates all public feed queries into a shared `list()` method, enforces ownership via `checkOwner()` on mutations, and validates hierarchical parent-child relationships (e.g., ensuring a selected `city_id` belongs to `state_id`).

3. **Data Model (`app/Models/` & `database/migrations/`)**
   - `Listing` is the central entity, belonging to `User` (cascade on delete) and referencing both a **Category hierarchy** (`Category` → `Subcategory`) and a **Location hierarchy** (`Country` → `State` → `City` → `Area`).

```mermaid
erDiagram
    USERS ||--o{ LISTINGS : posts
    CATEGORIES ||--o{ SUBCATEGORIES : has
    CATEGORIES ||--o{ LISTINGS : classifies
    SUBCATEGORIES ||--o{ LISTINGS : refines
    COUNTRIES ||--o{ STATES : contains
    STATES ||--o{ CITIES : contains
    CITIES ||--o{ AREAS : contains
    COUNTRIES ||--o{ LISTINGS : locates
    STATES ||--o{ LISTINGS : locates
    CITIES ||--o{ LISTINGS : locates
    AREAS ||--o{ LISTINGS : locates
```

4. **Presentation (`resources/views/`)**
   - `layouts/app.blade.php` provides the shared navigation bar, Bootstrap 5.3 styling, and alert/validation feedback.
   - `listings/form.blade.php` embeds a lightweight JavaScript listener on `select[data-parent]` elements to dynamically filter child options (`Subcategory`, `State`, `City`, `Area`) when a parent selection changes.
