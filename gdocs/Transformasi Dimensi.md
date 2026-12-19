Setiap dimensi dikembangkan dalam satu file .ktr terpisah. Karena data sumber sudah berada di area staging, sebagian besar pembersihan data dan aturan Source-to-Target (S2T) Mapping diimplementasikan langsung pada query SQL di Table Input dan disinkronkan menggunakan step Insert / update. 

Prinsip transformasi dimensi yang diterapkan:

1. Menghilangkan spasi kosong di awal/akhir teks pada nama vendor dan nomor akun.  
2. Menggabungkan nama depan (FirstName) dan nama belakang (LastName) dari stg\_person untuk membentuk nama lengkap karyawan pada dim\_karyawan.  
3. Kolom yang bernilai NULL/kosong ditangani dengan nilai default yang bermakna (misal: 'Tanpa Model', 'Tanpa Kategori').  
4. Untuk dimensi vendor, metode kirim, dan karyawan, perubahan data operasional akan langsung menimpa data lama tanpa membuat baris baru.

Rincian Transformasi per file dimensi

| File Transformasi | Tabel Target | Tabel Sumber Staging | Strategi | Aturan Transformasi & Penanganan NULL |
| ----- | ----- | ----- | :---: | ----- |
| dim\_vendor.ktr | dim\_vendor | stg\_vendor | SCD 1 | TRIM(AccountNumber) \= nomor\_akun TRIM(Name) \= nama\_vendor Menimpa data lama jika ada pembaruan profil vendor. |
| dim\_metode\_kirim.ktr | dim\_metode\_kirim | stg\_shipmethod | SCD 1 | TRIM(Name) \= nama\_metode\_kirim Menimpa data tarif dasar jika ada perubahan dari ekspedisi. |
| dim\_karyawan.ktr | dim\_karyawan | stg\_employee JOIN stg\_person | SCD 1 | CONCAT(p.FirstName, ' ', p.LastName) nama\_karyawan e.JobTitle jabatan Menimpa jabatan terkini karyawan pengadaan (*buyer*). |
|  | dim\_tanggal | Dimensi Waktu Standar | SCD 0 | 12 kolom resmi sponsor (statis 2010–2015). |

1. dim\_vendor.ktr  
* Tabel sumber: stg\_vendor  
* Tabel target: dim\_vendor  
* Query:

  SELECT 

      BusinessEntityID AS vendor\_id,

      TRIM(AccountNumber) AS nomor\_akun,

      TRIM(Name) AS nama\_vendor,

      CreditRating AS rating\_kredit,

      ActiveFlag AS aktif\_flag

  FROM stg\_vendor;

<img width="467" height="242" alt="image" src="https://github.com/user-attachments/assets/501b07bb-797d-4c17-80dc-d91840e8b642" />


2. dim\_metode\_kirim.ktr  
* Tabel sumber: stg\_shipmethod  
* Tabel target: dim\_metode\_kirim  
* Query:

  SELECT 

      ShipMethodID AS ship\_method\_id,

      TRIM(Name) AS nama\_metode\_kirim,

      ShipBase AS tarif\_dasar

  FROM stg\_shipmethod;

<img width="467" height="246" alt="image" src="https://github.com/user-attachments/assets/5d230525-0d92-4e8b-92d7-01ec3348288d" />


3. dim\_karyawan.ktr  
* Tabel sumber: stg\_employee  
* Tabel target: dim\_karyawan  
* Query:

  SELECT 

      e.BusinessEntityID AS employee\_id,

      CONCAT(p.FirstName, ' ', p.LastName) AS nama\_karyawan,

      e.JobTitle AS jabatan

  FROM stg\_employee e

  JOIN stg\_person p ON e.BusinessEntityID \= p.BusinessEntityID;

<img width="467" height="245" alt="image" src="https://github.com/user-attachments/assets/7832dfb1-a903-42e1-884e-c43865d8a2ea" />
