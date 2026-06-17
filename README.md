# To Drive - Онлайн-магазин

## Описание проекта

**To Drive** - это полнофункциональный онлайн-магазин, разработанный на фреймворке Laravel. Система поддерживает несколько ролей пользователей и предоставляет комплексное управление складом, доставкой и заказами.

## 🚀 Основные возможности

### Для клиентов (покупателей)
- Просмотр каталога товаров
- Поиск и фильтрация товаров
- Управление корзиной покупок
- Оформление заказов
- Отслеживание статуса заказов
- Управление личным профилем и адресами доставки

### Для администраторов
- Полное управление товарами и категориями
- Управление пользователями и их ролями
- Мониторинг заказов
- Управление складом и запасами
- Управление поставщиками и поставками
- Управление курьерами и доставкой
- Аналитика и отчеты

### Для кладовщиков (storekeepers)
- Управление складскими запасами
- Прием и обработка поставок
- Инвентаризация товаров
- Управление складскими зонами

### Для курьеров
- Просмотр назначенных доставок
- Обновление статуса доставки
- Отслеживание маршрутов

### Для логистов
- Планирование маршрутов доставки
- Оптимизация логистики
- Управление зонами доставки

## 🛠 Технологии

- **Backend**: Laravel 12.x
- **Frontend**: Bootstrap 5.3, Alpine.js 3.x
- **Database**: MySQL/PostgreSQL
- **Build Tools**: Vite, NPM
- **Icons**: Bootstrap Icons
- **Styling**: CSS Custom Properties (темная/светлая тема)

## 📁 Структура проекта

```
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Контроллеры администратора
│   │   ├── Client/         # Контроллеры клиентов
│   │   ├── Courier/        # Контроллеры курьеров
│   │   └── Storekeeper/    # Контроллеры кладовщиков
│   └── Models/             # Модели данных
├── database/
│   ├── factories/          # Фабрики для тестирования
│   ├── migrations/         # Миграции базы данных
│   └── seeders/            # Сидеры для заполнения БД
├── public/                 # Публичные файлы
├── resources/
│   ├── css/               # Стили (themes.css, app.css)
│   ├── js/                # JavaScript (theme-switcher.js, app.js)
│   └── views/             # Blade шаблоны
├── routes/                 # Маршруты приложения
│   ├── admin.php          # Админ маршруты
│   ├── courier.php        # Курьер маршруты
│   ├── storekeeper.php    # Кладовщик маршруты
│   └── web.php            # Основные маршруты
└── tests/                 # Тесты
```

## 🗄 Модели данных

### Основные модели

#### User (Пользователь)
```php
- id: integer (primary key)
- name: string
- email: string (unique)
- password: string (hashed)
- role: enum (admin, storekeeper, courier, logist, client)
- phone: string (nullable)
- is_active: boolean
- email_verified_at: timestamp (nullable)
```

#### Product (Товар)
```php
- id: integer
- name: string
- description: text
- price: decimal
- category_id: integer (foreign key)
- image: string (nullable)
- is_active: boolean
- created_at, updated_at: timestamps
```

#### Category (Категория)
```php
- id: integer
- name: string
- description: text (nullable)
- parent_id: integer (nullable, для вложенных категорий)
```

#### Order (Заказ)
```php
- id: integer
- user_id: integer (foreign key)
- status: enum (pending, confirmed, preparing, ready, in_delivery, delivered, cancelled)
- total_amount: decimal
- delivery_address: text
- created_at, updated_at: timestamps
```

#### OrderItem (Элемент заказа)
```php
- id: integer
- order_id: integer (foreign key)
- product_id: integer (foreign key)
- quantity: integer
- price: decimal (цена на момент заказа)
```

#### Warehouse (Склад)
```php
- id: integer
- name: string
- address: text
- city_zone_id: integer (foreign key)
- manager_id: integer (foreign key to users)
```

#### WarehouseStock (Складской запас)
```php
- id: integer
- warehouse_id: integer (foreign key)
- product_id: integer (foreign key)
- quantity: integer
- min_quantity: integer (минимальный запас)
- max_quantity: integer (максимальный запас)
```

#### Delivery (Доставка)
```php
- id: integer
- order_id: integer (foreign key)
- courier_id: integer (foreign key)
- status: enum (assigned, picked_up, in_transit, delivered)
- estimated_delivery: datetime
- actual_delivery: datetime (nullable)
```

#### Supplier (Поставщик)
```php
- id: integer
- name: string
- contact_person: string
- phone: string
- email: string
- address: text
```

#### SupplyOrder (Заказ поставщику)
```php
- id: integer
- supplier_id: integer (foreign key)
- warehouse_id: integer (foreign key)
- status: enum (ordered, received, cancelled)
- total_amount: decimal
- ordered_at: datetime
- received_at: datetime (nullable)
```

## 🔐 Ролевая система

### Роли пользователей
1. **client** - Обычный покупатель
2. **admin** - Администратор системы
3. **storekeeper** - Кладовщик
4. **courier** - Курьер
5. **logist** - Логист

