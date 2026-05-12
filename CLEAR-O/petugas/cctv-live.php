<?php
require_once '../includes/auth.php';
requirePetugas();
require_once '../db.php';
$filterLokasi=$_GET['lokasi']??'';
$stmt=$pdo->prepare("SELECT * FROM cctv ".($filterLokasi?"WHERE lokasi=?":'')." ORDER BY kode");
$stmt->execute($filterLokasi?[$filterLokasi]:[]);
$cctvList=$stmt->fetchAll(PDO::FETCH_ASSOC);
$aktif=$pdo->query("SELECT COUNT(*) FROM cctv WHERE status='aktif'")->fetchColumn();
$offline=$pdo->query("SELECT COUNT(*) FROM cctv WHERE status='offline'")->fetchColumn();
$lokasis=$pdo->query("SELECT DISTINCT lokasi FROM cctv ORDER BY lokasi")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>CCTV Live — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
    #modal-cctv-expand {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.85);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }
    #modal-cctv-expand.open {
        display: flex !important;
    }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="page-header">
        <div><h1>CCTV Live</h1><p>Pemantauan langsung kondisi jalan</p></div>
        <div>
            <label style="font-size:.85rem;margin-right:8px;">Filter Lokasi</label>
            <select onchange="window.location='cctv-live.php?lokasi='+this.value" style="padding:8px 12px;border:1.5px solid #e2e8f0;border-radius:7px;font-size:.88rem;">
                <option value="">Semua</option>
                <?php foreach($lokasis as $l):?>
                <option value="<?=htmlspecialchars($l)?>" <?=$filterLokasi===$l?'selected':''?>><?=htmlspecialchars($l)?></option>
                <?php endforeach;?>
            </select>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
        <div style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:12px;padding:18px 20px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <span style="width:12px;height:12px;border-radius:50%;background:#22c55e;flex-shrink:0;"></span>
                <span style="font-size:.82rem;color:#64748b;font-weight:500;">CCTV Aktif</span>
            </div>
            <div style="font-size:2rem;font-weight:700;color:#15803d;"><?=$aktif?></div>
        </div>
        <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:12px;padding:18px 20px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <span style="width:12px;height:12px;border-radius:50%;background:#ef4444;flex-shrink:0;"></span>
                <span style="font-size:.82rem;color:#64748b;font-weight:500;">CCTV Offline</span>
            </div>
            <div style="font-size:2rem;font-weight:700;color:#dc2626;"><?=$offline?></div>
        </div>
    </div>

    <div class="cctv-grid">
        <?php foreach($cctvList as $c):
            $dataJson = htmlspecialchars(json_encode([
                'kode'      => $c['kode'],
                'nama'      => $c['nama'],
                'alamat'    => $c['alamat'],
                'status'    => $c['status'],
                'thumbnail' => $c['thumbnail'] ?? '',
                'stream_url'=> $c['stream_url'] ?? '',
            ]), ENT_QUOTES);
        ?>
        <div class="cctv-card">
            <div class="cctv-thumb">
                <?php if($c['status']==='offline'):?>
                <div class="offline-overlay">
                    <div class="offline-icon">✕</div>
                    <div>OFFLINE</div>
                </div>
                <?php elseif($c['thumbnail']):?>
                <img src="../uploads/<?=htmlspecialchars($c['thumbnail'])?>" alt="<?=htmlspecialchars($c['nama'])?>">
                <?php else:?>
                <div class="no-stream">📷</div>
                <?php endif;?>
                <div class="live-badge <?=$c['status']==='offline'?'hidden':''?>">● LIVE</div>
                <button class="expand-btn" onclick="expandCctv('<?=$dataJson?>')">⤢</button>
            </div>
            <div class="cctv-info">
                <div class="cctv-name">
                    <strong><?=htmlspecialchars($c['kode'])?></strong>
                    <span class="badge badge-<?=$c['status']==='aktif'?'selesai':'belum_diproses'?>"><?=ucfirst($c['status'])?></span>
                </div>
                <div><?=htmlspecialchars($c['nama'])?></div>
                <div class="cctv-addr">📍 <?=htmlspecialchars($c['alamat'])?></div>
            </div>
        </div>
        <?php endforeach;?>
    </div>
