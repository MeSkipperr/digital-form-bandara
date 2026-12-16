Description

Panduan membuat Class Diagram UML (class, atribut, operasi, visibilitas, multiplicity, relasi asosiasi/agregasi/komposisi/generalisasi/dependency/realization) dan menuliskannya dalam kode Mermaid.

Class Diagram UML dengan Mermaid

Skill ini dipakai saat diminta menjelaskan, membuat, atau memeriksa Class Diagram UML, terutama bila hasilnya ditulis dalam kode Mermaid (classDiagram).

Sumber materi: Materi 6 – Class Diagram (Ni Wayan Wisswani, ST, MT).

1. Konsep Dasar

Class Diagram memodelkan static design view sebuah sistem.

Tahap analisa: memperhatikan aturan dan tanggung jawab entitas yang menentukan perilaku sistem.
Tahap desain: menangkap struktur semua kelas yang membentuk arsitektur sistem.

Object = gambaran entitas (dunia nyata atau konsep) dengan batasan yang jelas. Jenis-jenis objek yang bisa jadi kandidat class:

Jenis objek	Contoh
Objek fisik	pesawatTelepon
Spesifikasi / deskripsi	deskripsiPesawat
Tempat	gudang
Transaksi	penjualan
Butir dalam transaksi	barangJualan
Peran	pelanggan
Wadah	pesawatTerbang
Benda yang diwadahi	penumpang
Organisasi	departemen
Kejadian	pendaratan
Proses	reservasi
Aturan / kebijakan	aturanDiskon
Katalog / rujukan	daftarPelanggan

Candidate class diambil dari kata benda yang muncul di skenario use case.

Class = spesifikasi yang bila diinstansiasi menghasilkan objek. Class menyimpan keadaan (atribut/properti) dan menawarkan layanan untuk mengubah keadaan itu (metode/operasi).

2. Struktur Class (Simbol Kotak)

Class digambar sebagai kotak dengan kompartemen:

┌──────────────────────────┐
│ MAHASISWA                │  ← 1. Nama class (+ stereotype opsional)
├──────────────────────────┤
│ + NIM : String           │
│ + NAMA : String          │  ← 2. Atribut
│ + ALAMAT : String        │
│ + TGLLAHIR : Date        │
├──────────────────────────┤
│ tambahMhs()              │
│ updateMhs()              │  ← 3. Operasi / method (behaviour)
│ hapusMhs()               │
├──────────────────────────┤
│ NIM: 2 digit pertama =   │  ← 4. Keterangan (opsional)
│ tahun, digit 3-4 = ...   │
└──────────────────────────┘
Aturan penulisan
Nama class: kata benda tunggal, diawali huruf kapital (PascalCase), mis. Mahasiswa, OrderDetail.
Atribut: visibilitas nama : Tipe → - nim : String. Class boleh tanpa atribut.
Operasi: visibilitas nama(parameter) : TipeKembali → + hitungTotal(diskon: int) : double. Class boleh tanpa operasi. Pemanggilan operasi biasanya mengubah keadaan objek.
Atribut turunan (derived) diberi garis miring: /age (dihitung dari atribut lain, mis. dari birthdate).
Cara menemukan atribut & operasi
Atribut: dari dokumentasi use case (mis. "Pemakai memasukkan nama pegawai, alamat, no KTP"), atau dari struktur basis data.
Operasi: dari kata kerja di skenario use case (mis. Kotak → pindah(), perbesar(), perkecil()).
Visibilitas (access modifier)
Simbol	Nama	Arti
+	Public	Dapat dipanggil oleh siapa saja
-	Private	Tidak dapat dipanggil dari luar class
#	Protected	Hanya class itu sendiri dan turunannya
~	Package	Class dalam paket yang sama (tambahan UML)
3. Multiplicity (Indikator Relasi)

Ditulis di ujung garis relasi, menyatakan berapa banyak objek yang terlibat.

Indikator	Arti	Contoh
0..1	Nol atau satu	
0..*	Nol atau lebih	
0..n	Nol sampai n	0..3
1	Satu dan hanya satu	
1..*	Satu atau lebih	
1..n	Satu sampai n	1..5
*	Nol atau lebih	
n	Tepat n (n > 1)	9
n..*	n atau lebih	7..*
n..m	n sampai m	3..10

Cara baca: pada relasi Mahasiswa "1..*" -- "1" Wilayah, satu Wilayah memiliki 1 atau lebih Mahasiswa, dan satu Mahasiswa berada di tepat 1 Wilayah. Angka di dekat sebuah class = jumlah objek class itu per satu objek class di seberang.

