<?php
$user = current_user();
$title = $pageTitle ?? 'Dashboard';
$role = $user['role'] ?? 'pelapor';
$notificationCount = $user ? notification_count() : 0;
$links = match ($role) {
    'admin' => [
        ['admin/dashboard.php', '⌂', 'Dashboard'],
        ['admin/complaints/index.php', '▤', 'Pengaduan'],
        ['admin/categories/index.php', '▦', 'Kategori'],
        ['admin/users/index.php', '♙', 'Pengguna'],
        ['akun.php', '⚙', 'Akun Saya'],
    ],
    'petugas' => [
        ['petugas/dashboard.php', '⌂', 'Dashboard'],
        ['petugas/complaints/index.php', '▤', 'Pengaduan Masuk'],
        ['petugas/riwayat.php', '◷', 'Riwayat'],
        ['akun.php', '⚙', 'Akun Saya'],
    ],
    default => [
        ['pelapor/dashboard.php', '⌂', 'Dashboard'],
        ['pelapor/complaints/tambah.php', '✎', 'Buat Pengaduan'],
        ['pelapor/complaints/index.php', '▤', 'Pengaduan Saya'],
        ['notifikasi.php', '♧', 'Notifikasi'],
        ['akun.php', '♙', 'Profil'],
    ],
};
$currentPath = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');
if ($role === 'pelapor') {
    $links = array_values(array_filter($links, static fn (array $link): bool => $link[0] !== 'notifikasi.php'));
}
if ($role === 'petugas') {
    $links[] = ['notifikasi.php', '🔔', 'Notifikasi'];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>?v=20261208-3">
    <link rel="stylesheet" href="<?= e(url('assets/css/dashboard.css')) ?>?v=20261208-1">
    <script defer src="<?= e(url('assets/js/app.js')) ?>"></script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="<?= e(url(dashboard_path())) ?>">
            <span class="brand-mark"><img src="<?= e(url('assets/img/logo-smk-pgri-2.png')) ?>" alt="Logo SMK PGRI 2 Ponorogo"></span>
            <strong>SMK PGRI 2</strong>
            <small>Ponorogo · Portal Aspirasi</small>
        </a>
        <nav class="main-nav" aria-label="Navigasi utama">
            <?php foreach ($links as [$path, $icon, $label]): ?>
                <?php $active = str_ends_with($currentPath, '/' . ltrim($path, '/')); ?>
                <a class="nav-link <?= $active ? 'active' : '' ?>" href="<?= e(url($path)) ?>">
                    <span class="nav-icon"><?= e($icon) ?></span><span><?= e($label) ?></span>
                    <?php if ($label === 'Notifikasi' && $notificationCount > 0): ?><b class="nav-count"><?= $notificationCount > 99 ? '99+' : $notificationCount ?></b><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-motto">
            <div class="motto-cloud">Suaramu<br>Berarti!</div>
            <span class="motto-characters" aria-hidden="true"><img src="<?= e(url('assets/img/motto-characters.png')) ?>" alt=""></span>
            <small>Bersama, kita wujudkan SMK PGRI 2 Ponorogo yang lebih baik.</small>
        </div>
        <div class="sidebar-bottom"><span>✦</span> Suara warga, sekolah hebat!</div>
    </aside>
    <main class="main-area">
        <header class="topbar">
            <div class="welcome-strip"><span>📣</span> Selamat datang, <b><?= e($user['name'] ?? 'Tamu') ?>!</b> 👋</div>
            <div class="top-actions">
                <a class="icon-button notification-button" href="<?= e(url('notifikasi.php')) ?>" aria-label="Notifikasi">♧<?php if ($notificationCount > 0): ?><b><?= $notificationCount > 99 ? '99+' : $notificationCount ?></b><?php endif; ?></a>
                <a class="user-menu" href="<?= e(url('akun.php')) ?>"><span class="avatar"><?= e(mb_substr($user['name'] ?? 'S', 0, 1)) ?></span><span class="user-name"><?= e($user['name'] ?? '') ?></span><small><?= e(role_title($role)) ?></small></a>
                <a class="logout-link" href="<?= e(url('logout.php')) ?>">Keluar</a>
            </div>
        </header>
        <section class="page-content">
            <?php require __DIR__ . '/flash.php'; ?>
