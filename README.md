# web-portofolio-tim

# Team Members :

- muhammad wildan F 2421400061
- najmur ridho 2421400042
- moch. syahreza muslim 2421400105


### Fitur Kontak - Ridho

**Status:** Selesai dikerjakan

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


### Wildan frontend layout, navbar dan footer
### status: selesai

-membuat tampilan kerangka layout mengunakan metode component (components/layout.blade.php)
-membuat component navbar untuk melengkapi layout.blade.php (navbar.blade.php)
-membuat footer untuk melengkapi file layout.blade.php (footer.blade.php)
-membuat file home sebagai file index yang menampung menarik semua component pda layout (home.blade.php)
-merubah route di web.php
-membuat code utility custom, class utility dan base di app.css
-app.js untuk pemanis pada website portofolio
### pengujin manual
membukan php artisan se dan melihat struktur website yang sudah tampil halaman index yang terdpat navbar, section dummy, footer dan mencoba animasi pada mode mobile: hamburger, dan down pd menu mobile 


### wildan frontend hero section 
### status : done
-menambah animation theme
-membuat folder sections dan file hero untuk section hero
-merapikan app.js
-edit link section home menjadi hero pada file navbar & footer
-membuat folder images di public dan mengisi gambar tim di section hero
### pengujian 
-menguji opening animation ketika setalah memuat halaman hero
-uji coba link tag a pada 2 btn di hero 
-uji coba tampilan mobile