<?php
require_once __DIR__ . '/layout.php';

function render_dashboard(?int $reporterId = null, string $heading = 'Dashboard'): void
{
    $user = current_user();
    $allCount = count_complaints(null, $reporterId);
    $progressCount = count_complaints('diproses', $reporterId) + count_complaints('menunggu', $reporterId);
    $doneCount = count_complaints('selesai', $reporterId);
    $rejectedCount = count_complaints('ditolak', $reporterId);
    $recent = get_complaints($reporterId, 4);
    $days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    $weekly = [];
    for ($offset = 6; $offset >= 0; $offset--) {
        $day = date('Y-m-d', strtotime("-{$offset} days"));
        $sql = 'SELECT COUNT(*) FROM complaints WHERE DATE(created_at) = ?';
        $params = [$day];
        if ($reporterId !== null) {
            $sql .= ' AND reporter_id = ?';
            $params[] = $reporterId;
        }
        $statement = db()->prepare($sql);
        $statement->execute($params);
        $weekly[] = ['label' => $days[(int) date('w', strtotime($day))], 'count' => (int) $statement->fetchColumn()];
    }
    $max = max(4, (int) (ceil(max(array_column($weekly, 'count')) / 4) * 4));

    page_start($heading);
    ?>
    <div class="dashboard-hero">
        <div class="hero-copy"><span class="hero-kicker">🌟 ASPIRASI SMK PGRI 2 PONOROGO</span><h1>Halo, <?= e($user['name']) ?>!</h1><p>Mari wujudkan SMK PGRI 2<br><strong>yang lebih baik bersama!</strong></p><span class="hero-scribble"></span></div>
        <img src="<?= e(url('assets/img/school-banner.svg')) ?>" alt="Ilustrasi SMK PGRI 2 Ponorogo">
        <span class="hero-megaphone">📣</span>
    </div>
    <div class="stats-grid">
        <article class="stat-card stat-blue"><span class="stat-icon">▤</span><div><strong><?= $allCount ?></strong><small>Total Pengaduan</small></div><span class="stat-trend">↗</span></article>
        <article class="stat-card stat-green"><span class="stat-icon">✓</span><div><strong><?= $progressCount ?></strong><small>Dalam Proses</small></div><span class="stat-trend">↗</span></article>
        <article class="stat-card stat-purple"><span class="stat-icon">✓</span><div><strong><?= $doneCount ?></strong><small>Selesai</small></div><span class="stat-trend">↗</span></article>
        <article class="stat-card stat-pink"><span class="stat-icon">×</span><div><strong><?= $rejectedCount ?></strong><small>Ditolak</small></div><span class="stat-trend down">↘</span></article>
    </div>
    <div class="dashboard-columns">
        <section class="panel chart-panel">
            <div class="panel-heading"><h2><span class="heading-icon">▥</span> Grafik Pengaduan</h2><span class="select-pill">7 Hari Terakhir⌄</span></div>
            <div class="chart" role="img" aria-label="Grafik jumlah pengaduan tujuh hari terakhir">
                <div class="chart-y"><span><?= $max ?></span><span><?= (int) ceil($max * .75) ?></span><span><?= (int) ceil($max * .5) ?></span><span><?= (int) ceil($max * .25) ?></span><span>0</span></div>
                <div class="chart-bars">
                    <?php foreach ($weekly as $index => $day): $height = max(8, (int) round(($day['count'] / $max) * 100)); ?>
                        <div class="chart-column"><b><?= $day['count'] ?></b><span class="bar bar-<?= $index ?>" style="height:<?= $height ?>%"></span><small><?= e($day['label']) ?></small></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <section class="panel recent-panel">
            <div class="panel-heading"><h2><span class="heading-icon">📣</span> Pengaduan Terbaru</h2><a class="small-link" href="<?= e(url($reporterId === null ? (current_user()['role'] === 'admin' ? 'admin/complaints/index.php' : 'petugas/complaints/index.php') : 'pelapor/complaints/index.php')) ?>">Lihat Semua →</a></div>
            <div class="recent-list">
                <?php if (!$recent): ?><div class="empty-state"><span>🌱</span><strong>Belum ada pengaduan</strong><small>Yuk, mulai sampaikan suara baikmu.</small></div><?php endif; ?>
                <?php foreach ($recent as $item): ?>
                    <a class="recent-item" href="<?= e(url((current_user()['role'] === 'admin' ? 'admin' : current_user()['role']) . '/complaints/detail.php?id=' . (int) $item['id'])) ?>">
                        <span class="recent-thumb"><?= $item['image_path'] ? '<img src="' . e(url($item['image_path'])) . '" alt="">' : '🏫' ?></span>
                        <span class="recent-info"><b><?= e($item['title']) ?></b><small>Kategori: <?= e($item['category_name']) ?></small><small>▦ <?= e(format_date($item['created_at'])) ?></small></span>
                        <span class="status status-<?= e(status_class($item['status'])) ?>"><?= e(status_label($item['status'])) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
    <div class="dashboard-bottom">
        <section class="tips-card"><span class="tips-bulb">💡</span><div><h2>Tips Pengaduan:</h2><p>✅ &nbsp;Sampaikan dengan jelas dan sopan</p><p>✅ &nbsp;Sertakan bukti (foto/video) jika ada</p><p>✅ &nbsp;Pilih kategori yang sesuai</p></div><strong class="tips-banner">Bersama Kita<br>Wujudkan SMK PGRI 2<br>yang Lebih Baik!</strong></section>
        <section class="help-card"><span>🎧</span><div><h2>Butuh Bantuan?</h2><p>Hubungi petugas SMK PGRI 2 melalui menu pengaduan.</p></div><b>☺</b></section>
    </div>
    <?php
    page_end();
}
