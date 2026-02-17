# Tutorial Lengkap - Simple Note App dengan OTP

## 🚀 Panduan Penggunaan Lengkap

### 1. Setup Awal

**A. Setup Database**
```bash
# Import database
mysql -u root -p ci4new < database_setup.sql
```

**B. Konfigurasi Email (untuk OTP)**
Edit file `.env`:
```env
# Database
database.default.hostname = localhost
database.default.database = ci4new
database.default.username = root
database.default.password = 

# Email SMTP (untuk OTP)
email.SMTPHost = smtp.gmail.com
email.SMTPUser = your-email@gmail.com
email.SMTPPass = your-app-password
email.SMTPPort = 587
email.SMTPCrypto = tls
```

### 2. Tutorial Registrasi Akun Baru

**Langkah 1: Buka Halaman Registrasi**
- URL: `http://localhost/ci4new/public/auth/register`
- Atau klik "Daftar di sini" dari halaman login

**Langkah 2: Isi Form Registrasi**
```
Username: john_doe (3-20 karakter, huruf & angka)
Email: john@example.com (format email valid)
Nama Lengkap: John Doe (minimal 3 karakter)
Password: password123 (minimal 6 karakter)
Konfirmasi Password: password123 (harus sama)
```

**Langkah 3: Submit Form**
- Klik tombol "Daftar"
- Sistem akan validasi data
- Jika berhasil → redirect ke halaman login
- Jika gagal → tampil pesan error

**Validasi yang Dijalankan:**
- ✅ Username unik (belum digunakan)
- ✅ Email unik (belum terdaftar)
- ✅ Password minimal 6 karakter
- ✅ Konfirmasi password cocok

### 3. Tutorial Login dengan OTP

**Langkah 1: Buka Halaman Login**
- URL: `http://localhost/ci4new/public/auth/login`
- Masukkan username dan password yang sudah didaftarkan

**Langkah 2: Input Kredensial**
```
Username: john_doe
Password: password123
```

**Langkah 3: Klik Login**
- Sistem akan validasi username & password
- Jika benar → generate OTP dan kirim ke email
- Jika salah → tampil pesan error

**Langkah 4: Cek Email untuk Kode OTP**
- Buka email yang didaftarkan
- Cari email dari "Login App UAI"
- Subject: "Kode OTP Login - Simple Note App"
- Salin kode OTP 6 digit (contoh: 123456)

**Langkah 5: Input Kode OTP**
- Halaman akan redirect ke `/auth/otp`
- Masukkan kode OTP yang diterima
- Klik "Verifikasi OTP"

**Langkah 6: Berhasil Login**
- Jika OTP benar → redirect ke dashboard
- Jika salah → sisa 2 percobaan lagi
- Jika 3x salah → kembali ke halaman login

### 4. Fitur Keamanan

**Rate Limiting Login:**
- Maksimal 5x gagal password dalam 15 menit
- Akun akan terkunci sementara jika melebihi batas

**Rate Limiting OTP:**
- Maksimal 3x salah OTP
- Jika melebihi → harus login ulang

**Timeout OTP:**
- Kode OTP berlaku 5 menit
- Setelah expired harus request ulang

### 5. Troubleshooting

**❌ "Username atau password salah"**
- Pastikan username dan password benar
- Cek apakah akun sudah terdaftar
- Pastikan akun dalam status aktif

**❌ "OTP tidak diterima"**
- Cek folder spam/junk email
- Pastikan konfigurasi SMTP benar di `.env`
- Cek koneksi internet

**❌ "Kode OTP salah"**
- Pastikan kode diketik dengan benar
- Cek apakah OTP masih berlaku (5 menit)
- Gunakan fitur "Kirim Ulang OTP" jika perlu

**❌ "Akun terkunci"**
- Tunggu 15 menit untuk reset rate limiting
- Atau restart server untuk reset manual

### 6. Demo Accounts (untuk Testing)

```
Username: admin
Password: 123123
Email: admin@example.com

```

### 7. Flow Diagram

```
REGISTRASI:
[Form Register] → [Validasi] → [Hash Password] → [Save DB] → [Redirect Login]

LOGIN:
[Form Login] → [Validasi User/Pass] → [Generate OTP] → [Kirim Email] → [Form OTP] → [Validasi OTP] → [Dashboard]
```

### 8. URL Endpoints

```
GET  /auth/login          - Halaman login
POST /auth/processLogin   - Proses login
GET  /auth/register       - Halaman registrasi
POST /auth/processRegister - Proses registrasi
GET  /auth/otp            - Halaman input OTP
POST /auth/verifyOTP      - Verifikasi OTP
POST /auth/resendOTP      - Kirim ulang OTP
GET  /auth/logout         - Logout
GET  /dashboard           - Dashboard (protected)
```

### 9. Testing Scenario

**Skenario 1: Registrasi Baru**
1. Buka `/auth/register`
2. Isi form dengan data valid
3. Submit → berhasil redirect ke login
4. Login dengan akun baru → terima OTP
5. Input OTP → masuk dashboard

**Skenario 2: Login Existing User**
1. Buka `/auth/login`
2. Input username: `admin`, password: `admin123`
3. Submit → redirect ke halaman OTP
4. Cek email untuk kode OTP
5. Input OTP → masuk dashboard

**Skenario 3: Error Handling**
1. Coba login dengan password salah 6x
2. Akun akan terkunci 15 menit
3. Coba input OTP salah 4x
4. Akan redirect kembali ke login

### 10. Tips Penggunaan

- **Gunakan email asli** untuk menerima OTP
- **Simpan kredensial** di tempat aman
- **Logout** setelah selesai menggunakan
- **Jangan share** kode OTP dengan orang lain
- **Gunakan password kuat** minimal 6 karakter

---

## 🔧 Setup Development

### Requirements
- PHP 7.4+
- MySQL 5.7+
- CodeIgniter 4
- XAMPP/WAMP/LAMP

### Installation
```bash
# Clone/download project
# Setup database dengan database_setup.sql
# Konfigurasi .env file
# Akses http://localhost/ci4new/public
```

### File Structure
```
app/
├── Controllers/Auth.php
├── Models/UserModel.php
├── Views/auth/
│   ├── login.php
│   └── register.php
└── Config/Routes.php
```

Sistem siap digunakan! 🎉