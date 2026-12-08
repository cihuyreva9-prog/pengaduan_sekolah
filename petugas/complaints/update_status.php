<?php
require_once __DIR__ . '/../../includes/functions.php';
require_role('petugas', 'admin');
$indexPath = current_user()['role'] === 'admin' ? 'admin/complaints/index.php' : 'petugas/complaints/index.php';
$detailPath = current_user()['role'] === 'admin' ? 'admin/complaints/detail.php?id=' : 'petugas/complaints/detail.php?id=';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($indexPath);
}
verify_csrf();
$id = filter_input(INPUT_POST, 'complaint_id', FILTER_VALIDATE_INT);
$status = (string) ($_POST['status'] ?? '');
$response = trim((string) ($_POST['response'] ?? ''));
if (isset($_POST['approve']) && $_POST['approve'] === '1') {
    $status = 'diproses';
    if ($response === '') {
        $response = 'Pengaduan disetujui dan sedang ditindaklanjuti.';
    }
}
if (!$id || !in_array($status, ['menunggu', 'diproses', 'selesai', 'ditolak'], true)) {
    flash('error', 'Data pembaruan tidak valid.');
    redirect($indexPath);
}
$existingComplaint = complaint_by_id((int) $id);
if (!$existingComplaint) {
    flash('error', 'Pengaduan tidak ditemukan.');
    redirect($indexPath);
}
if ($existingComplaint['status'] === 'selesai') {
    flash('error', 'Pengaduan yang sudah selesai tidak dapat diubah lagi.');
    redirect($detailPath . $id);
}
$sql = 'UPDATE complaints SET status = ?, response = ?, handled_by = ? WHERE id = ?';
$params = [$status, $response !== '' ? $response : null, (int) current_user()['id'], $id];
if (isset($_POST['approve']) && $_POST['approve'] === '1') {
    $sql .= " AND status = 'menunggu'";
}
$statement = db()->prepare($sql);
$statement->execute($params);
if ($statement->rowCount() === 0 && !complaint_by_id($id)) {
    flash('error', 'Pengaduan tidak ditemukan.');
    redirect($indexPath);
}
if (isset($_POST['approve']) && $_POST['approve'] === '1' && $statement->rowCount() === 0) {
    flash('error', 'Pengaduan sudah ditindaklanjuti sebelumnya.');
    redirect($detailPath . $id);
}
flash('success', isset($_POST['approve']) && $_POST['approve'] === '1' ? 'Pengaduan berhasil disetujui dan diteruskan ke tahap tindak lanjut.' : 'Status dan tanggapan pengaduan berhasil diperbarui.');
redirect($detailPath . $id);
