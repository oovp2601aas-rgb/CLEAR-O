<?php
require_once '../includes/auth.php';
requirePetugas();
require_once '../db.php';

$periode = $_GET['periode'] ?? 'bulanan';
$dari    = $_GET['dari']    ?? date('Y-01-01');
$sampai  = $_GET['sampai']  ?? date('Y-m-d');

// ✅ GANTI query lama dengan ini:
$stmt = $pdo->prepare("SELECT COUNT(*) FROM pelanggaran WHERE waktu BETWEEN ? AND ?");
$stmt->execute([$dari . ' 00:00:00', $sampai . ' 23:59:59']);
$total = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM pelanggaran WHERE status IN('disanksi','selesai') AND waktu BETWEEN ? AND ?");
$stmt->execute([$dari . ' 00:00:00', $sampai . ' 23:59:59']);
$sanksi = $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM pelanggaran WHERE DATE(waktu)=CURDATE() AND waktu BETWEEN ? AND ?");
$stmt->execute([$dari . ' 00:00:00', $sampai . ' 23:59:59']);
$hariIni = $stmt->fetchColumn();

// Tren data
$trenData = [];
if ($periode === 'harian') {
    $cur = strtotime($dari);
    $end = strtotime($sampai);
    // Batasi max 30 hari biar chart tidak terlalu penuh
    $maxHari = 30;
    $count = 0;
    while ($cur <= $end && $count < $maxHari) {
        $tgl = date('Y-m-d', $cur);
        $s = $pdo->prepare("SELECT COUNT(*) FROM pelanggaran WHERE DATE(waktu)=?");
        $s->execute([$tgl]);
        $trenData[] = ['label' => date('d M', $cur), 'value' => (int)$s->fetchColumn()];
        $cur = strtotime('+1 day', $cur);
        $count++;
    }
} elseif ($periode === 'mingguan') {
    $cur = strtotime($dari);
    $end = strtotime($sampai);
    while ($cur <= $end) {
        $mingguMulai = date('Y-m-d', $cur);
        $mingguAkhir = date('Y-m-d', strtotime('+6 days', $cur));
        $s = $pdo->prepare("SELECT COUNT(*) FROM pelanggaran WHERE DATE(waktu) BETWEEN ? AND ?");
        $s->execute([$mingguMulai, $mingguAkhir]);
        $trenData[] = ['label' => date('d M', $cur), 'value' => (int)$s->fetchColumn()];
        $cur = strtotime('+7 days', $cur);
    }
} else {
    // bulanan
    for ($i = 5; $i >= 0; $i--) {
        $bulan = date('Y-m', strtotime("-$i months"));
        $s = $pdo->prepare("SELECT COUNT(*) FROM pelanggaran WHERE DATE_FORMAT(waktu,'%Y-%m')=? AND waktu BETWEEN ? AND ?");
        $s->execute([$bulan, $dari . ' 00:00:00', $sampai . ' 23:59:59']);
        $trenData[] = ['label' => date('M Y', strtotime("-$i months")), 'value' => (int)$s->fetchColumn()];
    }
}

$stmt = $pdo->prepare("SELECT lokasi, COUNT(*) as jml FROM pelanggaran WHERE waktu BETWEEN ? AND ? GROUP BY lokasi ORDER BY jml DESC LIMIT 6");
$stmt->execute([$dari . ' 00:00:00', $sampai . ' 23:59:59']);
$distribusi = $stmt->fetchAll(PDO::FETCH_ASSOC);

