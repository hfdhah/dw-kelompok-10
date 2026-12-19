Berikut adalah 6 pengujian query MDX untuk menjawab pertanyaan bisnis:

1. **Pengujian 1: Rasio Penolakan Barang per Vendor per Tahun**  
- Pertanyaan:  Vendor mana yang memiliki rasio penolakan barang tertinggi per tahun?   
- Dimensi: Vendor, Waktu (Tahun)  
- Measure: Jumlah Dipesan, Jumlah Ditolak, Presentase Penolakan  
    
  Kueri MDX:  
  SELECT   
      NON EMPTY {  
          \[Measures\].\[Jumlah Dipesan\],   
          \[Measures\].\[Jumlah Ditolak\],   
          \[Measures\].\[Persentase Penolakan\]  
      } ON COLUMNS,  
      NON EMPTY Crossjoin(  
          \[Waktu.New Hierarchy 0\].\[Tahun\].Members,   
          \[Vendor.New Hierarchy 0\].\[Vendor\].Members  
      ) ON ROWS  
  FROM \[Cube Pembelian\]  
    
- Bagian ON COLUMNS: Menaruh 3 ukuran kuantitatif pada kolom, yaitu kuantitas yang dipesan, kuantitas yang ditolak, dan hasil bagi persentase penolakannya (*calculated member*).  
- Bagian ON ROWS dengan Crossjoin: Memasangkan setiap elemen Tahun dengan Nama Vendor pada baris secara berurutan.  
- Klausa NON EMPTY: Menyaring dan membuang baris vendor yang tidak memiliki transaksi pada tahun tertentu agar tabel hasil ringkas dan rapi.  
    
    
  Kueri SQL:  
  SELECT   
      t.tahun,  
      v.nama\_vendor,  
      SUM(f.jumlah\_dipesan) AS jumlah\_dipesan,  
      SUM(f.jumlah\_ditolak) AS jumlah\_ditolak,  
      ROUND((SUM(f.jumlah\_ditolak) / SUM(f.jumlah\_dipesan)) \* 100, 2\) AS persentase\_penolakan  
  FROM fact\_pembelian f  
  JOIN dim\_tanggal t ON f.tanggal\_key \= t.tanggal\_key  
  JOIN dim\_vendor v ON f.vendor\_key \= v.vendor\_key  
  WHERE f.jumlah\_ditolak \> 0  
  GROUP BY t.tahun, v.nama\_vendor  
  ORDER BY t.tahun, persentase\_penolakan ASC;  
    
- SELECT: Mengambil tahun dan vendor, lalu menghitung total barang dipesan, barang ditolak, serta rasio penolakannya (SUM(ditolak) / SUM(dipesan)) \* 100\.  
- JOIN: Menghubungkan tabel fakta dengan dim\_tanggal dan dim\_vendor.  
- WHERE f.jumlah\_ditolak \> 0: Menyaring hanya transaksi yang memiliki riwayat barang ditolak agar fokus pada vendor yang bermasalah.  
- GROUP BY & ORDER BY: Mengelompokkan per tahun dan vendor serta mengurutkan dari rasio penolakan dari A-Z.  
    
<img width="470" height="258" alt="image" src="https://github.com/user-attachments/assets/352b9c3f-8a6d-40bb-b99f-62fe1b7a7c8a" />
<img width="344" height="261" alt="image" src="https://github.com/user-attachments/assets/95ea563c-0b35-4f82-a67e-6c288acaa147" />

    
  Hasil MDX dan SQL menghasilkan nilai yang identik. Pada tahun 2011, vendor Compete, Inc. dan Bloomington Multisport memiliki rasio penolakan sebesar 100% (seluruh barang pesanan ditolak saat inspeksi gudang), disusul American Bicycles and Wheels sebesar 33,33%. Informasi ini menjadi bukti kuantitatif bagi manajemen pengadaan untuk mengevaluasi kualitas kontrol pemasok dan mempertimbangkan pemutusan kerja sama. 


2. **Pengujian 2: Tren Pengeluaran Nilai Pembelian per Subkategori Produk**  
- Pertanyaan Bisnis 2: Bagaimana tren total nilai pembelian per subkategori produk setiap kuartal?  
- Dimensi: Produk (Subkategori), Waktu (Tahun & Kuartal)  
- Measure: Nilai Pembelian  
    
  Kueri MDX:  
  SELECT   
      NON EMPTY \[Measures\].\[Nilai Pembelian\] ON COLUMNS,  
      NON EMPTY \[Produk.New Hierarchy 0\].\[Produk\].Members ON ROWS  
  FROM \[Cube Pembelian\]  
  WHERE (\[Waktu.New Hierarchy 0\].\[2013\].\[3\])  
