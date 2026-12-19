<?php
/*
 * api.php  |  Backend Dashboard, star schema dwh_kelompok_10 (pembelian AdventureWorks).
 *   ?q=tahun | kategori_list | vendor_list
 *   ?q=kpi | tren (P1) | produk_top (P2) | vendor (P3) | karyawan (P4) | pengiriman (P5)
 * Filter: tahun, kategori, vendor. Filter vendor tidak berlaku untuk q=vendor agar semua vendor tetap terlihat.
 */
header('Content-Type: application/json; charset=utf-8');
$cfg = require __DIR__ . '/config.php';
try {
    $db = new PDO($cfg['dsn'], $cfg['user'], $cfg['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
} catch (PDOException $e) { http_response_code(500); echo json_encode(['error' => 'Koneksi database gagal']); exit; }

$tahun    = isset($_GET['tahun']) && ctype_digit($_GET['tahun']) ? (int) $_GET['tahun'] : null;
$kategori = ($_GET['kategori'] ?? '') !== '' ? $_GET['kategori'] : null;
$vendor   = ($_GET['vendor'] ?? '') !== '' ? $_GET['vendor'] : null;

const DARI = "FROM fact_pembelian f JOIN dim_tanggal t ON t.tanggal_key = f.tanggal_key JOIN dim_produk p ON p.produk_key = f.produk_key";

function filter(?int $tahun, ?string $kategori, ?array $rentang = null, ?string $vendor = null): array {
    $w = ['1 = 1']; $p = [];
    if ($tahun !== null)    { $w[] = 't.tahun = :tahun';       $p[':tahun'] = $tahun; }
    if ($kategori !== null) { $w[] = 'p.kategori = :kategori'; $p[':kategori'] = $kategori; }
    if ($rentang !== null)  { $w[] = 't.tanggal BETWEEN :awal AND :akhir'; $p[':awal'] = $rentang[0]; $p[':akhir'] = $rentang[1]; }
    if ($vendor !== null)   { $w[] = 'f.vendor_key IN (SELECT vendor_key FROM dim_vendor WHERE nama_vendor = :vendor)'; $p[':vendor'] = $vendor; }
    return ['WHERE ' . implode(' AND ', $w), $p];
}
function ambil(PDO $db, string $sql, array $p = []): array { $st = $db->prepare($sql); $st->execute($p); return $st->fetchAll(); }
function angka(array $rows, array $kol): array {
    foreach ($rows as &$r) foreach ($kol as $k) $r[$k] = $r[$k] === null ? null : (float) $r[$k];
    return $rows;
}
$bagi = fn($a, $b) => $b ? $a / $b : null;

function kpi(PDO $db, ?int $tahun, ?string $kategori, ?array $rentang = null, ?string $vendor = null): array {
    global $bagi;
    [$w, $p] = filter($tahun, $kategori, $rentang, $vendor);
    $r = angka(ambil($db, "SELECT SUM(f.nilai_pembelian) AS nilai_pembelian, COUNT(DISTINCT f.purchase_order_id) AS jumlah_po,
                                  COUNT(DISTINCT f.vendor_key) AS vendor_aktif, SUM(f.jumlah_ditolak) AS ditolak, SUM(f.jumlah_diterima) AS diterima
                           " . DARI . " $w", $p), ['nilai_pembelian', 'jumlah_po', 'vendor_aktif', 'ditolak', 'diterima'])[0];
    $r['persen_ditolak'] = $bagi($r['ditolak'], $r['diterima']);
    return $r;
}

// Periode yang ada datanya di tahun ini dan tahun lalu (digeser setahun)
function periodeSama(PDO $db, int $tahun): ?array {
    $rg = function (int $th) use ($db) {
        $r = ambil($db, "SELECT MIN(t.tanggal) AS a, MAX(t.tanggal) AS b " . DARI . " WHERE t.tahun = :th", [':th' => $th])[0];
        return $r['a'] ? [$r['a'], $r['b']] : null;
    };
    $ini = $rg($tahun); $lalu = $rg($tahun - 1);
    if (!$ini || !$lalu) return null;
    $g = fn(string $d, string $n) => (new DateTime($d))->modify("$n year")->format('Y-m-d');
    $awal = max($ini[0], $g($lalu[0], '+1')); $akhir = min($ini[1], $g($lalu[1], '+1'));
    if ($awal > $akhir) return null;
    return ['awal' => $awal, 'akhir' => $akhir, 'awal_lalu' => $g($awal, '-1'), 'akhir_lalu' => $g($akhir, '-1')];
}

switch ($_GET['q'] ?? '') {
    case 'tahun':
        $out = array_map(fn($r) => (int) $r['tahun'], ambil($db, "SELECT DISTINCT t.tahun " . DARI . " ORDER BY t.tahun")); break;
    case 'kategori_list':
        $out = array_column(ambil($db, "SELECT DISTINCT kategori FROM dim_produk WHERE produk_key <> -1 ORDER BY kategori"), 'kategori'); break;
    case 'vendor_list':
        $out = array_column(ambil($db, "SELECT nama_vendor FROM dim_vendor WHERE vendor_key <> -1 ORDER BY nama_vendor"), 'nama_vendor'); break;
    case 'kpi':
        $out = ['sekarang' => kpi($db, $tahun, $kategori, null, $vendor)];
        if ($tahun !== null && ($ps = periodeSama($db, $tahun)))
            $out['banding'] = ['periode' => $ps, 'ini' => kpi($db, null, $kategori, [$ps['awal'], $ps['akhir']], $vendor),
                               'lalu' => kpi($db, null, $kategori, [$ps['awal_lalu'], $ps['akhir_lalu']], $vendor)];
        $out['rentang'] = $tahun !== null ? ambil($db, "SELECT MIN(t.bulan) AS b1, MAX(t.bulan) AS b2 " . DARI . " WHERE t.tahun = :th", [':th' => $tahun])[0] : null;
        break;
    case 'tren':        // P1
        [$w, $p] = filter($tahun, $kategori, null, $vendor);
        $out = angka(ambil($db, "SELECT t.tahun, t.bulan, SUM(f.nilai_pembelian) AS nilai " . DARI . " $w GROUP BY t.tahun, t.bulan ORDER BY t.tahun, t.bulan", $p), ['tahun', 'bulan', 'nilai']); break;
    case 'produk_top':  // P2
        [$w, $p] = filter($tahun, $kategori, null, $vendor);
        $out = angka(ambil($db, "SELECT p.nama_produk, SUM(f.nilai_pembelian) AS nilai " . DARI . " $w GROUP BY p.product_id, p.nama_produk ORDER BY nilai DESC LIMIT 10", $p), ['nilai']); break;
    case 'vendor':      // P3 (sengaja tanpa filter vendor)
        [$w, $p] = filter($tahun, $kategori);
        $out = angka(ambil($db, "SELECT v.nama_vendor, SUM(f.nilai_pembelian) AS nilai " . DARI . " JOIN dim_vendor v ON v.vendor_key = f.vendor_key $w GROUP BY v.vendor_key, v.nama_vendor ORDER BY nilai DESC LIMIT 10", $p), ['nilai']); break;
    case 'karyawan':    // P4
        [$w, $p] = filter($tahun, $kategori, null, $vendor);
        $out = angka(ambil($db, "SELECT k.nama_karyawan, SUM(f.nilai_pembelian) AS nilai, COUNT(DISTINCT f.purchase_order_id) AS po " . DARI . " JOIN dim_karyawan k ON k.karyawan_key = f.karyawan_key $w GROUP BY k.karyawan_key, k.nama_karyawan ORDER BY nilai DESC LIMIT 10", $p), ['nilai', 'po']); break;
    case 'pengiriman':  // P5
        [$w, $p] = filter($tahun, $kategori, null, $vendor);
        $out = angka(ambil($db, "SELECT s.nama_metode_kirim, COUNT(DISTINCT f.purchase_order_id) AS po, AVG(f.selisih_hari_kirim) AS rata_hari,
                                        SUM(f.jumlah_ditolak) AS ditolak, SUM(f.jumlah_diterima) AS diterima, SUM(f.nilai_pembelian) AS nilai " . DARI . "
                                 JOIN dim_metode_kirim s ON s.metode_kirim_key = f.metode_kirim_key $w GROUP BY s.metode_kirim_key, s.nama_metode_kirim ORDER BY s.nama_metode_kirim", $p), ['po', 'rata_hari', 'ditolak', 'diterima', 'nilai']);
        foreach ($out as &$r) $r['persen_ditolak'] = $bagi($r['ditolak'], $r['diterima']);
        unset($r); break;
    case 'analisis':
        $rg = ambil($db, "SELECT MIN(t.tanggal) AS awal, MAX(t.tanggal) AS akhir " . DARI)[0];
        $k = kpi($db, null, null); $tot = (float) $k['nilai_pembelian'];
        $out = ['ringkasan' => ['nilai_pembelian' => $tot, 'jumlah_po' => $k['jumlah_po'], 'nilai_per_po' => $bagi($tot, $k['jumlah_po']), 'persen_ditolak' => $k['persen_ditolak'],
                'vendor_aktif' => $k['vendor_aktif'], 'vendor_terdaftar' => (int) ambil($db, "SELECT COUNT(*) AS c FROM dim_vendor WHERE vendor_key <> -1")[0]['c'], 'awal' => $rg['awal'], 'akhir' => $rg['akhir']]];
        $out['pertumbuhan'] = [];
        foreach (array_column(ambil($db, "SELECT DISTINCT t.tahun " . DARI . " ORDER BY t.tahun"), 'tahun') as $th) {
            if (!($ps = periodeSama($db, (int) $th))) continue;
            $a = kpi($db, null, null, [$ps['awal'], $ps['akhir']]); $b = kpi($db, null, null, [$ps['awal_lalu'], $ps['akhir_lalu']]);
            $out['pertumbuhan'][] = ['tahun' => (int) $th, 'awal' => $ps['awal'], 'akhir' => $ps['akhir'], 'nilai' => $a['nilai_pembelian'], 'nilai_lalu' => $b['nilai_pembelian'], 'naik' => $bagi($a['nilai_pembelian'] - $b['nilai_pembelian'], $b['nilai_pembelian'])];
        }
        $out['per_bulan'] = angka(ambil($db, "SELECT t.tahun, t.bulan, SUM(f.nilai_pembelian) AS nilai, COUNT(DISTINCT f.purchase_order_id) AS po " . DARI . " GROUP BY t.tahun, t.bulan ORDER BY t.tahun, t.bulan"), ['tahun', 'bulan', 'nilai', 'po']);
        $out['kategori'] = angka(ambil($db, "SELECT p.kategori, SUM(f.nilai_pembelian) AS nilai, SUM(f.jumlah_ditolak) AS ditolak, SUM(f.jumlah_diterima) AS diterima " . DARI . " GROUP BY p.kategori ORDER BY nilai DESC"), ['nilai', 'ditolak', 'diterima']);
        foreach ($out['kategori'] as &$r) { $r['porsi'] = $bagi($r['nilai'], $tot); $r['persen_ditolak'] = $bagi($r['ditolak'], $r['diterima']); } unset($r);
        $out['produk_top'] = angka(ambil($db, "SELECT p.nama_produk, SUM(f.nilai_pembelian) AS nilai " . DARI . " GROUP BY p.product_id, p.nama_produk ORDER BY nilai DESC LIMIT 10"), ['nilai']);
        $out['vendor_top'] = angka(ambil($db, "SELECT v.nama_vendor, SUM(f.nilai_pembelian) AS nilai " . DARI . " JOIN dim_vendor v ON v.vendor_key = f.vendor_key GROUP BY v.vendor_key, v.nama_vendor ORDER BY nilai DESC LIMIT 10"), ['nilai']);
        foreach ($out['vendor_top'] as &$r) $r['porsi'] = $bagi($r['nilai'], $tot); unset($r);
        $out['konsentrasi'] = ['top10' => $bagi(array_sum(array_column($out['vendor_top'], 'nilai')), $tot)];
        $out['rating'] = angka(ambil($db, "SELECT v.rating_kredit, SUM(f.nilai_pembelian) AS nilai, COUNT(DISTINCT v.vendor_key) AS vendor " . DARI . " JOIN dim_vendor v ON v.vendor_key = f.vendor_key GROUP BY v.rating_kredit ORDER BY v.rating_kredit"), ['nilai', 'vendor']);
        foreach ($out['rating'] as &$r) $r['porsi'] = $bagi($r['nilai'], $tot); unset($r);
        $out['vendor_tolak'] = angka(ambil($db, "SELECT v.nama_vendor, SUM(f.jumlah_ditolak) / SUM(f.jumlah_diterima) AS persen_ditolak, SUM(f.jumlah_diterima) AS diterima " . DARI . " JOIN dim_vendor v ON v.vendor_key = f.vendor_key GROUP BY v.vendor_key, v.nama_vendor HAVING SUM(f.jumlah_diterima) >= 500 ORDER BY persen_ditolak DESC LIMIT 1"), ['persen_ditolak', 'diterima'])[0] ?? null;
        $out['karyawan'] = angka(ambil($db, "SELECT k.nama_karyawan, k.jabatan, SUM(f.nilai_pembelian) AS nilai, COUNT(DISTINCT f.purchase_order_id) AS po " . DARI . " JOIN dim_karyawan k ON k.karyawan_key = f.karyawan_key GROUP BY k.karyawan_key, k.nama_karyawan, k.jabatan ORDER BY nilai DESC"), ['nilai', 'po']);
        foreach ($out['karyawan'] as &$r) $r['nilai_per_po'] = $bagi($r['nilai'], $r['po']); unset($r);
        $out['metode'] = angka(ambil($db, "SELECT s.nama_metode_kirim, COUNT(DISTINCT f.purchase_order_id) AS po, AVG(f.selisih_hari_kirim) AS rata_hari, SUM(f.jumlah_ditolak) AS ditolak, SUM(f.jumlah_diterima) AS diterima, SUM(f.nilai_pembelian) AS nilai " . DARI . " JOIN dim_metode_kirim s ON s.metode_kirim_key = f.metode_kirim_key GROUP BY s.metode_kirim_key, s.nama_metode_kirim ORDER BY rata_hari"), ['po', 'rata_hari', 'ditolak', 'diterima', 'nilai']);
        foreach ($out['metode'] as &$r) $r['persen_ditolak'] = $bagi($r['ditolak'], $r['diterima']); unset($r);
        $out['kualitas'] = ['belum_dikirim' => (int) ambil($db, "SELECT COUNT(DISTINCT f.purchase_order_id) AS c " . DARI . " WHERE f.selisih_hari_kirim IS NULL")[0]['c'],
            'bulan_terakhir' => ambil($db, "SELECT MAX(t.tanggal) AS tanggal_akhir, COUNT(DISTINCT t.tanggal) AS hari_ada " . DARI . " WHERE t.tahun * 100 + t.bulan = (SELECT MAX(t2.tahun * 100 + t2.bulan) FROM fact_pembelian f2 JOIN dim_tanggal t2 ON t2.tanggal_key = f2.tanggal_key)")[0]];
        $out['kualitas']['bulan_terakhir']['hari_ada'] = (int) $out['kualitas']['bulan_terakhir']['hari_ada'];
        break;
    case 'po':          // penjelajah PO
        [$w, $p] = filter($tahun, $kategori, null, $vendor);
        if (($c = trim($_GET['cari'] ?? '')) !== '') { $w .= " AND (CAST(f.purchase_order_id AS CHAR) LIKE :c1 OR v.nama_vendor LIKE :c2)"; $p[':c1'] = $p[':c2'] = "%$c%"; }
        $hal = max(1, (int) ($_GET['hal'] ?? 1)); $per = 15;
        $J = DARI . " JOIN dim_vendor v ON v.vendor_key = f.vendor_key JOIN dim_karyawan k ON k.karyawan_key = f.karyawan_key JOIN dim_metode_kirim s ON s.metode_kirim_key = f.metode_kirim_key $w";
        $total = (int) ambil($db, "SELECT COUNT(DISTINCT f.purchase_order_id) AS c $J", $p)[0]['c'];
        $rows = angka(ambil($db, "SELECT f.purchase_order_id AS nomor, MIN(t.tanggal) AS tanggal, v.nama_vendor AS vendor, k.nama_karyawan AS karyawan, s.nama_metode_kirim AS metode,
                SUM(f.nilai_pembelian) AS nilai, SUM(f.jumlah_ditolak) AS ditolak $J GROUP BY f.purchase_order_id, v.nama_vendor, k.nama_karyawan, s.nama_metode_kirim
                ORDER BY tanggal DESC, nomor DESC LIMIT $per OFFSET " . (($hal - 1) * $per), $p), ['nilai', 'ditolak']);
        $out = ['total' => $total, 'hal' => $hal, 'per_hal' => $per, 'rows' => $rows]; break;
    default: http_response_code(400); $out = ['error' => 'Parameter q tidak dikenal'];
}
echo json_encode($out);
