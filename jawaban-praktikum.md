# Laporan Praktikum Integratif Pemrograman Web 2
### Pertemuan 13–15: Blade, Migration & Eloquent ORM (Studi Kasus: TokoKita)

- **Nama Mahasiswa** : Arsyad Fikri Rahman
- **Mata Kuliah**    : Pemrograman Web 2 (INF231102)
- **Program Studi**  : S1 Informatika
- **Fakultas**       : Teknik dan Ilmu Komputer
- **Perguruan Tinggi**: Universitas Teknokrat Indonesia
- **Dosen Pengampu** : Reflan Nuari, S.Kom., M.Kom.

---

## Sesi 1 - Blade: Layout, Komponen & Direktif (Pertemuan 13)

### Tugas 1
**Pertanyaan:** Apa perbedaan `@yield` dan `@section` dari sudut pandang *parent* vs *child*?

**Jawaban:**
- **Dari Sudut Pandang Parent Layout (`layouts/app.blade.php`):**
  `@yield` bertindak sebagai *placeholder* atau "slot kosong" yang disiapkan oleh layout induk. Layout induk hanya menentukan struktur umum halaman (seperti navbar dan footer) dan menandai di mana konten spesifik anak nantinya akan diletakkan (misalnya `@yield('content')` atau `@yield('title', 'TokoKita')`).
- **Dari Sudut Pandang Child View (`barang/index.blade.php`):**
  `@section` bertindak sebagai penyedia isi (*content provider*). View anak mewarisi layout induk menggunakan `@extends('layouts.app')`, lalu mendefinisikan blok konten nyata di dalam `@section('content') ... @endsection` untuk mengisi slot `@yield` yang telah disediakan oleh parent.

---

### Tugas 3
**Pertanyaan:** Apa keuntungan menggunakan `@forelse` dibandingkan `@foreach` biasa saat array kosong?

**Jawaban:**
1. **Kode Lebih Ringkas dan Bersih (*Clean Code*):**
   Pada perulangan biasa dengan `@foreach`, jika data array kosong kita harus membungkusnya secara manual menggunakan kondisi `@if(count($data) > 0) ... @else ... @endif`. Dengan `@forelse`, logika perulangan dan penanganan kondisi kosong langsung digabung menjadi satu blok struktur yang rapi (`@forelse ... @empty ... @endforelse`).
2. **Pencegahan Tampilan Kosong (*Graceful Fallback*):**
   Saat data produk belum ada atau bernilai kosong, `@forelse` otomatis mengeksekusi blok `@empty` sehingga antarmuka tetap ramah pengguna (menampilkan notifikasi peringatan seperti *"Belum ada produk tersedia"* bukannya layar kosong putih atau pesan error).

---

## Sesi 2 - Migration, Seeder & Query Builder (Pertemuan 14)

### Tugas 6
**Pertanyaan:**
1. Mengapa kolom `nama` pada `kategoris` dan `sku` pada `barangs` dibuat `unique()`?
2. Mengapa kolom `deskripsi` pada tabel `kategoris` dibuat `nullable()`?
3. Apa yang terjadi bila method `down()` tidak ditulis di dalam file *migration*?

**Jawaban:**
1. **Alasan Kolom `unique()`:**
   - Kolom `nama` pada tabel `kategoris` dibuat `unique()` agar tidak terjadi duplikasi kategori yang sama (misal ada dua kategori bernama "Minuman").
   - Kolom `sku` (Stock Keeping Unit) pada tabel `barangs` wajib `unique()` karena merupakan kode pengenal unik produk di inventaris/gudang untuk mencegah kekeliruan pencatatan data barang, transaksi kasir, dan pergerakan stok.
2. **Alasan Kolom `nullable()`:**
   Kolom `deskripsi` dibuat `nullable()` karena sifat datanya opsional (keterangan tambahan). Hal ini memungkinkan data kategori tetap bisa disimpan meskipun admin belum menginputkan deskripsi penjelasan.
3. **Konsekuensi Bila Method `down()` Tidak Ditulis:**
   Method `down()` berfungsi membalikkan operasi yang dilakukan oleh method `up()`. Jika method `down()` tidak ditulis (kosong), maka saat perintah `php artisan migrate:rollback`, `migrate:reset`, atau `migrate:fresh` dijalankan, tabel tidak akan dihapus. Akibatnya, saat melakukan migrasi ulang akan muncul error fatal `Table already exists`, dan database tidak dapat di-rollback secara otomatis.

---

### Tugas 7
**Pertanyaan:** Bagaimana hasil eksperimen saat menjalankan perintah `php artisan migrate:rollback` lalu `php artisan migrate` kembali?

**Jawaban:**
- **Hasil `php artisan migrate:rollback`:**
  Laravel mengeksekusi method `down()` dari batch migrasi terakhir secara berurutan terbalik:
  1. Tabel `barangs` dihapus terlebih dahulu (`dropIfExists`).
  2. Tabel `kategoris` dihapus setelahnya (urutan ini menjaga integritas relasi foreign key agar tidak melanggar constraint).
  3. Seluruh tabel di database `tokokita_db` terhapus bersih dan hanya menyisakan tabel internal `migrations`.
