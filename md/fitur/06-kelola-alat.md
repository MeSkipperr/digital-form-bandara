# 06 — Kelola Alat

> Admin mengelola daftar alat screening: menambah, melihat detail, mengubah, dan menghapus unit, lengkap dengan pencarian dan filter.

## Cerita

**Cerita pengguna:**
- Sebagai **admin**, saya ingin punya daftar semua alat beserta model, lokasi, dan kondisinya, agar saya tahu apa saja yang harus diperiksa dan di mana letaknya.
- Sebagai **admin**, saya ingin menambah alat baru dan langsung mendapat QR-nya, agar alat itu bisa mulai diperiksa hari itu juga.

**Skenario:** Terminal A mendapat satu mesin X-Ray baru. Admin membuka menu **Alat**, menekan **Tambah Alat**, mengisi ID
`XRAY-031`, memilih kategori X-Ray, model, dan lokasi "Terminal A - Area Kargo Utara". Setelah disimpan, sistem
membuka halaman detail alat dengan kartu QR di sisi kanan. Admin mengunduh QR, mencetaknya, lalu menempelnya di mesin.
Berikutnya ia memasang form pemeriksaan ke alat itu (fitur 10).

## Mengapa fitur ini diperlukan

- **Alat adalah objek yang diperiksa.** Tanpa master data alat, sistem tidak tahu apa yang harus dicek, di mana, dan milik kategori mana.
- **Ada banyak alat** (100 dalam data contoh). Pencarian dan filter membuat admin cepat menemukan unit tertentu, misalnya semua alat berstatus *Perlu Perbaikan*.
- **Lokasi dan model membantu teknisi** menemukan unit yang bermasalah dan tahu jenis perangkatnya.
- **ID alat menjadi identitas tunggal.** ID dipakai sebagai isi QR, kunci data, dan pengenal di riwayat.

## Cara kerja

**Daftar** (`admin/alat`)
1. Tabel menampilkan ID, model, kategori, status, dan lokasi. Diurutkan berdasarkan ID, 25 baris per halaman.
2. Pencarian mencocokkan **ID, model, atau lokasi**. Filter tersedia untuk **kategori** dan **status**, dan keduanya bisa digabung.
3. Menu aksi tiap baris: **Detail**, **Ubah**, **Hapus**. Tombol **Kelola Kategori** membuka modal kategori (fitur 08).

**Detail** (`admin/alat/{alat}`)
- Kartu informasi: model, ID, lokasi, status, kategori, tombol **Ubah Informasi**.
- Kartu QR dengan tombol **Unduh / Cetak QR** (fitur 07).
- Pratinjau hingga 4 form pertama yang terpasang (urut nama), dengan tautan **Lihat Semua Form** (fitur 10).

**Tambah:** status awal selalu `bagus`. Setelah tersimpan, admin diarahkan ke halaman detail.

**Ubah:** ID boleh diganti, dan form yang terpasang ikut berpindah ke ID baru (`cascadeOnUpdate`). Jika admin sedang berada di halaman detail lama, ia diarahkan ke halaman detail dengan ID baru.

**Hapus:** dilakukan dalam satu transaksi.
1. Untuk setiap form yang terpasang, riwayat `tertunda` dihapus.
2. Jika form itu belum pernah punya riwayat terisi, baris `form_alat` ikut dihapus.
3. Jika sudah punya riwayat terisi, baris `form_alat` tetap ada dengan alat kosong, sehingga riwayatnya tidak hilang.
4. Alat dihapus. Modal konfirmasi memberi tahu bahwa riwayat yang sudah terisi tetap disimpan.

## Aturan validasi

| Isian | Aturan |
| --- | --- |
| ID | Wajib, huruf, angka, `-`, `_` (ASCII), maksimal 20 karakter, unik |
| Kategori | Wajib, harus ada |
| Model | Opsional, maksimal 100 karakter |
| Lokasi | Opsional, maksimal 100 karakter |
| Deskripsi | Opsional |

Status alat **tidak ada di formulir**, jadi admin tidak bisa mengubahnya manual. Nilainya hanya berubah lewat hasil pengecekan (fitur 05).

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/Admin/AlatController.php` | `index`, `show`, `store`, `update`, `destroy` |
| `app/Http/Requests/StoreAlatRequest.php`, `UpdateAlatRequest.php` | Validasi |
| `app/Models/Alat.php` | Relasi, `DAFTAR_STATUS` |
| `resources/views/admin/alat/index.blade.php`, `show.blade.php` | Daftar dan detail |
| `tests/Feature/AlatControllerTest.php` | 18 test, termasuk hapus yang menyisakan riwayat |

## Catatan dan celah

- **Status `perlu_perbaikan` tidak bisa dipulihkan manual.** Setelah alat diperbaiki, statusnya baru kembali `bagus` ketika pengecekan berikutnya lolos.
- **Mengganti kategori alat tidak memeriksa ulang form terpasang.** Form dari kategori lama tetap menempel pada alat.
- **Mengganti ID alat membuat QR lama tidak berlaku.** Label cetak harus diganti, karena QR lama menunjuk ke ID yang sudah tidak ada.
- Status alat hanya punya dua nilai (`bagus`, `perlu_perbaikan`) dan tidak membedakan alat yang sedang diperbaiki atau tidak beroperasi.
