# API Documentation - Laravel Image Management

## Base URL

```
http://localhost:8000/api
```

## Autentikasi

API menggunakan Laravel Sanctum untuk autentikasi. Semua endpoint yang memerlukan autentikasi memerlukan token Bearer.

### Mendapatkan Token

1. Login melalui web interface
2. Atau gunakan endpoint `/api/login` (jika tersedia)

## Authentication Endpoints

### 1. Login User

**POST** `/api/login`

**Headers:**

```
Content-Type: application/json
Accept: application/json
```

**Body:**

```json
{
    "email": "user@example.com",
    "password": "password123",
    "device_name": "My Device" // optional
}
```

**Response:**

```json
{
    "message": "Login successful",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "created_at": "2024-01-01T00:00:00.000000Z"
    },
    "token": "1|abc123def456...",
    "token_type": "Bearer"
}
```

### 2. Register User

**POST** `/api/register`

**Headers:**

```
Content-Type: application/json
Accept: application/json
```

**Body:**

```json
{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "device_name": "My Device" // optional
}
```

**Response:**

```json
{
    "message": "Registration successful",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "created_at": "2024-01-01T00:00:00.000000Z"
    },
    "token": "1|abc123def456...",
    "token_type": "Bearer"
}
```

### 3. Get Current User Info

**GET** `/api/me`

**Headers:**

```
Authorization: Bearer {token}
Accept: application/json
```

**Response:**

```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "phone": "+1234567890",
        "address": "123 Main St",
        "date_of_birth": "1990-01-01",
        "gender": "male",
        "username": "johndoe",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 4. Logout (Current Device)

**POST** `/api/logout`

**Headers:**

```
Authorization: Bearer {token}
Accept: application/json
```

**Response:**

```json
{
    "message": "Logged out successfully"
}
```

### 5. Logout All Devices

**POST** `/api/logout-all`

**Headers:**

```
Authorization: Bearer {token}
Accept: application/json
```

**Response:**

```json
{
    "message": "Logged out from all devices successfully"
}
```

### 6. Refresh Token

**POST** `/api/refresh`

**Headers:**

```
Authorization: Bearer {token}
Accept: application/json
```

**Response:**

```json
{
    "message": "Token refreshed successfully",
    "token": "2|xyz789abc123...",
    "token_type": "Bearer"
}
```

## Image Management Endpoints

### 1. Get User Info

**GET** `/api/user`

**Headers:**

```
Authorization: Bearer {token}
```

**Response:**

```json
{
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2024-01-01T00:00:00.000000Z",
    "updated_at": "2024-01-01T00:00:00.000000Z"
}
```

### 2. Get All Images

**GET** `/api/images`

**Headers:**

```
Authorization: Bearer {token}
```

**Response:**

```json
{
    "data": [
        {
            "id": 1,
            "title": "My Image",
            "description": "Image description",
            "filename": "1234567890_abc123.jpg",
            "original_name": "photo.jpg",
            "file_path": "images/1234567890_abc123.jpg",
            "file_size": "1024000",
            "formatted_size": "1000 KB",
            "mime_type": "image/jpeg",
            "extension": "jpg",
            "storage_type": "local",
            "url": "http://localhost:8000/storage/images/1234567890_abc123.jpg",
            "display_path": "http://localhost:8000/storage/images/1234567890_abc123.jpg",
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z",
            "user": {
                "id": 1,
                "name": "John Doe",
                "email": "john@example.com"
            }
        }
    ]
}
```

### 3. Get Specific Image

**GET** `/api/images/{id}`

**Headers:**

```
Authorization: Bearer {token}
```

**Response:**

```json
{
    "data": {
        "id": 1,
        "title": "My Image",
        "description": "Image description",
        "filename": "1234567890_abc123.jpg",
        "original_name": "photo.jpg",
        "file_path": "images/1234567890_abc123.jpg",
        "file_size": "1024000",
        "formatted_size": "1000 KB",
        "mime_type": "image/jpeg",
        "extension": "jpg",
        "storage_type": "local",
        "url": "http://localhost:8000/storage/images/1234567890_abc123.jpg",
        "display_path": "http://localhost:8000/storage/images/1234567890_abc123.jpg",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z",
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        }
    }
}
```

### 4. Upload Image

**POST** `/api/images`

**Headers:**

```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Body (Form Data):**

```
image: [file]
title: "My Image Title"
description: "Image description"
storage_type: "local" // atau "s3"
```

**Response:**

