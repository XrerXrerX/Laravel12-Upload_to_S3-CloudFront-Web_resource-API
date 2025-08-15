# API Register - Contoh Body Request

## Endpoint Register

**POST** `/api/register`

## Headers

```
Content-Type: application/json
Accept: application/json
```

## Contoh Body Request

### 1. Register Minimal (Wajib)

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

### 2. Register dengan Device Name

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "device_name": "iPhone 15"
}
```

### 3. Register Lengkap (dengan semua field)

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "device_name": "MacBook Pro",
    "phone": "+6281234567890",
    "address": "Jl. Sudirman No. 123, Jakarta",
    "date_of_birth": "1990-05-15",
    "gender": "male",
    "username": "johndoe"
}
```

### 4. Register untuk Mobile App

```json
{
    "name": "Jane Smith",
    "email": "jane@example.com",
    "password": "SecurePass123!",
    "password_confirmation": "SecurePass123!",
    "device_name": "Android Samsung Galaxy S24"
}
```

### 5. Register untuk Web App

```json
{
    "name": "Admin User",
    "email": "admin@company.com",
    "password": "Admin@2024!",
    "password_confirmation": "Admin@2024!",
    "device_name": "Chrome Browser - Windows"
}
```

## Response Success (201 Created)

```json
{
    "message": "Registration successful",
    "user": {
        "id": 3,
        "name": "John Doe",
        "email": "john@example.com",
        "created_at": "2024-01-15T10:30:00.000000Z"
    },
    "token": "3|abc123def456ghi789jkl012mno345pqr678stu901vwx234yz",
    "token_type": "Bearer"
}
```

## Response Error (422 Validation Error)

### Password Mismatch

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "password_confirmation": ["The password confirmation does not match."]
    }
}
```

### Email Already Exists

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email has already been taken."]
    }
}
```

### Missing Required Fields

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "name": ["The name field is required."],
        "email": ["The email field is required."],
        "password": ["The password field is required."]
    }
}
```

### Password Too Short

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "password": ["The password must be at least 8 characters."]
    }
}
```

## Contoh Penggunaan dengan cURL

### Basic Register

```bash
curl -X POST "http://localhost:8000/api/register" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Register dengan Device Name

```bash
curl -X POST "http://localhost:8000/api/register" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "device_name": "Postman Test"
  }'
```

## Contoh Penggunaan dengan JavaScript/Fetch

### Basic Register

```javascript
const response = await fetch('http://localhost:8000/api/register', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
    },
    body: JSON.stringify({
        name: 'John Doe',
        email: 'john@example.com',
        password: 'password123',
        password_confirmation: 'password123',
    }),
});

const data = await response.json();
console.log(data);
```

### Register dengan Device Name

```javascript
const response = await fetch('http://localhost:8000/api/register', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
    },
    body: JSON.stringify({
        name: 'John Doe',
        email: 'john@example.com',
        password: 'password123',
        password_confirmation: 'password123',
        device_name: 'Mobile App v1.0',
    }),
});

const data = await response.json();
console.log(data);
```

## Contoh Penggunaan dengan PHP

### Basic Register

```php
$data = [
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => 'password123',
    'password_confirmation' => 'password123'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost:8000/api/register');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: " . $httpCode . "\n";
echo "Response: " . $response . "\n";
```

## Validation Rules

Berdasarkan `AuthApiController`, validasi yang diterapkan:

- `name`: required, string, max 255 characters
- `email`: required, string, email format, max 255 characters, unique
- `password`: required, string, min 8 characters, confirmed
- `device_name`: nullable, string

## Tips Penggunaan

1. **Password Strength**: Gunakan password yang kuat (minimal 8 karakter, kombinasi huruf besar/kecil, angka, simbol)

2. **Device Name**: Gunakan nama device yang deskriptif untuk memudahkan manajemen token

3. **Email Unik**: Pastikan email belum terdaftar sebelumnya

4. **Password Confirmation**: Password dan password_confirmation harus sama

5. **Token Storage**: Simpan token yang diterima untuk autentikasi request selanjutnya

## Testing dengan Postman

1. Set method ke **POST**
2. Set URL ke `http://localhost:8000/api/register`
3. Set Headers:
    - `Content-Type: application/json`
    - `Accept: application/json`
4. Set Body ke **raw** dengan format **JSON**
5. Masukkan salah satu contoh body di atas
6. Klik **Send**

## Error Handling

Pastikan aplikasi Anda menangani error response dengan baik:

```javascript
if (response.ok) {
    const data = await response.json();
    // Handle success
    console.log('Registration successful:', data);
} else {
    const error = await response.json();
    // Handle error
    console.error('Registration failed:', error);
}
```
