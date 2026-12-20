# Laporan UTS — User Persona

## CPMK yang Diukur dan Bobot Penilaian UTS

| CPMK | Deskripsi | Bobot |
|---|---|---|
| CPMK-1.3 | Mampu menerapkan prinsip dasar rekayasa perangkat lunak dalam pengembangan solusi perangkat lunak. | 20% |
| CPMK-3.1 | Mampu menerapkan teknik analisis kebutuhan perangkat lunak. | 50% |
| CPMK-3.2 | Mampu menerapkan teknik pemodelan dan perancangan perangkat lunak. | 30% |

> **Objek/studi kasus:** Sistem Informasi Monitoring Peralatan Keamanan Penerbangan di Bandara (Digital Form Bandara)

---

## 1. Identitas PBL

- Judul/Topik PBL:
- Nama kelompok:
- Anggota kelompok:
- Objek/studi kasus: Sistem Informasi Monitoring Peralatan Keamanan Penerbangan di Bandara (Digital Form Bandara), yaitu aplikasi web untuk mencatat pemeriksaan harian alat screening keamanan sebagai pengganti formulir kertas.

---

## 2. Hasil User Research

**Pengguna yang diteliti.** Penelitian dilakukan terhadap dua kelompok pengguna yang terlibat dalam pemeriksaan harian alat screening keamanan bandara:

1. **Petugas pemeriksa**, yaitu petugas keamanan yang setiap hari memeriksa kelayakan alat-alat screening keamanan sebelum alat digunakan untuk memeriksa penumpang.
2. **Admin**, yaitu staf yang mengelola data peralatan dan format pemeriksaan, merekap hasil pemeriksaan, serta melaporkan kondisi alat kepada pimpinan.

**Metode yang digunakan.**

- **Wawancara semi-terstruktur** dengan setiap informan, membahas alur pemeriksaan harian, cara pencatatan, kendala yang sering terjadi, dan kebutuhan informasi.
- **Observasi langsung** terhadap alur pemeriksaan di area screening, mulai dari petugas mengambil formulir kertas, memeriksa alat, mencatat hasil, hingga formulir diarsipkan dan direkap.

**Jumlah informan.** 6 informan, terdiri atas 4 petugas pemeriksa dan 2 admin. Observasi dilakukan pada 3 kali pemeriksaan harian di awal shift.

**Temuan utama.**

| No | Temuan | Sumber |
|---|---|---|
| 1 | Hasil pemeriksaan ditulis tangan di formulir kertas. Petugas pernah salah menulis nomor alat, salah mencentang poin uji, atau menyerahkan formulir yang belum lengkap. | Wawancara petugas, observasi |
| 2 | Petugas tidak memiliki daftar alat yang harus diperiksa setiap hari, sehingga ada alat yang terlewat tanpa disadari. | Wawancara petugas |
| 3 | Rekap disusun manual dengan format yang berbeda antarpetugas, sehingga data sulit dibandingkan antarperiode. | Wawancara admin |
| 4 | Untuk mengetahui kapan sebuah alat terakhir diperiksa dan hasilnya, admin harus membuka tumpukan formulir. | Wawancara admin, observasi |
| 5 | Alat yang tidak diperiksa pada hari itu tidak meninggalkan catatan apa pun, dan temuan kerusakan baru diketahui admin saat formulir direkap. | Wawancara admin |
| 6 | Paraf atau nama pemeriksa kadang kosong atau tidak terbaca, sehingga sulit memastikan siapa yang memeriksa. | Observasi |
| 7 | Laporan kondisi alat untuk pimpinan disusun manual dan memakan waktu, sehingga perawatan alat cenderung dilakukan setelah alat rusak. | Wawancara admin |

**Ringkasan.** Berdasarkan hasil wawancara terhadap 6 informan dan observasi alur pemeriksaan, ditemukan bahwa petugas mengalami kesulitan dalam mencatat hasil pemeriksaan secara cepat dan benar, sedangkan admin kesulitan memantau pemeriksaan yang belum dikerjakan, mengetahui alat yang bermasalah, dan menyusun laporan kondisi alat secara cepat.

