---
name: sequence-diagram-mermaid
description: Panduan membuat Sequence Diagram UML (partisipan, lifeline, peristiwa eksekusi, pesan, pola Boundary-Control-Entity) dan menuliskannya dalam kode Mermaid.
---

# Sequence Diagram dengan Mermaid

Skill ini dipakai ketika diminta menjelaskan, membuat, atau mengubah gambar Sequence Diagram (SD) menjadi kode Mermaid. Materi dasar diambil dari slide kuliah "Sequence Diagram" (Wisswani, ST, MT).

## 1. Konsep dasar

- SD menggambarkan **skenario / urutan langkah** sebagai respons atas sebuah *event* sampai menghasilkan output: apa pemicunya, proses internal apa yang terjadi, dan output apa yang dihasilkan.
- SD **berasosiasi dengan Use Case Diagram**: satu SD biasanya menjabarkan satu use case (basic flow-nya) tahap demi tahap.
- SD menggambarkan **interaksi antar objek** (termasuk aktor/pengguna, layar, database) berupa **pesan (message) terhadap waktu**.
- Dua dimensi:
  - **Vertikal = waktu** (atas → bawah = lebih awal → lebih akhir).
  - **Horizontal = objek/partisipan** yang terlibat.
- SD juga terkait dengan **Class Diagram**: partisipan adalah objek dari class, dan pesan biasanya menjadi method/operasi di class penerima.

## 2. Komponen, simbol, dan padanannya di Mermaid

| Komponen | Simbol UML | Arti | Kode Mermaid |
|---|---|---|---|
| **Partisipan** | Kotak (persegi panjang) di bagian atas, atau ikon aktor (orang) | Pihak yang mengirim/menerima pesan: aktor, objek class, tabel database, atau apa pun bagian dari sistem | `participant Nama` atau `actor Nama` |
| **Lifeline** | Garis putus-putus vertikal di bawah partisipan | Menunjukkan "hidup"/keberadaan partisipan sepanjang skenario | Dibuat **otomatis** oleh Mermaid untuk setiap partisipan |
| **Peristiwa eksekusi** (*execution occurrence* / *activation bar*) | Persegi panjang tipis di atas lifeline | Lamanya partisipan aktif memproses; biasanya dimulai saat menerima pesan | `activate Nama` … `deactivate Nama`, atau singkatan `+` / `-` pada panah |
| **Pesan kirim** (*object message*) | Garis **solid** berpanah | Pesan/pemanggilan dari satu objek ke objek lain | `A->>B: pesan()` |
| **Message to self** | Panah keluar lalu kembali ke lifeline yang sama | Objek memanggil method dirinya sendiri | `A->>A: hitungTotal()` |
| **Pesan kembali** (*return message*) | Garis **putus-putus** berpanah | Jawaban/nilai balik ke pengirim | `B-->>A: hasil` |
| **Fragment** (loop, alt, opt) | Kotak berlabel yang membingkai beberapa pesan | Perulangan, percabangan, kondisi opsional | `loop`, `alt/else`, `opt`, `par` … `end` |
| **Frame `sd`** | Bingkai dengan label `sd NamaDiagram` | Judul diagram | `title sd NamaDiagram` |

### Semua jenis panah Mermaid

| Kode | Bentuk | Pemakaian di UML |
|---|---|---|
| `->>` | garis solid, kepala panah penuh | **Pesan kirim (synchronous call)**: paling sering dipakai |
| `-->>` | garis putus-putus, kepala panah penuh | **Pesan kembali (return)** |
| `->` | garis solid tanpa kepala panah | jarang; hubungan tanpa arah |
| `-->` | garis putus-putus tanpa kepala | jarang |
| `-)` | garis solid, kepala panah terbuka | **Pesan asynchronous** (pengirim tidak menunggu) |
| `--)` | garis putus-putus, kepala terbuka | return asynchronous |
| `-x` / `--x` | panah dengan tanda silang | pesan gagal / objek dihancurkan |
| `<<->>` / `<<-->>` | panah dua arah (Mermaid v11+) | pertukaran dua arah |

## 3. Aturan membuat Sequence Diagram

