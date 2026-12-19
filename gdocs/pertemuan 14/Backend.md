Untuk menghubungkan basis data Data Warehouse (dwh\_kelompok\_10) dengan antarmuka web secara aman, dibangun layanan backend berbasis PHP pada direktori dashboard/api/api.php. Backend ini menyediakan seluruh endpoint JSON untuk laman Dashboard (kpi, tren, produk\_top, vendor, karyawan, pengiriman), laman Analysis (analisis), serta fitur pencarian Penjelajah PO (po).

Penerapan keamanan pada lapisan backend dilakukan melalui tiga mekanisme utama:

1. Query Berparameter (Prepared Statements): Seluruh kueri SQL dieksekusi menggunakan PDO (PHP Data Objects) dengan prepared statements (parameter :tahun, :kategori, :vendor, dan :c1/:c2 pada pencarian). Browser tidak pernah mengirimkan perintah SQL secara langsung, sehingga sistem terlindungi dari risiko SQL Injection.  
2. User Basis Data Baca-Saja (Read-Only): Koneksi dari aplikasi web ke MariaDB/MySQL tidak menggunakan akun root, melainkan menggunakan akun khusus bernama dwh\_reader yang hanya diberikan hak akses SELECT pada basis data dwh\_kelompok\_10. Hasil pengujian membuktikan bahwa user dwh\_reader dapat membaca seluruh 8.845 baris pada fact\_pembelian, namun langsung ditolak oleh server saat mencoba melakukan operasi modifikasi atau penghapusan data (ERROR 1142 (42000): DELETE command denied to user 'dwh\_reader'@'localhost').  
3. Perlindungan Kredensial (.gitignore): Informasi koneksi dan kata sandi basis data disimpan terpisah pada file dashboard/api/config.php dan didaftarkan ke dalam file .gitignore. Dengan demikian, file config.php tidak pernah ikut terunggah ke repositori publik GitHub; repositori hanya menyimpan config.example.php sebagai templat konfigurasi.

<img width="960" height="504" alt="image" src="https://github.com/user-attachments/assets/7910fe58-52e7-4d41-a7ae-010c6a03ed50" />