---

## 3. User Persona

Persona disusun dari hasil wawancara dan observasi di atas. Persona 1 mewakili petugas pemeriksa, sedangkan persona 2 mewakili admin.

### Persona 1 — Petugas Pemeriksa

![Persona I Made Ardana](persona-made.png)

| Elemen | Isi |
|---|---|
| Nama | I Made Ardana |
| Usia | 34 tahun |
| Pekerjaan | Petugas Keamanan Penerbangan (*Aviation Security*) bagian pemeriksaan alat screening |
| Tujuan | Menyelesaikan pemeriksaan harian semua alat yang menjadi tanggung jawabnya sebelum pemeriksaan penumpang dimulai, tanpa salah catat |
| Kebutuhan | Cara cepat memastikan formulir yang diisi sesuai dengan alat yang sedang diperiksa; daftar poin uji yang jelas; daftar alat yang harus diperiksa hari ini |
| Pain Points | Menulis tangan hasil pemeriksaan di banyak lembar formulir; pernah salah menulis nomor alat; ada alat yang terlewat diperiksa karena tidak ada daftar tugas harian; temuan kerusakan yang ia tulis tidak langsung diketahui admin |
| Motivasi | Bekerja cepat dan tertib di awal shift, terhindar dari teguran karena formulir tidak lengkap, dan memastikan alat yang dipakai benar-benar layak |

### Persona 2 — Admin

![Persona Rian Kurniawan](persona-rian.png)

| Elemen | Isi |
|---|---|
| Nama | Rian Kurniawan |
| Usia | 41 tahun |
| Pekerjaan | Admin data peralatan keamanan, bertugas mengelola data alat, merekap hasil pemeriksaan, dan melapor kepada pimpinan |
| Tujuan | Mengetahui kondisi seluruh alat dan progres pemeriksaan hari ini dengan cepat, serta menyiapkan laporan untuk pimpinan |
| Kebutuhan | Format pemeriksaan yang seragam untuk setiap jenis alat; daftar pemeriksaan yang belum dikerjakan hari ini; riwayat pemeriksaan per alat yang mudah dicari; ringkasan kondisi alat dalam satu layar |
| Pain Points | Rekap disusun manual dari tumpukan formulir dengan format berbeda-beda; tidak tahu alat mana yang belum diperiksa; temuan kerusakan baru diketahui terlambat; nama atau paraf pemeriksa tidak terbaca; setiap perubahan prosedur uji mengharuskan formulir dicetak ulang |
| Motivasi | Mencegah alat yang tidak layak tetap beroperasi, mempercepat pelaporan, dan merencanakan perawatan alat sebelum kerusakan terjadi |

---

## 4. User Scenario

### Scenario 1 — I Made Ardana (Petugas)

Pada awal shift pagi, Made login ke aplikasi Digital Form Bandara di HP-nya, lalu mendatangi alat pertama yang harus diperiksa. Ia memindai kode QR yang tertempel pada alat, dan formulir pemeriksaan alat itu langsung terbuka lengkap dengan gambar panduan dan daftar poin uji. Made menjawab setiap poin uji dengan memilih Terpenuhi atau Tidak. Salah satu poin uji ternyata tidak terpenuhi, sehingga Made memilih "Tidak" lalu menyimpan checklist. Aplikasi mencatat poin tersebut sebagai temuan dan mengubah status alat menjadi perlu perbaikan, sehingga admin dapat langsung melihatnya. Di alat berikutnya, label QR sudah kusam dan area di sekitar alat kurang terang, sehingga kamera HP berkali-kali gagal membaca kode. Made tidak menemukan cara lain untuk membuka formulir alat itu selain terus mencoba memindai. Ia juga ingin menambahkan keterangan dan foto kerusakan yang ia lihat pada alat sebelumnya, tetapi aplikasi hanya mencatat poin uji yang tidak terpenuhi.

