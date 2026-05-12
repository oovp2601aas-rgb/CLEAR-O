<?php
require_once '../includes/auth.php';
requirePetugas();
require_once '../db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: pelanggaran.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM pelanggaran WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) { header('Location: pelanggaran.php'); exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'ubah_status') {
        $newStatus = $_POST['status'] ?? '';
        $allowed = ['belum_diproses','dikonfirmasi','disanksi','selesai'];
        if (in_array($newStatus, $allowed)) {
            $pdo->prepare("UPDATE pelanggaran SET status=? WHERE id=?")->execute([$newStatus, $id]);
            $msg = 'Status berhasil diperbarui.';
            $p['status'] = $newStatus;
        }
    }
    if ($action === 'hapus') {
        $pdo->prepare("DELETE FROM pelanggaran WHERE id=?")->execute([$id]);
        header('Location: pelanggaran.php');
        exit;
    }
}

$statusLabel = [
    'belum_diproses' => 'Belum Diproses',
    'dikonfirmasi'   => 'Dikonfirmasi',
    'disanksi'       => 'Disanksi',
    'selesai'        => 'Selesai',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Detail Pelanggaran — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .detail-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 16px rgba(0,0,0,.07); border: 1px solid #e2e8f0; }
        .detail-card h3 { font-size: .95rem; font-weight: 700; color: #1e293b; margin: 0 0 18px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 8px; }
        .detail-row { display: flex; justify-content: space-between; align-items: flex-start; padding: 10px 0; border-bottom: 1px solid #f8fafc; font-size: .88rem; gap: 12px; }
        .detail-row:last-child { border-bottom: none; }
        .detail-row .label { color: #64748b; font-weight: 500; flex-shrink: 0; }
        .detail-row .value { color: #0f172a; font-weight: 600; text-align: right; }
        .foto-box { background: #f8fafc; border-radius: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 200px; border: 1.5px dashed #cbd5e1; }
        .foto-box img { width: 100%; height: 240px; object-fit: cover; border-radius: 10px; }
        .foto-box .no-foto { color: #94a3b8; text-align: center; padding: 40px 20px; }
        .status-form { display: flex; gap: 10px; align-items: center; margin-top: 4px; }
        .status-form select { padding: 8px 12px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: .88rem; color: #0f172a; outline: none; background: #fff; flex: 1; }
        .status-form select:focus { border-color: #2563eb; }
        .btn-update { padding: 8px 18px; background: #2563eb; color: #fff; border: none; border-radius: 8px; font-size: .88rem; font-weight: 600; cursor: pointer; }
        .btn-update:hover { background: #1d4ed8; }
        .btn-hapus { padding: 8px 18px; background: #fef2f2; color: #dc2626; border: 1.5px solid #fecaca; border-radius: 8px; font-size: .88rem; font-weight: 600; cursor: pointer; }
        .btn-hapus:hover { background: #fee2e2; }
        .btn-back { display: inline-flex; align-items: center; gap: 7px; padding: 9px 18px; background: #f1f5f9; color: #374151; border-radius: 8px; font-size: .88rem; font-weight: 600; text-decoration: none; border: 1.5px solid #e2e8f0; }
        .btn-back:hover { background: #e2e8f0; }
        .timeline { list-style: none; padding: 0; margin: 0; }
        .timeline li { display: flex; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; font-size: .85rem; }
        .timeline li:last-child { border-bottom: none; }
        .tl-dot { width: 10px; height: 10px; border-radius: 50%; background: #2563eb; flex-shrink: 0; margin-top: 4px; }
        @media (max-width: 768px) { .detail-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">

    <!-- Header -->
    <div class="page-header">
        <div>
            <h1>Detail Pelanggaran</h1>
            <p>Informasi lengkap pelanggaran #<?=htmlspecialchars($p['kode'])?></p>
        </div>
        <a href="pelanggaran.php" class="btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali
        </a>
    </div>

    <!-- Notif -->
    <?php if ($msg): ?>
    <div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:10px 16px;border-radius:8px;margin-bottom:16px;">
        &#10003; <?=htmlspecialchars($msg)?>
    </div>
    <?php endif; ?>

    <div class="detail-grid">

        <!-- Info Pelanggaran -->
        <div class="detail-card">
            <h3>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="13" y2="17"/></svg>
                Informasi Pelanggaran
            </h3>
            <div class="detail-row"><span class="label">Kode</span><span class="value"><?=htmlspecialchars($p['kode'])?></span></div>
            <div class="detail-row"><span class="label">Nomor Plat</span><span class="value" style="font-size:1rem;color:#1d4ed8;"><?=htmlspecialchars($p['nomor_plat'])?></span></div>
            <div class="detail-row"><span class="label">Jenis Pelanggaran</span><span class="value"><?=htmlspecialchars($p['jenis'])?></span></div>
            <div class="detail-row"><span class="label">Lokasi</span><span class="value"><?=htmlspecialchars($p['lokasi'])?></span></div>
            <div class="detail-row"><span class="label">Waktu</span><span class="value"><?=date('d/m/Y H:i', strtotime($p['waktu']))?></span></div>
            <div class="detail-row">
                <span class="label">Status</span>
                <span class="value"><span class="badge badge-<?=$p['status']?>"><?=$statusLabel[$p['status']] ?? ucfirst($p['status'])?></span></span>
            </div>
        </div>

        <!-- Foto Bukti -->
        <div class="detail-card">
            <h3>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                Foto Bukti
            </h3>
            <div class="foto-box">
                <?php if (!empty($p['foto'])): ?>
                    <img src="../uploads/<?=htmlspecialchars($p['foto'])?>" alt="Foto Bukti">
                <?php else: ?>
                    <div class="no-foto">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:10px;"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        <p style="margin:0;font-size:.85rem;">Tidak ada foto</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Ubah Status -->
        <div class="detail-card">
            <h3>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                Ubah Status
            </h3>
            <p style="font-size:.85rem;color:#64748b;margin:0 0 14px;">Status saat ini: <strong><?=$statusLabel[$p['status']] ?? $p['status']?></strong></p>
            <form method="POST">
                <input type="hidden" name="action" value="ubah_status">
                <div class="status-form">
                    <select name="status">
                        <option value="belum_diproses" <?=$p['status']==='belum_diproses'?'selected':''?>>Belum Diproses</option>
                        <option value="dikonfirmasi"   <?=$p['status']==='dikonfirmasi'?'selected':''?>>Dikonfirmasi</option>
                        <option value="disanksi"       <?=$p['status']==='disanksi'?'selected':''?>>Disanksi</option>
                        <option value="selesai"        <?=$p['status']==='selesai'?'selected':''?>>Selesai</option>
                    </select>
                    <button type="submit" class="btn-update">Simpan</button>
                </div>
            </form>
        </div>

        <!-- Aksi -->
        <div class="detail-card">
            <h3>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                Hapus Data
            </h3>
            <p style="font-size:.85rem;color:#64748b;margin:0 0 14px;">Hapus data pelanggaran ini secara permanen dari sistem.</p>
            <form method="POST" onsubmit="return confirm('Yakin hapus pelanggaran <?=htmlspecialchars($p['kode'])?>?')">
                <input type="hidden" name="action" value="hapus">
                <button type="submit" class="btn-hapus">Hapus Pelanggaran Ini</button>
            </form>
        </div>

    </div>
</div>
</body>
</html>