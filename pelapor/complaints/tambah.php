<?php
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/layout.php';
require_role('pelapor');

$categories = db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim((string) ($_POST['title'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $location = trim((string) ($_POST['location'] ?? ''));
    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    if ($title === '' || $description === '' || $location === '' || !$categoryId) {
        $error = 'Lengkapi semua informasi pengaduan terlebih dahulu.';
    } elseif (mb_strlen($title) > 180 || mb_strlen($location) > 180) {
        $error = 'Judul atau lokasi terlalu panjang.';
    } else {
        $categoryCheck = db()->prepare('SELECT id FROM categories WHERE id = ?');
        $categoryCheck->execute([$categoryId]);
        if (!$categoryCheck->fetchColumn()) {
            $error = 'Kategori yang dipilih tidak tersedia.';
        }
    }

    $imagePath = null;
    if ($error === '' && isset($_FILES['evidence']) && $_FILES['evidence']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['evidence'];
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024) {
            $error = 'Foto bukti gagal diunggah atau ukurannya melebihi 5 MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            if (!isset($extensions[$mime])) {
                $error = 'Foto bukti harus berformat JPG, PNG, atau WEBP.';
            } else {
                $directory = __DIR__ . '/../../uploads/bukti';
                if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
                    throw new RuntimeException('Folder bukti pengaduan tidak dapat dibuat.');
                }
                $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
                if (!move_uploaded_file($file['tmp_name'], $directory . DIRECTORY_SEPARATOR . $filename)) {
                    throw new RuntimeException('Foto bukti tidak dapat disimpan.');
                }
                $imagePath = 'uploads/bukti/' . $filename;
            }
        }
    }

    if ($error === '') {
        $statement = db()->prepare('INSERT INTO complaints (reporter_id, category_id, title, description, location, image_path) VALUES (?, ?, ?, ?, ?, ?)');
        $statement->execute([(int) current_user()['id'], $categoryId, $title, $description, $location, $imagePath]);
        flash('success', 'Pengaduan berhasil dikirim. Terima kasih telah ikut membangun SMK PGRI 2 Ponorogo!');
        redirect('pelapor/complaints/index.php');
    }
}

page_start('Buat Pengaduan');
?>
<div class="page-heading"><div><h1>Buat Pengaduan ✏️</h1><p>Ceritakan dengan jelas agar petugas dapat membantu lebih cepat.</p></div></div>
<section class="content-card">
    <?php if ($error !== ''): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form-stack">
        <?= csrf_field() ?>
        <div class="form-grid">
            <label>Judul pengaduan <input type="text" name="title" maxlength="180" required placeholder="Contoh: Kursi kelas 5B rusak" value="<?= e($_POST['title'] ?? '') ?>"></label>
            <label>Kategori <select name="category_id" required><option value="">Pilih kategori</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (string) ($_POST['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></label>
        </div>
        <label>Lokasi kejadian <input type="text" name="location" maxlength="180" required placeholder="Contoh: Ruang kelas 5B" value="<?= e($_POST['location'] ?? '') ?>"></label>
        <label>Ceritakan pengaduanmu <textarea name="description" required placeholder="Jelaskan masalah, kapan terjadi, dan dampaknya..."><?= e($_POST['description'] ?? '') ?></textarea><span class="form-help">Gunakan bahasa yang sopan dan sertakan informasi yang membantu petugas.</span></label>
        <label>Foto bukti (opsional) <input type="file" name="evidence" accept="image/jpeg,image/png,image/webp"><span class="form-help">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</span></label>
        <div class="form-actions"><a class="button button-light" href="<?= e(url('pelapor/complaints/index.php')) ?>">Batal</a><button class="button button-primary" type="submit">Kirim Pengaduan →</button></div>
    </form>
</section>
<?php page_end(); ?>
