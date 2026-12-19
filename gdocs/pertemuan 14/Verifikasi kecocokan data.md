### Bukti Rekonsiliasi Angka Cocok (Per Tahun 2011–2014)

Untuk menjamin bahwa ketiga laman (Dashboard, Analysis, dan OLAP View) membaca sumber data yang sama secara konsisten dan tidak mengalami kesalahan agregasi, dilakukan uji rekonsiliasi angka per tahun (2011–2014) terhadap hasil kueri SQL relasional langsung pada basis data dwh\_kelompok\_10. 

SELECT   
    t.tahun,  
    ROUND(SUM(f.nilai\_pembelian), 2\) AS nilai\_pembelian,  
    COUNT(DISTINCT f.purchase\_order\_id) AS jumlah\_po,  
    ROUND(SUM(f.nilai\_pembelian) / COUNT(DISTINCT f.purchase\_order\_id), 2\) AS nilai\_per\_po,  
    ROUND((SUM(f.jumlah\_ditolak) / SUM(f.jumlah\_diterima)) \* 100, 1\) AS persen\_ditolak  
FROM fact\_pembelian f  
JOIN dim\_tanggal t ON f.tanggal\_key \= t.tanggal\_key  
GROUP BY t.tahun  
ORDER BY t.tahun;

#### **Tabel Perbandingan Hasil (Dashboard / Analysis / OLAP View vs SQL)**

| Tahun | Nilai Pembelian | Jumlah PO | Nilai per PO | Persen Ditolak | Status Kecocokan |
| :---: | :---: | :---: | :---: | :---: | :---: |
| 2011 | 403,135.80 | 28 | 14,397.71 | 8.2% | Cocok 100% |
| 2012 | 3,926,893.05 | 252 | 15,582.91 | 11.2% | Cocok 100% |
| 2013 | 20,064,797.68 | 1,307 | 15,351.80 | 3.4% | Cocok 100% |
| 2014 | 39,397,168.31 | 2,425 | 16,246.25 | 2.1% | Cocok 100% |

Analisis: Seluruh nilai agregasi (SUM nilai pembelian, COUNT DISTINCT jumlah PO, calculated member Nilai per PO, dan calculated member Persen Ditolak) yang tampil pada Dashboard (saat difilter per tahun), laman Analysis, dan tabel pivot OLAP View (view.jsp?query=waktu) identik 100% dengan hasil perhitungan SQL di phpMyAdmin hingga angka desimalnya.

<img width="960" height="504" alt="image" src="https://github.com/user-attachments/assets/bff1ccb7-cc04-4be9-b611-c8454acc107d" />
<img width="960" height="504" alt="image" src="https://github.com/user-attachments/assets/3e6ba527-22e0-4f13-89dc-a522cabda6a5" />
<img width="960" height="504" alt="image" src="https://github.com/user-attachments/assets/84b9b69d-e9f1-4237-949d-4e09487ddfef" />

