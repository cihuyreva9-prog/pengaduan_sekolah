<?php
function page_start(string $title): void
{
    global $pageTitle;
    $pageTitle = $title;
    require __DIR__ . '/header.php';
}

function page_end(): void
{
    require __DIR__ . '/footer.php';
}

function render_complaint_rows(array $complaints): void
{
    if (!$complaints) {
        echo '<tr><td colspan="5"><div class="empty-state"><span>🌱</span><strong>Belum ada pengaduan</strong><small>Data pengaduan akan muncul di sini.</small></div></td></tr>';
        return;
    }
    foreach ($complaints as $complaint) {
        echo '<tr><td><strong>' . e($complaint['title']) . '</strong><small class="cell-sub">' . e($complaint['reporter_name']) . '</small></td>';
        echo '<td>' . e($complaint['category_name']) . '</td><td>' . e(format_date($complaint['created_at'])) . '</td>';
        echo '<td><span class="status status-' . e(status_class($complaint['status'])) . '">' . e(status_label($complaint['status'])) . '</span></td>';
        echo '<td><a class="table-action" href="' . e(url((current_user()['role'] === 'admin' ? 'admin' : current_user()['role']) . '/complaints/detail.php?id=' . (int) $complaint['id'])) . '">Lihat →</a></td></tr>';
    }
}
