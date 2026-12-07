# Buku Tamu Kampus

## Identitas
- **Nama**: Daiva Fauzani Aqil Susilo
- **NIM**: A12.2025.07429
- **Akun Git**: `daivafzn-sketch`
- **Tema**: Buku Tamu

## Tujuan dan Batas Aplikasi
Aplikasi Buku Tamu Kampus menerima tiga input pengguna (`nama`, `email`, dan `pesan`) melalui metode `POST`, memvalidasi data di sisi server menggunakan PHP, lalu menampilkan daftar perbaikan jika gagal atau ringkasan data dengan encoding HTML (`htmlspecialchars`) jika lolos.

**Batas aplikasi:**
- Data hanya ditampilkan sebagai respons dan **tidak disimpan secara permanen** (tanpa database).
- Aplikasi **tidak mengirim email** nyata ke alamat email yang dimasukkan.

## Cara Menjalankan
- **Kebutuhan lingkungan**: XAMPP (Apache), PHP 8.x (teruji pada PHP `8.2.12`), dan ekstensi `mbstring` aktif (terverifikasi melalui `cek-lingkungan.php` dengan hasil `mbstring: tersedia`).
- **Folder proyek**: `C:\xampp\htdocs\minggu 12\buku_tamu`
- **URL lokal**: `http://localhost/minggu%2012/buku_tamu/index.php`
- **Langkah menjalankan**:
  1. Buka XAMPP Control Panel dan jalankan **Apache** (MySQL tidak diperlukan).
  2. Buka `http://localhost/minggu%2012/buku_tamu/index.php` di browser.
  3. Isi kolom Nama, Email, dan Pesan lalu tekan tombol **Kirim**.

## Daftar Berkas
- `index.php` — Halaman form Buku Tamu dengan tiga kendali berlabel (`nama`, `email`, `pesan`), `action="proses.php"`, `method="post"`, serta atribut `required` dan `maxlength`.
- `proses.php` — Penerima kiriman `POST`, pemeriksaan metode (`405` + header `Allow: POST`), pemeriksaan bentuk string (`400`), `trim`, validasi server (`422`), percabangan respons HTML gagal/sukses, dan encoding output dengan `htmlspecialchars`.
- `style.css` — Penataan tampilan form dan halaman respons agar responsif, memiliki indikator fokus keyboard (`:focus-visible`), serta mempertahankan baris baru pada pesan (`.pesan { white-space: pre-wrap; }`).
- `latihan.php` — Berkas percobaan variabel dan percabangan PHP dari Minggu 10.
- `cek-lingkungan.php` — Alat bantu lokal untuk memeriksa versi PHP dan ketersediaan ekstensi `mbstring`.
- `LEMBAR_KERJA.md` — Lembar kerja Minggu 12, tabel catatan hasil pengujian, jawaban checkpoint & refleksi 12.8, serta rencana video demonstrasi.
- `README.md` — Dokumentasi proyek, aturan input, hasil uji aktual, dan catatan perbaikan.

## Aturan Input (Validasi Server Setelah `trim`)
| Kolom | Aturan Penerimaan | Contoh Gagal |
| --- | --- | --- |
| Nama | Wajib diisi; maksimal 80 karakter (`mb_strlen` UTF-8) | Spasi saja (`"   "`); 81 huruf `A` |
| Email | Format valid (`FILTER_VALIDATE_EMAIL`); maksimal 120 karakter | `rani@`; email valid 121 karakter |
| Pesan | Wajib diisi; maksimal 500 karakter (`mb_strlen` UTF-8) | Kosong / spasi saja; 501 huruf `A` |

### Prediksi Tiga Kiriman Awal (12.1)
1. `Rani`, `rani@example.com`, `Halo kampus` -> Prediksi: **0 kesalahan** (sukses, HTTP 200) -> Aktual: **0 kesalahan** (HTTP 200).
2. Nama 3 spasi (`"   "`), email `rani@`, pesan `Halo` -> Prediksi: **2 kesalahan** setelah `trim` (HTTP 422) -> Aktual: **2 kesalahan** (HTTP 422).
3. Nama & email valid, pesan 501 huruf `A` -> Prediksi: **1 kesalahan** panjang pesan (HTTP 422) -> Aktual: **1 kesalahan** (HTTP 422).

