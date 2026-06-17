# To Drive API Documentation

## Обзор

To Drive предоставляет RESTful API для интеграции с внешними системами. API поддерживает аутентификацию через Laravel Sanctum и предоставляет доступ к основным функциям системы.

## Базовая информация

- **Base URL**: `https://your-domain.com/api`
- **Authentication**: Bearer Token (Laravel Sanctum)
- **Content-Type**: `application/json`
- **Rate Limiting**: 60 запросов в минуту

## Аутентификация

### Получение токена

```http
POST /api/login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "role": "client"
    },
    "token": "1|abc123def456"
}
```

### Использование токена

```http
Authorization: Bearer 1|abc123def456
```

## Endpoints

### Категории товаров

#### Получить все категории
```http
GET /api/categories
```

**Response:**
```json
[
    {
        "id": 1,
        "name": "Электроника",
        "description": "Электронные товары",
        "parent_id": null,
        "created_at": "2026-04-20T10:00:00Z"
    }
]
```

#### Получить категорию по ID
```http
GET /api/categories/{id}
```

#### Создать категорию (Admin only)
```http
POST /api/categories
Authorization: Bearer {token}

{
    "name": "Новая категория",
    "description": "Описание категории",
    "parent_id": null
}
```

### Товары

#### Получить все товары
```http
GET /api/products?page=1&per_page=20&category=1&search=laptop
```

**Query Parameters:**
- `page` - номер страницы
- `per_page` - товаров на странице
- `category` - ID категории
- `search` - поисковый запрос
- `min_price` - минимальная цена
- `max_price` - максимальная цена

**Response:**
```json
{
    "data": [
        {
            "id": 1,
            "name": "Ноутбук Lenovo",
            "description": "Мощный ноутбук для работы",
            "price": 59999.00,
            "category": {
                "id": 1,
                "name": "Электроника"
            },
            "image": "/storage/products/laptop.jpg",
            "is_active": true,
            "created_at": "2026-04-20T10:00:00Z"
        }
    ],
    "meta": {
        "current_page": 1,
        "per_page": 20,
        "total": 150
    }
}
```

#### Получить товар по ID
```http
GET /api/products/{id}
```

#### Создать товар (Admin only)
```http
POST /api/products
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
    "name": "Новый товар",
    "description": "Описание товара",
    "price": 1000.00,
    "category_id": 1,
    "image": file
}
```

### Корзина

#### Получить содержимое корзины
```http
GET /api/cart
Authorization: Bearer {token}
```

**Response:**
```json
{
    "items": [
        {
            "id": 1,
            "product": {
                "id": 1,
                "name": "Ноутбук Lenovo",
                "price": 59999.00
            },
            "quantity": 1,
            "total": 59999.00
        }
    ],
    "total": 59999.00,
    "count": 1
}
```

#### Добавить товар в корзину
```http
POST /api/cart/{product_id}
Authorization: Bearer {token}

{
    "quantity": 2
}
```

#### Обновить количество товара
```http
PATCH /api/cart/{cart_item_id}
Authorization: Bearer {token}

{
    "quantity": 3
}
```

#### Удалить товар из корзины
```http
DELETE /api/cart/{cart_item_id}
Authorization: Bearer {token}
```

### Заказы

#### Получить мои заказы
```http
GET /api/orders
Authorization: Bearer {token}
```

**Response:**
```json
{
    "data": [
        {
            "id": 1,
            "status": "confirmed",
            "total_amount": 59999.00,
            "delivery_address": "ул. Ленина, д. 1",
            "items": [
                {
                    "product_name": "Ноутбук Lenovo",
                    "quantity": 1,
                    "price": 59999.00
                }
            ],
            "created_at": "2026-04-20T10:00:00Z"
        }
    ]
}
```

#### Создать заказ
```http
POST /api/orders
Authorization: Bearer {token}

{
    "delivery_address": "ул. Ленина, д. 1, кв. 10",
    "notes": "Позвонить за час до доставки"
}
```