- **Hasil `php artisan migrate`:**
  Seluruh tabel (`kategoris`, `barangs`, `users`, `cache`, `jobs`) berhasil dibuat ulang secara lengkap beserta seluruh struktur kolom, primary key, indeks unik, dan relasi foreign key tanpa kendala.

---

### Tugas 8
**Pertanyaan:** Apa perbedaan antara `php artisan db:seed` dan `php artisan migrate:fresh --seed`?

**Jawaban:**
- **`php artisan db:seed`:**
  Hanya menjalankan class seeder untuk memasukkan data baru ke dalam tabel yang sudah ada **tanpa menghapus atau mengubah struktur tabel**. Jika dijalankan berulang kali pada tabel dengan kolom unik tanpa proteksi, perintah ini dapat menimbulkan error duplikasi (*Duplicate entry*).
- **`php artisan migrate:fresh --seed`:**
  Akan **menghapus seluruh tabel di database** (*drop all tables*), membuat ulang seluruh skema tabel dari awal dengan menjalankan semua migrasi (`up()`), lalu otomatis mengeksekusi seeder. Perintah ini menjamin database kembali ke kondisi awal yang bersih (*fresh state*) selama masa pengembangan.

---

### Tugas 9
**Pertanyaan:** 
1. Catat output dari kelima kueri Query Builder via Tinker!
2. Jelaskan perbedaan antara method `->get()`, `->first()`, dan `->count()`!

**Jawaban:**
1. **Output Eksekusi Kueri via Tinker:**
   - **Kueri 1: `DB::table('barangs')->get();`**
     Mengembalikan objek `Collection` berisi seluruh **5 baris data produk** (Kopi Arabika, Teh Melati, Gula Pasir 1kg, Mie Instan Goreng, Beras Pandan Wangi 5kg).
   - **Kueri 2 (TODO 9a): `DB::table('barangs')->where('stok', '>', 0)->get();`**
     Mengembalikan **4 baris data produk** yang memiliki stok di atas 0. Produk *Teh Melati* (stok: 0) otomatis tersaring dan tidak ditampilkan.
   - **Kueri 3: `DB::table('barangs')->where('sku', 'KM-001')->first();`**
     Mengembalikan **1 objek tunggal** pertama yang cocok dengan SKU tersebut, yaitu data produk *Kopi Arabika*.
   - **Kueri 4 (TODO 9b): `DB::table('barangs')->where('harga', '<', 30000)->count();`**
     Mengembalikan nilai integer **`3`**, yaitu jumlah produk berharga di bawah Rp 30.000 (*Teh Melati Rp 25.000*, *Gula Pasir Rp 18.000*, dan *Mie Instan Goreng Rp 3.500*).
   - **Kueri 5: `DB::table('barangs')->orderBy('harga', 'desc')->limit(3)->get();`**
     Mengembalikan **3 produk termahal** secara terurut menurun: *Kopi Arabika (Rp 75.000)*, *Beras Pandan Wangi (Rp 72.000)*, dan *Teh Melati (Rp 25.000)*.

2. **Perbedaan `->get()`, `->first()`, dan `->count()`:**
   - **`->get()`**: Menjalankan kueri `SELECT *` dan mengembalikan **seluruh baris hasil** dalam bentuk objek `Collection` (bisa berisi nol, satu, atau banyak data).
   - **`->first()`**: Menjalankan kueri dengan klausa `LIMIT 1` dan hanya mengembalikan **satu baris data pertama** sebagai objek tunggal, atau `null` bila data tidak ditemukan.
   - **`->count()`**: Menjalankan kueri agregasi SQL `SELECT COUNT(*)` di tingkat database dan langsung mengembalikan **angka integer** jumlah baris yang cocok tanpa perlu memuat seluruh baris ke memori PHP.

---

## Sesi 3 - Eloquent ORM & Relasi Antar Tabel (Pertemuan 15)

### Tugas 11
**Pertanyaan:** Apa risiko keamanan bila properti `$fillable` dikosongkan semua pada Model?

**Jawaban:**
1. **Error MassAssignmentException (Jika `$guarded` aktif):**
   Secara default, Laravel akan menolak operasi penyimpanan data massal (seperti `Barang::create($request->all())`) dan memicu exception jika kolom yang ingin diisi tidak terdaftar di `$fillable`.
2. **Celah Keamanan Over-posting (Jika diatasi dengan `$guarded = []`):**
   Jika programmer mengosongkan `$fillable` lalu menyetel `$guarded = []`, fitur proteksi Mass Assignment dinonaktifkan sepenuhnya. Pengguna nakal dapat memodifikasi payload HTTP request untuk menyisipkan nilai kolom sensitif (misalnya `is_admin`, `role`, saldo, atau stok) yang tidak seharusnya dapat diubah langsung oleh pengguna. Oleh sebab itu, mendaftarkan kolom secara eksplisit pada `$fillable` (*whitelisting*) wajib dilakukan.

