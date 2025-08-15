# Laravel Image Management API

API lengkap untuk manajemen gambar dengan autentikasi Laravel Sanctum.

## 🚀 Fitur

- ✅ **Autentikasi API** dengan Laravel Sanctum
- ✅ **Login/Register** untuk mendapatkan token
- ✅ **CRUD Images** (Create, Read, Update, Delete)
- ✅ **Upload ke Local Storage & S3**
- ✅ **Statistik Images**
- ✅ **Token Management** (refresh, logout, logout all)
- ✅ **Dokumentasi Lengkap**

## 📋 Prerequisites

- PHP 8.1+
- Laravel 11+
- MySQL/PostgreSQL
- Composer
- Node.js & NPM (untuk frontend)

## 🛠️ Setup

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup

```bash
php artisan migrate
php artisan db:seed
```

### 4. Storage Setup

```bash
php artisan storage:link
```

### 5. Run Server

```bash
php artisan serve
```

## 🔐 Autentikasi

### Login

```bash
curl -X POST "http://localhost:8000/api/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password123",
    "device_name": "My Device"
  }'
```

**Response:**

```json
{
    "message": "Login successful",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com"
    },
    "token": "1|abc123def456...",
    "token_type": "Bearer"
}
```

### Register

```bash
curl -X POST "http://localhost:8000/api/register" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

## 📡 Endpoints

### Authentication

| Method | Endpoint          | Description           |
| ------ | ----------------- | --------------------- |
| POST   | `/api/login`      | Login user            |
| POST   | `/api/register`   | Register user         |
| GET    | `/api/me`         | Get current user      |
| POST   | `/api/logout`     | Logout current device |
| POST   | `/api/logout-all` | Logout all devices    |
| POST   | `/api/refresh`    | Refresh token         |

### Images

| Method | Endpoint            | Description          |
| ------ | ------------------- | -------------------- |
| GET    | `/api/images`       | Get all images       |
| GET    | `/api/images/stats` | Get image statistics |
| GET    | `/api/images/{id}`  | Get specific image   |
| POST   | `/api/images`       | Upload image         |
| PUT    | `/api/images/{id}`  | Update image         |
| DELETE | `/api/images/{id}`  | Delete image         |

### Public

| Method | Endpoint             | Description            |
| ------ | -------------------- | ---------------------- |
| GET    | `/api/public/images` | Public images endpoint |

## 🧪 Testing

### 1. PHP Testing

```bash
php test_api.php
```

### 2. Postman

1. Import `postman_collection.json`
2. Set environment variables:
    - `base_url`: `http://localhost:8000/api`
    - `token`: Token dari login

### 3. cURL Examples

```bash
# Login
curl -X POST "http://localhost:8000/api/login" \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password123"}'

# Get images (with token)
curl -X GET "http://localhost:8000/api/images" \
  -H "Authorization: Bearer YOUR_TOKEN"

# Upload image
curl -X POST "http://localhost:8000/api/images" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "image=@/path/to/image.jpg" \
  -F "title=My Image" \
  -F "storage_type=local"
```

### 4. JavaScript/Fetch

```javascript
// Login
const loginResponse = await fetch('http://localhost:8000/api/login', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
    },
    body: JSON.stringify({
        email: 'user@example.com',
        password: 'password123',
    }),
});

const loginData = await loginResponse.json();
const token = loginData.token;

// Get images
const imagesResponse = await fetch('http://localhost:8000/api/images', {
    headers: {
        Authorization: 'Bearer ' + token,
        Accept: 'application/json',
    },
});

const images = await imagesResponse.json();
console.log(images);
```

## 📁 File Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthApiController.php
│   │   │       └── ImageApiController.php
│   │   └── Resources/
│   │       └── ImageUpload.php
│   └── Models/
│       ├── User.php
│       └── Image.php
├── routes/
│   └── api.php
├── API_DOCUMENTATION.md
├── test_api.php
├── postman_collection.json
└── README_API.md
```

## 🔧 Configuration

### Sanctum Configuration

Pastikan Laravel Sanctum sudah dikonfigurasi dengan benar di `config/sanctum.php`:

```php
'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
    '%s%s',
    'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',
    env('APP_URL') ? ','.parse_url(env('APP_URL'), PHP_URL_HOST) : ''
))),
```

### CORS Configuration

Jika menggunakan frontend terpisah, pastikan CORS dikonfigurasi di `config/cors.php`:

```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_methods' => ['*'],
'allowed_origins' => ['*'],
'allowed_origins_patterns' => [],
'allowed_headers' => ['*'],
'exposed_headers' => [],
'max_age' => 0,
'supports_credentials' => false,
```

## 🚨 Error Handling

### Common Errors

**401 Unauthorized**

```json
{
    "message": "Unauthenticated."
}
```

**422 Validation Error**

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."]
    }
}
```

**404 Not Found**

```json
{
    "message": "No query results for model [App\\Models\\Image] 1"
}
```

## 🔒 Security

- ✅ **Token-based Authentication** dengan Laravel Sanctum
- ✅ **Password Hashing** dengan bcrypt
- ✅ **Input Validation** untuk semua endpoint
- ✅ **File Upload Validation** (type, size, mime)
- ✅ **User Authorization** (user hanya bisa akses gambar miliknya)

## 📊 Response Format

### Success Response

```json
{
    "message": "Operation successful",
    "data": {
        // response data
    }
}
```

### Error Response

```json
{
    "message": "Error message",
    "errors": {
        "field": ["Error description"]
    }
}
```

## 🎯 Best Practices

1. **Always use HTTPS** in production
2. **Validate all inputs** before processing
3. **Use proper HTTP status codes**
4. **Implement rate limiting** for API endpoints
5. **Log API activities** for monitoring
6. **Use environment variables** for sensitive data
7. **Implement proper error handling**

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

Jika ada pertanyaan atau masalah, silakan buat issue di repository ini atau hubungi developer.

---

**Happy Coding! 🚀**
