# Testing Dosen Routes

## 1. Isi konfigurasi database PostgreSQL
Edit file `.env`, lalu isi:
- DB_DATABASE
- DB_USERNAME
- DB_PASSWORD

## 2. Jalankan migration
```bash
php artisan migrate
```

## 3. Jalankan seeder
```bash
php artisan db:seed
```

## 4. Jalankan server lokal
```bash
php artisan serve
```

## 5. Uji endpoint
- `http://127.0.0.1:8000/dosen`
- `http://127.0.0.1:8000/dosen/1`