- ON COLUMNS: Menaruh sumbu waktu kuartal per tahun secara horizontal (anggota level Kuartal sudah otomatis mencakup tahunnya, seperti \[2013\].\[1\], \[2013\].\[2\], dst).  
- ON ROWS: Menampilkan daftar seluruh nama produk sebagai baris ke bawah.  
- WHERE (\[Measures\].\[Nilai Pembelian\]): Mengiris kubus untuk mengisi perpotongan antara produk dan kuartal dengan angka nominal uang belanja.

Kueri SQL:  
SELECT   
    p.nama\_produk,  
    ROUND(SUM(f.nilai\_pembelian), 2\) AS total\_nilai\_pembelian  
FROM fact\_pembelian f  
JOIN dim\_tanggal t ON f.tanggal\_key \= t.tanggal\_key  
JOIN dim\_produk p ON f.produk\_key \= p.produk\_key  
WHERE t.tahun \= 2013 AND t.kuartal \= 3  
GROUP BY p.nama\_produk  
ORDER BY p.nama\_produk ASC;

- SELECT ... SUM(f.nilai\_pembelian): Menghitung akumulasi nilai belanja rupiah per produk.  
- JOIN: Menghubungkan tabel fakta dengan dim\_tanggal dan dim\_produk.  
- WHERE t.tahun \= 2013 AND t.kuartal \= 3: Menyaring transaksi pada Kuartal 3 Tahun 2013 untuk memudahkan pencocokan baris teratas.  
- GROUP BY & LIMIT 5: Mengelompokkan per produk dan mengambil 5 produk dengan serapan anggaran belanja terbesar.

<img width="353" height="265" alt="image" src="https://github.com/user-attachments/assets/935be999-d7cd-4feb-a74b-72cb988721d6" />
<img width="352" height="191" alt="image" src="https://github.com/user-attachments/assets/72099053-1fb5-4ed4-9e92-8e22bb90be9d" />

  Pengeluaran belanja terbesar pada Kuartal 3 Tahun 2013 dialokasikan untuk pengadaan komponen vital sepeda, seperti HL Crankarm (Rp 465.719,10) dan ML Mountain Pedal (Rp 424.947,60). Manajemen keuangan dapat memanfaatkan tren ini untuk merencanakan arus kas belanja sebelum memasuki kuartal puncak. 

3. **Pengujian 3: Analisis Ketepatan Waktu Pengiriman per Metode Kirim**  
- Pertanyaan Bisnis 3: Metode kirim mana yang paling sering melebihi batas waktu (due date) per tahun?  
- Dimensi: Metode Kirim, Waktu (Tahun)  
- Measure: Keterlambatan Kirim (Rata-rata hari keterlambatan)

	  
Kueri MDX:  
SELECT   
    NON EMPTY \[Waktu.New Hierarchy 0\].\[Tahun\].Members ON COLUMNS,  
    NON EMPTY \[Metode Kirim.New Hierarchy 0\].\[Metode Kirim\].Members ON ROWS  
FROM \[Cube Pembelian\]  
WHERE (\[Measures\].\[Keterlambatan Kirim\])

- ON COLUMNS: Menaruh dimensi Tahun pada sumbu kolom untuk memantau performa tahunan.  
- ON ROWS: Menaruh pilihan opsi armada pengiriman (*ship method*) pada sumbu baris.  
- WHERE (\[Measures\].\[Keterlambatan Kirim\]): Menghitung rata-rata nilai selisih hari pengiriman (ShipDate \- DueDate).

  Kueri SQL:

SELECT   
    t.tahun,  
    m.nama\_metode\_kirim,  
    ROUND(AVG(f.selisih\_hari\_kirim), 2\) AS rata\_rata\_keterlambatan\_hari  
FROM fact\_pembelian f  
JOIN dim\_tanggal t ON f.tanggal\_key \= t.tanggal\_key  
JOIN dim\_metode\_kirim m ON f.metode\_kirim\_key \= m.metode\_kirim\_key  
GROUP BY t.tahun, m.nama\_metode\_kirim  
ORDER BY t.tahun ASC, m.nama\_metode\_kirim ASC;  
	

- SELECT ... AVG(f.selisih\_hari\_kirim): Menghitung rata-rata dari kolom selisih hari kedatangan barang.  
- JOIN: Menghubungkan tabel fakta dengan dim\_tanggal dan dim\_metode\_kirim.  
- GROUP BY: Mengelompokkan rata-rata keterlambatan per tahun dan per metode kirim.  
- ORDER BY: Mengurutkan dari metode kirim yang paling lambat ke paling cepat.

