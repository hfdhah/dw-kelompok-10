### Implementasi Laman OLAP View (olap/) dan Navigasi Tiga Laman

Laman OLAP View memungkinkan pengguna menelusuri kubus *Pembelian AdventureWorks* secara bebas melalui operasi *drill-down*, *roll-up*, *slice*, *dice*, menukar sumbu (*swap axes*), menampilkan grafik, hingga mengekspor hasil tabel pivot ke format Excel maupun PDF.

#### A. Konfigurasi Mondrian \+ JPivot di Apache Tomcat 9

* Mesin OLAP Mondrian dan antarmuka JPivot dijalankan di server Apache Tomcat 9 (http\://localhost:8080/olap/) dengan penempatan aplikasi pada direktori D:\\olap (dipetakan melalui conf/Catalina/localhost/olap.xml agar jalur file XSL JPivot bebas dari karakter spasi).  
* Koneksi ke basis data dwh\_kelompok\_10 (port 3307\) menggunakan kredensial user baca-saja dwh\_reader dan membaca skema kubus /WEB-INF/queries/schema-pembelian.xml.

#### B. Lima Query Pivot & Tautan Dua Arah (*Two-Way Linking*)

Tersedia 5 query OLAP pada WEB-INF/queries/ yang masing-masing berpasangan dengan bagian pada laman Analysis:

1. Waktu.jsp : Pembelian per waktu (Nilai Pembelian, Jumlah PO, Nilai per PO per tahun, *drill-down* ke kuartal dan bulan).  
2. produk.jsp : Pembelian dan penolakan per kategori produk (*drill-down* ke subkategori dan nama produk).  
3. vendor.jsp : Pembelian per rating kredit vendor (*drill-down* ke nama vendor).  
4. karyawan.jsp : Kinerja per jabatan dan karyawan *buyer*.  
5. pengiriman.jsp : Kinerja metode pengiriman (Jumlah PO, rata-rata selisih hari kirim, persen ditolak, nilai pembelian).

Setiap bagian di laman Analysis memiliki tombol "Buka di OLAP" yang langsung membuka query terkait (view.jsp?query=...), dan sebaliknya di setiap laman view.jsp terdapat tautan balik menuju bagian terkait di Analysis (analysis.html\#\<bagian\>).

#### C. Navigasi Satu Klik Antar Tiga Laman

Pada bilah navigasi atas (*header*) di laman Dashboard, Analysis, maupun OLAP View (WEB-INF/nav.jspf dan assets/app.js), pengguna dapat berpindah ke dua laman lainnya hanya dengan satu kali klik.


<img width="1908" height="1213" alt="image" src="https://github.com/user-attachments/assets/7b20851b-6770-47c6-96a3-3a54560c6b67" />
<img width="960" height="504" alt="image" src="https://github.com/user-attachments/assets/eca9fd04-20c5-46d8-905d-5532f9812e09" />

