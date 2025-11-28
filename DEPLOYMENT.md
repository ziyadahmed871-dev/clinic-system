# Production Deployment Guide

## ⚠️ Pre-Deployment Checklist

### Security & Configuration

- [ ] Environment variables configured (`.env`)
- [ ] `APP_KEY` generated (`php artisan key:generate`)
- [ ] `APP_DEBUG=false` in production
- [ ] `APP_ENV=production`
- [ ] HTTPS/SSL certificate installed
- [ ] Database credentials secured
- [ ] CORS configured for allowed origins
- [ ] Rate limiting enabled
- [ ] Input validation active on all endpoints

### Database

- [ ] Database backups configured
- [ ] Migrations tested in production environment
- [ ] Database user has minimum required permissions
- [ ] Foreign key constraints verified
- [ ] Indexes optimized for queries
- [ ] Regular backup schedule established

### Code Quality

- [ ] All tests passing
- [ ] Code style consistent (PSR-12)
- [ ] Static analysis clean (PHPStan)
- [ ] No TODO/FIXME comments in critical paths
- [ ] Error logging configured
- [ ] Request/response logging active

### File Storage

- [ ] `storage/` directory writable
- [ ] `bootstrap/cache/` writable
- [ ] Scan files store location configured
- [ ] File upload limits set
- [ ] Storage cleanup jobs scheduled

---

## 🔧 Environment Setup

### Production `.env` Configuration

```bash
APP_NAME="Clinic Management"
APP_ENV=production
APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=clinic_production
DB_USERNAME=clinic_user
DB_PASSWORD=secure_random_password_here

# Mail
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-server
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=email_password
MAIL_FROM_ADDRESS=noreply@your-domain.com
MAIL_FROM_NAME="${APP_NAME}"

# Cache & Session
CACHE_DRIVER=redis
SESSION_DRIVER=cookie
QUEUE_CONNECTION=database

# File Storage
FILESYSTEM_DRIVER=local

# AI Service
USE_MOCK_AI=false
HUGGINGFACE_API_KEY=hf_your_api_key_here
HUGGINGFACE_MODEL_ID=your-model-id

# Sanctum (for later)
SANCTUM_STATEFUL_DOMAINS=your-domain.com
SANCTUM_GUARD=sanctum
```

### Important: Change These in Production

1. **Generate new APP_KEY:**

```bash
php artisan key:generate
```

2. **Update visibility in models** (search for `TODO` comments):

```bash
# In each model file:
# Change: public $visible = [...]
# To: protected $visible = [...]
```

3. **Update controllers** - make methods private where appropriate:

```php
// Before: public function store(Request $request)
// After: private function validateAndStore(Request $request)
```

4. **Configure proper logging:**

```php
// config/logging.php
'default' => env('LOG_CHANNEL', 'stack'),
'channels' => [
    'stack' => [
        'driver' => 'stack',
        'channels' => ['single', 'sentry'],
    ],
    'sentry' => [
        'driver' => 'sentry',
    ],
]
```

---

## 🚀 Deployment Steps

### Step 1: Code Deployment

```bash
# Clone repository
git clone https://github.com/your-org/clinic-backend.git
cd clinic-backend

# Install dependencies
composer install --no-dev --optimize-autoloader

# Install frontend dependencies
npm install --production
npm run build
```

### Step 2: Laravel Configuration

```bash
# Copy environment file
cp .env.production .env

# Generate application key
php artisan key:generate

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Publish assets
php artisan storage:link
```

### Step 3: Database Setup

```bash
# Run migrations (first deployment)
php artisan migrate --force

# Seed initial data
php artisan db:seed --force

# Or for subsequent deployments:
php artisan migrate --force
```

### Step 4: Web Server Configuration

#### Nginx Configuration

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name your-domain.com www.your-domain.com;

    # Redirect to HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name your-domain.com www.your-domain.com;

    # SSL Configuration
    ssl_certificate /etc/ssl/certs/your-cert.pem;
    ssl_certificate_key /etc/ssl/private/your-key.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    root /var/www/clinic/public;
    index index.php;

    # Security Headers
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    # CORS Headers
    add_header Access-Control-Allow-Origin "https://your-frontend.com" always;
    add_header Access-Control-Allow-Methods "GET, POST, PUT, DELETE, OPTIONS" always;
    add_header Access-Control-Allow-Headers "Content-Type, Authorization" always;

    # Gzip Compression
    gzip on;
    gzip_types text/plain text/css text/xml text/javascript application/x-javascript application/xml+rss;
    gzip_min_length 1000;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }

    # Cache static assets
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

