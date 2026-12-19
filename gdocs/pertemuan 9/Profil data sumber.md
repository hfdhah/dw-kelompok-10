Grain: Satu baris pada tabel fakta mewakili satu baris detail purchase order (purchaseorderdetail)

**Profil Data Sumber**

1. Query 1: Rentang Tanggal & Volume Pesanan  
   Untuk mempersiapkan analisis tren waktu (Kuartal & Tahun) untuk seluruh pertanyaan bisnis (Q1 \- Q6).  
     
   <img width="235" height="162" alt="image" src="https://github.com/user-attachments/assets/d2d13a61-5513-40b1-82c9-4242cd0647ae" />

   Hasil Output:  
   <img width="250" height="61" alt="image" src="https://github.com/user-attachments/assets/e541053f-7fa7-44af-a51b-c65c43959904" />
   Total seluruh pesanan adalah 4.012 baris dengan rentang tahun 2011 s.d. 2014

2. Query 2: Kualitas Data Vendor (Cek Null)  
   Untuk mempersiapkan performa & dominasi vendor (Q1 dan Q5).  
   <img width="233" height="160" alt="image" src="https://github.com/user-attachments/assets/439e1e77-01d4-4014-9f5f-1b02047bd5f5" />
     
   Hasil Output:  
   <img width="146" height="39" alt="image" src="https://github.com/user-attachments/assets/36b2673a-473d-4585-b307-0c78b985ea01" />
   Semua pesanan 100% punya vendor, tidak ada data orphan pada foreign key VendorID.  
     
     
3. Query 3: Profil Barang Ditolak (Rejection)  
   Untuk mempersiapkan rasio penolakan barang per vendor (Q1).  
   <img width="233" height="159" alt="image" src="https://github.com/user-attachments/assets/90a9bf21-13e2-4f21-a0ca-0e6530ce4a53" />
     
   Hasil Output:  
   <img width="234" height="34" alt="image" src="https://github.com/user-attachments/assets/41e25ac2-949c-4978-8e1b-7bbd8ab9bce4" />
   Terdapat 563 baris dengan total 72700 unit barang ditolak, membuktikan data rejection valid dan bisa dianalisis.  
     
4. Query 4: Profil Pengiriman & Batas Waktu  
   Untuk mempersiapkan keterlambatan pengiriman per metode kirim (Q3).  
   <img width="227" height="151" alt="image" src="https://github.com/user-attachments/assets/4f1904c0-ab21-4513-ae80-31ee13598aab" />
  
   Hasil Output:  
   <img width="208" height="38" alt="image" src="https://github.com/user-attachments/assets/afb3512d-5a42-4a29-aa33-39ba1bf77887" />
   Seluruh data pengiriman lengkap sehingga perhitungan selisih hari pengiriman (ShipDate vs DueDate) aman dilakukan.   
     
5. Query 5: Jumlah Baris Fakta & Kelengkapan produk  
   Untuk mempersiapkan grain tabel fakta dan tren nilai pembelian & produk terbanyak (Q2 dan Q4).  
   <img width="239" height="164" alt="image" src="https://github.com/user-attachments/assets/fccb9c1e-026b-4754-91ab-5b666d19a507" />
  
   Hasil Output:  
   <img width="295" height="28" alt="image" src="https://github.com/user-attachments/assets/0647f243-fa26-4825-a406-d33e882ba069" />
   8.845 baris fakta, tanpa ada ProductID yang NULL.  
     
6. Query 6: Volume Data Master Dimensi  
   <img width="242" height="164" alt="image" src="https://github.com/user-attachments/assets/01a19a9e-9f7c-4579-82a3-9decca13df24" />
  
   Hasil Output:  
   <img width="188" height="75" alt="image" src="https://github.com/user-attachments/assets/ddd2c202-ff0e-4ef8-af23-af5dd8a34a58" />
   Untuk mengetahui total volume data master di database sumber yang akan mengisi tabel-tabel dimensi Data Warehouse*.* 
