<?php
require_once '../includes/auth.php';
requirePetugas();
require_once '../db.php';

$msg = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_plat = strtoupper(trim($_POST['nomor_plat']));
    $lokasi     = trim($_POST['lokasi']);
    $jenis      = $_POST['jenis'];
    $cctv_id    = $_POST['cctv_id'] ?: null;
    $deskripsi  = trim($_POST['deskripsi']);
    $denda      = (int)$_POST['denda'];
    $waktu      = $_POST['waktu'] ?: date('Y-m-d H:i:s');

    // Auto-generate kode tilang
    $kode = 'TRF-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

    // Cek apakah nomor plat terdaftar di user
    $cekUser = $pdo->prepare("SELECT id FROM users WHERE nomor_plat=? AND role='warga'");
    $cekUser->execute([$nomor_plat]);
    $user = $cekUser->fetch(PDO::FETCH_ASSOC);
    $user_id = $user ? $user['id'] : null;

    // Upload foto
    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $ext  = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = 'pelanggaran_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/' . $foto);
    }

    try {
        $pdo->prepare("INSERT INTO pelanggaran (kode, nomor_plat, lokasi, jenis, status, waktu, denda, user_id, cctv_id, deskripsi, foto) VALUES (?,?,?,?,?,?,?,?,?,?,?)")
            ->execute([$kode, $nomor_plat, $lokasi, $jenis, 'belum_diproses', $waktu, $denda, $user_id, $cctv_id, $deskripsi, $foto]);
        $msg = "✅ Pelanggaran berhasil dicatat! Kode: <strong>$kode</strong>" . ($user_id ? " — Warga teridentifikasi, notifikasi terkirim." : " — Warga belum terdaftar di sistem.");
    } catch (Exception $e) {
        $error = 'Gagal menyimpan: ' . $e->getMessage();
    }
}