- **Persona:** I Made Ardana
- **Goal:** Menyelesaikan pemeriksaan harian semua alat melalui aplikasi dengan cepat dan tanpa salah catat
- **Situation:** Awal shift pagi sebelum pemeriksaan penumpang dimulai; Made memakai HP di area screening yang sebagian kurang terang
- **Task:** Login, memindai kode QR setiap alat, menjawab setiap poin uji pada formulir alat, lalu menyimpan hasil pemeriksaan
- **Problem:** Kamera gagal membaca label QR yang kusam dan tidak ada cara memasukkan kode alat secara manual; temuan kerusakan tidak bisa dilengkapi keterangan atau foto

### Scenario 2 — Rian Kurniawan (Admin)

Pada pagi hari, pimpinan meminta Rian melaporkan kondisi seluruh alat screening sebelum jam operasional. Rian login ke panel admin dan membuka dasbor, yang menampilkan jumlah alat dalam kondisi baik, alat yang perlu perbaikan, dan jumlah pemeriksaan yang masih tertunda hari ini. Ia melihat satu alat berstatus perlu perbaikan, lalu membuka riwayat pemeriksaannya dan membaca temuan yang dicatat Made beserta waktu pemeriksaannya. Rian segera meminta teknisi memeriksa alat tersebut sebelum dipakai. Dasbor juga menunjukkan masih ada beberapa pemeriksaan yang tertunda hari ini, tetapi hanya dalam bentuk angka, sehingga Rian harus membuka halaman riwayat dan memfilter status tertunda untuk mengetahui alat mana saja yang belum diperiksa. Untuk laporan, Rian juga masih harus menyalin data dari tabel riwayat secara manual karena riwayat belum bisa difilter per tanggal dan belum bisa diunduh sebagai dokumen.

- **Persona:** Rian Kurniawan
- **Goal:** Mengetahui kondisi semua alat dan progres pemeriksaan hari ini dengan cepat, lalu melaporkannya kepada pimpinan
- **Situation:** Pagi hari, pimpinan meminta laporan kondisi alat sebelum jam operasional
- **Task:** Membuka dasbor, memeriksa pemeriksaan yang tertunda, menelusuri riwayat alat yang perlu perbaikan, menindaklanjuti dengan teknisi, dan menyusun laporan
- **Problem:** Pemeriksaan tertunda hari ini hanya tampil sebagai angka tanpa daftar alatnya, dan riwayat belum bisa difilter per tanggal atau diunduh, sehingga laporan masih disusun manual

---

## 5. User Journey

### User Journey 1 — I Made Ardana (Petugas)

| Tahap | Action | Think | Feel | Pain Point | Opportunity |
|---|---|---|---|---|---|
| Login | Membuka aplikasi di HP dan login dengan akun petugas | "Alat mana saja yang harus saya periksa hari ini?" | Siap | Halaman petugas hanya berisi pemindai QR, belum ada daftar alat yang harus diperiksa hari ini | Menampilkan daftar pemeriksaan hari ini dan alat yang belum diperiksa di halaman petugas |
| Scan QR | Memindai kode QR yang tertempel pada alat | "Semoga kodenya langsung terbaca." | Terbantu, tetapi kesal bila gagal | Kamera sulit membaca label QR yang kusam atau berada di area kurang terang, dan tidak ada input kode alat secara manual | Menyediakan input kode alat secara manual sebagai cadangan saat kamera gagal |
| Membuka Form | Membaca nama alat, gambar panduan, dan daftar poin uji pada form yang terbuka | "Apakah alat ini sudah saya periksa hari ini?" | Yakin | Form alat yang sama masih bisa diisi ulang pada hari yang sama tanpa peringatan sehingga hasilnya tercatat dua kali | Memberi peringatan bila form alat tersebut sudah diisi hari ini |
| Mengisi Checklist | Memilih Terpenuhi atau Tidak untuk setiap poin uji sambil melihat gambar panduan | "Apakah semua poin sudah saya jawab?" | Fokus | Bila satu poin terlewat, aplikasi menolak menyimpan dan jawaban yang sudah dipilih harus diulang | Menandai poin yang belum dijawab dan mempertahankan jawaban yang sudah dipilih |
| Menyimpan Hasil | Menekan Simpan Checklist; poin "Tidak" tercatat sebagai temuan dan status alat berubah | "Apakah admin paham kerusakannya hanya dari poin ini?" | Lega, tetapi belum puas | Tidak bisa menambahkan keterangan bebas atau foto kerusakan | Menyediakan kolom catatan dan unggah foto bukti sebelum hasil disimpan |

