# Laravel Store API — variant 4

REST API implementation for the practical assignment, variant №4: **Store**.

Developer: **Гадельшин Дмитрий Азатович**.

## Domain model

```text
Seller 1 ──── * Product * ──── 1 Category
```

- **Seller** authenticates through Laravel Sanctum and owns products.
- **Category** has a unique URL slug and may not be removed while it has products.
- **Product** contains a name, description, price, availability status, seller, and category.

## Features

- Public `GET /api/fio` endpoint.
- Registration and token authentication with Sanctum.
- CRUD for products and categories; read endpoints for sellers.
- Form Requests for creation and updates.
- Pagination (10 records), eager loading, searches/filters, and `price_asc` / `price_desc` product sorting.
- Product owner-only update and deletion.
- Seller product-price total through Eloquent `withSum`.
- Consistent JSON responses for 404, 403, and validation errors (422).
- Seed data: 5 sellers, 5 categories, and 25 products.

## API endpoints

| Method | URI | Description | Auth |
| --- | --- | --- | --- |
| GET | `/api/fio` | Developer full name | No |
| POST | `/api/register` | Register a seller | No |
| POST | `/api/login` | Get Sanctum token | No |
| GET | `/api/products` | Paginated product list | No |
| POST | `/api/products` | Create product | Yes |
| GET | `/api/products/{product}` | Product details | No |
| PATCH | `/api/products/{product}` | Update own product | Yes |
| DELETE | `/api/products/{product}` | Delete own product | Yes |
| GET | `/api/categories` | Paginated category list | No |
| POST | `/api/categories` | Create category | Yes |
| GET | `/api/categories/{category:slug}` | Category details | No |
| PATCH | `/api/categories/{category:slug}` | Update category | Yes |
| DELETE | `/api/categories/{category:slug}` | Delete empty category | Yes |
| GET | `/api/sellers` | Sellers with product-price sum | No |
| GET | `/api/sellers/{seller}` | Seller details | No |

### Product query parameters

- `search` — search by product name;
- `category` — category slug;
- `status` — `available` or `unavailable`;
- `sort` — `price_asc` or `price_desc`.

## Local installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Run tests and format the code:

```bash
php artisan test
vendor/bin/pint
```

## Bruno collection

The ready-to-use collection is in [`bruno/`](bruno) and in the [`bruno.zip`](bruno.zip) archive. In Bruno, select the **Local** environment and run requests in sequence: registration, login, category creation, and product creation.
