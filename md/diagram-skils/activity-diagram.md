---
name: activity-diagram
description: Pengetahuan UML Activity Diagram (simbol, aturan, swimlane, fork/join) dan cara membuatnya dengan kode Mermaid. Gunakan saat diminta membuat, menjelaskan, atau memeriksa activity diagram.
---

# Activity Diagram (UML) + Mermaid

## 1. Pengertian

- Activity diagram **memodelkan alur kerja (workflow)**, yaitu urutan aktivitas pada suatu proses.
- Dibuat untuk **menggambarkan aktivitas aktor** (dan sistem).
- Dipakai untuk memperlihatkan **urutan aktivitas proses bisnis**.
- Dibuat **berdasarkan satu atau beberapa use case** pada use case diagram. Biasanya satu use case = satu activity diagram.

## 2. Simbol dan Aturannya

| Simbol | Bentuk | Fungsi | Aturan |
|---|---|---|---|
| **Start state / Start point** | Lingkaran hitam penuh ● | Menandai awal workflow | **Hanya ada SATU** start state dalam satu workflow |
| **End state / End point** | Lingkaran hitam di dalam lingkaran (bullseye) ◉ | Menandai akhir workflow | **Boleh lebih dari satu** end state |
| **Aktivitas (Activity)** | Persegi panjang bersudut bulat | Satu pekerjaan/tugas dalam workflow | Nama **diawali kata kerja, diakhiri kata benda**, mis. "Masukkan PIN", "Cek saldo" |
| **State transition** | Garis solid dengan panah → | Menunjukkan aktivitas berikutnya setelah aktivitas sebelumnya | Arah panah = arah alur; setiap aktivitas punya transisi masuk dan keluar |
| **Decision (Keputusan)** | Belah ketupat / diamond ◇ | Titik dengan kemungkinan transisi berbeda sesuai kondisi | Setiap cabang keluar diberi **guard expression** dalam kurung siku, mis. `[PIN valid]` dan `[PIN tidak valid]`; kondisi harus saling lepas dan lengkap |
| **Merge** | Diamond ◇ (banyak masuk, satu keluar) | Menyatukan kembali cabang-cabang dari decision | Tanpa guard; hanya satu cabang yang benar-benar tiba |
| **Fork (Percabangan)** | Batang tebal hitam (solid bar), 1 masuk → banyak keluar | Memecah alur menjadi beberapa aktivitas **paralel** (berjalan bersamaan) | Aktivitas setelah fork berjalan serentak, bukan memilih salah satu |
| **Join (Penggabungan)** | Batang tebal hitam, banyak masuk → 1 keluar | Menggabungkan hasil aktivitas paralel dari fork | Alur lanjut setelah **semua** cabang paralel selesai; setiap fork sebaiknya ditutup join |
| **Swimlane** | Kolom/lajur berjudul | Mengelompokkan aktivitas berdasarkan **siapa yang bertanggung jawab** | Objek lajur bisa **aktor atau sistem** (mis. Customer, Mesin ATM, Bank); tiap aktivitas ditempatkan di lajur pelakunya |

### Beda Decision vs Fork

- **Decision** (diamond): memilih **salah satu** jalur berdasarkan kondisi.
- **Fork** (batang hitam): menjalankan **semua** jalur secara **bersamaan**.
- Pasangannya: decision ↔ merge (diamond), fork ↔ join (batang).

## 3. Langkah Membuat Activity Diagram

1. Pilih use case yang akan dimodelkan.
2. Tentukan pihak yang terlibat (aktor dan sistem), lalu jadikan **swimlane**.
3. Letakkan **satu start state** di lajur pihak yang memulai proses.
4. Tulis aktivitas berurutan (kata kerja + kata benda) di lajur pelakunya.
5. Hubungkan dengan **transisi** (panah).
6. Tambahkan **decision** di setiap titik kondisi, dengan guard `[...]` di setiap cabang. Satukan kembali dengan **merge** bila perlu.
7. Gunakan **fork/join** untuk aktivitas yang berjalan paralel.
8. Akhiri dengan **end state** (boleh lebih dari satu).
9. Periksa daftar cek di bagian 6.

