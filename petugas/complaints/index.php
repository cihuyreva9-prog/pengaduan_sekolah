<?php
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/layout.php';
require_role('petugas');
$status = trim((string) ($_GET['status'] ?? ''));
$complaints = get_complaints();
if ($status !== '' && in_array($status, ['menunggu', 'diproses', 'selesai', 'ditolak'], true)) {
    $complaints = array_values(array_filter($complaints, fn(array $item): bool => $item['status'] === $status));
}
page_start('Pengaduan Masuk');
?>
<div class="page-heading"><div><h1>Pengaduan Masuk 📬</h1><p>Tinjau aspirasi dan bantu wujudkan SMK PGRI 2 Ponorogo yang lebih nyaman.</p></div></div>
<section class="content-card"><div class="filter-bar"><input type="search" placeholder="Cari judul atau pelapor..." data-filter-table="#complaint-table"><select onchange="location.href=this.value"><option value="<?= e(url('petugas/complaints/index.php')) ?>">Semua status</option><?php foreach (['menunggu','diproses','selesai','ditolak'] as $option): ?><option value="<?= e(url('petugas/complaints/index.php?status=' . $option)) ?>" <?= $status === $option ? 'selected' : '' ?>><?= e(status_label($option)) ?></option><?php endforeach; ?></select></div>
<div class="table-wrap"><table class="data-table" id="complaint-table"><thead><tr><th>Pengaduan / Pelapor</th><th>Kategori</th><th>Dikirim</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php render_complaint_rows($complaints); ?></tbody></table></div><div class="pagination-note"><?= count($complaints) ?> pengaduan ditampilkan</div></section>
<?php page_end(); ?>
