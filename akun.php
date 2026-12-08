<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';
require_login();

$user = current_user();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $currentPassword = (string) ($_POST['current_password'] ?? '');
    $newPassword = (string) ($_POST['new_password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Nama dan alamat email yang valid wajib diisi.';
    } elseif ($newPassword !== '' && strlen($newPassword) < 8) {
        $error = 'Kata sandi baru minimal 8 karakter.';
    } elseif ($newPassword !== '' && $newPassword !== $confirmPassword) {
        $error = 'Konfirmasi kata sandi baru tidak sama.';
    } elseif ($newPassword !== '' && $currentPassword === '') {
        $error = 'Masukkan kata sandi saat ini untuk mengubah kata sandi.';
    } else {
        $check = db()->prepare('SELECT id FROM users WHERE email = ? AND id <> ?');
        $check->execute([$email, (int) $user['id']]);
        if ($check->fetchColumn()) {
            $error = 'Email tersebut sudah digunakan akun lain.';
        } else {
            $passwordHash = null;
            if ($newPassword !== '') {
                $passwordQuery = db()->prepare('SELECT password FROM users WHERE id = ?');
                $passwordQuery->execute([(int) $user['id']]);
                $storedHash = $passwordQuery->fetchColumn();
                if (!is_string($storedHash) || !password_verify($currentPassword, $storedHash)) {
                    $error = 'Kata sandi saat ini tidak sesuai.';
                } else {
                    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                }
            }

            if ($error === '') {
                if ($passwordHash !== null) {
                    $update = db()->prepare('UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?');
                    $update->execute([$name, $email, $passwordHash, (int) $user['id']]);
                } else {
                    $update = db()->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?');
                    $update->execute([$name, $email, (int) $user['id']]);
                }
                $_SESSION['user']['name'] = $name;
                $_SESSION['user']['email'] = $email;
                flash('success', $passwordHash !== null ? 'Profil dan kata sandi berhasil diperbarui.' : 'Profil berhasil diperbarui.');
                redirect('akun.php');
            }
        }
    }
}

page_start('Akun Saya');
?>
<div class="page-heading"><div><h1>Akun Saya 👤</h1><p>Perbarui profil atau ganti kata sandi dengan aman.</p></div></div>
<section class="content-card account-card">
    <?php if ($error !== ''): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form-stack">
        <?= csrf_field() ?>
        <div class="form-grid">
            <label>Nama lengkap <input name="name" required maxlength="120" value="<?= e($_POST['name'] ?? $user['name']) ?>"></label>
            <label>Email <input type="email" name="email" required maxlength="190" value="<?= e($_POST['email'] ?? $user['email']) ?>"></label>
        </div>
        <div class="password-section">
            <h2>Ganti kata sandi</h2>
            <p>Isi ketiga kolom untuk mengganti kata sandi. Kata sandi saat ini diperlukan untuk memastikan keamanan akun.</p>
            <div class="form-grid">
                <label>Kata sandi saat ini <input type="password" name="current_password" autocomplete="current-password"></label>
                <span></span>
                <label>Kata sandi baru <input type="password" name="new_password" minlength="8" autocomplete="new-password"><span class="form-help">Minimal 8 karakter.</span></label>
                <label>Konfirmasi kata sandi baru <input type="password" name="confirm_password" minlength="8" autocomplete="new-password"></label>
            </div>
        </div>
        <div class="form-actions"><button class="button button-primary" type="submit">Simpan Perubahan</button></div>
    </form>
</section>
<?php page_end(); ?>
