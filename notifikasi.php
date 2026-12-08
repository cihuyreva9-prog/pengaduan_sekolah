<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/layout.php';
require_login();

$notifications = get_notifications();
$detailBase = match (current_user()['role']) {
    'admin' => 'admin/complaints/detail.php?id=',
    'petugas' => 'petugas/complaints/detail.php?id=',
    default => 'pelapor/complaints/detail.php?id=',
};

page_start('Notifikasi');
?>
<div class="page-heading"><div><h1>Notifikasi 🔔</h1><p>Perkembangan terbaru pengaduan <?= current_user()['role'] === 'pelapor' ? 'yang kamu kirim' : 'di sekolah' ?>.</p></div></div>
<section class="content-card notification-card">
    <?php if (!$notifications): ?>
        <div class="empty-state"><span>🔔</span><strong>Belum ada notifikasi</strong><small>Jika ada pengaduan atau pembaruan status, informasinya akan tampil di sini.</small></div>
    <?php else: ?>
        <div class="notification-list">
            <?php foreach ($notifications as $notification): ?>
                <?php
                $message = match ($notification['status']) {
                    'menunggu' => 'Pengaduan diterima dan menunggu peninjauan.',
                    'diproses' => 'Pengaduan sedang ditindaklanjuti petugas.',
                    'selesai' => 'Pengaduan telah ditandai selesai.',
                    'ditolak' => 'Pengaduan ditutup. Buka detail untuk melihat tanggapan.',
                    default => 'Status pengaduan diperbarui.',
                };
                ?>
                <a class="notification-item" href="<?= e(url($detailBase . (int) $notification['id'])) ?>">
                    <span class="notification-icon">📣</span>
                    <span class="notification-copy">
                        <strong><?= e($notification['title']) ?></strong>
                        <span><?= e($message) ?></span>
                        <?php if (current_user()['role'] !== 'pelapor'): ?><small>Pelapor: <?= e($notification['reporter_name']) ?></small><?php endif; ?>
                    </span>
                    <span class="notification-meta"><span class="status status-<?= e(status_class($notification['status'])) ?>"><?= e(status_label($notification['status'])) ?></span><small><?= e(format_date($notification['updated_at'])) ?></small></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php page_end(); ?>
