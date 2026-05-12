<?php
session_start();
require_once 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'petugas';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND role = ?");
    $stmt->execute([$username, $role]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['nama']     = $user['nama'];
        header($user['role'] === 'warga' ? 'Location: warga/dashboard.php' : 'Location: petugas/dashboard.php');
        exit;
    } else {
        $error = 'Username, password, atau role tidak sesuai.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Clear-O</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
<div class="login-hero">
    <div class="logo-circle">
        <img src="assets/logo.png" alt="Clear-O Logo" style="width:100px;height:100px;object-fit:contain;">
    </div>
    <h1 class="app-title">Clear-O</h1>
    <p class="app-subtitle">Sistem Monitoring Pelanggaran Lalu Lintas</p>
</div>
<div class="login-card">
    <h2>Login</h2>
    <p class="login-desc">Masukkan kredensial Anda untuk melanjutkan</p>
    <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="role-tabs">
            <label class="role-tab active" id="tab-petugas">
                <input type="radio" name="role" value="petugas" checked>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                Petugas
            </label>
            <label class="role-tab" id="tab-warga">
                <input type="radio" name="role" value="warga">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Warga
            </label>
        </div>
        <div class="form-group">
            <label>Username</label>
            <div class="input-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 1 0-16 0"/></svg>
                <input type="text" name="username" placeholder="Masukkan username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label>Password</label>
            <div class="input-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
        </div>
        <button type="submit" class="btn-masuk">Masuk</button>
    </form>
</div>
<footer class="login-footer">© 2025 Dishub/Polri — Sistem Monitoring Pelanggaran</footer>
<script>
document.querySelectorAll('input[name="role"]').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.role-tab').forEach(t => t.classList.remove('active'));
        radio.closest('.role-tab').classList.add('active');
    });
});
</script>
</body>
</html>