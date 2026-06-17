# Развертывание To Drive

## Требования к серверу

### Минимальные требования:
- **PHP**: 8.2 или выше
- **Node.js**: 18.x или выше
- **Composer**: 2.x
- **NPM**: 8.x или выше
- **База данных**: MySQL 8.0 / PostgreSQL 13+ / SQLite 3.35+
- **Веб-сервер**: Nginx или Apache
- **SSL**: HTTPS сертификат (Let's Encrypt)

### Рекомендуемые требования:
- **CPU**: 2+ ядер
- **RAM**: 4GB+
- **SSD**: 20GB+
- **Redis**: Для кэширования и сессий

## Подготовка сервера

### 1. Установка PHP и расширений

```bash
# Ubuntu/Debian
sudo apt update
sudo apt install php8.2 php8.2-cli php8.2-fpm php8.2-mysql php8.2-pgsql php8.2-sqlite3 php8.2-redis php8.2-xml php8.2-curl php8.2-zip php8.2-mbstring php8.2-gd php8.2-intl

# CentOS/RHEL
sudo yum install php php-cli php-fpm php-mysql php-pgsql php-sqlite3 php-redis php-xml php-curl php-zip php-mbstring php-gd php-intl
```

### 2. Установка Composer

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 3. Установка Node.js и NPM

```bash
# Ubuntu/Debian
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# Или через NVM
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.39.0/install.sh | bash
source ~/.bashrc
nvm install 18
nvm use 18
```

### 4. Установка веб-сервера

#### Nginx

```bash
sudo apt install nginx
```

Конфигурация Nginx:

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/to-drive/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    location ~ /\.ht {
        deny all;
    }

    # Кэширование статических файлов
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

#### Apache

```bash
sudo apt install apache2 libapache2-mod-php
```

Конфигурация Apache (.htaccess в public/):

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

### 5. Установка базы данных

#### MySQL

```bash
sudo apt install mysql-server
sudo mysql_secure_installation

# Создание базы данных
mysql -u root -p
CREATE DATABASE to_drive CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'to_drive'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON to_drive.* TO 'to_drive'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### PostgreSQL

```bash
sudo apt install postgresql postgresql-contrib
sudo -u postgres psql
CREATE DATABASE to_drive;
CREATE USER to_drive WITH PASSWORD 'secure_password';
GRANT ALL PRIVILEGES ON DATABASE to_drive TO to_drive;
\q
```

### 6. Установка Redis (опционально)

```bash
sudo apt install redis-server
sudo systemctl enable redis-server
sudo systemctl start redis-server
```

## Развертывание приложения

### 1. Клонирование репозитория

```bash
cd /var/www
git clone https://github.com/your-username/to-drive.git
cd to-drive
```

### 2. Установка зависимостей

```bash
# PHP зависимости
composer install --no-dev --optimize-autoloader

# Node.js зависимости
npm install

# Сборка assets
npm run build
```

### 3. Настройка окружения

```bash
cp .env.example .env
```

Отредактируйте `.env`:

```env
APP_NAME="To Drive"
APP_ENV=production
APP_KEY=base64:your-generated-key
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=to_drive
DB_USERNAME=to_drive
DB_PASSWORD=secure_password

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@domain.com
MAIL_FROM_NAME="${APP_NAME}"

# Другие настройки...
```

### 4. Генерация ключа приложения

```bash
php artisan key:generate
```

### 5. Миграции и сиды

```bash
php artisan migrate --seed
```

### 6. Оптимизация для продакшена

```bash
# Кэширование конфигурации
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Оптимизация автозагрузчика
composer dump-autoload --optimize

# Создание символических ссылок
php artisan storage:link
```

### 7. Настройка прав доступа

```bash
# Установка правильных прав
sudo chown -R www-data:www-data /var/www/to-drive
sudo chmod -R 755 /var/www/to-drive
sudo chmod -R 775 /var/www/to-drive/storage
sudo chmod -R 775 /var/www/to-drive/bootstrap/cache
```

## SSL сертификат

### Let's Encrypt (бесплатно)

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d your-domain.com
```

## Настройка очередей

### Supervisor для управления очередями

```bash
sudo apt install supervisor
```

Создайте конфигурацию `/etc/supervisor/conf.d/to-drive.conf`:

```ini
[program:to-drive-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/to-drive/artisan queue:work --sleep=3 --tries=3 --max-jobs=1000
directory=/var/www/to-drive
autostart=true
autorestart=true
numprocs=2
user=www-data
redirect_stderr=true
stdout_logfile=/var/www/to-drive/storage/logs/worker.log
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start to-drive-worker:*
```

## Настройка мониторинга

### Laravel Telescope (для разработки)

```bash
composer require laravel/telescope
php artisan telescope:install
php artisan migrate
```

### Логирование

```bash
# Настройка logrotate для Laravel логов
sudo nano /etc/logrotate.d/laravel

/var/www/to-drive/storage/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
    postrotate
        /usr/bin/supervisorctl reload
    endscript
}
```

## Резервное копирование

### Автоматическое бэкапирование

Создайте скрипт `/usr/local/bin/backup-to-drive.sh`:

```bash
#!/bin/bash

BACKUP_DIR="/var/backups/to-drive"
DATE=$(date +%Y%m%d_%H%M%S)
DB_NAME="to_drive"
DB_USER="to_drive"
DB_PASS="secure_password"

mkdir -p $BACKUP_DIR

# Бэкап базы данных
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_$DATE.sql

# Бэкап файлов
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/to-drive/storage

# Удаление старых бэкапов (старше 30 дней)
find $BACKUP_DIR -name "*.sql" -mtime +30 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete

echo "Backup completed: $DATE"
```

Добавьте в crontab:

```bash
sudo crontab -e
# Ежедневный бэкап в 2:00
0 2 * * * /usr/local/bin/backup-to-drive.sh
```

## Мониторинг производительности

### Настройка New Relic или аналогичного инструмента

```bash
# Установка New Relic PHP агента
echo 'deb http://apt.newrelic.com/debian/ newrelic non-free' | sudo tee /etc/apt/sources.list.d/newrelic.list
wget -O- https://download.newrelic.com/548C16BF.gpg | sudo apt-key add -
sudo apt update
sudo apt install newrelic-php5
sudo newrelic-install install
```

### Настройка Laravel Horizon (для очередей)

```bash
composer require laravel/horizon
php artisan horizon:install
php artisan migrate
```

## CDN для статических файлов

### Cloudflare

1. Зарегистрируйтесь на Cloudflare
2. Добавьте ваш домен
3. Обновите DNS записи
4. Настройте правила кэширования

### AWS CloudFront

```bash
# Используйте AWS CLI или SDK для загрузки файлов
aws s3 sync /var/www/to-drive/public s3://your-bucket-name --delete
```

## Масштабирование

### Горизонтальное масштабирование

1. **Load Balancer**: Настройте Nginx или AWS ELB
2. **Database Read Replicas**: Настройте реплики для чтения
3. **Redis Cluster**: Для кэширования и сессий
4. **File Storage**: Используйте S3 или аналог

### Вертикальное масштабирование

1. **Database Optimization**:
```sql
-- Добавление индексов
CREATE INDEX idx_orders_user_id ON orders(user_id);
CREATE INDEX idx_products_category_id ON products(category_id);

-- Оптимизация запросов
EXPLAIN SELECT * FROM orders WHERE user_id = 1;
```

2. **Caching Strategy**:
```php
// Кэширование на уровне приложения
Cache::remember('categories', 3600, function () {
    return Category::all();
});

// HTTP кэширование
Route::middleware('cache.headers:public;max_age=3600')->get('/api/products', [ProductController::class, 'index']);
```

## Безопасность

### Firewall

```bash
sudo apt install ufw
sudo ufw enable
sudo ufw allow ssh
sudo ufw allow 'Nginx Full'
sudo ufw allow 3306  # MySQL (только локально)
```

### Fail2Ban

```bash
sudo apt install fail2ban
sudo systemctl enable fail2ban
sudo systemctl start fail2ban
```

### Настройка PHP

```ini
# /etc/php/8.2/fpm/php.ini
upload_max_filesize = 10M
post_max_size = 10M
memory_limit = 256M
max_execution_time = 300
display_errors = Off
log_errors = On
```

## Обновление приложения

### Zero-downtime deployment

```bash
# Создание нового релиза
cd /var/www/to-drive
git pull origin main

# Установка зависимостей
composer install --no-dev --optimize-autoloader
npm install
npm run build

# Миграции
php artisan migrate

# Очистка кэша
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Перезапуск очередей
sudo supervisorctl restart to-drive-worker:*

# Проверка здоровья
curl -f https://your-domain.com/health
```

## Мониторинг и алерты

### Health Check Endpoint

Создайте маршрут для проверки здоровья:

```php
// routes/web.php
Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        Cache::store()->getStore()->connection()->ping();
        return response('OK', 200);
    } catch (Exception $e) {
        return response('ERROR', 500);
    }
});
```

### Настройка алертов

Используйте сервисы вроде:
- **UptimeRobot**: Мониторинг доступности
- **DataDog** или **New Relic**: Полный мониторинг
- **Sentry**: Отслеживание ошибок

## Troubleshooting

### Распространенные проблемы

1. **Permission denied**:
```bash
sudo chown -R www-data:www-data /var/www/to-drive
sudo chmod -R 755 /var/www/to-drive
sudo chmod -R 775 /var/www/to-drive/storage
```

2. **Class not found**:
```bash
composer dump-autoload
php artisan config:clear
```

3. **Assets not loading**:
```bash
npm run build
php artisan cache:clear
```

4. **Database connection error**:
```bash
php artisan config:cache
# Проверьте настройки в .env
```

5. **Queue not working**:
```bash
sudo supervisorctl status
sudo supervisorctl restart to-drive-worker:*
```

## Контакты поддержки

При возникновении проблем с развертыванием:
- Проверьте логи: `/var/www/to-drive/storage/logs/`
- Проверьте логи Nginx: `/var/log/nginx/`
- Проверьте логи PHP-FPM: `/var/log/php8.2-fpm.log`
- Создайте issue в репозитории с подробным описанием проблемы