# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel 12 application for a School Management System (SGE - Sistema de Gestão Escolar) built in Portuguese. The system manages schools, infrastructure, students, teachers, parents/guardians, and administrative staff.

## Development Commands

### Initial Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run database migrations
php artisan migrate

# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### Development Server
```bash
# Run all services concurrently (server, queue, logs, vite)
composer dev

# Or run services individually:
php artisan serve          # HTTP server
npm run dev               # Vite dev server
php artisan queue:listen  # Queue worker
php artisan pail          # Live logs
```

### Testing
```bash
# Run all tests
composer test

# Run specific test file
php artisan test tests/Feature/ExampleTest.php

# Run tests with coverage
php artisan test --coverage
```

### Code Quality
```bash
# Format code with Laravel Pint
./vendor/bin/pint

# Check code without fixing
./vendor/bin/pint --test
```

### Build Assets
```bash
npm run build
```

### Database Commands
```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Refresh database (rollback all and re-run)
php artisan migrate:fresh

# Run seeders
php artisan db:seed
```

## Architecture Overview

### Domain Structure
The application manages educational institutions with the following key entities:

- **Escola** (School): Main entity containing school information
- **Pessoa** (Person): Students and other individuals
- **Professor** (Teacher): Teaching staff
- **Responsavel** (Guardian): Parents/guardians of students
- **Turma** (Class): School classes
- **Matricula** (Enrollment): Student enrollments
- **Secretaria** (Secretary): Administrative offices
- **EscolaInfraestrutura** (School Infrastructure): Detailed infrastructure information

### Directory Structure

- `app/Http/Controllers/`: API and web controllers organized by domain
  - `Auth/`: Authentication controllers for different user types
  - `Escola/`: School-related controllers including infrastructure
  - `Pessoa/`: Person management
  - `Diretor/`, `Secretaria/`: Administrative roles

- `app/Models/`: Eloquent models representing database entities

- `database/migrations/`: Database schema migrations in chronological order

- `routes/`: Route definitions split by domain
  - `web.php`: Main web routes
  - `escola-rota.php`: School-specific routes
  - `pessoa-rota.php`: Person management routes
  - `responsavel-rota.php`: Guardian routes
  - `secretaria-route.php`: Secretary routes

### Authentication System
The application uses Laravel's built-in authentication with multiple user types:
- Students (StudentAuthController)
- Teachers (ProfessorAuthController)
- Guardians (ResponsibleAuthController)
- Administrative users (UserAuthController)

### Database
- Uses SQLite by default (database/database.sqlite)
- Supports MySQL/PostgreSQL through environment configuration
- Test environment uses in-memory SQLite

### Frontend
- Uses Blade templates for server-side rendering
- Tailwind CSS for styling (v4 with Vite)
- Vite for asset bundling

## Key Conventions

### Naming Conventions
- Models: Singular, PascalCase (e.g., `Escola`, `Pessoa`)
- Controllers: PascalCase with "Controller" suffix
- Database tables: Plural, snake_case (e.g., `escolas`, `pessoas`)
- Routes: kebab-case for URLs
- Most code and comments are in Portuguese

### Request Validation
- Uses Form Request classes in `app/Http/Requests/`
- Naming pattern: `Store{Entity}Request`, `Update{Entity}Request`

### API Resources
- Uses Laravel Resources for API responses
- Located in `app/Http/Resources/`
- Base resource class: `BaseResource`