$laporanTerbaru = [
    ['judul'=>'Laporan Mingguan - Minggu 4 Januari 2026','tgl'=>'27 Jan 2026','jml'=>127],
    ['judul'=>'Laporan Mingguan - Minggu 3 Januari 2026','tgl'=>'20 Jan 2026','jml'=>98],
    ['judul'=>'Laporan Mingguan - Minggu 2 Januari 2026','tgl'=>'13 Jan 2026','jml'=>112],
    ['judul'=>'Laporan Mingguan - Minggu 1 Januari 2026','tgl'=>'6 Jan 2026','jml'=>89],
    ['judul'=>'Laporan Bulanan - Desember 2025','tgl'=>'31 Des 2025','jml'=>465],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Laporan — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
    .lap-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;}
    .lap-stat{border-radius:12px;padding:24px 20px;color:#fff;}
    .lap-stat.blue{background:linear-gradient(135deg,#3b82f6,#2563eb);}
    .lap-stat.purple{background:linear-gradient(135deg,#a855f7,#7c3aed);}
    .lap-stat.red{background:linear-gradient(135deg,#ef4444,#dc2626);}
    .lap-stat.green{background:linear-gradient(135deg,#22c55e,#16a34a);}
    .charts-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;}
    .chart-panel{background:#fff;border-radius:12px;padding:22px;box-shadow:0 2px 16px rgba(0,0,0,.07);}
    .chart-panel h3{font-size:1rem;font-weight:600;margin-bottom:16px;}
    .lap-terbaru{background:#1d4ed8;border-radius:12px;padding:22px;}
    .lap-terbaru h3{color:#fff;font-size:1rem;margin-bottom:16px;}
    .lap-item{background:#fff;border-radius:8px;padding:14px 16px;display:flex;align-items:center;gap:14px;margin-bottom:10px;}
    .lap-icon{width:36px;height:36px;background:#eff6ff;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;}
    .lap-info{flex:1;}
    .lap-info strong{font-size:.9rem;}
    .lap-info small{font-size:.78rem;color:#64748b;display:block;margin-top:2px;}
    .lap-actions{display:flex;gap:8px;}
    .btn-lihat{padding:6px 14px;border:1.5px solid #2563eb;color:#2563eb;border-radius:6px;font-size:.8rem;cursor:pointer;background:#fff;}
    .btn-dl{padding:6px 14px;border:1.5px solid #22c55e;color:#16a34a;border-radius:6px;font-size:.8rem;cursor:pointer;background:#fff;}
    .periode-bar{background:#fff;border-radius:10px;padding:16px 20px;margin-bottom:22px;display:flex;align-items:center;gap:14px;box-shadow:0 2px 8px rgba(0,0,0,.06);}
    .periode-bar select,.periode-bar input{padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:7px;font-size:.88rem;}
    .mdl-ov{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;}
    .mdl-ov.open{display:flex;}
    .mdl-bx{background:#fff;border-radius:14px;width:480px;max-width:95vw;overflow:hidden;}
    .mdl-hd{display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-bottom:1px solid #e2e8f0;}
    .mdl-bd{padding:20px;}
    .mdl-sum{background:#eff6ff;border-radius:10px;padding:16px 18px;margin-bottom:18px;}
    .mdl-row{display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid #f1f5f9;font-size:.88rem;}
    .mdl-row:last-child{border-bottom:none;}
    .mdl-ft{display:flex;gap:10px;padding:14px 20px;border-top:1px solid #f1f5f9;}
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="page-header">
        <div><h1>Laporan & Riwayat</h1><p>Evaluasi dan arsip data pelanggaran</p></div>
        <div style="display:flex;gap:12px;">
            <!-- Tombol Export PDF -->
            <button onclick="window.print()" style="background:linear-gradient(135deg, #ef4444, #dc2626); border:none; border-radius:10px; padding:10px 20px; display:flex; align-items:center; gap:10px; cursor:pointer; color:white; font-weight:600; font-size:0.85rem; box-shadow:0 4px 10px rgba(239,68,68,0.3); transition:0.2s;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter:drop-shadow(0 1px 1px rgba(0,0,0,0.1));">
                    <path d="M17 17H7V6H17V17Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    <path d="M7 10H3V19H21V10H17" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    <path d="M12 3V6" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M9 14H15" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                Export PDF
            </button>

            <!-- Tombol Export Excel -->
            <button onclick="window.location.href='export-excel.php'" style="background:linear-gradient(135deg, #22c55e, #16a34a); border:none; border-radius:10px; padding:10px 20px; display:flex; align-items:center; gap:10px; cursor:pointer; color:white; font-weight:600; font-size:0.85rem; box-shadow:0 4px 10px rgba(34,197,94,0.3); transition:0.2s;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 3H6C5.46957 3 4.96086 3.21071 4.58579 3.58579C4.21071 3.96086 4 4.46957 4 5V19C4 19.5304 4.21071 20.0391 4.58579 20.4142C4.96086 20.7893 5.46957 21 6 21H18C18.5304 21 19.0391 20.7893 19.4142 20.4142C19.7893 20.0391 20 19.5304 20 19V9L14 3Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    <path d="M14 3V9H20" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    <path d="M9 13H15" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M9 17H13" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                    <path d="M12 9H9" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                Export Excel
            </button>
        </div>
    </div>

    <div style="background:#fff;border-radius:12px;padding:16px 20px;margin-bottom:22px;display:flex;align-items:center;gap:14px;box-shadow:0 2px 8px rgba(0,0,0,.06);border:1px solid #e2e8f0;">
        <span style="display:flex;align-items:center;gap:6px;font-size:.88rem;font-weight:600;color:#374151;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
            Periode:
        </span>
        <select id="prd" style="padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.88rem;color:#0f172a;outline:none;background:#fff;" onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'">
            <option value="harian" <?=$periode==='harian'?'selected':''?>>Harian</option>
            <option value="mingguan" <?=$periode==='mingguan'?'selected':''?>>Mingguan</option>
            <option value="bulanan" <?=$periode==='bulanan'?'selected':''?>>Bulanan</option>
        </select>
        <input type="date" id="dari" value="<?=$dari?>" style="padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.88rem;color:#0f172a;outline:none;" onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'">
        <span style="font-size:.88rem;color:#64748b;">sampai</span>
        <input type="date" id="sampai" value="<?=$sampai?>" style="padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.88rem;color:#0f172a;outline:none;" onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'">
    </div>

    <div class="lap-stats">
        <div class="lap-stat blue"><div style="font-size:.82rem;opacity:.85;margin-bottom:8px;">Total Pelanggaran</div><div style="font-size:2.2rem;font-weight:700;"><?=$total?></div><div style="font-size:.75rem;opacity:.75;margin-top:4px;">6 bulan terakhir</div></div>
        <div class="lap-stat purple"><div style="font-size:.82rem;opacity:.85;margin-bottom:8px;">Rata-rata per Bulan</div><div style="font-size:2.2rem;font-weight:700;"><?=$total>0?round($total/6):0?></div><div style="font-size:.75rem;opacity:.75;margin-top:4px;">Dari data bulanan</div></div>
        <div class="lap-stat red"><div style="font-size:.82rem;opacity:.85;margin-bottom:8px;">Total Sanksi</div><div style="font-size:2.2rem;font-weight:700;"><?=$sanksi?></div><div style="font-size:.75rem;opacity:.75;margin-top:4px;"><?=$total>0?round($sanksi/$total*100):0?>% dari total</div></div>
        <div class="lap-stat green"><div style="font-size:.82rem;opacity:.85;margin-bottom:8px;">Pelanggaran Hari Ini</div><div style="font-size:2.2rem;font-weight:700;"><?=$hariIni?></div><div style="font-size:.75rem;opacity:.75;margin-top:4px;">Update real-time</div></div>
    </div>
    <div class="charts-row">
        <div class="chart-panel"><h3>Tren Pelanggaran Bulanan</h3><canvas id="chartTren" height="150"></canvas></div>
        <div class="chart-panel"><h3>Distribusi per Lokasi</h3><canvas id="chartDist" height="150"></canvas></div>
    </div>

    <div class="lap-terbaru">
        <h3>Laporan Terbaru</h3>
        <?php foreach($laporanTerbaru as $l):?>
        <div class="lap-item">
            <div style="width:42px;height:42px;background:#eff6ff;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="13" x2="15" y2="13"/>
                    <line x1="9" y1="17" x2="13" y2="17"/>
                </svg>
            </div>
            <div class="lap-info"><strong><?=htmlspecialchars($l['judul'])?></strong><small><?=$l['tgl']?> • <?=$l['jml']?> pelanggaran</small></div>
            <div class="lap-actions">
                <button class="btn-lihat" onclick='lihatLaporan(<?=htmlspecialchars(json_encode($l),ENT_QUOTES)?>)'
                    style="padding:7px 16px;background:#eff6ff;color:#2563eb;border:1.5px solid #bfdbfe;border-radius:8px;font-size:.82rem;font-weight:600;cursor:pointer;"
                    onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">Lihat</button>
                <button class="btn-dl" onclick='downloadLaporan(<?=htmlspecialchars(json_encode($l),ENT_QUOTES)?>)'
                    style="padding:7px 16px;background:#f0fdf4;color:#16a34a;border:1.5px solid #bbf7d0;border-radius:8px;font-size:.82rem;font-weight:600;cursor:pointer;"
                    onmouseover="this.style.background='#dcfce7'" onmouseout="this.style.background='#f0fdf4'">Download</button>
            </div>
        </div>
        <?php endforeach;?>
    </div>

</div>
<div class="mdl-ov" id="mdl-lap">
    <div class="mdl-bx">
        <div class="mdl-hd"><h3>Detail Laporan</h3><button onclick="document.getElementById('mdl-lap').classList.remove('open')" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">✕</button></div>
        <div class="mdl-bd">
            <div class="mdl-sum"><strong id="mdl-j"></strong><small id="mdl-t" style="display:block;color:#64748b;margin-top:2px;"></small><span id="mdl-n" style="font-size:1.5rem;font-weight:700;color:#2563eb;display:block;margin-top:8px;"></span></div>
            <div class="mdl-row"><span style="color:#64748b;">Status</span><span style="color:#16a34a;font-weight:600;">Selesai</span></div>
            <div class="mdl-row"><span style="color:#64748b;">Dibuat oleh</span><span>Sistem Otomatis</span></div>
            <div class="mdl-row"><span style="color:#64748b;">Format</span><span>PDF, Excel</span></div>
        </div>
        <div class="mdl-ft">
            <button onclick="document.getElementById('mdl-lap').classList.remove('open')" style="flex:1;padding:11px;background:#f1f5f9;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Tutup</button>
            <button onclick="downloadDariModal()" style="flex:1;padding:11px;background:#16a34a;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Download</button>
        </div>
    </div>
</div>
<script>

    function downloadLaporan(data) {
    // Buat konten laporan
    const content = `
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; padding: 30px; color: #1e293b; }
                h1 { color: #1d4ed8; border-bottom: 3px solid #1d4ed8; padding-bottom: 10px; }
                .info { background: #eff6ff; padding: 15px; border-radius: 8px; margin: 20px 0; }
                .info p { margin: 5px 0; font-size: 14px; }
                .badge { background: #dcfce7; color: #166534; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th { background: #1d4ed8; color: white; padding: 10px; text-align: left; }
                td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; font-size: 13px; }
                .footer { margin-top: 30px; color: #94a3b8; font-size: 12px; text-align: center; }
            </style>
        </head>
        <body>
            <h1>📋 ${data.judul}</h1>
            <div class="info">
                <p><strong>Tanggal:</strong> ${data.tgl}</p>
                <p><strong>Total Pelanggaran:</strong> ${data.jml} pelanggaran</p>
                <p><strong>Status:</strong> <span class="badge">Selesai</span></p>
                <p><strong>Dibuat oleh:</strong> Sistem Otomatis Clear-O</p>
                <p><strong>Diekspor:</strong> ${new Date().toLocaleString('id-ID')}</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Keterangan</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Judul Laporan</td><td>${data.judul}</td></tr>
                    <tr><td>Periode</td><td>${data.tgl}</td></tr>
                    <tr><td>Total Pelanggaran</td><td>${data.jml} kasus</td></tr>
                    <tr><td>Status Laporan</td><td>Selesai</td></tr>
                    <tr><td>Format</td><td>PDF / Excel</td></tr>
                    <tr><td>Sistem</td><td>Clear-O — Monitoring Pelanggaran Lalu Lintas</td></tr>
                    <tr><td>Instansi</td><td>Dishub / Polri Jakarta</td></tr>
                </tbody>
            </table>
            <div class="footer">
                <p>© 2025 Dishub/Polri — Sistem Monitoring Pelanggaran Lalu Lintas Clear-O</p>
                <p>Dokumen ini digenerate otomatis oleh sistem pada ${new Date().toLocaleString('id-ID')}</p>
            </div>
        </body>
        </html>
    `;

    // Buka di tab baru untuk print/save sebagai PDF
    const win = window.open('', '_blank');
    win.document.write(content);
    win.document.close();
    win.focus();
    setTimeout(() => win.print(), 500);
}

// Simpan data laporan yang sedang dibuka
let currentLaporan = null;

// Update fungsi lihatLaporan - tambah simpan data
function lihatLaporan(d) {
    currentLaporan = d; // simpan data
    document.getElementById('mdl-j').textContent = d.judul;
    document.getElementById('mdl-t').textContent = d.tgl;
    document.getElementById('mdl-n').textContent = d.jml + ' pelanggaran';
    document.getElementById('mdl-lap').classList.add('open');
}

// Fungsi download dari dalam modal
function downloadDariModal() {
    if (currentLaporan) {
        downloadLaporan(currentLaporan);
    }
}

new Chart(document.getElementById('chartTren'),{type:'bar',data:{labels:<?=json_encode(array_column($trenData,'label'))?>,datasets:[{data:<?=json_encode(array_column($trenData,'value'))?>,backgroundColor:'#3b82f6',borderRadius:6}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}});
const dl=<?=json_encode(array_column($distribusi,'lokasi'))?>;const dv=<?=json_encode(array_column($distribusi,'jml'))?>;
new Chart(document.getElementById('chartDist'),{type:'doughnut',data:{labels:dl.length?dl:['Belum ada data'],datasets:[{data:dv.length?dv:[1],backgroundColor:['#3b82f6','#a855f7','#ef4444','#22c55e','#f59e0b','#06b6d4']}]},options:{responsive:true,plugins:{legend:{position:'bottom'}}}});
document.getElementById('mdl-lap').addEventListener('click',function(e){if(e.target===this)this.classList.remove('open');});
document.getElementById('prd').addEventListener('change', filterLaporan);
document.getElementById('dari').addEventListener('change', filterLaporan);
document.getElementById('sampai').addEventListener('change', filterLaporan);

function filterLaporan() {
    const p = document.getElementById('prd').value;
    const d = document.getElementById('dari').value;
    const s = document.getElementById('sampai').value;
    window.location.href = `laporan.php?periode=${p}&dari=${d}&sampai=${s}`;
}
</script>
</body></html>