## Hasil Uji Aktual (Minggu 12)
Pengujian dijalankan langsung terhadap server lokal Apache (`http://localhost/minggu%2012/buku_tamu/proses.php`, PHP 8.2.12, `mbstring` aktif). Untuk pengujian validasi server, permintaan `POST` dikirim langsung ke `proses.php` (melewati pembatasan browser) dan form `index.php` dipastikan tetap memakai atribut `required` serta `maxlength` tanpa `novalidate`.

| ID Uji | Input / Tindakan | Harapan | Hasil Aktual | Status |
| --- | --- | --- | --- | --- |
| W12-01 | `nama="Rani"`, `email="rani@example.com"`, `pesan="Halo kampus"` | Sukses; tiga nilai tampil sesuai; HTTP 200 | HTTP 200, judul `Data berhasil diterima`, menampilkan `Nama: Rani`, `Email: rani@example.com`, dan pesan `Halo kampus` | L |
| W12-02 | `nama="   "` (3 spasi), email & pesan valid | Nama ditolak; HTTP 422 | HTTP 422, judul `Periksa kembali isian`, muncul 1 pesan: `Nama wajib diisi, maksimal 80 karakter.` | L |
| W12-03 | `email="rani@"`, nama & pesan valid | Email ditolak; HTTP 422 | HTTP 422, judul `Periksa kembali isian`, muncul 1 pesan: `Email belum valid atau terlalu panjang.` | L |
| W12-04a | `pesan=""` (kosong), nama & email valid | Pesan ditolak; HTTP 422 | HTTP 422, judul `Periksa kembali isian`, muncul 1 pesan: `Pesan wajib diisi, maksimal 500 karakter.` | L |
| W12-04b | `pesan="   "` (spasi saja), nama & email valid | Pesan ditolak; HTTP 422 | HTTP 422, judul `Periksa kembali isian`, muncul 1 pesan: `Pesan wajib diisi, maksimal 500 karakter.` | L |
| W12-05a | `nama` 80 huruf `A`, email & pesan valid | 80 karakter lolos; HTTP 200 | HTTP 200, judul `Data berhasil diterima`, seluruh 80 huruf `A` tampil tanpa error | L |
| W12-05b | `nama` 81 huruf `A`, email & pesan valid | 81 karakter ditolak; HTTP 422 | HTTP 422, judul `Periksa kembali isian`, muncul 1 pesan: `Nama wajib diisi, maksimal 80 karakter.` | L |
| W12-06a | `pesan` 500 huruf `A`, nama & email valid | 500 karakter lolos; HTTP 200 | HTTP 200, judul `Data berhasil diterima`, seluruh 500 huruf `A` tampil tanpa error | L |
| W12-06b | `pesan` 501 huruf `A`, nama & email valid | 501 karakter ditolak; HTTP 422 | HTTP 422, judul `Periksa kembali isian`, muncul 1 pesan: `Pesan wajib diisi, maksimal 500 karakter.` | L |
| W12-07a | `email` valid 120 karakter (`60*'a' + '@' + 55*'b' + '.com'`), nama & pesan valid | 120 karakter lolos; HTTP 200 | HTTP 200, judul `Data berhasil diterima`, email 120 karakter lolos tanpa error | L |
| W12-07b | `email` valid 121 karakter (`60*'a' + '@' + 56*'b' + '.com'`), nama & pesan valid | 121 karakter ditolak; HTTP 422 | HTTP 422, judul `Periksa kembali isian`, muncul 1 pesan: `Email belum valid atau terlalu panjang.` | L |
| W12-08 | `pesan="<b>Halo</b>"`, nama & email valid | Tag tampil literal, tidak menjadi tebal; HTTP 200 | HTTP 200, output HTML ter-encode menjadi `&lt;b&gt;Halo&lt;/b&gt;` dan tidak mengandung tag mentah `<b>Halo</b>` | L |
| W12-09 | Permintaan `GET` langsung ke `proses.php` | Metode ditolak; HTTP 405 | HTTP 405, header `Allow: POST`, body `Gunakan form untuk mengirim data.` | L |
| W12-10 | Uji gabungan 12.6: `nama="   "`, `email="rani@"`, `pesan="Halo"` | Dua kesalahan tampil bersamaan; HTTP 422 | HTTP 422, judul `Periksa kembali isian`, muncul 2 item daftar: `Nama wajib diisi, maksimal 80 karakter.` dan `Email belum valid atau terlalu panjang.` | L |
| W12-11 | Uji bentuk data 12.6: kirim `nama[]=Rani` (array), email & pesan valid | Ditolak karena bukan string; HTTP 400 | HTTP 400, body `Semua isian harus berupa teks.` | L |