<img width="323" height="244" alt="image" src="https://github.com/user-attachments/assets/43491af7-66f9-48f1-b7e6-61797f54830a" />
<img width="324" height="175" alt="image" src="https://github.com/user-attachments/assets/87597968-369e-4a84-a113-51e88f5e12f3" />
  Rata-rata selisih hari pengiriman bernilai negatif (-5,00 hari pada 2011–2013 dan \-5,69 hari pada 2014 untuk armada laut). Angka negatif berarti pengiriman tiba 5 hari lebih cepat dari batas janji tanggal jatuh tempo (*due date*). Seluruh armada logistik rekanan memiliki performa ketepatan waktu yang sangat prima. 

4. **Pengujian 4: Volume Pembelian Tertinggi per Kuartal**  
- Pertanyaan Bisnis 4: Produk apa yang paling banyak dibeli (qty) per kuartal?  
- Dimensi: Produk, Waktu (Kuartal 3 Tahun 2013\)  
- Measure: Jumlah Dipesan

	Kueri MDX:  
SELECT   
    NON EMPTY \[Measures\].\[Jumlah Dipesan\] ON COLUMNS,  
    NON EMPTY \[Produk.New Hierarchy 0\].\[Produk\].Members ON ROWS  
FROM \[Cube Pembelian\]  
WHERE (\[Waktu.New Hierarchy 0\].\[2013\].\[3\])

- ON COLUMNS: Menaruh metrik volume kuantitas pesanan barang.  
- ON ROWS: Menampilkan rincian seluruh nama produk pada baris.  
- WHERE (\[Waktu.New Hierarchy 0\].\[2013\].\[3\]): Mengiris kubus secara spesifik hanya pada Tahun 2013 Kuartal 3\.  
    
  Kueri SQL:  
  SELECT   
      p.nama\_produk,  
      SUM(f.jumlah\_dipesan) AS total\_qty\_dipesan  
  FROM fact\_pembelian f  
  JOIN dim\_tanggal t ON f.tanggal\_key \= t.tanggal\_key  
  JOIN dim\_produk p ON f.produk\_key \= p.produk\_key  
  WHERE t.tahun \= 2013 AND t.kuartal \= 3  
  GROUP BY p.nama\_produk  
  ORDER BY p.nama\_produk ASC;  
    
- SELECT ... SUM(f.jumlah\_dipesan): Menjumlahkan seluruh unit fisik pesanan per produk.  
- JOIN: Menghubungkan tabel fakta dengan dim\_tanggal dan dim\_produk.  
- WHERE: Membatasi transaksi hanya pada Tahun 2013 Kuartal 3\.  
- GROUP BY & LIMIT 5: Mengelompokkan per nama produk dan mengambil 5 produk dengan pesanan terbanyak.
<img width="353" height="266" alt="image" src="https://github.com/user-attachments/assets/8e8b88ce-5015-4ce9-ad35-e7d271401194" />
<img width="349" height="190" alt="image" src="https://github.com/user-attachments/assets/43684340-fe14-4575-891f-278e1706ad12" />
  Pada Kuartal 3 Tahun 2013, lima produk dengan pesanan terbanyak dipimpin oleh HL Crankarm (9.900 unit), disusul LL Mountain Rim, ML Mountain Pedal, HL Spindle/Axle, dan LL Mountain Pedal masing-masing sebesar 8.800 unit. Manajer logistik gudang dapat mempersiapkan kapasitas ruang simpan untuk menampung lonjakan fisik barang tersebut. 

5. **Pengujian 5: Dominasi Vendor pada Pengadaan Produk Tertentu**  
- Pertanyaan Bisnis 5: Vendor mana yang mendominasi total nilai pembelian untuk pengadaan produk tertentu?  
- Dimensi: Vendor, Produk (Produk: 'HL Crankarm')  
- Measure: Nilai Pembelian  
    
  Kueri MDX:  
  SELECT   
      NON EMPTY \[Measures\].\[Nilai Pembelian\] ON COLUMNS,  
      NON EMPTY \[Vendor.New Hierarchy 0\].\[Vendor\].Members ON ROWS  
  FROM \[Cube Pembelian\]  
  WHERE (\[Produk.New Hierarchy 0\].\[HL Crankarm\])  
    
- ON COLUMNS: Menampilkan metrik akumulasi nilai uang belanja (*Nilai Pembelian*).  
- ON ROWS: Menampilkan daftar nama vendor rekanan secara vertikal.  
- WHERE (\[Produk.New Hierarchy 0\].\[HL Crankarm\]): Memotong kubus untuk hanya menghitung transaksi pengadaan produk HL Crankarm.  
    
  Kueri SQL:  
  SELECT   
      p.nama\_produk,  
      v.nama\_vendor,  
      ROUND(SUM(f.nilai\_pembelian), 2\) AS total\_nilai\_pembelian  
  FROM fact\_pembelian f  
  JOIN dim\_produk p ON f.produk\_key \= p.produk\_key  
  JOIN dim\_vendor v ON f.vendor\_key \= v.vendor\_key  
  WHERE p.nama\_produk \= 'HL Crankarm'  
  GROUP BY p.nama\_produk, v.nama\_vendor  
  ORDER BY total\_nilai\_pembelian ASC;  
    