```json
{
    "message": "Image uploaded successfully to Local Storage!",
    "image": {
        "id": 1,
        "title": "My Image Title",
        "description": "Image description",
        "filename": "1234567890_abc123.jpg",
        "original_name": "photo.jpg",
        "file_path": "images/1234567890_abc123.jpg",
        "file_size": "1024000",
        "mime_type": "image/jpeg",
        "extension": "jpg",
        "storage_type": "local",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 5. Update Image

**PUT** `/api/images/{id}`

**Headers:**

```
Authorization: Bearer {token}
Content-Type: application/json
```

**Body:**

```json
{
    "title": "Updated Image Title",
    "description": "Updated description"
}
```

**Response:**

```json
{
    "message": "Image updated successfully!",
    "image": {
        "id": 1,
        "title": "Updated Image Title",
        "description": "Updated description",
        "filename": "1234567890_abc123.jpg",
        "original_name": "photo.jpg",
        "file_path": "images/1234567890_abc123.jpg",
        "file_size": "1024000",
        "mime_type": "image/jpeg",
        "extension": "jpg",
        "storage_type": "local",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
}
```

### 6. Delete Image

**DELETE** `/api/images/{id}`

**Headers:**

```
Authorization: Bearer {token}
```

**Response:**

```json
{
    "message": "Image deleted successfully"
}
```

### 7. Get Image Statistics

**GET** `/api/images/stats`

**Headers:**

```
Authorization: Bearer {token}
```

**Response:**

```json
{
    "total_images": 10,
    "local_images": 7,
    "s3_images": 3,
    "total_size": "52428800",
    "recent_uploads": [
        {
            "id": 1,
            "title": "Recent Image",
            "filename": "1234567890_abc123.jpg",
            "created_at": "2024-01-01T00:00:00.000000Z"
        }
    ]
}
```

### 8. Public Images (Tanpa Autentikasi)

**GET** `/api/public/images`

**Response:**

```json
{
    "message": "Public images endpoint"
}
```

## Contoh Penggunaan dengan JavaScript/Fetch

### Login

```javascript
const response = await fetch('http://localhost:8000/api/login', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
    },
    body: JSON.stringify({
        email: 'user@example.com',
        password: 'password123',
        device_name: 'My App',
    }),
});

const data = await response.json();
const token = data.token; // Simpan token untuk digunakan di request berikutnya
console.log(data);
```

### Register

```javascript
const response = await fetch('http://localhost:8000/api/register', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
    },
    body: JSON.stringify({
        name: 'John Doe',
        email: 'user@example.com',
        password: 'password123',
        password_confirmation: 'password123',
        device_name: 'My App',
    }),
});

const data = await response.json();
console.log(data);
```

### Get All Images

```javascript
const response = await fetch('http://localhost:8000/api/images', {
    headers: {
        Authorization: 'Bearer ' + token,
        Accept: 'application/json',
    },
});

const data = await response.json();
console.log(data);
```

### Upload Image

```javascript
const formData = new FormData();
formData.append('image', fileInput.files[0]);
formData.append('title', 'My Image');
formData.append('description', 'Image description');
formData.append('storage_type', 'local');

const response = await fetch('http://localhost:8000/api/images', {
    method: 'POST',
    headers: {
        Authorization: 'Bearer ' + token,
    },
    body: formData,
});

const data = await response.json();
console.log(data);
```

### Delete Image

```javascript
const response = await fetch(`http://localhost:8000/api/images/${imageId}`, {
    method: 'DELETE',
    headers: {
        Authorization: 'Bearer ' + token,
        Accept: 'application/json',
    },
});

const data = await response.json();
console.log(data);
```

### Logout

```javascript
const response = await fetch('http://localhost:8000/api/logout', {
    method: 'POST',
    headers: {
        Authorization: 'Bearer ' + token,
        Accept: 'application/json',
    },
});

const data = await response.json();
console.log(data);
```

## Contoh Penggunaan dengan cURL

### Login

```bash
curl -X POST "http://localhost:8000/api/login" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password123",
    "device_name": "My Device"
  }'
```

### Register

```bash
curl -X POST "http://localhost:8000/api/register" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "device_name": "My Device"
  }'
```

### Get All Images

```bash
curl -X GET "http://localhost:8000/api/images" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

### Upload Image

```bash
curl -X POST "http://localhost:8000/api/images" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "image=@/path/to/image.jpg" \
  -F "title=My Image" \
  -F "description=Image description" \
  -F "storage_type=local"
```

### Delete Image

```bash
curl -X DELETE "http://localhost:8000/api/images/1" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

### Logout

```bash
curl -X POST "http://localhost:8000/api/logout" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

## Error Responses

### 401 Unauthorized

```json
{
    "message": "Unauthenticated."
}
```

### 403 Forbidden

```json
{
    "message": "Unauthorized action."
}
```

### 404 Not Found

```json
{
    "message": "No query results for model [App\\Models\\Image] 1"
}
```

### 422 Validation Error

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email field is required."],
        "password": ["The password field is required."]
    }
}
```

### 422 Login Error

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The provided credentials are incorrect."]
    }
}
```

## Testing API

### 1. Menggunakan Postman

1. Import collection ke Postman
2. Set base URL: `http://localhost:8000/api`
3. Login terlebih dahulu untuk mendapatkan token
4. Set Authorization header dengan token Bearer

### 2. Menggunakan Laravel Tinker

```php
// Test login
$response = Http::post('/api/login', [
    'email' => 'user@example.com',
    'password' => 'password123'
]);
dd($response->json());

// Test dengan token
$token = $response->json()['token'];
$response = Http::withToken($token)->get('/api/images');
dd($response->json());
```

### 3. Menggunakan Browser Developer Tools

```javascript
// Login
fetch('/api/login', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
    },
    body: JSON.stringify({
        email: 'user@example.com',
        password: 'password123',
    }),
})
    .then((response) => response.json())
    .then((data) => {
        localStorage.setItem('token', data.token);
        console.log('Token saved:', data.token);
    });

// Get images dengan token
fetch('/api/images', {
    headers: {
        Authorization: 'Bearer ' + localStorage.getItem('token'),
        Accept: 'application/json',
    },
})
    .then((response) => response.json())
    .then((data) => console.log(data));
```
