# 📋 PRODUCT REQUIREMENT DOCUMENT (PRD)
## 🌟 IoT Web Dashboard Platform — Laravel, Node-RED & MQTT

---

### 1. OVERVIEW & BACKGROUND
Sistem ini dirancang untuk menjembatani kebutuhan monitoring dan kontrol perangkat IoT (Internet of Things) secara fleksibel. Platform ini menggunakan Laravel sebagai core dashboard, Node-RED sebagai data ingestion router, dan MQTT sebagai protokol komunikasi hardware. Keunggulan utama sistem ini adalah fleksibilitas komponen (Dynamic CRUD) yang memungkinkan admin menyesuaikan sensor dan aktuator tanpa mengubah kode dasar.

---

### 2. OBJECTIVES & VISION
* Agile Hardware Integration: Mendukung berbagai jenis komponen IoT (Sensor/Aktuator) secara modular.
* Role-Based Experience: Memisahkan hak akses kontrol penuh (Admin) dengan hak monitoring (User).
* Aesthetic & Fluid UI: Menyajikan data teknis dengan visualisasi modern minimalist yang bersih, intuitif, dan instagramable (menggunakan palet warna estetik dan layout bersih).
* High Performance Data Pipeline: Memisahkan beban web server dari penulisan data konstan melalui otomatisasi Node-RED.

---

### 3. USER PERSONAS & ROLES

| Fitur / Kemampuan | Admin | Regular User |
| :--- | :---: | :---: |
| Login / Logout / Ubah Profil | Profil & Keamanan | Profil & Keamanan |
| Akses Dashboard Resume (Home) | Tampilan Penuh (Semua Alat) | Tampilan Terbatas (Alat yang Diizinkan) |
| CRUD Kategori Komponen | Kontrol Penuh (Create, Read, Update, Delete) | Hanya Read |
| CRUD Komponen (Sensor/Aktuator) | Kontrol Penuh (Create, Read, Update, Delete) | Hanya Read |
| Trigger Kontrol Aktuator | Aktif (ON/OFF / Slider) | Aktif (Sesuai Hak Akses) |
| Manajemen User & Hak Akses | Kontrol Penuh | Tidak Ada Akses |

---

### 4. FUNCTIONAL REQUIREMENTS (CAKUPAN FITUR)

#### 4.1. Authentication & Authorization
* Sistem wajib memiliki fitur registrasi, login, password reset, dan verifikasi email.
* Middleware memisahkan user ke dalam role admin dan user.

#### 4.2. Dynamic Category Management
* Admin dapat mengelompokkan perangkat berdasarkan kategori lokasi atau jenis fungsi (contoh: Ruang Server, Greenhouse, Smart Home).

#### 4.3. Dynamic CRUD Components (Sensors & Actuators)
* Form pendaftaran alat baru harus fleksibel. Atribut yang wajib diisi:
    * Nama Komponen
    * Kategori (Relasi ke tabel Kategori)
    * Tipe Komponen (sensor atau actuator)
    * MQTT Topic (untuk sub/pub data)
    * Satuan Nilai (Unit seperti °C, %, Volt, Watt) — Khusus Sensor
* Jika tipe komponen adalah Actuator, dashboard otomatis menyediakan tombol interactive toggle/switch.
* Jika tipe komponen adalah Sensor, dashboard menampilkan grafik tren historis.

#### 4.4. Home Dashboard & Data Resume
* Menampilkan ringkasan total perangkat aktif, total sensor, dan total aktuator.
* Menampilkan status terkini (last updated data) dari masing-masing alat.
* Grafik analitik yang responsif untuk memantau fluktuasi data sensor dalam rentang waktu tertentu.

---

### 5. NON-FUNCTIONAL REQUIREMENTS
* Desain & Estetika (UI/UX): Mengikuti tren desain modern minimalis. Menggunakan font sans-serif bersih, ruang putih (whitespace) yang proporsional, serta sudut komponen yang membulat halus (rounded corners).
* Kecepatan Respons: Sinkronisasi status aktuator dari web ke hardware melalui MQTT harus memiliki latensi di bawah 1 detik.
* Skalabilitas Data: Penyimpanan log data sensor dari Node-RED ke MySQL dioptimalkan menggunakan indexing pada kolom device_id dan created_at.