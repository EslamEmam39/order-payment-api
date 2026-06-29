# Order & Payment Management API

A production-ready RESTful API built with Laravel 12, following Clean Architecture, SOLID principles, and modern backend development practices. The project provides JWT authentication, order management, and an extensible payment processing system using the Strategy Pattern.
---


## Features

- JWT Authentication
- Order Management (CRUD)
- Payment Processing
- Strategy Pattern for Payment Gateways
- Factory Pattern
- Repository Pattern
- DTO-based Architecture
- Action Layer (Use Case Pattern)
- Custom API Response Wrapper
- Custom Exception Handling
- Feature & Unit Testing
- PSR-12 Coding Standards


## Tech Stack

- Laravel 12
- PHP 8.2+
- MySQL
- JWT Authentication
- PHPUnit
- Laravel Pint


## Table of Contents

- [Requirements](#requirements)
- [Setup Instructions](#setup-instructions)
- [Project Architecture](#project-architecture)
- [Authentication](#authentication)
- [API Endpoints](#api-endpoints)
- [Business Rules](#business-rules)
- [Payment Gateway Extensibility](#payment-gateway-extensibility)
- [Adding a New Payment Gateway](#adding-a-new-payment-gateway)
- [Running Tests](#running-tests)
- [Assumptions & Notes](#assumptions--notes)

---

## Requirements

- PHP >= 8.2
- Composer
- MySQL >= 8.0
  Laravel 12
    Tests Passing
---

 
## Setup Instructions

### 1. Clone the Repository

```bash
git clone https://github.com/your-username/order-payment-api.git
cd order-payment-api
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=order_payment_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. JWT Configuration

```bash
php artisan jwt:secret
```

This will add `JWT_SECRET` to your `.env` automatically.

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Start the Server

```bash
php artisan serve
```

The API will be available at `http://127.0.0.1:8000/api`

---

 
## Design Patterns

This project applies several design patterns to keep the codebase maintainable and extensible.

- Strategy Pattern (Payment Gateways)
- Factory Pattern (PaymentFactory)
- Repository Pattern
- DTO Pattern
- Action Pattern (Use Case Layer)


## Architecture Highlights

- Clean Architecture
- SOLID Principles
- DTO Layer
- Repository Layer
- Service Layer
- Strategy Pattern
- Factory Pattern
- Resource Classes
- Custom Exceptions
- API Response Wrapper

## Project Architecture

The project follows a clean, layered architecture to separate concerns and keep each layer focused on a single responsibility:

```
HTTP Request
     ↓
Controller        ← receives request, returns response
     ↓
Request           ← validates input, transforms to DTO
     ↓
DTO               ← immutable data carrier between layers
     ↓
Action            ← single use-case entry point
     ↓
Service           ← business logic & transactions
     ↓
Repository        ← database queries
```


### Directory Structure

```
app/
├── Actions/
│   ├── Order/
│   └── Payment/
├── DTOs/
│   ├── Order/
│   └── Payment/
├── Enums/
├── Exceptions/
├── Http/
│   ├── Controllers/Api/
│   ├── Requests/
│   └── Resources/
├── Models/
├── Payment/
│   ├── Contracts/
│   │   └── PaymentGatewayInterface.php
│   ├── Factory/
│   │   └── PaymentFactory.php
│   └── Gateways/
│       ├── CreditCardGateway.php
│       └── PaypalGateway.php
├── Repositories/
├── Services/
└── Support/
    └── ApiResponse.php
```

---

## Authentication

This API uses **JWT (JSON Web Tokens)** for authentication via `php-open-source-saver/jwt-auth"`.

### Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/auth/register` | Register a new user |
| POST | `/api/auth/login` | Login and receive JWT token |
| POST | `/api/auth/logout` | Logout and invalidate token |
| GET  | `/api/auth/profile` | Get authenticated user profile |

### Usage

Include the token in the `Authorization` header for all protected routes:

```
Authorization: Bearer {your_token}
```

---

## API Endpoints

### Orders

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/orders` | List all orders (paginated) |
| POST | `/api/orders` | Create a new order |
| GET | `/api/orders/{id}` | View a specific order |
| PUT | `/api/orders/{id}` | Update an order |
| DELETE | `/api/orders/{id}` | Delete an order |

**Filter orders by status:**

```
GET /api/orders?status=pending&per_page=10
```

Available statuses: `pending`, `confirmed`, `cancelled`

### Payments

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/payments` | List all payments (paginated) |
| POST | `/api/payments` | Process a payment |
| GET | `/api/orders/{order}/payments` | List payments for a specific order |

**Available payment methods:** `credit_card`, `paypal`

---

## Business Rules

- Payments can only be processed for orders with status `confirmed`. Attempting to pay a `pending` or `cancelled` order returns `409 Conflict`.
- Orders with associated payments cannot be deleted. The API returns `422 Unprocessable Entity` with a descriptive message.
- Order total is automatically calculated from the sum of item subtotals (quantity × unit_price).

---

## Business Logic Implementation

### Order Management

| Feature | Details |
|---------|---------|
| Create Order | Accepts items (product name, quantity, unit price) and calculates total automatically from `quantity × unit_price` summed across all items |
| Update Order | Replaces existing items with new ones and recalculates total |
| Delete Order | Only allowed if no payments are associated with the order |
| View Orders | Returns paginated list, filterable by status (`pending`, `confirmed`, `cancelled`) |
| View Single Order | Returns order with its items and payments loaded |

### Payment Management

| Feature | Details |
|---------|---------|
| Process Payment | Only allowed for orders with status `confirmed` — returns `409 Conflict` otherwise |
| Payment Fields | Payment ID, Order ID, payment status (`pending`, `successful`, `failed`), payment method (`credit_card`, `paypal`) |
| Gateway Resolution | `PaymentFactory` resolves the correct gateway at runtime based on `payment_method` |
| View Payments | Returns all payments paginated, or filtered by a specific order |

### Order Status Flow

```
pending  →  confirmed  →  cancelled
   ↑
(default on create)
```

- Orders are created with status `pending` by default.
- Payment can only be processed when status is `confirmed`.
- Deleting an order is blocked if it has any associated payments regardless of status.

### Total Calculation

The order total is never sent by the client — it is always calculated server-side:

```
total = Σ (quantity × unit_price) for each item
```

This ensures data integrity and prevents client-side tampering.

---

## Payment Gateway Extensibility

The system uses the **Strategy Pattern** to handle multiple payment gateways. Each gateway implements a shared `PaymentGatewayInterface`, and the `PaymentFactory` resolves the correct gateway at runtime based on the `payment_method` in the request.

### How It Works

```
ProcessPaymentRequest
        ↓
ProcessPaymentAction
        ↓
PaymentService
        ↓
PaymentFactory  →  resolves gateway from config/gateways.php
        ↓
PaymentGatewayInterface
    ├── CreditCardGateway
    ├── PaypalGateway
    └── YourNewGateway  ← plug in here
```

### Gateway Interface Contract

Every gateway must implement:

```php
interface PaymentGatewayInterface
{
    public function validate(ProcessPaymentDTO $dto): bool;

    public function process(ProcessPaymentDTO $dto): GatewayResponseDTO;

    public function refund(string $transactionId): bool;
}
```

---

## Adding a New Payment Gateway

Adding a new gateway requires **two steps only** — no changes to existing code:

### Step 1: Create the Gateway Class

```php
// app/Payment/Gateways/StripeGateway.php

namespace App\Payment\Gateways;

use App\DTOs\Payment\GatewayResponseDTO;
use App\DTOs\Payment\ProcessPaymentDTO;
use App\Enums\PaymentStatus;
use App\Payment\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Str;

class StripeGateway implements PaymentGatewayInterface
{
    public function validate(ProcessPaymentDTO $dto): bool
    {
        return true;
    }

    public function process(ProcessPaymentDTO $dto): GatewayResponseDTO
    {
        return new GatewayResponseDTO(
            transactionId: (string) Str::uuid(),
            status: PaymentStatus::Successful,
            gatewayResponse: [
                'gateway' => 'stripe',
                'message' => 'Payment processed successfully.',
            ],
        );
    }

    public function refund(string $transactionId): bool
    {
        return true;
    }
}
```

### Step 2: Register in `config/gateways.php`

```php
'payment' => [
    'credit_card' => App\Payment\Gateways\CreditCardGateway::class,
    'paypal'      => App\Payment\Gateways\PaypalGateway::class,
    'stripe'      => App\Payment\Gateways\StripeGateway::class, // ← add here
],
```

That's it. The `PaymentFactory` will automatically resolve the new gateway when `payment_method: "stripe"` is sent in the request.

> **Note:** The `PaymentMethod` enum uses a dynamic `label()` method based on the value itself, so no changes to the enum are needed when adding new gateways.

---

## Running Tests

```bash
# Run all tests
php artisan test

# Run with coverage report
php artisan test --coverage
```

### Test Coverage

| Suite | Tests |
|-------|-------|
| Auth | Register, Login, Logout, Profile |
| Orders | Create, Update, Delete, Get, Filter by status |
| Payments | Process payment, Business rule enforcement |
| Unit | PaymentFactory gateway resolution |

---

## Assumptions & Notes

- Payment processing is **simulated** — no real gateway calls are made. Each gateway mimics the expected behavior of the real provider.
- All monetary values are stored and returned as floats.
- JWT token expiry and refresh settings can be configured in `config/jwt.php`.
- Postman collection is available at `/docs/postman/postman_collection.json`.

## License

This project is intended for technical assessment purposes only.
