<?php
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/layout.php';
require_role('admin');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'create') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        if ($name === '') {
            $error = 'Nama kategori wajib diisi.';
        } elseif (mb_strlen($name) > 100) {
            $error = 'Nama kategori maksimal 100 karakter.';
        } else {
            $check = db()->prepare('SELECT id FROM categories WHERE name = ?');
            $check->execute([$name]);
            if ($check->fetchColumn()) {
                $error = 'Kategori dengan nama tersebut sudah ada.';
            } else {
                $insert = db()->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
                $insert->execute([$name, $description !== '' ? $description : null]);
                flash('success', 'Kategori berhasil ditambahkan.');
                redirect('admin/categories/index.php');
            }
        }
    } elseif ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
        $used = db()->prepare('SELECT COUNT(*) FROM complaints WHERE category_id = ?');
        $used->execute([$id]);
        if (!$id || (int) $used->fetchColumn() > 0) {
            $error = 'Kategori ini masih digunakan oleh pengaduan dan tidak dapat dihapus.';
        } else {
            $delete = db()->prepare('DELETE FROM categories WHERE id = ?');
            $delete->execute([$id]);
            flash('success', 'Kategori berhasil dihapus.');
            redirect('admin/categories/index.php');
        }
    }
}
$categories = db()->query('SELECT c.*, (SELECT COUNT(*) FROM complaints x WHERE x.category_id = c.id) AS complaint_count FROM categories c ORDER BY c.name')->fetchAll();
page_start('Kategori Pengaduan');
?>
<div class="page-heading"><div><h1>Kategori Pengaduan 🗃️</h1><p>Atur jenis pengaduan agar masukan lebih mudah ditindaklanjuti.</p></div></div>
<?php if ($error !== ''): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
<div class="detail-grid">
    <section class="content-card"><h2 class="detail-title">Daftar Kategori</h2><div class="table-wrap"><table class="data-table"><thead><tr><th>Nama kategori</th><th>Keterangan</th><th>Pengaduan</th><th>Aksi</th></tr></thead><tbody>
    <?php foreach ($categories as $category): ?><tr><td><strong><?= e($category['name']) ?></strong></td><td><?= e($category['description'] ?: '—') ?></td><td><?= (int) $category['complaint_count'] ?></td><td><form method="post" onsubmit="return confirm('Hapus kategori ini?')" style="display:inline"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="category_id" value="<?= (int) $category['id'] ?>"><button class="button button-danger button-small" type="submit" <?= (int) $category['complaint_count'] > 0 ? 'disabled title="Kategori sedang digunakan"' : '' ?>>Hapus</button></form></td></tr><?php endforeach; ?>
    <?php if (!$categories): ?><tr><td colspan="4">Belum ada kategori.</td></tr><?php endif; ?>
    </tbody></table></div></section>
    <section class="content-card"><h2 class="detail-title">Tambah Kategori</h2><form method="post" class="form-stack"><?= csrf_field() ?><input type="hidden" name="action" value="create"><label>Nama kategori <input name="name" maxlength="100" required placeholder="Contoh: Fasilitas kelas"></label><label>Keterangan <textarea name="description" maxlength="255" placeholder="Deskripsi singkat kategori"></textarea></label><button class="button button-primary" type="submit">＋ Tambah Kategori</button></form></section>
</div>
<?php page_end(); ?>
