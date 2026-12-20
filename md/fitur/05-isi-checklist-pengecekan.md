# 05 — Isi Checklist Pengecekan

> Inti aplikasi: petugas menjawab setiap poin uji, lalu hasilnya tersimpan sebagai riwayat dan memperbarui status alat.

## Cerita

**Cerita pengguna:**
- Sebagai **petugas**, saya ingin menjawab setiap poin uji di HP dengan sekali ketuk, agar pemeriksaan harian cepat dan tidak ada poin yang terlewat.
- Sebagai **admin**, saya ingin poin yang gagal tercatat jelas di riwayat, agar saya tahu apa yang harus diperbaiki tanpa menelepon petugas.

**Skenario:** Made membuka form "Pengecekan X-Ray STP Atas Bawah". Di atas ada gambar test piece sebagai panduan, di
bawahnya tujuh poin. Untuk setiap poin ia memilih **Terpenuhi** atau **Tidak**. Pada Test 4 ia memilih **Tidak**,
karena kotak uji di area gelap tidak terlihat. Setelah semua poin terisi, ia menekan **Simpan Checklist**. Di panel
admin, riwayat baru muncul dengan status *Kurang Bagus* dan catatan "Temuan: Test 4 …", sedangkan alat `XRAY-001`
berubah menjadi *Perlu Perbaikan*.

## Mengapa fitur ini diperlukan

- **Pengganti form kertas.** Hasil langsung berupa data, tidak perlu diketik ulang dan tidak bisa hilang atau rusak.
- **Mengisi penuh dipaksa.** Setiap poin wajib dijawab, sehingga tidak ada checklist yang hanya terisi sebagian.
- **Jawaban dibuat sederhana** (dua pilihan) supaya cocok dipakai sambil berdiri di depan mesin.
- **Temuan otomatis terdokumentasi.** Poin yang gagal ditulis ke catatan, jadi admin bisa membacanya langsung dari riwayat.
- **Kondisi alat selalu terbarui.** Hasil pengecekan memperbarui status alat tanpa perlu admin mengubahnya.

## Cara kerja

**Menampilkan form** (`GET petugas/form/{formAlat}`)
1. Jika alat atau template form sudah dihapus (`masihTerpasang()` bernilai salah), halaman 404.
2. Halaman menampilkan nama form, ID alat, gambar panduan (atau placeholder), kategori dan lokasi alat, lalu daftar tugas.
3. Tiap tugas punya dua pilihan: **Terpenuhi** (`bagus`) dan **Tidak** (`kurang_bagus`).

**Menyimpan** (`POST petugas/form/{formAlat}`)
1. Validasi: setiap `jawaban.{id tugas}` wajib bernilai `bagus` atau `kurang_bagus`. Catatan opsional, maksimal 1000 karakter. Pesan galat: "Semua poin pengecekan wajib diisi."
2. Status hasil: **`kurang_bagus` jika ada satu saja jawaban tidak**, selain itu `bagus`.
3. Catatan akhir: catatan petugas (jika ada) ditambah blok `Temuan:` berisi daftar tugas yang gagal, contohnya `- Test 4: Kotak uji ... (Kurang Bagus)`.
4. Dalam satu transaksi:
   - Mencari baris `tertunda` terbaru untuk form itu. Jika ada, baris itu diperbarui (`id_pengguna`, `catatan`, `status`, `dicek_pada = now()`). Jika tidak ada, baris baru dibuat.
   - Status alat diperbarui: `perlu_perbaikan` jika ada temuan, selain itu `bagus`.
5. Pengarahan setelah simpan: alat X-Ray kembali ke **Pilih Bagian**, alat lain kembali ke **Scan** dengan pesan "Checklist … berhasil disimpan!"

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/PetugasController.php` | `tampilForm()` dan `simpanForm()` |
| `resources/views/petugas/form-pengecekan.blade.php` | Tampilan form, radio jawaban, modal catatan |
| `app/Models/RiwayatPengecekan.php` | Status dan label |
| `app/Models/FormAlat.php` | `masihTerpasang()` |

## Catatan dan celah

- **Catatan bebas tidak bisa diisi dari layar.** Modal "Catatan Pemeriksaan" dan fungsi `bukaModalCatatan()` ada, tetapi tidak ada tombol yang memanggilnya, dan elemen `#badgeCatatan` tidak ada. Yang masuk ke catatan hanya blok "Temuan" otomatis.
- **Jawaban per tugas tidak disimpan.** Hanya status gabungan dan teks temuan. Analisis "butir mana yang paling sering gagal" tidak bisa dilakukan, dan tidak ada versi template yang menyertai riwayat.
- **Status alat ditimpa form terakhir.** Pada X-Ray dengan dua form, hasil `bagus` dari form kedua bisa menimpa `perlu_perbaikan` dari form pertama. Perlu dikonfirmasi apakah ini yang dikehendaki.
- **Isian tidak dipulihkan setelah galat validasi.** Pemulihan `old()` membandingkan dengan nilai `'terpenuhi'`, padahal nilai yang dikirim `bagus` dan `kurang_bagus`.
- **Tidak ada bukti foto.** Petugas tidak bisa melampirkan gambar hasil uji.
- **Isi ulang tidak dicegah.** Mengisi form yang sama dua kali pada hari yang sama membuat dua baris riwayat.
- **Baris `tertunda` terbaru yang diisi** adalah yang ber-`id` tertinggi, yang belum tentu milik hari ini jika ada tugas lama menumpuk (lihat fitur 11).
- **Tidak ada test** untuk `tampilForm` dan `simpanForm`, padahal ini jalur utama aplikasi.
