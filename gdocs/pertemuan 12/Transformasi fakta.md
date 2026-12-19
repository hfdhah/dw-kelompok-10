1\. Proses Transformasi Fakta  
Tahap transformasi fakta bertujuan mengolah data transaksi pembelian dari tabel staging menjadi tabel fakta (fact\_pembelian) pada data warehouse. Proses ini dilakukan menggunakan Pentaho Data Integration (Spoon) dengan menggabungkan data transaksi dan menghubungkannya dengan tabel dimensi yang telah disiapkan.

Proses transformasi fakta dilakukan melalui beberapa tahapan:

1. Membaca data transaksi pembelian dari tabel stg\_purchaseorderdetail yang digabungkan dengan stg\_purchaseorderheader.  
2. Melakukan lookup tanggal berdasarkan tanggal transaksi untuk memperoleh tanggal\_key.  
3. Melakukan lookup vendor berdasarkan vendor\_id untuk memperoleh vendor\_key.  
4. Melakukan lookup metode pengiriman berdasarkan ship\_method\_id untuk memperoleh metode\_kirim\_key.  
5. Melakukan lookup karyawan berdasarkan employee\_id untuk memperoleh karyawan\_key.  
6. Melakukan lookup produk berdasarkan product\_id dan periode tanggal efektif untuk memperoleh produk\_key.  
7. Memasukkan hasil transformasi ke tabel target fact\_pembelian.

<img width="467" height="252" alt="image" src="https://github.com/user-attachments/assets/16a0aedc-eb69-4c91-bf7d-b85304220ba5" />

2\. Rincian Transformasi Fakta

| Step | Tabel/Proses | Keterangan |
| ----- | ----- | ----- |
| Baca Transaksi Staging | stg\_purchaseorderdetail dan stg\_purchaseorderheader | Mengambil data transaksi pembelian |
| Lookup Tanggal | dim\_tanggal | Mencari tanggal\_key |
| Lookup Vendor | dim\_vendor | Mencari vendor\_key |
| Lookup Metode Kirim | dim\_metode\_kirim | Mencari metode\_kirim\_key |
| Lookup Karyawan | dim\_karyawan | Mencari karyawan\_key |
| Lookup Produk | dim\_produk | Mencari produk\_key berdasarkan produk dan tanggal efektif |
| Muat fact\_pembelian | fact\_pembelian | Menyimpan hasil transformasi ke tabel fakta |

4\. Pemetaan Field Tabel Fakta

Hasil transformasi dipetakan ke dalam tabel fact\_pembelian dengan rincian sebagai berikut.

| Field Tabel Fakta | Sumber Data |
| ----- | ----- |
| purchase\_order\_id | purchase\_order\_id |
| purchase\_order\_detail\_id | purchase\_order\_detail\_id |
| jumlah\_dipesan | jumlah\_dipesan |
| jumlah\_diterima | jumlah\_diterima |
| jumlah\_ditolak | jumlah\_ditolak |
| harga\_satuan | harga\_satuan |
| nilai\_pembelian | nilai\_pembelian |
| selisih\_hari\_kirim | selisih\_hari\_kirim |
| tanggal\_key | Lookup Tanggal |
| vendor\_key | Lookup Vendor |
| metode\_kirim\_key | Lookup Metode Kirim |
| karyawan\_key | Lookup Karyawan |
| produk\_key | Lookup Produk |
