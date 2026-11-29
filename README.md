# web-portofolio-tim

# Team Members :

- muhammad wildan F 2421400061
- najmur ridho 2421400042
- moch. syahreza muslim 2421400105

---

### Menyiapkan Konten & Dokumen - YAZA

**CONTRIBUTING.md**
berisi panduan & aturan yang dipakai dalam tim selama mengembangkan web porto tim

---

**public/assets/img**
berisi konten gambar yang dibutuhkan porto seperti foto profil, banner, project, dan kebutuhan lainnya

**public/asset/link.txt**
berisi link media kita bertiga, yaitu ig dan github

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