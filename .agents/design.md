# 🎨 SYSTEM DESIGN & ARCHITECTURE SPECIFICATION
## 🖼️ Modern Minimalist & Instagramable IoT Dashboard Concept

---

### 1. DATA FLOW ARCHITECTURE (ALUR DATA)

Sistem ini memisahkan jalur komunikasi data real-time hardware dengan user interface web untuk menjaga performa optimal.

    +--------------------+             +-------------------+             +------------------+
    |   IoT End Node     |  Publish    |    MQTT Broker    |  Subscribe  |     Node-RED     |
    | (ESP32 / ESP8266)  | ----------> | (Mosquitto/Hive)  | ----------> |  (Data Router)   |
    +--------------------+             +-------------------+             +------------------+
              ^                                                                   |
              | Subscribe (Command)                                               | INSERT Query
              |                                                                   v
    +--------------------+                                               +------------------+
    |  Laravel Web App   | <-------------------------------------------- |  MySQL Database  |
    |  (User Dashboard)  |                 Eloquent ORM                  | (Shared Storage) |
    +--------------------+                                               +------------------+

1.  Ingestion: Sensor mempublikasikan payload JSON ke MQTT Broker pada topik iot/telemetry/{device_id}.
2.  Routing: Node-RED melakukan subscribe ke topik tersebut, memproses payload, lalu memasukkannya secara langsung ke database MySQL melalui query teroptimasi.
3.  Serving: Laravel membaca database tersebut dan menampilkannya kepada pengguna menggunakan integrasi Chart.js / ApexCharts dengan pembaruan dinamis.

---

### 2. DATABASE SCHEMA DESIGN (MIGRATIONS)

Berikut adalah struktur tabel yang fleksibel untuk menampung komponen yang dinamis:

#### Tabel: users
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('password');
    $table->enum('role', ['admin', 'user'])->default('user');
    $table->rememberToken();
    $table->timestamps();
});

#### Tabel: categories
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name'); 
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->timestamps();
});

#### Tabel: devices
Schema::create('devices', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained()->onDelete('cascade');
    $table->string('name'); 
    $table->enum('type', ['sensor', 'actuator']);
    $table->string('mqtt_topic'); 
    $table->string('unit')->nullable(); 
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

#### Tabel: device_logs (Telemetry Data)
Schema::create('device_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('device_id')->constrained()->onDelete('cascade');
    $table->string('value'); 
    $table->timestamp('created_at')->useCurrent();
    
    $table->index(['device_id', 'created_at']); 
});

---

### 3. UI/UX VISUAL DESIGN CONCEPT (INSTAGRAMABLE VIBE)

Agar tampilan terlihat premium, modern, dan sedap dipandang, terapkan panduan visual berikut:

#### 3.1. Color Palette (Muted & Aesthetic)
* Background: #FAFAFA (Off-white bersih, khas grid Instagram).
* Primary Accent: #4F46E5 (Indigo modern) atau #059669 (Emerald untuk tema natural/IoT hijau).
* Cards & Surface: #FFFFFF dengan shadow yang sangat tipis (box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05)).
* Text Primary: #1F2937 (Charcoal gelap lembut, hindari warna hitam pekat #000).
* Text Secondary: #6B7280 (Muted Grey untuk label dan keterangan waktu).

#### 3.2. Typography & Layout
* Font Family: Gunakan font modern geometric sans-serif seperti Inter, Plus Jakarta Sans, atau Outfit.
* Spacing & Padding: Berikan ruang bernapas yang luas (generous padding). Jarak antar card minimal 24px.
* Borders: Gunakan kebulatan sudut yang lembut (soft rounded) sebesar 12px hingga 16px pada setiap card komponen.

#### 3.3. Dashboard Components View
* Sensor Card: Berisi nama alat, ikon minimalis, nilai besar di tengah dengan font bold (contoh: 28.4 °C), dan grafik garis mini (sparkline) tanpa grid di bagian bawah card.
* Actuator Card: Berisi nama alat, lokasi, indikator status bercahaya lembut (hijau/abu-abu), dan tombol switch toggle berbentuk pil yang aestetik (iOS-style switch).