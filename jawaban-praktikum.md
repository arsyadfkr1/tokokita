# Laporan Praktikum Pemrograman Web 2
### Pertemuan 17: Validasi Input & Autentikasi (Lanjutan Modul P16)

- **Nama Mahasiswa**  : Arsyad Fikri Rahman
- **NPM**             : 24312143
- **Mata Kuliah**     : Pemrograman Web 2 (INF231102)
- **Program Studi**   : S1 Informatika
- **Fakultas**        : Teknik dan Ilmu Komputer
- **Perguruan Tinggi** : Universitas Teknokrat Indonesia
- **Dosen Pengampu**  : Reflan Nuari, S.Kom., M.Kom.

---

## Ringkasan Praktikum

Pada pertemuan ini, sistem CRUD TokoKita yang dibangun pada modul sebelumnya (Pertemuan 16) ditingkatkan keamanannya dengan menerapkan **dua lapis pengamanan**:
1. **Validasi Input (Server-Side Validation)**:
   - Validasi ketat pada aksi penambahan (`store`) dan pembaruan (`update`) produk menggunakan aturan `required`, tipe data `string`/`integer`, batas karakter `max:100`/`max:30`, batasan nilai minimum `min:0`, aturan keunikan SKU `unique:barangs` (dengan pengecualian record aktif `Rule::unique()->ignore($id)` saat update), serta penegakan integritas relasi foreign key `exists:kategoris,id`.
   - Mengintegrasikan penanganan pesan error ramah pengguna dalam Bahasa Indonesia dan mempertahankan input formulir menggunakan fungsi helper `old()`.
   - Melakukan refaktorisasi arsitektur ke lapisan *Form Request* (`StoreBarangRequest`) untuk pemisahan tanggung jawab kode (*Separation of Concerns*).
2. **Autentikasi Pengguna (Laravel Breeze & Middleware Auth)**:
   - Memasang pustaka autentikasi resmi Laravel Breeze berbasis Blade.
   - Mengunci seluruh rute administrasi kelola produk (`Route::resource('barang', ...)`) di balik `middleware('auth')`.
   - Mempertahankan rute katalog publik (`/katalog`) agar tetap dapat diakses oleh pengunjung umum (*guest*).

---

## Tugas 1 - Validasi di store() (15 Poin)

### Pertanyaan 1
Apa yang dilakukan oleh Laravel secara otomatis ketika pemanggilan metode `$request->validate()` menemukan data yang tidak valid?

### Jawaban 1
Ketika validasi `$request->validate()` gagal:
1. **Penghentian Eksekusi:** Laravel langsung menghentikan aliran kode controller di titik kegagalan validasi tersebut (kode penyimpanan `Barang::create($data)` tidak akan pernah dieksekusi).
2. **Redirect Back:** Laravel otomatis melempar *ValidationException* yang direspons oleh framework dengan melakukan pengalihan kembali (*redirect HTTP 302*) ke halaman form sebelumnya (`/barang/create`).
3. **Flash Error & Old Input ke Session:** Laravel otomatis menyuntikkan seluruh pesan kesalahan ke variabel global `$errors` (berupa `ViewErrorBag`) dan menyimpan sementara data yang sempat diketikkan pengguna ke flash session (`old()`) agar form dapat menampilkan pesan kesalahan dan tidak mengosongkan isian pengguna.

---

### Pertanyaan 2
Mengapa validasi di sisi browser (seperti atribut `required`, `type="number"`, `min="0"` pada tag HTML5) **tidak cukup aman** untuk diandalkan sendirian?

### Jawaban 2
Validasi browser bersifat *client-side* dan berada sepenuhnya dalam kendali pengguna di komputer klien:
1. **Sangat Mudah Dihilangkan/Dimodifikasi:** Pengguna dapat dengan mudah membuka fitur *Inspect Element* (DevTools browser) dan menghapus atribut `required` atau `min="0"` dari elemen HTML sebelum menekan tombol submit.
2. **Bisa Dilewati Tanpa Browser:** Data POST dapat dikirimkan langsung ke server menggunakan peralatan HTTP client seperti cURL, Postman, script Python, atau ekstensi peramban tanpa pernah melewati validasi browser sama sekali.
3. **Prinsip Keamanan Sistem:** Oleh karena itu, validasi di sisi server (*server-side validation*) adalah pertahanan mutlak yang tidak boleh diabaikan, sedangkan validasi HTML hanyalah alat bantu untuk kenyamanan pengalaman pengguna (*User Experience*).

---

## Tugas 2 - Tampilkan Error & old() (15 Poin)

### Pertanyaan
Apa perbedaan mendasar antara pemanggilan `old('nama')` pada formulir penambahan (`create.blade.php`) dan `old('nama', $barang->nama)` pada formulir pengeditan (`edit.blade.php`)?

