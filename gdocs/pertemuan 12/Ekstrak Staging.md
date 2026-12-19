Tahap ekstrak bertujuan menyalin seluruh data mentah dari tabel sumber operasional OLTP (dw\_kelompok\_10) ke tabel transit staging (dwh\_kelompok\_10.stg\_...).

1. Data disalin utuh tanpa pembersihan atau perhitungan bisnis di tahap ini agar memudahkan audit rekonsiliasi.  
2. Setiap tabel target diatur opsi Truncate table agar wadah staging selalu dikosongkan terlebih dahulu sebelum diisi ulang, mencegah penumpukan data ganda.  
3. Seluruh 11 pasangan Table Input dan Table Output berjalan bersamaan dalam satu file transformasi t01\_ekstrak.ktr.

<img width="467" height="245" alt="image" src="https://github.com/user-attachments/assets/39e5a8db-4ac6-4431-b10c-12701d277dae" />

<img width="469" height="245" alt="image" src="https://github.com/user-attachments/assets/f506d45a-deb2-487e-92b7-f7c583979a7c" />


Seluruh tabel sumber yang dibutuhkan untuk proses Pembelian berhasil diekstrak dengan jumlah baris yang sama

| No | Tabel Sumber OLTP (dw\_kelompok\_10) | Baris Sumber | Tabel Target Staging (dwh\_kelompok\_10) | Baris Staging |
| :---: | ----- | :---: | ----- | :---: |
| 1 | purchasing\_vendor | 104 | stg\_vendor | 104 |
| 2 | purchasing\_shipmethod | 5 | stg\_shipmethod | 5 |
| 3 | humanresources\_employee | 290 | stg\_employee | 290 |
| 4 | person\_person | 19.972 | stg\_person | 19.972 |
| 5 | production\_product | 504 | stg\_product | 504 |
| 6 | production\_productcosthistory | 395 | stg\_productcosthistory | 395 |
| 7 | production\_productmodel | 128 | stg\_productmodel | 128 |
| 8 | production\_productsubcategory | 37 | stg\_productsubcategory | 37 |
| 9 | production\_productcategory | 4 | stg\_productcategory | 4 |
| 10 | purchasing\_purchaseorderheader | 4.012 | stg\_purchaseorderheader | 4.012 |
| 11 | purchasing\_purchaseorderdetail | 8.845 | stg\_purchaseorderdetail | 8.845 |
