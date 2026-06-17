# Архитектура To Drive

## Обзор системы

To Drive построен на микросервисной архитектуре с использованием Laravel в качестве основного фреймворка. Система разделена на несколько слоев для обеспечения масштабируемости и поддерживаемости.

## Архитектурные принципы

### SOLID принципы
- **Single Responsibility**: Каждый класс отвечает только за одну функцию
- **Open/Closed**: Код открыт для расширения, закрыт для модификации
- **Liskov Substitution**: Подклассы могут заменять базовые классы
- **Interface Segregation**: Клиенты не зависят от неиспользуемых интерфейсов
- **Dependency Inversion**: Зависимости от абстракций, а не от конкретных реализаций

### Domain-Driven Design (DDD)
- **Entities**: Бизнес-сущности (User, Product, Order)
- **Value Objects**: Объекты-значения (Address, Money)
- **Repositories**: Абстракции для доступа к данным
- **Services**: Бизнес-логика
- **Events**: События системы

## Структура приложения

```
app/
├── Console/              # Команды Artisan
├── Events/               # События системы
├── Exceptions/           # Пользовательские исключения
├── Http/
│   ├── Controllers/      # Контроллеры
│   ├── Middleware/       # Middleware
│   ├── Requests/         # Form Request классы
│   └── Resources/        # API Resources
├── Jobs/                 # Очередные задачи
├── Listeners/            # Слушатели событий
├── Mail/                 # Email классы
├── Models/               # Модели Eloquent
├── Notifications/        # Уведомления
├── Policies/             # Политики авторизации
├── Providers/            # Service Providers
├── Services/             # Бизнес-логика сервисы
└── Traits/               # Переиспользуемые трейты
```

## Слои архитектуры

### 1. Presentation Layer (Представление)

#### Controllers
```php
class ProductController extends Controller
{
    public function index(ProductService $service): JsonResponse
    {
        $products = $service->getAll();
        return ProductResource::collection($products);
    }
}
```

#### API Resources
```php
class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'category' => new CategoryResource($this->category),
        ];
    }
}
```

#### Views (Blade templates)
- Server-side rendering с Alpine.js для интерактивности
- Компонентная архитектура
- Темизация через CSS Custom Properties

### 2. Application Layer (Приложение)

#### Services
```php
class OrderService
{
    public function create(array $data, User $user): Order
    {
        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $this->calculateTotal($data['items']),
            ]);

            foreach ($data['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            DB::commit();
            event(new OrderCreated($order));

            return $order;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
```

#### Jobs (Очередные задачи)
```php
class ProcessOrderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        // Обработка заказа в фоне
        $this->order->update(['status' => 'processing']);

        // Отправка уведомлений
        Notification::send($this->order->user, new OrderProcessing($this->order));
    }
}
```

### 3. Domain Layer (Домен)

#### Models (Сущности)
```php
class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'status', 'total_amount'];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
}
```

#### Events & Listeners
```php
class OrderCreated
{
    public function __construct(public Order $order) {}
}

class SendOrderConfirmation
{
    public function handle(OrderCreated $event): void
    {
        Mail::to($event->order->user->email)
            ->send(new OrderConfirmation($event->order));
    }
}
```

### 4. Infrastructure Layer (Инфраструктура)

#### Repositories
```php
interface ProductRepositoryInterface
{
    public function find(int $id): ?Product;
    public function search(string $query): Collection;
    public function getByCategory(int $categoryId): Collection;
}

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function find(int $id): ?Product
    {
        return Product::find($id);
    }

    public function search(string $query): Collection
    {
        return Product::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();
    }
}
```

#### Database Layer
- **Migrations**: Управление схемой БД
- **Seeders**: Заполнение тестовыми данными
- **Factories**: Генерация тестовых данных

## Паттерны проектирования

### Repository Pattern
```php
// Использование
$products = app(ProductRepositoryInterface::class)->search('laptop');
```

### Service Layer Pattern
```php
// Контроллер использует сервис
public function store(CreateProductRequest $request, ProductService $service)
{
    $product = $service->create($request->validated());
    return new ProductResource($product);
}
```

### Observer Pattern (Events)
```php
// Автоматическая реакция на события
Order::observe(OrderObserver::class);
```

### Strategy Pattern
```php
interface PaymentStrategy
{
    public function pay(Order $order): bool;
}

class StripePayment implements PaymentStrategy
{
    public function pay(Order $order): bool
    {
        // Логика оплаты через Stripe
    }
}
```

## Безопасность

### Аутентификация
- Laravel Breeze для базовой аутентификации
- Laravel Sanctum для API токенов
- Multi-factor authentication (опционально)

### Авторизация
```php
class OrderPolicy
{
    public function cancel(User $user, Order $order): bool
    {
        return $user->id === $order->user_id &&
               $order->canBeCancelled();
    }
}
```

### Валидация
```php
class CreateOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'delivery_address' => 'required|string|max:500',
        ];
    }
}
```

## Производительность

### Кэширование
```php
class ProductService
{
    public function getFeatured(): Collection
    {
        return Cache::remember('featured_products', 3600, function () {
            return Product::where('is_featured', true)->get();
        });
    }
}
```

### Оптимизация запросов
```php
// N+1 проблема решена
$orders = Order::with(['user', 'items.product'])->get();
```

### Очереди
```php
// Асинхронная обработка
ProcessOrderJob::dispatch($order)->onQueue('orders');
```

## Тестирование

### Unit Tests
```php
class ProductServiceTest extends TestCase
{
    public function test_can_create_product(): void
    {
        $data = ['name' => 'Test Product', 'price' => 100];
        $product = app(ProductService::class)->create($data);

        $this->assertEquals('Test Product', $product->name);
    }
}
```

### Feature Tests
```php
class OrderTest extends TestCase
{
    public function test_user_can_create_order(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/orders', [
                'items' => [['product_id' => $product->id, 'quantity' => 1]],
                'delivery_address' => 'Test Address'
            ]);

        $response->assertStatus(201);
    }
}
```

## Мониторинг и логирование

### Логирование
```php
Log::info('Order created', [
    'order_id' => $order->id,
    'user_id' => $order->user_id,
    'total' => $order->total_amount
]);
```

### Метрики
- Response time
- Error rate
- Database query performance
- Cache hit rate

## Деплоймент

### CI/CD Pipeline
```yaml
# .github/workflows/deploy.yml
name: Deploy
on: [push]
jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Deploy to production
        run: |
          composer install --no-dev
          php artisan migrate
          npm run build
```

### Docker
```dockerfile
FROM php:8.2-fpm

COPY . /var/www/html
WORKDIR /var/www/html

RUN composer install --no-dev
RUN npm install && npm run build

CMD ["php", "artisan", "serve", "--host=0.0.0.0"]
```

## Масштабируемость

### Горизонтальное масштабирование
- Load balancer для распределения нагрузки
- Redis для сессий и кэша
- Database read replicas

### Вертикальное масштабирование
- Оптимизация запросов
- Кэширование
- CDN для статических файлов

## Заключение

Архитектура To Drive обеспечивает:
- **Масштабируемость**: Горизонтальное и вертикальное масштабирование
- **Поддерживаемость**: Четкое разделение ответственности
- **Тестируемость**: Высокий уровень покрытия тестами
- **Производительность**: Оптимизированные запросы и кэширование
- **Безопасность**: Многоуровневая защита

Эта архитектура позволяет системе расти и развиваться вместе с бизнесом.