## 4. Membuat Activity Diagram dengan Mermaid

Mermaid tidak punya tipe "activity diagram" khusus, jadi gunakan **`flowchart`** dengan bentuk yang meniru simbol UML. Bentuk `@{ shape: ... }` butuh **Mermaid v11.3+** (mermaid.live, GitHub, dan Obsidian versi baru sudah mendukung).

### Kamus: kode Mermaid → arti di activity diagram

| Kode Mermaid | Arti di Activity Diagram |
|---|---|
| `flowchart TB` | Membuka diagram; `TB` = alur dari atas ke bawah (`LR` = kiri ke kanan) |
| `S@{ shape: f-circ, label: "start" }` | **Start state** (lingkaran kecil hitam penuh) |
| `E@{ shape: fr-circ, label: "end" }` | **End state** (lingkaran berbingkai / bullseye) |
| `A1(["Masukkan PIN"])` | **Aktivitas** (kotak sudut bulat) |
| `D1{"PIN valid?"}` | **Decision** (diamond) |
| `M1{ }` | **Merge** (diamond kosong) |
| `F1@{ shape: fork, label: "fork" }` | **Fork** (batang tebal) |
| `J1@{ shape: fork, label: "join" }` | **Join** (bentuk sama dengan fork, dibedakan oleh jumlah panah masuk/keluar) |
| `A --> B` | **State transition** (panah solid) |
| `D1 -->\|"[PIN valid]"\| A3` | Transisi dengan **guard expression**. Pakai tanda kutip agar `[ ]` tidak dianggap sintaks |
| `subgraph CUS["Customer"] ... end` | **Swimlane** untuk aktor/sistem "Customer" |
| `direction TB` (di dalam subgraph) | Arah alur di dalam swimlane |
| `classDef solid fill:#000,stroke:#000` + `class F1,J1 solid` | Menghitamkan batang fork/join sesuai notasi UML. Jangan terapkan ke end state karena cincin bullseye-nya akan hilang |
| `%% komentar` | Komentar, tidak ikut digambar. Tulis di **baris sendiri**; komentar di ujung baris kode membuat error |

### Template dasar (tanpa swimlane)

```mermaid
flowchart TB
    %% start state
    S@{ shape: f-circ, label: "start" }
    %% aktivitas
    A1(["Masukkan kartu"])
    %% decision
    D1{"PIN valid?"}
    %% fork
    F1@{ shape: fork, label: "fork" }
    A2(["Cetak struk"])
    A3(["Keluarkan uang"])
    %% join
    J1@{ shape: fork, label: "join" }
    %% end state
    E1@{ shape: fr-circ, label: "end" }
    %% end state ke-2 (boleh >1)
    E2@{ shape: fr-circ, label: "end" }

    S --> A1 --> D1
    D1 -->|"[ya]"| F1
    D1 -->|"[tidak]"| E2
    F1 --> A2
    F1 --> A3
    A2 --> J1
    A3 --> J1
    J1 --> E1

    classDef solid fill:#000,stroke:#000
    class F1,J1 solid
```

### Contoh lengkap dengan swimlane: Tarik Tunai ATM

Ini contoh dari materi dengan tiga swimlane: Customer, Mesin ATM, dan Bank.

