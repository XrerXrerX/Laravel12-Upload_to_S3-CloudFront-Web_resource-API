# Troubleshooting Laravel Sanctum API

## Error: "Call to undefined method App\Models\User::createToken()"

### Penyebab

Error ini terjadi karena User model belum menggunakan trait `HasApiTokens` dari Laravel Sanctum.

### Solusi

#### 1. Pastikan User Model Menggunakan HasApiTokens Trait

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // ← Tambahkan ini

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // ← Tambahkan HasApiTokens

    // ... rest of the model
}
```

#### 2. Pastikan Migration Personal Access Tokens Sudah Dijalankan

```bash
php artisan migrate:status
```

Pastikan migration `2025_08_15_031527_create_personal_access_tokens_table` sudah dijalankan.

Jika belum, jalankan:

```bash
php artisan migrate
```

#### 3. Pastikan Laravel Sanctum Terinstall

```bash
composer require laravel/sanctum
```

#### 4. Publish Sanctum Configuration (jika belum)

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

#### 5. Clear Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

### Testing

#### 1. Test dengan Tinker

```bash
php artisan tinker
```

```php
$user = App\Models\User::first();
$token = $user->createToken('test-token')->plainTextToken;
echo $token;
```

#### 2. Test API Endpoint

```bash
# Start server
php artisan serve

# Test login (di terminal lain)
curl -X POST "http://localhost:8000/api/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password123",
    "device_name": "Test Device"
  }'
```

### User Credentials untuk Testing

Setelah menjalankan seeder, gunakan credentials berikut:

```
Email: user@example.com
Password: password123
```

Atau:

```
Email: admin@example.com
Password: password123
```

Atau:

```
Email: test@example.com
Password: password123
```

### Common Issues

#### 1. "Class 'Laravel\Sanctum\HasApiTokens' not found"

**Solusi:**

```bash
composer require laravel/sanctum
composer dump-autoload
```

#### 2. "Table 'personal_access_tokens' doesn't exist"

**Solusi:**

```bash
php artisan migrate
```

#### 3. "No application encryption key has been specified"

**Solusi:**

```bash
php artisan key:generate
```

#### 4. CORS Issues

**Solusi:** Pastikan CORS dikonfigurasi di `config/cors.php`:

```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_methods' => ['*'],
'allowed_origins' => ['*'],
'allowed_headers' => ['*'],
```

### Verification Steps

1. **Check User Model:**

    ```php
    // Di tinker
    $user = App\Models\User::first();
    $methods = get_class_methods($user);
    var_dump(in_array('createToken', $methods)); // Should return true
    ```

2. **Check Database:**

    ```sql
    -- Pastikan tabel personal_access_tokens ada
    SHOW TABLES LIKE 'personal_access_tokens';
    ```

3. **Check Routes:**

    ```bash
    php artisan route:list --path=api
    ```

4. **Check Sanctum Config:**
    ```bash
    php artisan config:show sanctum
    ```

### Complete Setup Checklist

- [ ] Laravel Sanctum installed (`composer require laravel/sanctum`)
- [ ] User model uses `HasApiTokens` trait
- [ ] Migration `personal_access_tokens` table executed
- [ ] Sanctum config published (if needed)
- [ ] Cache cleared
- [ ] Server running (`php artisan serve`)
- [ ] Test user created with known credentials
- [ ] API endpoints accessible

### Debug Commands

```bash
# Check Laravel version
php artisan --version

# Check installed packages
composer show | grep sanctum

# Check database migrations
php artisan migrate:status

# Check routes
php artisan route:list --path=api

# Clear all caches
php artisan optimize:clear
```

### Still Having Issues?

1. **Check Laravel Logs:**

    ```bash
    tail -f storage/logs/laravel.log
    ```

2. **Enable Debug Mode:**

    ```env
    APP_DEBUG=true
    ```

3. **Check PHP Version:**

    ```bash
    php --version
    ```

    Laravel Sanctum requires PHP 8.1+

4. **Reinstall Sanctum:**
    ```bash
    composer remove laravel/sanctum
    composer require laravel/sanctum
    php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
    php artisan migrate
    ```
