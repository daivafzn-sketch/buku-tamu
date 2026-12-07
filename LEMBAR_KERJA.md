# Lembar Kerja Praktikum 12 — Buku Tamu Kampus

## 1. Identitas dan Keadaan Awal
- **Nama**: Daiva Fauzani Aqil Susilo
- **NIM**: A12.2025.07429
- **Minggu**: 12 (Validasi, Uji, dan Demonstrasi)
- **Tema**: Buku Tamu
- **URL proyek yang berhasil dibuka**: `http://localhost/minggu%2012/buku_tamu/index.php`
- **Lingkungan terverifikasi (`cek-lingkungan.php`)**: Apache (XAMPP), PHP `8.2.12`, `mbstring: tersedia`

---

## 2. Jejak Satu Perubahan (Format Lampiran Halaman 36)

| Yang dicatat | Isi mahasiswa |
| --- | --- |
| **Berkas dan bagian yang diubah** | `proses.php` — menyisipkan blok validasi `$errors` setelah `$pesan = trim($pesan);` sebelum penutup `?>` pertama (langkah 12.2), serta mengganti seluruh blok `<main>...</main>` dengan percabangan `if ($errors): ... else: ... endif;` (langkah 12.3). |
| **Tujuan perubahan** | Menolak kiriman yang melanggar aturan isi (nama kosong/spasi atau > 80 karakter, email tidak valid atau > 120 karakter, pesan kosong/spasi atau > 500 karakter) di sisi server dengan status HTTP `422` dan menampilkan daftar perbaikan, serta hanya menampilkan respons sukses dengan encoding bila `$errors` kosong. |
| **Prediksi sebelum mencoba** | 1) Kiriman `Rani`, `rani@example.com`, `Halo kampus` menghasilkan 0 error (HTTP `200`, tampil `Data berhasil diterima`).<br>2) Kiriman nama 3 spasi (`"   "`), email `rani@`, pesan `Halo` menghasilkan 2 error setelah `trim` (HTTP `422`, tampil `Periksa kembali isian` dengan 2 item `<li>`).<br>3) Kiriman nama & email valid dengan pesan 501 huruf `A` menghasilkan 1 error panjang pesan (HTTP `422`). |
| **Hasil aktual sesudah mencoba** | 1) `Rani`, `rani@example.com`, `Halo kampus` → HTTP `200`, judul `Data berhasil diterima`, ketiga nilai tampil sesuai.<br>2) Nama `"   "`, email `rani@`, pesan `Halo` → HTTP `422`, judul `Periksa kembali isian`, muncul 2 pesan kesalahan: `Nama wajib diisi, maksimal 80 karakter.` dan `Email belum valid atau terlalu panjang.` tanpa teks sukses.<br>3) Pesan 501 huruf `A` → HTTP `422`, muncul 1 pesan: `Pesan wajib diisi, maksimal 500 karakter.`. |
| **Alasan hasilnya demikian** | Karena `trim()` dijalankan sebelum pemeriksaan kosong sehingga `"   "` berubah menjadi `""` dan memicu `$nama === ""`, `filter_var("rani@", FILTER_VALIDATE_EMAIL)` bernilai `false`, dan `mb_strlen($pesan, "UTF-8")` menghasilkan `501 > 500`. Setiap aturan memakai `if` terpisah sehingga semua kesalahan terkumpul di `$errors`, `http_response_code(422)` ditetapkan sebelum HTML keluar, dan cabang `else` hanya dijalankan ketika `$errors` kosong. |

---

## 3. Satu Kendala dan Perbaikannya (Format Lampiran Halaman 36)

- **Gejala yang terlihat**: Saat memeriksa `proses.php` sebelum penyelesaian tahap 12.3, terdapat tiga masalah: (1) blok validasi `$errors = [] ...` tersalin dua kali berturut-turut, (2) bagian `<main>` masih selalu menampilkan `<h1>Data berhasil diterima</h1>` meski status `422`, dan (3) pada pengecekan tipe email tertulis typo `http_response_code(git400);` serta header `Allow: POST` belum ada pada blok `405`.
- **Dugaan penyebab**: Blok validasi 12.2 sempat ditempel dua kali, blok `<main>` dua cabang dari 12.3 belum menggantikan HTML minggu 11, dan ada salah ketik `git400` di argumen `http_response_code()`.
- **Pemeriksaan yang dilakukan**: Membaca keseluruhan `proses.php` baris per baris, menjalankan `php -l proses.php`, lalu menguji langsung permintaan `GET`, `POST` valid, `POST` gagal, `POST` batas, dan `POST` array `nama[]=Rani` terhadap server Apache lokal.
- **Perubahan perbaikan**:
  1. Menambahkan `header("Allow: POST");` pada blok `405`.
  2. Memperbaiki `git400` menjadi `400` dan menyatukan pemeriksaan `!is_string($nama) || !is_string($email) || !is_string($pesan)` dengan pesan `"Semua isian harus berupa teks."`.
  3. Menghapus blok validasi `$errors` yang ganda dan mengganti `<main>...</main>` menjadi dua cabang `<?php if ($errors): ?> ... <?php else: ?> ... <?php endif; ?>`.