### Jawaban
- **`old('nama')` (Mode Create):**  
  Fungsi ini hanya memiliki 1 parameter. Pada saat form penambahan pertama kali dibuka, session flash `old` masih kosong, sehingga field akan menampilkan nilai kosong (*null/empty string*). Jika pengguna mengirim data yang tidak valid dan diarahkan kembali, field akan menampilkan data yang sempat diketikkan pengguna sebelum submit gagal.
- **`old('nama', $barang->nama)` (Mode Edit):**  
  Fungsi ini memiliki argumen kedua sebagai *fallback default value*. Ketika halaman edit pertama kali dimuat (belum ada submit gagal), nilai yang diambil dan ditampilkan adalah data asli dari database (`$barang->nama`). Namun jika pengguna mengedit data, melakukan submit, dan terjadi error validasi, maka nilai yang ditampilkan adalah nilai baru yang sedang diedit pengguna (`old('nama')`), bukan kembali ke data database lama. Hal ini mencegah kerja pengguna terhapus saat terjadi kesalahan input.

---

## Tugas 3 - Validasi update() + unique Aman (15 Poin)

### Pertanyaan
Apa fungsi dari metode rantai `->ignore($barang->id)` pada aturan validasi `Rule::unique('barangs')` di dalam method `update()`, dan apa yang akan terjadi bila metode ini tidak disertakan?

### Jawaban
- **Fungsi `->ignore($barang->id)`:**  
  Memberitahu kueri validasi Laravel agar mengecualikan baris data dengan ID produk yang sedang diedit dari pengecekan keunikan kolom `sku` di tabel `barangs`. Kueri SQL yang dihasilkan di balik layar menambahkan klausa:  
  `WHERE sku = ? AND id != ?`.
- **Akibat jika tidak disertakan:**  
  Terjadi masalah klasik validasi edit: jika pengguna hanya ingin mengubah harga atau stok produk tanpa mengubah nilai SKU aslinya, Laravel akan memeriksa seluruh isi tabel `barangs`. Karena SKU tersebut sudah ada di tabel (yaitu milik record produk itu sendiri), aturan `unique:barangs` akan menganggap data tersebut duplikat dan menolak update dengan pesan error *"SKU ini sudah dipakai produk lain"*.

---

## Tugas 4 - Pesan Error Bahasa Indonesia (10 Poin)

### Pertanyaan
Apa fungsi dari argumen ketiga pada pemanggilan metode `$request->validate($rules, $messages, $customAttributes)`?

### Jawaban
Argumen ketiga berfungsi untuk mendefinisikan **alias nama atribut (*Custom Attributes*)**.  
Secara default, Laravel menggunakan nama field teknis database (misalnya `nama`, `sku`, `kategori_id`) di dalam pesan kesalahan bawaan. Dengan argumen ketiga:
```php
[
    'nama' => 'Nama Produk',
    'sku' => 'SKU',
    'kategori_id' => 'Kategori',
]
```
Placeholder `:attribute` pada kalimat pesan error akan otomatis digantikan dengan label yang lebih ramah dan formal (misalnya *"Bidang Kategori wajib dipilih"* alih-alih *"Bidang kategori_id wajib dipilih"*), sehingga tampilan antarmuka menjadi profesional dan mudah dipahami oleh pengguna non-teknis.

---

## Tugas 5 - Form Request StoreBarangRequest (10 Poin)

### Pertanyaan
Apa perbedaan antara pemanggilan `$request->all()` dan `$request->validated()` pada controller setelah validasi berhasil?

### Jawaban
- **`$request->all()`:**  
  Mengambil **seluruh** parameter yang dikirimkan melalui HTTP request tanpa memedulikan apakah atribut tersebut divalidasi atau tidak. Hal ini membuka celah keamanan *Mass Assignment Vulnerability* jika ada pengguna nakal yang menyisipkan input berbahaya (misalnya kolom `is_admin`, `role`, atau kolom manipulasi harga).
- **`$request->validated()`:**  
  HANYA mengembalikan array data dari atribut-atribut yang secara eksplisit telah terdaftar dan lolos dari aturan validasi di dalam metode `rules()`. Parameter luar yang tidak terdaftar akan otomatis disaring dan dibuang, sehingga data yang masuk ke model `Barang::create($data)` dijamin bersih, aman, dan terverifikasi.

---

## Tugas 6 - Pasang Laravel Breeze (15 Poin)

### Pertanyaan
Sebutkan berkas dan folder utama apa saja yang dihasilkan oleh Laravel Breeze saat perintah instalasi dijalankan pada aplikasi Laravel kita!

