# Laporan Praktikum Pemrograman Web 2
### Pertemuan 16: CRUD Lengkap Tokokita (Lanjutan Modul P13–P15)

- **Nama Mahasiswa** : Arsyad Fikri Rahman
- **NPM**            : 24312143
- **Mata Kuliah**    : Pemrograman Web 2 (INF231102)
- **Program Studi**  : S1 Informatika
- **Fakultas**       : Teknik dan Ilmu Komputer
- **Perguruan Tinggi**: Universitas Teknokrat Indonesia
- **Dosen Pengampu** : Reflan Nuari, S.Kom., M.Kom.

---

## Tugas 1 - Route::resource (10 Poin)

### Pertanyaan 1
Sebutkan dan catat 7 nama rute yang dihasilkan oleh `Route::resource('barang', BarangController::class)` beserta method HTTP-nya berdasarkan output perintah `php artisan route:list`!

### Jawaban 1
Berdasarkan verifikasi menggunakan perintah `php artisan route:list --path=barang`, dihasilkan 7 rute CRUD standar resource sebagai berikut:

| No | Method HTTP | URI Path | Nama Rute (*Route Name*) | Action Controller | Fungsi |
|:---:|---|---|---|---|---|
| 1 | `GET\|HEAD` | `/barang` | `barang.index` | `BarangController@index` | Menampilkan daftar seluruh produk di katalog |
| 2 | `GET\|HEAD` | `/barang/create` | `barang.create` | `BarangController@create` | Menampilkan formulir tambah produk baru |
| 3 | `POST` | `/barang` | `barang.store` | `BarangController@store` | Menyimpan data produk baru ke database |
| 4 | `GET\|HEAD` | `/barang/{barang}` | `barang.show` | `BarangController@show` | Menampilkan halaman detail satu produk tertentu |
| 5 | `GET\|HEAD` | `/barang/{barang}/edit` | `barang.edit` | `BarangController@edit` | Menampilkan formulir edit produk dengan data lama |
| 6 | `PUT\|PATCH` | `/barang/{barang}` | `barang.update` | `BarangController@update` | Memperbarui data produk yang diubah ke database |
| 7 | `DELETE` | `/barang/{barang}` | `barang.destroy` | `BarangController@destroy` | Menghapus data produk dari database |

---

### Pertanyaan 2
Rute mana saja yang **TIDAK perlu dipakai** karena pada studi kasus Tokokita ini kita tidak membuat halaman detail produk terpisah?

### Jawaban 2
Rute yang tidak perlu dipakai adalah **`barang.show`** dengan URI **`GET|HEAD /barang/{barang}`**.  
**Alasannya:** Seluruh informasi ringkasan produk (nama produk, kategori, harga Rupiah, dan status ketersediaan stok) sudah ditampilkan secara langsung dan lengkap pada kartu katalog di halaman utama (`barang.index`), sehingga aplikasi tidak memerlukan tampilan halaman detail terpisah untuk masing-masing item.

---

## Tugas 2 - BarangController Resource (15 Poin)

### Pertanyaan
Bagaimana struktur implementasi controller resource `BarangController` dan mengapa teknik *Route Model Binding* (`Barang $barang`) digunakan pada method `edit`, `update`, dan `destroy`?

### Jawaban
1. **Implementasi Controller Resource:**
   Controller dibuat menggunakan generator resource `php artisan make:controller BarangController --resource`. Di dalamnya terdapat 7 method terstruktur: `index()` dengan Eager Loading `with('kategori')`, `create()`, `store()`, `show()`, `edit()`, `update()`, dan `destroy()`.
2. **Fungsi Route Model Binding (`Barang $barang`):**
   Dengan mencantumkan *type-hint* model `Barang $barang` pada parameter method, Laravel secara otomatis mencocokkan nilai ID dari segmen URI (misalnya `/barang/1/edit`) dan langsung mengeksekusi `Barang::findOrFail(1)` di balik layar. Jika data ID tidak ditemukan di database, Laravel otomatis mengembalikan respon HTTP 404 Not Found secara aman tanpa perlu kita menulis kueri pengecekan manual.

