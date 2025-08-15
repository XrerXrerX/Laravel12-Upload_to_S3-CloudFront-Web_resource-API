# API Register - Panduan Lengkap

## 📋 Overview

Endpoint register memungkinkan user untuk membuat akun baru dan langsung mendapatkan token autentikasi.

**Endpoint:** `POST /api/register`

## 🚀 Quick Start

### 1. Register Minimal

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

### 2. Register dengan Device Name

```bash
curl -X POST "http://localhost:8000/api/register" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "device_name": "iPhone 15"
  }'
```

## 📝 Body Request Examples

### Minimal Required Fields

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

### With Device Name

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "device_name": "iPhone 15"
}
```

### Full Profile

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

### Mobile App User

```json
{
    "name": "Jane Smith",
    "email": "jane@example.com",
    "password": "SecurePass123!",
    "password_confirmation": "SecurePass123!",
    "device_name": "Android Samsung Galaxy S24"
}
```

### Web App User

```json
{
    "name": "Admin User",
    "email": "admin@company.com",
    "password": "Admin@2024!",
    "password_confirmation": "Admin@2024!",
    "device_name": "Chrome Browser - Windows"
}
```

## ✅ Success Response (201 Created)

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

## ❌ Error Response (422 Validation Error)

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

## 🔧 Validation Rules

| Field           | Rules                                                      |
| --------------- | ---------------------------------------------------------- |
| `name`          | required, string, max 255 characters                       |
| `email`         | required, string, email format, max 255 characters, unique |
| `password`      | required, string, min 8 characters, confirmed              |
| `device_name`   | nullable, string                                           |
| `phone`         | nullable, string                                           |
| `address`       | nullable, string                                           |
| `date_of_birth` | nullable, date format (YYYY-MM-DD)                         |
| `gender`        | nullable, string                                           |
| `username`      | nullable, string                                           |

## 💻 Code Examples

### JavaScript/Fetch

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

### PHP cURL

```php
$data = [
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'device_name' => 'PHP Script'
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

### Python Requests

```python
import requests
import json

data = {
    'name': 'John Doe',
    'email': 'john@example.com',
    'password': 'password123',
    'password_confirmation': 'password123',
    'device_name': 'Python Script'
}

response = requests.post(
    'http://localhost:8000/api/register',
    headers={
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    },
    data=json.dumps(data)
)

print(f"Status Code: {response.status_code}")
print(f"Response: {response.json()}")
```

## 🧪 Testing

### 1. Test dengan Script PHP

```bash
php test_register.php
```

### 2. Test dengan Postman

1. Import collection `postman_collection.json`
2. Pilih request "Register"
3. Set body dengan salah satu contoh di atas
4. Klik Send

### 3. Test dengan cURL

```bash
# Test minimal register
curl -X POST "http://localhost:8000/api/register" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

## 🔐 Security Tips

1. **Password Strength**: Gunakan password yang kuat
    - Minimal 8 karakter
    - Kombinasi huruf besar/kecil
    - Angka dan simbol

2. **Device Name**: Gunakan nama device yang deskriptif
    - Contoh: "iPhone 15 Pro - iOS 17"
    - Contoh: "Chrome Browser - Windows 11"

3. **Email Validation**: Pastikan email valid dan unik

4. **Token Storage**: Simpan token dengan aman
    - Jangan simpan di localStorage untuk production
    - Gunakan secure storage atau HTTP-only cookies

## 🚨 Common Issues

### 1. "Email has already been taken"

**Solution**: Gunakan email yang berbeda atau belum terdaftar

### 2. "Password confirmation does not match"

**Solution**: Pastikan `password` dan `password_confirmation` sama

### 3. "Password must be at least 8 characters"

**Solution**: Gunakan password minimal 8 karakter

### 4. "The name field is required"

**Solution**: Pastikan semua field required terisi

## 📱 Mobile App Integration

### React Native Example

```javascript
const registerUser = async (userData) => {
    try {
        const response = await fetch('http://localhost:8000/api/register', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({
                name: userData.name,
                email: userData.email,
                password: userData.password,
                password_confirmation: userData.password,
                device_name: 'React Native App',
            }),
        });

        const data = await response.json();

        if (response.ok) {
            // Simpan token
            await AsyncStorage.setItem('token', data.token);
            return { success: true, data };
        } else {
            return { success: false, errors: data.errors };
        }
    } catch (error) {
        return { success: false, error: error.message };
    }
};
```

### Flutter Example

```dart
Future<Map<String, dynamic>> registerUser(Map<String, dynamic> userData) async {
  try {
    final response = await http.post(
      Uri.parse('http://localhost:8000/api/register'),
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: jsonEncode({
        'name': userData['name'],
        'email': userData['email'],
        'password': userData['password'],
        'password_confirmation': userData['password'],
        'device_name': 'Flutter App',
      }),
    );

    final data = jsonDecode(response.body);

    if (response.statusCode == 201) {
      // Simpan token
      await SharedPreferences.getInstance().then((prefs) {
        prefs.setString('token', data['token']);
      });
      return {'success': true, 'data': data};
    } else {
      return {'success': false, 'errors': data['errors']};
    }
  } catch (e) {
    return {'success': false, 'error': e.toString()};
  }
}
```

## 📊 Response Codes

| Code | Description                              |
| ---- | ---------------------------------------- |
| 201  | Created - Registration successful        |
| 422  | Unprocessable Entity - Validation errors |
| 500  | Internal Server Error - Server error     |

## 🔄 Next Steps

Setelah register berhasil:

1. **Simpan Token**: Simpan token yang diterima untuk autentikasi
2. **Login**: User sudah otomatis login, bisa langsung akses protected endpoints
3. **Profile Update**: Gunakan endpoint `/api/me` untuk update profil
4. **Image Upload**: Gunakan endpoint `/api/images` untuk upload gambar

## 📚 Related Files

- `API_REGISTER_EXAMPLES.md` - Contoh body request lengkap
- `register_examples.json` - File JSON dengan semua contoh
- `test_register.php` - Script testing register
- `API_DOCUMENTATION.md` - Dokumentasi API lengkap