```mermaid
flowchart TB
    subgraph CUS["Customer"]
        S@{ shape: f-circ, label: "start" }
        A1(["Masukkan kartu"])
        A2(["Masukkan PIN"])
        A3(["Masukkan jumlah"])
        F1@{ shape: fork, label: "fork" }
        A4(["Ambil uang"])
        A9(["Ambil kartu"])
        E@{ shape: fr-circ, label: "end" }
    end
    subgraph ATM["Mesin ATM"]
        J1@{ shape: fork, label: "join" }
        M1{ }
        A7(["Tampilkan saldo"])
        M2{ }
        A8(["Keluarkan kartu"])
    end
    subgraph BANK["Bank"]
        A5(["Otorisasi PIN"])
        D1{"PIN valid?"}
        A6(["Cek saldo rekening"])
        D2{"Saldo cukup?"}
        A10(["Debit rekening"])
    end

    S --> A1 --> A2 --> A5 --> D1
    D1 -->|"[PIN valid]"| A3
    D1 -->|"[PIN tidak valid]"| M2
    A3 --> A6 --> D2
    D2 -->|"[saldo >= jumlah]"| F1
    D2 -->|"[saldo < jumlah]"| M1
    F1 --> A4
    F1 --> A10
    A4 --> J1
    A10 --> J1
    J1 --> M1 --> A7 --> M2 --> A8 --> A9 --> E

    classDef solid fill:#000,stroke:#000
    class F1,J1 solid
```

Cara membaca alurnya: Customer memasukkan kartu dan PIN, lalu Bank mengotorisasi PIN. Bila PIN tidak valid, alur melompat ke merge M2 lalu kartu dikeluarkan. Bila valid, Customer memasukkan jumlah dan Bank mengecek saldo. Saldo cukup memicu **fork**, sehingga "Ambil uang" dan "Debit rekening" berjalan paralel lalu disatukan oleh **join**. Saldo kurang langsung ke merge M1. Setelah itu saldo ditampilkan, kartu dikeluarkan, Customer mengambil kartu, dan proses berakhir.

### Versi kompatibel (Mermaid lama, tanpa `@{ shape }`)

```mermaid
flowchart TB
    S(( )):::start --> A1("Masukkan kartu")
    A1 --> D1{"PIN valid?"}
    D1 -->|"[ya]"| F1[ ]:::bar
    D1 -->|"[tidak]"| E1((( ))):::stop
    F1 --> A2("Cetak struk")
    F1 --> A3("Keluarkan uang")
    A2 --> J1[ ]:::bar
    A3 --> J1
    J1 --> E2((( ))):::stop
    classDef start fill:#000,stroke:#000
    classDef stop fill:#000,stroke:#000,stroke-width:3px
    classDef bar fill:#000,stroke:#000,font-size:2px
```

`(( ))` = start, `((( )))` = end (lingkaran ganda), `[ ]:::bar` = fork/join. Hasilnya kurang presisi (bar tampil seperti kotak kecil), jadi pakai versi `@{ shape }` bila memungkinkan.

## 5. Keterbatasan Mermaid

- **Swimlane hanya didekati dengan `subgraph`**. Mermaid tidak menjamin lajur tampil berdampingan rapi seperti kolom UML; dengan `TB` lajur bisa tersusun bertumpuk. Coba `flowchart LR` + `direction TB` di tiap subgraph jika ingin lajur berdampingan, atau gunakan PlantUML (`|Customer|`) bila swimlane harus rapi.
- Fork dan join memakai bentuk yang sama (`shape: fork`); perbedaannya hanya dari arah panah.
- Beri ID node pendek dan unik (A1, D1, F1, ...). Label dengan karakter khusus (`[ ] < > ?`) dibungkus tanda kutip `"..."`.

## 6. Daftar Cek Sebelum Selesai

- [ ] Tepat **satu** start state.
- [ ] Minimal satu end state; semua jalur berakhir di end state.
- [ ] Nama aktivitas berpola **kata kerja + kata benda**.
- [ ] Setiap decision punya guard `[...]` di semua cabang keluarnya, dan kondisinya lengkap.
- [ ] Cabang decision disatukan dengan merge bila alur bertemu lagi.
- [ ] Setiap fork punya join yang menutupnya.
- [ ] Setiap aktivitas berada di swimlane pelakunya (aktor/sistem).
- [ ] Diagram sesuai dengan use case yang dimodelkan.