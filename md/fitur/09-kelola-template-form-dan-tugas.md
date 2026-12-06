# 09 — Kelola Template Form dan Tugas

> Admin menyusun isi checklist: template form (nama, kategori, gambar panduan) dan poin-poin uji (tugas) di dalamnya.

## Cerita

**Cerita pengguna:**
- Sebagai **admin**, saya ingin menyusun dan mengubah isi checklist sendiri, agar saat prosedur uji berubah saya tidak perlu menunggu pengembang.
- Sebagai **admin**, saya ingin menambahkan gambar panduan pada form, agar petugas tahu persis test piece yang harus dilihat.

**Skenario:** Prosedur uji WTMD mendapat satu langkah baru. Admin membuka menu **Form**, memilih kartu "Form Pengecekan
WTMD", dan menekan **Detail**. Di halaman **Kelola Tugas** ia menambahkan "Test 5 (A) IN: Area bahu". Karena satu
template dipakai semua alat WTMD, besok pagi seluruh petugas WTMD langsung melihat poin baru itu di form mereka.

## Mengapa fitur ini diperlukan

- **Isi form berbeda untuk setiap jenis alat.** Data contoh: X-Ray 7 test, ETD 2 test, HHMD 4 poin, WTMD 8 poin IN/OUT. Template menyimpan perbedaan itu sebagai data, bukan kode.
- **Satu template, banyak alat.** Perubahan dilakukan sekali dan berlaku untuk semua alat yang memakai template itu.
- **Gambar panduan** mengurangi salah tafsir antar petugas. Gambar tampil di form petugas, di detail alat, dan di detail riwayat.
- **Prosedur bisa berubah.** Admin bisa menyesuaikan checklist tanpa mengubah kode aplikasi.

## Cara kerja

**Template form** (`admin/form`)
1. Halaman menampilkan kartu form lengkap dengan gambar, jumlah tugas, dan jumlah alat yang memakai. Bisa difilter per kategori, urut nama, 25 kartu per halaman.
2. **Tambah:** nama (maks. 100 karakter), kategori, dan gambar opsional (PNG atau JPG, maksimal 5 MB, disimpan di disk `public` folder `template-form`). Setelah tersimpan, admin langsung dibawa ke halaman Kelola Tugas form itu.
3. **Ubah:** nama dan kategori bisa diganti. Gambar bisa diganti atau dihapus. File gambar lama dihapus dari penyimpanan kecuali masih dipakai form lain.
4. **Hapus:** dalam satu transaksi, form dilepas dari semua alat (riwayat `tertunda` dihapus, baris dengan riwayat terisi tetap ada tanpa form), semua tugas dihapus, lalu form dihapus beserta gambarnya jika tidak dipakai form lain. Modal konfirmasi menyebut jumlah task yang ikut terhapus.

**Tugas** (`admin/form/{templateForm}/tugas`)
1. Daftar tugas diurutkan berdasarkan `id` (urutan dibuat).
2. **Tambah, ubah, hapus:** nama maksimal 100 karakter.
3. `scopeBindings()` memastikan sebuah tugas hanya bisa diakses lewat form pemiliknya. Tugas milik form lain menghasilkan 404.

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/Admin/TemplateFormController.php` | CRUD template form dan pengelolaan gambar |
| `app/Http/Controllers/Admin/TugasController.php` | CRUD tugas |
| `app/Http/Requests/*TemplateFormRequest.php`, `*TugasRequest.php` | Validasi |
| `app/Models/TemplateForm.php`, `Tugas.php` | Model, `urlGambar()` |
| `resources/views/admin/form/*.blade.php` | Kartu form, modal, halaman tugas |
| `tests/Feature/TemplateFormControllerTest.php`, `TugasControllerTest.php` | 13 dan 8 test |

## Catatan dan celah

- **Tidak ada versi template.** Mengubah atau menghapus tugas langsung memengaruhi form yang dipakai petugas. Karena jawaban per tugas tidak disimpan di riwayat (fitur 05), tidak ada catatan tentang form seperti apa yang dulu diisi.
- **Tidak ada peringatan** saat mengubah tugas pada template yang sudah punya banyak riwayat.
- Urutan tugas mengikuti waktu pembuatan. Admin tidak bisa mengurutkan ulang.
- Setiap tugas hanya punya satu nama, tanpa deskripsi, tanpa kriteria lulus, dan tanpa jenis jawaban selain Terpenuhi atau Tidak.
- Gambar di "Dokumentasi Gambar" pada detail riwayat sebenarnya **gambar panduan template ini**, bukan foto hasil uji (lihat fitur 12).