### Jawaban
Instalasi Laravel Breeze menghasilkan komponen-komponen autentikasi lengkap siap pakai:
1. **Rute Autentikasi (`routes/auth.php`)**:  
   Mendefinisikan endpoint untuk `/login`, `/register`, `/logout`, `/forgot-password`, `/reset-password`, dan `/verify-email`.
2. **Controller Autentikasi (`app/Http/Controllers/Auth/`)**:  
   Berisi controller seperti `AuthenticatedSessionController` (login/logout), `RegisteredUserController` (pendaftaran akun baru), `PasswordResetLinkController`, dan `ProfileController`.
3. **Form Request Autentikasi (`app/Http/Requests/Auth/LoginRequest.php`)**:  
   Menangani validasi login sekaligus pembatasan frekuensi percobaan (*Rate Limiting / Throttling*) untuk mencegah serangan *brute force*.
4. **Tampilan Blade Autentikasi (`resources/views/auth/`)**:  
   Formulir login (`login.blade.php`), pendaftaran (`register.blade.php`), reset password, serta halaman `dashboard.blade.php`.
5. **Layout & Komponen Navigasi (`resources/views/layouts/` & `components/`)**:  
   Membuat layout `guest.blade.php`, `navigation.blade.php`, serta pustaka komponen UI Blade seperti tombol, input field, modal, dan dropdown profil.
6. **Aset Styling**:  
   Mengintegrasikan Tailwind CSS via konfigurasi `tailwind.config.js`, `postcss.config.js`, dan kompilasi Vite.

---

## Tugas 7 - Middleware auth Melindungi Rute (10 Poin)

### Pertanyaan
Pada lapisan manakah middleware `auth` bekerja dalam siklus hidup permintaan (*HTTP Request Lifecycle*) di Laravel?

### Jawaban
Middleware `auth` bekerja pada lapisan **HTTP Kernel Pipeline**, tepatnya **sebelum** permintaan pengguna (*request*) diizinkan masuk dan dieksekusi oleh metode di dalam Controller:
1. Ketika sebuah permintaan masuk (misalnya menuju `GET /barang`), pipeline middleware memeriksa status sesi login pengguna (`Auth::check()`).
2. Jika pengguna sudah terotentikasi, request diloloskan (*proceed*) ke `BarangController@index`.
3. Jika pengguna adalah *guest* (belum login), middleware menghentikan eksekusi secara instan, mencatat URL yang sedang dituju ke dalam memori sesi (`session()->put('url.intended', ...)`), dan langsung mengalihkan pengguna (*HTTP 302 Redirect*) ke rute bernama `login` (`/login`).

---

## Tugas 8 - Uji End-to-End (5 Poin)

### Skenario Pengujian Alur Utuh:
1. **Akses Guest Terproteksi:**  
   Membuka peramban tanpa sesi login dan mengakses `http://127.0.0.1:8000/barang`. Sistem langsung mengalihkan alamat ke `http://127.0.0.1:8000/login`.
2. **Autentikasi Akun:**  
   Melakukan login dengan akun terdaftar di Breeze. Setelah login sukses, sistem secara cerdas mengembalikan pengguna langsung ke halaman kelola barang yang dituju sebelumnya.
3. **Uji Validasi Form Create (Data Tidak Valid):**  
   Mencoba menambahkan produk dengan harga negatif atau mengosongkan nama. Muncul alert merah berisi daftar pesan validasi bahasa Indonesia, dan data yang diinput tetap tertahan berkat helper `old()`.
4. **Uji Simpan Data Valid:**  
   Mengisi formulir dengan data yang valid dan lengkap. Produk berhasil tersimpan ke database dan muncul banner alert hijau sukses di katalog.
5. **Uji Logout & Proteksi Ulang:**  
   Menekan tombol logout, kemudian mencoba kembali membuka `/barang`. Sistem menolak akses dan kembali melempar pengguna ke halaman `/login`.

---

## Tugas 9 - Refleksi Tertulis (5 Poin)

### 1. Perbedaan Validasi Server-Side dan Validasi HTML5, serta Mengapa Keduanya Diperlukan
- **Validasi HTML5 (Client-side):**  
  Berjalan di peramban pengguna. Berfungsi memberikan umpan balik visual secara instan tanpa menunggu proses muat ulang halaman (*instant feedback*). Berguna untuk meningkatkan kenyamanan pengguna (*UX*) dan menghemat penggunaan bandwidth server.
- **Validasi Server-Side (Laravel):**  
  Berjalan di lingkungan server yang aman dan tidak dapat disentuh oleh pengguna. Berfungsi sebagai gerbang pertahanan mutlak yang memeriksa kebenaran integritas data sebelum dieksekusi oleh database.
