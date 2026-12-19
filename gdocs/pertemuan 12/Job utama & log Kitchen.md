1. Proses Pelaksanaan Job Utama

Job Utama berfungsi sebagai pengendali seluruh aktivitas ETL (Extract, Transform, Load) dalam proses pembangunan data warehouse. Melalui job ini, setiap tahapan pengolahan data dijalankan secara sistematis, mulai dari pengambilan data sumber, persiapan tabel, pengolahan data dimensi, hingga penyimpanan data transaksi ke tabel fakta. Seluruh proses tersebut dikelola menggunakan Pentaho Data Integration (Spoon).

Adapun urutan pelaksanaan Job Utama adalah sebagai berikut:

* Start, merupakan tahap awal untuk menjalankan seluruh rangkaian proses.  
* Jalankan Ekstrak Staging, bertugas mengambil data dari sumber dan memasukkannya ke dalam tabel staging.  
* Kosongkan Fakta & Produk Lama, dilakukan untuk membersihkan data sebelumnya sebelum proses pemuatan data baru.  
* dim\_vendor, memproses data vendor untuk dimasukkan ke tabel dimensi vendor.  
* dim\_metode\_kirim, mengolah informasi metode pengiriman ke dalam tabel dimensi terkait.  
* dim\_karyawan, melakukan pengolahan dan pemuatan data karyawan.  
* dim\_produk, memproses informasi produk dan menyimpannya ke tabel dimensi produk.  
* fact\_pembelian, mengolah data transaksi pembelian berdasarkan informasi yang telah terhubung dengan tabel dimensi.  
* Success, menjadi tahap akhir yang menunjukkan bahwa seluruh rangkaian job telah selesai dieksekusi.

Dengan demikian, Job Utama mengintegrasikan seluruh tahapan pengolahan data dalam satu rangkaian proses yang saling terhubung. Setiap tahap dijalankan secara berurutan untuk memastikan data dari tabel staging dapat diproses menjadi data dimensi dan tabel fakta. Melalui alur tersebut, proses ETL dapat dilakukan secara terstruktur sehingga data warehouse siap digunakan untuk kebutuhan analisis transaksi pembelian.

2. Hasil Pengujian Job Utama

Berdasarkan pengujian menggunakan Pentaho Data Integration (Spoon), pelaksanaan Job Utama memperlihatkan hasil yang berhasil pada setiap tahapan. Hal tersebut dapat dilihat dari indikator berwarna hijau yang muncul pada masing-masing proses serta status Success pada bagian Execution Results.

Pada bagian log, transformasi fact\_pembelian tercatat telah selesai dijalankan dengan hasil sukses. Proses kemudian dilanjutkan menuju tahap akhir hingga Job Utama memperoleh status Success.

Hasil tersebut menunjukkan bahwa rangkaian proses ETL telah terlaksana sesuai dengan alur yang dirancang, mulai dari ekstraksi data staging, pengolahan tabel dimensi, hingga pemuatan data ke tabel fakta.

<img width="469" height="248" alt="image" src="https://github.com/user-attachments/assets/e2288cf6-267d-47a8-bf3f-865f5cdadf06" />