1. **Mulai dari use case.** Tulis dulu *basic flow* dalam tabel Aktor | Sistem. Setiap baris menjadi satu atau beberapa pesan.
   Contoh use case Edit Profile:
   1. Aktor memilih menu edit → 2. Sistem menampilkan field → 3. Aktor mengganti profile → 4. Sistem menyimpan ke database.
2. **Tentukan partisipan dengan pola MVC / BCE** (urutkan dari kiri ke kanan):
   - **Actor**: pengguna pemicu (paling kiri).
   - **Boundary (View)**: class yang **berinteraksi langsung dengan aktor** (form, menu, layar, printer).
   - **Control (Controller)**: class **perantara** antara Boundary dan Entity; berisi logika proses.
   - **Entity (Model)**: class yang **menyimpan data** (tabel/objek data).
   - Aturan komunikasi: Actor ↔ Boundary ↔ Control ↔ Entity. Aktor **tidak** langsung memanggil Control/Entity, dan Boundary sebaiknya tidak langsung ke Entity.
3. **Pesan pertama selalu berasal dari aktor** (event pemicu).
4. **Urutan waktu dari atas ke bawah.** Pesan yang ditulis lebih dulu terjadi lebih dulu.
5. **Nama pesan = nama method** di class penerima, ditulis dengan `()` dan parameter bila ada, misalnya `GetListAnggota(IDMember, Nama, Alamat)`.
6. **Pesan kirim = garis solid**, **pesan kembali = garis putus-putus**.
7. **Activation bar** dimulai saat partisipan menerima pesan dan berakhir saat prosesnya selesai (setelah mengirim return/pesan terakhirnya).
8. Satu SD = **satu skenario use case**. Skenario alternatif dimasukkan dengan fragment `alt`/`opt` atau dibuat SD terpisah.
9. Partisipan yang ditulis sebagai objek memakai format `namaObjek:NamaClass` atau `:NamaClass` (objek anonim).

## 4. Cara menulis Sequence Diagram di Mermaid (langkah demi langkah)

### Langkah 1: Header
```mermaid
sequenceDiagram
    title sd EditProfile
```
`sequenceDiagram` memberi tahu Mermaid bahwa ini Sequence Diagram. `title` = label frame `sd`.

### Langkah 2: Deklarasikan partisipan (urutan = urutan kiri → kanan)
```mermaid
sequenceDiagram
    actor Member
    participant HEP as «boundary»<br/>HalamanEditProfile
    participant CA as «control»<br/>ControlActivity
    participant DB as «entity»<br/>DatabaseReview
```
- `actor` → ikon orang (aktor).
- `participant` → kotak (objek).
- `X as Label` → `X` adalah alias pendek yang dipakai di kode, `Label` yang tampil di gambar.
- `«boundary»`, `«control»`, `«entity»` adalah stereotype BCE; `<br/>` membuat baris baru.
- Mermaid versi baru juga mendukung ikon BCE asli seperti di slide: `participant HEP@{ "type": "boundary" }` (juga `control`, `entity`, `database`). Pakai cara stereotype di atas jika renderer (mis. editor lama) belum mendukungnya.

### Langkah 3: Tulis pesan sesuai urutan waktu
```mermaid
sequenceDiagram
    actor Member
    participant HEP as HalamanEditProfile
    participant CA as ControlActivity
    participant DB as DatabaseReview

    Member->>HEP: Mengganti profile
    HEP->>CA: editProfile(Profile)
    CA->>DB: EditProfile()
    DB-->>CA: Success
    CA-->>HEP: Success
```
Format: `Pengirim  PANAH  Penerima : teks pesan`.

### Langkah 4: Tambahkan activation bar (peristiwa eksekusi)
Cara eksplisit:
```
    HEP->>CA: editProfile(Profile)
    activate CA
    CA-->>HEP: Success
    deactivate CA
```
Cara singkat (`+` mengaktifkan penerima, `-` menonaktifkan pengirim):
```
    HEP->>+CA: editProfile(Profile)
    CA-->>-HEP: Success
```
Setiap `activate` harus punya pasangan `deactivate`; jika tidak, Mermaid memberi error.

