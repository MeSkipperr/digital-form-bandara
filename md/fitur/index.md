# Daftar Fitur — Digital Form Bandara (X-Ray Check)

Dokumen ini memetakan semua fitur aplikasi, siapa yang memakainya, dan **mengapa fitur itu diperlukan**. Setiap fitur
punya satu file sendiri dengan struktur yang sama: cerita pengguna, skenario singkat, alasan kebutuhan, cara kerja,
aturan penting, kode terkait, serta catatan dan celah.

> **Sumber analisis.** Alasan kebutuhan disimpulkan dari kode, data dummy (`database/dummy-data.sql`), dan
> `docs.md`. Repo ini tidak memiliki dokumen kebutuhan resmi, jadi konteks SOP atau regulasi bandara perlu
> dikonfirmasi ke pihak operasional.
>
> **Soal "Skenario".** Bagian ini adalah cerita ilustrasi untuk menjelaskan fungsi fitur. Nama orang, ID alat, dan
> contoh poin uji hanya contoh dan tidak mewakili kejadian nyata.

---

## Gambaran besar

Aplikasi ini menggantikan **form kertas pemeriksaan harian alat screening keamanan bandara**: X-Ray, ETD, HHMD, dan
WTMD. Ada dua peran.

| Peran | Perangkat | Tugas utama |
| --- | --- | --- |
| **Petugas** | HP | Login, scan QR di alat, mengisi checklist |
| **Admin** | Panel web | Mengelola master data, melihat hasil, memantau kondisi |

Alur harian dalam satu kalimat: **tengah malam sistem menyiapkan daftar tugas → petugas scan QR dan mengisi checklist →
hasilnya tercatat sebagai riwayat dan memperbarui status alat → admin memantau lewat dasbor dan riwayat.**

---

## Daftar fitur

| No | Fitur | Aktor | Ringkasan | File |
| --- | --- | --- | --- | --- |
| 01 | Login dan Logout | Semua | Masuk dengan username dan kata sandi, diarahkan sesuai peran | [01-login-dan-logout.md](01-login-dan-logout.md) |
| 02 | Kelola Pengguna | Admin | Tambah dan ubah akun, nonaktifkan tanpa menghapus | [02-kelola-pengguna.md](02-kelola-pengguna.md) |
| 03 | Scan QR Alat | Petugas | Memindai QR di alat untuk membuka form yang benar | [03-scan-qr-alat.md](03-scan-qr-alat.md) |
| 04 | Pilih Bagian X-Ray | Petugas | Memilih form atas-bawah atau samping pada mesin X-Ray | [04-pilih-bagian-xray.md](04-pilih-bagian-xray.md) |
| 05 | Isi Checklist Pengecekan | Petugas | Menjawab poin uji dan menyimpan hasil | [05-isi-checklist-pengecekan.md](05-isi-checklist-pengecekan.md) |
| 06 | Kelola Alat | Admin | Daftar, detail, tambah, ubah, dan hapus alat | [06-kelola-alat.md](06-kelola-alat.md) |
| 07 | QR Alat (Unduh / Cetak) | Admin | Membuat dan mengunduh label QR tiap alat | [07-qr-alat.md](07-qr-alat.md) |
| 08 | Kelola Kategori Alat | Admin | Mengelompokkan jenis alat, termasuk pemindahan saat dihapus | [08-kelola-kategori-alat.md](08-kelola-kategori-alat.md) |
| 09 | Kelola Template Form dan Tugas | Admin | Menyusun isi checklist dan gambar panduannya | [09-kelola-template-form-dan-tugas.md](09-kelola-template-form-dan-tugas.md) |
| 10 | Pasang Form ke Alat | Admin | Menentukan form mana yang berlaku untuk tiap alat | [10-pasang-form-ke-alat.md](10-pasang-form-ke-alat.md) |
| 11 | Riwayat Harian Otomatis | Sistem | Membuat daftar tugas `tertunda` setiap hari | [11-riwayat-harian-otomatis.md](11-riwayat-harian-otomatis.md) |
| 12 | Riwayat Pengecekan | Admin | Melihat, mencari, dan menyaring bukti pengecekan | [12-riwayat-pengecekan.md](12-riwayat-pengecekan.md) |
| 13 | Dasbor | Admin | Ringkasan kondisi alat dan progres pengecekan | [13-dasbor.md](13-dasbor.md) |

---

## Model data singkat

```text
kategori_alat ──< alat ──< form_alat >── template_form ──< tugas
      │                        │              │
      └────────────────────────┼──────────────┘   (template_form juga punya kategori)
                               │
                               └──< riwayat_pengecekan >── pengguna
```

| Tabel | Isi |
| --- | --- |
| `kategori_alat` | Jenis alat (X-Ray, ETD, HHMD, WTMD) |
| `alat` | Unit fisik, ID dipakai sebagai isi QR |
| `template_form` | Satu jenis form, punya kategori dan gambar panduan |
| `tugas` | Satu poin uji di dalam template form |
| `form_alat` | Pemasangan sebuah template form ke sebuah alat |
| `pengguna` | Akun admin dan petugas |
| `riwayat_pengecekan` | Satu catatan hasil (atau tugas tertunda) per `form_alat` |

---

## Prinsip yang berlaku di semua fitur

1. **Riwayat tidak boleh hilang.** Menghapus alat, form, atau pengguna tidak menghapus riwayat yang sudah diisi.
   Relasinya menjadi kosong (`nullOnDelete`) dan layar riwayat menampilkan tanda "-".
2. **Pengguna tidak dihapus, hanya dinonaktifkan,** supaya nama pengecek di riwayat tetap ada.
3. **Satu template dipakai banyak alat.** Mengubah template berlaku ke semua alat yang memakainya.
4. **Status alat berasal dari hasil pengecekan,** bukan diisi manual oleh admin.

---

## Temuan lintas fitur

Celah yang berdampak ke lebih dari satu fitur. Celah khusus fitur ada di file masing-masing.

| Temuan | Dampak | Dibahas di |
| --- | --- | --- |
| Rute `admin/*` tidak memakai middleware `auth` maupun pengecekan peran | Pemisahan admin dan petugas hanya berlaku di arah redirect setelah login | [01](01-login-dan-logout.md) |
| Zona waktu aplikasi `UTC` (`config/app.php`), sedangkan job berjalan 00:00 WITA | Batas "hari ini" di dasbor dan badge "Selesai" mengikuti hari UTC (mulai 08:00 WITA), dan jam di riwayat tampil dalam UTC | [04](04-pilih-bagian-xray.md), [11](11-riwayat-harian-otomatis.md), [12](12-riwayat-pengecekan.md), [13](13-dasbor.md) |
| Status `terlewati` ada di kode tetapi tidak pernah diisi | Tugas `tertunda` hari lalu menumpuk dan tidak pernah ditutup | [11](11-riwayat-harian-otomatis.md) |
| Jawaban per tugas tidak disimpan | Hanya status gabungan dan teks temuan yang tersimpan | [05](05-isi-checklist-pengecekan.md) |
| Tidak ada test untuk sisi petugas dan login | Alur utama lapangan belum terlindungi test otomatis | [01](01-login-dan-logout.md), [05](05-isi-checklist-pengecekan.md) |
