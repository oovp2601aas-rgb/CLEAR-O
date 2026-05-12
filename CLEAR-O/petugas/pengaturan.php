<?php
require_once '../includes/auth.php';
requirePetugas();
require_once '../db.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=$_POST['action']??'';
    if($action==='tambah_cctv'){
        $pdo->prepare("INSERT INTO cctv (kode,nama,lokasi,alamat,status) VALUES (?,?,?,?,?)")->execute([trim($_POST['kode']),trim($_POST['nama']),trim($_POST['lokasi']),trim($_POST['alamat']??''),$_POST['status']]);
        $msg='CCTV berhasil ditambahkan.';
    }
    if($action==='hapus_cctv'){$pdo->prepare("DELETE FROM cctv WHERE id=?")->execute([$_POST['id']]);$msg='CCTV dihapus.';}
    if($action==='edit_cctv'){
        $pdo->prepare("UPDATE cctv SET kode=?,nama=?,lokasi=?,alamat=?,status=? WHERE id=?")
            ->execute([trim($_POST['kode']),trim($_POST['nama']),trim($_POST['lokasi']),trim($_POST['alamat']??''),$_POST['status'],(int)$_POST['id']]);
        $msg='CCTV berhasil diperbarui.';
    }
    if($action==='simpan_sanksi'){
        foreach(['denda_dasar','denda_berulang','durasi_min','grace_period'] as $k)
            $pdo->prepare("REPLACE INTO settings (k,v) VALUES (?,?)")->execute([$k,$_POST[$k]??0]);
        $msg='Pengaturan sanksi disimpan.';
    }
    if($action==='tambah_user'){
        $pdo->prepare("INSERT INTO users (username,password,role,nama) VALUES (?,?,?,?)")->execute([trim($_POST['username_user']),password_hash($_POST['pass_user'],PASSWORD_DEFAULT),$_POST['role_user'],trim($_POST['nama_user'])]);
        $msg='User ditambahkan.';
    }
    if($action==='edit_user'){$pdo->prepare("UPDATE users SET nama=?,role=? WHERE id=?")->execute([trim($_POST['nama_edit']),$_POST['role_edit'],(int)$_POST['user_id']]);$msg='User diperbarui.';}
    if($action==='hapus_user'){$pdo->prepare("DELETE FROM users WHERE id=?")->execute([$_POST['id']]);$msg='User dihapus.';}
    if($action==='tambah_zona'){$pdo->prepare("INSERT INTO zona_larangan (nama,waktu) VALUES (?,?)")->execute([trim($_POST['nama_zona']),trim($_POST['waktu_zona'])]);$msg='Zona ditambahkan.';}
    if($action==='edit_zona'){$pdo->prepare("UPDATE zona_larangan SET nama=?,waktu=? WHERE id=?")->execute([trim($_POST['nama_zona']),trim($_POST['waktu_zona']),(int)$_POST['zona_id']]);$msg='Zona diperbarui.';}
    if($action==='hapus_zona'){$pdo->prepare("DELETE FROM zona_larangan WHERE id=?")->execute([$_POST['id']]);$msg='Zona dihapus.';}
}
$cctvList=$pdo->query("SELECT * FROM cctv ORDER BY kode")->fetchAll(PDO::FETCH_ASSOC);
$userList=$pdo->query("SELECT * FROM users ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$zonaList=$pdo->query("SELECT * FROM zona_larangan ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$sRaw=$pdo->query("SELECT k,v FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
$s=array_merge(['denda_dasar'=>250000,'denda_berulang'=>500000,'durasi_min'=>30,'grace_period'=>10],$sRaw);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Pengaturan — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="page-header"><div><h1>Pengaturan</h1><p>Manajemen sistem dan konfigurasi</p></div></div>
    <?php if($msg):?><div style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:10px 16px;border-radius:8px;margin-bottom:16px;">&#10003; <?=htmlspecialchars($msg)?></div><?php endif;?>

    <!-- DATA CCTV -->
    <div class="section-header" style="background:#1d4ed8;display:flex;align-items:center;gap:10px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
        Data CCTV
    </div>
    <div class="section-body">
        <div class="section-top"><p style="color:#64748b;font-size:.88rem;">Kelola data CCTV yang terpasang</p><button class="btn-tambah" onclick="openModal('modal-cctv')">+ Tambah CCTV</button></div>
        <table class="settings-table" style="table-layout:fixed;width:100%;">
            <thead>
                <tr>
                    <th style="width:15%;">ID CCTV</th>
                    <th style="width:25%;">Nama</th>
                    <th style="width:30%;">Lokasi</th>
                    <th style="width:15%;">Status</th>
                    <th style="width:15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($cctvList as $c):?>
            <tr>
                <td><?=htmlspecialchars($c['kode'])?></td>
                <td><?=htmlspecialchars($c['nama'])?></td>
                <td><?=htmlspecialchars($c['lokasi'])?></td>
                <td><span class="badge badge-<?=$c['status']==='aktif'?'selesai':'belum_diproses'?>"><?=ucfirst($c['status'])?></span></td>
                <td>
                    <button onclick='editCctv(<?=htmlspecialchars(json_encode($c),ENT_QUOTES)?>)'
                        style="padding:5px 12px;background:#eff6ff;color:#2563eb;border:1.5px solid #bfdbfe;border-radius:7px;font-size:.82rem;font-weight:600;cursor:pointer;margin-right:4px;"
                        onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">Edit</button>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Hapus CCTV ini?')">
                        <input type="hidden" name="action" value="hapus_cctv"><input type="hidden" name="id" value="<?=$c['id']?>">
                        <button type="submit"
                            style="padding:5px 12px;background:#fef2f2;color:#dc2626;border:1.5px solid #fecaca;border-radius:7px;font-size:.82rem;font-weight:600;cursor:pointer;"
                            onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach;?>
            </tbody>
        </table>
    </div>

    <!-- AREA LARANGAN -->
    <div class="section-header" style="background:#7c3aed;display:flex;align-items:center;gap:10px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 14 8 14s8-8.75 8-14a8 8 0 0 0-8-8z"/></svg>
        Area Larangan Berhenti
    </div>
    <div class="section-body">
        <div class="section-top"><p style="color:#64748b;font-size:.88rem;">Kelola zona yang dilarang untuk berhenti</p><button class="btn-tambah" style="background:#7c3aed;" onclick="openModal('modal-tambah-zona')">+ Tambah Zona</button></div>
        <div class="area-grid">
            <?php foreach($zonaList as $z):?>
            <div class="area-card">
                <strong><?=htmlspecialchars($z['nama'])?></strong>
                <p>Waktu berlaku: <?=htmlspecialchars($z['waktu'])?></p>
                <div class="area-card-btns" style="display:flex;gap:8px;margin-top:10px;">
                    <button
                        onclick='editZona(<?=htmlspecialchars(json_encode($z),ENT_QUOTES)?>)'
                        style="flex:1;padding:8px 0;background:#eff6ff;color:#2563eb;border:1.5px solid #bfdbfe;border-radius:7px;font-size:.85rem;font-weight:600;cursor:pointer;"
                        onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">Edit</button>
                    <form method="POST" style="flex:1;margin:0;" onsubmit="return confirm('Hapus zona ini?')">
                        <input type="hidden" name="action" value="hapus_zona"><input type="hidden" name="id" value="<?=$z['id']?>">
                        <button type="submit"
                            style="width:100%;padding:8px 0;background:#fef2f2;color:#dc2626;border:1.5px solid #fecaca;border-radius:7px;font-size:.85rem;font-weight:600;cursor:pointer;"
                            onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'">Hapus</button>
                    </form>
                </div>
            </div>
            <?php endforeach;?>
        </div>
    </div>

    <!-- NOMINAL SANKSI — form tersendiri, TIDAK membungkus section lain -->
    <form method="POST">
    <input type="hidden" name="action" value="simpan_sanksi">
    <div class="section-header" style="background:#166534;display:flex;align-items:center;gap:10px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        Nominal Sanksi
    </div>
    <div class="section-body">
        <div class="sanksi-grid">
            <div class="sanksi-field">
                <label>Denda Berhenti Sembarangan</label>
                <div style="display:flex;align-items:center;border:1px solid #d1d5db;border-radius:8px;overflow:hidden;background:#fff;">
                    <span style="padding:8px 12px;background:#f9fafb;color:#6b7280;font-size:.9rem;border-right:1px solid #d1d5db;white-space:nowrap;">Rp</span>
                    <input type="number" name="denda_dasar" value="<?=$s['denda_dasar']?>" style="border:none;outline:none;padding:8px 12px;flex:1;font-size:.9rem;width:100%;">
                </div>
            </div>
            <div class="sanksi-field">
                <label>Denda Pelanggaran Berulang (tambahan)</label>
                <div style="display:flex;align-items:center;border:1px solid #d1d5db;border-radius:8px;overflow:hidden;background:#fff;">
                    <span style="padding:8px 12px;background:#f9fafb;color:#6b7280;font-size:.9rem;border-right:1px solid #d1d5db;white-space:nowrap;">Rp</span>
                    <input type="number" name="denda_berulang" value="<?=$s['denda_berulang']?>" style="border:none;outline:none;padding:8px 12px;flex:1;font-size:.9rem;width:100%;">
                </div>
            </div>
            <div class="sanksi-field"><label>Durasi Minimum Berhenti (detik)</label><input type="number" name="durasi_min" value="<?=$s['durasi_min']?>"></div>
            <div class="sanksi-field"><label>Grace Period (detik)</label><input type="number" name="grace_period" value="<?=$s['grace_period']?>"></div>
        </div>
    </div>
    <div class="simpan-bar">
        <button type="submit" class="btn-simpan-all">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            Simpan Pengaturan Sanksi
        </button>
    </div>
    </form>
    <!-- END FORM SANKSI -->

    <!-- HAK AKSES USER — section terpisah, bukan bagian dari form sanksi -->
    <div class="section-header" style="background:#991b1b;display:flex;align-items:center;gap:10px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Hak Akses User
    </div>
    <div class="section-body">
        <div class="section-top"><p style="color:#64748b;font-size:.88rem;">Kelola pengguna dan hak akses mereka</p><button type="button" class="btn-tambah" style="background:#dc2626;" onclick="openModal('modal-user')">+ Tambah User</button></div>
        <table class="settings-table" style="table-layout:fixed;width:100%;">
            <thead>
                <tr>
                    <th style="width:25%;">Nama</th>
                    <th style="width:20%;">Username</th>
                    <th style="width:15%;">Role</th>
                    <th style="width:15%;">Status</th>
                    <th style="width:25%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($userList as $u):?>
            <tr>
                <td><?=htmlspecialchars($u['nama']??$u['username'])?></td>
                <td><?=htmlspecialchars($u['username'])?></td>
                <td><span class="role-badge <?=$u['role']?>"><?=ucfirst($u['role'])?></span></td>
                <td><span class="badge badge-selesai">Aktif</span></td>
                <td>
                    <button type="button" onclick='editUser(<?=htmlspecialchars(json_encode($u),ENT_QUOTES)?>)'
                        style="padding:5px 12px;background:#eff6ff;color:#2563eb;border:1.5px solid #bfdbfe;border-radius:7px;font-size:.82rem;font-weight:600;cursor:pointer;margin-right:4px;"
                        onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">Edit</button>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Hapus user ini?')">
                        <input type="hidden" name="action" value="hapus_user"><input type="hidden" name="id" value="<?=$u['id']?>">
                        <button type="submit"
                            style="padding:5px 12px;background:#fef2f2;color:#dc2626;border:1.5px solid #fecaca;border-radius:7px;font-size:.82rem;font-weight:600;cursor:pointer;"
                            onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach;?>
            </tbody>
        </table>
    </div>

</div>

<!-- MODAL TAMBAH/EDIT CCTV -->
<div class="modal-overlay" id="modal-cctv">
    <div class="modal">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
            <h3 id="modal-cctv-title" style="margin:0;">Tambah CCTV</h3>
            <button onclick="closeModal('modal-cctv')" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">✕</button>
        </div>
        <form method="POST" id="form-cctv">
            <input type="hidden" name="action" id="cctv-action" value="tambah_cctv">
            <input type="hidden" name="id" id="cctv-id">
            <div class="modal-field"><label>ID CCTV</label><input name="kode" id="cctv-kode" placeholder="CCTV-06" required></div>
            <div class="modal-field"><label>Nama</label><input name="nama" id="cctv-nama" placeholder="Nama lokasi" required></div>
            <div class="modal-field"><label>Lokasi</label><input name="lokasi" id="cctv-lokasi" placeholder="Jl. ..." required></div>
            <div class="modal-field"><label>Alamat</label><input name="alamat" id="cctv-alamat" placeholder="Alamat lengkap"></div>
            <div class="modal-field"><label>Status</label><select name="status" id="cctv-status"><option value="aktif">Aktif</option><option value="offline">Offline</option></select></div>
            <div class="modal-btns" style="display:flex;gap:10px;">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-cctv')" style="flex:1;padding:11px;background:#e2e8f0;color:#374151;border:1.5px solid #cbd5e1;border-radius:8px;font-weight:600;cursor:pointer;font-size:.9rem;">Batal</button>
                <button type="submit" class="btn-modal-ok" style="flex:1;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH ZONA -->
<div class="modal-overlay" id="modal-tambah-zona">
    <div class="modal">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;"><h3 style="margin:0;">Tambah Zona</h3><button onclick="closeModal('modal-tambah-zona')" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">✕</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="tambah_zona">
            <div class="modal-field"><label>Nama Zona</label><input name="nama_zona" placeholder="Jl. Sudirman (0 - 500m)" required></div>
            <div class="modal-field"><label>Waktu Berlaku</label><input name="waktu_zona" placeholder="24 jam / 06:00 - 22:00" required></div>
            <div class="modal-btns" style="display:flex;gap:10px;">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-cctv')" style="flex:1;padding:11px;background:#e2e8f0;color:#374151;border:1.5px solid #cbd5e1;border-radius:8px;font-weight:600;cursor:pointer;font-size:.9rem;">Batal</button>
                <button type="submit" class="btn-modal-ok" style="flex:1;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT ZONA -->
<div class="modal-overlay" id="modal-edit-zona">
    <div class="modal">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;"><h3 style="margin:0;">Edit Zona</h3><button onclick="closeModal('modal-edit-zona')" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">✕</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="edit_zona">
            <input type="hidden" name="zona_id" id="edit-zona-id">
            <div class="modal-field"><label>Nama Zona</label><input name="nama_zona" id="edit-zona-nama" required></div>
            <div class="modal-field"><label>Waktu Berlaku</label><input name="waktu_zona" id="edit-zona-waktu" required></div>
            <div class="modal-btns" style="display:flex;gap:10px;">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-cctv')" style="flex:1;padding:11px;background:#e2e8f0;color:#374151;border:1.5px solid #cbd5e1;border-radius:8px;font-weight:600;cursor:pointer;font-size:.9rem;">Batal</button>
                <button type="submit" class="btn-modal-ok" style="flex:1;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL TAMBAH USER -->
<div class="modal-overlay" id="modal-user">
    <div class="modal">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;"><h3 style="margin:0;">Tambah User</h3><button onclick="closeModal('modal-user')" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">✕</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="tambah_user">
            <div class="modal-field"><label>Nama</label><input name="nama_user" placeholder="Nama lengkap" required></div>
            <div class="modal-field"><label>Username</label><input name="username_user" placeholder="username" required></div>
            <div class="modal-field"><label>Password</label><input type="password" name="pass_user" required></div>
            <div class="modal-field"><label>Role</label><select name="role_user"><option value="petugas" selected>Petugas</option><option value="warga">Warga</option><option value="admin">Administrator</option></select></div>
            <div class="modal-btns" style="display:flex;gap:10px;">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-cctv')" style="flex:1;padding:11px;background:#e2e8f0;color:#374151;border:1.5px solid #cbd5e1;border-radius:8px;font-weight:600;cursor:pointer;font-size:.9rem;">Batal</button>
                <button type="submit" class="btn-modal-ok" style="flex:1;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT USER -->
<div class="modal-overlay" id="modal-edit-user">
    <div class="modal">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;"><h3 style="margin:0;">Edit User</h3><button onclick="closeModal('modal-edit-user')" style="background:none;border:none;font-size:1.3rem;cursor:pointer;">✕</button></div>
        <form method="POST">
            <input type="hidden" name="action" value="edit_user">
            <input type="hidden" name="user_id" id="edit-user-id">
            <div class="modal-field"><label>Nama</label><input name="nama_edit" id="edit-user-nama" required></div>
            <div class="modal-field"><label>Email</label><input name="email_edit" id="edit-user-email" type="email"></div>
            <div class="modal-field"><label>Role</label><select name="role_edit" id="edit-user-role"><option value="petugas">Petugas</option><option value="warga">Warga</option><option value="admin">Administrator</option></select></div>
            <div class="modal-btns" style="display:flex;gap:10px;">
                <button type="button" class="btn-modal-cancel" onclick="closeModal('modal-cctv')" style="flex:1;padding:11px;background:#e2e8f0;color:#374151;border:1.5px solid #cbd5e1;border-radius:8px;font-weight:600;cursor:pointer;font-size:.9rem;">Batal</button>
                <button type="submit" class="btn-modal-ok" style="flex:1;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id){document.getElementById(id).classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
document.querySelectorAll('.modal-overlay').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open');}));
function editCctv(c){
    document.getElementById('modal-cctv-title').textContent='Edit CCTV';
    document.getElementById('cctv-action').value='edit_cctv';
    document.getElementById('cctv-id').value=c.id;
    document.getElementById('cctv-kode').value=c.kode;
    document.getElementById('cctv-nama').value=c.nama;
    document.getElementById('cctv-lokasi').value=c.lokasi;
    document.getElementById('cctv-alamat').value=c.alamat||'';
    document.getElementById('cctv-status').value=c.status;
    openModal('modal-cctv');
}
function editZona(z){
    document.getElementById('edit-zona-id').value=z.id;
    document.getElementById('edit-zona-nama').value=z.nama;
    document.getElementById('edit-zona-waktu').value=z.waktu;
    openModal('modal-edit-zona');
}
function editUser(u){
    document.getElementById('edit-user-id').value=u.id;
    document.getElementById('edit-user-nama').value=u.nama||u.username;
    document.getElementById('edit-user-email').value=u.email||'';
    document.getElementById('edit-user-role').value=u.role;
    openModal('modal-edit-user');
}
</script>
</body></html>