# 02 — Kelola Pengguna

> Admin membuat dan mengubah akun admin maupun petugas. Akun tidak dihapus, hanya dinonaktifkan.

## Cerita

**Cerita pengguna:**
- Sebagai **admin**, saya ingin membuat akun untuk petugas baru, agar mereka bisa langsung mengisi checklist atas nama sendiri.
- Sebagai **admin**, saya ingin menonaktifkan akun petugas yang sudah pindah tugas, agar mereka tidak bisa masuk lagi tetapi riwayat pengecekan mereka tetap utuh.

**Skenario:** Dua petugas baru bergabung bulan ini. Admin membuka menu **Pengguna**, menekan **Tambah Pengguna**,
mengisi username `FITR-001`, nama lengkap, peran Petugas, dan kata sandi minimal 8 karakter. Beberapa bulan kemudian
salah satu petugas dipindahkan ke bandara lain. Admin membuka akun itu, mematikan status aktif, dan menyimpan. Petugas
itu tidak bisa masuk lagi, tetapi 200 pengecekan yang pernah ia isi tetap tampil dengan namanya di menu **Riwayat**.

## Mengapa fitur ini diperlukan

- **Tidak ada pendaftaran mandiri.** Hanya admin yang tahu siapa yang berhak memakai sistem, sehingga akun harus dibuat dari dalam.
- **Riwayat harus tetap punya nama.** Karena itu tidak ada fitur hapus akun, hanya nonaktif.
- **Pergantian kata sandi.** Admin bisa mengatur ulang kata sandi petugas yang lupa tanpa membuat akun baru.
- **Perubahan username.** Username bisa diganti, dan riwayat lama ikut berpindah ke username baru (`cascadeOnUpdate`), jadi data tidak terputus.

## Cara kerja

1. Halaman `admin/pengguna` menampilkan tabel pengguna (nama, username, peran, status), diurutkan berdasarkan nama, 25 baris per halaman.
2. Pencarian mencocokkan **nama** atau **username**.
3. **Tambah:** isi username, nama lengkap, peran, kata sandi, dan status aktif. Sistem menghash kata sandi lalu menyimpan akun (aktif secara bawaan).
4. **Ubah:** semua isian bisa diubah. Kata sandi **hanya berubah jika kolomnya diisi**; jika dikosongkan, kata sandi lama dipakai terus.
5. Jika admin mengganti username akunnya sendiri, sistem melakukan login ulang dengan username baru supaya sesi tidak terputus.

## Aturan validasi

| Isian | Aturan |
| --- | --- |
| Username (`id`) | Wajib, hanya huruf, angka, `-`, `_` (ASCII), maksimal 20 karakter, unik |
| Nama lengkap | Wajib, maksimal 100 karakter |
| Peran | Wajib, salah satu dari `admin` atau `petugas` |
| Kata sandi | Wajib saat tambah, minimal 8 karakter. Opsional saat ubah |
| Aktif | Boolean |

Username dibatasi `alpha_dash` karena dipakai sebagai kunci dan bagian URL.

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/Admin/PenggunaController.php` | `index`, `store`, `update` |
| `app/Http/Requests/StorePenggunaRequest.php`, `UpdatePenggunaRequest.php` | Validasi dan pesan galat |
| `app/Models/Pengguna.php` | Hash kata sandi, inisial, warna avatar |
| `resources/views/admin/pengguna/index.blade.php` | Tabel dan modal tambah, ubah |
| `tests/Feature/PenggunaControllerTest.php` | 15 test, termasuk pemindahan riwayat saat ganti username |

## Catatan dan celah

- **Tidak ada rute hapus pengguna.** Ini disengaja untuk menjaga jejak audit.
- **Menonaktifkan akun belum memutus sesi yang sedang berjalan** (lihat fitur 01).
- Kartu "Pengguna Aktif" di dasbor berarti akun berstatus aktif, **bukan** orang yang sedang online. Fitur sesi pengguna pernah dibuat lalu dihapus (commit `f0ca9be`).
- Mengganti kunci `HASH_PASSWORD_KEY` membuat semua kata sandi lama tidak berlaku. Kunci perlu disimpan aman dan tidak boleh diubah sembarangan.
