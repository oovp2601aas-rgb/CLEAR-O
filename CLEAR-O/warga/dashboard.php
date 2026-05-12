<?php
require_once '../includes/auth.php';
requireWarga();
require_once '../db.php';
$uid=$_SESSION['user_id'];
$s=$pdo->prepare("SELECT COUNT(*) FROM pelanggaran WHERE user_id=?");$s->execute([$uid]);$total=$s->fetchColumn();
$s=$pdo->prepare("SELECT COUNT(*) FROM pelanggaran WHERE user_id=? AND status='belum_diproses'");$s->execute([$uid]);$belum=$s->fetchColumn();
$s=$pdo->prepare("SELECT COUNT(*) FROM pelanggaran WHERE user_id=? AND status IN('disanksi','selesai')");$s->execute([$uid]);$sudah=$s->fetchColumn();
$s=$pdo->prepare("SELECT COALESCE(SUM(denda),0) FROM pelanggaran WHERE user_id=? AND status='belum_diproses'");$s->execute([$uid]);$denda=$s->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dashboard — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="page-header">
        <div><h1>Dashboard</h1><p>Selamat datang, <?=htmlspecialchars($_SESSION['nama']??$_SESSION['username'])?>!</p></div>
        <div class="last-update">Terakhir diperbarui<br><strong id="clock"></strong></div>
    </div>
    <div style="background:#2563eb;border-radius:12px;padding:22px 24px;color:#fff;display:flex;align-items:center;gap:18px;margin-bottom:24px;">
        <div style="background:rgba(255,255,255,.2);border-radius:50%;width:60px;height:60px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div>
            <div style="font-size:1.2rem;font-weight:700;">Selamat Datang, <?=htmlspecialchars($_SESSION['username'])?>!</div>
            <div style="opacity:.85;font-size:.9rem;margin-top:2px;">Anda login sebagai Warga. Akses menu untuk melihat riwayat pelanggaran Anda.</div>
        </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
        <!-- Total Pelanggaran -->
        <div style="background:#fff;border-radius:12px;padding:20px 24px;box-shadow:0 2px 16px rgba(0,0,0,.07);border-left:4px solid #3b82f6;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div style="font-size:.85rem;color:#64748b;margin-bottom:8px;">Total Pelanggaran Anda</div>
                <div style="font-size:2rem;font-weight:700;color:#1e293b;"><?=$total?></div>
                <div style="font-size:.78rem;color:#94a3b8;margin-top:4px;">Sepanjang waktu</div>
            </div>
            <div style="width: 60px;height: 60px;background:#eff6ff;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><circle cx="12" cy="17" r="0.5" fill="#3b82f6"/></svg>
            </div>
        </div>

        <!-- Denda Belum Dibayar -->
        <div style="background:#fff;border-radius:12px;padding:20px 24px;box-shadow:0 2px 16px rgba(0,0,0,.07);border-left:4px solid #ef4444;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div style="font-size:.85rem;color:#64748b;margin-bottom:8px;">Denda Belum Dibayar</div>
                <div style="font-size:2rem;font-weight:700;color:#1e293b;"><?=$belum?></div>
                <div style="font-size:.78rem;color:#94a3b8;margin-top:4px;">Rp <?=number_format($denda,0,',','.')?></div>
            </div>
            <div style="width:60px;height:60px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><circle cx="12" cy="17" r="0.5" fill="#ef4444"/></svg>
            </div>
        </div>

        <!-- Sudah Dibayar -->
        <div style="background:#fff;border-radius:12px;padding:20px 24px;box-shadow:0 2px 16px rgba(0,0,0,.07);border-left:4px solid #22c55e;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <div style="font-size:.85rem;color:#64748b;margin-bottom:8px;">Sudah Dibayar</div>
                <div style="font-size:2rem;font-weight:700;color:#1e293b;"><?=$sudah?></div>
                <div style="font-size:.78rem;color:#94a3b8;margin-top:4px;">Terima kasih</div>
            </div>
            <div style="width:60px;height:60px;background:#f0fdf4;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
        </div>
    </div>
    <?php if($belum>0):?>
    <div style="background:#fef2f2;border:1.5px solid #fecaca;border-left:4px solid #ef4444;border-radius:10px;padding:18px 20px;margin-bottom:22px;display:flex;align-items:flex-start;gap:14px;">
        <div style="width:36px;height:36px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <div>
            <div style="font-weight:700;color:#dc2626;font-size:.95rem;">Perhatian: Ada Denda yang Belum Dibayar</div>
            <div style="color:#ef4444;font-size:.87rem;margin:4px 0 12px;">Anda memiliki <?=$belum?> pelanggaran yang belum dilunasi.</div>
            <a href="laporan.php" style="background:#dc2626;color:#fff;padding:9px 20px;border-radius:7px;font-size:.88rem;font-weight:600;text-decoration:none;">Lihat Detail & Bayar</a>
        </div>
    </div>
    <?php endif;?>
    <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 2px 16px rgba(0,0,0,.07);margin-bottom:22px;">
        <h3 style="font-size:1rem;font-weight:600;margin-bottom:14px;">Aktivitas Terbaru</h3>
        <div style="background:#eff6ff;border-radius:7px;padding:12px 14px;margin-bottom:8px;font-size:.88rem;color:#1d4ed8;">Selamat datang di Sistem Monitoring</div>
        <?php if($belum>0):?><div style="background:#fef2f2;border-radius:7px;padding:12px 14px;font-size:.88rem;color:#dc2626;">Anda memiliki <?=$belum?> denda yang belum dibayar</div><?php endif;?>
    </div>
    <div style="background:#16a34a;border-radius:12px;padding:22px 24px;color:#fff;">
        <h3 style="font-size:1rem;font-weight:700;margin-bottom:14px;">Informasi Penting</h3>
        <div style="display:flex;flex-direction:column;gap:8px;font-size:.9rem;opacity:.92;">
            <div>✓ Periksa riwayat pelanggaran Anda secara berkala</div>
            <div>✓ Bayar denda tepat waktu untuk menghindari sanksi tambahan</div>
            <div>✓ Gunakan menu Laporan untuk melihat detail pelanggaran</div>
            <div>✓ Hubungi customer service jika ada pertanyaan</div>
        </div>
    </div>
</div>
<script>function updateClock(){document.getElementById('clock').textContent=new Date().toLocaleTimeString('id-ID');}setInterval(updateClock,1000);updateClock();</script>
</body></html>