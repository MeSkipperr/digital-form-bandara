# 08 — Kelola Kategori Alat

> Admin mengelompokkan alat dan form berdasarkan jenisnya (X-Ray, ETD, HHMD, WTMD), dengan penambahan dan penghapusan langsung dari dropdown.

## Cerita

**Cerita pengguna:**
- Sebagai **admin**, saya ingin menambah jenis alat baru tanpa meninggalkan formulir yang sedang saya isi, agar proses pendataan tidak terputus.
- Sebagai **admin**, saya ingin menghapus kategori yang tidak dipakai lagi tanpa membuat alat kehilangan kategorinya.

**Skenario:** Bandara membeli jenis alat baru, *Explosive Detection System*. Saat mengisi **Tambah Alat**, admin tidak
menemukan kategorinya di dropdown. Ia membuka **Kelola Kategori** dari dropdown yang sama, mengetik nama kategori baru,
dan menyimpannya. Kategori itu langsung muncul di semua dropdown di halaman, dan isian alat yang sedang diketik tidak
hilang. Sebaliknya, saat kategori lama "WTMD Portable" dihapus, sistem meminta admin memilih kategori tujuan untuk
semua alat dan form yang masih memakainya.

## Mengapa fitur ini diperlukan

- **Setiap jenis alat punya prosedur uji sendiri.** Kategori menjadi sumbu pengelompokan alat dan form.
- **Menjamin form cocok dengan alat.** Hanya form sekategori yang boleh dipasang ke sebuah alat (fitur 10).
- **Admin bisa menyesuaikan sendiri** saat ada jenis alat baru, tanpa menunggu pengembang.
- **Penghapusan aman.** Tidak ada alat atau form yang tertinggal tanpa kategori.

## Cara kerja

1. Kategori dikelola lewat modal **Kelola Kategori** (halaman Alat dan halaman Form) dan lewat dropdown kategori di formulir alat dan form.
2. **Tambah:** nama wajib, maksimal 100 karakter, unik.
3. **Ubah:** nama tetap harus unik, dan kategori boleh memakai namanya sendiri.
4. **Hapus:**
   - Jika kategori tidak dipakai, langsung terhapus.
   - Jika masih dipakai alat atau template form, admin **wajib memilih kategori tujuan** (`pindah_ke`) yang ada dan berbeda dari yang dihapus.
   - Dalam satu transaksi, semua alat dan template form dipindahkan ke kategori tujuan, lalu kategori dihapus.
5. Skrip `app.js` memanggil rute dengan `fetch` dan menerima JSON (`201` saat tambah). Perubahan dicerminkan ke semua daftar kategori di halaman, dan halaman dimuat ulang setelah semua modal ditutup. Untuk pengiriman formulir biasa, jawabannya berupa redirect dengan pesan.

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/Admin/KategoriAlatController.php` | `store`, `update`, `destroy` (JSON atau redirect) |
| `app/Http/Requests/Store/Update/DestroyKategoriAlatRequest.php` | Validasi, termasuk `pindah_ke` |
| `app/Models/KategoriAlat.php` | `masihDipakai()` |
| `resources/views/admin/alat/partials/*kategori*.blade.php` | Modal, daftar, dan input kategori |
| `tests/Feature/KategoriAlatControllerTest.php` | 6 test |

## Catatan dan celah

- **Logika X-Ray bergantung pada nama kategori** (fitur 04). Jika nama kategori diubah sehingga tidak lagi memuat "X-Ray", pengenalan alat X-Ray hanya bertahan lewat awalan ID `XRAY`.
- Alat dan template form dipindahkan **bersama-sama** ke kategori tujuan, sehingga kecocokan alat dan form tetap terjaga.
- Tidak ada urutan atau pengelompokan tampilan kategori selain berdasarkan `id`.
- Tidak ada daftar kategori standar yang terkunci, jadi admin bisa menghapus kategori inti seperti X-Ray jika ada kategori tujuan.