$cctvList   = $pdo->query("SELECT * FROM cctv ORDER BY kode")->fetchAll(PDO::FETCH_ASSOC);
$settingsRaw = $pdo->query("SELECT k,v FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
$dendaDasar  = $settingsRaw['denda_dasar'] ?? 250000;

$jenisOptions = [
    'Parkir Sembarangan'    => $dendaDasar,
    'Melanggar Lampu Merah' => 500000,
    'Tidak Pakai Helm'      => 250000,
    'Melanggar Rambu'       => 300000,
    'Berhenti di Zebra Cross' => 250000,
    'Melawan Arus'          => 500000,
    'Lainnya'               => $dendaDasar,
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggaran — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
    .form-card { background:#fff; border-radius:12px; padding:28px; box-shadow:0 2px 16px rgba(0,0,0,.07); margin-bottom:20px; }
    .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .form-field { margin-bottom:0; }
    .form-field label { font-size:.88rem; font-weight:600; color:#374151; display:block; margin-bottom:6px; }
    .form-field label span { color:#dc2626; }
    .form-field input, .form-field select, .form-field textarea {
        width:100%; padding:10px 14px; border:1.5px solid #e2e8f0;
        border-radius:8px; font-size:.9rem; outline:none; transition:.15s;
        background:#fff; color:#1e293b;
    }
    .form-field input:focus, .form-field select:focus, .form-field textarea:focus { border-color:#3b82f6; }
    .form-field textarea { resize:vertical; min-height:80px; }
    .form-full { grid-column: 1 / -1; }
    .denda-preview { background:#eff6ff; border:1.5px solid #bfdbfe; border-radius:8px; padding:12px 16px; margin-top:8px; font-size:.88rem; color:#1d4ed8; }
    .cctv-info { background:#f0fdf4; border:1.5px solid #bbf7d0; border-radius:8px; padding:12px 16px; margin-top:8px; font-size:.85rem; color:#166534; }
    .plat-info { background:#f0fdf4; border:1.5px solid #bbf7d0; border-radius:8px; padding:10px 14px; margin-top:6px; font-size:.85rem; color:#166534; display:none; }
    .plat-info.not-found { background:#fef2f2; border-color:#fecaca; color:#dc2626; }
    .btn-submit { background:#2563eb; color:#fff; padding:12px 32px; border:none; border-radius:8px; font-size:1rem; font-weight:700; cursor:pointer; transition:.15s; }
    .btn-submit:hover { background:#1d4ed8; }
    .btn-back { background:#f1f5f9; color:#374151; padding:10px 20px; border:none; border-radius:8px; font-size:.9rem; cursor:pointer; }
    .section-title { font-size:1rem; font-weight:700; color:#1e293b; margin-bottom:16px; padding-bottom:10px; border-bottom:2px solid #f1f5f9; display:flex; align-items:center; gap:8px; }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="page-header">
        <div>
            <h1>Tambah Pelanggaran</h1>
            <p>Catat pelanggaran baru dari hasil pemantauan CCTV</p>
        </div>
        <a href="pelanggaran.php" class="btn-back">← Kembali</a>
    </div>

    <?php if($msg): ?>
    <div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:.95rem;"><?=$msg?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:.95rem;"><?=$error?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <!-- INFO CCTV -->
        <div class="form-card">
            <div class="section-title">📷 Sumber CCTV</div>
            <div class="form-grid">
                <div class="form-field">
                    <label>CCTV yang Mendeteksi</label>
                    <select name="cctv_id" id="cctvSelect" onchange="updateCctvInfo()">
                        <option value="">-- Pilih CCTV --</option>
                        <?php foreach($cctvList as $c): ?>
                        <option value="<?=$c['id']?>" 
                            data-lokasi="<?=htmlspecialchars($c['lokasi'])?>"
                            data-alamat="<?=htmlspecialchars($c['alamat'])?>"
                            data-status="<?=$c['status']?>"
                            <?=$c['status']==='offline'?'style="color:#94a3b8;"':''?>>
                            <?=htmlspecialchars($c['kode'])?> — <?=htmlspecialchars($c['nama'])?> 
                            <?=$c['status']==='offline'?'(OFFLINE)':''?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="cctv-info" class="cctv-info" style="display:none;"></div>
                </div>
                <div class="form-field">
                    <label>Waktu Pelanggaran <span>*</span></label>
                    <input type="datetime-local" name="waktu" value="<?=date('Y-m-d\TH:i')?>" required>
                </div>
            </div>
        </div>

        <!-- INFO KENDARAAN -->
        <div class="form-card">
            <div class="section-title">🚗 Data Kendaraan & Pelanggaran</div>
            <div class="form-grid">
                <div class="form-field">
                    <label>Nomor Plat Kendaraan <span>*</span></label>
                    <input type="text" name="nomor_plat" id="nomorPlat" placeholder="Contoh: B 1234 ABC" 
                        oninput="cekPlat(this.value)" style="text-transform:uppercase;" required>
                    <div id="plat-info" class="plat-info"></div>
                </div>
                <div class="form-field">
                    <label>Jenis Pelanggaran <span>*</span></label>
                    <select name="jenis" id="jenisSelect" onchange="updateDenda()" required>
                        <option value="">-- Pilih Jenis --</option>
                        <?php foreach($jenisOptions as $j => $d): ?>
                        <option value="<?=$j?>" data-denda="<?=$d?>"><?=$j?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field">
                    <label>Lokasi Pelanggaran <span>*</span></label>
                    <input type="text" name="lokasi" id="lokasiInput" placeholder="Jl. Sudirman No. 45" required>
                </div>
                <div class="form-field">
                    <label>Nominal Denda (Rp) <span>*</span></label>
                    <input type="number" name="denda" id="dendaInput" placeholder="250000" required>
                    <div class="denda-preview" id="denda-preview" style="display:none;"></div>
                </div>
                <div class="form-field form-full">
                    <label>Deskripsi / Catatan</label>
                    <textarea name="deskripsi" placeholder="Contoh: Kendaraan berhenti di depan minimarket selama 15 menit di zona larangan berhenti..."></textarea>
                </div>
            </div>
        </div>

        <!-- FOTO BUKTI -->
        <div class="form-card">
            <div class="section-title">📸 Foto Bukti</div>
            <div class="form-field">
                <label>Upload Foto dari CCTV</label>
                <input type="file" name="foto" accept="image/*" onchange="previewFoto(this)">
                <div id="foto-preview" style="margin-top:12px;display:none;">
                    <img id="preview-img" style="max-width:300px;border-radius:8px;border:2px solid #e2e8f0;">
                </div>
            </div>
        </div>

        <!-- TOMBOL -->
        <div style="display:flex;gap:12px;align-items:center;">
            <button type="submit" class="btn-submit">💾 Simpan Pelanggaran</button>
            <a href="pelanggaran.php" class="btn-back">Batal</a>
        </div>
    </form>
</div>

<script>
const dendaMap = <?=json_encode(array_map(fn($d)=>(int)$d, $jenisOptions))?>;
const userPlatMap = <?=json_encode(
    array_column(
        $pdo->query("SELECT nomor_plat, nama, username FROM users WHERE nomor_plat IS NOT NULL AND role='warga'")->fetchAll(PDO::FETCH_ASSOC),
        null, 'nomor_plat'
    )
)?>;

function updateCctvInfo() {
    const sel = document.getElementById('cctvSelect');
    const opt = sel.options[sel.selectedIndex];
    const info = document.getElementById('cctv-info');
    const lokasiInput = document.getElementById('lokasiInput');

    if (sel.value) {
        const lokasi = opt.dataset.lokasi;
        const alamat = opt.dataset.alamat;
        const status = opt.dataset.status;
        info.style.display = 'block';
        info.style.background = status === 'offline' ? '#fef2f2' : '#f0fdf4';
        info.style.borderColor = status === 'offline' ? '#fecaca' : '#bbf7d0';
        info.style.color = status === 'offline' ? '#dc2626' : '#166534';
        info.innerHTML = `📍 ${alamat} — Status: <strong>${status.toUpperCase()}</strong>`;
        if (lokasi) lokasiInput.value = alamat;
    } else {
        info.style.display = 'none';
    }
}

function updateDenda() {
    const sel = document.getElementById('jenisSelect');
    const jenis = sel.value;
    const dendaInput = document.getElementById('dendaInput');
    const preview = document.getElementById('denda-preview');

    if (jenis && dendaMap[jenis]) {
        dendaInput.value = dendaMap[jenis];
        preview.style.display = 'block';
        preview.innerHTML = `💰 Denda otomatis: <strong>Rp ${dendaMap[jenis].toLocaleString('id-ID')}</strong> — bisa diubah manual`;
    }
}

let platTimeout;
function cekPlat(val) {
    clearTimeout(platTimeout);
    platTimeout = setTimeout(() => {
        const plat = val.toUpperCase().trim();
        const info = document.getElementById('plat-info');
        if (plat.length >= 4) {
            if (userPlatMap[plat]) {
                const u = userPlatMap[plat];
                info.style.display = 'block';
                info.className = 'plat-info';
                info.innerHTML = `✅ Warga ditemukan: <strong>${u.nama || u.username}</strong> — Notifikasi akan dikirim otomatis`;
            } else {
                info.style.display = 'block';
                info.className = 'plat-info not-found';
                info.innerHTML = `⚠️ Nomor plat belum terdaftar di sistem — pelanggaran tetap dicatat`;
            }
        } else {
            info.style.display = 'none';
        }
    }, 500);
}

function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('foto-preview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>