4. Jenis Relasi & Simbolnya
Relasi	Simbol UML	Arti	Contoh
Asosiasi (Association)	garis lurus ———	Satu class "mengetahui" class lain untuk melakukan kegiatan	Customer — Order
Asosiasi berarah (navigability)	garis + panah ———>	Hanya satu arah yang mengetahui	OrderDetail → Item
Agregasi (Aggregation)	belah ketupat kosong ◇ di sisi "keseluruhan"	Bagian dari kumpulan; bagian bisa hidup sendiri	Order ◇— OrderDetail
Komposisi (Composition)	belah ketupat penuh ◆ di sisi "keseluruhan"	Bagian mati bila keseluruhan dihapus (di slide ditulis "Kunci Gabungan / Composite")	Rumah ◆— Ruangan
Generalisasi / Turunan (Inheritance)	garis + segitiga kosong △ menunjuk ke superclass	Spesialisasi/generalisasi, "adalah sebuah"	Cash, Check, Credit → Payment
Dependency	garis putus-putus + panah terbuka - - ->	Satu class memakai class lain sementara	Laporan ⇢ Printer
Realization	garis putus-putus + segitiga kosong - - -▷	Class mengimplementasikan interface	Mobil ⇢▷ «interface» Kendaraan

Elemen wajib setiap class diagram: class, association, multiplicity. Navigability (arah) dan role (nama peran) bersifat opsional.

5. Class Diagram dalam Mermaid
5.1 Kerangka dasar
Mahasiswa
+String nim
+String nama
+String alamat
+Date tglLahir
+tambahMhs()
+updateMhs()
+hapusMhs()
+selectWly(kdPos) : String
Kode Mermaid	Arti di class diagram
classDiagram	Baris pertama: menyatakan diagram ini class diagram
class Mahasiswa { ... }	Kotak class bernama Mahasiswa
+String nim	Atribut public nim bertipe String (kompartemen atribut). Boleh juga +nim : String
+tambahMhs()	Ada tanda () → masuk kompartemen operasi
+selectWly(kdPos) String	Operasi dengan parameter kdPos dan tipe kembali String
- / # / ~ di depan anggota	Private / protected / package
+hitung()$	$ di akhir → anggota static (digaris bawah)
+gambar()*	* di akhir → operasi abstract (miring)
List~String~ daftar	Tipe generik → List<String>

Cara alternatif (satu baris per anggota):

Mahasiswa : +String nim
Mahasiswa : +tambahMhs()
5.2 Nama class berisi spasi / label
Medical History

MedicalHistory = id yang dipakai di relasi; "Medical History" = teks yang tampil.

5.3 Stereotype / anotasi
«interface»
Kendaraan
+jalan()
«abstract»
Payment
+float amount

<<interface>>, <<abstract>>, <<enumeration>>, <<service>> → tampil sebagai stereotype di atas nama class.

5.4 Relasi

Format umum: ClassA "multA" <panah> "multB" ClassB : label

Kode Mermaid	Simbol UML	Relasi
A -- B	garis lurus	Asosiasi (tanpa arah)
A --> B	garis + panah	Asosiasi berarah (A tahu B)
A <|-- B	segitiga di A	Generalisasi: B turunan dari A
B --|> A	segitiga di A	Sama, ditulis dari sisi anak
A o-- B	◇ di A	Agregasi: A keseluruhan, B bagian
A *-- B	◆ di A	Komposisi: A keseluruhan, B bagian
A ..> B	putus-putus + panah	Dependency: A memakai B
A ..|> B	putus-putus + segitiga di B	Realization: A mengimplementasikan B
A .. B	putus-putus tanpa kepala	Link putus-putus

Catatan: simbol (<|, o, *) menempel di sisi class yang ditulis di sebelahnya. Order o-- OrderDetail → belah ketupat di Order.

Multiplicity dan label:

places
line item
1
1
0..*
0..*
1..*
1
Customer
Order
OrderDetail
Item
"1" di kiri panah → multiplicity di ujung Customer.
"0..*" di kanan panah → multiplicity di ujung Order.
: places → nama asosiasi/role di tengah garis.
5.5 Catatan (keterangan)
Mahasiswa
NIM: 2 digit pertama = tahun,\ndigit 3-4 = angkatan, digit 5 = jenjang

Setara kompartemen Keterangan (opsional) pada slide.

5.6 Arah tata letak
classDiagram
    direction LR   %% TB (atas→bawah, default), BT, LR, RL

%% = komentar Mermaid, tidak dirender.