#### Apache Configuration (.htaccess)

```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} ^(.*)
    RewriteRule .* - [e=HTTP_AUTHORIZATION:%1]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

# Security Headers
<IfModule mod_headers.c>
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-XSS-Protection "1; mode=block"
</IfModule>
```

### Step 5: Queue & Cron Setup

#### Laravel Scheduler (Cron)

```bash
# Add to crontab
* * * * * cd /var/www/clinic && php artisan schedule:run >> /dev/null 2>&1
```

#### Queue Worker

```bash
# Start queue worker
php artisan queue:work --daemon

# Or with supervisor (recommended)
# Create /etc/supervisor/conf.d/clinic-worker.conf:
```

```ini
[program:clinic-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/clinic/artisan queue:work --queue=default --tries=3 --timeout=90
autostart=true
autorestart=true
numprocs=8
redirect_stderr=true
stdout_logfile=/var/www/clinic/storage/logs/worker.log
stopwaitsecs=3600
```

---

## 🔒 Security Hardening

### API Security

```php
// config/cors.php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_methods' => ['*'],
'allowed_origins' => ['https://your-frontend.com'],
'allowed_origins_patterns' => [],
'allowed_headers' => ['*'],
'exposed_headers' => ['X-Total-Count'],
'max_age' => 0,
'supports_credentials' => true,
```

### Rate Limiting

```php
// routes/api.php
Route::middleware('throttle:60,1')->group(function () {
    Route::post('/auth/doctor/login', [DoctorAuthController::class, 'login']);
    Route::post('/auth/patient/login', [PatientAuthController::class, 'login']);
});

Route::middleware(['auth:doctor_api', 'throttle:100,1'])->group(function () {
    // Protected routes
});
```

### Input Sanitization

```php
// All requests already have validation
// Add additional sanitization if needed:

class ScanSubmissionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:51200',
            'scan_type' => 'required|in:CT,MRI,X-ray,Ultrasound,PET',
            'appointment_id' => 'required|exists:appointments,id',
        ]);

        // File is automatically sanitized by Laravel validation
        // Filename is sanitized before storage
    }
}
```

### Database Security

```php
// Use parameterized queries (already done with Eloquent)
$appointment = Appointment::where('id', $id)
    ->where('doctor_id', auth()->id())
    ->firstOrFail();

// Never do raw queries with user input:
// ❌ Bad: DB::select("SELECT * FROM appointments WHERE id = $id")
```

---

## 📊 Monitoring & Maintenance

### Logging Configuration

```php
// config/logging.php
'channels' => [
    'stack' => [
        'driver' => 'stack',
        'channels' => ['single', 'sentry'],
        'ignore_exceptions' => false,
    ],
    'sentry' => [
        'driver' => 'sentry',
        'dsn' => env('SENTRY_LARAVEL_DSN'),
    ],
]
```

### Performance Monitoring

```php
// routes/api.php - Add middleware to track slow requests
Route::middleware(['log.request.time'])->group(function () {
    // All routes
});

// app/Http/Middleware/LogRequestTime.php
public function handle(Request $request, Closure $next)
{
    $start = microtime(true);
    $response = $next($request);
    $duration = microtime(true) - $start;

    if ($duration > 1) { // Log if slower than 1 second
        Log::warning('Slow API request', [
            'path' => $request->path(),
            'method' => $request->method(),
            'duration_ms' => round($duration * 1000),
        ]);
    }

    return $response;
}
```

### Health Checks

```bash
# Regular health check endpoint
curl https://your-domain.com/api/health

# Set up monitoring service (e.g., Uptime Robot)
# Monitor: https://your-domain.com/api/health
# Frequency: Every 5 minutes
```

### Database Backups

```bash
# Automated daily backup at 2 AM
# Add to crontab:
0 2 * * * mysqldump -u clinic_user -p clinic_production > /backups/clinic_$(date +%Y%m%d).sql

# Or with Laravel:
* * * * * cd /var/www/clinic && php artisan backup:run >> /dev/null 2>&1
```

---

## 🔄 Continuous Integration/Deployment

