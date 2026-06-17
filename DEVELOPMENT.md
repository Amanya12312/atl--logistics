# Руководство по разработке To Drive

## Соглашения по коду

### PHP Code Style

Проект использует Laravel Pint для автоматического форматирования кода.

```bash
# Проверить стиль кода
./vendor/bin/pint --test

# Исправить стиль кода
./vendor/bin/pint
```

#### Основные правила:
- Использовать 4 пробела для отступов
- Максимальная длина строки: 120 символов
- Использовать type hints для параметров и возвращаемых значений
- Использовать camelCase для переменных и методов
- Использовать PascalCase для классов

### JavaScript/TypeScript

```javascript
// Правильно
const userName = 'John';
function getUserData(userId) {
    return fetch(`/api/users/${userId}`);
}

// Неправильно
const username = 'John';
function getuserData(userId) {
    return fetch('/api/users/' + userId);
}
```

### CSS/SCSS

```css
/* Правильно */
.product-card {
    background-color: var(--background);
    border: 1px solid var(--border);
    border-radius: 0.5rem;
    padding: 1rem;
}

/* Неправильно */
.product-card{
    background-color:#fff;
    border:1px solid #e5e7eb;border-radius:8px;padding:16px;
}
```

## Структура коммитов

```
тип(область): краткое описание

Подробное описание изменений

BREAKING CHANGE: описание критических изменений
```

### Типы коммитов:
- `feat`: новая функциональность
- `fix`: исправление багов
- `docs`: изменения документации
- `style`: форматирование кода
- `refactor`: рефакторинг
- `test`: добавление тестов
- `chore`: обслуживание проекта

### Примеры:
```
feat(auth): add two-factor authentication

- Add TOTP support
- Add backup codes
- Update login flow

fix(cart): resolve duplicate items issue

Prevent adding same product multiple times to cart
```

## Рабочий процесс разработки

### 1. Создание задачи

1. Создать issue в GitHub с описанием задачи
2. Назначить метки (bug, enhancement, feature)
3. Оценить сложность (story points)

### 2. Разработка

1. Создать ветку от `main`:
```bash
git checkout -b feature/user-authentication
```

2. Регулярно коммитить изменения:
```bash
git add .
git commit -m "feat(auth): implement user login"
```

3. Пушить изменения:
```bash
git push origin feature/user-authentication
```

### 3. Code Review

1. Создать Pull Request
2. Запросить ревью от коллег
3. Исправить замечания
4. Получить approval

### 4. Тестирование

```bash
# Запуск всех тестов
php artisan test

# С покрытием
php artisan test --coverage

# Конкретный тест
php artisan test tests/Feature/AuthTest.php
```

### 5. Деплой

После мерджа в main:
```bash
# Автоматический деплой через CI/CD
# Или ручной деплой
php artisan migrate
php artisan cache:clear
```

## Создание новой функциональности

### 1. Модель + Миграция

```bash
php artisan make:model Product -m
```

### 2. Контроллер

```bash
php artisan make:controller Admin/ProductController --resource
```

### 3. Form Request

```bash
php artisan make:request StoreProductRequest
```

### 4. API Resource

```bash
php artisan make:resource ProductResource
```

### 5. Policy

```bash
php artisan make:policy ProductPolicy --model=Product
```

### 6. Тесты

```bash
php artisan make:test ProductTest
```

### 7. Маршруты

```php
// routes/admin.php
Route::resource('products', ProductController::class);
```

### 8. Views

```bash
# Создать директорию
mkdir resources/views/admin/products

# Создать шаблоны
touch resources/views/admin/products/index.blade.php
touch resources/views/admin/products/create.blade.php
touch resources/views/admin/products/edit.blade.php
```

## API разработка

### Создание API ресурса

```php
php artisan make:resource ProductResource
```

```php
class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'created_at' => $this->created_at,
        ];
    }
}
```

### API контроллер

```php
class ProductController extends Controller
{
    public function index(): ProductResource
    {
        $products = Product::with('category')->paginate();
        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request): ProductResource
    {
        $product = Product::create($request->validated());
        return new ProductResource($product);
    }
}
```

## База данных

### Создание миграции

```bash
php artisan make:migration create_products_table
```

```php
public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2);
        $table->foreignId('category_id')->constrained();
        $table->string('image')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
```

### Создание сидера

```bash
php artisan make:seeder ProductSeeder
```

```php
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::factory(50)->create();
    }
}
```

### Создание фабрики

```bash
php artisan make:factory ProductFactory
```

```php
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 100, 10000),
            'category_id' => Category::factory(),
            'is_active' => true,
        ];
    }
}
```

## События и слушатели

### Создание события

```bash
php artisan make:event OrderCreated
```

```php
class OrderCreated
{
    public function __construct(
        public Order $order
    ) {}
}
```

### Создание слушателя

```bash
php artisan make:listener SendOrderConfirmation --event=OrderCreated
```