---

### Tugas 12
**Pertanyaan:** Bagaimana Laravel dapat mengetahui nama kolom foreign key penghubung antara tabel `kategoris` dan `barangs` secara otomatis?

**Jawaban:**
Laravel menggunakan prinsip **Convention over Configuration** (Konvensi di atas Konfigurasi):
1. **Pada `Barang::kategori()` (`belongsTo`):**
   Laravel mengambil nama fungsi relasinya (`kategori`), lalu menambahkan akhiran `_id` sehingga secara default mencari kolom foreign key bernama **`kategori_id`** pada tabel `barangs`. Foreign key ini dicocokkan dengan primary key default model tujuan (`Kategori`), yaitu kolom **`id`**.
2. **Pada `Kategori::barangs()` (`hasMany`):**
   Laravel mengambil nama model induknya dalam bentuk huruf kecil (`kategori`) ditambah akhiran `_id`, lalu mencari kolom foreign key **`kategori_id`** pada tabel anak (`barangs`).

---

### Tugas 14
**Pertanyaan:** Jelaskan apa itu *N+1 Problem* dengan bahasa sendiri, dan berapa perbandingan jumlah kueri hasil eksperimen log (`storage/logs/laravel.log`) antara yang menggunakan `with('kategori')` dibandingkan tanpa `with()`?

**Jawaban:**
- **Penjelasan N+1 Problem:**
  N+1 Problem adalah pemborosan kueri database yang terjadi ketika aplikasi menjalankan 1 kueri utama untuk mengambil daftar data induk (N baris), kemudian secara berulang menjalankan 1 kueri tambahan untuk setiap baris data hanya untuk mengambil data relasinya. Jika ada 100 produk, total kueri yang dieksekusi adalah $1 + 100 = 101$ kueri, yang menyebabkan penurunan performa aplikasi secara drastis (*database bottleneck*).
- **Hasil Perbandingan Eksperimen pada `laravel.log` (5 data barang):**
  1. **Tanpa `with()` (Lazy Loading / N+1 Problem):**
     - Menghasilkan total **6 kueri** ($1 + 5$ kueri):
       - 1 kueri: `select * from barangs`
       - 5 kueri terpisah: `select * from kategoris where id = ? limit 1` (dieksekusi 5 kali untuk masing-masing baris produk).
  2. **Dengan `with('kategori')` (Eager Loading):**
     - Menghasilkan **hanya 2 kueri**:
       - Kueri 1: `select * from barangs`
       - Kueri 2: `select * from kategoris where kategoris.id in (1, 2, 3)`
     - Berapapun jumlah barang yang ada (5, 500, atau 5.000 barang), kueri yang dijalankan **akan selalu tetap 2 kueri**.

---

## Daftar Berkas Screenshot Praktikum

Seluruh tangkapan layar disimpan rapi pada folder **`screenshot/`**:

| No | Berkas Screenshot | Deskripsi Tampilan |
|:---:|---|---|
| 1 | `screenshot-13a.png` | Tampilan penuh halaman `/katalog` yang menggunakan layout induk `layouts/app.blade.php`. |
| 2 | `screenshot-13b.png` | Tampilan kartu produk (`card-barang`) dengan format Rupiah dan badge stok dinamis. |
| 3 | `screenshot-13c.png` | Halaman katalog produk dengan judul, barisan kartu, dan total produk. |
| 4 | `screenshot-13d.png` | Komponen alert pesan status berwarna hijau dengan tombol tutup (X). |
| 5 | `screenshot-14b.png` | Struktur tabel `barangs` dan `kategoris` di phpMyAdmin pada database `tokokita_db`. |
| 6 | `screenshot-14c.png` | Data baris produk hasil seeder pada tab Jelajahi tabel `barangs` di phpMyAdmin. |
| 7 | `screenshot-15a.png` | Output terminal Tinker yang membuktikan relasi `belongsTo` & `hasMany` berjalan sukses. |
| 8 | `screenshot-15b.png` | Tampilan halaman `/katalog` yang menampilkan nama kategori pada tiap kartu produk. |

---

## Refleksi Praktikum

1. **Pemahaman Integrasi Komponen Web:**
   Praktikum ini menyatukan alur kerja nyata aplikasi web mulai dari pembuatan antarmuka modular menggunakan Blade Component & Layout, perancangan skema database terstruktur melalui Migration & Seeder, hingga manajemen pemodelan objek database dengan Eloquent ORM.
2. **Efisiensi Database:**
   Eksperimen N+1 Problem memberikan pembuktian langsung betapa pentingnya teknik *Eager Loading* (`with()`) untuk menjaga performa aplikasi agar tetap ringan dan cepat saat diakses pengguna.
3. **Kendala & Solusi:**
   Penyesuaian konfigurasi port MySQL pada file `.env` (port 3307) serta pembuatan database `tokokita_db` dilakukan di awal agar seluruh proses migrasi dan seeding dapat berjalan dengan lancar tanpa error koneksi.
