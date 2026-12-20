# 03 — Scan QR Alat

> Petugas mengarahkan kamera HP ke label QR di alat, dan sistem langsung membuka form pengecekan alat yang benar.

## Cerita

**Cerita pengguna:** Sebagai **petugas**, saya ingin memindai QR yang tertempel di alat, agar saya langsung sampai ke
form alat itu tanpa mencari di daftar dan tanpa salah memilih alat.

**Skenario:** Made berdiri di depan mesin X-Ray `XRAY-001` di Terminal A. Setelah login, kamera belakang HP menyala
otomatis. Ia mengarahkan kamera ke stiker QR di badan mesin. Dalam sekejap layar berganti menjadi "Membuka XRAY-001...",
lalu halaman pengecekan terbuka. Ia tidak perlu mengetik ID atau mencari satu mesin di antara puluhan unit.

## Mengapa fitur ini diperlukan

- **Cepat.** Ada 100 alat dalam data contoh. Mencari satu per satu di daftar akan memperlambat pemeriksaan yang dilakukan setiap hari.
- **Mengurangi salah alat.** ID alat dibaca mesin dari label, bukan diketik atau dipilih manual, jadi checklist tidak tercatat ke alat yang keliru.
- **Petugas harus berada di dekat alat.** Label fisik harus dipindai di depan alat. Ini bukti yang lemah karena QR bisa difoto, tetapi tetap lebih baik daripada mengisi dari mana saja.
- **Label murah dan mudah dibuat.** Cukup stiker QR yang dicetak admin (lihat fitur 07).

## Cara kerja

1. Halaman `petugas/scan` menyalakan kamera belakang (`facingMode: environment`) dengan pustaka `html5-qrcode`, 15 frame per detik, kotak bidik 190 px.
2. Saat QR terbaca, skrip mengambil ID alat. Jika isi QR berupa URL, bagian terakhir path dipakai sebagai ID. Jika berupa teks ID, dipakai apa adanya.
3. Kamera dimatikan dan browser membuka `/petugas/cek/{kode_alat}`.
4. Server memeriksa:
   - Alat tidak ditemukan → kembali ke halaman scan dengan pesan "Alat dengan ID '…' tidak ditemukan di sistem."
   - Alat belum punya form terpasang → kembali ke scan dengan pesan "belum memiliki template form pengecekan."
   - Alat **X-Ray** → buka halaman **Pilih Bagian** (fitur 04).
   - Alat lain (ETD, HHMD, WTMD) → langsung buka **form pertama** alat itu (fitur 05).
5. Pesan sukses dan galat tampil di bagian atas halaman scan, di bawah nama petugas yang sedang masuk.

## Aturan penting

- Hanya pengguna yang sudah login yang bisa membuka rute `petugas/*` (middleware `auth`).
- Hanya form dengan template yang masih ada yang dihitung (`Alat::formAlat()` memfilter `id_template_form` yang tidak kosong).
- Deteksi X-Ray memakai nama kategori yang mengandung "X-RAY" atau "XRAY", atau ID alat yang diawali `XRAY`.

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/PetugasController.php` | `scan()` dan `cekAlat()` |
| `resources/views/petugas/scan.blade.php` | Tampilan dan skrip pemindai |
| `resources/views/petugas/pilih-bagian.blade.php` | Tujuan untuk alat X-Ray |
| `routes/web.php` | `petugas.scan`, `petugas.cek` |

## Catatan dan celah

- **Input ID manual tidak muncul.** Pesan "kamera tidak aktif" menyuruh petugas "ketik ID manual di bawah", dan fungsi `manualCek()` ada, tetapi elemen `inputKodeManual` tidak ada di HTML. Jika kamera gagal, petugas tidak punya jalan keluar.
- **Kamera butuh HTTPS atau localhost.** Di HP, akses lewat `http://` biasa biasanya ditolak browser.
- **Bergantung pada internet.** Tailwind, Font Awesome, dan `html5-qrcode` dimuat dari CDN. Tanpa koneksi, halaman scan tidak berfungsi dengan baik.
- **Alat non-X-Ray dengan lebih dari satu form:** hanya form pertama yang dibuka, dan sisanya tidak bisa dijangkau petugas.
- **Tidak ada test** untuk alur scan dan `cekAlat`.
