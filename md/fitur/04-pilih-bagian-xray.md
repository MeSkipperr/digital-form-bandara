# 04 — Pilih Bagian X-Ray

> Khusus mesin X-Ray: sebelum mengisi checklist, petugas memilih bagian mana yang diuji, yaitu atas-bawah atau samping.

## Cerita

**Cerita pengguna:** Sebagai **petugas**, saya ingin memilih bagian mesin X-Ray yang akan saya uji, agar saya mengisi
checklist yang benar dan bisa melihat bagian mana yang sudah selesai.

**Skenario:** Setelah memindai `XRAY-001`, Made melihat dua kartu: "Form Pengecekan X-Ray STP Atas Bawah" dan "Form
Pengecekan X-Ray STP Samping". Ia menekan **Isi Checklist** pada kartu pertama, menyelesaikannya, lalu otomatis
kembali ke halaman ini. Kartu pertama kini bertanda hijau **Selesai**, dan ia melanjutkan ke kartu kedua.

## Mengapa fitur ini diperlukan

- **Satu mesin X-Ray punya dua sudut pandang uji.** Data contoh memberi masing-masing 7 test dan gambar panduan yang berbeda.
- **Petugas melihat progres.** Badge "Selesai" membantu memastikan kedua bagian benar-benar dikerjakan sebelum meninggalkan alat.
- **Kategori lain tidak perlu langkah ini.** ETD, HHMD, dan WTMD hanya punya satu form per alat, sehingga langsung masuk ke checklist.

## Cara kerja

1. Server mengecek apakah alat termasuk X-Ray dari nama kategori (mengandung "X-RAY" atau "XRAY") atau ID alat yang diawali `XRAY`.
2. Jika ya, halaman memuat setiap form yang terpasang pada alat itu sebagai kartu.
3. Setiap kartu menghitung apakah ada riwayat non-`tertunda` dengan `dicek_pada` pada hari ini. Jika ada, kartu diberi badge **Selesai**.
4. Ilustrasi kartu ditentukan dari nama form. Jika mengandung "samping", ilustrasi samping dipakai, selain itu ilustrasi atas-bawah.
5. Tombol **Isi Checklist** membuka `petugas/form/{formAlat}`.
6. Setelah checklist X-Ray disimpan, petugas dikembalikan ke halaman ini dengan pesan sukses. Tombol **Kembali** menuju halaman scan.

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/PetugasController.php` | `cekAlat()` memutuskan jalur X-Ray |
| `resources/views/petugas/pilih-bagian.blade.php` | Kartu pilihan area dan badge "Selesai" |

## Catatan dan celah

- **Badge "Selesai" tidak mengunci form.** Petugas tetap bisa mengisi ulang di hari yang sama. Isian kedua membuat baris riwayat baru, karena baris `tertunda` hari itu sudah terpakai.
- **"Hari ini" mengikuti zona waktu UTC.** `config/app.php` memakai `UTC`, sehingga pergantian hari terjadi pukul 08.00 WITA, bukan tengah malam WITA.
- **Deteksi X-Ray bergantung pada nama.** Logika yang sama diulang di tiga tempat dalam `PetugasController`. Jika nama kategori diubah dan tidak lagi memuat "X-Ray", alat hanya terdeteksi lewat awalan ID `XRAY`.
- Pilihan ilustrasi memakai tebakan dari kata "samping" pada nama form.
- Kueri `riwayatPengecekan()` dijalankan di dalam tampilan untuk tiap kartu, jadi satu kueri per form.