- **Hasil uji ulang**: Seluruh 15 pengujian (W12-01 s.d. W12-11) lulus — permintaan `GET` mengembalikan `405` + `Allow: POST`, array `nama[]=Rani` mengembalikan `400`, seluruh input salah/melebihi batas mengembalikan `422` dengan daftar perbaikan tanpa pesan sukses, dan input valid/batas tepat (`80`, `120`, `500`) mengembalikan `200`.

---

## 4. Catatan Hasil Pengujian Lengkap (Format Lampiran Halaman 37)

| ID uji | Input / tindakan | Harapan | Hasil aktual | Status |
| --- | --- | --- | --- | --- |
| W12-01 | Kirim `nama="Rani"`, `email="rani@example.com"`, `pesan="Halo kampus"` | Sukses; tiga nilai tampil sesuai; HTTP 200 | HTTP 200, tampil `Data berhasil diterima`, `Nama: Rani`, `Email: rani@example.com`, dan pesan `Halo kampus` | L |
| W12-02 | Kirim `nama="   "` (3 spasi); email & pesan valid | Nama ditolak; HTTP 422 | HTTP 422, nama 3 spasi setelah `trim` ditolak, tampil `Periksa kembali isian` dan `Nama wajib diisi, maksimal 80 karakter.` | L |
| W12-03 | Kirim `email="rani@"`; nama & pesan valid | Email ditolak; HTTP 422 | HTTP 422, tampil `Periksa kembali isian` dan `Email belum valid atau terlalu panjang.` | L |
| W12-04a | Kirim `pesan=""` (kosong); nama & email valid | Pesan ditolak; HTTP 422 | HTTP 422, tampil `Periksa kembali isian` dan `Pesan wajib diisi, maksimal 500 karakter.` | L |
| W12-04b | Kirim `pesan="   "` (spasi saja); nama & email valid | Pesan ditolak; HTTP 422 | HTTP 422, pesan spasi saja setelah `trim` ditolak, tampil `Pesan wajib diisi, maksimal 500 karakter.` | L |
| W12-05a | Kirim `nama` 80 huruf `A`; email & pesan valid | 80 karakter lolos panjang; HTTP 200 | HTTP 200, tampil `Data berhasil diterima` dengan 80 huruf `A` tanpa pesan error | L |
| W12-05b | Kirim `nama` 81 huruf `A`; email & pesan valid | 81 karakter ditolak; HTTP 422 | HTTP 422, tampil `Periksa kembali isian` dan `Nama wajib diisi, maksimal 80 karakter.` | L |
| W12-06a | Kirim `pesan` 500 huruf `A`; nama & email valid | 500 karakter lolos panjang; HTTP 200 | HTTP 200, tampil `Data berhasil diterima` dengan 500 huruf `A` tanpa pesan error | L |
| W12-06b | Kirim `pesan` 501 huruf `A`; nama & email valid | 501 karakter ditolak; HTTP 422 | HTTP 422, tampil `Periksa kembali isian` dan `Pesan wajib diisi, maksimal 500 karakter.` | L |
| W12-07a | Kirim `email` valid 120 karakter (`60*'a' + '@' + 55*'b' + '.com'`); nama & pesan valid | 120 karakter lolos panjang; HTTP 200 | HTTP 200, tampil `Data berhasil diterima` dengan email 120 karakter tanpa pesan error | L |
| W12-07b | Kirim `email` valid 121 karakter (`60*'a' + '@' + 56*'b' + '.com'`); nama & pesan valid | 121 karakter ditolak; HTTP 422 | HTTP 422, tampil `Periksa kembali isian` dan `Email belum valid atau terlalu panjang.` | L |
| W12-08 | Kirim `pesan="<b>Halo</b>"`; nama & email valid | Tag tampil literal, tidak menjadi tebal; HTTP 200 | HTTP 200, output HTML ter-encode menjadi `&lt;b&gt;Halo&lt;/b&gt;`, tidak ada tag mentah `<b>Halo</b>` | L |
| W12-09 | Buka `proses.php` langsung lewat `GET` | Metode ditolak; HTTP 405 | HTTP 405, header `Allow: POST`, body `Gunakan form untuk mengirim data.` | L |
| W12-10 | Uji gabungan 12.6: `nama="   "`, `email="rani@"`, `pesan="Halo"` | Dua kesalahan tampil bersama; HTTP 422 | HTTP 422, tampil `Periksa kembali isian` dengan 2 item daftar: error nama dan error email secara bersamaan | L |
| W12-11 | Uji bentuk data opsional 12.6: kirim `nama[]=Rani`, email & pesan valid | Ditolak karena bukan string; HTTP 400 | HTTP 400, body `Semua isian harus berupa teks.` | L |

---

## 5. Pertanyaan Refleksi dan Checkpoint Akhir (12.8 & Halaman 39)

