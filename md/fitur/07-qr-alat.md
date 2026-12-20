# 07 — QR Alat (Unduh / Cetak)

> Setiap alat punya kode QR berisi ID-nya. Admin mengunduhnya sebagai gambar siap cetak untuk ditempel di alat.

## Cerita

**Cerita pengguna:** Sebagai **admin**, saya ingin mengunduh QR setiap alat sebagai gambar yang tajam, agar bisa saya
cetak menjadi stiker dan ditempel di alat, dan petugas bisa memindainya tanpa gagal.

**Skenario:** Admin membuka detail `ETD-005`, menekan **Unduh / Cetak QR**, dan browser menyimpan `qr-ETD-005.jpg`. Ia
mencetaknya di printer label dan menempelkannya di badan mesin. Keesokan paginya petugas memindai stiker itu dari jarak
sekitar satu lengan, dan form ETD langsung terbuka.

## Mengapa fitur ini diperlukan

- **Jembatan antara dunia fisik dan data.** Tanpa label di alat, fitur scan (03) tidak mungkin dipakai.
- **Dibuat sendiri oleh admin.** Cukup unduh dan cetak, tanpa layanan eksternal atau alat khusus.
- **Isi QR sengaja hanya ID alat.** QR tidak bergantung pada nama domain, jadi tidak rusak jika alamat aplikasi berpindah. Pemindai tetap mengerti jika suatu hari QR berisi URL.
- **Mudah dibaca.** QR hitam di atas latar putih dengan zona tenang standar, dan hasil unduhannya besar.

## Cara kerja

1. Komponen `<x-qr-code>` memanggil `BaconQrCode\Encoder` di server dengan tingkat koreksi galat **M**.
2. Komponen menggambar QR sebagai satu SVG: modul gelap berurutan digabung menjadi satu `<path>`, ditambah **zona tenang 4 modul** putih di tepinya.
3. Pada halaman detail alat, QR ditampilkan berukuran 200 px, dengan ID alat di bawahnya.
4. Tombol **Unduh / Cetak QR** menjalankan skrip di `resources/js/app.js`:
   - menyalin SVG,
   - menggambarnya ke kanvas dengan ukuran kelipatan bulat dari jumlah modul, sekitar 1024 px, supaya tepinya tajam,
   - mengecat latar putih terlebih dahulu (JPG tidak punya transparansi),
   - menyimpan file `qr-{ID}.jpg` dengan kualitas maksimum.

## Aturan penting

- Isi QR **hanya ID alat**, tidak ada data lain (dijaga oleh test).
- Karena ID dibatasi huruf, angka, `-`, dan `_`, ID aman dipakai di URL dan di QR.

## Kode terkait

| File | Peran |
| --- | --- |
| `resources/views/components/qr-code.blade.php` | Menghasilkan SVG QR |
| `resources/js/app.js` | Unduh SVG sebagai JPG (`data-unduh-qr`) |
| `resources/views/admin/alat/show.blade.php` | Kartu QR di detail alat |
| `tests/Feature/QrCodeComponentTest.php` | Memastikan QR hanya berisi ID, hitam di atas putih |
| `composer.json` | Dependensi `bacon/bacon-qr-code` |

## Catatan dan celah

- **Tombol bernama "Unduh / Cetak" hanya mengunduh.** Pencetakan dilakukan admin sendiri dari file hasil unduhan.
- **Mengganti ID alat membuat label lama tidak berlaku** (lihat fitur 06). Tidak ada peringatan di layar saat ID diubah.
- **Tidak ada unduhan massal.** Untuk 100 alat, admin mengunduh QR satu per satu.
- Tidak ada ukuran atau tata letak label khusus, misalnya ID alat dan nama di samping QR. Admin perlu menyusunnya sendiri.