</div>

<!-- Modal Expand CCTV -->
<div id="modal-cctv-expand">
    <div style="width:90%;max-width:900px;background:#1e293b;border-radius:14px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.5);">
        <!-- Header -->
        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 20px;background:#0f172a;">
            <div style="display:flex;align-items:center;gap:12px;">
                <span id="modal-dot" style="width:10px;height:10px;border-radius:50%;display:inline-block;background:#22c55e;"></span>
                <div>
                    <div style="color:#fff;font-weight:700;font-size:1rem;" id="modal-kode">-</div>
                    <div style="color:#94a3b8;font-size:.8rem;" id="modal-nama">-</div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
                <span id="modal-status" class="badge badge-selesai">-</span>
                <button onclick="tutupModal()" style="background:rgba(255,255,255,.1);border:none;color:#fff;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:1.1rem;">✕</button>
            </div>
        </div>

        <!-- Media Area -->
        <div id="modal-media" style="height:420px;background:#000;display:flex;align-items:center;justify-content:center;">
            <div style="color:#94a3b8;font-size:3rem;">📷</div>
        </div>

        <!-- Footer Info -->
        <div style="padding:14px 20px;background:#0f172a;display:flex;justify-content:space-between;align-items:center;">
            <div style="color:#94a3b8;font-size:.85rem;">📍 <span id="modal-alamat">-</span></div>
            <div style="color:#64748b;font-size:.78rem;" id="modal-waktu"></div>
        </div>
    </div>
</div>

<script>
function expandCctv(jsonStr) {
    try {
        const c = JSON.parse(jsonStr);

        document.getElementById('modal-kode').textContent   = c.kode;
        document.getElementById('modal-nama').textContent   = c.nama;
        document.getElementById('modal-alamat').textContent = c.alamat || '-';
        document.getElementById('modal-waktu').textContent  = new Date().toLocaleTimeString('id-ID');

        const statusEl = document.getElementById('modal-status');
        statusEl.textContent = c.status === 'aktif' ? 'Aktif' : 'Offline';
        statusEl.className   = 'badge ' + (c.status === 'aktif' ? 'badge-selesai' : 'badge-belum_diproses');

        const dot = document.getElementById('modal-dot');
        dot.style.background = c.status === 'aktif' ? '#22c55e' : '#ef4444';

        const mediaArea = document.getElementById('modal-media');
        if (c.status === 'offline') {
            mediaArea.innerHTML = `
                <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;">
                    <div style="background:#ef4444;width:70px;height:70px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;margin-bottom:12px;">✕</div>
                    <div style="font-weight:700;font-size:1.1rem;">KAMERA OFFLINE</div>
                    <div style="color:#94a3b8;font-size:.85rem;margin-top:6px;">Segera periksa kamera</div>
                </div>`;
        } else if (c.thumbnail) {
            mediaArea.innerHTML = `<img src="../uploads/${c.thumbnail}" style="width:100%;height:100%;object-fit:cover;">`;
        } else {
            mediaArea.innerHTML = `
                <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;color:#94a3b8;">
                    <div style="font-size:4rem;margin-bottom:12px;">📷</div>
                    <div style="font-size:.9rem;">Stream tidak tersedia</div>
                </div>`;
        }

        document.getElementById('modal-cctv-expand').classList.add('open');

    } catch(e) {
        console.error('Error expand CCTV:', e);
        alert('Gagal membuka detail CCTV');
    }
}

function tutupModal() {
    document.getElementById('modal-cctv-expand').classList.remove('open');
}

// Klik luar modal = tutup
document.getElementById('modal-cctv-expand').addEventListener('click', function(e) {
    if (e.target === this) tutupModal();
});
</script>
</body>
</html>