# GGPAY - Sistem Top Up Game Profesional

## 🚀 Quick Start

### 1. Upload Files
Upload semua folder dan files ke hosting Anda:
```
public_html/
├── index.html           → Website Customer
├── admin/              → Panel Admin  
│   └── index.html
└── api/                → Backend API
    ├── config.php
    ├── api_login.php
    ├── api_save_transaction.php
    ├── api_get_transactions.php
    ├── api_update_status.php
    └── create_admin.php
```

### 2. Setup Database
1. Login ke cPanel → phpMyAdmin
2. Import file `database.sql`
3. Database `ggpay_db` akan terbuat otomatis

### 3. Configure Database
Edit file `api/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_username');    // GANTI
define('DB_PASS', 'your_db_password');    // GANTI
define('DB_NAME', 'ggpay_db');
```

### 4. Create Admin User
Buka browser: `https://your-domain.com/api/create_admin.php`
- Script akan membuat admin user otomatis
- **HAPUS file `create_admin.php` setelah selesai!**

### 5. Update API URLs
Edit 2 file HTML:

**File: `index.html` (Customer Website)**
```javascript
const API_BASE_URL = 'https://your-domain.com/api';
```

**File: `admin/index.html` (Admin Panel)**
```javascript
const API_BASE_URL = 'https://your-domain.com/api';
```

### 6. Test!
- **Customer**: https://your-domain.com
- **Admin**: https://your-domain.com/admin
  - Username: `ggpay0109`
  - Password: `jakartapusat213`

## 📂 URL Structure

| URL | Fungsi | Untuk |
|-----|--------|-------|
| `https://your-domain.com` | Website Customer | Customer order |
| `https://your-domain.com/admin` | Panel Admin | Admin manage |
| `https://your-domain.com/api/` | Backend API | Auto background |

## 🔐 Security Tips

1. **Ganti nama folder admin** dari `/admin` ke nama random (contoh: `/dashboard-2026`)
2. **Aktifkan SSL** (HTTPS) dari cPanel
3. **Backup database** secara berkala
4. **Hapus** file `create_admin.php` setelah setup admin

## 📖 Dokumentasi Lengkap

Baca file `DOKUMENTASI_PROFESIONAL.txt` untuk:
- Tutorial instalasi detail
- Struktur database
- API endpoints
- Troubleshooting
- Deploy ke hosting

## ⚙️ System Requirements

- PHP 7.4 atau lebih baru
- MySQL 5.7 atau lebih baru
- Apache/Nginx web server
- SSL Certificate (recommended)

## 🆘 Troubleshooting

### Error: "Connection failed"
- Cek kredensial database di `config.php`
- Pastikan database sudah di-import

### Error: "Login gagal"
- Jalankan `create_admin.php` untuk membuat user admin
- Cek database apakah tabel `admin_users` ada

### Data tidak muncul di admin panel
- Cek API URL sudah benar di kedua file HTML
- Buka browser console (F12) untuk lihat error

## 📞 Support

Jika ada masalah, cek:
1. Browser console (F12) untuk error JavaScript
2. Server error logs di cPanel
3. Pastikan semua file sudah diupload dengan benar

---

© 2026 GGPAY. All rights reserved.