- SELECT ... SUM(f.nilai\_pembelian): Mengambil nama produk, nama vendor, dan menjumlahkan total nominal uang belanja.  
- JOIN: Menghubungkan tabel fakta dengan dim\_produk dan dim\_vendor.  
- WHERE p.nama\_produk \= 'HL Crankarm': Menyaring khusus transaksi untuk produk HL Crankarm.  
- GROUP BY & ORDER BY: Mengelompokkan per vendor dan mengurutkan dari nilai transaksi terbesar.

<img width="353" height="265" alt="image" src="https://github.com/user-attachments/assets/2186b034-4562-4098-ad36-3553503211e5" />
<img width="324" height="170" alt="image" src="https://github.com/user-attachments/assets/dab6be15-94f2-431c-9d4a-ab95db7cef94" />
Pemasok yang paling mendominasi pasokan suku cadang HL Crankarm adalah West Junction Cycles dengan total nilai belanja mencapai Rp 1.276.563,75, disusul Vision Cycles, Inc. (Rp 1.068.837,00) dan Proseware, Inc. (Rp 1.013.397,00). Terlihat adanya pembagian pasokan yang sehat ke tiga vendor utama sehingga memitigasi risiko ketergantungan pemasok tunggal (*single supplier risk*). 


6. **Pengujian 6: Karyawan (Buyer) dengan Penanganan Nilai Pembelian Terbesar**  
- Pertanyaan Bisnis 6: Karyawan (buyer) mana yang menangani nilai pembelian terbesar per tahun?  
- Dimensi: Karyawan, Waktu (Tahun)  
- Measure: Nilai Pembelian  
    
  Kueri MDX:  
  SELECT   
      NON EMPTY \[Measures\].\[Nilai Pembelian\] ON COLUMNS,  
      NON EMPTY \[Karyawan.New Hierarchy 0\].\[Karyawan\].Members ON ROWS  
  FROM \[Cube Pembelian\]  
  WHERE (\[Waktu.New Hierarchy 0\].\[2011\])  
    
- ON COLUMNS: Menaruh periode Tahun pada kolom secara horizontal.  
- ON ROWS: Menaruh nama staf bagian pengadaan (*buyer*) pada baris ke bawah.  
- WHERE (\[Measures\].\[Nilai Pembelian\]): Mengisi tabel dengan total nilai uang belanja yang ditangani oleh masing-masing staf pembeli.  
    
  Kueri SQL:  
  SELECT   
      k.nama\_karyawan,  
      ROUND(SUM(f.nilai\_pembelian), 2\) AS total\_nilai\_pembelian  
  FROM fact\_pembelian f  
  JOIN dim\_tanggal t ON f.tanggal\_key \= t.tanggal\_key  
  JOIN dim\_karyawan k ON f.karyawan\_key \= k.karyawan\_key  
  WHERE t.tahun \= 2011  
  GROUP BY k.nama\_karyawan  
  ORDER BY k.nama\_karyawan ASC;  
    
- SELECT ... SUM(f.nilai\_pembelian): Mengambil tahun, nama staf pembeli, dan menghitung total dana belanja yang mereka kelola.  
- JOIN: Menghubungkan tabel fakta dengan dim\_tanggal dan dim\_karyawan.  
- WHERE t.tahun \= 2013: Memfilter transaksi khusus pada tahun 2013\.  
- GROUP BY & LIMIT 5: Mengelompokkan per karyawan dan mengambil 5 karyawan dengan penanganan belanja terbesar.

<img width="324" height="275" alt="image" src="https://github.com/user-attachments/assets/876a612a-199e-47b3-a19c-ac988f2740c8" />
<img width="323" height="173" alt="image" src="https://github.com/user-attachments/assets/31994a81-ca73-4496-95fd-b78c4c89f23d" />

Pada tahun 2013, staf pengadaan yang mengelola perputaran dana belanja terbesar adalah Linda Meisner sebesar Rp 2.084.206,40, diikuti oleh Reinout Hillmann (Rp 1.986.722,26) dan Frank Pellow (Rp 1.972.108,93). Informasi ini membantu pimpinan tim *procurement* dalam memantau distribusi beban kerja (*workload distribution*) antar-staf secara objektif. 
