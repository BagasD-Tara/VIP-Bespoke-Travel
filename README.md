# VIP Bespoke Travel - Client Portal & Travel Planning Dashboard

Repositori resmi kolaborasi pengembangan platform **VIP Bespoke Travel & Luxury Concierge Advisory**, menghadirkan integrasi arsitektur **Model-View-Controller (MVC) PHP**, **Pemrograman Berorientasi Objek (OOP)**, **REST API Express.js dengan Autentikasi JWT & Bcrypt**, antarmuka **Client-Side Rendering (CSR) berbasis TypeScript**, serta **Server-Side Rendering (SSR) PHP**.

---

## 👥 Identitas Pengembang & Anggota Tim

- **Zaidaan Diandra Eka Putra (NIM: 202410370110420)**
  - **Fokus Kontribusi:**
    - **Week 10 (Pertemuan 10):** Refactoring arsitektur CRUD ke dalam Controller mandiri (`ProgramController`), implementasi **Request & Validation** ketat (`nama: required|max:100`, `deskripsi: required`), serta perancangan **RESTful Program API** (`/api/programs`) dengan respon JSON terstandarisasi, penggunaan HTTP status code yang tepat (200, 201, 404, 422), dan 10 skenario automated feature testing (PHPUnit).
    - **Week 9 (Pertemuan 9):** Implementasi Framework **Laravel 10**, Database **Migration** (`create_programs_table`), **Eloquent ORM Model** (`app/Models/Program.php`), serta pengembangan fitur antarmuka **CRUD Lengkap** (**Bespoke Programs Ledger**) terintegrasi database MySQL Laragon.
    - **Week 7 (Pertemuan 7):** Perancangan & Implementasi Penuh Arsitektur **Model-View-Controller (MVC)** PHP (`models/`, `controllers/`, `views/`, `index.php`), perancangan dashboard **Sovereign Reserve** (*Obsidian & Glowing Champagne Gold*) dengan telemetri portofolio aset, grafik SVG area line, alokasi domain 3D donut chart, kesiapan armada jet, dan settlement ledger terenkripsi.
    - **Week 6 (Pertemuan 6):** Perancangan modul **Pemrograman Berorientasi Objek / OOP** (`BespokeConcierge.php`), landing page dinamis dan interaktif (**Black Gold Luxury**) (`latihan1.html`, `latihan1.php`) dengan hero banner full-width, kapsul pencarian melayang, 3 kartu showcase, dan modal VIP Portal terintegrasi.
- **Bagas Dewantara (NIM: 202410370110441)**
  - **Fokus Kontribusi:**
    - **Week 12 (Pertemuan 12):** Implementasi fitur **File Management Terintegrasi** pada modul Program Laravel (`programs`): penambahan kolom `image` nullable melalui migration (`add_image_to_programs_table`), pembaruan mass-assignment & accessor `image_url` di model `Program`, pembangunan form upload `multipart/form-data` (`index.blade.php`, `create.blade.php`, `edit.blade.php`) dan penyimpanan file ke disk `public` (`programs`) via `storage:link`, validasi ketat (`required|image|max:2048` pada create, `nullable|image|max:2048` pada update) beserta pesan error ramah pengguna, penayangan gambar dengan `asset('storage/' . $program->image)` pada halaman daftar, detail (`show.blade.php`), dan edit, pembersihan file saat update/hapus, serta 10 skenario automated feature testing (`ProgramFileManagementTest.php`).
    - **Week 11 (Pertemuan 11):** Implementasi autentikasi **JWT (JSON Web Token — HS256 / RFC 7519)** pada Laravel 10 (`JwtService`, `config/jwt.php`, `UserSeeder`), pembuatan endpoint **JWT Login API** (`POST /api/login`, `GET /api/me`) melalui `AuthController`, proteksi seluruh **RESTful Program API** (`/api/programs`) menggunakan **`JwtMiddleware`** (`jwt.auth`) dengan respon `401 Unauthorized` / `401 Token invalid`, penyusunan koleksi uji **Postman/Insomnia** (`postman/VIP-Bespoke-Travel-Week11-JWT.postman_collection.json`), serta 11 skenario automated feature testing (`JwtAuthTest.php`) dan integrasi autentikasi Bearer Token pada `ProgramApiTest.php`.
    - **Pertemuan 3 (Week 3):** Implementasi Client-Side DOM Selection & Manipulation (**Task 01 — Select & Change**), penanganan ragam user event interaktif (**Task 02 — Handle User Event**), dan penyusunan alur interaksi terpadu end-to-end (**Task 03 — Build One Complete Interaction**) pada modal booking demo dan modal request perjalanan.
    - **Pertemuan 4 (Week 4):** Implementasi konektivitas REST API asinkronus via Fetch API (**Task 01: Connect to API**), pengolahan data serialisasi JSON, dan penyajian data API secara dinamis (**Task 02: Display API Data**) dengan manajemen state lengkap (*Loading, Success, Error State*).
    - **Week 5 / Base Framework:** Perancangan arsitektur backend Express.js (`server.js`), sistem autentikasi JWT & hash password Bcrypt (`users.json`, `hash-password.js`), frontend CSR berbasis TypeScript (`src/dashboard.ts`, `src/types.ts`), formulir pengajuan perjalanan baru, serta implementasi dasar SSR PHP (`public/dashboard.php`, `public/data-processor.php`).
