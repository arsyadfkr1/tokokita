# Laporan Praktikum Pemrograman Web 2
### Pertemuan 18: RESTful API dengan Laravel (API Resource, Sanctum, Postman)

- **Nama Mahasiswa**  : Arsyad Fikri Rahman
- **NPM**             : 24312143
- **Mata Kuliah**     : Pemrograman Web 2 (INF231102)
- **Program Studi**   : S1 Informatika
- **Fakultas**        : Teknik dan Ilmu Komputer
- **Perguruan Tinggi** : Universitas Teknokrat Indonesia
- **Dosen Pengampu**  : Reflan Nuari, S.Kom., M.Kom.

---

## Ringkasan Implementasi

Pada Pertemuan 18, aplikasi **TokoKita** dilengkapi lapisan **RESTful API** menggunakan Laravel Sanctum dan API Resource:
1. **Laravel Sanctum (`laravel/sanctum`)**:
   - Dipasang melalui Composer (`config/sanctum.php` dan migrasi `personal_access_tokens` dijalankan).
   - Trait `Laravel\Sanctum\HasApiTokens` ditambahkan pada `app/Models/User.php`.
   - Routing API (`routes/api.php`) dan JSON exception rendering untuk `/api/*` diaktifkan pada `bootstrap/app.php`.
2. **API Resource (`app/Http/Resources/ProdukResource.php`)**:
   - Menyeragamkan keluaran JSON model `Barang` (`id`, `kategori_id`, `nama`, `sku`, `harga`, `stok`, `kategori`) dan mencegah kebocoran kolom internal/sensitif.
3. **Autentikasi & CRUD Endpoint**:
   - `app/Http/Controllers/Api/AuthController.php`: endpoint `login` (menerbitkan `plainTextToken`) dan `logout` (mencabut token aktif).
   - `app/Http/Controllers/Api/ProdukController.php`: endpoint `index`, `store`, `show`, `update`, dan `destroy` dengan envelope JSON konsisten (`status`, `message`, `data`) serta validasi server-side (termasuk `Rule::unique('barangs', 'sku')->ignore($barang->id)` saat `update`).
4. **Pengujian & Postman Collection**:
   - File Collection Postman v2.1 diekspor di `postman/Tokokita_API.postman_collection.json`.
   - Pengujian otomatis (`tests/Feature/Api/ProdukApiTest.php`) dan uji HTTP langsung ke server lokal berjalan lulus.

---

## Daftar Endpoint & Hasil Pengujian

| No | Method | Endpoint | Auth | Hasil Uji Status Code | Keterangan |
|:---:|---|---|:---:|:---:|---|
| 1 | `POST` | `/api/login` | Publik | `200` / `401` | Validasi kredensial & terbitkan Bearer token |
| 2 | `GET` | `/api/produk` | Publik | `200` | Ambil seluruh daftar produk beserta nama kategori |
| 3 | `GET` | `/api/produk/{id}` | Publik | `200` / `404` | Detail produk berdasarkan ID, atau 404 jika tidak ditemukan |
| 4 | `POST` | `/api/produk` | `auth:sanctum` | `201` / `401` / `422` | Tambah produk baru dengan validasi input lengkap |
| 5 | `PUT` | `/api/produk/{id}` | `auth:sanctum` | `200` / `401` / `404` / `422` | Perbarui produk dengan `unique` ignore ID sendiri |
| 6 | `DELETE` | `/api/produk/{id}` | `auth:sanctum` | `200` / `401` / `404` | Hapus produk berdasarkan ID |
| 7 | `POST` | `/api/logout` | `auth:sanctum` | `200` / `401` | Hapus Personal Access Token yang sedang aktif |

---

## Penjelasan API Resource & Laravel Sanctum

1. **Mengapa memakai `ProdukResource`?**
   - Memisahkan struktur tabel database internal dari kontrak JSON yang dikirim ke client (frontend/mobile).
   - Menjamin tipe data konsisten (misalnya casting `(int)` untuk `harga` dan `stok`) serta memetakan relasi `$this->kategori?->nama` tanpa mengirim objek relasi mentah.
   - Mencegah field sensitif atau metadata internal (`created_at`, `updated_at`, dll.) ikut bocor ke publik bila tidak dibutuhkan.
2. **Bagaimana cara kerja `auth:sanctum`?**
   - Saat user memanggil `POST /api/login` dengan email & password valid, server membuat token pada tabel `personal_access_tokens` dan mengembalikan `plainTextToken` sekali saja ke client.
   - Client menyertakan header `Authorization: Bearer <token>` pada setiap request tulis (`POST`, `PUT`, `DELETE`).
   - Middleware `auth:sanctum` memverifikasi token sebelum controller dijalankan; jika token tidak ada atau tidak valid, request langsung ditolak dengan respons JSON **HTTP 401 Unauthenticated**.

---

## Jawaban Forum Diskusi

**Pertanyaan:**  
*Kapan sebuah API boleh tanpa token? Beri contoh nyata.*

**Jawaban:**  
Sebuah API **boleh tanpa token (bersifat publik)** apabila memenuhi kriteria berikut:
1. **Data bersifat informasi umum (non-sensitif):** Tidak mengandung data pribadi (*PII*), kredensial, informasi finansial, atau rahasia bisnis internal.
2. **Bersifat baca-saja (*Read-Only* / `GET`):** Hanya menampilkan informasi ke publik tanpa mengubah, menambah, atau menghapus data di server.
3. **Diperlukan sebelum pengguna memiliki akun/sesi:** Seperti endpoint login, registrasi, atau cek status sistem agar pengguna baru tetap bisa memulai interaksi dengan aplikasi.
4. **Tetap dijaga dengan pengamanan non-token (seperti Rate Limiting / CORS):** Agar tidak disalahgunakan untuk *scraping* berlebihan atau serangan DDoS meskipun terbuka tanpa autentikasi.

**Contoh Nyata:**
1. **Pada Aplikasi TokoKita:**
   - `GET /api/produk` dan `GET /api/produk/{id}`: Pengunjung toko online harus bisa melihat daftar produk, harga, kategori, dan ketersediaan stok sebelum mendaftar atau login.
   - `POST /api/login`: Harus bisa diakses tanpa token karena justru endpoint inilah yang bertugas menerbitkan token pertama kali.
2. **Pada Layanan Publik Umum:**
   - **API Cuaca & Gempa BMKG (`data.bmkg.go.id`)**: Menyediakan prakiraan cuaca dan informasi gempa terbaru untuk konsumsi publik, aplikasi berita, dan sistem peringatan dini.
   - **API Kurs Mata Uang / Daftar Wilayah Indonesia (`emsifa/api-wilayah-indonesia`)**: Daftar provinsi, kabupaten/kota, dan kecamatan yang dibutuhkan oleh form alamat secara terbuka.
   - **Katalog Produk / Jadwal Kereta & Film Publik**: Menampilkan daftar barang, jadwal keberangkatan, atau jam tayang bioskop kepada calon pembeli sebelum transaksi dilakukan.

*(Sebaliknya, semua endpoint yang membaca data pribadi pengguna atau mengubah state database — seperti `POST /api/produk`, `PUT /api/produk/{id}`, `DELETE /api/produk/{id}`, proses checkout, dan ubah profil — **wajib** dilindungi dengan token autentikasi seperti Laravel Sanctum).*
