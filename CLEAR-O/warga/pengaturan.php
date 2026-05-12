<?php
require_once '../includes/auth.php';
requireWarga();
require_once '../db.php';
$msg='';$uid=$_SESSION['user_id'];
$uStmt=$pdo->prepare("SELECT * FROM users WHERE id=?");$uStmt->execute([$uid]);$u=$uStmt->fetch(PDO::FETCH_ASSOC);
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['action'])){
    $action=$_POST['action'];
    if($action==='update_profil'){
        $nama  = trim($_POST['nama']);
        $hp    = trim($_POST['hp']);
        $ktp   = trim($_POST['ktp']);
        $plat  = strtoupper(trim($_POST['nomor_plat']??''));

        if(!empty($_POST['pass_lama'])&&!empty($_POST['pass_baru'])){
            if(password_verify($_POST['pass_lama'],$u['password'])){
                if($_POST['pass_baru']===$_POST['pass_konfirm']){
                    $pdo->prepare("UPDATE users SET nama=?,nomor_hp=?,nomor_ktp=?,nomor_plat=?,password=? WHERE id=?")
                        ->execute([$nama,$hp,$ktp,$plat,password_hash($_POST['pass_baru'],PASSWORD_DEFAULT),$uid]);
                    $msg='Profil dan password berhasil diperbarui.';
                }else{$msg='Konfirmasi password tidak cocok.';}
            }else{$msg='Password lama salah.';}
        }else{
            $pdo->prepare("UPDATE users SET nama=?,nomor_hp=?,nomor_ktp=?,nomor_plat=? WHERE id=?")
                ->execute([$nama,$hp,$ktp,$plat,$uid]);
            $msg='Profil berhasil diperbarui.';
            $_SESSION['nama']=$nama;
        }
        $uStmt->execute([$uid]);
        $u=$uStmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Pengaturan — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
    .profil-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
    .profil-field label{font-size:.85rem;color:#374151;display:block;margin-bottom:5px;font-weight:600;}
    .profil-field label span{color:#dc2626;}
    .profil-field input{width:100%;padding:10px 14px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.9rem;outline:none;}
    .profil-field input:focus{border-color:#3b82f6;}
    .pass-wrap{position:relative;margin-bottom:10px;}
    .pass-wrap input{width:100%;padding:10px 40px 10px 14px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.9rem;outline:none;}
    .pass-wrap input:focus{border-color:#3b82f6;}
    .pass-eye{position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:#94a3b8;background:none;border:none;font-size:.9rem;}
    .bantuan-box{background:#fff;border-radius:8px;padding:18px;border:1px solid #e2e8f0;}
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="page-header"><div><h1>Pengaturan</h1><p>Kelola akun dan preferensi Anda</p></div></div>
    <?php if($msg):?>
        <div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:10px 16px;border-radius:8px;margin-bottom:16px;">✓ <?=htmlspecialchars($msg)?></div>
        <?php endif;?>

    <!-- AKUN & PROFIL -->
    <div style="margin-bottom:24px;">
        <div style="background:#1d4ed8;border-radius:10px 10px 0 0;padding:16px 20px;color:#fff !important;font-weight:700;display:flex;align-items:center;gap:10px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Akun & Profil
        </div>
        <div style="background:#fff;border-radius:0 0 10px 10px;box-shadow:0 2px 16px rgba(0,0,0,.07);padding:22px;">
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px 16px;display:flex;align-items:center;gap:10px;margin-bottom:20px;">
                <div style="width:36px;height:36px;background:#dcfce7;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div><div style="font-weight:600;color:#16a34a;font-size:.9rem;">Status Akun: Aktif</div><div style="font-size:.8rem;color:#15803d;">Akun Anda dalam kondisi baik dan dapat mengakses semua layanan</div></div>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="update_profil">
                <div class="profil-grid">
                    <div class="profil-field"><label>Nama Lengkap <span>*</span></label><input type="text" name="nama" value="<?=htmlspecialchars($u['nama']??'')?>" placeholder="Nama lengkap"></div>
                    <div class="profil-field"><label>Nomor HP <span>*</span></label><input type="text" name="hp" value="<?=htmlspecialchars($u['nomor_hp']??'')?>" placeholder="08xxxxxxxxxx"></div>
                    <div class="profil-field"><label>Email <span>*</span></label><input type="email" name="email" value="<?=htmlspecialchars($u['email']??'')?>" placeholder="email@example.com"></div>
                    <div class="profil-field"><label>Nomor KTP</label><input type="text" name="ktp" value="<?=htmlspecialchars($u['nomor_ktp']??'')?>" placeholder="16 digit NIK"></div>
                    <div class="profil-field"><label>Nomor Plat Kendaraan</label><input type="text" name="nomor_plat" value="<?=htmlspecialchars($u['nomor_plat']??'')?>" placeholder="B 1234 ABC" style="text-transform:uppercase;"></div>
                </div>
                <div style="margin-bottom:14px;">
                    <label style="font-size:.9rem;font-weight:600;display:block;margin-bottom:10px;">Ubah Password</label>
                    <div class="pass-wrap"><input type="password" name="pass_lama" placeholder="Password lama" id="p1"><button type="button" class="pass-eye" onclick="tp('p1')">👁</button></div>
                    <div class="pass-wrap"><input type="password" name="pass_baru" placeholder="Password baru" id="p2"><button type="button" class="pass-eye" onclick="tp('p2')">👁</button></div>
                    <div class="pass-wrap"><input type="password" name="pass_konfirm" placeholder="Konfirmasi password baru" id="p3"><button type="button" class="pass-eye" onclick="tp('p3')">👁</button></div>
                </div>
                <div style="display:flex;justify-content:flex-end;">
                    <button type="submit" style="background:#2563eb;color:#fff;padding:12px 28px;border-radius:10px;border:none;font-size:.95rem;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:10px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    <div style="margin-bottom:24px;">
        <div style="background:#166534;border-radius:10px 10px 0 0;padding:16px 20px;color:#fff;font-weight:700;display:flex;align-items:center;gap:10px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            Pengaturan Notifikasi
        </div>
        <div style="background:#fff;border-radius:0 0 10px 10px;box-shadow:0 2px 16px rgba(0,0,0,.07);padding:4px 20px;">
            <?php
            $notifs=[
                ['label'=>'Notifikasi Pelanggaran Baru','desc'=>'Terima pemberitahuan saat ada pelanggaran terdeteksi','on'=>true],
                ['label'=>'Status Sanksi','desc'=>'Update proses verifikasi dan status sanksi','on'=>true],
                ['label'=>'Pengingat Pembayaran','desc'=>'Reminder sebelum jatuh tempo denda','on'=>true],
                ['label'=>'Info CCTV Area Tertentu','desc'=>'Informasi lokasi CCTV aktif di rute Anda','on'=>false],
                ['label'=>'Promo & Informasi','desc'=>'Berita dan informasi terkait layanan','on'=>false],
            ];
            foreach($notifs as $n):?>
            <div class="toggle-row">
                <div class="toggle-label"><strong><?=$n['label']?></strong><span><?=$n['desc']?></span></div>
                <label class="toggle"><input type="checkbox" <?=$n['on']?'checked':''?>><span class="toggle-slider"></span></label>
            </div>
            <?php endforeach;?>
        </div>
    </div>

    <!-- BANTUAN -->
    <div>
        <div style="background:#7f1d1d;border-radius:10px 10px 0 0;padding:16px 20px;color:#fff;font-weight:700;display:flex;align-items:center;gap:10px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Bantuan & Informasi
        </div>
        <div style="background:#fff;border-radius:0 0 10px 10px;box-shadow:0 2px 16px rgba(0,0,0,.07);padding:20px;">
            <div class="bantuan-box" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:18px;">
                <div style="font-size:.9rem;font-weight:600;color:#2563eb;margin-bottom:12px;display:flex;align-items:center;gap:7px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.4 2 2 0 0 1 3.6 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.82a16 16 0 0 0 6.29 6.29l.82-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16.92z"/></svg>
                    Butuh Bantuan?
                </div>
                <div style="font-size:.88rem;margin-bottom:6px;"><strong style="color:#1e3a8a;">WhatsApp:</strong> 0812-3456-7890</div>
                <div style="font-size:.88rem;margin-bottom:6px;"><strong style="color:#1e3a8a;">Email:</strong> support@dishub.jakarta.go.id</div>
                <div style="font-size:.88rem;margin-bottom:14px;"><strong style="color:#1e3a8a;">Jam Operasional:</strong> Senin-Jumat, 08:00 - 17:00 WIB</div>
                <button onclick="alert('Form laporan masalah akan segera tersedia.')" style="background:#2563eb;color:#fff;padding:10px 20px;border-radius:8px;border:none;font-size:.88rem;font-weight:600;cursor:pointer;">Laporkan Masalah Aplikasi</button>
            </div>
        </div>
    </div>
</div>
<script>function tp(id){const e=document.getElementById(id);e.type=e.type==='password'?'text':'password';}</script>
</body></html>