#### Отменить заказ
```http
PATCH /api/orders/{order_id}/cancel
Authorization: Bearer {token}
```

### Админ API

#### Статистика
```http
GET /api/admin/stats
Authorization: Bearer {token} (Admin only)
```

**Response:**
```json
{
    "total_orders": 1250,
    "total_revenue": 2500000.00,
    "total_users": 500,
    "total_products": 150,
    "recent_orders": [...],
    "low_stock_products": [...]
}
```

#### Управление пользователями
```http
GET /api/admin/users
POST /api/admin/users
PUT /api/admin/users/{id}
DELETE /api/admin/users/{id}
```

#### Управление заказами (Admin)
```http
GET /api/admin/orders
PUT /api/admin/orders/{id}/status
```

### Склад API

#### Получить запасы склада
```http
GET /api/storekeeper/warehouse/{warehouse_id}/stock
Authorization: Bearer {token} (Storekeeper only)
```

#### Обновить запасы
```http
PUT /api/storekeeper/stock/{stock_id}
Authorization: Bearer {token}

{
    "quantity": 50,
    "min_quantity": 10,
    "max_quantity": 100
}
```

### Курьер API

#### Получить мои доставки
```http
GET /api/courier/deliveries
Authorization: Bearer {token} (Courier only)
```

#### Обновить статус доставки
```http
PUT /api/courier/deliveries/{delivery_id}/status
Authorization: Bearer {token}

{
    "status": "delivered",
    "notes": "Доставлено успешно"
}
```

## Статусы заказов

- `pending` - Ожидает подтверждения
- `confirmed` - Подтвержден
- `preparing` - Готовится
- `ready` - Готов к отправке
- `in_delivery` - В доставке
- `delivered` - Доставлен
- `cancelled` - Отменен

## Статусы доставки

- `assigned` - Назначен курьеру
- `picked_up` - Забран со склада
- `in_transit` - В пути
- `delivered` - Доставлен

## Обработка ошибок

API возвращает стандартные HTTP статус коды:

- `200` - Успешный запрос
- `201` - Ресурс создан
- `400` - Ошибка валидации
- `401` - Не авторизован
- `403` - Доступ запрещен
- `404` - Ресурс не найден
- `422` - Ошибка валидации данных
- `500` - Внутренняя ошибка сервера

**Пример ошибки:**
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password field is required."]
    }
}
```

## Rate Limiting

- **Аутентифицированные пользователи**: 60 запросов в минуту
- **Неаутентифицированные**: 30 запросов в минуту

Заголовки ответа содержат информацию о лимитах:
```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1640995200
```

## Вебхуки

Система поддерживает вебхуки для уведомлений о событиях:

### Доступные события
- `order.created` - Заказ создан
- `order.status_changed` - Статус заказа изменен
- `delivery.status_changed` - Статус доставки изменен
- `product.low_stock` - Товар заканчивается

### Настройка вебхука
```http
POST /api/admin/webhooks
Authorization: Bearer {token}

{
    "url": "https://your-app.com/webhook",
    "events": ["order.created", "order.status_changed"],
    "secret": "your-webhook-secret"
}
```

### Формат вебхука
```json
{
    "event": "order.created",
    "data": {
        "order_id": 123,
        "user_id": 456,
        "total": 59999.00
    },
    "timestamp": "2026-04-20T10:00:00Z",
    "signature": "sha256=..."
}
```

## SDK и примеры

### PHP SDK
```php
use ToDrive\\Api\\Client;

$client = new Client('your-api-token');

$products = $client->products()->get();
$order = $client->orders()->create([
    'delivery_address' => 'ул. Ленина, д. 1'
]);
```

### JavaScript SDK
```javascript
import { ToDriveAPI } from 'todrive-api';

const api = new ToDriveAPI('your-api-token');

const products = await api.products.list();
const cart = await api.cart.add(123, 2);
```

## Поддержка

Для вопросов по API:
- Документация: https://api.todrive.com/docs
- Поддержка: api-support@todrive.com
- Status Page: https://status.todrive.com