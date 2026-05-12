<?php
require_once '../includes/auth.php';
requirePetugas();
require_once '../db.php';
$search=$_GET['search']??'';$status=$_GET['status']??'';$lokasi=$_GET['lokasi']??'';
$where=['1=1'];$params=[];
if($search){$where[]="(nomor_plat LIKE ? OR lokasi LIKE ?)";$params[]="%$search%";$params[]="%$search%";}
if($status){$where[]="status=?";$params[]=$status;}
if($lokasi){$where[]="lokasi=?";$params[]=$lokasi;}
$stmt=$pdo->prepare("SELECT * FROM pelanggaran WHERE ".implode(' AND ',$where)." ORDER BY waktu DESC");
$stmt->execute($params);$rows=$stmt->fetchAll(PDO::FETCH_ASSOC);
$total=$pdo->query("SELECT COUNT(*) FROM pelanggaran")->fetchColumn();
$belum=$pdo->query("SELECT COUNT(*) FROM pelanggaran WHERE status='belum_diproses'")->fetchColumn();
$disanksi=$pdo->query("SELECT COUNT(*) FROM pelanggaran WHERE status='disanksi'")->fetchColumn();
$selesai=$pdo->query("SELECT COUNT(*) FROM pelanggaran WHERE status='selesai'")->fetchColumn();
$lokasis=$pdo->query("SELECT DISTINCT lokasi FROM pelanggaran ORDER BY lokasi")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Pelanggaran — Clear-O</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="page-header">
        <div><h1>Pelanggaran</h1><p>Daftar pelanggaran lalu lintas dari database</p></div>
        <a href="tambah-pelanggaran.php" style="background:#2563eb;color:#fff;padding:10px 20px;border-radius:8px;font-size:.9rem;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:7px;">+ Tambah Pelanggaran</a>
    </div>
    <div class="stat-grid mini">
        <div style="background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:12px;padding:16px 20px;">
            <div style="font-size:.85rem;font-weight:600;color:#2563eb;margin-bottom:6px;">Total</div>
            <div style="font-size:1.8rem;font-weight:700;color:#2563eb;"><?=$total?></div>
        </div>
        <div style="background:#fff7ed;border:1.5px solid #fed7aa;border-radius:12px;padding:16px 20px;">
            <div style="font-size:.85rem;font-weight:600;color:#ea580c;margin-bottom:6px;">Belum Diproses</div>
            <div style="font-size:1.8rem;font-weight:700;color:#ea580c;"><?=$belum?></div>
        </div>
        <div style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:12px;padding:16px 20px;">
            <div style="font-size:.85rem;font-weight:600;color:#16a34a;margin-bottom:6px;">Disanksi</div>
            <div style="font-size:1.8rem;font-weight:700;color:#16a34a;"><?=$disanksi?></div>
        </div>
        <div style="background:#faf5ff;border:1.5px solid #e9d5ff;border-radius:12px;padding:16px 20px;">
            <div style="font-size:.85rem;font-weight:600;color:#7c3aed;margin-bottom:6px;">Selesai</div>
            <div style="font-size:1.8rem;font-weight:700;color:#7c3aed;"><?=$selesai?></div>
        </div>
    </div>

    <div style="background:#fff;border-radius:12px;padding:20px 24px;margin-bottom:20px;box-shadow:0 2px 16px rgba(0,0,0,.07);border:1px solid #e2e8f0;">
        <div style="display:flex;gap:20px;align-items:flex-end;">
            <div style="flex:2;">
                <label style="display:block;font-size:.82rem;font-weight:600;color:#64748b;margin-bottom:6px;">Cari</label>
                <div style="position:relative;">
                    <svg style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="searchInput" placeholder="Cari nomor plat atau lokasi..." value="<?=htmlspecialchars($search)?>"
                        style="width:100%;padding:10px 12px 10px 38px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.88rem;color:#0f172a;outline:none;box-sizing:border-box;"
                        onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'">
                </div>
            </div>
            <div style="flex:1;">
                <label style="display:block;font-size:.82rem;font-weight:600;color:#64748b;margin-bottom:6px;">Status</label>
                <select id="statusFilter" style="width:100%;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.88rem;color:#0f172a;outline:none;background:#fff;box-sizing:border-box;"
                    onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'">
                    <option value="">Semua</option>
                    <option value="belum_diproses" <?=$status==='belum_diproses'?'selected':''?>>Belum Diproses</option>
                    <option value="dikonfirmasi" <?=$status==='dikonfirmasi'?'selected':''?>>Dikonfirmasi</option>
                    <option value="disanksi" <?=$status==='disanksi'?'selected':''?>>Disanksi</option>
                    <option value="selesai" <?=$status==='selesai'?'selected':''?>>Selesai</option>
                </select>
            </div>
            <div style="flex:1;">
                <label style="display:block;font-size:.82rem;font-weight:600;color:#64748b;margin-bottom:6px;">Lokasi</label>
                <select id="lokasiFilter" style="width:100%;padding:10px 12px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.88rem;color:#0f172a;outline:none;background:#fff;box-sizing:border-box;"
                    onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'">
                    <option value="">Semua</option>
                    <?php foreach($lokasis as $l):?><option value="<?=htmlspecialchars($l)?>" <?=$lokasi===$l?'selected':''?>><?=htmlspecialchars($l)?></option><?php endforeach;?>
                </select>
            </div>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Kode</th><th>Foto</th><th>Nomor Plat</th><th>Lokasi</th><th>Waktu</th><th>Jenis</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if(empty($rows)):?>
            <tr><td colspan="8" class="empty-state"><div>Tidak ada data ditemukan</div><small>Coba ubah filter pencarian</small></td></tr>
            <?php else:foreach($rows as $r):?>
            <tr>
                <td><?=htmlspecialchars($r['kode'])?></td>
                <td><?php if($r['foto']):?><img src="../uploads/<?=htmlspecialchars($r['foto'])?>" width="60" height="40" style="object-fit:cover;border-radius:4px"><?php else:?>—<?php endif;?></td>
                <td><strong><?=htmlspecialchars($r['nomor_plat'])?></strong></td>
                <td><?=htmlspecialchars($r['lokasi'])?></td>
                <td><?=date('d/m/Y H:i',strtotime($r['waktu']))?></td>
                <td><?=htmlspecialchars($r['jenis'])?></td>
                <td><span class="badge badge-<?=$r['status']?>"><?=str_replace('_',' ',ucfirst($r['status']))?></span></td>
                <td><a href="detail-pelanggaran.php?id=<?=$r['id']?>" class="btn-sm">Detail</a></td>
            </tr>
            <?php endforeach;endif;?>
            </tbody>
        </table>
    </div>
</div>
<script>
function doFilter(){
    window.location=`pelanggaran.php?search=${encodeURIComponent(document.getElementById('searchInput').value)}&status=${encodeURIComponent(document.getElementById('statusFilter').value)}&lokasi=${encodeURIComponent(document.getElementById('lokasiFilter').value)}`;
}
document.getElementById('searchInput').addEventListener('keydown',e=>{if(e.key==='Enter')doFilter();});
document.getElementById('statusFilter').addEventListener('change',doFilter);
document.getElementById('lokasiFilter').addEventListener('change',doFilter);
</script>
</body></html>