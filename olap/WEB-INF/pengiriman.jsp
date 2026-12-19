<%@ page session="true" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8" %>
<%@ taglib uri="http://www.tonbeller.com/jpivot" prefix="jp" %>
<%@ taglib uri="http://java.sun.com/jstl/core" prefix="c" %>

<jp:mondrianQuery id="query01" jdbcDriver="com.mysql.cj.jdbc.Driver"
  jdbcUrl="jdbc:mysql://localhost:3307/dwh_kelompok_10?user=dwh_reader&password=dwh_baca123&useSSL=false&allowPublicKeyRetrieval=true&serverTimezone=UTC&characterEncoding=UTF-8"
  catalogUri="/WEB-INF/queries/schema-pembelian.xml">
SELECT NON EMPTY {[Measures].[Jumlah PO], [Measures].[Rata-rata Selisih Hari Kirim], [Measures].[Persen Ditolak], [Measures].[Nilai Pembelian]} ON COLUMNS,
       NON EMPTY [Metode Kirim].[Metode Kirim].Members ON ROWS
FROM [Pembelian AdventureWorks]
</jp:mondrianQuery>

<c:set var="title01" scope="session">Kinerja per metode kirim</c:set>
<c:set var="desc01" scope="session">Jumlah PO, rata-rata selisih hari kirim, persen ditolak, dan nilai pembelian per metode kirim.</c:set>
<c:set var="bagian01" scope="session">pengiriman</c:set>
