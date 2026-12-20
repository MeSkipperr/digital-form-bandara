# 03 — Form Pengecekan ETD

> Uji harian **Explosive Trace Detector (ETD)**: memastikan alat mendeteksi jejak bahan peledak dari sampel uji (*test kit*) sebelum dipakai memeriksa penumpang dan barang.

| Data | Nilai |
| --- | --- |
| `template_form.id` | `3` |
| `template_form.nama` | Form Pengecekan ETD |
| `template_form.path_gambar` | `template-form/ETD.jpeg` |
| Kategori alat | Explosive Trace Detector (ETD) (`kategori_alat.id = 2`) |
| Jumlah tugas | 2 |

## Konteks

ETD bekerja dengan mengusap (*swab*) permukaan tas atau tangan, lalu memasukkan swab ke *desorber* untuk dianalisis.
Uji harian memakai **sampel verifikasi** berisi jejak bahan peledak dalam jumlah terkontrol. Prosedurnya:

1. Nyalakan ETD dan tunggu sampai status *ready* (suhu dan kalibrasi selesai).
2. Jalankan swab kosong (*blank*) lebih dulu: ETD tidak boleh alarm.
3. Ambil sampel dari test kit, masukkan ke desorber.
4. ETD harus **alarm** dan menampilkan nama zat yang terdeteksi.

Pada gambar ada dua kotak uji: **Test 1 dengan TK 3** dan **Test 2 dengan TK 4**. "TK" dibaca sebagai *test kit*
(sampel uji). Angka 3 dan 4 diasumsikan sebagai nomor/jenis sampel dari vendor ETD yang dipakai bandara; arti pastinya
belum terkonfirmasi dari sumber publik, jadi sesuaikan dengan manual alat.

## Pemetaan kotak centang ke tugas

| Tes | Elemen pada gambar | Kriteria lulus |
| --- | --- | --- |
| Test 1 | Kotak `TK 3` | ETD alarm dan menampilkan zat dari sampel TK 3 |
| Test 2 | Kotak `TK 4` | ETD alarm dan menampilkan zat dari sampel TK 4 |

## Format tabel `tugas`

| No | id_template_form | nama |
| --- | --- | --- |
| 1 | 3 | Test 1: ETD alarm dan mendeteksi sampel uji TK 3 |
| 2 | 3 | Test 2: ETD alarm dan mendeteksi sampel uji TK 4 |

### SQL

```sql
INSERT INTO tugas (id_template_form, nama) VALUES
(3, 'Test 1: ETD alarm dan mendeteksi sampel uji TK 3'),
(3, 'Test 2: ETD alarm dan mendeteksi sampel uji TK 4');
```

## Catatan

- Langkah swab kosong (*blank*) tidak ada di gambar. Jika ingin dicatat, tambahkan tugas
  `Persiapan: swab kosong tidak memicu alarm` sebelum Test 1.
