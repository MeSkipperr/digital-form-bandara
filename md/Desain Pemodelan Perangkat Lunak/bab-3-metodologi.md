# BAB III — Metodologi Pengembangan Perangkat Lunak (Analisis Konteks)

> 3.1 = **memilih dan memberi alasan**. 3.2 = **menerapkan dan menunjukkan bukti**. Tidak cukup menyalin teori SDLC;
> yang dinilai adalah hubungan tahapan dengan aktivitas dan output proyek.

| Bagian | Pertanyaan |
| --- | --- |
| 3.1 Pemilihan Metodologi/SDLC | Metodologi apa yang digunakan dan mengapa dipilih? |
| 3.2 Penerapan SDLC pada Proyek | Bagaimana metodologi tersebut diterapkan dalam proyek? |

Rubrik terkait: **Kuis (10%)** — Pemahaman SDLC 25%, Pemilihan SDLC 30%, Alasan pemilihan 20% (sisanya arsitektur,
lihat BAB V 5.2). Tugas — Kelengkapan & integrasi.

---

## 3.1 Pemilihan Metodologi/SDLC

### Yang diminta format
Isi minimal: nama metodologi, penjelasan singkat, tahapan utama, **alasan** pemilihan, kesesuaian dengan
karakteristik proyek. Hindari alasan umum seperti "Agile lebih cepat".

### Konteks dari proyek ini (bukti yang bisa dipakai)
| Karakteristik proyek | Bukti di repositori |
| --- | --- |
| Kebutuhan berasal dari **diskusi dengan petugas bandara**, belum ada dokumen kebutuhan resmi; sebagian detail (SOP, frekuensi, kriteria layak) masih perlu dikonfirmasi | `md/rangkuman.md`, `md/laporan/permasalahan.md` ("Yang perlu dibahas") |
| Rancangan antarmuka dibuat lebih dulu di **Figma** (frame "00-design-system") sebelum kode | `md/design.md` |
| Pengembangan **bertahap per fitur** dan **direvisi berulang** (mis. kelola kategori inline, sesi pengguna dibuat lalu dihapus, pop-up catatan diperbarui, status X-Ray diperbaiki, PDF + Google Drive ditambahkan belakangan) | `git log` (≈ 40 commit) |
| Tim kecil dibagi per **peran aplikasi** (cabang `development/admin` dan `development/petugas`) | `md/inital-project.md` |
| Proyek PBL dengan waktu satu semester, pengguna (petugas) dapat dimintai masukan | konteks mata kuliah |

### Rekomendasi: **Metode Prototype (evolutionary prototyping)**

Alasan yang dikaitkan dengan proyek:
1. **Kebutuhan belum pasti.** Kebutuhan didapat dari diskusi lisan dengan petugas, dan beberapa hal (format form tiap
   jenis alat, dua bagian X-Ray, kriteria layak) baru jelas setelah petugas melihat tampilan. Prototype memungkinkan
   kebutuhan diperjelas lewat umpan balik.
2. **Antarmuka menentukan keberhasilan.** Petugas mengisi form di HP di lapangan; kemudahan scan dan pengisian hanya
   bisa dievaluasi dengan melihat/mencoba tampilan. Desain Figma menjadi prototype awal.
3. **Bukti revisi berulang.** Riwayat commit menunjukkan siklus "bangun → evaluasi → perbaiki" (contoh: fitur sesi
   pengguna dihapus karena dinilai tidak perlu; status X-Ray diubah menjadi gabungan dua bagian).
4. **Prototype berevolusi menjadi sistem jadi** (bukan dibuang), sesuai dengan kode Laravel yang terus dikembangkan.

Tahapan:
```text
Identifikasi Kebutuhan → Perancangan Prototype (Figma) → Evaluasi Pengguna → Perbaikan
→ Implementasi (Laravel) → Pengujian → (kembali ke evaluasi bila ada revisi)
```