```php
class SendOrderConfirmation
{
    public function handle(OrderCreated $event): void
    {
        Mail::to($event->order->user->email)
            ->send(new OrderConfirmation($event->order));
    }
}
```

### Регистрация в EventServiceProvider

```php
protected $listen = [
    OrderCreated::class => [
        SendOrderConfirmation::class,
    ],
];
```

## Очереди и джобы

### Создание джоба

```bash
php artisan make:job ProcessOrder
```

```php
class ProcessOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Order $order
    ) {}

    public function handle(): void
    {
        // Логика обработки заказа
        $this->order->update(['status' => 'processing']);

        // Отправка уведомлений
        $this->order->user->notify(new OrderProcessing($this->order));
    }
}
```

### Запуск очередей

```bash
# Локально
php artisan queue:work

# В фоне
php artisan queue:work --daemon

# С конкретной очередью
php artisan queue:work --queue=orders
```

## Тестирование

### Unit тест

```php
class ProductServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_product(): void
    {
        $data = [
            'name' => 'Test Product',
            'price' => 100.00,
            'category_id' => Category::factory()->create()->id,
        ];

        $product = app(ProductService::class)->create($data);

        $this->assertDatabaseHas('products', $data);
        $this->assertEquals('Test Product', $product->name);
    }
}
```

### Feature тест

```php
class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_product(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/admin/products', [
                'name' => 'New Product',
                'price' => 99.99,
                'category_id' => $category->id,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'name', 'price']
            ]);
    }
}
```

### E2E тест с Cypress/Playwright

```javascript
// cypress/integration/products.spec.js
describe('Products', () => {
    it('should display products list', () => {
        cy.visit('/products');
        cy.contains('Наши товары');
        cy.get('.product-card').should('have.length.greaterThan', 0);
    });

    it('should add product to cart', () => {
        cy.visit('/products/1');
        cy.get('[data-cy=add-to-cart]').click();
        cy.get('[data-cy=cart-count]').should('contain', '1');
    });
});
```

## Отладка и профилирование

### Laravel Debugbar

```bash
composer require barryvdh/laravel-debugbar --dev
```

### Логирование

```php
// Информационное сообщение
Log::info('User logged in', ['user_id' => $user->id]);

// Ошибка
Log::error('Payment failed', [
    'order_id' => $order->id,
    'error' => $e->getMessage()
]);
```

### Telescope (для разработки)

```bash
composer require laravel/telescope
php artisan telescope:install
php artisan migrate
```

## Производительность

### Оптимизация запросов

```php
// Плохо - N+1 проблема
$orders = Order::all();
foreach ($orders as $order) {
    echo $order->user->name; // Отдельный запрос для каждого заказа
}

// Хорошо - eager loading
$orders = Order::with('user')->get();
foreach ($orders as $order) {
    echo $order->user->name; // Один дополнительный запрос
}
```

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

### Оптимизация изображений

```php
// Использовать spatie/laravel-image-optimizer
composer require spatie/laravel-image-optimizer
```

## Безопасность

### Валидация данных

```php
class StoreProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:999999.99',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название товара обязательно',
            'price.min' => 'Цена должна быть положительной',
        ];
    }
}
```

### Авторизация

```php
class ProductPolicy
{
    public function update(User $user, Product $product): bool
    {
        return $user->role === 'admin' ||
               ($user->role === 'storekeeper' && $user->warehouse_id === $product->warehouse_id);
    }
}
```

### Защита от XSS

```php
// Blade автоматически экранирует вывод
{{ $userInput }} // Безопасно

// Для HTML контента
{!! $trustedHtml !!} // Использовать с осторожностью
```

## CI/CD

### GitHub Actions

```yaml
# .github/workflows/ci.yml
name: CI

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest

    steps:
      - uses: actions/checkout@v2

      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: '8.2'

      - name: Install dependencies
        run: composer install

      - name: Run tests
        run: php artisan test --coverage

      - name: Check code style
        run: ./vendor/bin/pint --test
```

## Полезные команды

```bash
# Очистка кэша
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Оптимизация для продакшена
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Работа с очередями
php artisan queue:work
php artisan queue:failed
php artisan queue:retry all

# Работа с БД
php artisan migrate
php artisan migrate:rollback
php artisan db:seed

# Создание компонентов
php artisan make:model Product -m
php artisan make:controller ProductController --resource
php artisan make:request StoreProductRequest
php artisan make:resource ProductResource
php artisan make:test ProductTest
php artisan make:factory ProductFactory
php artisan make:seeder ProductSeeder
```

## Ресурсы для изучения

- [Laravel Documentation](https://laravel.com/docs)
- [Laracasts](https://laracasts.com)
- [Laravel News](https://laravel-news.com)
- [PHP The Right Way](https://phptherightway.com)
- [Clean Code](https://www.oreilly.com/library/view/clean-code/9780136083238/)

## Поддержка

При возникновении вопросов:
1. Проверьте документацию
2. Поищите в существующих issues
3. Создайте новый issue с подробным описанием
4. Обратитесь к ментору команды