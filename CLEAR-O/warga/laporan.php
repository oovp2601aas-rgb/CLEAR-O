<?php
require_once '../includes/auth.php';
requireWarga();
require_once '../db.php';
$uid=$_SESSION['user_id'];
// Demo data — ganti dengan query real setelah ada user_id di pelanggaran
$demoData=[
    ['kode'=>'TRF-2026-0012','jenis'=>'Melanggar Lampu Merah','status'=>'belum_diproses','waktu'=>'2026-01-15 14:30:00','lokasi'=>'Jl. Sudirman No. 45','denda'=>500000,'bukti'=>'Foto CCTV'],
    ['kode'=>'TRF-2025-1287','jenis'=>'Parkir Sembarangan','status'=>'selesai','waktu'=>'2025-12-28 09:15:00','lokasi'=>'Jl. Gatot Subroto','denda'=>250000,'bukti'=>'Foto CCTV'],
    ['kode'=>'TRF-2025-0945','jenis'=>'Tidak Pakai Helm','status'=>'selesai','waktu'=>'2025-11-10 16:45:00','lokasi'=>'Jl. Thamrin','denda'=>250000,'bukti'=>'Foto CCTV'],
];
$total=count($demoData);
$belum=count(array_filter($demoData,fn($d)=>$d['status']==='belum_diproses'));
$sudah=count(array_filter($demoData,fn($d)=>$d['status']==='selesai'));
$totalDenda=array_sum(array_column($demoData,'denda'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Laporan Saya — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
    .w-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:22px;}
    .w-stat{border-radius:12px;padding:20px;color:#fff;}
    .w-stat.blue{background:linear-gradient(135deg,#3b82f6,#2563eb);}
    .w-stat.red{background:linear-gradient(135deg,#ef4444,#b91c1c);}
    .w-stat.green{background:linear-gradient(135deg,#22c55e,#15803d);}
    .w-stat.purple{background:linear-gradient(135deg,#a855f7,#7c3aed);}
    .p-item{background:#fff;border-radius:10px;padding:18px 20px;margin-bottom:12px;display:flex;align-items:center;gap:16px;box-shadow:0 2px 10px rgba(0,0,0,.06);}
    .p-icon{width:44px;height:44px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;}
    .p-body{flex:1;}
    .p-title{font-weight:600;font-size:.95rem;display:flex;align-items:center;gap:10px;margin-bottom:6px;}
    .p-meta{display:grid;grid-template-columns:1fr 1fr;gap:4px;font-size:.82rem;color:#64748b;}
    .p-actions{display:flex;flex-direction:column;gap:8px;align-items:flex-end;}
    .btn-bayar{background:#dc2626;color:#fff;padding:8px 18px;border-radius:7px;border:none;font-size:.85rem;font-weight:600;cursor:pointer;white-space:nowrap;}
    .btn-detail-w{background:#eff6ff;color:#2563eb;padding:7px 16px;border-radius:7px;border:1px solid #bfdbfe;font-size:.82rem;cursor:pointer;white-space:nowrap;}
    .mdl-ov2{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center;}
    .mdl-ov2.open{display:flex;}
    .mdl-bx2{background:#fff;border-radius:14px;width:460px;max-width:95vw;overflow:hidden;}
    .mdl-row2{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f1f5f9;font-size:.9rem;}
    .mdl-row2:last-child{border-bottom:none;}
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="page-header"><div><h1>Laporan & Riwayat</h1><p>Data pelanggaran dan sanksi atas nama Anda</p></div></div>
    <div class="w-stats">
        <div class="w-stat blue"><div style="font-size:.8rem;opacity:.85;margin-bottom:6px;">Total Pelanggaran</div><div style="font-size:2rem;font-weight:700;"><?=$total?></div><div style="font-size:.75rem;opacity:.75;margin-top:2px;">Sepanjang waktu</div></div>
        <div class="w-stat red"><div style="font-size:.8rem;opacity:.85;margin-bottom:6px;">Belum Dibayar</div><div style="font-size:2rem;font-weight:700;"><?=$belum?></div><div style="font-size:.75rem;opacity:.75;margin-top:2px;">Harap segera dilunasi</div></div>
        <div class="w-stat green"><div style="font-size:.8rem;opacity:.85;margin-bottom:6px;">Sudah Dibayar</div><div style="font-size:2rem;font-weight:700;"><?=$sudah?></div><div style="font-size:.75rem;opacity:.75;margin-top:2px;">Terima kasih</div></div>
        <div class="w-stat purple"><div style="font-size:.8rem;opacity:.85;margin-bottom:6px;">Total Denda</div><div style="font-size:2rem;font-weight:700;">Rp <?=number_format($totalDenda/1000,0)?>K</div><div style="font-size:.75rem;opacity:.75;margin-top:2px;">Akumulasi denda</div></div>
    </div>
    <?php if($belum>0):?>
    <div style="background:#fef2f2;border-left:4px solid #ef4444;border-radius:10px;padding:14px 18px;margin-bottom:20px;display:flex;align-items:center;gap:10px;">
        <div style="width:36px;height:36px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <div><div style="font-weight:700;color:#dc2626;font-size:.9rem;">Perhatian: Ada Denda yang Belum Dibayar</div><div style="color:#ef4444;font-size:.83rem;margin-top:2px;">Anda memiliki <?=$belum?> pelanggaran yang belum dilunasi.</div></div>
    </div>
    <?php endif;?>
    <div style="background:#1d4ed8;border-radius:12px 12px 0 0;padding:16px 20px;"><h3 style="color:#fff;font-size:1rem;font-weight:600;margin:0;">Detail Pelanggaran Anda</h3></div>
    <div style="background:#f8fafc;border-radius:0 0 12px 12px;padding:16px;">
        <?php foreach($demoData as $p):?>
        <div class="p-item">
            <div class="p-icon" style="background:<?=$p['status']==='belum_diproses'?'#fef2f2':'#f0fdf4'?>;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="<?=$p['status']==='belum_diproses'?'#ef4444':'#22c55e'?>" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
            </div>
            <div class="p-body">
                <div class="p-title">
                    <?=htmlspecialchars($p['jenis'])?>
                    <span style="padding:4px 12px;border-radius:999px;font-size:.75rem;font-weight:700;background:<?=$p['status']==='belum_diproses'?'#fef2f2':'#f0fdf4'?>;color:<?=$p['status']==='belum_diproses'?'#dc2626':'#16a34a'?>;border:1.5px solid <?=$p['status']==='belum_diproses'?'#fecaca':'#bbf7d0'?>;"><?=$p['status']==='belum_diproses'?'Belum Dibayar':'Sudah Dibayar'?></span>
                </div>
                <div class="p-meta">
                    <span>No. Tilang: <strong><?=$p['kode']?></strong></span>
                    <span>Denda: <strong style="color:#dc2626;">Rp <?=number_format($p['denda'],0,',','.')?></strong></span>
                    <span>Tanggal: <strong><?=date('d M Y • H:i',strtotime($p['waktu']))?></strong></span>
                    <span>Bukti: <strong><?=$p['bukti']?></strong></span>
                    <span>Lokasi: <strong><?=htmlspecialchars($p['lokasi'])?></strong></span>
                </div>
            </div>
            <div class="p-actions">
                <?php if($p['status']==='belum_diproses'):?>
                <button class="btn-bayar" onclick="bayarDenda('<?=htmlspecialchars($p['kode'])?>')" style="background:#dc2626;color:#fff;padding:9px 20px;border-radius:10px;border:none;font-size:.85rem;font-weight:700;cursor:pointer;white-space:nowrap;width:130px;">Bayar Denda</button>
                <?php endif;?>
                <button class="btn-detail-w" onclick='showDetail(<?=htmlspecialchars(json_encode($p),ENT_QUOTES)?>)' style="background:#eff6ff;color:#2563eb;padding:9px 20px;border-radius:10px;border:1.5px solid #bfdbfe;font-size:.85rem;font-weight:600;cursor:pointer;white-space:nowrap;width:130px;">Lihat Detail</button>
            </div>
        </div>
        <?php endforeach;?>
    </div>
</div>

<!-- Modal Detail -->
<div class="mdl-ov2" id="mdl-detail">
    <div class="mdl-bx2">
        <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-bottom:1px solid #e2e8f0;">
            <h3 style="font-size:1.05rem;font-weight:600;margin:0;">Detail Pelanggaran</h3>
            <button onclick="document.getElementById('mdl-detail').classList.remove('open')" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">✕</button>
        </div>
        <div style="padding:20px;" id="mdl-detail-body"></div>
        <div style="padding:14px 20px;">
            <button onclick="document.getElementById('mdl-detail').classList.remove('open')" style="width:100%;padding:11px;background:#2563eb;color:#fff;border:none;border-radius:8px;font-size:.95rem;font-weight:600;cursor:pointer;">Tutup</button>
        </div>
    </div>
</div>

<!-- Modal Bayar -->
<div class="mdl-ov2" id="mdl-bayar">
    <div class="mdl-bx2">
        <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-bottom:1px solid #e2e8f0;">
            <h3 style="font-size:1.05rem;font-weight:600;margin:0;">Pembayaran Denda</h3>
            <button onclick="document.getElementById('mdl-bayar').classList.remove('open')" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">✕</button>
        </div>
        <div style="padding:20px;text-align:center;">
            <div style="font-size:2.5rem;margin-bottom:12px;">💳</div>
            <div style="font-weight:700;font-size:1.1rem;margin-bottom:6px;" id="bayar-kode"></div>
            <div style="color:#64748b;font-size:.88rem;margin-bottom:20px;">Pilih metode pembayaran:</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
                <button onclick="konfirmasiBayar()" style="padding:12px;border:1.5px solid #e2e8f0;border-radius:8px;cursor:pointer;background:#fff;font-size:.85rem;font-weight:600;">🏦 Transfer Bank</button>
                <button onclick="konfirmasiBayar()" style="padding:12px;border:1.5px solid #e2e8f0;border-radius:8px;cursor:pointer;background:#fff;font-size:.85rem;font-weight:600;">📱 QRIS</button>
                <button onclick="konfirmasiBayar()" style="padding:12px;border:1.5px solid #e2e8f0;border-radius:8px;cursor:pointer;background:#fff;font-size:.85rem;font-weight:600;">💰 Virtual Account</button>
                <button onclick="konfirmasiBayar()" style="padding:12px;border:1.5px solid #e2e8f0;border-radius:8px;cursor:pointer;background:#fff;font-size:.85rem;font-weight:600;">🏪 Minimarket</button>
            </div>
            <div style="font-size:.78rem;color:#94a3b8;">Fitur pembayaran online akan segera tersedia</div>
        </div>
    </div>
</div>

<script>
function showDetail(data){
    const tgl=new Date(data.waktu);
    const date=tgl.toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'});
    const time=tgl.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'});
    const statusLabel=data.status==='belum_diproses'?'Belum Dibayar':'Sudah Dibayar';
    document.getElementById('mdl-detail-body').innerHTML=`
        <div class="mdl-row2"><span style="color:#64748b;">Id</span><span>${data.kode}</span></div>
        <div class="mdl-row2"><span style="color:#64748b;">Date</span><span>${date}</span></div>
        <div class="mdl-row2"><span style="color:#64748b;">Time</span><span>${time}</span></div>
        <div class="mdl-row2"><span style="color:#64748b;">Location</span><span>${data.lokasi}</span></div>
        <div class="mdl-row2"><span style="color:#64748b;">Violation</span><span>${data.jenis}</span></div>
        <div class="mdl-row2"><span style="color:#64748b;">Fine</span><span>Rp ${parseInt(data.denda).toLocaleString('id-ID')}</span></div>
        <div class="mdl-row2"><span style="color:#64748b;">Status</span><span>${statusLabel}</span></div>
        <div class="mdl-row2"><span style="color:#64748b;">Evidence</span><span>${data.bukti}</span></div>
    `;
    document.getElementById('mdl-detail').classList.add('open');
}
function bayarDenda(kode){document.getElementById('bayar-kode').textContent='No. Tilang: '+kode;document.getElementById('mdl-bayar').classList.add('open');}
function konfirmasiBayar(){document.getElementById('mdl-bayar').classList.remove('open');alert('Fitur pembayaran akan segera tersedia. Silakan hubungi kantor Dishub terdekat.');}
document.querySelectorAll('.mdl-ov2').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open');}));
</script>
</body></html>