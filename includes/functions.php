<?php
/** Ortak yardımcı fonksiyonlar */

function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function settings(PDO $db): array {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach ($db->query('SELECT key, value FROM settings') as $row) {
            $cache[$row['key']] = $row['value'];
        }
    }
    return $cache;
}

function setting(PDO $db, string $key, string $default = ''): string {
    $s = settings($db);
    return $s[$key] ?? $default;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): bool {
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

function is_admin(): bool {
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void {
    if (!is_admin()) {
        header('Location: index.php');
        exit;
    }
}

/** Görsel yükleme: doğrulanmış jpg/png/webp dosyasını uploads/ altına taşır, yolu döner. */
function handle_upload(string $field): ?string {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $file = $_FILES[$field];
    if ($file['size'] > 5 * 1024 * 1024) { return null; }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    $ext   = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        default      => null,
    };
    if ($ext === null) { return null; }

    $name = date('Ymd-His') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $name)) {
        return null;
    }
    return UPLOAD_URL . '/' . $name;
}

function vehicle_features(PDO $db, int $vehicleId): array {
    $st = $db->prepare('SELECT f.name FROM features f
        JOIN vehicle_features vf ON vf.feature_id = f.id
        WHERE vf.vehicle_id = ? ORDER BY f.name');
    $st->execute([$vehicleId]);
    return $st->fetchAll(PDO::FETCH_COLUMN);
}

function wa_link(PDO $db, string $text = ''): string {
    $num = preg_replace('/\D/', '', setting($db, 'whatsapp', '905304724369'));
    $url = 'https://wa.me/' . $num;
    if ($text !== '') { $url .= '?text=' . rawurlencode($text); }
    return $url;
}

function format_price(float $p): string {
    return number_format($p, 0, ',', '.');
}
