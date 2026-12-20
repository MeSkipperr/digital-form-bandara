# 01 — Login dan Logout

> Pintu masuk aplikasi: pengguna masuk dengan username dan kata sandi, lalu diarahkan ke halaman yang sesuai perannya.

## Cerita

**Cerita pengguna:**
- Sebagai **petugas**, saya ingin masuk dengan username dan kata sandi saya, agar semua pengecekan yang saya isi tercatat atas nama saya.
- Sebagai **admin**, saya ingin hanya akun yang masih aktif yang bisa masuk, agar orang yang sudah tidak bertugas tidak lagi bisa mengisi atau melihat data.

**Skenario:** Pukul 06.50, Made tiba di pos pemeriksaan dan membuka aplikasi di HP. Ia mengetik username `MADE-001` dan
kata sandinya. Sistem mengenalinya sebagai petugas dan langsung membuka kamera pemindai QR. Di kantor, admin membuka
alamat yang sama dengan akunnya, lalu langsung sampai ke dasbor. Saat selesai bertugas, Made menekan ikon keluar supaya
HP yang dipakai bergantian tidak menyimpan sesinya.

## Mengapa fitur ini diperlukan

- **Akuntabilitas.** Kolom "Di Cek Oleh" di riwayat diisi dari username yang sedang masuk. Tanpa login, tidak ada bukti siapa yang memeriksa.
- **Dua peran dengan layar berbeda.** Petugas butuh layar HP yang sederhana, admin butuh panel web yang lengkap.
- **Kontrol akun.** Akun yang dinonaktifkan tidak boleh bisa masuk lagi.
- **Pesan galat tidak membocorkan.** Username salah, kata sandi salah, dan akun nonaktif memakai satu pesan yang sama, sehingga orang luar tidak bisa menebak username yang valid.

## Cara kerja

1. Pengguna membuka `/` (halaman login) lalu mengisi **Nama Pengguna** dan **Kata Sandi**.
2. Sistem memvalidasi bahwa kedua isian terisi.
3. Sistem mencari pengguna dengan `id` yang cocok **dan** `aktif = true`.
4. Sistem mencocokkan kata sandi lewat `Pengguna::cocokKataSandi()`.
5. Jika cocok: sesi dibuat, ID sesi diganti (`session()->regenerate()`), lalu pengguna diarahkan:
   - peran `admin` → `admin.dasbor`
   - peran `petugas` → `petugas.scan`
6. Jika tidak cocok: kembali ke login dengan pesan "Nama pengguna salah, kata sandi tidak cocok, atau akun nonaktif." Isian username dipertahankan, kata sandi tidak.
7. **Logout** (`POST /logout`) menutup sesi, mengosongkannya, dan membuat token CSRF baru, lalu kembali ke login.

## Aturan penting

| Aturan | Keterangan |
| --- | --- |
| Hanya akun aktif | Pencarian pengguna memfilter `aktif = true` |
| Kata sandi dengan "pepper" | Dihash dengan HMAC-SHA256 memakai `HASH_PASSWORD_KEY`, lalu bcrypt. Mengubah kunci membuat semua kata sandi lama tidak berlaku |
| Model login | `config/auth.php` memakai model `Pengguna` (tabel `pengguna`, kunci string), bukan model `User` bawaan Laravel |
| Identitas sesi | Sesi menyimpan username, sehingga mengganti username sendiri perlu login ulang otomatis (lihat fitur 02) |

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/Auth/LoginController.php` | Tampil login, proses login, logout |
| `app/Models/Pengguna.php` | Autentikasi, hash dan cocok kata sandi |
| `resources/views/auth/login.blade.php` | Tampilan login (mobile) |
| `routes/web.php` | Rute `/`, `/login`, `/logout` |
| `config/hashing.php`, `config/auth.php` | Kunci kata sandi dan provider pengguna |

## Catatan dan celah

- **Rute admin tidak dilindungi.** Hanya grup `petugas` yang memakai middleware `auth`. Grup `admin/*` tidak punya `auth` maupun pengecekan peran. Kolom `peran` hanya dipakai untuk memilih halaman tujuan setelah login. Petugas, bahkan orang yang belum login, tidak dicegah membuka URL admin.
- **Akun nonaktif saat sesi berjalan.** Status `aktif` hanya diperiksa saat login. Dari kode tidak terlihat pengecekan ulang, sehingga sesi yang sudah berjalan tampaknya tetap berlaku sampai berakhir.
- **Tidak ada pembatasan percobaan login.** Rute login tidak memakai `throttle`.
- **Tidak ada test** untuk login dan logout.
- Judul halaman bertuliskan "Masuk Petugas", padahal admin memakai halaman yang sama.
