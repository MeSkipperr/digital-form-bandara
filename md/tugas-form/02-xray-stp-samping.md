# 02 — Form Pengecekan X-Ray STP Samping

> Uji harian mesin X-Ray bagasi/kabin memakai **Standard Test Piece (STP)** pada **tampilan samping** (generator horizontal / *side view*) dari mesin X-Ray *dual view*.

| Data | Nilai |
| --- | --- |
| `template_form.id` | `2` |
| `template_form.nama` | Form Pengecekan X-Ray STP Samping |
| `template_form.path_gambar` | `template-form/xray-stp-samping.jpeg` |
| Kategori alat | X-Ray (`kategori_alat.id = 1`) |
| Jumlah tugas | 22 (satu tugas per kotak centang pada gambar) |

## Konteks

STP (dulu disebut *Combined Test Piece* / CTP) adalah lempeng uji berisi kawat tembaga, tangga aluminium, tangga baja,
dan sampel organik/anorganik. Lempeng dimasukkan ke terowongan X-Ray, lalu petugas membaca gambar di monitor dan
mencentang setiap elemen yang **terlihat**. Satu elemen yang tidak terlihat berarti kualitas citra turun dan mesin perlu
dilaporkan.

Pada mesin *dual view*, STP dipindai sekali dan dibaca di dua monitor. Form ini untuk monitor **samping**; monitor
**atas-bawah** memakai form 01. Gambar STP kedua form sama, yang berbeda hanya sudut pandang monitor yang dibaca. Label `A/B` di gambar menandakan STP bisa diletakkan dengan sisi A atau sisi B menghadap
ke atas.

Nama tes mengikuti fungsi uji pada standar STP ECAC dan ASTM F792 (resolusi kawat tunggal, penetrasi berguna,
resolusi spasial, penetrasi sederhana, pencitraan organik tipis, diskriminasi material). Nomor tes pada template ini
punya 7 tes, sehingga urutannya tidak persis sama dengan STP ECAC (6 tes) atau ASTM F792 (8 tes); pemetaan di bawah
disimpulkan dari bentuk elemen pada gambar.

## Pemetaan kotak centang ke tugas

| Tes | Elemen pada gambar | Fungsi uji | Kriteria lulus |
| --- | --- | --- | --- |
| Test 1 | Kotak `1A`–`1D`, kawat tunggal di samping tangga aluminium | Resolusi kawat tunggal (*Single Wire Resolution*) | Kawat terlihat sebagai garis utuh |
| Test 2 | Kotak `2A`–`2D` di belakang 3 tingkat ketebalan aluminium (kolom terang → gelap) | Penetrasi berguna (*Useful Penetration*) | Kawat terlihat di balik aluminium |
| Test 3 | Satu kotak | Resolusi spasial (*Spatial Resolution*) | Garis/kisi yang berdekatan terlihat terpisah |
| Test 4 | Satu kotak di batas blok gelap dan blok terang | Penetrasi sederhana material tipis (*Simple Penetration — thin*) | Kotak uji terlihat di kedua blok |
| Test 5 | Kumpulan objek (tanpa kotak centang di gambar) | Pencitraan organik tipis (*Thin Organic Imaging*) | Semua objek bisa dibedakan dari latar |
| Test 6 | Lingkaran `6A` dan `6B` | Diskriminasi material (*Material Discrimination*) | 6A dan 6B tampil dengan warna berbeda (organik vs anorganik) |
| Test 7 | Kotak `7A`–`7I` di bawah tangga baja bertingkat | Penetrasi baja (*Simple Penetration — thick*) | Kotak timbal terlihat di bawah tiap tingkat baja |

## Format tabel `tugas`

Kolom mengikuti migration `2026_11_11_000004_create_tugas_table.php`: `id` (auto), `id_template_form`, `nama` (maks. 100 karakter).