### Refleksi 12.8
- **Tahap yang paling sering keliru**: Bagian pemrosesan validasi dan cabang output di `proses.php` (seperti duplikasi blok validasi, lupa mengganti blok `<main>` menjadi dua cabang, serta typo `git400`) dan penempatan elemen input di dalam `<form>` pada commit awal `index.php`.
- **Bukti bahwa dugaan penyebab benar**: Sebelum perbaikan, kode memiliki dua blok `$errors = []` berturut-turut dan tidak ada `if ($errors):` di `<main>`, sehingga status `422` tetap mencetak `Data berhasil diterima`. Setelah blok ganda dihapus dan percabangan `<main>` dipasang, pengujian W12-02 s.d. W12-10 langsung membedakan respons gagal (`422` + `<ul>`) dari respons sukses (`200`).
- **Penjelasan satu keputusan server dengan nilai input nyata**:
  Saat server menerima kiriman `POST` dengan `nama = "   "`, `email = "rani@"`, dan `pesan = "Halo"`:
  1. `REQUEST_METHOD` adalah `"POST"` sehingga lolos cek `405`, dan ketiganya bertipe `string` sehingga lolos cek `400`.
  2. `trim()` mengubah `$nama` dari `"   "` menjadi `""`, `$email` tetap `"rani@"`, dan `$pesan` tetap `"Halo"`.
  3. Aturan nama mengevaluasi `$nama === ""` → `true`, sehingga `"Nama wajib diisi, maksimal 80 karakter."` masuk ke `$errors`.
  4. Aturan email mengevaluasi `filter_var("rani@", FILTER_VALIDATE_EMAIL) === false` → `true`, sehingga `"Email belum valid atau terlalu panjang."` ikut masuk ke `$errors`.
  5. Aturan pesan mengevaluasi `$pesan === ""` (`false`) dan `mb_strlen("Halo", "UTF-8") > 500` (`4 > 500`, `false`) → lolos.
  6. Karena `$errors` berisi 2 anggota (truthy), `http_response_code(422)` dijalankan sebelum HTML keluar, lalu di `<main>` cabang `if ($errors):` menampilkan `<h1>Periksa kembali isian</h1>` beserta dua item `<li>`, sedangkan cabang `else` (sukses) tidak dijalankan.

### Jawaban Pertanyaan Checkpoint Minggu 12 (Halaman 39)
- **Pertanyaan**: *Mengapa nama kosong masih mendapat sukses?*
- **Jawaban**: Hal itu terjadi jika (1) `trim()` belum dijalankan sebelum pemeriksaan `$nama === ""` sehingga input spasi saja dianggap tidak kosong, atau (2) blok tampilan sukses (`<h1>Data berhasil diterima</h1>`) diletakkan di luar percabangan `if ($errors): ... else: ... endif;`. Daftar `$errors` harus menjadi penentu tunggal apakah halaman menampilkan daftar perbaikan atau tampilan sukses.

---

## 6. Checkpoint dan Daftar Sebelum Pengumpulan (12.8)

- **Demonstrasi**: siap
- **Bagian yang masih perlu dibantu**: (tidak ada — repository GitHub sudah dibuat di https://github.com/daivafzn-sketch/buku-tamu; tinggal perekaman video demonstrasi maks. 3 menit)
- **Catatan dosen**: .......................................................................................

| Pemeriksaan | Status mahasiswa |
| --- | --- |
| `index.php`, `proses.php`, `style.css`, `README.md` tersedia | Sudah |
| Uji normal, gagal, dan batas dicatat | Sudah |
| Atribut sementara telah dipulihkan (`novalidate`, `maxlength`, `name="nama"`) | Sudah |
| Repository serta video dapat diperiksa | Repository sudah tersedia (`https://github.com/daivafzn-sketch/buku-tamu`); video menyusul |

---

## 7. Rencana Video Demonstrasi Maksimal 3 Menit (12.7)

| Durasi usulan | Bagian yang diperlihatkan |
| --- | --- |
| 0:00 – 0:20 (20 detik) | Perkenalan singkat (Daiva Fauzani Aqil Susilo / A12.2025.07429), tujuan Buku Tamu Kampus, dan tampilan `index.php` di `localhost` dengan 3 kolom input (`Nama`, `Email`, `Pesan`). |
| 0:20 – 1:10 (50 detik) | Kiriman normal (`Rani`, `rani@example.com`, `Halo kampus`) → tampil halaman respons `Data berhasil diterima` dengan 3 nilai sesuai, serta uji input `<b>Halo</b>` yang tampil literal. |
| 1:10 – 1:50 (40 detik) | Satu kiriman gagal (misal nama spasi / email `rani@` atau `GET` langsung ke `proses.php`) → tunjukkan pesan perbaikan `Periksa kembali isian` dan status `422` (atau `405`) di tab Network DevTools. |
| 1:50 – 2:30 (40 detik) | Tunjukkan singkat kode di `index.php` (`action`, `method`, `name`) dan `proses.php` (`$_POST`, `trim`, `$errors`, `mb_strlen`, `filter_var`, `htmlspecialchars`). |
| 2:30 – 3:00 (30 detik) | Jelaskan batas sistem (tidak menyimpan permanen ke database & tidak mengirim email), tunjukkan `README.md` & riwayat `git log`, lalu penutup. |
