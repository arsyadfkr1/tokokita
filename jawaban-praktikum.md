# LAPORAN JAWABAN PRAKTIKUM INTEGRATIF
## Pemrograman Web 2 (INF231102)
### Pertemuan 13–15: Blade, Migration & Eloquent ORM (Studi Kasus: TokoKita)

- **Nama Mahasiswa** : Arsyad Fikri Rahman
- **Mata Kuliah**    : Pemrograman Web 2 (INF231102)
- **Program Studi**  : S1 Informatika
- **Fakultas**       : Teknik dan Ilmu Komputer
- **Perguruan Tinggi**: Universitas Teknokrat Indonesia
- **Dosen Pengampu** : Reflan Nuari, S.Kom., M.Kom.

---

## DAFTAR ISI
1. [Sesi 1 (P13) - Blade: Layout, Komponen & Direktif](#sesi-1-p13---blade-layout-komponen--direktif)
2. [Sesi 2 (P14) - Migration, Seeder & Query Builder](#sesi-2-p14---migration-seeder--query-builder)
3. [Sesi 3 (P15) - Eloquent ORM & Relasi Antar Tabel](#sesi-3-p15---eloquent-orm--relasi-antar-tabel)
4. [Daftar Screenshot Praktikum](#daftar-screenshot-praktikum)
5. [Refleksi Praktikum](#refleksi-praktikum)

---

## SESI 1 (P13) - BLADE: LAYOUT, KOMPONEN & DIREKTIF

### 1. Tugas 1: Perbedaan `@yield` dan `@section` dari Sudut Pandang Parent vs Child

| Aspek | `@yield` (Parent View) | `@section` (Child View) |
|---|---|---|
| **Peran / Posisi** | Digunakan pada file layout induk (*parent layout*), misalnya `resources/views/layouts/app.blade.php`. | Digunakan pada view turunan (*child view*), misalnya `resources/views/barang/index.blade.php`. |
| **Fungsi Utama** | Sebagai penanda (*placeholder* / slot kosong) tempat konten spesifik dari halaman anak akan disisipkan atau diinjeksikan. | Sebagai blok konten pembungkus (*content provider*) yang mendefinisikan isi data/HTML yang akan mengisi slot `@yield` di layout induk. |
| **Nilai Default** | Dapat menerima parameter kedua sebagai nilai default apabila child view tidak mendefinisikannya, contoh: `@yield('title', 'TokoKita')`. | Menentukan judul atau konten menggunakan `@section('title', '...')` atau blok `@section('content') ... @endsection`. |
| **Hubungan Alur Kerja** | Layout induk bertindak sebagai kerangka struktural (navbar, container, footer), menentukan *di mana* konten harus muncul. | View anak mewarisi (*inherits*) layout dengan `@extends('layouts.app')` dan memutuskan *apa* isi konten yang ditampilkan di slot tersebut. |

---

### 2. Tugas 3: Keuntungan `@forelse` Dibanding `@foreach` Saat Array Kosong

Pada Blade templating engine, direktif `@forelse` menggabungkan fungsionalitas pengecekan kondisi (`if(!empty)`) dan perulangan (`foreach`) ke dalam satu konstruksi sintaks yang elegan dan bersih.

**Keuntungannya:**
1. **Mencegah Kerumitan Kode (*Clean Code*)**:
   - Jika menggunakan `@foreach`, kita harus membungkusnya secara manual dengan kondisi `@if(count($barangs) > 0)` dan `@else`:
     ```blade
     @if(count($barangs) > 0)
         @foreach($barangs as $b)
             <x-card-barang ... />
         @endforeach
     @else
         <div class="alert alert-warning">Belum ada produk tersedia.</div>
     @endif
     ```
   - Dengan `@forelse`, logika tersebut dipadatkan secara ringkas dan deklaratif:
     ```blade
     @forelse($barangs as $b)
         <x-card-barang ... />
     @empty
         <div class="alert alert-warning">Belum ada produk tersedia.</div>
     @endforelse
     ```
2. **Penanganan Kasus Kosong (*Graceful Fallback*)**: Memastikan pengguna tetap menerima antarmuka informatif (pesan peringatan/peringatan "Belum ada produk tersedia") daripada halaman kosong tanpa pesan atau error perulangan pada array kosong.

---

## SESI 2 (P14) - MIGRATION, SEEDER & QUERY BUILDER

### 1. Tugas 6: Analisis Perancangan Skema Tabel
- **TODO 6a: Kenapa kolom `nama` pada `kategoris` dan `sku` pada `barangs` dibuat `unique()`?**
  - **Kategori (`nama`)**: Agar tidak terjadi redundansi atau duplikasi kategori yang sama (misalnya terdapat dua kategori "Minuman"). Ini menjaga konsistensi pengelompokan produk.
  - **Barang (`sku` - Stock Keeping Unit)**: SKU merupakan kode unik pengenal barang di gudang/toko. Setiap varian barang wajib memiliki SKU yang unik agar pencatatan stok, transaksi kasir, dan penelusuran inventaris tidak tertukar.
- **TODO 6b: Kenapa kolom `deskripsi` pada tabel `kategoris` dibuat `nullable()`?**
  - Karena deskripsi kategori bersifat opsional (keterangan tambahan). Pengguna/admin dapat membuat kategori tanpa harus mengisi penjelasannya terlebih dahulu saat data belum lengkap.
- **Pertanyaan: Apa yang terjadi bila method `down()` tidak ditulis pada migration?**
  - Method `down()` mendefinisikan operasi pembatalan (*rollback*) dari apa yang dibuat di method `up()`.
  - Jika method `down()` dibiarkan kosong atau tidak ditulis, maka saat perintah `php artisan migrate:rollback`, `php artisan migrate:reset`, atau `php artisan migrate:fresh` dijalankan, Laravel tidak akan menghapus atau memodifikasi tabel tersebut. Akibatnya:
    1. Tabel tidak terhapus saat rollback.
    2. Saat mencoba migrasi ulang (`php artisan migrate`), akan terjadi error fatal: `Table 'xxx' already exists`.
    3. Migrasi menjadi ireversibel dan merusak alur continuous integration/development.

---

### 2. Tugas 7: Hasil Eksperimen `migrate:rollback` & `migrate`

1. **Eksekusi Rollback**:
   ```bash
   php artisan migrate:rollback
   ```
   **Output:**
   ```text
   INFO  Rolling back migrations.
   2026_11_06_073123_create_barangs_table .................... DONE
   2026_11_06_073122_create_kategoris_table ................... DONE
   0001_01_01_000002_create_jobs_table ........................ DONE
   0001_01_01_000001_create_cache_table ....................... DONE
   0001_01_01_000000_create_users_table ....................... DONE
   ```
   **Hasil Pengamatan di Database**:
   - Seluruh tabel (`barangs`, `kategoris`, `jobs`, `cache`, `users`) berhasil dihapus secara bersih sesuai urutan keterbalikan dependensi (tabel `barangs` dihapus terlebih dahulu sebelum tabel induknya `kategoris` agar tidak melanggar foreign key constraint).
   - Hanya tersisa tabel `migrations` yang mencatat histori migrasi.

2. **Eksekusi Migrasi Ulang**:
   ```bash
   php artisan migrate
   ```
   **Output:**
   ```text
   INFO  Running migrations.
   0001_01_01_000000_create_users_table ....................... DONE
   0001_01_01_000001_create_cache_table ....................... DONE
   0001_01_01_000002_create_jobs_table ........................ DONE
   2026_11_06_073122_create_kategoris_table ................... DONE
   2026_11_06_073123_create_barangs_table ..................... DONE
   ```
   **Hasil Pengamatan**:
   - Struktur tabel kembali terbentuk secara sempurna dengan seluruh tipe data, primary key, unique index, dan foreign key constraints.

---

### 3. Tugas 8: Perbedaan `php artisan db:seed` dan `php artisan migrate:fresh --seed`

| Aspek | `php artisan db:seed` | `php artisan migrate:fresh --seed` |
|---|---|---|
| **Tindakan terhadap Struktur Database** | **Tidak mengubah struktur tabel**. Hanya menyisipkan (*insert*) data seeder ke dalam tabel-tabel yang sudah ada. | **Menghapus seluruh tabel** (*drop all tables*), menjalankan ulang semua migration dari awal (`up()`), lalu menyisipkan data seeder. |
| **Resiko Data Ganda** | Jika tabel memiliki kolom unik atau seeder dijalankan berulang tanpa method `truncate()` atau `updateOrCreate()`, perintah ini bisa memicu error `Duplicate entry for key`. | Data dijamin bersih dan segar (*fresh*), karena database dikosongkan dan dibuat baru sebelum seeder dieksekusi. |
| **Kasus Penggunaan** | Digunakan saat ingin menambah data dummy atau master data pada tabel yang sudah ada tanpa kehilangan data lainnya. | Digunakan saat pengembangan awal (*development*) untuk mereset seluruh database ke kondisi awal yang bersih. |

---

### 4. Tugas 9: Hasil Pengujian Query Builder via Tinker & Penjelasan Method

#### A. Hasil Eksekusi Query via Tinker:

1. **Query 1: `DB::table('barangs')->get();`**
   - **Hasil Output**: Mengembalikan objek `Illuminate\Support\Collection` berisi **5 baris data produk**:
     - ID 1: Kopi Arabika (SKU: KM-001, Harga: 75000, Stok: 12, Kategori ID: 1)
     - ID 2: Teh Melati (SKU: KM-002, Harga: 25000, Stok: 0, Kategori ID: 1)
     - ID 3: Gula Pasir 1kg (SKU: BP-001, Harga: 18000, Stok: 30, Kategori ID: 3)
     - ID 4: Mie Instan Goreng (SKU: MK-001, Harga: 3500, Stok: 50, Kategori ID: 2)
     - ID 5: Beras Pandan Wangi 5kg (SKU: BP-002, Harga: 72000, Stok: 20, Kategori ID: 3)

2. **Query 2 (TODO 9a): `DB::table('barangs')->where('stok', '>', 0)->get();`**
   - **Hasil Output**: Mengembalikan objek `Illuminate\Support\Collection` berisi **4 baris data** barang yang memiliki stok lebih dari 0.
   - Produk **"Teh Melati"** (stok: 0) otomatis tersaring dan tidak masuk ke dalam hasil.

3. **Query 3: `DB::table('barangs')->where('sku', 'KM-001')->first();`**
   - **Hasil Output**: Mengembalikan **1 objek tunggal** (*stdClass*):
     ```php
     {#6558
       +"id": 1,
       +"nama": "Kopi Arabika",
       +"sku": "KM-001",
       +"harga": 75000,
       +"stok": 12,
       +"kategori_id": 1,
       +"created_at": null,
       +"updated_at": null,
     }
     ```

4. **Query 4 (TODO 9b): `DB::table('barangs')->where('harga', '<', 30000)->count();`**
   - **Hasil Output**: Nilai integer `3`.
   - Menghitung jumlah produk dengan harga di bawah Rp 30.000, yaitu:
     1. Teh Melati (Rp 25.000)
     2. Gula Pasir 1kg (Rp 18.000)
     3. Mie Instan Goreng (Rp 3.500)

5. **Query 5: `DB::table('barangs')->orderBy('harga', 'desc')->limit(3)->get();`**
   - **Hasil Output**: Mengembalikan 3 produk termahal:
     1. Kopi Arabika (Rp 75.000)
     2. Beras Pandan Wangi 5kg (Rp 72.000)
     3. Teh Melati (Rp 25.000)

#### B. Penjelasan Perbedaan `->get()`, `->first()`, dan `->count()`:
- **`->get()`**: Mengeksekusi query `SELECT` dan mengembalikan **kumpulan seluruh baris hasil** dalam bentuk objek `Illuminate\Support\Collection` (bisa berisi 0, 1, atau banyak objek).
- **`->first()`**: Menambahkan klausa `LIMIT 1` pada query SQL, mengeksekusi query, dan hanya mengembalikan **satu baris pertama** sebagai objek model/stdClass tunggal, atau `null` jika tidak ditemukan data.
- **`->count()`**: Mengeksekusi query agregasi SQL `SELECT COUNT(*) ...` dan langsung mengembalikan **nilai integer** yang merepresentasikan jumlah baris yang cocok, tanpa perlu meload seluruh data baris ke memori PHP.

---

## SESI 3 (P15) - ELOQUENT ORM & RELASI ANTAR TABEL

### 1. Tugas 11: Risiko Bila `$fillable` Dikosongkan Semua

Pada Laravel Eloquent, Mass Assignment adalah fitur pengisian banyak kolom model sekaligus (contoh: `Barang::create($request->all())`).

**Risiko apabila `$fillable` dikosongkan:**
1. **Jika `$fillable` kosong dan `$guarded` tidak diatur (default)**: Laravel akan melemparkan exception `MassAssignmentException` ketika ada operasi mass-assignment, sehingga proses penyimpanan formulir/data akan gagal total.
2. **Jika programmer mengatasi error dengan `$guarded = []` (menonaktifkan proteksi tanpa `$fillable`)**:
   - Terjadi kerentanan keamanan kritis berupa **Over-posting / Mass Assignment Vulnerability**.
   - Pengguna jahat (*attacker*) dapat memodifikasi payload HTTP request (misalnya menyisipkan parameter berbahaya seperti `is_admin=1`, `role=superadmin`, atau memanipulasi `stok` dan `harga` secara ilegal).
   - Tanpa proteksi `$fillable`, kolom-kolom sensitif tersebut akan langsung tertulis ke database.
   - Oleh karena itu, mendaftarkan atribut secara eksplisit di `$fillable` (*whitelisting*) adalah best-practice untuk memastikan hanya kolom yang diizinkan yang dapat diisi melalui mass assignment.

---

### 2. Tugas 12: Bagaimana Laravel Mengetahui Kolom Penghubungnya? (Konvensi Foreign Key)

Laravel Eloquent menganut prinsip **Convention over Configuration** (Konvensi di atas Konfigurasi):

1. **Pada Relasi `belongsTo(Kategori::class)` di Model `Barang`**:
   - Secara default, Laravel mengambil nama method relasinya, yaitu `kategori`.
   - Laravel menambahkan akhiran `_id` ke nama method tersebut, sehingga secara otomatis mencari kolom foreign key bernama `kategori_id` pada tabel `barangs`.
   - Kemudian Laravel mencocokkannya dengan primary key dari model yang dituju (`Kategori`), yaitu kolom `id`.

2. **Pada Relasi `hasMany(Barang::class)` di Model `Kategori`**:
   - Laravel menentukan nama model induk dalam huruf kecil (*snake_case*), yaitu `kategori`.
   - Laravel menambahkan akhiran `_id`, sehingga mencari kolom `kategori_id` pada tabel milik model anak (`barangs`).
   - Apabila kolom yang digunakan di database tidak mengikuti konvensi (misalnya bernama `id_kategori`), kita wajib menyatakannya secara eksplisit sebagai parameter kedua: `return $this->belongsTo(Kategori::class, 'id_kategori');`.

---

### 3. Tugas 14: Penjelasan N+1 Problem & Hasil Eksperimen Eager Loading

#### A. Penjelasan N+1 Problem dengan Bahasa Sendiri
N+1 Problem adalah masalah inefisiensi performa database yang terjadi ketika aplikasi mengeksekusi 1 query awal untuk mengambil kumpulan data induk (N baris), kemudian secara tidak sadar mengeksekusi 1 query tambahan secara terpisah untuk setiap baris data induk tersebut hanya untuk mengambil relasi anak/terkait.
- Jika ada 100 produk, sistem akan menjalankan:
  - 1 query untuk mengambil daftar produk: `SELECT * FROM barangs`
  - 100 query terpisah untuk mengambil kategori masing-masing produk: `SELECT * FROM kategoris WHERE id = ?`
  - Total = **1 + 100 = 101 query**. Hal ini membebani server database secara drastis (*database bottleneck*).

#### B. Hasil Eksperimen Berdasarkan Log Query (`storage/logs/laravel.log`)

Melalui konfigurasi `DB::listen` pada `AppServiceProvider::boot()`, diperoleh bukti eksekusi query nyata sebagai berikut:

##### 1. Versi Bermasalah (Lazy Loading / N+1 Problem):
Kode yang diuji:
```php
$barangs = Barang::all();
foreach ($barangs as $b) {
    $dummy = $b->kategori->nama;
}
```
**Catatan Query dari `storage/logs/laravel.log`:**
```text
[DEBUG] select * from `barangs` | bindings: []
[DEBUG] select * from `kategoris` where `kategoris`.`id` = ? limit 1 | bindings: [1]
[DEBUG] select * from `kategoris` where `kategoris`.`id` = ? limit 1 | bindings: [1]
[DEBUG] select * from `kategoris` where `kategoris`.`id` = ? limit 1 | bindings: [3]
[DEBUG] select * from `kategoris` where `kategoris`.`id` = ? limit 1 | bindings: [2]
[DEBUG] select * from `kategoris` where `kategoris`.`id` = ? limit 1 | bindings: [3]
```
- **Jumlah Query**: **6 query** (1 query tabel barangs + 5 query tabel kategoris untuk N = 5 barang).

##### 2. Versi Benar (Eager Loading):
Kode yang diuji:
```php
$barangs = Barang::with('kategori')->get();
foreach ($barangs as $b) {
    $dummy = $b->kategori->nama;
}
```
**Catatan Query dari `storage/logs/laravel.log`:**
```text
[DEBUG] select * from `barangs` | bindings: []
[DEBUG] select * from `kategoris` where `kategoris`.`id` in (1, 2, 3) | bindings: []
```
- **Jumlah Query**: **HANYA 2 query**!
  - Query 1: Mengambil semua barang.
  - Query 2: Mengambil semua kategori yang dibutuhkan sekaligus menggunakan klausa `WHERE IN (1, 2, 3)`.
  - Berapa pun jumlah produk yang ada di database (5, 500, atau 50.000 produk), query yang dijalankan **akan selalu tetap 2 query**.

---

## DAFTAR SCREENSHOT PRAKTIKUM

Semua file screenshot disimpan di dalam direktori `screenshot/`:

| No | File Screenshot | Keterangan | Sesi |
|---|---|---|---|
| 1 | `screenshot-13a.png` | Tampilan halaman yang menggunakan layout induk `layouts/app.blade.php` | Sesi 1 |
| 2 | `screenshot-13b.png` | Tampilan kartu produk (`card-barang`) dengan badge stok dinamis | Sesi 1 |
| 3 | `screenshot-13c.png` | Halaman `/katalog` menampilkan 3 kartu produk dari array dummy via `@forelse` | Sesi 1 |
| 4 | `screenshot-13d.png` | Tampilan komponen alert status bootstrap dengan tombol tutup (*dismissible*) | Sesi 1 |
| 5 | `screenshot-14b.png` | Struktur tabel `barangs` dan `kategoris` di phpMyAdmin database `tokokita_db` | Sesi 2 |
| 6 | `screenshot-14c.png` | Data hasil seeder tampil pada phpMyAdmin | Sesi 2 |
| 7 | `screenshot-15a.png` | Output Tinker yang membuktikan relasi `belongsTo` & `hasMany` berhasil | Sesi 3 |
| 8 | `screenshot-15b.png` | Halaman `/katalog` menampilkan data dinamis dari database lengkap dengan nama kategori | Sesi 3 |

---

## REFLEKSI PRAKTIKUM

1. **Pemahaman Arsitektur MVC & Integrasi Data**:
   - Praktikum Pertemuan 13–15 ini memberikan pemahaman terintegrasi dari hilir ke hulu: merancang antarmuka modular (Blade Components & Layouts), membangun fondasi struktur database yang andal dan version-controlled (Migration & Seeder), hingga menghubungkan dan mengoptimalkan performa data menggunakan Eloquent ORM.
2. **Kemandirian Komponen Blade**:
   - Komponen `<x-card-barang>` dan `<x-alert-status>` membuktikan prinsip *reusability* dan *single responsibility*. Perubahan desain kartu produk di masa depan cukup dilakukan pada satu file komponen saja tanpa perlu mengubah banyak halaman.
3. **Pentingnya Eager Loading**:
   - Eksperimen langsung dengan `DB::listen` membuktikan secara nyata bahaya N+1 Problem pada aplikasi berskala produksi dan bagaimana method `with()` dapat menekan jumlah query secara signifikan.
4. **Kendala yang Dihadapi dan Solusi**:
   - Konfigurasi port default MySQL pada Laragon/XAMPP yang berada di port 3307 disesuaikan dengan benar pada file `.env`.
   - Penerapan `foreignId()->constrained()` mengharuskan urutan migration tabel induk (`kategoris`) dibuat sebelum tabel anak (`barangs`) agar tidak terjadi error foreign key constraint.
