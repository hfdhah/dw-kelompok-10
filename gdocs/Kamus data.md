**Kamus Data \- Data Warehouse Pembelian**

1. Dim\_produk (SCD Tipe 2\)  
   Menyimpan informasi katalog produk yang dibeli perusahaan. Hasil denomarlisasi production\_product, production\_productmodel, production\_productsubcategory, dan production\_productcategory. Dimensi ini menerapkan SCD Tipe 2 untuk mencatat perubahan atribut produk, seperti nama produk, model, kategori, subkategori, dan biaya standar produksi (standard\_cost), sebagai versi data baru. Dengan demikian, riwayat perubahan atribut produk tetap tersimpan dan dapat dianalisis berdasarkan periode berlakunya.  
   

| Kolom | Tipe | Key | Keterangan |
| ----- | ----- | ----- | ----- |
| product\_key | INT | PK | Surrogate key, auto increment. \-1 \= Tidak diketahui.  |
| product\_id | INT | BK | ProductID dari sumber. |
| nama\_produk | VARCHAR (100) |  | Nama produk (TRIM). |
| model\_produk | VARCHAR (50) |  | Nama model; ‘Tanpa Model’ bila kosong. |
| subkategori | VARCHAR (50) |  | Nama subkategori; ‘Tanpa Kategori’ bila kosong. |
| kategori | VARCHAR (50) |  | Nama Kategori; ‘Tanpa Kategori’ bila kosong. |
| standard\_cost | DECIMAL (19,4) |  | Biaya standar produksi pada versi tersebut. |
| tgl\_mulai\_efektif | DATE |  | Awal berlakunya versi data. |
| tgl\_akhir\_efektif | DATE |  | Akhir berlakunya versi; 9999-12-31 bila masih aktif. |
| is\_current | CHAR (1) |  | ‘Y’=versi aktif, ‘N’=arsip. |

   

   Constraint dan index:

* ux\_dim\_produk\_versi (product\_id, tgl\_mulai\_efektif) mencegah versi ganda.  
* ix\_dim\_produk\_current (product\_id, is\_current) mempercepat pencarian versi aktif.

2. ## dim\_tanggal (SCD Tipe 0, dimensi waktu standar)

   Dimensi waktu kalender standar Data Warehouse yang dibangkitkan untuk periode 1 Januari 2010 sampai dengan 31 Desember 2015, dengan total 2.191 hari kalender dan tambahan satu baris khusus Tidak Diketahui sehingga menghasilkan 2.192 baris. Baris Tidak Diketahui menggunakan tanggal penanda 1900-01-01 dan tanggal\_key \= \-1. Nilai dimensi bersifat statis (SCD Tipe 0\) serta menggunakan nama hari dan bulan dalam bahasa Indonesia. 

| Kolom | Tipe | Key  | Keterangan |
| :---: | :---: | :---: | ----- |
| tanggal\_key | INT | PK | Format numerik YYYYMMDD (contoh: 20110531). Nilai \-1 \= Tidak diketahui. |
| tanggal | DATE | AK *(Unique)* | Tanggal kalender (YYYY-MM-DD). Nilai 1900-01-01 pada baris \-1. |
| tahun | INT |  | Tahun transaksi kalender (2010 s.d. 2015). |
| semester | INT |  | Semester: 1 (Januari–Juni) atau 2 (Juli–Desember). |
| kuartal | INT |  | Kuartal transaksi (angka 1 s.d. 4). |
| bulan | INT |  | Nomor urut bulan (angka 1 s.d. 12). |
| nama\_bulan | VARCHAR(15) |  | Nama bulan dalam bahasa Indonesia (Januari s.d. Desember). |
| minggu\_dalam\_tahun | INT |  | Nomor minggu dalam setahun berdasarkan standar ISO 8601 (1 s.d. 53). |
| tanggal\_dalam\_bulan | INT |  | Tanggal hari dalam bulan berjalan (angka 1 s.d. 31). |
| hari\_dalam\_minggu | INT |  | Urutan hari: 1 (Senin) s.d. 7 (Minggu). |
| nama\_hari | VARCHAR(15) |  | Nama hari dalam bahasa Indonesia (Senin s.d. Minggu). |
| is\_akhir\_pekan | BOOLEAN |  | Penanda akhir pekan: 1 untuk hari Sabtu dan Minggu, 0 untuk hari kerja. |

   Index: ux\_dim\_tanggal\_tanggal (tanggal), ix\_dim\_tanggal\_tahun\_bulan (tahun, bulan). 

3. dim\_vendor (SCD Tipe 1\)  
   Profil pemasok mitra, bersumber dari purchasing\_vendor. Perubahan menimpa data lama (overwrite).   
   

