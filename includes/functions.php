<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim(APP_URL, '/') . ($path === '' ? '' : '/' . ltrim($path, '/'));
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    $user = current_user();
    if (!$user) {
        flash('error', 'Silakan masuk terlebih dahulu.');
        redirect('login.php');
    }

    $statement = db()->prepare('SELECT id, name, email, role FROM users WHERE id = ? AND is_active = 1');
    $statement->execute([(int) $user['id']]);
    $freshUser = $statement->fetch();
    if (!$freshUser) {
        unset($_SESSION['user']);
        flash('error', 'Akun ini sudah tidak aktif. Hubungi administrator SMK PGRI 2 Ponorogo.');
        redirect('login.php');
    }
    $_SESSION['user'] = $freshUser;
}

function require_role(string ...$roles): void
{
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        flash('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        redirect(dashboard_path());
    }
}

function dashboard_path(): string
{
    $role = current_user()['role'] ?? '';
    return match ($role) {
        'admin' => 'admin/dashboard.php',
        'petugas' => 'petugas/dashboard.php',
        default => 'pelapor/dashboard.php',
    };
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.');
    }
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function status_label(string $status): string
{
    return match ($status) {
        'menunggu' => 'Menunggu',
        'diproses' => 'Dalam Proses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
        default => ucfirst($status),
    };
}

function status_class(string $status): string
{
    return match ($status) {
        'menunggu' => 'waiting',
        'diproses' => 'processing',
        'selesai' => 'done',
        'ditolak' => 'rejected',
        default => 'waiting',
    };
}

function format_date(?string $date, string $format = 'd M Y · H:i'): string
{
    if (!$date) {
        return '-';
    }
    return date($format, strtotime($date));
}

function count_complaints(?string $status = null, ?int $reporterId = null): int
{
    $sql = 'SELECT COUNT(*) FROM complaints WHERE 1=1';
    $params = [];
    if ($status !== null) {
        $sql .= ' AND status = ?';
        $params[] = $status;
    }
    if ($reporterId !== null) {
        $sql .= ' AND reporter_id = ?';
        $params[] = $reporterId;
    }
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return (int) $statement->fetchColumn();
}

function get_complaints(?int $reporterId = null, int $limit = 100): array
{
    $sql = 'SELECT c.*, u.name AS reporter_name, cat.name AS category_name
            FROM complaints c
            JOIN users u ON u.id = c.reporter_id
            JOIN categories cat ON cat.id = c.category_id';
    $params = [];
    if ($reporterId !== null) {
        $sql .= ' WHERE c.reporter_id = ?';
        $params[] = $reporterId;
    }
    $sql .= ' ORDER BY c.created_at DESC LIMIT ' . max(1, min($limit, 500));
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

function get_notifications(int $limit = 50): array
{
    $sql = 'SELECT c.id, c.title, c.status, c.updated_at, c.created_at, u.name AS reporter_name
            FROM complaints c JOIN users u ON u.id = c.reporter_id';
    $params = [];
    if (current_user()['role'] === 'pelapor') {
        $sql .= ' WHERE c.reporter_id = ?';
        $params[] = (int) current_user()['id'];
    }
    $sql .= ' ORDER BY c.updated_at DESC LIMIT ' . max(1, min($limit, 100));
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

function notification_count(): int
{
    $sql = "SELECT COUNT(*) FROM complaints WHERE status <> 'selesai' AND updated_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $params = [];
    if (current_user()['role'] === 'pelapor') {
        $sql .= ' AND reporter_id = ?';
        $params[] = (int) current_user()['id'];
    }
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return (int) $statement->fetchColumn();
}

function complaint_by_id(int $id): ?array
{
    $statement = db()->prepare(
        'SELECT c.*, u.name AS reporter_name, u.email AS reporter_email, cat.name AS category_name
         FROM complaints c JOIN users u ON u.id = c.reporter_id
         JOIN categories cat ON cat.id = c.category_id WHERE c.id = ?'
    );
    $statement->execute([$id]);
    $complaint = $statement->fetch();
    return $complaint ?: null;
}

function can_view_complaint(array $complaint): bool
{
    return current_user()['role'] !== 'pelapor'
        || (int) $complaint['reporter_id'] === (int) current_user()['id'];
}

function role_title(string $role): string
{
    return match ($role) {
        'admin' => 'Administrator',
        'petugas' => 'Petugas SMK PGRI 2',
        default => 'Pelapor',
    };
}
