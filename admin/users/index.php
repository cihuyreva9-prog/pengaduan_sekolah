<?php
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/layout.php';
require_role('admin');
$users = db()->query('SELECT id, name, username, email, role, is_active, created_at FROM users ORDER BY created_at DESC')->fetchAll();
page_start('Kelola Pengguna');
?>
<div class="page-heading"><div><h1>Kelola Pengguna 👥</h1><p>Atur akun administrator, petugas, dan pelapor.</p></div><a class="button button-primary" href="<?= e(url('admin/users/tambah.php')) ?>">＋ Tambah Pengguna</a></div>
<section class="content-card"><div class="filter-bar"><input type="search" placeholder="Cari username, nama, atau email..." data-filter-table="#user-table"></div><div class="table-wrap"><table class="data-table" id="user-table"><thead><tr><th>Username</th><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($users as $account): ?><tr><td><strong><?= e($account['username']) ?></strong></td><td><?= e($account['name']) ?></td><td><?= e($account['email']) ?></td><td><?= e(role_title($account['role'])) ?></td><td><span class="status <?= $account['is_active'] ? 'status-done' : 'status-rejected' ?>"><?= $account['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td><td><div class="row-actions"><a class="table-action" href="<?= e(url('admin/users/edit.php?id=' . (int) $account['id'])) ?>">Edit</a><?php if ((int) $account['id'] !== (int) current_user()['id']): ?><form method="post" action="<?= e(url('admin/users/hapus.php')) ?>" onsubmit="return confirm('Hapus akun ini?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $account['id'] ?>"><button class="table-action" type="submit" style="border:0;background:none;cursor:pointer;color:#c04c64">Hapus</button></form><?php endif; ?></div></td></tr><?php endforeach; ?>
<?php if (!$users): ?><tr><td colspan="6"><div class="empty-state"><span>👥</span><strong>Belum ada pengguna</strong></div></td></tr><?php endif; ?>
</tbody></table></div><div class="pagination-note"><?= count($users) ?> akun terdaftar</div></section>
<?php page_end(); ?>