| Kolom | Tipe  | Key  | Keterangan |
| ----- | ----- | ----- | ----- |
| vendor\_key | INT | PK | Surrogate key. \-1 \= Tidak diketahui.  |
| vendor\_id | INT | BK | BusinessEntityID vendor. |
| nomor\_akun | VARCHAR (30) |  | Nomor Akun (TRIM). |
| nama\_vendor | VARCHAR (100) |  | Nama perusahaan vendor (TRIM). |
| rating\_kredit | INT |  | Peringkat kredit skala 1–5 (NULL pada baris \-1).  |
| aktif\_flag | CHAR (1) |  | '1' \= aktif, '0' \= nonaktif.  |

   Index: ux\_dim\_vendor\_bk (vendor\_id), unik. 

4. dim\_metode\_kirim (SCD Tipe 1\)  
   Master jasa ekspedisi dari purchasing\_shipmethod.   
   

| Kolom | Tipe | Key | Keterangan  |
| ----- | ----- | ----- | ----- |
| metode\_kirim\_key | INT | PK | Surrogate key. \-1 \= Tidak diketahui.  |
| ship\_method\_id | INT | BK | ShipMethodID dari sumber.  |
| nama\_metode\_kirim | VARCHAR(50) |  | Nama metode, contoh CARGO TRANSPORT. |
| tarif\_dasar | DECIMAL(19,4) |  | Biaya dasar pengiriman. |

   Index: ux\_dim\_metode\_kirim\_bk (ship\_method\_id), unik. 

5. dim\_karyawan(SCD Tipe 1\)  
   Staf bagian pengadaan, dari humanresources\_employee digabung dengan person\_person.   
   

| Kolom | Tipe | Key | Keterangan  |
| ----- | ----- | ----- | ----- |
| karyawan\_key | INT  | PK | Surrogate key. \-1 \= Tidak diketahui.  |
| employee\_id | INT | BK | BusinessEntityID karyawan.  |
| nama\_karyawan | VARCHAR(100) |  | CONCAT(FirstName, ' ', LastName).  |
| jabatan | VARCHAR(50) |  | Contoh: Buyer, Purchasing Manager.  |

   Index: ux\_dim\_karyawan\_bk (employee\_id), unik. 

6. fact\_pembelian  
   **Grain:** satu baris \= satu baris detail purchase order. Sumber: purchasing\_purchaseorderdetail digabung purchasing\_purchaseorderheader (pod.PurchaseOrderID \= poh.PurchaseOrderID).

| Kolom | Tipe  | Key  | Sifat | Keterangan  |
| :---: | :---: | :---: | :---: | ----- |
| pembelian\_key | BIGINT | PK | Dimensi | Auto increment.  |
| tanggal\_key | INT | FK → dim\_tanggal  | Dimensi | Dari OrderDate (format YYYYMMDD). |
| produk\_key | INT | FK → dim\_produk  | Dimensi | Lookup SCD2: OrderDate di antara tgl\_mulai\_efektif dan tgl\_akhir\_efektif. |
| vendor\_key | INT | FK → dim\_vendor  | Dimensi | Lookup VendorID \= vendor\_id. |
| metode\_kirim\_key | INT | FK → dim\_metode\_kirim | Dimensi | Lookup ShipMethodID \= ship\_method\_id. |
| karyawan\_key | INT | FK → dim\_karyawan | Dimensi | Lookup EmployeeID \= employee\_id. |
| purchase\_order\_id | INT | DD | Degenerate  | Nomor PO (audit).  |
| purchase\_order\_detail\_id | INT | DD | Degenerate  | ID baris item PO.  |
| jumlah\_dipesan | INT |  | Measure aditif | Kuantitas dipesan (OrderQty).  |
| jumlah\_diterima | DECIMAL(10,2) |  | Measure aditif | Kuantitas diterima gudang (ReceivedQty).  |
| jumlah\_ditolak | DECIMAL(10,2) |  | Measure aditif | Kuantitas rusak/ditolak (RejectedQty). |
| harga\_satuan | DECIMAL(19,4) |  | Measure non-aditif | Harga per unit; tidak boleh dijumlahkan antar transaksi.  |
| nilai\_pembelian | DECIMAL(19,4) |  | Measure aditif | LineTotal \= OrderQty × UnitPrice.  |
| selisih\_hari\_kirim | INT |  | Measure smi-aditif | DATEDIFF(ShipDate, DueDate); \> 0 berarti terlambat. NULL bila tanggal tidak tersedia.  |

Constraint dan index:

* ux\_fact\_pembelian\_grain (purchase\_order\_id, purchase\_order\_detail\_id) menjaga grain unik.  
* Index ix\_fact\_\* dipasang pada kelima kolom foreign key.  
* Foreign key fk\_fact\_\* menghubungkan ke kelima dimensi.

