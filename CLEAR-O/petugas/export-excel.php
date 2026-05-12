<?php
require_once '../includes/auth.php';
requirePetugas();
require_once '../db.php';

// Ambil data pelanggaran
$rows = $pdo->query("SELECT kode, nomor_plat, lokasi, jenis, status, waktu, denda FROM pelanggaran ORDER BY waktu DESC")->fetchAll(PDO::FETCH_ASSOC);

// Set header untuk download Excel
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="laporan-pelanggaran-'.date('Y-m-d').'.xls"');
header('Cache-Control: max-age=0');
?>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        table { border-collapse: collapse; width: 100%; }
        th { background: #1d4ed8; color: #fff; padding: 10px; border: 1px solid #ddd; font-size: 12px; }
        td { padding: 8px 10px; border: 1px solid #ddd; font-size: 12px; }
        tr:nth-child(even) { background: #f8fafc; }
        .header { background: #1d4ed8; color: white; padding: 20px; margin-bottom: 10px; }
        h2 { color: #1d4ed8; margin-bottom: 5px; }
        p { color: #64748b; font-size: 11px; }
    </style>
</head>
<body>
<h2>Laporan Pelanggaran Lalu Lintas</h2>
<p>Clear-O — Sistem Monitoring Pelanggaran | Diekspor: <?= date('d/m/Y H:i') ?></p>
<br>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Tilang</th>
            <th>Nomor Plat</th>
            <th>Lokasi</th>
            <th>Jenis Pelanggaran</th>
            <th>Status</th>
            <th>Waktu</th>
            <th>Denda (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <?php if(empty($rows)): ?>
        <tr><td colspan="8" style="text-align:center;color:#94a3b8;">Belum ada data pelanggaran</td></tr>
        <?php else: ?>
        <?php foreach($rows as $i => $r): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($r['kode']) ?></td>
            <td><?= htmlspecialchars($r['nomor_plat']) ?></td>
            <td><?= htmlspecialchars($r['lokasi']) ?></td>
            <td><?= htmlspecialchars($r['jenis']) ?></td>
            <td><?= str_replace('_', ' ', ucfirst($r['status'])) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($r['waktu'])) ?></td>
            <td><?= number_format($r['denda'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="7" style="text-align:right;font-weight:bold;">Total Denda:</td>
            <td style="font-weight:bold;">
                <?= number_format(array_sum(array_column($rows, 'denda')), 0, ',', '.') ?>
            </td>
        </tr>
    </tfoot>
</table>
<br>
<p style="color:#94a3b8;">Total: <?= count($rows) ?> pelanggaran</p>
</body>
</html>