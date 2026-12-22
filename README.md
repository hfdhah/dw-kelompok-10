# Data Warehouse — Proses Bisnis Pembelian (Kelompok 10)

Proyek akhir mata kuliah Data Warehouse (DWO) menggunakan basis data sumber **AdventureWorks** untuk menganalisis proses bisnis **Pembelian (*Purchasing*)**.

Sistem ini terdiri dari tiga laman analitik yang saling terhubung dengan sumber data tunggal (`dwh_kelompok_10`):
1. **Dashboard** (`dashboard/index.html`) — KPI, grafik tren, dan filter interaktif (termasuk *cross-filter*).
2. **Analysis** (`dashboard/analysis.html`) — Narasi temuan dinamis per dimensi, catatan data, rekomendasi, dan penjelajah PO.
3. **OLAP View** (`olap/`) — Eksplorasi kubus multidimensional (*drill-down*, *slice*, *dice*) menggunakan Mondrian + JPivot di Apache Tomcat 9.

---

## Prasyarat Perangkat Lunak
- **XAMPP** (Apache + PHP 8.x + MariaDB/MySQL, misal pada port `3307` atau `3306`)
- **Apache Tomcat 9** (bawaan XAMPP atau terpisah) dengan **Java JRE/JDK 8**
- **Pentaho Data Integration (Spoon)** untuk menjalankan pipa ETL
- Paket **Mondrian + JPivot** (`olap` web app beserta `WEB-INF/lib/` dan `mysql-connector-java`)

---

## Langkah Menjalankan Proyek dari Nol

### 1. Clone Repositori
```bash
git clone https://github.com/hfdhah/dw-kelompok-10.git
cd dw-kelompok-10
```

### 2. Siapkan Database Data Warehouse (`dwh_kelompok_10`)
1. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau terminal MySQL, pastikan database sumber `adventureworks` sudah tersedia.
3. Jalankan skrip DDL pada folder `sql/` untuk membuat database `dwh_kelompok_10`, tabel fakta `fact_pembelian`, dan 5 tabel dimensi (`dim_tanggal`, `dim_produk`, `dim_vendor`, `dim_metode_kirim`, `dim_karyawan`).
4. Jalankan job utama Pentaho (`etl/job_utama.kjb`) menggunakan Spoon untuk mengisi seluruh tabel dimensi dan `fact_pembelian` (8.845 baris).

### 3. Buat User Database Baca-Saja (*Read-Only*)
Aplikasi web hanya boleh mengakses database dengan hak akses `SELECT`. Jalankan perintah SQL berikut di phpMyAdmin/MySQL:

```sql
CREATE USER IF NOT EXISTS 'dwh_reader'@'localhost' IDENTIFIED BY 'dwh_baca123';
CREATE USER IF NOT EXISTS 'dwh_reader'@'127.0.0.1' IDENTIFIED BY 'dwh_baca123';

GRANT SELECT ON dwh_kelompok_10.* TO 'dwh_reader'@'localhost';
GRANT SELECT ON dwh_kelompok_10.* TO 'dwh_reader'@'127.0.0.1';
FLUSH PRIVILEGES;
```

*(Opsional untuk verifikasi keamanan: login sebagai `dwh_reader` dan uji `DELETE FROM dwh_kelompok_10.fact_pembelian LIMIT 1;` — pastikan ditolak dengan `ERROR 1142: DELETE command denied`).*

### 4. Pasang Laman Dashboard & Analysis (Apache / PHP)
1. Salin folder `dashboard/` dari repositori ini ke folder `htdocs` XAMPP (misalnya menjadi `C:\xampp\htdocs\northwind\app\` atau `D:\New folder\htdocs\northwind\app\`).
2. Masuk ke subfolder `api/`, salin file `config.example.php` menjadi `config.php`, lalu sesuaikan port dan kredensial user baca-saja:
   ```php
   <?php
   return [
       'dsn'  => 'mysql:host=127.0.0.1;port=3307;dbname=dwh_kelompok_10;charset=utf8mb4',
       'user' => 'dwh_reader',
       'pass' => 'dwh_baca123',
   ];
   ```
   *(Catatan: `api/config.php` sudah didaftarkan di `.gitignore` agar kata sandi tidak ikut ter-commit).*
3. Pastikan file `assets/config.js` mengarah ke alamat Tomcat lokal:
   ```javascript
   window.APP = {
     kelompok: 'Kelompok 10',
     judul: 'AdventureWorks',
     api: 'api/api.php',
     olap: 'http://localhost:8080/olap/'
   };
   ```
4. Uji akses di browser:
   - Dashboard: `http://localhost/northwind/app/index.html`
   - Analysis: `http://localhost/northwind/app/analysis.html`

### 5. Pasang Laman OLAP View (Apache Tomcat 9 + Mondrian)
1. Siapkan aplikasi web `olap` (paket Mondrian + JPivot beserta folder `WEB-INF/lib/` dan `WEB-INF/jpivot/`, `WEB-INF/wcf/`) di folder tanpa spasi, misalnya **`D:\olap`**, lalu timpa file di dalamnya dengan isi folder `olap/` dari repositori ini (`index.jsp`, `view.jsp`, `css/`, `WEB-INF/nav.jspf`, dan `WEB-INF/queries/`).
   *(Jika folder instalasi XAMPP mengandung spasi seperti `New folder`, buat file `conf/Catalina/localhost/olap.xml` di Tomcat berisi `<Context docBase="D:/olap" />` agar JPivot tidak gagal membaca file XSL).*
2. Pastikan `jdbcUrl` pada seluruh file `.jsp` di `WEB-INF/queries/` (`waktu.jsp`, `produk.jsp`, `vendor.jsp`, `karyawan.jsp`, `pengiriman.jsp`) sudah sesuai dengan port MySQL dan user `dwh_reader`:
   ```xml
   jdbcUrl="jdbc:mysql://localhost:3307/dwh_kelompok_10?user=dwh_reader&password=dwh_baca123&useSSL=false&allowPublicKeyRetrieval=true&serverTimezone=UTC&characterEncoding=UTF-8"
   ```
3. Pastikan link pada `WEB-INF/nav.jspf` mengarah ke alamat Dashboard dan Analysis di Apache (`http://localhost/northwind/app/...`).
4. Pastikan variabel `JAVA_HOME` / `JRE_HOME` menunjuk ke Java 8 (misalnya lewat `tomcat/bin/setenv.bat`), lalu klik **Start** pada **Tomcat** di XAMPP Control Panel.
5. Uji akses di browser:
   - OLAP View: `http://localhost:8080/olap/`

---

## Verifikasi Kesesuaian Angka
Pastikan angka pada **Dashboard**, **Analysis**, dan **OLAP View** (`view.jsp?query=waktu`) cocok dengan kueri SQL pembanding per tahun (`2011–2014`):

| Tahun | Nilai Pembelian | Jumlah PO | Nilai per PO | Persen Ditolak |
| :--- | ---: | ---: | ---: | ---: |
| 2011 | 403,135.80 | 28 | 14,397.71 | 8.2% |
| 2012 | 3,926,893.05 | 252 | 15,582.91 | 11.2% |
| 2013 | 20,064,797.68 | 1,307 | 15,351.80 | 3.4% |
| 2014 | 39,397,168.31 | 2,425 | 16,246.25 | 2.1% |