**Alternatif yang juga dapat dipertahankan**: *Incremental* atau *Agile (Scrum sederhana)* — karena sistem dibangun
per fitur (admin dan petugas paralel). Jika memilih ini, buktinya adalah pembagian fitur per iterasi dan cabang per
peran. Pilih **satu** dan konsisten di 3.2 serta di jawaban kuis.

### Draf isi
> Metodologi yang digunakan dalam pengembangan Sistem Informasi Monitoring Peralatan Keamanan Penerbangan adalah
> metode Prototype. Metode ini dipilih karena kebutuhan sistem diperoleh dari diskusi dengan petugas bandara dan
> belum terdokumentasi secara resmi, sehingga rincian seperti isi checklist tiap jenis alat, pembagian pemeriksaan
> X-Ray menjadi dua bagian, dan alur pemindaian QR masih dapat berubah. Melalui prototype antarmuka yang dirancang
> di Figma, petugas dan admin dapat memberikan masukan sebelum dan selama implementasi. Selain itu, keberhasilan
> sistem sangat bergantung pada kemudahan petugas mengisi form melalui HP di lapangan, sehingga evaluasi langsung
> terhadap tampilan menjadi penting.

---

## 3.2 Penerapan SDLC pada Proyek

### Yang diminta format
Untuk setiap tahap: nama tahap, aktivitas, output, dan **hubungan dengan bagian lain laporan**.

### Draf isi (Prototype)

| Tahapan | Aktivitas Proyek | Output | Terkait bab |
| --- | --- | --- | --- |
| Identifikasi Kebutuhan | Diskusi dengan petugas bandara tentang alur form kertas; identifikasi masalah, aktor, jenis alat (X-Ray, ETD, HHMD, WTMD) dan poin uji | Daftar masalah, aktor, KF & KNF | BAB I, BAB II |
| Perancangan Prototype | Membuat design system dan rancangan halaman admin & petugas di Figma; merancang flowmap, use case, activity, sequence, class diagram (satu rantai per KF), dan ERD | Prototype Figma, diagram, rancangan database | BAB IV, BAB V |
| Evaluasi Pengguna | Menunjukkan prototype ke petugas/admin; meninjau alur scan → isi form | Catatan masukan (mis. X-Ray perlu dua bagian, catatan bebas, riwayat petugas) | BAB V 5.3 |
| Perbaikan | Merevisi rancangan berdasarkan masukan | Prototype revisi | BAB V 5.3 |
| Implementasi | Membangun sistem dengan Laravel 13, Blade, Tailwind CSS 4; modul admin dan petugas dikerjakan paralel di cabang terpisah; integrasi DomPDF dan Google Drive | Aplikasi web yang dapat dijalankan | BAB V 5.2, BAB VII |
| Pengujian | Feature test PHPUnit untuk modul admin dan job harian; uji fungsional (black box) alur petugas | Hasil pengujian | BAB VI |

Contoh paragraf per tahap:
> Pada tahap identifikasi kebutuhan, kelompok berdiskusi dengan petugas bandara mengenai proses pemeriksaan harian
> yang masih menggunakan formulir kertas. Hasilnya berupa enam permasalahan utama, dua peran pengguna (admin dan
> petugas), serta dua aktor sistem (Penjadwal Sistem dan Google Drive), yang menjadi dasar penyusunan 12 kebutuhan
> fungsional dan 13 kebutuhan nonfungsional pada BAB II.

### Bukti yang bisa dilampirkan
- Screenshot frame Figma (design system dan halaman).
- Potongan `git log` yang menunjukkan iterasi (mis. `ab0dcee update pop up catatan`, `2e51dcc fix status for xray`,
  `f0ca9be remove unused SesiPengguna`).
- Daftar test di `tests/Feature/*` sebagai output tahap pengujian.

### Catatan
- Tuliskan **siapa** yang memberi masukan dan **apa** yang berubah karenanya; ini yang membedakan "menerapkan" dengan
  "menyalin teori". Bila belum ada catatan evaluasi formal, kumpulkan dari ingatan tim/chat dan konfirmasi.
