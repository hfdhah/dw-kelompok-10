<%@ page session="true" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<%@ taglib uri="http://java.sun.com/jstl/core" prefix="c" %>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>OLAP view Pembelian AdventureWorks</title>
  <link rel="stylesheet" href="css/olap-view.css">
</head>
<body class="pv-home">
<header class="pv-header"><div class="wrap">
  <a class="pv-brand" href="./">OLAP view Pembelian AdventureWorks</a>
  <%@ include file="/WEB-INF/nav.jspf" %>
</div></header>

<main class="wrap">
  <h1 class="pv-title">Telusuri cube sendiri</h1>
  <p class="pv-sub">Setiap query membuka tabel pivot dari cube <b>Pembelian AdventureWorks</b>. Tabel bisa di-drill, diputar, difilter, dan diekspor.
    Ada 5 query dalam 5 kelompok, mengikuti bagian di laman Analysis.</p>

  <section class="pv-group">
    <div class="pv-group-head"><h2>Waktu</h2><span class="pv-count">1 query</span></div>
    <div class="pv-grid">
      <a class="pv-cube" href="view.jsp?query=waktu"><strong>Pembelian per waktu</strong><span>Nilai pembelian, jumlah PO, dan nilai per PO per tahun. Klik + pada tahun untuk turun ke kuartal dan bulan.</span><em>Buka</em></a>
    </div>
  </section>
  <section class="pv-group">
    <div class="pv-group-head"><h2>Produk</h2><span class="pv-count">1 query</span></div>
    <div class="pv-grid">
      <a class="pv-cube" href="view.jsp?query=produk"><strong>Pembelian per kategori produk</strong><span>Nilai pembelian, jumlah dipesan, jumlah ditolak, dan persen ditolak per kategori. Turun ke subkategori dan produk.</span><em>Buka</em></a>
    </div>
  </section>
  <section class="pv-group">
    <div class="pv-group-head"><h2>Vendor</h2><span class="pv-count">1 query</span></div>
    <div class="pv-grid">
      <a class="pv-cube" href="view.jsp?query=vendor"><strong>Pembelian per rating kredit vendor</strong><span>Nilai pembelian, jumlah PO, dan persen ditolak per rating kredit vendor. Turun ke nama vendor.</span><em>Buka</em></a>
    </div>
  </section>
  <section class="pv-group">
    <div class="pv-group-head"><h2>Karyawan</h2><span class="pv-count">1 query</span></div>
    <div class="pv-grid">
      <a class="pv-cube" href="view.jsp?query=karyawan"><strong>Kinerja per jabatan dan karyawan</strong><span>Nilai pembelian, jumlah PO, dan nilai per PO per jabatan. Turun ke karyawan.</span><em>Buka</em></a>
    </div>
  </section>
  <section class="pv-group">
    <div class="pv-group-head"><h2>Pengiriman</h2><span class="pv-count">1 query</span></div>
    <div class="pv-grid">
      <a class="pv-cube" href="view.jsp?query=pengiriman"><strong>Kinerja per metode kirim</strong><span>Jumlah PO, rata-rata selisih hari kirim, persen ditolak, dan nilai pembelian per metode kirim.</span><em>Buka</em></a>
    </div>
  </section>

  <section class="pv-card pv-tips">
    <div class="pv-card-title">Cara pakai singkat</div>
    <ol>
      <li>Klik tanda <b>+</b> atau <b>&minus;</b> di judul baris atau kolom untuk drill down atau menutup kembali.</li>
      <li>Tombol <b>kubus</b> di toolbar membuka navigator: pindahkan dimensi ke baris, kolom, atau filter.</li>
      <li>Tombol <b>tukar sumbu</b> memutar tabel. Tombol <b>grafik</b> menampilkan chart dari tabel yang sama.</li>
      <li>Ikon <b>Excel</b> dan <b>PDF</b> mengekspor tampilan saat ini.</li>
    </ol>
  </section>
</main>
<footer class="pv-footer">Sumber: data warehouse kelompok 10 (<code>dwh_kelompok_10</code>), schema <code>/WEB-INF/queries/schema-pembelian.xml</code>. Mondrian dan JPivot.</footer>
</body>
</html>