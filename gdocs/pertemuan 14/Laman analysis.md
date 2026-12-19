### **Implementasi Laman Analysis (dashboard/analysis.html)**

Berbeda dengan Dashboard yang menjawab "apa yang sedang terjadi", laman Analysis dirancang untuk menjelaskan "mengapa hal tersebut terjadi dan apa yang harus dilakukan". Seluruh angka pada narasi ditarik secara dinamis dari endpoint api/api.php?q=analisis menggunakan atribut data-v dan diformat otomatis oleh JavaScript, sehingga narasi selalu akurat dan sinkron dengan isi basis data (tidak ada angka yang diketik manual/hardcoded).

#### A. Struktur Bagian Mengikuti Dimensi schema.xml

Bagian-bagian analisis disusun sejajar dengan dimensi pada skema OLAP cube (schema-pembelian.xml):

1. Ringkasan & 3 Temuan Utama: Menampilkan empat metrik utama (Nilai Pembelian, Jumlah PO, Nilai per PO, dan Persen Barang Ditolak) beserta 3 temuan utama mengenai pertumbuhan periode tahunan, konsentrasi belanja pada 10 vendor teratas, dan kategori dengan tingkat penolakan barang tertinggi.  
2. Analisis per Dimensi (Waktu, Produk, Vendor, Karyawan, Pengiriman): Setiap bagian dilengkapi grafik/tabel pendukung, narasi penjelasan berbasis data-v, serta tombol tautan "Buka di OLAP" yang langsung mengarahkan pengguna ke query JPivot yang sesuai.  
3. Catatan Data: Menjelaskan keterbatasan dan kualitas data secara transparan, termasuk jumlah PO yang belum memiliki tanggal kirim (selisih\_hari\_kirim IS NULL) serta cakupan tanggal transaksi pada bulan terakhir.  
4. Rekomendasi Bisnis: Menyajikan minimal 3 rekomendasi tindak lanjut bagi manajemen pengadaan (evaluasi kualitas vendor dengan rasio penolakan tinggi, mitigasi ketergantungan pada vendor dominan, serta pemantauan beban kerja karyawan buyer).  
5. Penjelajah PO (Order Explorer): Tabel interaktif di bagian bawah (api.php?q=po) yang memungkinkan pengguna mencari transaksi Purchase Order tertentu berdasarkan nomor PO, nama vendor, filter tahun, dan kategori lengkap dengan fitur pagination.

<img width="1908" height="8490" alt="image" src="https://github.com/user-attachments/assets/d5fedae4-d816-4a19-a246-38f874c410ea" />
