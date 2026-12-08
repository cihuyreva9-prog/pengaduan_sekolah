<?php
require_once __DIR__ . '/layout.php';

function render_complaint_detail(array $complaint, bool $allowUpdate = false): void
{
    $backPath = match (current_user()['role']) {
        'admin' => 'admin/complaints/index.php',
        'petugas' => 'petugas/complaints/index.php',
        default => 'pelapor/complaints/index.php',
    };
    page_start('Detail Pengaduan');
    ?>
    <div class="page-heading"><div><h1>Detail Pengaduan</h1><p>Lihat informasi dan perkembangan pengaduan.</p></div><a class="button button-light" href="<?= e(url($backPath)) ?>">← Kembali</a></div>
    <div class="detail-grid">
        <article class="content-card">
            <span class="status status-<?= e(status_class($complaint['status'])) ?>"><?= e(status_label($complaint['status'])) ?></span>
            <h2 class="detail-title" style="margin-top:13px"><?= e($complaint['title']) ?></h2>
            <div class="detail-meta"><span>▦ <?= e($complaint['category_name']) ?></span><span>◷ <?= e(format_date($complaint['created_at'])) ?></span><span>⌖ <?= e($complaint['location']) ?></span></div>
            <?php if (current_user()['role'] !== 'pelapor'): ?><p class="form-help">Dilaporkan oleh <b><?= e($complaint['reporter_name']) ?></b> (<?= e($complaint['reporter_email']) ?>)</p><?php endif; ?>
            <h3>Deskripsi</h3><div class="detail-description"><?= e($complaint['description']) ?></div>
            <?php if ($complaint['image_path']): ?><img class="detail-image" src="<?= e(url($complaint['image_path'])) ?>" alt="Foto bukti pengaduan"><?php endif; ?>
            <?php if ($complaint['response']): ?><h3 style="margin-top:22px">Tanggapan petugas</h3><div class="response-box"><?= nl2br(e($complaint['response'])) ?></div><?php endif; ?>
        </article>
        <aside class="detail-side">
            <?php if ($allowUpdate && $complaint['status'] !== 'selesai'): ?>
                <section class="content-card"><h3>Perbarui tindak lanjut</h3>
                    <?php $updatePath = current_user()['role'] === 'admin' ? 'admin/complaints/update_status.php' : 'petugas/complaints/update_status.php'; ?>
                    <form method="post" action="<?= e(url($updatePath)) ?>" class="form-stack">
                        <?= csrf_field() ?><input type="hidden" name="complaint_id" value="<?= (int) $complaint['id'] ?>">
                        <label>Status <select name="status" required><?php foreach (['menunggu','diproses','selesai','ditolak'] as $status): ?><option value="<?= e($status) ?>" <?= $complaint['status'] === $status ? 'selected' : '' ?>><?= e(status_label($status)) ?></option><?php endforeach; ?></select></label>
                        <label>Tanggapan <textarea name="response" placeholder="Tulis tindak lanjut atau informasi untuk pelapor..."><?= e($complaint['response'] ?? '') ?></textarea></label>
                        <?php if ($complaint['status'] === 'menunggu'): ?><button class="button button-approve" type="submit" name="approve" value="1">✓ Setujui Aduan</button><?php endif; ?>
                        <button class="button button-primary" type="submit">Simpan Perubahan</button>
                    </form>
                </section>
            <?php else: ?>
                <section class="content-card"><h3>Status pengaduan</h3><p><span class="status status-<?= e(status_class($complaint['status'])) ?>"><?= e(status_label($complaint['status'])) ?></span></p><p class="form-help">Petugas akan meninjau dan memberikan pembaruan pada pengaduanmu.</p></section>
            <?php endif; ?>
            <section class="content-card"><h3>Catatan</h3><p class="form-help">Terima kasih telah membantu menjaga lingkungan SMK PGRI 2 Ponorogo. Setiap aspirasi ditinjau oleh petugas sekolah.</p></section>
        </aside>
    </div>
    <?php
    page_end();
}