---

## Tugas 3 - Form Create + @csrf (15 Poin)

### Pertanyaan
Token keamanan apa yang wajib disertakan pada form HTML penambahan produk? Apa yang terjadi dan bagaimana alur pembuktiannya bila direktif `@csrf` tersebut dihilangkan?

### Jawaban
- **Token Keamanan Wajib:**  
  Direktif **`@csrf`** (*Cross-Site Request Forgery*) wajib diletakkan di dalam tag `<form>`. Direktif ini otomatis menghasilkan elemen input tersembunyi: `<input type="hidden" name="_token" value="...">`.
- **Hasil Pembuktian Bila `@csrf` Dihapus:**
  Ketika formulir di-submit via HTTP POST tanpa menyertakan token CSRF, Laravel langsung memblokir permintaan tersebut dan menampilkan respon error **HTTP 419 Page Expired** (atau *CSRF token mismatch*).
- **Alur Penyebab:**
  Laravel memiliki middleware global `ValidateCsrfToken` yang bertugas memvalidasi setiap request ber-method `POST`, `PUT`, `PATCH`, dan `DELETE`. Token yang dikirimkan melalui form harus cocok dengan token rahasia yang tersimpan pada sesi pengguna. Jika token tidak ada atau tidak cocok, Laravel menolak request tersebut untuk mencegah serangan pembajakan form dari situs luar (*Cross-Site Request Forgery*).

---

## Tugas 4 - store(): Simpan Produk (15 Poin)

### Pertanyaan
Apa yang terjadi bila properti `$fillable` pada Model `Barang` tidak mencakup atribut `'sku'`?

### Jawaban
Jika kolom `'sku'` tidak didaftarkan di dalam array properti `$fillable` pada model `app/Models/Barang.php`, maka ketika operasi Mass Assignment `Barang::create($request->all())` dijalankan:
1. **Field Ditolak / Dibuang (*Ignored*):**  
   Laravel akan menyaring dan mengabaikan input `'sku'` dari data yang akan dimasukkan ke database.
2. **Memicu SQL Error:**  
   Karena pada skema migrasi tabel `barangs`, kolom `sku` didefinisikan sebagai kolom wajib (`NOT NULL`) dan `unique()`, maka database MySQL akan menolak query penyimpanan dengan error fatal:  
   `General error: 1364 Field 'sku' doesn't have a default value`.
3. **Pentingnya `$fillable`:**  
   Mendaftarkan seluruh atribut form (`nama`, `sku`, `harga`, `stok`, `kategori_id`) ke dalam `$fillable` adalah proteksi *whitelisting* agar atribut yang diizinkan saja yang dapat diproses secara massal.

---

## Tugas 5 - Dropdown Kategori Dinamis (15 Poin)

### Pertanyaan
Mengapa data opsi dropdown kategori harus diambil di Controller (`Kategori::all()`) lalu dikirim ke View, bukan langsung di-query di dalam file Blade?

### Jawaban
Hal ini didasarkan pada prinsip fundamental arsitektur **MVC (Model-View-Controller)** dan **Separation of Concerns**:
1. **Pemisahan Peran:**  
   - **View (Blade)** hanya bertugas untuk urusan presentasi/tampilan (*UI rendering*). View tidak boleh dibebani logika bisnis atau akses langsung ke database.
   - **Controller** bertindak sebagai pengatur lalu lintas data yang bertugas memanggil Model dan meneruskan data bersih ke View.
2. **Kemudahan Pemeliharaan & Testing:**  
   Jika pemanggilan kueri database ditaruh di dalam Blade, kode menjadi kotor, sulit diuji (*untestable* melalui unit test), dan sulit dioptimasi (misalnya saat ingin menambahkan caching atau sorting kategori).
3. **Pencegahan Kueri Liar:**  
   Menjaga seluruh query database terpusat di Controller memudahkan monitoring performa dan mencegah terjadinya masalah kueri berulang (*inefficient queries*).

---

## Tugas 6 - Edit & Update (15 Poin)