| No | id_template_form | nama |
| --- | --- | --- |
| 1 | 2 | Test 1A: Resolusi kawat tunggal, kawat 1A terlihat |
| 2 | 2 | Test 1B: Resolusi kawat tunggal, kawat 1B terlihat |
| 3 | 2 | Test 1C: Resolusi kawat tunggal, kawat 1C terlihat |
| 4 | 2 | Test 1D: Resolusi kawat tunggal, kawat 1D terlihat |
| 5 | 2 | Test 2A: Penetrasi berguna, kawat 2A terlihat di balik aluminium |
| 6 | 2 | Test 2B: Penetrasi berguna, kawat 2B terlihat di balik aluminium |
| 7 | 2 | Test 2C: Penetrasi berguna, kawat 2C terlihat di balik aluminium |
| 8 | 2 | Test 2D: Penetrasi berguna, kawat 2D terlihat di balik aluminium |
| 9 | 2 | Test 3: Resolusi spasial, garis uji terlihat terpisah |
| 10 | 2 | Test 4: Penetrasi material tipis, kotak uji terlihat di area gelap dan terang |
| 11 | 2 | Test 5: Pencitraan organik tipis, seluruh objek uji terlihat |
| 12 | 2 | Test 6A: Diskriminasi material, sampel 6A tampil dengan warna sesuai |
| 13 | 2 | Test 6B: Diskriminasi material, sampel 6B tampil dengan warna sesuai |
| 14 | 2 | Test 7A: Penetrasi baja, kotak 7A terlihat |
| 15 | 2 | Test 7B: Penetrasi baja, kotak 7B terlihat |
| 16 | 2 | Test 7C: Penetrasi baja, kotak 7C terlihat |
| 17 | 2 | Test 7D: Penetrasi baja, kotak 7D terlihat |
| 18 | 2 | Test 7E: Penetrasi baja, kotak 7E terlihat |
| 19 | 2 | Test 7F: Penetrasi baja, kotak 7F terlihat |
| 20 | 2 | Test 7G: Penetrasi baja, kotak 7G terlihat |
| 21 | 2 | Test 7H: Penetrasi baja, kotak 7H terlihat |
| 22 | 2 | Test 7I: Penetrasi baja, kotak 7I terlihat |

### SQL

```sql
INSERT INTO tugas (id_template_form, nama) VALUES
(2, 'Test 1A: Resolusi kawat tunggal, kawat 1A terlihat'),
(2, 'Test 1B: Resolusi kawat tunggal, kawat 1B terlihat'),
(2, 'Test 1C: Resolusi kawat tunggal, kawat 1C terlihat'),
(2, 'Test 1D: Resolusi kawat tunggal, kawat 1D terlihat'),
(2, 'Test 2A: Penetrasi berguna, kawat 2A terlihat di balik aluminium'),
(2, 'Test 2B: Penetrasi berguna, kawat 2B terlihat di balik aluminium'),
(2, 'Test 2C: Penetrasi berguna, kawat 2C terlihat di balik aluminium'),
(2, 'Test 2D: Penetrasi berguna, kawat 2D terlihat di balik aluminium'),
(2, 'Test 3: Resolusi spasial, garis uji terlihat terpisah'),
(2, 'Test 4: Penetrasi material tipis, kotak uji terlihat di area gelap dan terang'),
(2, 'Test 5: Pencitraan organik tipis, seluruh objek uji terlihat'),
(2, 'Test 6A: Diskriminasi material, sampel 6A tampil dengan warna sesuai'),
(2, 'Test 6B: Diskriminasi material, sampel 6B tampil dengan warna sesuai'),
(2, 'Test 7A: Penetrasi baja, kotak 7A terlihat'),
(2, 'Test 7B: Penetrasi baja, kotak 7B terlihat'),
(2, 'Test 7C: Penetrasi baja, kotak 7C terlihat'),
(2, 'Test 7D: Penetrasi baja, kotak 7D terlihat'),
(2, 'Test 7E: Penetrasi baja, kotak 7E terlihat'),
(2, 'Test 7F: Penetrasi baja, kotak 7F terlihat'),
(2, 'Test 7G: Penetrasi baja, kotak 7G terlihat'),
(2, 'Test 7H: Penetrasi baja, kotak 7H terlihat'),
(2, 'Test 7I: Penetrasi baja, kotak 7I terlihat');
```

## Catatan

- **Test 2** di gambar punya 3 kolom kotak (3 tingkat ketebalan aluminium) untuk setiap baris 2A–2D. Tugas di atas
  dibuat per baris. Jika form harus dicentang per kolom, pecah menjadi 12 tugas, misalnya
  `Test 2A-1: Kawat 2A terlihat di aluminium tingkat 1`.
- **Test 5** tidak punya kotak centang di gambar, tetapi tetap dibuat satu tugas agar tes ini tercatat.
- Jika ingin form lebih ringkas, gabungkan per tes (7 tugas), misalnya `Test 1: Kawat 1A - 1D terlihat`. Ini sama dengan data tugas yang sekarang ada di database.
