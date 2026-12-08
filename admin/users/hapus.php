<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/users/index.php');
}
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id === (int) current_user()['id']) {
    flash('error', 'Akun ini tidak dapat dihapus.');
    redirect('admin/users/index.php');
}
$reports = db()->prepare('SELECT COUNT(*) FROM complaints WHERE reporter_id = ?');
$reports->execute([$id]);
if ((int) $reports->fetchColumn() > 0) {
    flash('error', 'Akun ini memiliki riwayat pengaduan. Nonaktifkan akun melalui menu edit agar riwayat tetap tersimpan.');
    redirect('admin/users/index.php');
}
$statement = db()->prepare('DELETE FROM users WHERE id = ?');
$statement->execute([$id]);
flash($statement->rowCount() ? 'success' : 'error', $statement->rowCount() ? 'Akun pengguna berhasil dihapus.' : 'Pengguna tidak ditemukan.');
redirect('admin/users/index.php');
