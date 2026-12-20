# 04 — Form Pengecekan HHMD

> Uji harian **Hand Held Metal Detector (HHMD)**: memastikan sensor HHMD peka terhadap logam dengan memakai *Operational Test Piece* (OTP) logam.

| Data | Nilai |
| --- | --- |
| `template_form.id` | `4` |
| `template_form.nama` | Form Pengecekan HHMD |
| `template_form.path_gambar` | `template-form/HHMD.jpeg` |
| Kategori alat | Hand Held Metal Detector (HHMD) (`kategori_alat.id = 3`) |
| Jumlah tugas | 3 |

## Konteks

OTP (*Operational Test Piece*) adalah benda logam standar untuk menguji detektor logam. Gambar memuat satu uji
(**Test 1 — Uji Kepekaan Sensor HHMD**) dengan dua syarat:

- **Jarak bebas logam ≥ 1 meter** di sekeliling tempat uji, agar HHMD tidak terpicu oleh benda lain (meja, rangka X-Ray, kursi logam).
- **Jarak uji HHMD ke OTP 1–2 cm.** HHMD didekatkan ke OTP pada jarak ini dan harus berbunyi/menyala/bergetar.

Kedua syarat dijadikan tugas tersendiri karena petugas memang harus memastikannya sebelum uji, dan jika syarat tidak
terpenuhi hasil Test 1 tidak sah.

## Pemetaan elemen gambar ke tugas

| Elemen pada gambar | Tugas | Kriteria lulus |
| --- | --- | --- |
| Kotak "Jarak Bebas Logam" | Persiapan area uji | Tidak ada logam dalam radius 1 meter |
| Kotak "Jarak Uji HHMD ke OTP" | Persiapan jarak uji | HHMD dipegang 1–2 cm dari OTP |
| Kotak "Test 1 — OTP Logam" + bar "Uji Kepekaan Sensor HHMD" | Test 1 | HHMD alarm (suara/lampu/getar) saat didekatkan ke OTP |

## Format tabel `tugas`

| No | id_template_form | nama |
| --- | --- | --- |
| 1 | 4 | Persiapan: area uji bebas logam minimal 1 meter di sekeliling |
| 2 | 4 | Persiapan: jarak uji HHMD ke OTP logam 1 - 2 cm |
| 3 | 4 | Test 1: Uji kepekaan sensor, HHMD alarm saat mendeteksi OTP logam |

### SQL

```sql
INSERT INTO tugas (id_template_form, nama) VALUES
(4, 'Persiapan: area uji bebas logam minimal 1 meter di sekeliling'),
(4, 'Persiapan: jarak uji HHMD ke OTP logam 1 - 2 cm'),
(4, 'Test 1: Uji kepekaan sensor, HHMD alarm saat mendeteksi OTP logam');
```

## Catatan

- Data lama di database punya 4 tugas: "Test 1: Uji deteksi OTP logam" dan "Uji kepekaan sensor HHMD" sebenarnya uji
  yang sama (judul bar di gambar adalah nama Test 1), jadi di sini digabung menjadi satu tugas.
