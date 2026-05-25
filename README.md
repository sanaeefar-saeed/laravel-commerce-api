# Laravel Commerce API

A clean, headless-ready **commerce catalog & checkout REST API** built with
Laravel 11 — the kind of backend that pairs with a Next.js / React storefront.

> Author: **Saeed Sanaeefar** — Senior Magento & Headless Commerce Engineer

## What it demonstrates

- **Layered architecture**: Controllers → Form Requests → Services → Repositories → Eloquent.
- **Repository pattern** with an interface bound in a service provider (swap the
  persistence layer without touching controllers).
- **Atomic checkout**: stock is validated and decremented inside a DB transaction
  with `lockForUpdate()` to prevent overselling under concurrency.
- **API Resources** for consistent JSON shaping and versioned (`/api/v1`) routes.
- **Sanctum-protected** write endpoints, public read endpoints for the storefront.
- **Feature tests** covering catalog listing, filtering and the full checkout flow.
- **PHP 8.2+**, strict types, `readonly` promoted constructor dependencies.

## Endpoints

| Method | Path | Auth | Purpose |
|---|---|---|---|
| GET | `/api/v1/products` | public | Paginated, filterable catalog |
| GET | `/api/v1/products/{id}` | public | Single product |
| POST | `/api/v1/checkout` | public | Place an order (atomic stock decrement) |
| POST | `/api/v1/products` | sanctum | Create product |
| PUT | `/api/v1/products/{id}` | sanctum | Update product |
| DELETE | `/api/v1/products/{id}` | sanctum | Delete product |

### Filtering the catalog
```
GET /api/v1/products?search=shoe&min_price=20&max_price=100&in_stock=1&sort=price&direction=asc&per_page=24
```

### Checkout payload
```json
{
  "customer_email": "buyer@example.com",
  "items": [
    { "sku": "ABC123", "qty": 2 },
    { "sku": "XYZ789", "qty": 1 }
  ]
}
```

## Getting started

```bash
composer create-project laravel/laravel commerce-api   # scaffold a fresh app
# copy the app/, database/, routes/ files from this repo over the scaffold
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate
php artisan serve
```

Register the repository provider in `bootstrap/providers.php`:
```php
App\Providers\RepositoryServiceProvider::class,
```

## Tests
```bash
php artisan test
```

## License
MIT © Saeed Sanaeefar