### Langkah 5: Message to self, fragment, dan catatan
```mermaid
sequenceDiagram
    actor Clerk
    participant OH as «controller»<br/>:OrderHandler
    participant O as :Order
    participant OI as :OrderItem
    participant II as :InventoryItem
    participant OT as :OrderTransaction

    Clerk->>+OH: cancelOrder(orderID)
    OH->>+O: cancelOrder()
    loop for all items
        O->>+OI: cancelItem()
        OI->>II: updateQty(qty)
        deactivate OI
    end
    O->>OT: cancelPayment()
    deactivate O
    deactivate OH
```

| Kode Mermaid | Arti di Sequence Diagram |
|---|---|
| `A->>A: Jumlah()` | message to self |
| `loop label` … `end` | fragment **loop** (perulangan) |
| `alt kondisi` … `else kondisi lain` … `end` | fragment **alt** (if/else) |
| `opt kondisi` … `end` | fragment **opt** (if tanpa else) |
| `par` … `and` … `end` | proses paralel |
| `Note right of A: teks` / `Note over A,B: teks` | catatan |
| `create participant X` lalu `A->>X: new()` | objek dibuat di tengah skenario |
| `destroy X` | objek dihapus (akhir lifeline) |
| `autonumber` | memberi nomor urut otomatis pada pesan |
| `box Warna Judul` … `end` | mengelompokkan partisipan (mis. View layer, Business layer) |
| `%% komentar` | komentar, tidak tampil |

## 5. Contoh lengkap: Menambah Anggota (slide 22)

Boundary: MenuUtama, FormPendaftaranAnggota. Control: ProsesPendaftaranAnggota. Entity: Member.

```mermaid
sequenceDiagram
    title sd SequenceDiagram-MenambahAnggota-AplikasiPerpustakaan-Sugih
    actor Pustakawan
    participant MU as «boundary»<br/>MenuUtama
    participant FPA as «boundary»<br/>FormPendaftaranAnggota
    participant PPA as «control»<br/>ProsesPendaftaranAnggota
    participant M as «entity»<br/>Member

    activate Pustakawan
    Pustakawan->>+MU: Pilih Pendaftaran Anggota()
    MU->>FPA: TampilkanFormPendaftaranAnggota()
    deactivate MU
    Pustakawan->>FPA: Masukan Nama Anggota(Nama)
    Pustakawan->>FPA: Masukan Alamat Anggota(Alamat)
    Pustakawan->>+FPA: KlikSubmit()
    FPA->>+PPA: InputFormPendaftaran(Nama, Alamat)
    PPA->>M: SetNama(Nama)
    PPA->>M: SetAlamat(Alamat)
    deactivate PPA
    deactivate FPA
    deactivate Pustakawan
```

## 6. Langkah kerja saat mengubah gambar SD menjadi Mermaid

1. Baca partisipan dari kiri ke kanan; catat jenisnya (aktor / boundary / control / entity / objek biasa).
2. Deklarasikan dengan urutan yang sama (`actor` untuk aktor, `participant ... as «tipe»<br/>Nama` untuk lainnya).
3. Baca panah dari atas ke bawah; garis solid → `->>`, putus-putus → `-->>`, panah ke diri sendiri → `A->>A`.
4. Lihat activation bar: di mana bar mulai (`activate`) dan selesai (`deactivate`). Bar kecil sesaat pada penerima → `activate X` lalu langsung `deactivate X`.
5. Bungkus pesan yang berada dalam kotak berlabel dengan `loop`/`alt`/`opt` … `end`.
6. Render untuk memeriksa (Mermaid Live Editor, VS Code, GitHub, atau `mmdc`), lalu cocokkan urutan pesan dan bar dengan gambar aslinya.

## 7. Kesalahan yang sering terjadi

- Lupa `end` pada `loop`/`alt`/`opt`.
- `activate`/`deactivate` tidak seimbang → error "Trying to inactivate an inactive participant".
- Memakai spasi atau tanda baca di nama partisipan tanpa alias → gunakan `participant X as Nama Panjang`.
- Kata `end` sebagai nama partisipan atau di teks tanpa tanda kurung bisa merusak diagram; tulis `(end)` atau `[end]`.
- Aktor memanggil Entity/Control secara langsung: melanggar pola BCE.
- Return message digambar solid: seharusnya `-->>` (putus-putus).