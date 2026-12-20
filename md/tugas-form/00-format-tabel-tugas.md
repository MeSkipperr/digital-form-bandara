# 00 — Format Tabel Tugas

> Ringkasan format tabel `tugas` dan daftar file tugas per template form di `public/storage/template-form/`.

## Struktur tabel

Sesuai migration `database/migrations/2026_11_11_000004_create_tugas_table.php` dan model `app/Models/Tugas.php`
(tanpa `timestamps`).

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | `BIGINT UNSIGNED`, PK, auto increment | Urutan tampil tugas di form (tugas diurutkan berdasarkan `id`) |
| `id_template_form` | `BIGINT UNSIGNED`, FK → `template_form.id` (`fk_tugas_template_form`) | Form pemilik tugas |
| `nama` | `VARCHAR(100)` | Teks tugas yang dicentang petugas |

```sql
CREATE TABLE tugas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_template_form BIGINT UNSIGNED NOT NULL,
    nama VARCHAR(100) NOT NULL,
    CONSTRAINT fk_tugas_template_form FOREIGN KEY (id_template_form) REFERENCES template_form (id)
);
```

## Pola penamaan tugas

`<Kode tes>: <fungsi uji>, <hasil yang harus terlihat/terjadi>`

- Kode tes mengikuti label pada gambar (`Test 1A`, `Test 2 (A) IN`, `TK 3`), agar petugas bisa mencocokkan langsung dengan gambar panduan.
- Kalimat ditulis sebagai kondisi lulus, karena petugas menjawab **Terpenuhi** atau **Tidak** (fitur 05).
- Semua nama di bawah 100 karakter.

## Daftar form

| File | `template_form.id` | Form | Gambar | Jumlah tugas |
| --- | --- | --- | --- | --- |
| [01-xray-stp-atas-bawah.md](01-xray-stp-atas-bawah.md) | 1 | Form Pengecekan X-Ray STP Atas Bawah | `xray-stp-atas-bawah.jpeg` | 22 |
| [02-xray-stp-samping.md](02-xray-stp-samping.md) | 2 | Form Pengecekan X-Ray STP Samping | `xray-stp-samping.jpeg` | 22 |
| [03-etd.md](03-etd.md) | 3 | Form Pengecekan ETD | `ETD.jpeg` | 2 |
| [04-hhmd.md](04-hhmd.md) | 4 | Form Pengecekan HHMD | `HHMD.jpeg` | 3 |
| [05-wtmd.md](05-wtmd.md) | 5 | Form Pengecekan WTMD | `WTMD.jpeg` | 8 |

File `zY3uHL38fSwvKTEoEzAHNcvkpv2SVGNEqHdr1fFN.jpg` di folder yang sama bukan template form (gambar kartun hasil uji
unggah), jadi tidak dibuatkan tugas. Template `id = 7` ("Wrap") di database juga data uji coba.

## Mengganti data tugas lama

Database sekarang sudah berisi tugas versi ringkas (satu tugas per tes). Untuk memakai daftar baru, hapus tugas lama
per form lalu jalankan `INSERT` dari tiap file:

```sql
DELETE FROM tugas WHERE id_template_form IN (1, 2, 3, 4, 5);
-- lalu jalankan blok INSERT pada file 01 sampai 05
```

`riwayat_pengecekan` tidak menyimpan jawaban per tugas, jadi menghapus tugas tidak merusak riwayat yang sudah ada.

## Sumber konteks

- Fungsi uji STP X-Ray (resolusi kawat tunggal, penetrasi berguna, resolusi spasial, penetrasi sederhana, diskriminasi material): [Quadratica — ECAC Standard Test Piece](https://www.quadratica.co.uk/Products/Details/STP), [ASTM F792-17](https://cdn.standards.iteh.ai/samples/97916/538ad29fc1bd4c2284995d74718851a1/ASTM-F792-17.pdf), [ECAC STP — airport-suppliers](https://www.airport-suppliers.com/?p=116701)
- Kriteria baca STP berbahasa Indonesia: [tjhonsyah — X-Ray](https://tjhonsyah.wordpress.com/x-ray/)
- OTP untuk WTMD: [Garrett Operational Test Piece](https://www.garrettaustralia.com.au/assets/brochures/GMD-1600600.pdf)
- Verifikasi harian ETD dengan sampel jejak bahan peledak: [NIST trace explosives test materials](https://www.nist.gov/document-6530)