### Pertanyaan
Mengapa direktif `@method('PUT')` diperlukan di dalam formulir edit? Apa yang terjadi bila direktif ini dihapus dan bagaimana alur terjadinya error?

### Jawaban
- **Alasan Penggunaan `@method('PUT')`:**  
  Spesifikasi HTML standar pada browser web hanya mengenali method `GET` dan `POST` pada elemen `<form>`. Browser tidak dapat mengirimkan form menggunakan method `PUT`, `PATCH`, atau `DELETE` secara murni. Laravel menyediakan fitur **HTTP Method Spoofing** lewat `@method('PUT')` yang menghasilkan `<input type="hidden" name="_method" value="PUT">`.
- **Alur Terjadinya Error Bila `@method('PUT')` Dihapus:**
  1. Form akan mengirimkan request HTTP dengan method asli tag `<form>`, yaitu `POST` menuju URL `/barang/{id}`.
  2. Router Laravel mencari kecocokan rute untuk `POST /barang/{id}`.
  3. Berdasarkan tabel `Route::resource`, rute yang terdaftar untuk URL `/barang/{id}` adalah `GET` (show), `PUT|PATCH` (update), dan `DELETE` (destroy). Tidak ada rute `POST` untuk URL tersebut.
  4. Akibatnya, Laravel melempar exception **HTTP 405 Method Not Allowed** (*The POST method is not supported for route barang/{id}. Supported methods: GET, HEAD, PUT, PATCH, DELETE*).

---

## Tugas 7 - Delete + Konfirmasi (10 Poin)

### Pertanyaan
Mengapa operasi penghapusan data produk menggunakan tautan link `GET` biasa (misalnya `<a href="/barang/delete/1">`) sangat berbahaya?

### Jawaban
Menggunakan method `GET` untuk menghapus data sangat berbahaya karena tiga alasan keamanan kritis:
1. **Bahaya Web Crawler & Search Engine Bot:**  
   Mesin perayap web (*Googlebot*, *Bingbot*, browser link-prefetching, atau akselerator browser) bekerja dengan menelusuri dan membuka semua link `<a href="...">` di halaman web secara otomatis di latar belakang. Jika aksi hapus ditaruh di link `GET`, bot perayap akan otomatis menghapus seluruh data produk di database tanpa disadari.
2. **Kerentanan Serangan CSRF Instan:**  
   Link `GET` tidak dilindungi oleh token CSRF. Peretas dapat menyisipkan tag gambar jahat di situs lain atau forum: `<img src="http://tokokita.com/barang/delete/1">`. Begitu admin yang sedang login membuka situs tersebut, produk ID 1 akan terhapus otomatis.
3. **Pelanggaran Standar Arsitektur HTTP/REST:**  
   Method `GET` harus bersifat *Safe* dan *Idempotent* (hanya untuk membaca data tanpa mengubah state database). Setiap aksi destruktif (mengubah/menghapus data) wajib menggunakan method `POST`/`DELETE` yang diproteksi token keamanan `@csrf`.

---

## Tugas 8 - Refleksi Tertulis (5 Poin)

### 1. Gambar Alur Lengkap Satu Operasi CRUD (Simpan Produk Baru)
Berikut adalah alur lengkap proses penambahan produk dari klik tombol submit hingga pesan alert sukses tampil:

```text
[ Pengguna ]
     │  1. Mengisi form & klik tombol "Simpan Produk"
     ▼
[ Browser ]
     │  2. Mengirim HTTP POST /barang + Payload Data + _token CSRF
     ▼
[ Web Server & Middleware (Laravel) ]
     │  3. Middleware VerifyCsrfToken memverifikasi kecocokan token @csrf
     ▼
[ Router (routes/web.php) ]
     │  4. Memetakan request POST /barang ke BarangController@store
     ▼
[ BarangController@store ]
     │  5. Mengambil data via $request->all()
     │  6. Memanggil Barang::create($data) (Mass Assignment lewat $fillable)
     ▼
[ MySQL Database ]
     │  7. Menjalankan query INSERT INTO `barangs` (...) VALUES (...)
     ▼
[ BarangController@store ]
     │  8. Mengirim respon HTTP Redirect ke route('barang.index')
     │     membawa session flash message: with('sukses', 'Produk berhasil ditambahkan!')
     ▼
[ Browser ]
     │  9. Melakukan redirect otomatis (GET /barang)
     ▼
[ BarangController@index ]
     │  10. Mengambil data terbaru dengan Barang::with('kategori')->get()
     │  11. Me-render view resources/views/barang/index.blade.php
     ▼
[ Blade View (index.blade.php) ]
     │  12. Mengecek @if(session('sukses'))
     │  13. Menampilkan komponen <x-alert-status> berwarna hijau
     │  14. Menampilkan produk baru di daftar katalog
     ▼
[ Pengguna Menerima Tampilan Akhir ]
```

