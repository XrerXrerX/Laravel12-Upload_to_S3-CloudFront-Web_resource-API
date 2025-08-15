# S3 Cloud Storage Setup

## Konfigurasi AWS S3

Untuk menggunakan S3 Cloud Storage, Anda perlu mengkonfigurasi AWS credentials di file `.env`:

```env
# AWS S3 Configuration
AWS_ACCESS_KEY_ID=your_aws_access_key
AWS_SECRET_ACCESS_KEY=your_aws_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your_bucket_name
AWS_URL=https://your-bucket-name.s3.amazonaws.com
AWS_ENDPOINT=
AWS_USE_PATH_STYLE_ENDPOINT=false
```

## Langkah-langkah Setup

### 1. Buat AWS S3 Bucket

1. Login ke AWS Console
2. Buka S3 Service
3. Klik "Create bucket"
4. Masukkan nama bucket (contoh: `my-laravel-images`)
5. Pilih region yang diinginkan
6. Klik "Create bucket"

### 2. Buat IAM User untuk Access

1. Buka IAM Service di AWS Console
2. Klik "Users" → "Create user"
3. Masukkan username (contoh: `laravel-s3-user`)
4. Klik "Next"
5. Pilih "Attach policies directly"
6. Cari dan pilih `AmazonS3FullAccess` (atau buat custom policy yang lebih restricted)
7. Klik "Next" → "Create user"

### 3. Generate Access Keys

1. Klik user yang baru dibuat
2. Klik tab "Security credentials"
3. Scroll ke "Access keys"
4. Klik "Create access key"
5. Pilih "Application running outside AWS"
6. Klik "Next" → "Create access key"
7. **Simpan Access Key ID dan Secret Access Key**

### 4. Update .env File

```env
AWS_ACCESS_KEY_ID=AKIA... # Access Key ID dari step 3
AWS_SECRET_ACCESS_KEY=... # Secret Access Key dari step 3
AWS_DEFAULT_REGION=us-east-1 # Region bucket Anda
AWS_BUCKET=my-laravel-images # Nama bucket Anda
AWS_URL=https://my-laravel-images.s3.amazonaws.com
```

### 5. Install AWS SDK (jika belum)

```bash
composer require league/flysystem-aws-s3-v3
```

## Fitur yang Tersedia

### Upload Image

- Pilih file image
- Pilih storage type: "Local Storage" atau "S3 Cloud Storage"
- Upload akan disimpan sesuai pilihan

### Image Gallery

- Menampilkan semua images (local dan S3)
- Icon dan label untuk membedakan storage type
- Local Storage: 🖥️ (HardDrive icon)
- S3 Cloud: ☁️ (Cloud icon)

### Image Preview

- Menampilkan detail lengkap image
- Informasi storage type
- URL yang sesuai dengan storage type
- Download dan delete functionality

## Keuntungan S3 Storage

✅ **Scalability**: Tidak terbatas storage
✅ **Reliability**: 99.99% availability
✅ **Performance**: CDN global
✅ **Security**: Encryption at rest dan in transit
✅ **Cost-effective**: Pay per use

## Keuntungan Local Storage

✅ **Simple**: Tidak perlu setup AWS
✅ **Fast**: Akses langsung dari server
✅ **Free**: Tidak ada biaya tambahan
✅ **Control**: Full control atas data

## Troubleshooting

### Error: "Class 'Aws\S3\S3Client' not found"

```bash
composer require aws/aws-sdk-php
```

### Error: "Access Denied"

- Periksa AWS credentials
- Pastikan bucket policy mengizinkan access
- Periksa IAM permissions

### Error: "Bucket not found"

- Periksa nama bucket di .env
- Pastikan bucket ada di region yang benar
- Periksa AWS region configuration
