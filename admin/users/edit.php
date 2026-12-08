<?php
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/layout.php';
require_role('admin');
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$query = db()->prepare('SELECT id, name, username, email, role, is_active FROM users WHERE id = ?');
$query->execute([$id]);
$account = $query->fetch();
if (!$account) {
    flash('error', 'Pengguna tidak ditemukan.');
    redirect('admin/users/index.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $role = (string) ($_POST['role'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $active = isset($_POST['is_active']) ? 1 : 0;
    if ($name === '' || !preg_match('/^[A-Za-z0-9._-]{3,80}$/', $username) || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($role, ['admin','petugas','pelapor'], true) || ($password !== '' && strlen($password) < 8)) {
        $error = 'Periksa username, nama, email, peran, dan kata sandi (minimal 8 karakter).';
    } elseif ((int) $id === (int) current_user()['id'] && ($role !== 'admin' || $active !== 1)) {
        $error = 'Peran dan status akun yang sedang digunakan tidak dapat diubah.';
    } else {
        $check = db()->prepare('SELECT id FROM users WHERE (email = ? OR username = ?) AND id <> ?');
        $check->execute([$email, $username, $id]);
        if ($check->fetchColumn()) {
            $error = 'Email atau username tersebut sudah digunakan pengguna lain.';
        } else {
            if ($password !== '') {
                $update = db()->prepare('UPDATE users SET name=?, username=?, email=?, role=?, is_active=?, password=? WHERE id=?');
                $update->execute([$name, $username, $email, $role, $active, password_hash($password, PASSWORD_DEFAULT), $id]);
            } else {
                $update = db()->prepare('UPDATE users SET name=?, username=?, email=?, role=?, is_active=? WHERE id=?');
                $update->execute([$name, $username, $email, $role, $active, $id]);
            }
            flash('success', 'Data pengguna berhasil diperbarui.');
            redirect('admin/users/index.php');
        }
    }
}
page_start('Edit Pengguna');
?>
<div class="page-heading"><div><h1>Edit Pengguna</h1><p>Perbarui informasi dan akses akun.</p></div></div>
<section class="content-card"><?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?><form method="post" class="form-stack"><?= csrf_field() ?><div class="form-grid"><label>Username <input name="username" required maxlength="80" pattern="[A-Za-z0-9._-]{3,80}" value="<?= e($_POST['username'] ?? $account['username']) ?>"></label><label>Nama lengkap <input name="name" required maxlength="120" value="<?= e($_POST['name'] ?? $account['name']) ?>"></label><label>Email <input type="email" name="email" required maxlength="190" value="<?= e($_POST['email'] ?? $account['email']) ?>"></label><label>Peran <select name="role" required><?php foreach (['pelapor','petugas','admin'] as $role): ?><option value="<?= e($role) ?>" <?= ($_POST['role'] ?? $account['role']) === $role ? 'selected' : '' ?>><?= e(role_title($role)) ?></option><?php endforeach; ?></select></label><label>Kata sandi baru (opsional) <input type="password" name="password" minlength="8" autocomplete="new-password"><span class="form-help">Kosongkan jika tidak ingin mengganti kata sandi.</span></label></div><label class="field-label"><span><input type="checkbox" name="is_active" value="1" <?= (int) ($_POST ? isset($_POST['is_active']) : $account['is_active']) ? 'checked' : '' ?>> Akun aktif</span></label><div class="form-actions"><a class="button button-light" href="<?= e(url('admin/users/index.php')) ?>">Batal</a><button class="button button-primary" type="submit">Simpan Perubahan</button></div></form></section>
<?php page_end(); ?>
