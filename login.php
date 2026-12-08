<?php
require_once __DIR__ . '/includes/functions.php';

if (current_user()) {
    redirect(dashboard_path());
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $statement = db()->prepare('SELECT id, name, username, email, password, role FROM users WHERE username = ? AND is_active = 1 LIMIT 1');
    $statement->execute([$username]);
    $user = $statement->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;
        redirect(dashboard_path());
    }
    $error = 'Username atau kata sandi belum sesuai. Coba lagi, ya.';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/login.css')) ?>?v=20261208-6">
</head>
<body class="login-page">
    <main class="login-layout">
        <section class="login-art">
            <div class="login-brand"><img src="<?= e(url('assets/img/logo-smk-pgri-2.png')) ?>" alt="Logo SMK PGRI 2 Ponorogo"> <b>SMK PGRI 2 Ponorogo</b></div>
            <img class="login-photo" src="<?= e(url('assets/img/login-photo-hd.jpg')) ?>" alt="Suasana sekolah saat hujan">
            <div class="login-art-copy"><span>💬</span><h1>Suaramu berarti,<br>SMK PGRI 2 lebih baik!</h1><p>Sampaikan aspirasi dan pengaduan dengan mudah.</p></div>
            <div class="login-cloud">✨ &nbsp; Aspirasi warga, kemajuan bersama! &nbsp; ✨</div>
        </section>
        <section class="login-panel">
            <a class="mobile-brand" href="<?= e(url()) ?>"><img src="<?= e(url('assets/img/logo-smk-pgri-2.png')) ?>" alt=""> SMK PGRI 2 Ponorogo</a>
            <div class="login-card">
                <span class="login-eyebrow">Sistem Pengaduan Sekolah</span>
                <h2>Selamat datang! 👋</h2>
                <p>Masuk untuk menyampaikan suara baikmu.</p>
                <?php if ($error !== ''): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
                <?php foreach (take_flashes() as $notice): ?><div class="flash flash-<?= e($notice['type']) ?>"><?= e($notice['message']) ?></div><?php endforeach; ?>
                <form method="post" class="form-stack">
                    <?= csrf_field() ?>
                    <label>Username <input type="text" name="username" required autocomplete="username" placeholder="Masukkan username" value="<?= e($_POST['username'] ?? '') ?>"></label>
                    <label>Kata sandi <input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"></label>
                    <button class="button button-primary button-wide" type="submit">Masuk ke Dashboard <span>→</span></button>
                </form>
                <div class="login-note"><span>💡</span><div><b>Akun demo</b><br>admin / password<br>petugas / password<br>siswa / password</div></div>
            </div>
            <footer class="login-footer">Portal Aspirasi dan Pengaduan · SMK PGRI 2 Ponorogo</footer>
        </section>
    </main>
</body>
</html>
