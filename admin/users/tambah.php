<?php
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/layout.php';
require_role('admin');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $role = (string) ($_POST['role'] ?? '');
    if ($name === '' || !preg_match('/^[A-Za-z0-9._-]{3,80}$/', $username) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || !in_array($role, ['admin','petugas','pelapor'], true)) {
        $error = 'Periksa username, nama, email, peran, dan kata sandi minimal 8 karakter.';
    } else {
        $check = db()->prepare('SELECT id FROM users WHERE email = ? OR username = ?');
        $check->execute([$email, $username]);
        if ($check->fetchColumn()) {
            $error = 'Email atau username tersebut sudah digunakan.';
        } else {
            $insert = db()->prepare('INSERT INTO users (name, username, email, password, role) VALUES (?, ?, ?, ?, ?)');
            $insert->execute([$name, $username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            flash('success', 'Akun pengguna berhasil dibuat.');
            redirect('admin/users/index.php');
        }
    }
}
page_start('Tambah Pengguna');
?>
<div class="page-heading"><div><h1>Tambah Pengguna</h1><p>Buat akun baru untuk warga sekolah.</p></div></div>
<section class="content-card"><?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?><form method="post" class="form-stack"><?= csrf_field() ?><div class="form-grid"><label>Username <input name="username" required maxlength="80" pattern="[A-Za-z0-9._-]{3,80}" value="<?= e($_POST['username'] ?? '') ?>"></label><label>Nama lengkap <input name="name" required maxlength="120" value="<?= e($_POST['name'] ?? '') ?>"></label><label>Email <input type="email" name="email" required maxlength="190" value="<?= e($_POST['email'] ?? '') ?>"></label><label>Peran <select name="role" required><?php foreach (['pelapor','petugas','admin'] as $role): ?><option value="<?= e($role) ?>" <?= ($_POST['role'] ?? 'pelapor') === $role ? 'selected' : '' ?>><?= e(role_title($role)) ?></option><?php endforeach; ?></select></label><label>Kata sandi <input type="password" name="password" required minlength="8" autocomplete="new-password"><span class="form-help">Minimal 8 karakter.</span></label></div><div class="form-actions"><a class="button button-light" href="<?= e(url('admin/users/index.php')) ?>">Batal</a><button class="button button-primary" type="submit">Simpan Pengguna</button></div></form></section>
<?php page_end(); ?>