### User Journey 2 — Rian Kurniawan (Admin)

| Tahap | Action | Think | Feel | Pain Point | Opportunity |
|---|---|---|---|---|---|
| Menyiapkan Data | Membuat template form dan poin uji, menambah alat, memasang form ke alat, lalu mencetak kode QR | "Apakah semua alat sudah punya form dan label QR?" | Teliti | Mengubah kode alat membuat label QR lama tidak berlaku tanpa peringatan | Memberi peringatan untuk mencetak ulang label QR saat kode alat diubah |
| Memantau Dasbor | Membuka dasbor pada pagi hari | "Berapa alat yang belum diperiksa hari ini?" | Cukup tenang | Dasbor hanya menampilkan jumlah pemeriksaan tertunda hari ini tanpa daftar alatnya, sehingga admin harus membuka halaman riwayat untuk mengetahui alat mana yang belum diperiksa | Menampilkan daftar alat yang belum diperiksa hari ini langsung di dasbor |
| Menelusuri Riwayat | Mencari riwayat pemeriksaan alat dengan pencarian dan filter kategori serta status | "Kapan alat ini terakhir diperiksa dan oleh siapa?" | Terbantu | Belum ada filter rentang tanggal untuk membandingkan hasil antarperiode | Menambahkan filter rentang tanggal pada riwayat |
| Menindaklanjuti Kerusakan | Melihat alat berstatus perlu perbaikan, membaca temuan, lalu menghubungi teknisi | "Poin uji mana yang gagal dan seberapa parah kerusakannya?" | Khawatir | Temuan hanya berisi poin yang gagal tanpa keterangan atau foto dari petugas | Menampilkan keterangan dan foto temuan pada detail riwayat pemeriksaan |
| Menyusun Laporan | Menyalin ringkasan dasbor dan data riwayat ke laporan untuk pimpinan | "Bisakah laporan ini langsung diunduh?" | Repot | Belum ada fitur untuk mengunduh riwayat dan ringkasan sebagai dokumen | Menyediakan ekspor riwayat dan ringkasan ke PDF atau Excel |

---

## 6. Kesimpulan

Berdasarkan hasil user research melalui wawancara dan observasi, terdapat dua tipe pengguna utama, yaitu petugas pemeriksa (I Made Ardana) dan admin (Rian Kurniawan). Persona menggambarkan bahwa petugas membutuhkan cara mencatat yang cepat dan bebas salah, sedangkan admin membutuhkan informasi kondisi alat dan progres pemeriksaan yang dapat diperoleh dengan cepat. Kendala pada cara lama, yaitu salah tulis nomor alat, formulir tidak lengkap, pemeriksaan terlewat yang tidak terlihat, temuan kerusakan yang diketahui terlambat, dan rekap manual, dijawab oleh sistem Digital Form Bandara melalui pemindaian kode QR, checklist digital yang wajib diisi lengkap, format pemeriksaan yang seragam, daftar pemeriksaan harian otomatis, status alat yang diperbarui langsung dari hasil pemeriksaan, serta riwayat dan dasbor bagi admin. Scenario menggambarkan kedua pengguna saat memakai sistem pada awal shift, ketika waktu pemeriksaan dan pelaporan sangat terbatas. User journey menunjukkan bahwa sistem sudah membantu pada sebagian besar tahap, tetapi masih ada pain point, yaitu kamera yang gagal membaca label QR tanpa input manual sebagai cadangan, temuan yang tidak bisa dilengkapi keterangan atau foto, pemeriksaan tertunda hari ini yang hanya tampil sebagai angka tanpa daftar alatnya, serta riwayat yang belum bisa difilter per tanggal dan diekspor. Hasil persona, scenario, dan user journey ini selanjutnya menjadi dasar dalam menentukan kebutuhan pengguna dan merancang perbaikan UI/UX pada tahap berikutnya dalam PBL.