## Perbaikan
1. **Typo kode status `git400` dan belum adanya header `Allow: POST` pada `proses.php`**
   - **Gejala**: Pada cabang `!is_string($email)` tertulis `http_response_code(git400);` yang dapat memicu error saat menerima input non-string, dan respons `405` belum menyertakan header `Allow: POST`.
   - **Penyebab**: Kesalahan ketik pada argumen fungsi serta struktur pengecekan `is_string` belum digabungkan seperti langkah 11.4.
   - **Perubahan**: Menambahkan `header("Allow: POST");` pada blok `405` dan menggabungkan pengecekan `!is_string($nama) || !is_string($email) || !is_string($pesan)` dengan `http_response_code(400);` dan pesan `"Semua isian harus berupa teks."`.
   - **Uji ulang**: W12-09 menghasilkan HTTP 405 + header `Allow: POST`; W12-11 (`nama[]=Rani`) menghasilkan HTTP 400 + pesan `"Semua isian harus berupa teks."` (Lulus).

2. **Duplikasi blok validasi `$errors` dan HTML selalu menampilkan sukses di `proses.php`**
   - **Gejala**: Blok inisialisasi dan pemeriksaan `$errors` tertulis dua kali berturut-turut, sementara bagian `<main>` belum bercabang sehingga tetap menampilkan `Data berhasil diterima` meskipun ada kesalahan validasi.
   - **Penyebab**: Potongan kode langkah 12.2 tersalin ganda dan blok `<main>` dari langkah 12.3 belum diterapkan.
   - **Perubahan**: Menghapus duplikasi validasi sehingga hanya ada satu rangkaian validasi setelah `trim`, lalu mengganti blok `<main>` dengan cabang `if ($errors):` (daftar perbaikan `<ul>`) dan `else:` (tampilan data sukses dengan `htmlspecialchars`).
   - **Uji ulang**: Seluruh kasus gagal dan batas (W12-02 s.d. W12-07b dan W12-10) menampilkan `Periksa kembali isian` dengan daftar kesalahan yang tepat dan status HTTP 422 tanpa teks sukses (Lulus).

3. **Posisi kolom input pada commit awal `index.php`**
   - **Gejala**: Pada commit awal minggu 9, elemen `<label>`, `<input>`, dan `<textarea>` berada di luar tag `</html>` sementara komentar `<!-- KOLOM FORM DI SINI -->` masih berada di dalam `<form>`.
   - **Penyebab**: Komentar penanda belum diganti langsung di dalam elemen `<form>`.
   - **Perubahan**: Menempatkan seluruh tiga kolom berlabel di dalam `<form action="proses.php" method="post">` dengan atribut `required` serta `maxlength` (`80`, `120`, `500`) dan memastikan tidak ada atribut sementara `novalidate`.
   - **Uji ulang**: Permintaan ke `index.php` melalui localhost menghasilkan HTTP 200 dengan seluruh atribut form utuh (Lulus).

## Daftar Periksa Sebelum Pengumpulan (12.8)
| Pemeriksaan | Status |
| --- | --- |
| `index.php`, `proses.php`, `style.css`, `README.md` tersedia | Sudah |
| Uji normal, gagal, dan batas dicatat dari hasil aktual | Sudah |
| Atribut sementara (`novalidate` / pelepasan `maxlength` / `nama[]`) telah dipulihkan | Sudah |
| Repository serta video dapat diperiksa | Repository sudah tersedia; video menyusul |

## Luaran Akhir
- **Tautan repository**: https://github.com/daivafzn-sketch/buku-tamu
- **Tautan video demonstrasi (maks. 3 menit)**: Belum dibuat (menyusul)
