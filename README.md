# web-portofolio-tim

# Team Members :

- muhammad wildan F 2421400061
- najmur ridho 2421400042
- moch. syahreza muslim 2421400105

---

### Menyiapkan Konten - YAZA

**CONTRIBUTING.md**
berisi panduan & aturan yang dipakai dalam tim selama mengembangkan web porto tim

**public/assets/img**
berisi konten gambar yang dibutuhkan porto seperti foto profil, banner, project, dan kebutuhan lainnya

---

### Fitur Kontak - RIDHO

Fitur yang telah dikembangkan:

- Membuat tampilan formulir kontak.
- Mengimplementasikan route GET dan POST `/kontak`.
- Mengimplementasikan `KontakController`.
- Menambahkan validasi nama, email, dan pesan (minimal 10 karakter).
- Menerapkan perlindungan CSRF menggunakan `@csrf`.
- Menampilkan pesan kesalahan validasi pada setiap input.
- Mempertahankan input sebelumnya menggunakan `old()`.
- Menyimpan pesan pengunjung ke tabel `pesan_kontak`.
- Menambahkan status awal pesan `belum_dibaca`.
- Menampilkan notifikasi ketika pesan berhasil dikirim.
- Mengarahkan kembali pengguna ke bagian `#kontak`.
- tambahan fitur pesan ada fitur limitnya selama 5 jam dan menampilkan notif kalau pesan tidak masuk

**Pengujian manual:**

- Pengiriman pesan valid berhasil disimpan ke database.
- Validasi pesan kurang dari 10 karakter berhasil ditolak.
- Pesan kesalahan dan input sebelumnya berhasil ditampilkan kembali.
- Notifikasi sukses berhasil ditampilkan.
- saat sudah mengirim pesan kedua kalinya itu akan ada notif limit selama 5 jam

---

### Frontend Layout, Navbar dan Footer - Wildan

-membuat tampilan kerangka layout mengunakan metode component (components/layout.blade.php)
-membuat component navbar untuk melengkapi layout.blade.php (navbar.blade.php)
-membuat footer untuk melengkapi file layout.blade.php (footer.blade.php)
-membuat file home sebagai file index yang menampung menarik semua component pda layout (home.blade.php)
-merubah route di web.php
-membuat code utility custom, class utility dan base di app.css
-app.js untuk pemanis pada website portofolio

**Pengujian manual:**
membukan php artisan se dan melihat struktur website yang sudah tampil halaman index yang terdpat navbar, section dummy, footer dan mencoba animasi pada mode mobile: hamburger, dan down pd menu mobile

---

### Frontend Hero Section - Wildan

-menambah animation theme
-membuat folder sections dan file hero untuk section hero
-merapikan app.js
-edit link section home menjadi hero pada file navbar & footer
-membuat folder images di public dan mengisi gambar tim di section hero

**Pengujian manual:**
-menguji opening animation ketika setalah memuat halaman hero
-uji coba link tag a pada 2 btn di hero 
-uji coba tampilan mobile

---

### Frontend Tim Section - Wildan

-membuat file `tim.blade.php` untuk content dari section tim
-merubah code section id tim di `home.blade.php` menjadi blade component untuk section tim
-membuat array assoc untuk card profile anggota tim 
-membuat looping `foreach` untuk menampilkan semua data dari array pada tag php
-mengambil data array menggunakan blade echo statment untuk xss protection

### update branch sebelumnya 
## branch feature/layout-navbar-footer
-memperbaiki scrollspy fitu dengan 3 typo yang membuat fitur tidak jalan
-menambah class pada `navbar.blade.php` untuk fitur ux animation
-menambah atribut data-anim untuk tag yang dii animasikan 
## branch feature/hero-section
-memperbaiki class ux animation pada tag yang di animasikan
-menambah attribute data-anim untuk tag yang di animasikan
-menambah fitur scroll on animation di `app.js`
-menambah animation state controller pada `app.css` supaya animasi bisa di control oleh js

**Pengujian manual:**
-jalankan `php artisan ser` buka web dengan port 8000
-scroll ke section tim dan mencoba hover, animation dan srollspy
-klik link sosmed yang belum di berikan link tujuan tetapi berhasil mambuat halaman baru karena ada value attribute _blank

---

### frontend sections project - wildan
-Membuat file `project.blade.php` untuk section project
-memperbarui file `home.blade.php` untuk menarik component project ke halaman index
-membuat card project di dalam section project dengan kategori project anggota dan project bersama
-membuat fitur filter pada `app.js` yang di gunakan kategori untuk mengelompokkan sesuai kategori project

**Pengujian manual:**
-jalankan php artisan ser 
-membukan halaman `home.blade.php` scroll ke section project
-mencoba fitur filter yang punya 4 kategori
-akses beberapa link yang di tujukan pada setiap card pada section project