6. Langkah Membuat Class Diagram
Kumpulkan kandidat class dari kata benda pada skenario use case; buang yang duplikat, terlalu umum, atau hanya atribut.
Tentukan atribut setiap class (dari use case / struktur basis data) beserta tipe dan visibilitas (umumnya - private).
Tentukan operasi dari kata kerja / tanggung jawab class (umumnya + public).
Cari generalisasi: class yang punya atribut sama → buat superclass (mis. Person ← Patient, Employee).
Tentukan relasi lain: asosiasi, agregasi, komposisi, dependency.
Beri multiplicity di kedua ujung setiap asosiasi; tambahkan nama relasi/role bila perlu.
Tulis dalam Mermaid: deklarasi class dulu, lalu relasi; render dan periksa ulang arah simbol.
Checklist pemeriksaan
[ ] Setiap class punya nama yang jelas (kata benda tunggal).
[ ] Setiap atribut/operasi punya simbol visibilitas.
[ ] Segitiga generalisasi menunjuk ke superclass.
[ ] Belah ketupat agregasi/komposisi ada di sisi keseluruhan (whole).
[ ] Setiap asosiasi punya multiplicity di kedua ujung.
[ ] Nama dengan spasi memakai label class Id["Nama Tampil"], bukan spasi di id.
7. Contoh Lengkap
7.1 Transaksi Pembelian Barang (slide 15)
line item
1
1
1
0..*
0..*
1..*
1..*
1
Customer
name
address
Order
date
status
calcTax()
calcTotal()
calcTotalWeight()
«abstract»
Payment
amount
Credit
number
type
expDate
authorized()
Cash
cashTendered
Check
name
bankID
authorized()
OrderDetail
quantity
taxStatus
calcSubTotal()
calcWeight()
Item
shippingWeight
description
getPriceForQuantity()
getWeight()
7.2 Mahasiswa – Wilayah (slide 11)
1..*
1
Mahasiswa
+String nim
+String nama
+String alamat
+Date tglLahir
+tambahMhs()
+updateMhs()
+hapusMhs()
+selectWly(kdPos)
Wilayah
+String kdPos
+String nmWilayah
+tambahWly()
+updateWly()
+hapusWly()
7.3 Sistem Klinik (slide 17)
provides ▶
schedules ▶
leads to ▶
1
1
1
0..*
0..1
0..*
0..*
1..*
Person
-lastname
-firstname
-address
-phone
-birthdate
-/age
Employee
Patient
-amount
-insuranceCarrier
+makeAppointment()
+calculateLastVisit()
+changeStatus()
+providesMedicalHistory()
Medical History
-heartDisease
-highBloodPressure
-diabetes
-allergies
Nurse
Administrative Staff
dokter
-noId
pendaftaran
-time
-date
-reason
+cancelWithoutNotice()
pembayaran
-date
-amount
-purpose
+generateCancellationFee()

Arti tiap bagian kode:

Person <|-- Employee / Person <|-- Patient → Employee dan Patient adalah turunan Person (mewarisi lastname, firstname, address, phone, birthdate, age).
Employee <|-- Nurse / AdministrativeStaff / Dokter → generalisasi bertingkat; ketiganya adalah Employee, sekaligus Person.
-/age → atribut turunan (dihitung dari birthdate).
Patient "1" o-- "0..1" MedicalHistory : provides ▶ → agregasi (◇ di Patient): satu pasien punya 0 atau 1 riwayat medis.
Patient "1" -- "0..*" Pendaftaran : schedules ▶ → asosiasi: satu pasien menjadwalkan 0 atau lebih pendaftaran; tiap pendaftaran milik tepat 1 pasien.
Pendaftaran "1" -- "0..*" Pembayaran : leads to ▶ → satu pendaftaran menghasilkan 0 atau lebih pembayaran.
Dokter "0..*" -- "1..*" Pendaftaran → satu dokter menangani 1 atau lebih pendaftaran; satu pendaftaran bisa melibatkan 0 atau lebih dokter.
class Dokter["dokter"] → id Dokter dipakai di relasi, teks yang tampil tetap "dokter" seperti di slide.
8. Kesalahan Umum
Kesalahan	Perbaikan
Employee <|-- Person (terbalik)	Segitiga harus di superclass: Person <|-- Employee
OrderDetail o-- Order	Belah ketupat di sisi keseluruhan: Order o-- OrderDetail
class Medical History	Pakai id tanpa spasi + label: class MedicalHistory["Medical History"]
Multiplicity tanpa tanda kutip Customer 1 -- 0..* Order	Wajib dikutip: Customer "1" -- "0..*" Order
Operasi tanpa ()	Tanpa () Mermaid menganggapnya atribut
Nama method berspasi +make appointment()	Gunakan camelCase: +makeAppointment()