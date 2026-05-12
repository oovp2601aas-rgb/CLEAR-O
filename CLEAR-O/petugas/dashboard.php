<?php
require_once '../includes/auth.php';
requirePetugas();
require_once '../db.php';
$totalPelanggaran=$pdo->query("SELECT COUNT(*) FROM pelanggaran WHERE DATE(waktu)=CURDATE()")->fetchColumn();
$kendaraanUnik=$pdo->query("SELECT COUNT(DISTINCT nomor_plat) FROM pelanggaran WHERE DATE(waktu)=CURDATE()")->fetchColumn();
$cctvAktif=$pdo->query("SELECT COUNT(*) FROM cctv WHERE status='aktif'")->fetchColumn();
$cctvOffline=$pdo->query("SELECT COUNT(*) FROM cctv WHERE status='offline'")->fetchColumn();
$grafik=[];
for($h=0;$h<24;$h++){$s=$pdo->prepare("SELECT COUNT(*) FROM pelanggaran WHERE HOUR(waktu)=? AND DATE(waktu)=CURDATE()");$s->execute([$h]);$grafik[$h]=(int)$s->fetchColumn();}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dashboard — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="page-header">
        <div><h1>Dashboard</h1><p>Ringkasan kondisi lalu lintas dan pelanggaran</p></div>
        <div class="last-update">Terakhir diperbarui<br><strong id="clock"></strong></div>
    </div>
    <div class="stat-grid">
        <div class="stat-card red"><div><div class="stat-label">Total Pelanggaran</div><div class="stat-value"><?=$totalPelanggaran?></div><div class="stat-sub">Hari ini</div></div>
        <div style="width:60px;height:60px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div></div>

        <div class="stat-card orange"><div><div class="stat-label">Kendaraan Melanggar</div><div class="stat-value"><?=$kendaraanUnik?></div><div class="stat-sub">Unik hari ini</div></div>
        <div style="width:60px;height:60px;background:#fff7ed;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div></div>

        <div class="stat-card green"><div><div class="stat-label">CCTV Aktif</div><div class="stat-value"><?=$cctvAktif?></div><div class="stat-sub">Dari <?=$cctvAktif+$cctvOffline?> total</div></div>
        <div style="width:60px;height:60px;background:#f0fdf4;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
        </div></div>

        <div class="stat-card gray"><div><div class="stat-label">CCTV Tidak Aktif</div><div class="stat-value"><?=$cctvOffline?></div><div class="stat-sub">Perlu perbaikan</div></div>
        <div style="width:60px;height:60px;background:#f8fafc;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="1" y1="1" x2="23" y2="23"/><path d="M21 21H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h3m3-3h6l2 3h4a2 2 0 0 1 2 2v9.34"/><circle cx="12" cy="13" r="4" stroke-dasharray="4 2"/></svg>
        </div></div>
    </div>
    <div class="dash-row">
        <div class="chart-box"><h3>Grafik Pelanggaran per Jam</h3><canvas id="grafikJam" height="120"></canvas></div>
        <div class="notif-box">
            <h3>Notifikasi Real-time</h3>
            <div class="notif-list">
                <div class="notif-item warning">
                        ⚠️ Pelanggaran terdeteksi di Jl. Rasuna Said</div>
                <div class="notif-item warning">
                        ⚠️ Pelanggaran terdeteksi di Jl. Gatot Subroto</div>
                <div class="notif-item info">Pelanggaran terdeteksi di Jl. Sudirman</div>
                <div class="notif-item danger">CCTV-05 offline — segera periksa</div>
            </div>
        </div>
    </div>
    <div style="background:#2563eb;border-radius:12px;padding:22px 24px;margin-top:20px;">
        <h3 style="font-size:1.3rem;font-weight:700;color:#fff;margin-bottom:14px;">Aksi Cepat</h3>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="pelanggaran.php" style="display:flex;align-items:center;gap:8px;padding:10px 18px;background:#fff;color:#2563eb;border:none;border-radius:8px;font-size:.88rem;font-weight:600;text-decoration:none;transition:all .15s;" onmouseover="this.style.background='#e0e7ff'" onmouseout="this.style.background='#fff'">
                Lihat Semua Pelanggaran
            </a>
            <a href="cctv-live.php" style="display:flex;align-items:center;gap:8px;padding:10px 18px;background:#fff;color:#2563eb;border:none;border-radius:8px;font-size:.88rem;font-weight:600;text-decoration:none;transition:all .15s;" onmouseover="this.style.background='#e0e7ff'" onmouseout="this.style.background='#fff'">
                Cek Status CCTV
            </a>
            <a href="laporan.php" style="display:flex;align-items:center;gap:8px;padding:10px 18px;background:#fff;color:#2563eb;border:none;border-radius:8px;font-size:.88rem;font-weight:600;text-decoration:none;transition:all .15s;" onmouseover="this.style.background='#e0e7ff'" onmouseout="this.style.background='#fff'">
                Export Laporan
            </a>
        </div>
    </div>
</div>
<script>
function updateClock(){document.getElementById('clock').textContent=new Date().toLocaleTimeString('id-ID');}
setInterval(updateClock,1000);updateClock();
new Chart(document.getElementById('grafikJam'), {
    type: 'line',
    data: {
        labels: <?=json_encode(array_map(fn($h)=>str_pad($h,2,'0',STR_PAD_LEFT).':00',range(0,23)))?>,
        datasets: [{
            label: 'Pelanggaran',
            data: <?=json_encode(array_values($grafik))?>,
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.08)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#3b82f6',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 8,
            pointHoverBackgroundColor: '#2563eb',
            pointHoverBorderColor: '#fff',
            pointHoverBorderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: { display: false },
            tooltip: {
                enabled: true,
                backgroundColor: '#1e293b',
                titleColor: '#94a3b8',
                bodyColor: '#fff',
                padding: 12,
                cornerRadius: 10,
                displayColors: false,
                titleFont: { size: 12 },
                bodyFont: { size: 14, weight: 'bold' },
                callbacks: {
                    title: ctx => '🕐 ' + ctx[0].label,
                    label: ctx => '⚠️ ' + ctx.raw + ' pelanggaran',
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, color: '#94a3b8' },
                grid: { color: '#f1f5f9' }
            },
            x: {
                ticks: { color: '#94a3b8', maxRotation: 0 },
                grid: { color: '#f1f5f9' }
            }
        },
        animations: {
            tension: {
                duration: 300,
                easing: 'linear',
            }
        }
    }
});
</script>
</body></html>