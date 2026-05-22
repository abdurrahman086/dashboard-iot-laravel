# 🛠️ STEP-BY-STEP IMPLEMENTATION GUIDE
## 🚀 Panduan Membangun Web Dashboard IoT Laravel + Node-RED

---

### PHASE 1: LARAVEL BACKEND SETUP
1.  Install Project & Scaffold Auth:
    composer create-project laravel/laravel iot-dashboard
    cd iot-dashboard
    composer require laravel/breeze --dev
    php artisan breeze:install blade
2.  Konfigurasi .env: Atur koneksi database MySQL Anda.
3.  Buat Database Migration & Model:
    php artisan make:model Category -m
    php artisan make:model Device -m
    php artisan make:model DeviceLog -m
4.  Eksekusi Migrasi: php artisan migrate

---

### PHASE 2: DYNAMIC CRUD IMPLEMENTATION
1.  Ubah User Model untuk Role: Tambahkan field role pada $fillable di model User.php.
2.  Buat Middleware Admin:
    php artisan make:middleware AdminMiddleware
    Di dalam AdminMiddleware.php, validasi apakah auth()->user()->role === 'admin'. Daftarkan di bootstrap/app.php atau Kernel.php.
3.  Buat Controller:
    php artisan make:controller CategoryController --resource
    php artisan make:controller DeviceController --resource
4.  Rancang View Dinamis (Blade):
    * Buat form penambahan perangkat yang kondisional menggunakan JavaScript dasar atau Alpine.js.
    * Kondisi: Jika user memilih tipe Sensor, tampilkan input untuk mengisi unit/satuan. Jika memilih Actuator, sembunyikan input tersebut.

---

### PHASE 3: NODE-RED ENGINE CONFIGURATION
1.  Install Node-RED: Jalankan local node-red melalui command line (node-red).
2.  Install Plugin Tambahan: Buka Manage Palette, install module node-red-node-mysql.
3.  Rancang Aliran Node (Flow):
    * MQTT In Node: Set server broker (misal: broker.hivemq.com atau lokal localhost:1883). Set topic ke iot/telemetry/#.
    * JSON Parser Node: Tambahkan node JSON setelah MQTT untuk mengubah format string menjadi object JavaScript.
    * Function Node (Query Builder): Masukkan kode parsing untuk menyusun insert query:
        const data = msg.payload;
        msg.topic = `INSERT INTO device_logs (device_id, value, created_at) VALUES (${data.device_id}, '${data.value}', NOW())`;
        return msg;
    * MySQL Node: Hubungkan output node function ke database MySQL milik project Laravel Anda.

---

### PHASE 4: FRONTEND IMPLEMENTATION (INSTAGRAMABLE UI)
1.  Integrasi Google Fonts & Tailwind CSS: Pastikan font Plus Jakarta Sans tersemat di file layout utama Blade Anda.
2.  Rancang Layout Dashboard Utama (home.blade.php):
    * Gunakan grid sistem Tailwind CSS untuk menampilkan card resume data secara responsif.
    * Gunakan library ApexCharts untuk menyajikan visualisasi data yang mulus dengan efek animasi yang estetik.
3.  Looping Komponen Dinamis:
    Gunakan sintaks @foreach untuk merender tipe card yang sesuai secara otomatis.

---

### PHASE 5: END-TO-END TESTING
1.  Simulasi Sensor: Gunakan MQTTfx atau script python sederhana untuk mengirimkan data contoh ke topik MQTT.
2.  Verifikasi Database: Cek apakah tabel device_logs terisi secara otomatis tanpa intervensi web server.
3.  Uji Coba Tampilan Web: Buka browser, masuk sebagai pengguna, dan pastikan grafik terupdate dan tombol komponen berfungsi sesuai spesifikasi.