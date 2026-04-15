# Laravel HMVC Modular Architecture Demo

This project demonstrates a clean **HMVC (Hierarchical Model-View-Controller)** architecture in Laravel 12, following SOLID principles, Service Layer pattern, and Repository pattern.

## 🧱 Architecture Overview

- **Modular Design**: All application logic is encapsulated within the `Modules/` directory.
- **Independence**: Modules communicate exclusively through **Laravel Events**, ensuring loose coupling.
- **Service Layer**: Business logic is abstracted from controllers into dedicated Service classes.
- **Repository Pattern**: Database access is abstracted via interfaces, allowing for easy swapping of data sources.
- **DTOs (Data Transfer Objects)**: Typed objects are used to pass data between layers, avoiding the pitfalls of associative arrays.
- **Thin Controllers**: Controllers only handle HTTP concerns and delegate business logic to services.

## 📦 Implemented Modules

### 1. User Module
- Handles Authentication (Login, Registration, Logout).
- Uses Form Requests for strict validation.
- **Seed User**: `user@example.com` / `password`.

### 2. Product Module
- Manages product catalog with Repositories and Services.
- Dispatches `ProductViewed` events for cross-module features.
- Includes a seeder for 30 high-quality demo products.

### 3. Cart Module
- Session-based cart system (no database dependency).
- Real-time quantity updates powered by **Alpine.js**.

### 4. Recommendation Module (AI)
- Tracks the last 3 viewed products via session.
- **AI Integration**: Sends a prompt to an AI API (OpenAI/Gemini) to recommend similar products.
- **Fallback**: Automatically reverts to random recommendations if the API is unavailable.

## 🤖 AI Logic Example

**Prompt used for AI:**
> "User viewed these products: [Product A, Product B, Product C]. Based on these, recommend 3 similar ones from this list: [Available Products List]. Return only a JSON array of 3 product IDs."

## 🚀 Getting Started

1. **Install dependencies**:
   ```bash
   composer install
   npm install && npm run build
   ```

2. **Setup Database**:
   ```bash
   php artisan migrate:fresh --seed
   ```

3. **Run the app**:
   ```bash
   php artisan serve
   ```

4. **AI Key (Optional)**:
   Add `AI_KEY` to your `.env` to enable real AI recommendations in `config/services.php`.

## 📂 Folder Structure
```
Modules/
├── Product/
│   ├── Controllers/
│   ├── Services/
│   ├── Repositories/
│   ├── DTOs/
│   ├── Events/
│   ├── Providers/
│   ├── Routes/
│   └── Resources/view/
├── Recommendation/
│   ├── Services/
│   ├── Listeners/
│   └── Providers/
... and so on.
```
