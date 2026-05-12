<?php
require_once '../includes/auth.php';
requirePetugas();
require_once '../db.php';
$cctvList=$pdo->query("SELECT c.*,(SELECT COUNT(*) FROM pelanggaran p WHERE p.cctv_id=c.id AND DATE(p.waktu)=CURDATE()) as jml FROM cctv c ORDER BY c.kode")->fetchAll(PDO::FETCH_ASSOC);
$areaRawan=$pdo->query("SELECT lokasi,COUNT(*) as jml FROM pelanggaran WHERE waktu>=DATE_SUB(NOW(),INTERVAL 7 DAY) GROUP BY lokasi ORDER BY jml DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
if(empty($areaRawan))$areaRawan=[['lokasi'=>'Jl. Sudirman','jml'=>45],['lokasi'=>'Jl. Thamrin','jml'=>38],['lokasi'=>'Jl. Kuningan','jml'=>32]];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Peta CCTV — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
    #map{height:calc(100vh - 300px);border-radius:10px;}
    .map-filter-btn{padding:8px 18px;border-radius:7px;border:1.5px solid #e2e8f0;background:#fff;cursor:pointer;font-size:.88rem;font-weight:600;}
    .map-filter-btn.active{background:#2563eb;color:#fff;border-color:#2563eb;}
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="page-header">
        <div><h1>Peta CCTV</h1><p>Visualisasi lokasi CCTV & pelanggaran</p></div>
        <div style="display:flex;gap:8px;">
            <button class="map-filter-btn active" onclick="filterMap('semua',this)">Semua</button>
            <button class="map-filter-btn" onclick="filterMap('aktif',this)">Aktif</button>
            <button class="map-filter-btn" onclick="filterMap('pelanggaran',this)">Pelanggaran</button>
            <button class="map-filter-btn" onclick="filterMap('offline',this)">Offline</button>
        </div>
    </div>

    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:14px 20px;margin-bottom:14px;display:flex;gap:20px;align-items:center;box-shadow:0 2px 8px rgba(0,0,0,.05);">
        <div style="display:flex;align-items:center;gap:8px;font-size:.88rem;color:#374151;">
            <span style="width:12px;height:12px;border-radius:50%;background:#22c55e;flex-shrink:0;"></span> Aktif
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:.88rem;color:#374151;">
            <span style="width:12px;height:12px;border-radius:50%;background:#ef4444;flex-shrink:0;"></span> Ada Pelanggaran
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:.88rem;color:#374151;">
            <span style="width:12px;height:12px;border-radius:50%;background:#94a3b8;flex-shrink:0;"></span> Offline
        </div>
    </div>

    <div id="map"></div>
    <div style="background:linear-gradient(135deg,#ef4444,#ea580c);border-radius:12px;padding:22px 24px;margin-top:20px;">
        <h3 style="color:#fff;font-size:1rem;font-weight:700;margin-bottom:4px;">Area Rawan Pelanggaran</h3>
        <p style="color:rgba(255,255,255,.8);font-size:.83rem;margin-bottom:16px;">Berdasarkan data, berikut area dengan tingkat pelanggaran tertinggi:</p>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;">
            <?php foreach($areaRawan as $a):?>
            <div style="background:rgba(255,255,255,.15);border-radius:10px;padding:16px 18px;color:#fff;">
                <div style="font-size:1rem;font-weight:700;"><?=htmlspecialchars($a['lokasi'])?></div>
                <div style="font-size:.82rem;opacity:.85;margin-top:4px;"><?=$a['jml']?> pelanggaran/minggu</div>
            </div>
            <?php endforeach;?>
        </div>
    </div>
</div>
<script>
const cctvData=<?=json_encode($cctvList)?>;
const map=L.map('map').setView([-6.2088,106.8456],13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(map);
const markers=[];
function makeIcon(color){return L.divIcon({className:'',html:`<div style="background:${color};width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.3);font-size:18px;">📷</div>`,iconSize:[38,38],iconAnchor:[19,19]});}
cctvData.forEach(c=>{
    const lat=parseFloat(c.lat)||(-6.2088+(Math.random()-.5)*.06);
    const lng=parseFloat(c.lng)||(106.8456+(Math.random()-.5)*.08);
    let color='#22c55e',type='aktif';
    if(c.status==='offline'){color='#94a3b8';type='offline';}
    else if(parseInt(c.jml)>0){color='#ef4444';type='pelanggaran';}
    const marker=L.marker([lat,lng],{icon:makeIcon(color)}).addTo(map)
        .bindPopup(`<strong>${c.kode}</strong> — ${c.nama}<br><small>📍 ${c.alamat}</small><br>Status: <b>${c.status}</b><br>Pelanggaran hari ini: <b>${c.jml}</b>`);
    markers.push({marker,type});
});
function filterMap(type,btn){
    document.querySelectorAll('.map-filter-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    markers.forEach(m=>{type==='semua'||m.type===type?m.marker.addTo(map):map.removeLayer(m.marker);});
}
</script>
</body></html>