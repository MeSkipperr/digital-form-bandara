# 10 — Pasang Form ke Alat

> Admin menentukan form mana yang berlaku untuk setiap alat. Pemasangan ini yang menjadi dasar pembuatan tugas harian.

## Cerita

**Cerita pengguna:** Sebagai **admin**, saya ingin memilih form pemeriksaan untuk setiap alat, agar petugas hanya
melihat checklist yang relevan dan sistem tahu apa yang harus dibuatkan tugas hariannya.

**Skenario:** Admin baru menambahkan `XRAY-031`. Ia membuka detail alat itu, menekan **Lihat Semua Form**, lalu
**Tambah Form**. Sistem hanya menampilkan form untuk kategori X-Ray yang belum terpasang. Admin mencentang "Form
Pengecekan X-Ray STP Atas Bawah" dan "Form Pengecekan X-Ray STP Samping", lalu menyimpan. Mulai tengah malam berikutnya,
dua tugas harian untuk alat itu otomatis dibuat.

## Mengapa fitur ini diperlukan

- **Tidak semua form cocok untuk semua alat.** X-Ray butuh dua form, sedangkan ETD, HHMD, dan WTMD hanya satu.
- **Tabel perantara `form_alat` memisahkan "form apa yang ada" dari "form apa yang berlaku di alat ini".** Ini memungkinkan satu template dipakai banyak alat dan satu alat memakai beberapa template.
- **Menjadi dasar tugas harian.** Job otomatis (fitur 11) membuat satu baris tugas untuk setiap `form_alat`.
- **Menjaga bukti.** Form yang sudah punya riwayat terisi tidak bisa dilepas, sehingga catatan lama tidak kehilangan konteks.

## Cara kerja

**Daftar** (`admin/alat/{alat}/form`)
1. Menampilkan form yang sudah terpasang (urut nama) dengan jumlah tugas dan jumlah riwayat terisi.
2. Menyediakan daftar form yang **belum terpasang** dan **sekategori** dengan alat untuk modal **Tambah Form**. Jika tidak ada yang tersisa, modal menjelaskannya.

**Tambah** (`POST`)
1. Admin mencentang satu atau lebih form.
2. Validasi: minimal satu form, tidak boleh ganda dalam satu kiriman, form harus ada dan berasal dari **kategori yang sama** dengan alat, dan belum terpasang di alat itu.
3. Baris `form_alat` dibuat untuk setiap form terpilih.

**Detail tugas** (`.../form/{formAlat}`)
- Menampilkan daftar tugas dari form yang terpasang (hanya baca). Perubahan tugas dilakukan di Kelola Tugas (fitur 09). Halaman 404 jika form tidak terpasang atau milik alat lain.

**Lepas form** (`DELETE`)
1. Jika form sudah punya riwayat **terisi** (status apa pun selain `tertunda`), pelepasan **ditolak** dengan pesan "… sudah memiliki riwayat pengecekan sehingga tidak dapat dilepas dari alat."
2. Jika belum, riwayat `tertunda` dihapus dan baris `form_alat` ikut dihapus dalam satu transaksi.

## Aturan penting

| Aturan | Keterangan |
| --- | --- |
| Kategori harus sama | Form dari kategori lain tidak bisa dipasang |
| Unik per alat | Pasangan (`id_alat`, `id_template_form`) dijaga unik di database |
| Riwayat terisi mengunci | Form yang pernah diisi tidak bisa dilepas |
| Alat atau form dihapus | Baris `form_alat` tetap ada dengan salah satu sisinya kosong jika punya riwayat terisi |

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/Admin/FormAlatController.php` | `index`, `store`, `show`, `destroy` |
| `app/Http/Requests/StoreFormAlatRequest.php` | Validasi pemasangan |
| `app/Models/FormAlat.php` | `masihTerpasang()`, `punyaRiwayatTercatat()`, `hapusBesertaRiwayatTertunda()`, `lepasSebelumIndukDihapus()` |
| `resources/views/admin/alat/form.blade.php`, `task.blade.php` | Layar Kelola Form dan detail tugas |
| `tests/Feature/FormAlatControllerTest.php` | 12 test |

## Catatan dan celah

- **Tugas harian untuk form yang baru dipasang baru dibuat pada putaran job berikutnya** (tengah malam). Petugas tetap bisa mengisinya hari itu, karena jika tidak ada baris `tertunda`, simpanan membuat baris baru.
- **Alat non-X-Ray dengan lebih dari satu form:** petugas hanya diarahkan ke form pertama (lihat fitur 03). Sistem tidak membatasi jumlah form pada alat non-X-Ray, sehingga form tambahan tidak akan pernah terjangkau petugas.
- Form yang sudah terisi tidak bisa dilepas, dan satu-satunya jalan keluar adalah menghapus alat atau template. Tidak ada status "tidak aktif" untuk pemasangan.