- **Branch Aktif:** `Bagas-Dewantara-202410370110441` / `Zaidaan-Diandra-Eka-Putra-202410370110420`
- **Repository:** [VIP-Bespoke-Travel (GitHub)](https://github.com/BagasD-Tara/VIP-Bespoke-Travel.git)

---

## 🚀 Fitur & Rincian Implementasi Tugas

### 🌐 1. Pertemuan 3: Web Programming — Client-Side DOM & User Interaction

Implementasi manipulasi elemen antarmuka web di sisi klien (*client-side*) menggunakan JavaScript murni (Vanilla JS) dan TypeScript untuk menghadirkan pengalaman pengguna yang interaktif, responsif, dan bebas hambatan:

#### 🔹 Task 01 — Select & Change
*Tujuan: Menggunakan JavaScript untuk mengambil elemen DOM pada antarmuka web dan mengubah propertinya secara dinamis.*

```mermaid
flowchart LR
    A["PILIH ELEMENT<br/>(Gunakan selector ID, Class, Tag)"] --> B["JAVASCRIPT<br/>(Jalankan kode manipulasi DOM)"]
    B --> C["ELEMENT BERUBAH<br/>(Tampilan halaman ter-update seketika)"]
```

- **Mekanisme Tiga Langkah:**
  1. **Pilih Element:** Mengambil referensi elemen HTML menggunakan selector JavaScript yang sesuai kebutuhan spesifik.
  2. **JavaScript:** Menjalankan instruksi script untuk mengubah properti elemen (teks, atribut, struktur HTML, maupun kelas CSS).
  3. **Element Berubah:** Perubahan tampilan langsung ter-render pada browser secara instan tanpa perlu me-reload halaman.
- **Ragam Selector yang Diterapkan di Proyek:**
  - **Selector ID (`#id` / `getElementById`):** Memilih elemen unik spesifik pada halaman.
    - `document.getElementById('customer-greeting')` &rarr; Target label sapaan personal klien.
    - `document.getElementById('mobileToggle')` &rarr; Target tombol hamburger menu navigasi mobile.
    - `document.getElementById('demoModal')` &rarr; Target kontainer dialog modal konsultasi VIP.
    - `document.querySelector('#btn-nav')` & `#btn-hero` &rarr; Target tombol call-to-action (CTA).
  - **Selector Class (`.class` / `querySelectorAll`):** Memilih satu atau kumpulan elemen berdasarkan kelas styling.
    - `document.querySelectorAll('[data-open-modal="demo"]')` &rarr; Mengambil seluruh tombol pemicu modal di berbagai seksi halaman.
    - `document.querySelectorAll('.action-card')` &rarr; Mengambil koleksi kartu tugas dan proposal.
    - `document.querySelector('.btn-primary')` &rarr; Tombol aksi utama antarmuka.
  - **Selector Tag (`<tag>`):** Memilih elemen berdasarkan nama tag HTML.
    - `document.querySelector('header')` &rarr; Mengambil elemen header untuk manipulasi scroll navigasi.
    - `document.querySelector('h1')` &rarr; Mengambil elemen heading utama halaman.
- **Bukti Perubahan Properti Elemen pada Kode Proyek (`script.js`, `public/landing_page.html`, `src/dashboard.ts`):**
  - **Mengubah Konten Teks (`textContent`):**
    ```javascript
    // Mengubah sapaan klien secara dinamis berdasarkan data profil
    customerGreetingEl.textContent = `Halo, ${data.customer.name}`;
    // Mengubah label tombol saat proses asinkron berlangsung
    clickedButton.textContent = "Memproses...";
    ```
  - **Memanipulasi Kelas CSS (`classList.add / remove / toggle`):**
    ```javascript
    // Mengubah style navbar saat halaman di-scroll
    header.classList.remove('bg-ink/90');
    header.classList.add('bg-ink', 'shadow-lg');
    // Membuka dan menutup drawer navigasi mobile
    navlinks.classList.toggle('open');
    ```
  - **Mengubah Konten HTML Dinamis (`innerHTML`):**
    ```javascript
    // Mengubah badge status koneksi API secara real-time
    apiStatusContainerEl.innerHTML = `
      <span class="api-badge api-badge-success">
        <span class="pulse-dot pulse-dot-green"></span>
        <span>REST API Terhubung</span>
      </span>
    `;
    ```

---

#### 🔹 Task 02 — Handle User Event
*Tujuan: Menambahkan interaksi responsif yang benar-benar dibutuhkan oleh pengguna pada platform VIP Bespoke Travel.*

```mermaid
flowchart LR
    U["USER<br/>(Aksi Pengguna)"] --> E["CLICK / INPUT / SUBMIT<br/>(Pemicu Event)"]
    E --> EV["EVENT LISTENER<br/>(Menangkap Event)"]
    EV --> JS["JAVASCRIPT<br/>(Fungsi Callback / Handler)"]
    JS --> UI["UI RESPONSE<br/>(Antarmuka Merespons)"]
```

- **Alur Kerja Event Handling:**
  1. **User:** Pengguna melakukan aksi fisik (klik, ketik, submit formulir, scroll, atau tekan keyboard).
  2. **Click / Input / Submit:** Browser membangkitkan event yang bersesuaian.
  3. **Event Listener:** `addEventListener()` menangkap event target pada elemen yang bersangkutan.
  4. **JavaScript:** Fungsi handler dieksekusi untuk memproses logika bisnis dan sanitasi data.
  5. **UI Response:** Antarmuka web memperbarui tampilan visual dan memberikan umpan balik langsung.
- **4 Kategori Interaksi Esensial yang Diimplementasikan:**
  - **1. Klik Tombol (Click Event):**
    - Tombol Buka/Tutup Modal (`openButtons`, `closeBtn`, `cancelModalBtn`): Membuka dialog formulir VIP dan menyembunyikannya kembali.
    - Tombol Refresh Asinkron (`btnRefreshEl`): Memicu pengambilan ulang data dashboard dari server tanpa reload halaman penuh disertai animasi putaran ikon (*spin animation*).
    - Tombol CTA Demo (`btnNav`, `btnHero`): Memberikan feedback status teks "Memproses..." sebelum mengarahkan ke bagian kontak.
  - **2. Input Formulir & Validasi Real-time (Input & Focus Event):**
    - Input login & request perjalanan: Menangkap perubahan karakter untuk sanitasi data dan validasi kelengkapan form sebelum pengiriman.
    - Autofocus input: Secara otomatis mengarahkan kursor (`firstInput.focus()`) ke field pertama saat dialog modal terbuka untuk kenyamanan pengetikan pengguna.
  - **3. Submit Form Asinkron (Submit Event):**
    - Penanganan `event.preventDefault()` pada formulir reservasi demo (`demoBookingForm`), formulir permohonan perjalanan baru (`newRequestForm`), serta form autentikasi (`loginForm`).
    - Mencegah browser melakukan reload halaman bawaan, lalu mengalihkan proses ke alur loading spinner dan pengiriman data via Fetch API.
  - **4. Klik Menu Responsif Mobile (Toggle Navigasi):**
    - Hamburger navigation button (`mobileToggle`): Menangani klik untuk membuka drawer menu navigasi di layar smartphone (`max-width: 768px`) dan memperbarui atribut aksesibilitas `aria-expanded` (true/false).
    - Auto-close navigasi: Menutup drawer secara otomatis ketika salah satu tautan menu di dalamnya diklik oleh pengguna.
  - **5. Interaksi Pendukung (Scroll Window & Keyboard Escape):**
    - `window.addEventListener('scroll', ...)`: Mendeteksi posisi scroll vertikal layar (> 50px) untuk mengaktifkan efek *glassmorphic elevation* pada sticky navbar.
    - `document.addEventListener('keydown', ...)`: Mendeteksi penekanan tombol keyboard `Escape` (ESC) untuk menutup modal yang sedang aktif secara cepat dan ramah aksesibilitas keyboard (*keyboard-accessible dialog*).

---

#### 🔹 Task 03 — Build One Complete Interaction
*Tujuan: Membangun satu interaksi lengkap ujung-ke-ujung (end-to-end) yang fungsional, bernilai guna nyata, dan mematuhi seluruh checklist evaluasi.*

```mermaid
flowchart TD
    A["1. Klik 'Jadwalkan Demo' / '+ Buat Request'<br/>(Pengguna menekan tombol pemicu)"] --> B["2. Event Click Dijalankan<br/>(Event listener mendeteksi aksi & buka modal)"]
    B --> C["3. Input Form & Submit<br/>(Pengguna mengisi data, JavaScript validasi)"]
    C --> D["4. Transisi State (Loading & Process)<br/>(Spinner aktif, e.preventDefault, proses data)"]
    D --> E["5. UI Response & Feedback Muncul<br/>(Pesan sukses tampil, form reset, data ter-update)"]
```

- **Studi Kasus Alur Interaksi Terpadu yang Dikerjakan:**
  1. **Alur Reservasi Konsultasi Demo Concierge (`public/landing_page.html`):**
     - **Pemicu:** Pengguna mengklik tombol "Jadwalkan Demo" pada hero section atau navbar.
     - **Event & DOM Open:** Modal pop-up aktif seketika (`modal.classList.add('active')`), input nama terfokus secara otomatis.
     - **Eksekusi Logika:** Pengguna mengisi data dan menekan tombol konfirmasi. Script menangkap submit (`e.preventDefault()`), menyembunyikan form, dan mengaktifkan animasi loading state (*900ms simulated processing*).
     - **Hasil pada Halaman:** Loading spinner berganti menjadi pesan sukses reservasi concierge (*Success State*), formulir di-reset, dan pengguna dapat menutup modal melalui tombol selesai, klik backdrop luar, maupun tombol ESC keyboard.
  2. **Alur Pembuatan Permohonan Perjalanan Baru (`src/dashboard.ts` & `public/dashboard.html`):**
     - **Pemicu:** Klien menekan tombol "+ Request Perjalanan" pada dashboard VIP.
     - **Event & Input:** Modal formulir terbuka, klien menginputkan destinasi, tanggal, dan preferensi armada.
     - **Eksekusi Logika:** Submit form divalidasi, tombol beralih ke state disabled dengan teks "Menyimpan..." dan spinner, payload dikirim ke API backend via method `POST /api/requests`.
     - **Hasil pada Halaman:** Floating Toast Notification melayang di sudut layar mengonfirmasi data berhasil disimpan, modal tertutup otomatis, dan daftar request di dashboard diperbarui seketika tanpa me-refresh browser.

- **Checklist Kriteria Keberhasilan (Sesuai Standar Penugasan):**
  - [x] **Event Berjalan:** Seluruh aksi pengguna (klik tombol, input formulir, submit, penekanan keyboard `Escape`, klik overlay luar) terdeteksi secara presisi.
  - [x] **JavaScript Berjalan:** Seluruh kode script dieksekusi dengan bersih dan lancar tanpa meninggalkan error maupun unhandled rejection pada konsol peramban (*0 console errors*).
  - [x] **DOM Berubah:** Komponen halaman mengalami pembaruan dinamis secara mulus (manipulasi konten teks, kelas styling transisi, pergantian view form &rarr; loading &rarr; success, dan penambahan kartu baru).
  - [x] **Interaksi Sesuai Kebutuhan:** Memberikan nilai fungsional yang jelas bagi klien (pendaftaran reservasi concierge pribadi, pengajuan trip VIP terstruktur, dan penutupan modal instan).
  - [x] **Tidak Merusak Halaman:** Seluruh tata letak antarmuka tetap stabil, responsif di seluruh resolusi layar (desktop, tablet, mobile), serta tidak mengganggu fungsi komponen lainnya.

---

### ⚡ 2. Pertemuan 4: Web Programming — Asynchronous JavaScript & REST API Integration

Implementasi komunikasi data asinkronus antara antarmuka web klien (*frontend*) dan penyedia data (*backend server*) menggunakan arsitektur REST API, Fetch API, dan serialisasi data JSON:

#### 🔹 Task 01: Connect to API
*Tujuan: Menghubungkan antarmuka aplikasi VIP Bespoke Travel dengan REST API yang menyediakan data relevan secara asinkronus.*

```mermaid
flowchart LR
    WP["WEB PAGE<br/>(Halaman diakses pengguna)"] --> JS["JAVASCRIPT<br/>(Kirim request via Fetch API)"]
    JS --> FT["FETCH API<br/>(GET/POST HTTP Request)"]
    FT --> API["REST API SERVER<br/>(Express.js proses data)"]
    API --> JSN["JSON PAYLOAD<br/>(Respon data terstruktur)"]
```

- **Arsitektur Alur Koneksi API (5 Tahap):**
  1. **Web Page:** Halaman web VIP Bespoke Travel dimuat pada peramban pengguna.
  2. **JavaScript:** Script klien mengeksekusi fungsi asinkronus (`async/await` / `.then()`) untuk meminta data ke endpoint server.
  3. **Fetch API:** Mengirimkan HTTP Request ke URI endpoint target dengan header yang disesuaikan (`Content-Type: application/json`, `Authorization: Bearer <token>`).
  4. **REST API Server:** Server backend (Express.js pada `server.js`) menerima request, memverifikasi token otentikasi klien, membaca basis data mock (`dashboard-data.json`), dan menyiapkan payload respon.
  5. **JSON Data:** Server mengembalikan data terstruktur dalam format JSON dengan status HTTP yang sesuai (200 OK, 201 Created, 401 Unauthorized, dll).
- **Endpoint REST API Terhubung pada Proyek:**
  - `GET /api/dashboard`: Mengambil data agregasi dashboard VIP (profil pelanggan, ringkasan bisnis, item tindakan mendesak, riwayat permohonan perjalanan, jadwal trip mendatang, dan pesan concierge).
  - `POST /api/requests`: Mengirimkan data formulir permohonan perjalanan baru dalam format JSON untuk divalidasi dan disimpan ke basis data persistensi server.
  - `POST /api/auth/login`: Mengirimkan kredensial email dan password dalam format JSON untuk divalidasi dengan algoritma Bcrypt dan menerima token JWT sesi.
  - `GET /api/profile`: Mengambil detail informasi profil pengguna terproteksi token otentikasi Bearer.
- **Contoh Implementasi Kode Koneksi Fetch API (`src/dashboard.ts`):**
  ```javascript
  // Mengirim request GET asinkronus ke server REST API
  const token = sessionStorage.getItem("bespoke_token");
  const headers = { "Content-Type": "application/json" };
  if (token) headers["Authorization"] = `Bearer ${token}`;

  const response = await fetch("/api/dashboard", {
    method: "GET",
    headers: headers
  });

  // Melakukan parsing serialisasi data JSON dari server
  const jsonResult = await response.json();
  ```

---

#### 🔹 Task 02: Display API Data
*Tujuan: Mengambil data JSON dari REST API dan menampilkannya pada antarmuka web platform VIP Bespoke Travel secara dinamis.*

```mermaid
flowchart LR
    API["REST API<br/>(Menyediakan data JSON)"] --> JSN["JSON PAYLOAD<br/>(Data program & travel)"]
    JSN --> JS["JAVASCRIPT<br/>(Parsing & olah data)"]
    JS --> DOM["DOM MANIPULATION<br/>(Masukkan ke elemen HTML)"]
    DOM --> UI["VIP CLIENT UI<br/>(Tampil dinamis di halaman)"]
```

- **Alur Penyajian Data API ke Antarmuka:**
  1. **API:** Server menyediakan data portofolio perjalanan, status tindakan, dan profil akun klien.
  2. **JSON:** API mengirimkan respon dalam struktur data JSON (berupa objek dan array koleksi item).
  3. **JavaScript:** Script klien mem-parsing data JSON (`response.json()`), melakukan validasi ketersediaan field data, dan mengekstraksi properti yang diperlukan.
  4. **DOM:** Data diolah dan dirakit ke dalam struktur dokumen HTML menggunakan template literal, `document.createElement()`, serta manipulasi `innerHTML` dan `textContent`.
  5. **UI Interface:** Komponen visual (kartu status, stepper perjalanan, daftar pesan, badge kategori) ditampilkan pada antarmuka pengguna secara mulus tanpa *page refresh*.
- **Manajemen Siklus Hidup State API (API Lifecycle State Management):**
  Untuk memastikan kenyamanan visual dan *perceived performance* terbaik, aplikasi mengimplementasikan 3 state utama:
  1. **Loading State:** Selagi request API diproses, antarmuka menampilkan komponen *Skeleton Loading* (`.skeleton`) beranimasi dan status badge *“Memproses API...”* dengan spinner berputar.
  2. **Success State:** Setelah data JSON berhasil diterima, skeleton digantikan dengan elemen kartu data riil:
     - **Personal Greeting:** `Halo, ${data.customer.name}` pada header dashboard.
     - **Kartu Perlu Tindakan:** Merender daftar proposal dan tinjauan kebutuhan via `renderActionItems()`.
     - **Daftar Permohonan Perjalanan:** Merender kartu perjalanan via `renderRequests()` lengkap dengan indikator progres 5 tahap (*Diajukan &rarr; Ditinjau &rarr; Proposal &rarr; Disetujui &rarr; Dikonfirmasi*).
     - **Jadwal Trip Mendatang:** Menampilkan kartu destinasi, countdown hari, dan status reservasi via `renderUpcoming()`.
     - **Pesan Concierge:** Menampilkan pesan advisor dan status respons via `renderMessages()`.
  3. **Error State & Tombol Retry:** Jika koneksi API terputus atau server mengembalikan error, antarmuka menampilkan kartu penanganan error komunikatif (`.error-state-card`) dan tombol **“Coba Hubungkan Ulang”** (*Retry Button*) yang memungkinkan pengguna mengulang proses sinkronisasi secara instan tanpa perlu reload browser.
- **Contoh Implementasi Kode Dynamic Rendering (`src/dashboard.ts`):**
  ```typescript
  // Mapping data array JSON menjadi elemen kartu antarmuka dinamis
  function renderRequests(requests: TravelRequest[]): void {
    if (!requestsListEl) return;
    requestsListEl.innerHTML = requests.map(req => `
      <div class="p-5 bg-white rounded-2xl border border-slate-200">
        <div class="flex justify-between items-center mb-3">
          <h4 class="font-bold text-slate-900">${escapeHtml(req.destination)}</h4>
          <span class="badge ${req.statusType === 'warning' ? 'badge-sand' : 'badge-soft-blue'}">
            ${escapeHtml(req.status)}
          </span>
        </div>
        <div class="flex gap-2">
          ${req.steps.map((step, idx) => `
            <div class="flex-1">
              <div class="h-1 rounded-full ${idx <= req.currentStepIndex ? 'bg-amber-600' : 'bg-slate-200'}"></div>
              <span class="text-[11px] text-slate-500">${escapeHtml(step)}</span>
            </div>
          `).join('')}
        </div>
      </div>
    `).join('');
  }
  ```

---

### 🏛️ 3. Arsitektur Model-View-Controller / MVC (Week 7 — Zaidaan Diandra)
Implementasi pola arsitektur MVC murni di sisi server PHP untuk memisahkan data layer, business logic, dan presentation layer secara modular:

- **Front Controller (`index.php`)**:
  - Berfungsi sebagai single entry point aplikasi web PHP MVC.
  - Membaca request HTTP dan memanggil method `DashboardController->index()`.
- **Model (`models/TravelModel.php`)**:
  - Bertanggung jawab atas pengelolaan data persistensi dari `dashboard-data.json`.
  - Mengimplementasikan method query data:
    - `getDashboardData()`: Membaca dan memvalidasi struktur data klien, statistik, dan portofolio perjalanan.
    - `getRequestsByFilter($status)`: Memfilter dossier perjalanan berdasarkan status (`Approved`, `In Review`, `Planning`, `Confirmed`, atau `all`).
    - `getAvailableStatuses()`: Menghitung jumlah per kategori status secara dinamis untuk indikator angka pada filter tab.
- **Controller (`controllers/DashboardController.php`)**:
  - Mengatur alur logika bisnis dan orkestrasi data.
  - Menangani parameter query string (`$_GET['status']`), memvalidasi input, dan memanggil fungsi `TravelModel`.
  - Memproses logika penentuan salam dinamis sesuai waktu server (*Time-of-day greeting*).
  - Merender view melalui method `render()` dengan mem-passing data yang telah disanitasi.
- **View (`views/dashboard-view.php`)**:
  - Antarmuka dashboard VIP berestetika **Sovereign Reserve — Zurich Private Vaults** (palet warna Obsidian `#0c0e12`, Champagne Gold `#f2ca50`, dan Muted Platinum `#d0c5af`) dengan sidebar navigasi tetap di sisi kiri (`w-72 fixed`).
  - Dilengkapi fitur:
    - **Header & Client Dossier:** Sambutan personal `Welcome, Alexander Dubois`, status tier keanggotaan `VIP-8821 • Sovereign Tier`, live search ledger real-time, dan indikator keamanan *Tier-1 Encrypted Zurich Gateway*.
    - **Portfolio Performance Chart:** Grafik area SVG interaktif berpendar emas dengan filter rentang waktu (1M, 3M, 6 MONTHS, 1Y, ALL) serta penanda puncak *Sep 2026 Peak ($2,485,000)*.
    - **Total Wealth & Treasury Card:** Pelacakan kekayaan total $32.78M (+7.8% YTD) dengan grafik gelombang ganda dan breakdown *Global Custody Escrow*, *Gold Bullion*, dan *Liquid Yield Stash*.
    - **Asset Allocation 3D Donut Chart:** Visualisasi alokasi aset & domain (Equities & Jets 52%, Sanctuaries 28%, Charters 15%, Vaults 5%) dengan inti *100% Tier Alpha*.
    - **Market Sentiment & Fleet Readiness:** Grafik pilar indeks global (S&P, NASDAQ, DOW, XAU Gold) dan status kesiapan armada jet privat (*Gulfstream G700 & Global 7500: 4/5 Ready*).
    - **Goals & Capital Allocations:** Progress bar dinamis target aset keluarga (*Estate Reserve*, *Island Acquisition*, *Orbital Aerospace*).
    - **Settlement Ledger Table:** Tabel transaksi mutasi concierge dan escrow privat (Amalfi Coast G700, Zurich Escrow Deposit, Monaco Superyacht, St. Moritz Alpine) lengkap dengan modul *Personal Banker: Lucian Von Bern*.

---

### 💎 4. Pemrograman Berorientasi Objek & Landing Page (Week 6 — Zaidaan Diandra)
- **Implementasi OOP (`BespokeConcierge.php`)**:
  - Penerapan prinsip Pemrograman Berorientasi Objek (OOP) dalam PHP: Enkapsulasi properti, metode setter/getter, abstraksi layanan concierge, serta binding data dinamis `$suiteProfile` dan `$quickStats`.
- **Landing Page Interaktif Black Gold (`latihan1.html` & `latihan1.php`)**:
  - Antarmuka beranda berestetika **Black Gold Obsidian Luxury** dengan tipografi editorial (*EB Garamond* & *DM Sans*).
  - **Full-Width Hero Banner:** Foto editorial koper mewah di podium pantai (`assets/images/luxury-luggage-coastal-hero.jpg`) dengan dark obsidian scrim overlay.
  - **Floating Top Navbar:** Navigasi kaca tembus pandang (*dark frosted glass*) dengan logo monogram emas dan tautan VIP Portal.
  - **Floating Quick Search Capsule:** Bar pencarian 4 segmen melayang (Destinasi, Tanggal, Jumlah Tamu, Anggaran) dengan tombol aksi emas.
  - **3 Showcase Cards Grid:** Kartu sorotan *Santorini Estate Caldera* (`assets/images/santorini-caldera-sunset.jpg`), metrik benchmark komunitas, dan teaser video arsip.
  - **Seksi Lengkap:** 6 Dossier ekspedisi global terkurasi (dengan sistem filter kategori), armada penerbangan privat, protokol concierge 4 tahap, tier keanggotaan berdaulat, sertifikasi FINMA/Trust, dan formulir konsultasi interaktif.

---

### 🛡️ 5. Autentikasi Pengguna & Keamanan Backend (Week 5 — Bagas Dewantara)
- **Autentikasi JWT & Bcrypt (`server.js`, `hash-password.js`, `users.json`)**:
  - Enkripsi kata sandi menggunakan pustaka `bcryptjs`.
  - Endpoint `POST /api/auth/login` yang menerbitkan token JWT (*JSON Web Token*) dengan masa berlaku 2 jam.
  - Middleware `requireAuth` dengan skema `Bearer Token` untuk melindungi rute privat (`/api/profile`).
- **Halaman Login & Profil Klien (`public/login.html`, `public/profile.html`)**:
  - Validasi formulir login, manajemen token di `localStorage`, dan penampilan profil akun pengguna.

---

### ⚡ 6. Client-Side Rendering TypeScript & Server-Side Rendering PHP (Week 5 — Bagas Dewantara)
- **Dashboard CSR TypeScript (`src/dashboard.ts`, `src/types.ts`, `public/dashboard.html`)**:
  - Pengambilan data asinkron via `fetch('/api/dashboard')`.
  - Tipe state generik `ApiState<T>` (`idle`, `loading`, `success`, `error`), mekanisme retry, dan floating toast notifications.
  - Formulir modal pembuatan request perjalanan baru via `POST /api/requests`.
- **Dashboard SSR PHP (`public/dashboard.php`, `public/data-processor.php`)**:
  - Rendering halaman dashboard di sisi server menggunakan PHP murni.
  - Modul pemrosesan data, kalkulasi durasi, konversi mata uang Rupiah, dan filter pencarian.

---

### 🚀 7. Pertemuan 9: Framework Laravel — Migration, Eloquent ORM, & CRUD Program Management (Week 9 — Zaidaan Diandra)

Implementasi framework **Laravel 10** untuk membangun arsitektur modern berorientasi database relasional MySQL, menggunakan fitur **Laravel Migration** untuk version control skema tabel, **Eloquent ORM** untuk pemodelan data objek, serta penyusunan antarmuka **CRUD (Create, Read, Update, Delete)** yang dinamis dan terintegrasi penuh.

#### 🔹 Task 01 — Create Database Structure (Laravel Migration)
*Tujuan: Mendefinisikan dan mengelola struktur tabel database melalui kode PHP terstruktur menggunakan sistem Migration Laravel.*

```mermaid
flowchart LR
    M["MIGRATION FILE<br/>(create_programs_table)"] --> A["PHP ARTISAN MIGRATE<br/>(Jalankan Eksekusi CLI)"]
    A --> DB["DATABASE MYSQL<br/>(Database: vip_bespoke)"]
    DB --> T["TABEL PROGRAMS<br/>(id, nama, deskripsi, timestamps)"]
```

- **File Migration:** `database/migrations/2026_11_17_094920_create_programs_table.php`
- **Skema Kolom Tabel `programs`:**
  - `id`: Primary key auto-increment (`$table->id()`)
  - `nama`: Nama program kerja / layanan (`$table->string('nama')`)
  - `deskripsi`: Penjelasan detail program (`$table->text('deskripsi')`)
  - `created_at` & `updated_at`: Stempel waktu otomatis (`$table->timestamps()`)
- **Perintah Eksekusi:**
  ```bash
  php artisan migrate
  ```

---

#### 🔹 Task 02 — Build Program Model (Eloquent ORM)
*Tujuan: Membangun kelas Model Eloquent sebagai Object-Relational Mapping (ORM) yang menghubungkan tabel database `programs` dengan objek PHP berorientasi entitas.*

```mermaid
flowchart TD
    DB[("Database: programs")] <--> EL["Eloquent ORM Engine"]
    EL <--> MOD["Model: App\\Models\\Program"]
    MOD <--> Q1["Program::all() -> Collection Data"]
    MOD <--> Q2["Program::find($id) -> Single Record"]
    MOD <--> Q3["Program::create($data) -> Insert DB"]
```

- **File Model:** `app/Models/Program.php`
- **Konfigurasi Keamanan Mass-Assignment:**
  ```php
  namespace App\Models;

  use Illuminate\Database\Eloquent\Factories\HasFactory;
  use Illuminate\Database\Eloquent\Model;

  class Program extends Model
  {
      use HasFactory;

      protected $fillable = [
          'nama',
          'deskripsi',
      ];
  }
  ```
- **Pengujian Query Eloquent via Endpoint JSON:**
  - URL Endpoint: `GET /uji-eloquent`
  - Menguji `Program::all()`, `Program::find(1)`, dan `Program::create([...])`.

---

#### 🔹 Task 03 — Build Program CRUD (Program Management)
*Tujuan: Mengintegrasikan Laravel Migration, Eloquent ORM, Controller, dan Blade Views menjadi satu kesatuan fitur antarmuka Program Management yang interaktif dan responsif.*

```mermaid
flowchart LR
    U["USER"] -->|HTTP Request| C["ProgramController"]
    C -->|Eloquent Query| M["Model: Program"]
    M -->|SQL Query| DB[("MySQL Database")]
    DB -->|Result Set| M
    M -->|Objects / Collection| C
    C -->|Render View| V["Blade Template (programs.index)"]
    V -->|Tampilan Web| U
```

- **Operasi CRUD Lengkap:**
  1. **CREATE (Tambah Data):**
     - Tersedia via Modal Quick Add pada tabel utama serta halaman form mandiri `/programs/create`.
     - Validasi input `nama` (required, string, max:255) dan `deskripsi` (required).
     - Menyimpan data baru ke MySQL via `Program::create($validated)`.
  2. **READ (Tampilkan Data):**
     - Halaman utama `/programs` (dan `/`) menampilkan seluruh data program dalam bentuk tabel responsif.
     - Setiap baris menampilkan No urut, Nama Program, Deskripsi, serta tombol aksi.
     - Mengikuti prinsip penting: *"Data yang ditampilkan bersumber murni dari database MySQL, bukan hardcoded di HTML."*
  3. **UPDATE (Edit Data):**
     - Tombol **Edit** (biru) mengarahkan ke form `/programs/{id}/edit` dengan field terisi data eksisting.
     - Menyimpan perubahan ke MySQL via `$program->update($validated)`.
  4. **DELETE (Hapus Data):**
     - Tombol **Hapus** (merah) dengan dialog konfirmasi keamanan browser.
     - Menghapus record secara permanen via `$program->delete()`.
- **Pengujian Otomatis (Automated Feature Testing):**
  - File pengujian: `tests/Feature/ProgramCrudTest.php`
  - Menjalankan 6 test assertion: List View, Create Page, Store Data, Update Data, Delete Data, dan Uji Eloquent Endpoint. Seluruh pengujian lulus 100% (*Tests: 6 passed, 17 assertions*).
- **Prinsip Integrasi:** Tidak merusak halaman sebelumnya (*Preserves Existing Pages*). Route `/landing` dan `/vip-portal` tetap dapat diakses dengan mulus.

---

### 🌐 8. Pertemuan 10: Controller Refactoring, Request Validation, & RESTful Program API (Week 10 — Zaidaan Diandra)

Penyempurnaan arsitektur aplikasi backend dengan memindahkan seluruh alur logika CRUD ke dalam **Controller mandiri** (`ProgramController`), menerapkan lapisan **Request & Input Validation** ketat (`required|max:100`), serta membangun **RESTful Program API** lengkap yang mengembalikan respon JSON berstandar industri dengan kode status HTTP yang tepat (*200 OK, 201 Created, 404 Not Found, 422 Unprocessable Entity*).

#### 🔹 Task 01 — Move CRUD into Controller
*Tujuan: Memisahkan alur logika bisnis CRUD dari routing file ke dalam controller terstruktur `ProgramController`.*

```mermaid
flowchart LR
    R["ROUTE<br/>(routes/web.php & api.php)"] -->|Menerima Request| C["CONTROLLER<br/>(ProgramController.php)"]
    C -->|Memproses Logika CRUD| E["ELOQUENT ORM<br/>(Program::class)"]
    E -->|Eksekusi Query| DB[("DATABASE MYSQL<br/>(vip_bespoke)")]
```

- **Metode Terstruktur pada `ProgramController`:**
  - `index()` &rarr; **READ**: Mengambil seluruh koleksi program ekspedisi dari database.
  - `create()` &rarr; **FORM**: Menyajikan formulir pembuatan program baru.
  - `store(Request $request)` &rarr; **CREATE**: Menerima request, memvalidasi input, dan menyimpan ke database.
  - `show($id)` &rarr; **READ DETAIL**: Mengambil satu program spesifik berdasarkan ID.
  - `edit($id)` &rarr; **FORM EDIT**: Menyajikan formulir edit dengan data program eksisting.
  - `update(Request $request, $id)` &rarr; **UPDATE**: Memvalidasi input dan memperbarui record di database.
  - `destroy($id)` &rarr; **DELETE**: Menghapus data program secara permanen dari database.

---

#### 🔹 Task 02 — Add Request & Validation
*Tujuan: Mengamankan data yang masuk ke sistem dengan memvalidasi setiap payload sebelum dieksekusi ke database.*

```mermaid
flowchart TD
    IN["INPUT PENGGUNA<br/>(Form / JSON Payload)"] --> REQ["HTTP REQUEST<br/>($request)"]
    REQ --> VAL["VALIDATION RULES<br/>nama: required|max:100<br/>deskripsi: required"]
    VAL -->|Valid| DB[("DATABASE<br/>Disimpan via Eloquent")]
    VAL -->|Tidak Valid| ERR["RESPONSE 422<br/>Unprocessable Entity / Redirect with Errors"]
```

- **Aturan Validasi yang Diterapkan:**
  - `nama`: `required|string|max:100` (Wajib diisi dan maksimal 100 karakter).
  - `deskripsi`: `required|string` (Wajib diisi).
- **Penanganan Status Validasi:**
  - **Input Valid:** Disimpan ke database via `Program::create()` atau `$program->update()`.
  - **Input Kosong / Melebihi 100 Karakter:** Mengembalikan respon HTTP `422 Unprocessable Entity` (untuk API) atau redirect dengan pesan error spesifik per-field (untuk Web).

---

#### 🔹 Task 03 — Build RESTful Program API
*Tujuan: Membangun endpoint REST API resmi yang dapat dikonsumsi oleh aplikasi eksternal, mobile app, frontend CSR, maupun alat pengujian seperti Postman dan Insomnia.*

- **Daftar Endpoint API Terdaftar (`routes/api.php`):**

| Method | Endpoint | Status Sukses | Status Error | Deskripsi Operasi |
| :--- | :--- | :---: | :---: | :--- |
| `GET` | `/api/programs` | `200 OK` | `500` | Mengambil seluruh daftar program ekspedisi (JSON) |
| `POST` | `/api/programs` | `201 Created` | `422` | Membuat program baru dengan validasi data |
| `GET` | `/api/programs/{id}` | `200 OK` | `404` | Mengambil rincian program ekspedisi berdasarkan ID |
| `PUT` | `/api/programs/{id}` | `200 OK` | `404, 422` | Memperbarui program ekspedisi berdasarkan ID |
| `DELETE` | `/api/programs/{id}` | `200 OK` | `404` | Menghapus program ekspedisi dari database |

- **Contoh Format Respon JSON (`GET /api/programs`):**
  ```json
  {
    "status": "success",
    "message": "Daftar program ekspedisi berhasil diambil.",
    "total": 5,
    "data": [
      {
        "id": 1,
        "nama": "Alpine Swiss Sanctuary & Winter Heli-Chalet",
        "deskripsi": "Ekspedisi privat chalet mewah Zermatt & St. Moritz dengan transfer helikopter pribadi...",
        "created_at": "2026-11-17T10:45:44.000000Z",
        "updated_at": "2026-11-17T10:45:44.000000Z"
      }
    ]
  }
  ```

- **Automated API Testing (PHPUnit):**
  - File Pengujian: `tests/Feature/ProgramApiTest.php`
  - 10 skenario pengujian endpoint API:
    1. `test_api_get_all_programs_returns_200`
    2. `test_api_create_program_valid_data_returns_201`
    3. `test_api_create_program_validation_fails_empty_fields_returns_422`
    4. `test_api_create_program_validation_fails_max_100_chars_returns_422`
    5. `test_api_get_single_program_detail_returns_200`
    6. `test_api_get_single_program_not_found_returns_404`
    7. `test_api_update_program_valid_data_returns_200`
    8. `test_api_update_program_validation_fails_max_100_returns_422`
    9. `test_api_delete_program_returns_200`
    10. `test_api_delete_program_not_found_returns_404`
  - **Hasil Uji:** 10 Passed (56 Assertions). Total keseluruhan test suite: **18 Passed (80 Assertions)**.

---

### 🔐 9. Pertemuan 11: JWT Authentication & Protected Program API (Week 11 — Bagas Dewantara)

Pengamanan penuh RESTful Program API Laravel (dari Week 10) menggunakan **JSON Web Token (JWT — algoritma HS256 sesuai standar RFC 7519)** dan **Bearer Token Middleware** dalam konteks platform **VIP Bespoke Travel**, sehingga hanya klien dan concierge terautentikasi yang dapat mengakses maupun memodifikasi katalog program ekspedisi (`/api/programs`).

#### 🔹 Task 01 — Implement JWT Login
*Tujuan: Menyediakan endpoint `POST /api/login` untuk memverifikasi kredensial akun VIP Bespoke Travel dan menerbitkan token JWT bertipe `bearer`.*

```mermaid
flowchart LR
    A["LOGIN<br/>POST /api/login<br/>(email & password)"] --> B["VERIFY USER<br/>(Validasi & Hash::check DB)"]
    B --> C["JWT SERVICE (HS256)<br/>(Generate eyJhbGci...)"]
    C --> D["JSON RESPONSE 200 OK<br/>(access_token & token_type: bearer)"]
```

- **Komponen yang Dibangun:**
  - `config/jwt.php`: Konfigurasi terpusat `JWT_SECRET`, algoritma `HS256`, dan masa berlaku token (`JWT_TTL`, default `7200` detik / 2 jam).
  - `app/Services/JwtService.php` & `app/Services/JwtException.php`: Layanan penerbitan (`generateToken`) dan verifikasi kriptografis timing-safe (`verifyToken` via `hash_hmac` + `hash_equals`) untuk JWT 3-segmen (`header.payload.signature`).
  - `app/Http/Controllers/AuthController.php`: Menangani `POST /api/login` (verifikasi user & password Bcrypt) dan `GET /api/me` (profil user terautentikasi).
  - `database/seeders/UserSeeder.php` (didaftarkan di `DatabaseSeeder.php`): Menyediakan akun siap pakai untuk pengujian API (`vip@bespoketravel.com`, `concierge@bespoketravel.com`, dan `dahlah@contoh.com`).
- **Kontrak Endpoint `POST /api/login`:**
  - **Request JSON:**
    ```json
    {
      "email": "vip@bespoketravel.com",
      "password": "bespoke2026"
    }
    ```
  - **Response JSON (`200 OK`):**
    ```json
    {
      "status": "success",
      "message": "Login berhasil. JWT Bearer token diterbitkan.",
      "access_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
      "token_type": "bearer",
      "expires_in": 7200,
      "user": {
        "id": 1,
        "name": "Alexander Dubois",
        "email": "vip@bespoketravel.com"
      }
    }
    ```
- **Skenario Pengujian Login (Task 01):**
  - [x] **Email benar & Password benar** &rarr; `200 OK`, mengembalikan `access_token` JWT 3-segmen dan `token_type: "bearer"`.
  - [x] **Password salah** &rarr; `401 Unauthorized` (`{"status": "error", "message": "Password salah."}`).
  - [x] **User tidak ditemukan** &rarr; `401 Unauthorized` (`{"status": "error", "message": "User tidak ditemukan."}`).
  - [x] **Input kosong / email invalid** &rarr; `422 Unprocessable Entity`.

---

#### 🔹 Task 02 — Protect Program API
*Tujuan: Melindungi seluruh endpoint Program API (Week 10) menggunakan JWT Middleware agar request tanpa token atau dengan token tidak valid otomatis ditolak dengan status `401 Unauthorized`.*

```mermaid
flowchart TD
    REQ["REQUEST<br/>GET / POST / PUT / DELETE<br/>/api/programs"] --> MW["JWT MIDDLEWARE<br/>(app/Http/Middleware/JwtMiddleware.php)"]
    MW --> CHK{"TOKEN VALID?"}
    CHK -->|YES| API["API CONTROLLER<br/>ProgramController (/api/programs)"]
    CHK -->|NO - Tanpa Token| E1["401 UNAUTHORIZED<br/>{ message: 'Unauthorized' }"]
    CHK -->|NO - Token Invalid / Expired| E2["401 UNAUTHORIZED<br/>{ message: 'Token invalid' / 'Token expired' }"]
```

- **Implementasi Middleware & Routing:**
  - `app/Http/Middleware/JwtMiddleware.php`: Mengekstrak header `Authorization: Bearer <token>`, memverifikasi tanda tangan & masa berlaku JWT melalui `JwtService`, memastikan pengguna masih eksis di database, lalu mengikat instance `User` ke `Auth::setUser()` dan `$request->user()`.
  - `app/Http/Kernel.php`: Mendaftarkan alias middleware `'jwt.auth' => \App\Http\Middleware\JwtMiddleware::class`.
  - `routes/api.php`: Mengelompokkan `Route::apiResource('programs', ProgramController::class)` dan `GET /api/me` di dalam `Route::middleware('jwt.auth')->group(...)`.
- **Target Proteksi Endpoint:**
  - `GET /api/programs`, `POST /api/programs`, `GET /api/programs/{id}`, `PUT /api/programs/{id}`, `DELETE /api/programs/{id}`, dan `GET /api/me`:
    - **Tanpa token** &rarr; Ditolak (`401 Unauthorized`, `{"status": "error", "message": "Unauthorized"}`).
    - **Token invalid / signature dimodifikasi** &rarr; Ditolak (`401 Unauthorized`, `{"status": "error", "message": "Token invalid"}`).
    - **Token expired** &rarr; Ditolak (`401 Unauthorized`, `{"status": "error", "message": "Token expired"}`).
    - **Token valid (`Authorization: Bearer <token>`)** &rarr; Diterima dan diteruskan ke `ProgramController`.

---

#### 🔹 Task 03 — Test JWT Authentication (Postman / Insomnia & PHPUnit)
*Tujuan: Menguji seluruh alur autentikasi JWT 5 langkah secara menyeluruh baik melalui Postman/Insomnia maupun pengujian otomatis PHPUnit.*

```mermaid
flowchart LR
    S1["01. LOGIN<br/>POST /api/login<br/>(200 OK)"] --> S2["02. COPY TOKEN<br/>Bearer Token<br/>eyJhbGci..."]
    S2 --> S3["03. GET /api/programs<br/>Header: Bearer valid<br/>(200 OK)"]
    S3 --> S4["04. REMOVE TOKEN<br/>Tanpa Authorization<br/>(401 Unauthorized)"]
    S4 --> S5["05. INVALID TOKEN<br/>Bearer invalidtoken<br/>(401 Token invalid)"]
```

- **Koleksi Postman / Insomnia:**
  - File siap impor: `postman/VIP-Bespoke-Travel-Week11-JWT.postman_collection.json`
  - Dilengkapi *test script* otomatis yang menyimpan `access_token` ke variabel koleksi `{{jwt_token}}` saat login berhasil, serta seluruh request positif & negatif (CRUD terproteksi, tanpa token, dan token invalid).
- **Automated Feature Testing (PHPUnit):**
  - `tests/Feature/JwtAuthTest.php` (**11 Passed, 62 Assertions**):
    1. `test_login_with_valid_credentials_returns_jwt_token`
    2. `test_login_with_wrong_password_returns_401`
    3. `test_login_with_unknown_user_returns_401`
    4. `test_login_validation_fails_returns_422`
    5. `test_get_programs_without_token_returns_401_unauthorized`
    6. `test_get_programs_with_invalid_token_returns_401_token_invalid`
    7. `test_get_programs_with_tampered_jwt_signature_returns_401`
    8. `test_get_programs_with_expired_jwt_returns_401`
    9. `test_all_program_endpoints_reject_requests_without_token`
    10. `test_all_program_endpoints_reject_requests_with_invalid_token`
    11. `test_end_to_end_task_03_jwt_authentication_flow`
  - `tests/Feature/ProgramApiTest.php` (**10 Passed, 56 Assertions**): Diperbarui agar seluruh 10 pengujian CRUD REST API login terlebih dahulu ke `POST /api/login` dan mengirimkan header `Authorization: Bearer <token>`.
  - **Total Keseluruhan Test Suite (`php artisan test`):** **29 Passed (137 Assertions)** menggunakan database testing SQLite in-memory (`phpunit.xml`).

#### ✅ Completion Checklist (Week 11 — Bagas Dewantara)
- **Authentication:**
  - [x] Login API dibuat (`POST /api/login`)
  - [x] Credential diverifikasi (email & Bcrypt password)
  - [x] JWT berhasil dibuat (`JwtService` HS256)
  - [x] JWT dikembalikan (`access_token`, `token_type: "bearer"`)
- **JWT:**
  - [x] Token dapat digunakan untuk autentikasi API
  - [x] Bearer token digunakan pada header `Authorization`
  - [x] Token dikirim pada setiap request terproteksi
- **Middleware:**
  - [x] Protected route diterapkan pada `/api/programs` & `/api/me`
  - [x] JWT middleware (`JwtMiddleware` / `jwt.auth`) terdaftar di `Kernel.php`
  - [x] Token valid diterima (`200 OK` / `201 Created`)
  - [x] Token invalid ditolak (`401 Unauthorized` — `Token invalid`)
  - [x] Request tanpa token ditolak (`401 Unauthorized` — `Unauthorized`)
- **API Testing:**
  - [x] Login berhasil diuji (valid, password salah, user tidak ditemukan, validasi 422)
  - [x] Protected API berhasil diuji (`GET`, `POST`, `PUT`, `DELETE` `/api/programs` & `GET /api/me`)
  - [x] No token diuji (`401 Unauthorized`)
  - [x] Invalid token diuji (`401 Token invalid` & expired `401 Token expired`)
  - [x] Response status & struktur JSON diperiksa (29 Passed, 137 Assertions)

---

### 10. Pertemuan 12: File Management Terintegrasi pada Fitur Program (Week 12 oleh Bagas Dewantara)

Pengembangan fitur **File Management terintegrasi** pada modul **Bespoke Programs** (`programs`) dalam satu alur utuh dari Task 01 hingga Task 04 tanpa memecah fitur menjadi contoh terpisah. Seluruh operasi CRUD lama (Web & REST API terproteksi JWT) tetap berjalan bersamaan dengan dukungan unggah, validasi, penyimpanan, pembaruan, penghapusan, dan penayangan file gambar program.

```mermaid
flowchart LR
    F["FORM MULTIPART<br/>input name='image'"] --> V["VALIDASI CONTROLLER<br/>required|image|max:2048"]
    V -->|Valid| ST["PUBLIC STORAGE<br/>store('programs', 'public')"]
    V -->|Invalid| ER["PESAN VALIDASI<br/>Tampil di Form & Alert"]
    ST --> DB[("MYSQL: programs.image<br/>Simpan Path Relatif")]
    DB --> VW["BLADE VIEW & API<br/>asset('storage/' . $program->image)"]
```

#### Task 01 (Database): Add Image Field
*Tujuan: Menambahkan kolom `image` pada tabel `programs` melalui migration Laravel dan mengizinkan penyimpanan path gambar melalui model Eloquent.*

- **File Migration:** `database/migrations/2026_12_01_102008_add_image_to_programs_table.php`
  ```php
  Schema::table('programs', function (Blueprint $table) {
      $table->string('image')->nullable()->after('deskripsi');
  });
  ```
  Method `down()` menghapus kolom `image` dengan `$table->dropColumn('image')` agar rollback tetap bersih.
- **Model `app/Models/Program.php`:**
  - Menambahkan `'image'` ke dalam `protected $fillable` agar path file dapat disimpan melalui mass-assignment.
  - Menambahkan accessor `image_url` (`protected $appends = ['image_url']`) yang mengembalikan `asset('storage/' . $this->image)` ketika path tersedia atau `null` jika belum ada gambar.
- **Public Storage Symlink:**
  - Menjalankan `php artisan storage:link` sehingga `public/storage` terhubung langsung ke `storage/app/public`.

---

#### Task 02 (Upload): Build File Upload
*Tujuan: Membangun formulir upload `multipart/form-data` dengan input bernama `image`, menerima file di controller, menyimpannya ke Laravel storage, dan mereferensikan path-nya di database.*

- **Formulir Upload (`enctype="multipart/form-data"`, `<input type="file" name="image">`):**
  - Halaman tambah program: `resources/views/programs/create.blade.php`
  - Modal tambah cepat pada halaman daftar: `resources/views/programs/index.blade.php`
  - Halaman edit program (opsional mengganti gambar): `resources/views/programs/edit.blade.php`
  - Setiap form dilengkapi pratinjau file instan di sisi klien beserta info nama dan ukuran file dalam KB.
- **Pemrosesan di `app/Http/Controllers/ProgramController.php`:**
  ```php
  $file = $request->file('image');
  $path = $file->store('programs', 'public');

  $program = Program::create([
      'nama' => $validated['nama'],
      'deskripsi' => $validated['deskripsi'],
      'image' => $path,
  ]);
  ```
- **Sinkronisasi Storage pada Update & Delete (CRUD Lama Tetap Berjalan):**
  - Pada `update()`: jika pengguna mengunggah gambar baru, file baru disimpan ke `programs` pada disk `public`, file lama dihapus lewat `Storage::disk('public')->delete($program->image)`, dan kolom `image` diperbarui. Jika input file dikosongkan, gambar lama tetap dipertahankan.
  - Pada `destroy()`: sebelum record dihapus dari database, file gambar yang terhubung ikut dihapus dari disk `public` agar tidak meninggalkan file yatim di storage.

---

#### Task 03 (Validation): Add File Validation
*Tujuan: Menolak request tanpa file, file selain gambar, dan file berukuran lebih dari 2048 KB, lalu menampilkan pesan validasi yang mudah dipahami pengguna.*

- **Aturan Validasi di `ProgramController::store()`:**
  ```php
  $request->validate([
      'nama' => 'required|string|max:100',
      'deskripsi' => 'required|string',
      'image' => 'required|image|max:2048',
  ], [
      'nama.required' => 'Nama program wajib diisi.',
      'nama.max' => 'Nama program maksimal 100 karakter.',
      'deskripsi.required' => 'Deskripsi program wajib diisi.',
      'image.required' => 'Gambar program wajib diunggah.',
      'image.image' => 'File yang diunggah harus berupa gambar (JPG, PNG, WEBP, atau GIF).',
      'image.max' => 'Ukuran file gambar maksimal 2048 KB (2 MB).',
  ]);
  ```
- **Kompatibilitas CRUD & API Lama:**
  - Form Web (`POST /programs`) dan API multipart (`POST /api/programs` dengan `multipart/form-data`) wajib menyertakan file gambar valid (`required|image|max:2048`).
  - Pemanggilan API JSON murni dari Week 10 dan Week 11 (`Content-Type: application/json`) tetap didukung dengan aturan `nullable|image|max:2048`.
  - Halaman Edit (`PUT /programs/{id}`) memakai `nullable|image|max:2048` sehingga pembaruan teks tanpa ganti gambar tetap berjalan normal, namun file bukan gambar atau > 2048 KB tetap ditolak.
- **Penampilan Pesan Error di UI:**
  - Error ditampilkan tepat di bawah field input (`@error('image')`) serta pada kotak ringkasan alert di layout utama (`resources/views/layouts/app.blade.php`). Jika submit dilakukan melalui modal di halaman index dan validasi gagal, modal otomatis terbuka kembali dengan pesan error yang relevan.

---

#### Task 04 (Display): Display Uploaded Image
*Tujuan: Mengambil path dari database dan menampilkan gambar pada halaman program menggunakan URL publik Laravel storage.*

- **Implementasi Rendering Blade:**
  ```blade
  <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->nama }}">
  ```
- **Halaman yang Menampilkan Gambar:**
  - **Daftar Program (`resources/views/programs/index.blade.php`):** Menampilkan thumbnail gambar pada setiap baris tabel (desktop) dan kartu responsif (mobile), disertai path relatif tersimpan. Data lama tanpa gambar menampilkan penanda jujur `Belum ada gambar`.
  - **Detail Program (`resources/views/programs/show.blade.php`):** Menampilkan gambar ukuran penuh (`aspect-video`), deskripsi lengkap, nilai kolom `programs.image`, serta tautan URL publik `asset('storage/' . $program->image)`.
  - **Edit Program (`resources/views/programs/edit.blade.php`):** Menampilkan pratinjau gambar saat ini sebelum pengguna memilih gambar pengganti.

---

#### Pengujian Otomatis (PHPUnit) & Verifikasi End-to-End (Week 12 oleh Bagas Dewantara)
- **File Pengujian Baru:** `tests/Feature/ProgramFileManagementTest.php` (**10 Passed**)
  1. `test_task_01_programs_table_has_nullable_image_column_and_fillable_model`
  2. `test_task_02_web_upload_stores_image_in_public_storage_and_saves_path`
  3. `test_task_03_rejects_request_without_image_file`
  4. `test_task_03_rejects_non_image_file_upload`
  5. `test_task_03_rejects_image_larger_than_2048_kb`
  6. `test_task_04_displays_uploaded_image_on_index_and_detail_pages`
  7. `test_update_without_new_image_preserves_existing_image`
  8. `test_update_with_new_image_replaces_old_file_in_storage`
  9. `test_delete_program_removes_stored_image_file`
  10. `test_api_multipart_upload_with_jwt_stores_and_validates_image`
- **Pembaruan Pengujian CRUD:** `tests/Feature/ProgramCrudTest.php` diperbarui agar `test_can_store_new_program` memverifikasi upload gambar dan keberadaan file di disk `public`.
- **Hasil Keseluruhan Test Suite (`php artisan test`):** **39 Passed (193 Assertions)**.
- **Verifikasi Live HTTP (`http://127.0.0.1:8000`):** Diuji langsung terhadap database MySQL `vip_bespoke` dari `GET /programs/create`, penolakan submit tanpa file, upload gambar nyata (`santorini-caldera-sunset.jpg`), pembacaan file publik `GET /storage/programs/...` (HTTP 200 `image/jpeg`), tampilan di index/detail/edit, hingga penghapusan data beserta file storage (HTTP 404 setelah dihapus).

#### Completion Checklist (Week 12 oleh Bagas Dewantara)
- [x] Migration `image` tersedia (`2026_12_01_102008_add_image_to_programs_table.php`)
- [x] Form menerima input file (`enctype="multipart/form-data"`, `name="image"`)
- [x] File divalidasi (`required|image|max:2048` + pesan error jelas)
- [x] File tersimpan di storage (`storage/app/public/programs`, symlink `public/storage`)
- [x] Path tersimpan di database (`programs.image`)
- [x] Image tampil di halaman (`index.blade.php`, `show.blade.php`, `edit.blade.php`)
- [x] CRUD lama tetap berjalan (Web CRUD, detail, edit, hapus, serta REST API JWT)
- [ ] Commit dan push dilakukan (menunggu eksekusi git commit & push oleh pengembang)

---

## 📂 Struktur Direktori Proyek

```plaintext
VIP-BESPOKE-TRAVEL/
├── app/                      # [Week 9 - 11 Laravel] Inti Logika Aplikasi Laravel
│   ├── Http/
│   │   ├── Controllers/      # Controller Laravel (ProgramController.php, AuthController.php)
│   │   ├── Middleware/       # Middleware Laravel (JwtMiddleware.php [Week 11 - Bagas])
│   │   └── Kernel.php        # Registrasi alias middleware 'jwt.auth'
│   ├── Models/               # Model Eloquent (Program.php, User.php)
│   └── Services/             # [Week 11 - Bagas] JwtService.php & JwtException.php (HS256)
├── bootstrap/                # [Laravel] Inisialisasi framework & cache
├── config/                   # [Laravel] Konfigurasi database, app, session, jwt.php [Week 11]
├── database/                 # [Week 9, 11, & 12 - Laravel] Database Migrations & Seeders
│   ├── migrations/           # File migrasi (create_users_table, create_programs_table, add_image_to_programs_table [Week 12])
│   └── seeders/              # Seeder data (UserSeeder.php [Week 11], ProgramSeeder.php)
├── postman/                  # [Week 11 - Bagas] Koleksi uji Postman/Insomnia JWT Auth
│   └── VIP-Bespoke-Travel-Week11-JWT.postman_collection.json
├── resources/                # [Week 9 & 12 - Laravel] Blade Template Views
│   └── views/
│       ├── layouts/app.blade.php      # Layout dasar, navbar responsif, & flash message
│       └── programs/
│           ├── index.blade.php        # Daftar program + gambar + Modal Quick Add multipart
│           ├── create.blade.php       # Form tambah program + upload gambar & validasi
│           ├── edit.blade.php         # Form edit program + pratinjau & ganti gambar
│           └── show.blade.php         # [Week 12 - Bagas] Halaman detail program & tampilan gambar penuh
├── routes/                   # [Week 9, 10, & 11] Definisi Routing Web & API
│   ├── web.php               # Resource routes CRUD programs & endpoint uji-eloquent
│   └── api.php               # JWT Login (/api/login) & Protected Program API (/api/programs)
├── storage/app/public/       # [Week 12 - Bagas] Lokasi penyimpanan file upload (programs/)
├── tests/                    # [Week 9 - 12] Pengujian Otomatis Feature Tests
│   └── Feature/
│       ├── ProgramCrudTest.php            # Automated testing 6 skenario Web CRUD + upload gambar
│       ├── ProgramApiTest.php             # Automated testing 10 skenario RESTful API (JWT Protected)
│       ├── JwtAuthTest.php                # [Week 11 - Bagas] 11 skenario JWT Login & Middleware Auth
│       └── ProgramFileManagementTest.php  # [Week 12 - Bagas] 10 skenario File Management (Task 01-04)
├── artisan                   # [Laravel] CLI Tool Runner
├── assets/                   # [Assets] Foto & Media Resolusi Tinggi Lokal
│   └── images/               # Koleksi foto koper pesisir, Santorini, Alpen, dan referensi
├── controllers/              # [Week 7 - Zaidaan] Controller Pola Arsitektur MVC PHP
│   └── DashboardController.php # Logika bisnis, filter status, dispatch view
├── models/                   # [Week 7 - Zaidaan] Model Data Layer Pola Arsitektur MVC PHP
│   └── TravelModel.php       # Abstraksi data JSON, query filtering, agregasi statistik
├── views/                    # [Week 7 - Zaidaan] View Presentation Layer Pola Arsitektur MVC PHP
│   └── dashboard-view.php    # UI Patron Dashboard (Sovereign Reserve, Black Gold, Charts)
├── src/                      # [Bagas] Source Code Frontend TypeScript
│   ├── dashboard.ts          # Logika frontend CSR, API fetcher, & DOM rendering
│   └── types.ts              # Definisi interface TypeScript & generic state API
├── public/                   # [Laravel & Bagas] Asset Web Statis & Public Entrypoint
│   ├── index.php             # Laravel Public Entrypoint
│   ├── landing_page.html     # Halaman beranda utama
│   ├── login.html            # Halaman login klien
│   ├── dashboard.html        # Halaman dashboard VIP (CSR via REST API)
│   ├── dashboard.php         # Halaman dashboard VIP (SSR via PHP)
│   └── assets/               # Aset gambar publik
├── index.php                 # [Week 7 - Zaidaan] Front Controller / Entry Point Aplikasi MVC
├── latihan1.php              # [Week 6 - Zaidaan] Landing Page Dinamis & Integrasi VIP Portal
├── latihan1.html             # [Week 6 - Zaidaan] File Desain Landing Page Black Gold Luxury
├── BespokeConcierge.php      # [Week 6 - Zaidaan] Implementasi Class Berorientasi Objek (OOP)
├── script.js                 # [Pertemuan 3 & 4] Script Client-Side DOM Selection & Fetch API
├── server.js                 # [Bagas] Server Express.js (REST API & Static Server)
├── users.json                # [Bagas] Database mock pengguna & hash password Bcrypt
├── dashboard-data.json       # Mock database bersama (mendukung Express API & PHP MVC)
├── composer.json             # Manifest dependensi Composer Laravel 10
└── README.md                 # Dokumentasi komprehensif proyek kolaborasi
```

---

## 🛠️ Panduan Menjalankan Proyek Secara Lokal

### 1. Prasyarat Sistem
- **PHP 8.x** (tersedia via instalasi PHP mandiri atau XAMPP)
- **Node.js** (versi 18 ke atas) & **NPM**

---

### 2. Menjalankan Aplikasi PHP MVC (Week 7) & Landing Page (Week 6) ⭐
Untuk menjalankan aplikasi MVC PHP yang dikembangkan oleh **Zaidaan Diandra**, buka terminal di direktori proyek dan jalankan:

```bash
php -S localhost:8080
```

Buka peramban (browser) dan akses:
- 🏛️ **Dashboard VIP MVC (Week 7):** [http://localhost:8080/index.php](http://localhost:8080/index.php)
  - Coba filter status perjalanan dengan mengklik tombol filter atau menambahkan query parameter, contoh:
    - [http://localhost:8080/index.php?status=Approved](http://localhost:8080/index.php?status=Approved)
    - [http://localhost:8080/index.php?status=In+Review](http://localhost:8080/index.php?status=In+Review)
    - [http://localhost:8080/index.php?status=Planning](http://localhost:8080/index.php?status=Planning)
    - [http://localhost:8080/index.php?status=Confirmed](http://localhost:8080/index.php?status=Confirmed)
- 💎 **Landing Page & Modul OOP (Week 6):** [http://localhost:8080/latihan1.php](http://localhost:8080/latihan1.php)
- 📄 **Dashboard SSR PHP (Bagas):** [http://localhost:8080/public/dashboard.php](http://localhost:8080/public/dashboard.php)

---

### 3. Menjalankan Server Node.js (REST API & Frontend CSR TypeScript)
Untuk menjalankan backend Express.js dan antarmuka Client-Side Rendering yang dikembangkan oleh **Bagas Dewantara**:

1. **Instal dependensi:**
   ```bash
   npm install
   ```
2. **Kompilasi TypeScript:**
   ```bash
   npm run build:ts
   ```
3. **Pastikan file `.env` tersedia:**
   ```env
   PORT=3000
   JWT_SECRET=rahasia-super-aman-vip-bespoke-travel-2026
   JWT_EXPIRES_IN=2h
   ```
4. **Jalankan server Express:**
   ```bash
   npm start
   ```
5. **Akses melalui browser:**
   - **Landing Page Tim:** [http://localhost:3000](http://localhost:3000)
   - **Login Klien:** [http://localhost:3000/login.html](http://localhost:3000/login.html)
   - **Dashboard (CSR via TypeScript):** [http://localhost:3000/dashboard](http://localhost:3000/dashboard)

---

### 4. Menjalankan Aplikasi Laravel, CRUD Program, JWT API, & File Management (Week 9 - 12) ⭐
Untuk menjalankan aplikasi Laravel (CRUD Program Management oleh **Zaidaan Diandra** serta JWT Authentication Week 11 & File Management Week 12 oleh **Bagas Dewantara**):

1. **Pastikan MySQL berjalan (via Laragon / XAMPP) & `.env` terkonfigurasi (lihat `.env.example`):**
   - Database: `vip_bespoke` (port 3306, user `root`, password kosong / default Laragon).
   - Pastikan `APP_KEY` dan `JWT_SECRET` sudah terisi di `.env`.
2. **Jalankan Migration, Seeder, dan Storage Link (untuk akses gambar publik Week 12):**
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```
3. **Jalankan Server Laravel Artisan:**
   ```bash
   php artisan serve
   ```
4. **Akses melalui browser & API Client (Postman / Insomnia):**
   - 🌟 **Bespoke Programs Ledger (CRUD + Gambar Week 12):** [http://localhost:8000/programs](http://localhost:8000/programs) atau [http://localhost:8000](http://localhost:8000)
   - ➕ **Form Tambah Program + Upload Gambar:** [http://localhost:8000/programs/create](http://localhost:8000/programs/create)
   - 🖼️ **Halaman Detail Program & Gambar:** `http://localhost:8000/programs/{id}`
   - 🔐 **JWT Login Endpoint (Week 11 Task 01):** `POST http://localhost:8000/api/login`
   - 📡 **Protected Program API (Week 10, 11, & 12):** [http://localhost:8000/api/programs](http://localhost:8000/api/programs) *(Wajib header `Authorization: Bearer <token>`)*
   - 👤 **Authenticated Profile (Week 11):** `GET http://localhost:8000/api/me` *(Wajib Bearer Token)*
   - 📡 **Endpoint Uji Eloquent JSON:** [http://localhost:8000/uji-eloquent](http://localhost:8000/uji-eloquent)
   - 🏛️ **Dashboard Sovereign Reserve (Week 7 MVC):** [http://localhost:8000/dashboard](http://localhost:8000/dashboard)
   - 💎 **Landing Page VIP (Preserved Week 6):** [http://localhost:8000/landing](http://localhost:8000/landing)
5. **Menjalankan Pengujian Otomatis (Automated Testing PHPUnit):**
   ```bash
   # Pengujian File Management Week 12 (10 tests)
   php artisan test tests/Feature/ProgramFileManagementTest.php

   # Pengujian JWT Login & Protected API Middleware Week 11 (11 tests, 62 assertions)
   php artisan test tests/Feature/JwtAuthTest.php

   # Pengujian RESTful Program API terproteksi JWT (10 tests, 56 assertions)
   php artisan test tests/Feature/ProgramApiTest.php

   # Pengujian Web CRUD + Upload Gambar (6 tests)
   php artisan test tests/Feature/ProgramCrudTest.php

   # Jalankan seluruh test suite (39 tests, 193 assertions)
   php artisan test
   ```

---

## 🔐 Kredensial Pengujian Akun

### 1. Akun Laravel JWT API (`POST /api/login` — Week 11 `UserSeeder`)

| Nama | Email | Kata Sandi | Peran |
| :--- | :--- | :--- | :--- |
| Alexander Dubois | `vip@bespoketravel.com` | `bespoke2026` | Sovereign VIP Client |
| Lucian Von Bern | `concierge@bespoketravel.com` | `concierge2026` | Private Concierge |
| Dragon | `dahlah@contoh.com` | `kucing123` | VIP Client (Sinkron Node.js) |

### 2. Akun Server Node.js Express (`POST /api/auth/login` — Week 5)

| Email | Kata Sandi | Peran |
| :--- | :--- | :--- |
| `dahlah@contoh.com` | `kucing123` | VIP Client |

---

## 📡 Daftar Endpoint REST API

### 1. Laravel RESTful API (`http://localhost:8000` — Week 10 & Week 11)

| Method | Endpoint | Proteksi Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/login` | Publik | Verifikasi kredensial & terbitkan JWT Bearer Token |
| `GET` | `/api/me` | Wajib JWT Bearer Token (`jwt.auth`) | Mengambil profil pengguna yang sedang login |
| `GET` | `/api/programs` | Wajib JWT Bearer Token (`jwt.auth`) | Mengambil seluruh daftar program ekspedisi |
| `POST` | `/api/programs` | Wajib JWT Bearer Token (`jwt.auth`) | Menambahkan program ekspedisi baru |
| `GET` | `/api/programs/{id}` | Wajib JWT Bearer Token (`jwt.auth`) | Mengambil detail program berdasarkan ID |
| `PUT` | `/api/programs/{id}` | Wajib JWT Bearer Token (`jwt.auth`) | Memperbarui data program berdasarkan ID |
| `DELETE` | `/api/programs/{id}` | Wajib JWT Bearer Token (`jwt.auth`) | Menghapus data program berdasarkan ID |

### 2. Express.js REST API (`http://localhost:3000` — Week 5)

| Method | Endpoint | Proteksi Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/auth/login` | Publik | Autentikasi user & penerbitan token JWT |
| `GET` | `/api/dashboard` | Opsional / Bearer Token | Mengambil data lengkap portal dashboard |
| `POST` | `/api/requests` | Publik / Bearer Token | Mengajukan request perjalanan baru |
| `GET` | `/api/profile` | Wajib Bearer Token | Mengambil data profil klien terverifikasi |

---

&copy; 2026 VIP Bespoke Travel Concierge Advisory. Hak Cipta Dilindungi Undang-Undang.
