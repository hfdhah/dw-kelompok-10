### **Implementasi Laman Dashboard (dashboard/index.html)**

Laman Dashboard dirancang sebagai ringkasan eksekutif untuk memantau kondisi pengadaan (purchasing) AdventureWorks secara interaktif. Seluruh visualisasi menggunakan pustaka Chart.js versi 4.4.1 dengan prinsip penyajian visual yang jujur (sumbu nilai dimulai dari angka nol dan seluruh bulan pada rentang data ditampilkan tanpa melompati bulan kosong).

#### A. Pemetaan Pertanyaan Bisnis pada Dashboard

Laman Dashboard menjawab 5 pertanyaan bisnis utama yang masing-masing telah diberi label nomor pertanyaan secara eksplisit:

1. Kartu KPI & Grafik Tren Bulanan (P1): Menampilkan total Nilai Pembelian, Jumlah PO, serta grafik tren pengeluaran bulanan untuk menjawab bagaimana nilai pembelian bergerak dari bulan ke bulan.  
2. Grafik Produk dengan Pembelian Terbesar (P2): Menampilkan 10 produk dengan nilai pembelian terbesar (horizontal bar chart).  
3. Grafik Pembelian per Vendor (P3): Menampilkan kartu KPI Vendor Aktif dan grafik 10 vendor dengan nilai pembelian tertinggi untuk mengidentifikasi dominasi pemasok.  
4. Grafik Pembelian per Karyawan (P4): Menampilkan daftar karyawan (buyer) yang menangani nilai pembelian terbesar beserta jumlah PO yang diproses.  
5. Tabel Kinerja Metode Pengiriman (P5): Menampilkan kartu KPI Persen Barang Ditolak dan tabel perbandingan tiap metode pengiriman (jumlah PO, rata-rata selisih hari kirim, persentase penolakan, dan nilai pembelian).

#### B. Fitur Interaktif: Filter Global & Cross-Filter

* Filter Global: Di bagian atas laman tersedia tiga penyaring global (Tahun, Kategori, dan Vendor). Ketika salah satu filter diubah, seluruh kartu KPI, grafik (P1, P2, P4), dan tabel (P5) otomatis diperbarui secara bersamaan dengan memanggil endpoint api/api.php.  
* Cross-Filter (Nilai Tambah): Grafik Pembelian per Vendor (P3) mendukung interaksi cross-filter. Pengguna dapat mengklik salah satu batang nama vendor pada grafik tersebut untuk menyaring seluruh isi dashboard khusus pada vendor yang dipilih (sementara grafik P3 tetap menampilkan seluruh vendor agar pengguna dapat berpindah atau mengklik ulang untuk melepas filter).

<img width="1908" height="2322" alt="image" src="https://github.com/user-attachments/assets/c14ebd85-8f2f-46cc-993e-fb758ffe90f8" />