---

### 2. Fungsi `@csrf`, `@method('PUT')`, dan `@method('DELETE')` di Form HTML
- **`@csrf`**:  
  Berfungsi menyisipkan token acak berbasis sesi pengguna ke dalam form untuk melindungi server dari serangan *Cross-Site Request Forgery*. Wajib digunakan pada semua form yang mengirim data ke server.
- **`@method('PUT')`**:  
  Berfungsi melakukan *method spoofing* agar form HTML dapat mengirimkan aksi pembaruan data (*update*) sesuai standar RESTful API, karena form HTML asli hanya mendukung method GET dan POST.
- **`@method('DELETE')`**:  
  Berfungsi melakukan *method spoofing* untuk aksi penghapusan data (*destroy*) yang aman melalui method DELETE dan tetap terlindungi token `@csrf`.

---

### 3. Titik Penggunaan Relasi Eloquent (P15) dalam CRUD Ini
Relasi Eloquent digunakan minimal pada tiga titik penting:
1. **Di `BarangController::index()`**:  
   Menggunakan *Eager Loading* relasi `kategori`:
   ```php
   $barangs = Barang::with('kategori')->get();
   ```
2. **Di `resources/views/barang/index.blade.php`**:  
   Mengakses nama kategori dari objek barang yang berelasi:
   ```blade
   :kategori="$b->kategori->nama"
   ```
3. **Di `resources/views/barang/edit.blade.php`**:  
   Mencocokkan foreign key relasi untuk menentukan opsi kategori yang terpilih secara otomatis:
   ```blade
   {{ $k->id == $barang->kategori_id ? 'selected' : '' }}
   ```

---

### 4. Kendala Terbesar dan Solusi Penyelesaiannya
- **Kendala:**  
  Menyesuaikan komponen kartu produk (`<x-card-barang>`) dari modul sebelumnya agar dapat menampung tombol aksi baru (*Edit* dan *Hapus*) tanpa merusak struktur tata letak dan desain komponen reusable yang sudah dibuat di Pertemuan 13.
- **Solusi:**  
  Menambahkan variabel slot bawaan Blade (`{{ $slot }}`) dan flexbox styling pada `components/card-barang.blade.php`. Dengan demikian, tombol Edit dan form Hapus dapat diinjeksikan secara fleksibel langsung dari view `barang/index.blade.php` dengan tetap menjaga kerapian komponen.

---

## Daftar Berkas Screenshot Praktikum Pertemuan 16

Seluruh screenshot disimpan rapi di dalam folder **`screenshot/`**:

| No | Nama Berkas | Keterangan Tampilan |
|:---:|---|---|
| 1 | **`screenshot-16a.png`** | Tampilan form tambah produk baru yang diakses melalui URL `/barang/create`. |
| 2 | **`screenshot-16b.png`** | Halaman daftar katalog produk yang menampilkan alert sukses hijau dan data produk baru. |
| 3 | **`screenshot-16c.png`** | Tampilan form tambah produk dengan dropdown kategori yang terbuka menampilkan pilihan kategori dinamis dari database. |
| 4 | **`screenshot-16d.png`** | Tampilan form edit produk dengan seluruh field terisi data lama produk dan opsi kategori yang sesuai. |
| 5 | **`screenshot-16e.png`** | Tampilan halaman daftar katalog produk lengkap dengan tombol Edit dan tombol Hapus bertombol konfirmasi. |