- **Mengapa keduanya diperlukan?**  
  Keduanya harus dipadukan: Validasi HTML5 menjaga kenyamanan pengguna agar tidak frustrasi menunggu reload, sedangkan validasi server-side menjamin keamanan sistem dari segala bentuk manipulasi data, bypass DevTools, maupun serangan injeksi API dari luar.

### 2. Perbedaan AUTENTIKASI dan OTORISASI Beserta Contohnya di TokoKita
- **Autentikasi (*Authentication - Who are you?*):**  
  Proses pembuktian identitas pengguna, memastikan bahwa pengguna adalah orang yang sah memiliki akun melalui verifikasi kredensial (email & password).  
  *Contoh di TokoKita:* Middleware `auth` yang memeriksa apakah pengunjung sudah login; jika belum, diarahkan ke `/login`.
- **Otorisasi (*Authorization - What can you do?*):**  
  Proses pemeriksaan hak akses atas tindakan atau sumber daya tertentu yang boleh dilakukan oleh pengguna yang telah terotentikasi.  
  *Contoh di TokoKita:* Membatasi bahwa hanya pengguna dengan peran *Admin/Staf Toko* yang boleh menambah, mengedit, atau menghapus produk, sementara pengguna dengan peran *Pelanggan* hanya diizinkan melihat katalog produk dan membeli barang.

### 3. Mengapa Menggunakan Laravel Breeze Lebih Aman Dibandingkan Menulis Sistem Login Sendiri dari Nol?
1. **Standar Keamanan Industri:** Breeze dibangun di atas pondasi otentikasi inti Laravel yang telah diaudit oleh komunitas keamanan dunia, menggunakan hashing password aman (`bcrypt`/`Argon2`), proteksi CSRF otomatis, dan pengelolaan cookie sesi yang terenkripsi.
2. **Perlindungan Terhadap Brute Force:** Breeze secara bawaan telah mengimplementasikan *Rate Limiting / Throttling* pada kelas `LoginRequest`, yang secara otomatis memblokir IP pengguna jika salah memasukkan password berkali-kali dalam jangka waktu tertentu.
3. **Mencegah Kerentanan Umum:** Menulis otentikasi sendiri dari nol rentan terhadap celah *session fixation*, *timing attacks*, kesalahan penanganan token reset password, serta kelalaian dalam validasi input kredensial.

### 4. Bagian Mana dari Aplikasi TokoKita yang Masih Rentan Setelah Modul Ini?
Meskipun halaman kelola barang sudah dilindungi oleh autentikasi, aplikasi **masih belum menerapkan Otorisasi Tingkat Objek / Data (*Row-level Authorization*)**:
- Setiap pengguna yang berhasil mendaftar akun biasa dapat mengakses `/barang` dan memiliki wewenang penuh untuk mengubah (`edit`/`update`) atau bahkan menghapus (`destroy`) seluruh produk di toko, termasuk produk yang diunggah oleh pihak lain.
- **Solusi Lanjutan:** Diperlukan penerapan fitur otorisasi seperti **Laravel Gate** atau **Policy** serta penambahan kolom kepemilikan/peran (misalnya `role: admin/user` atau `user_id` pada tabel `barangs`) agar hanya pemilik barang atau admin yang berhak melakukan operasi modifikasi data.

---

## Daftar Berkas Screenshot Praktikum Pertemuan 17

Seluruh tangkapan layar pengujian disimpan di folder **`screenshot/`**:

| No | Nama Berkas | Keterangan Tampilan Pengujian |
|:---:|---|---|
| 1 | **`screenshot-17a.png`** / `17a.png` | Form create menampilkan kotak alert merah berisi daftar pesan error validasi. |
| 2 | **`screenshot-17b.png`** / `17b.png` | Form create mempertahankan data input lama (`old()`) saat validasi gagal. |
| 3 | **`screenshot-17c.png`** / `17c.png` | Hasil uji coba edit produk: sukses saat SKU tidak diubah vs tertolak saat menggunakan SKU milik produk lain. |
| 4 | **`screenshot-17d.png`** / `17d.png` | Kotak alert validasi menampilkan pesan berbahasa Indonesia ramah pengguna. |
| 5 | **`screenshot-17e.png`** / `17e.png` | Tampilan dashboard setelah pengguna berhasil register atau login akun Breeze. |
| 6 | **`screenshot-17f.png`** / `17f.png` | Tampilan hasil redirect otomatis pengunjung (*guest*) ke URL `/login` saat mengakses rute terproteksi. |
| 7 | **`screenshot-17g.png`** / `17g.png` | Bukti pengujian alur utuh (*End-to-End*) dari guest, login, CRUD terproteksi, hingga logout. |

---

*Laporan diselesaikan secara mandiri dan komprehensif sesuai ketentuan modul perkuliahan Pemrograman Web 2.*
