# AI-Powered E-commerce & Shopping Cart System 🛒✨

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)](https://php.net)
[![Filament V3](https://img.shields.io/badge/Filament-V3-f59e0b?logo=laravel&logoColor=white)](https://filamentphp.com)
[![Docker](https://img.shields.io/badge/Docker-Enabled-2496ED?logo=docker&logoColor=white)](https://www.docker.com/)

A high-performance, modular e-commerce API and platform built with **Laravel 12** and **PHP 8.4**. This system demonstrates advanced architectural patterns and integrates **Google Gemini AI** for semantic product recommendations.

---

## 🏛️ Architecture & Clean Code

This project is built using a **Modular HMVC (Hierarchical Model-View-Controller)** architecture, ensuring maximum scalability and maintenance. Each core feature is isolated into its own domain module (`Cart`, `Product`, `Recommendation`, `User`).

### 💎 Architectural Highlights:

- **Modular HMVC**: Decoupled domains that are ready to be shifted into microservices if needed.
- **Service-Repository Pattern**: Business logic is strictly kept in Service layers, with Repositories handling data persistence.
- **DTOs (Data Transfer Objects)**: Ensures type-safe data handling across all application layers.
- **SOLID Principles**: Each class has a single responsibility and is designed for extensibility.
- **AI Provider Pattern**: An abstract provider system allowing for seamless switching between AI models (e.g., Gemini).

---

## 🚀 Key Features

### 🧠 AI-Powered Recommendations

- **Semantic Product Discovery**: Uses **Google Gemini 2.0 Flash** and **Gemini Embedding-001** to understand product relationships beyond simple keywords.
- **Context-Aware**: Recommends products based on user browsing history and cart contents using vector similarity.

### 🛡️ Secure RBAC (Role-Based Access Control)

- **Typed Enums**: Uses PHP 8.4 String Enums for role management (`ADMIN`, `USER`).
- **Middleware Protected**: Granular access control for administrative routes and AI features.

### 🍱 Filament Admin Dashboard

- **Instant Insights**: A rich, interactive dashboard for managing products, categories, and viewing recommendation metrics.
- **Resource Management**: Full CRUD capabilities for all e-commerce entities with built-in validation.

### 🛍️ Real-time Shopping Cart

- **Optimized Persistence**: High-speed cart operations with database-backed session management.
- **Atomic Operations**: Ensures data integrity during concurrent cart updates.

---

## 🛠️ Tech Stack

- **Backend**: Laravel 12.x, PHP 8.4+
- **Database**: MySQL 8.4
- **Admin UI**: Filament V3 (TALL Stack)
- **AI Capabilities**: Google Gemini API (Semantic Embeddings)
- **Caching/Queues**: Redis 7.x
- **Infrastucture**: Docker & Docker Compose
- **Quality Tools**: PHPUnit/Pest, Laravel Pint (Coding Standards), PHPStan (Static Analysis)

---

## 📦 Quick Start (Dockerized)

The application is fully containerized for a one-command setup.

### 1. Setup & Launch

```bash
# Clone the repository
git clone https://github.com/mahabozaid/shopping-cart.git && cd shopping-cart

```


- **Start All**: `make run-app`
- **Stop All**: `make stop-app`
- **Run Tests**: `make run-tests`
- **Check Logs**: `make logs`

### 3. Verify

- **Web App**: [http://localhost:9000](http://localhost:9000)
- **Admin Dashboard**: [http://localhost:9000/admin](http://localhost:9000/admin)  [email: user@example.com, password : password]
- **phpMyAdmin**: [http://localhost:8081](http://localhost:8081)

---

## 🧪 Testing & Quality

I maintain a high standard of code quality through comprehensive testing and static analysis.

```bash
# Run the complete test suite
make run-tests

Designed and Developed by **[mahmoud abozaid]**. Ready to bring these skills to your team.
