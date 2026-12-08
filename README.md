# AI-Assisted Security Analytics Prototype (Laravel + Docker + Python ML)

Sistem Deteksi Intrusi Jaringan (Network Intrusion Detection System - NIDS) berbasis Machine Learning menggunakan dataset **NSL-KDD**. Dimigrasikan dari prototype Flask ke arsitektur **Laravel 11 Microservices** yang berjalan di atas **Docker**.

---

## 🏛️ Arsitektur Sistem

Sistem ini menggunakan 4 container Docker yang saling terhubung:
1. **`app` (`security_laravel_app`)**: Backend & Frontend Web Framework Laravel 11 (PHP 8.3-FPM).
2. **`nginx` (`security_nginx`)**: Web Server & Reverse Proxy (Port: `8080`).
3. **`ml-service` (`security_ml_service`)**: Microservice Machine Learning (Python 3.12 + Flask + scikit-learn + Random Forest) (Port: `5001`).
4. **`db` (`security_mysql`)**: Database MySQL 8.0 untuk menyimpan log koneksi dan riwayat alert (Port Host: `3307`).

---

## 🚀 Cara Menjalankan Menggunakan Docker

### 1. Buka Docker Desktop
Pastikan aplikasi **Docker Desktop** sudah menyala dan aktif di komputer Anda.

### 2. Buka Terminal di Folder Project
```powershell
cd "D:\Project AI for Security"
```

### 3. Build & Jalankan Container
Jalankan perintah docker-compose berikut:
```powershell
docker-compose up --build -d
```
*(Tunggu beberapa menit saat Docker pertama kali mendownload image dan meng-install dependencies).*

### 4. Setup Laravel (Pertama Kali Saja)
Setelah container berjalan, jalankan perintah ini untuk menginstal dependensi Composer, membuat APP_KEY, dan menjalankan migrasi database:

```powershell
# 1. Install dependensi vendor Laravel
docker-compose exec app composer install

# 2. Generate Application Key
docker-compose exec app php artisan key:generate

# 3. Jalankan Migrasi Database
docker-compose exec app php artisan migrate
```

---

## 🌐 Akses Aplikasi

- **Dashboard Web Laravel**: [http://localhost:8080](http://localhost:8080)
- **Python ML Inference Engine Health**: [http://localhost:5001/health](http://localhost:5001/health)
- **Database MySQL (Host External)**: `localhost:3307` (User: `laravel`, Password: `password`, DB: `ai_security`)

---

## 📁 Menu Aplikasi di Web
1. **Dashboard**: Ringkasan lalu lintas jaringan, grafik keparahan (Severity), dan alert terbaru.
2. **Prediksi Koneksi**: Uji koneksi manual (dengan preset Normal, DoS, Probe) atau unggah batch file CSV.
3. **Riwayat Alert**: Manajemen log intrusi yang terdeteksi, filter status/severity, dan update status investigasi.
4. **Evaluasi Model**: Tampilan Confusion Matrix dan metrik performa (Akurasi, Presisi, Recall, F1-Score).
5. **Model & Ambang**: Slider pengaturan *Decision Threshold* secara real-time dan pemantauan status container.

---

## 🛑 Cara Menghentikan Container
Jika ingin mematikan container:
```powershell
docker-compose down
```

