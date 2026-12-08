<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/layout.php';
require_role('petugas');
$complaints = array_values(array_filter(get_complaints(), fn(array $item): bool => in_array($item['status'], ['selesai', 'ditolak'], true)));
page_start('Riwayat Pengaduan');
?>
<div class="page-heading"><div><h1>Riwayat Pengaduan 🗂️</h1><p>Pengaduan yang sudah selesai ditangani atau ditutup.</p></div></div>
<section class="content-card"><div class="filter-bar"><input type="search" placeholder="Cari pengaduan..." data-filter-table="#history-table"></div><div class="table-wrap"><table class="data-table" id="history-table"><thead><tr><th>Pengaduan / Pelapor</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php render_complaint_rows($complaints); ?></tbody></table></div><div class="pagination-note"><?= count($complaints) ?> pengaduan dalam riwayat</div></section>
<?php page_end(); ?>
