# 05 — Form Pengecekan WTMD

> Uji harian **Walk Through Metal Detector (WTMD)**: petugas membawa *Operational Test Piece* (OTP) di beberapa posisi tubuh dan berjalan melewati gawang dari dua arah. WTMD harus alarm pada setiap lintasan.

| Data | Nilai |
| --- | --- |
| `template_form.id` | `5` |
| `template_form.nama` | Form Pengecekan WTMD |
| `template_form.path_gambar` | `template-form/WTMD.jpeg` |
| Kategori alat | Walk Through Metal Detector (WTMD) (`kategori_alat.id = 4`) |
| Jumlah tugas | 8 |

## Konteks

Uji WTMD memakai OTP logam standar (di luar negeri dikenal sebagai uji OTP 4 posisi: ketiak, pinggul, punggung bawah,
pergelangan kaki). Posisi ini dipilih karena mewakili zona deteksi atas, tengah, dan bawah gawang serta sisi depan dan
belakang tubuh.

- **A** = tubuh tampak depan, **B** = tubuh tampak belakang.
- **IN** = berjalan melewati WTMD dari arah masuk (arah normal penumpang).
- **OUT** = berjalan melewati WTMD dari arah sebaliknya (keluar).

Setiap posisi diuji dua kali (IN dan OUT), sehingga ada 8 kotak centang. Lintasan dinyatakan lulus jika WTMD alarm.

## Pemetaan kotak centang ke tugas

| Tes | Sisi | Posisi OTP pada gambar | Kotak |
| --- | --- | --- | --- |
| Test 1 | A (depan) | Dada / setinggi ketiak | IN, OUT |
| Test 2 | A (depan) | Pinggang / pinggul | IN, OUT |
| Test 3 | B (belakang) | Punggung bawah | IN, OUT |
| Test 4 | A (depan) | Kaki / pergelangan kaki | IN, OUT |

## Format tabel `tugas`

| No | id_template_form | nama |
| --- | --- | --- |
| 1 | 5 | Test 1 (A) IN: OTP di area dada/ketiak, WTMD alarm |
| 2 | 5 | Test 1 (A) OUT: OTP di area dada/ketiak, WTMD alarm |
| 3 | 5 | Test 2 (A) IN: OTP di area pinggang, WTMD alarm |
| 4 | 5 | Test 2 (A) OUT: OTP di area pinggang, WTMD alarm |
| 5 | 5 | Test 3 (B) IN: OTP di area punggung bawah, WTMD alarm |
| 6 | 5 | Test 3 (B) OUT: OTP di area punggung bawah, WTMD alarm |
| 7 | 5 | Test 4 (A) IN: OTP di area pergelangan kaki, WTMD alarm |
| 8 | 5 | Test 4 (A) OUT: OTP di area pergelangan kaki, WTMD alarm |

### SQL

```sql
INSERT INTO tugas (id_template_form, nama) VALUES
(5, 'Test 1 (A) IN: OTP di area dada/ketiak, WTMD alarm'),
(5, 'Test 1 (A) OUT: OTP di area dada/ketiak, WTMD alarm'),
(5, 'Test 2 (A) IN: OTP di area pinggang, WTMD alarm'),
(5, 'Test 2 (A) OUT: OTP di area pinggang, WTMD alarm'),
(5, 'Test 3 (B) IN: OTP di area punggung bawah, WTMD alarm'),
(5, 'Test 3 (B) OUT: OTP di area punggung bawah, WTMD alarm'),
(5, 'Test 4 (A) IN: OTP di area pergelangan kaki, WTMD alarm'),
(5, 'Test 4 (A) OUT: OTP di area pergelangan kaki, WTMD alarm');
```