### Права доступа
- **Админ**: Полный доступ ко всем функциям
- **Кладовщик**: Управление складом, инвентаризация
- **Курьер**: Просмотр и обновление доставок
- **Логист**: Планирование маршрутов, зоны доставки
- **Клиент**: Просмотр товаров, оформление заказов

## 🚀 Установка и настройка

### Предварительные требования
- PHP 8.2+
- Composer
- Node.js 18+
- NPM
- MySQL/PostgreSQL

### Установка

1. **Клонировать репозиторий**
```bash
git clone <repository-url>
cd online-store-main
```

2. **Установить PHP зависимости**
```bash
composer install
```

3. **Установить Node.js зависимости**
```bash
npm install
```

4. **Настроить окружение**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Настроить базу данных**
```bash
# В файле .env указать параметры БД
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=to_drive
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

6. **Запустить миграции**
```bash
php artisan migrate
```

7. **Заполнить базу данных тестовыми данными**
```bash
php artisan db:seed
```

8. **Собрать frontend assets**
```bash
npm run build
# или для разработки
npm run dev
```

9. **Запустить сервер**
```bash
php artisan serve
```

### Альтернативный способ запуска
```bash
composer run setup  # Установка всех зависимостей
composer run dev    # Запуск всех сервисов (Laravel + Vite + Queue)
```

## 🎨 Темизация

Приложение поддерживает светлую и темную темы. Тема сохраняется в localStorage и применяется автоматически.

### Структура тем
- **Светлая тема**: `:root` селектор
- **Темная тема**: `[data-theme="dark"]` селектор

### Переключение темы
- Кнопки переключения расположены в навигационных панелях
- Автоматическое определение системной темы
- Плавные переходы между темами

## 📊 API Endpoints

### Клиентские endpoints
- `GET /` - Главная страница магазина
- `GET /shop/{product}` - Страница товара
- `GET /cart` - Корзина
- `POST /cart/{product}` - Добавить в корзину
- `POST /orders` - Создать заказ
- `GET /orders` - Список заказов

### Админ endpoints
- `GET /admin` - Админ панель
- `GET /admin/products` - Управление товарами
- `GET /admin/orders` - Управление заказами
- `GET /admin/users` - Управление пользователями
- `GET /admin/warehouses` - Управление складами

### Кладовщик endpoints
- `GET /storekeeper` - Панель кладовщика
- `GET /storekeeper/inventory` - Инвентаризация

### Курьер endpoints
- `GET /courier` - Панель курьера
- `GET /courier/deliveries` - Мои доставки

## 🧪 Тестирование

### Запуск тестов
```bash
# Все тесты
php artisan test

# С конкретным файлом
php artisan test tests/Feature/ProductTest.php

# С покрытием
php artisan test --coverage
```

### Структура тестов
```
tests/
├── Feature/     # Функциональные тесты
├── Unit/        # Модульные тесты
└── Pest.php     # Конфигурация Pest
```

## 🚀 Деплой

### Production настройка

1. **Оптимизация**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

2. **Сборка assets**
```bash
npm run build
```

3. **Настройка веб-сервера** (Apache/Nginx)
```apache
<VirtualHost *:80>
    ServerName your-domain.com
    DocumentRoot /path/to/public

    <Directory /path/to/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

4. **SSL сертификат** (рекомендуется)
```bash
# Использовать Let's Encrypt или другой CA
```

## 🔧 Разработка

### Добавление новой функциональности

1. **Создать миграцию**
```bash
php artisan make:migration create_new_table
```

2. **Создать модель**
```bash
php artisan make:model NewModel
```

3. **Создать контроллер**
```bash
php artisan make:controller Admin/NewController --resource
```

4. **Добавить маршруты**
```php
// routes/admin.php
Route::resource('new-resources', NewController::class);
```

5. **Создать views**
```bash
# resources/views/admin/new-resources/
```

### Code Style
```bash
# Проверить стиль кода
./vendor/bin/pint --test

# Исправить стиль кода
./vendor/bin/pint
```

## 📈 Мониторинг и логи

### Логи приложения
```
storage/logs/laravel.log
```

### Очереди задач
```bash
# Запуск обработчика очередей
php artisan queue:work

# Мониторинг очередей
php artisan queue:monitor
```

### Кэширование
```bash
# Очистить все кэши
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 🤝 Contributing

1. Fork проект
2. Создать feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit изменения (`git commit -m 'Add some AmazingFeature'`)
4. Push в branch (`git push origin feature/AmazingFeature`)
5. Создать Pull Request

## 📝 Лицензия

Этот проект лицензирован под MIT License - см. файл [LICENSE](LICENSE) для деталей.

## 📞 Поддержка

Для вопросов и поддержки:
- Создайте issue в репозитории
- Напишите на email: support@todrive.com

## 🔄 Changelog

### v1.0.0 (2026-04-20)
- Первая стабильная версия
- Полная система управления складом
- Многоуровневая ролевая система
- Темная/светлая тема
- Адаптивный дизайн

---

**To Drive** - ваш надежный партнер в онлайн-торговле! 🛒✨