### GitHub Actions Example

```yaml
name: Deploy to Production

on:
    push:
        branches: [main]

jobs:
    deploy:
        runs-on: ubuntu-latest
        steps:
            - uses: actions/checkout@v2

            - name: Setup PHP
              uses: shivammathur/setup-php@v2
              with:
                  php-version: '8.2'
                  extensions: mbstring, sqlite, pdo, curl

            - name: Install dependencies
              run: composer install --no-dev --optimize-autoloader

            - name: Run tests
              run: php artisan test

            - name: Deploy to server
              uses: easingthemes/ssh-deploy@main
              env:
                  SSH_PRIVATE_KEY: ${{ secrets.DEPLOY_KEY }}
                  ARGS: '-rltgoDzvO --delete'
                  SOURCE: '.'
                  TARGET: '/var/www/clinic'
                  REMOTE_HOST: ${{ secrets.REMOTE_HOST }}
                  REMOTE_USER: ${{ secrets.REMOTE_USER }}

            - name: Run migrations
              run: ssh ${{ secrets.REMOTE_USER }}@${{ secrets.REMOTE_HOST }} 'cd /var/www/clinic && php artisan migrate --force'
```

---

## 🆘 Troubleshooting Deployment

### Common Issues

**Issue: 500 Error on production but works locally**

```bash
# Check error logs
tail -f /var/www/clinic/storage/logs/laravel.log

# Check permissions
chmod -R 755 /var/www/clinic/storage
chmod -R 755 /var/www/clinic/bootstrap/cache

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

**Issue: Database connection refused**

```bash
# Verify database is running
mysql -u clinic_user -p -h your-db-host clinic_production

# Check .env database credentials
cat .env | grep DB_

# Test connection from Laravel
php artisan tinker
>>> DB::connection()->getPdo()
```

**Issue: Upload fails - permission denied**

```bash
# Fix storage permissions
sudo chown -R www-data:www-data /var/www/clinic/storage
sudo chmod -R 775 /var/www/clinic/storage

# Create scans directory
mkdir -p /var/www/clinic/storage/app/scans
chmod -R 775 /var/www/clinic/storage/app/scans
```

**Issue: API returns 401 on valid token**

```bash
# Verify token column exists in database
php artisan tinker
>>> Doctor::first()->api_token

# Check AUTH_TOKEN matches database
# Verify guard configuration in config/auth.php
```

---

## 📝 Post-Deployment Checklist

- [ ] Test all endpoints with production data
- [ ] Verify HTTPS working and redirects from HTTP
- [ ] Check email notifications sending
- [ ] Verify file uploads working
- [ ] Monitor error logs for 24 hours
- [ ] Test failover/backup procedures
- [ ] Document deployment steps
- [ ] Set up monitoring alerts
- [ ] Schedule regular backups
- [ ] Plan rollback procedure

---

## 🎯 Future Enhancements (Phase 2)

### Add Sanctum Integration

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate

# Update guards in config/auth.php
'doctor_api' => ['driver' => 'sanctum', 'provider' => 'doctors']
'patient_api' => ['driver' => 'sanctum', 'provider' => 'patients']
```

### Enable Real HuggingFace Integration

```bash
# Set in .env
USE_MOCK_AI=false
HUGGINGFACE_API_KEY=hf_xxxxxxxxxxxxx

# Test with sample images
php artisan tinker
>>> app(AIService::class)->analyzeScan('/path/to/scan.jpg')
```

### Add WebSocket Support

```bash
composer require laravel-echo-server
npm install laravel-echo socket.io
# Enable real-time messaging
```

### Enable Caching Layer

```bash
# Install Redis
# Update CACHE_DRIVER=redis in .env
# Cache frequently accessed data
```

---

## 📞 Support & Emergency Procedures

### Emergency Rollback

```bash
# If deployment fails:
git revert HEAD
composer install
php artisan migrate:rollback
php artisan cache:clear
# Restart web server and queue workers
```

### Database Recovery

```bash
# From recent backup
mysql -u clinic_user -p clinic_production < /backups/clinic_latest.sql

# Verify data
php artisan tinker
>>> Doctor::count()
>>> Appointment::count()
```

---

**Deployment Status:** Ready for production  
**Last Updated:** November 21, 2025  
**Recommended Hosting:** DigitalOcean, AWS, or similar managed hosting platform
