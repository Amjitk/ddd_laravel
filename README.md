# DDD Laravel - User Management System

A Laravel application built with **Domain-Driven Design (DDD)** principles, featuring a modern user management system with a premium web UI.

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-blue.svg)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/TailwindCSS-4.0-38bdf8.svg)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

---

## 📋 Table of Contents

-   [About the Project](#about-the-project)
-   [DDD Architecture](#ddd-architecture)
-   [Features](#features)
-   [Tech Stack](#tech-stack)
-   [Getting Started](#getting-started)
-   [Project Structure](#project-structure)
-   [API Documentation](#api-documentation)
-   [Testing](#testing)
-   [License](#license)

---

## 🎯 About the Project

This project demonstrates a clean implementation of **Domain-Driven Design (DDD)** in Laravel, separating business logic from infrastructure concerns. It includes a complete user management system with both RESTful API endpoints and a modern web interface.

### What This App Can Do

-   ✅ **User Management**: Full CRUD operations for users
-   ✅ **RESTful API**: Clean API endpoints following REST principles
-   ✅ **Modern Web UI**: Premium dark-mode interface with glassmorphism effects
-   ✅ **Structured Data**: Address as a Value Object with validation
-   ✅ **Command/Handler Pattern**: All operations use command handlers
-   ✅ **Clean Architecture**: Clear separation of concerns across layers

---

## 🏗️ DDD Architecture

This application follows **Domain-Driven Design** principles with a clear layered architecture:

### Architecture Layers

```
┌─────────────────────────────────────────────────────────┐
│                    Application Layer                     │
│  (Controllers, Requests, HTTP concerns)                  │
│  - UserController                                        │
│  - StoreUserRequest, UpdateUserRequest                   │
└─────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────┐
│                     Boundary Layer                       │
│  (Commands, Handlers, Presenters)                        │
│  - Commands: CreateUserCommand, UpdateUserCommand        │
│  - Handlers: CreateUserHandler, UpdateUserHandler        │
│  - Presenters: UserPresenter                             │
└─────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────┐
│                      Domain Layer                        │
│  (Pure business logic, no framework dependencies)        │
│  - Entities: User (pure PHP class)                       │
│  - Value Objects: Address                                │
│  - Repository Interfaces                                 │
└─────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────┐
│                  Infrastructure Layer                    │
│  (Framework-specific implementations)                    │
│  - EloquentUserRepository                                │
│  - Eloquent Models                                       │
│  - Database migrations                                   │
└─────────────────────────────────────────────────────────┘
```

### Key DDD Concepts Implemented

#### 1. **Domain Entities**

Pure PHP classes representing business concepts:

```php
// app/Domain/Entities/User.php
class User {
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly Address $address
    ) {}
}
```

#### 2. **Value Objects**

Immutable objects representing domain concepts:

```php
// app/Domain/ValueObjects/Address.php
final readonly class Address {
    public function __construct(
        public string $street,
        public string $city,
        public string $state,
        public string $postalCode,
        public string $country
    ) {
        $this->validate();
    }
}
```

#### 3. **Repository Pattern**

Abstract data access behind interfaces:

```php
// app/Domain/Repositories/UserRepositoryInterface.php
interface UserRepositoryInterface {
    public function all(): array;
    public function findById(int $id): ?User;
    public function save(User $user): User;
    public function delete(int $id): void;
}
```

#### 4. **Command/Handler Pattern**

All operations use commands and handlers:

```php
// Command
class CreateUserCommand {
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public array $address
    ) {}
}

// Handler
class CreateUserHandler {
    public function handle(CreateUserCommand $command): array {
        // Business logic here
    }
}
```

#### 5. **Presenters**

Format domain data for presentation:

```php
// app/Boundary/Presenters/UserPresenter.php
class UserPresenter {
    public function present(User $user): array {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'address' => $user->address->toArray()
        ];
    }
}
```

---

## ✨ Features

### Backend Features

-   **RESTful API** with full CRUD operations
-   **Command/Handler pattern** for all business operations
-   **Repository pattern** for data access abstraction
-   **Value Objects** for complex data types (Address)
-   **Request validation** with Laravel Form Requests
-   **Dependency injection** throughout the application
-   **Clean separation** between domain and infrastructure

### Frontend Features

-   **Modern UI** with dark mode and glassmorphism effects
-   **Responsive design** that works on all devices
-   **Real-time validation** with field-level error messages
-   **Smooth animations** and transitions
-   **Loading states** during API operations
-   **Success/error notifications**
-   **Modal dialogs** for create, edit, and delete operations

---

## 🛠️ Tech Stack

### Backend

-   **Laravel 12.x** - PHP framework
-   **PHP 8.2+** - Programming language
-   **MySQL** - Database
-   **Composer** - Dependency management

### Frontend

-   **TailwindCSS 4.0** - Utility-first CSS framework
-   **Vite** - Frontend build tool
-   **Vanilla JavaScript** - No framework dependencies
-   **Blade** - Laravel templating engine

### Development Tools

-   **PHPUnit** - Testing framework
-   **Laravel Pint** - Code style fixer
-   **Vite** - Asset bundling

---

## 🚀 Getting Started

### Prerequisites

-   PHP 8.2 or higher
-   Composer
-   Node.js 18+ and npm
-   MySQL 8.0+

### Installation

1. **Clone the repository**

    ```bash
    git clone git@github.com:Amjitk/ddd_laravel.git
    cd ddd_laravel
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Install Node dependencies**

    ```bash
    npm install
    ```

4. **Environment setup**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5. **Configure database**

    Edit `.env` file with your database credentials:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=ddd_laravel
    DB_USERNAME=your_username
    DB_PASSWORD=your_password
    ```

6. **Run migrations**

    ```bash
    php artisan migrate
    ```

7. **Start development servers**

    Terminal 1 - Laravel:

    ```bash
    php artisan serve
    ```

    Terminal 2 - Vite:

    ```bash
    npm run dev
    ```

8. **Access the application**
    - Web UI: http://localhost:8000/users
    - API: http://localhost:8000/api/users

---

## 📁 Project Structure

```
app/
├── Application/              # Application Layer
│   ├── Controllers/          # HTTP Controllers
│   │   ├── UserController.php
│   │   └── UserUIController.php
│   └── Requests/             # Form Request Validation
│       ├── StoreUserRequest.php
│       └── UpdateUserRequest.php
│
├── Boundary/                 # Boundary Layer (Use Cases)
│   ├── Commands/             # Command Objects
│   │   ├── CreateUserCommand.php
│   │   ├── UpdateUserCommand.php
│   │   ├── DeleteUserCommand.php
│   │   ├── GetUserCommand.php
│   │   └── GetAllUsersCommand.php
│   ├── Handlers/             # Command Handlers
│   │   ├── CreateUserHandler.php
│   │   ├── UpdateUserHandler.php
│   │   ├── DeleteUserHandler.php
│   │   ├── GetUserHandler.php
│   │   └── GetAllUsersHandler.php
│   └── Presenters/           # Data Presenters
│       └── UserPresenter.php
│
├── Domain/                   # Domain Layer (Business Logic)
│   ├── Entities/             # Domain Entities (Pure PHP)
│   │   └── User.php
│   ├── ValueObjects/         # Value Objects
│   │   └── Address.php
│   └── Repositories/         # Repository Interfaces
│       └── UserRepositoryInterface.php
│
├── Infrastructure/           # Infrastructure Layer
│   └── Repositories/         # Repository Implementations
│       └── EloquentUserRepository.php
│
└── Models/                   # Eloquent Models (ORM)
    └── User.php

resources/
├── css/
│   └── app.css              # TailwindCSS + Custom Styles
├── js/
│   ├── app.js               # Main JS Entry
│   └── users.js             # User Management Module
└── views/
    └── users.blade.php      # User Management UI
```

---

## 📡 API Documentation

### Base URL

```
http://localhost:8000/api
```

### Endpoints

#### List All Users

```http
GET /api/users
```

**Response:**

```json
{
    "users": [
        {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "address": {
                "street": "123 Main St",
                "city": "New York",
                "state": "NY",
                "postal_code": "10001",
                "country": "USA"
            }
        }
    ]
}
```

#### Get Single User

```http
GET /api/users/{id}
```

#### Create User

```http
POST /api/users
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "address": {
    "street": "123 Main St",
    "city": "New York",
    "state": "NY",
    "postal_code": "10001",
    "country": "USA"
  }
}
```

#### Update User

```http
PUT /api/users/{id}
Content-Type: application/json

{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "newpassword123",  // Optional
  "address": {
    "street": "456 Oak Ave",
    "city": "Boston",
    "state": "MA",
    "postal_code": "02101",
    "country": "USA"
  }
}
```

#### Delete User

```http
DELETE /api/users/{id}
```

---

## 🧪 Testing

Run the test suite:

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test --filter=UserManagementTest

# Run with coverage
php artisan test --coverage
```

---

## 🎨 UI Features

The web interface includes:

-   **Dark Mode Design** with purple/pink gradient accents
-   **Glassmorphism Effects** for modern aesthetic
-   **Responsive Layout** for all screen sizes
-   **Form Validation** with real-time feedback
-   **Loading States** during API calls
-   **Success/Error Notifications**
-   **Smooth Animations** on all interactions
-   **Modal Dialogs** for CRUD operations

Access the UI at: **http://localhost:8000/users**

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## 👤 Author

**Amjitk**

-   GitHub: [@Amjitk](https://github.com/Amjitk)
-   Email: amjithkottayi@gmail.com

---

## 🙏 Acknowledgments

-   Laravel Framework
-   Domain-Driven Design principles by Eric Evans
-   TailwindCSS for the amazing utility-first CSS framework

---

**Built with ❤️ using Domain-Driven Design principles**
