<?php
require_once __DIR__ . '/auth.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money($amount): string
{
    return '₦' . number_format((float) $amount, 2);
}

function time_ago(string $datetime): string
{
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hrs ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('M j, Y', $time);
}

function setting(string $key, $default = null)
{
    static $settings = null;
    if ($settings === null) {
        try {
            $rows = db()->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
            $settings = [];
            foreach ($rows as $row) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Throwable $e) {
            $settings = [];
        }
    }
    return $settings[$key] ?? $default;
}

function redirect(string $path): void
{
    header('Location: ' . APP_URL . '/' . ltrim($path, '/'));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function work_categories(): array
{
    return ['architecture', 'graphic', 'motion', 'illustrator'];
}

function upload_file(array $file, string $folder = '', array $allowedExtensions = [], ?int $maxBytes = null): ?string
{
    if (empty($file['name'])) return null;
    $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error === UPLOAD_ERR_NO_FILE) return null;
    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE || (int)($file['size'] ?? 0) > ($maxBytes ?: MAX_UPLOAD_FILESIZE_BYTES)) {
        throw new RuntimeException('File size too big. A single file should stay below 420MB, and each work or service post can contain up to 25 files with a total upload size of 450MB.');
    }
    if ($error !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('The file upload could not be completed. Please try again.');
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($allowedExtensions && !in_array($ext, $allowedExtensions, true)) {
        throw new RuntimeException('This file type is not allowed for this upload.');
    }

    $name = uniqid('upload_', true) . ($ext ? '.' . $ext : '');
    $dir = rtrim(UPLOAD_DIR . '/' . trim($folder, '/'), '/');
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $target = $dir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('We could not save that file. Please try again.');
    }
    return 'uploads' . ($folder ? '/' . trim($folder, '/') : '') . '/' . $name;
}

function file_extension(?string $path): string
{
    return strtolower(pathinfo((string) $path, PATHINFO_EXTENSION));
}

function is_video_path(?string $path): bool
{
    return in_array(file_extension($path), ['mp4', 'webm', 'ogg', 'mov'], true);
}

function is_pdf_path(?string $path): bool
{
    return file_extension($path) === 'pdf';
}

function media_html(?string $path, string $alt = '', string $class = '', bool $withControls = false, string $fit = 'cover', string $position = '50% 50%', string $loading = 'lazy', string $preload = 'metadata'): string
{
    $src = e($path ?: 'assets/img/placeholder-work.svg');
    $altEscaped = e($alt);
    $classAttr = $class ? ' class="' . e($class) . '"' : '';
    $style = ' style="object-fit:' . e($fit) . ';object-position:' . e($position) . ';"';

    if (is_video_path($path)) {
        $controls = $withControls ? ' controls' : '';
        return '<video' . $classAttr . $controls . ' playsinline preload="' . e($preload) . '"' . $style . '><source src="' . $src . '"></video>';
    }

    if (is_pdf_path($path)) {
        return '<a href="' . $src . '" target="_blank" rel="noopener noreferrer"' . $classAttr . '><span class="pdf-media-card"><i class="fa-regular fa-file-pdf"></i><strong>PDF Preview</strong><small>Open document</small></span></a>';
    }

    return '<img src="' . $src . '" alt="' . $altEscaped . '" loading="' . e($loading) . '" decoding="async"' . $classAttr . $style . '>';
}

function uploaded_files_from_input(array $fileField, string $folder, array $allowedExtensions, int $limit = MAX_WORK_MEDIA_ITEMS): array
{
    $saved = [];
    if (empty($fileField['name']) || !is_array($fileField['name'])) return $saved;
    $names = array_values(array_filter($fileField['name']));
    $total = count($names);
    if ($total > $limit) {
        throw new RuntimeException('You can upload a maximum of ' . $limit . ' files for one post.');
    }
    for ($i = 0; $i < count($fileField['name']); $i++) {
        $file = [
            'name' => $fileField['name'][$i] ?? '',
            'type' => $fileField['type'][$i] ?? '',
            'tmp_name' => $fileField['tmp_name'][$i] ?? '',
            'error' => $fileField['error'][$i] ?? 4,
            'size' => $fileField['size'][$i] ?? 0,
        ];
        $uploaded = upload_file($file, $folder, $allowedExtensions);
        if ($uploaded) $saved[] = $uploaded;
    }
    return $saved;
}

function parse_position_fields(string $prefix): string
{
    $x = max(0, min(100, (int) ($_POST[$prefix . '_x'] ?? 50)));
    $y = max(0, min(100, (int) ($_POST[$prefix . '_y'] ?? 50)));
    return $x . '% ' . $y . '%';
}

function platform_email(): string
{
    $designerId = (int) setting('default_designer_id', 1);
    $stmt = db()->prepare('SELECT email FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$designerId]);
    return (string) ($stmt->fetchColumn() ?: 'kabash.hallel@outlook.com');
}

function platform_social_links(): array
{
    $designerId = (int) setting('default_designer_id', 1);
    $stmt = db()->prepare('SELECT social_links FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$designerId]);
    $links = json_decode((string) $stmt->fetchColumn(), true);
    return is_array($links) ? $links : [];
}

function service_items(): array
{
    try {
        return db()->query('SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC')->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function service_assets(int $serviceId): array
{
    $stmt = db()->prepare('SELECT * FROM service_assets WHERE service_id = ? ORDER BY created_at DESC');
    $stmt->execute([$serviceId]);
    return $stmt->fetchAll();
}

function work_media_items(int $workId): array
{
    try {
        $stmt = db()->prepare('SELECT * FROM work_media WHERE work_id = ? ORDER BY sort_order ASC, created_at ASC');
        $stmt->execute([$workId]);
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function save_work_media_items(int $workId, array $files, ?string $coverMedia = null): void
{
    db()->prepare('DELETE FROM work_media WHERE work_id = ?')->execute([$workId]);
    $position = 1;
    $stmt = db()->prepare('INSERT INTO work_media (work_id, file_url, file_type, sort_order, created_at) VALUES (?, ?, ?, ?, NOW())');
    if ($coverMedia) {
        $stmt->execute([$workId, $coverMedia, file_extension($coverMedia), $position++]);
    }
    foreach ($files as $filePath) {
        if ($filePath === $coverMedia) continue;
        $stmt->execute([$workId, $filePath, file_extension($filePath), $position++]);
    }
}

function comment_statuses(): array { return ['pending', 'approved', 'hidden']; }
function client_ip(): string
{
    foreach (['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            $value = trim(explode(',', (string) $_SERVER[$key])[0]);
            if (filter_var($value, FILTER_VALIDATE_IP)) return $value;
        }
    }
    return '0.0.0.0';
}
function viewer_token(): string
{
    if (empty($_SESSION['viewer_token'])) $_SESSION['viewer_token'] = bin2hex(random_bytes(16));
    return $_SESSION['viewer_token'];
}

function ensure_notifications_table(): void
{
    static $checked = false;
    if ($checked) return;
    $checked = true;
    try { db()->query('SELECT 1 FROM notifications LIMIT 1'); }
    catch (Throwable $e) {
        db()->exec("CREATE TABLE IF NOT EXISTS notifications (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            designer_id INT UNSIGNED NOT NULL,
            work_id INT UNSIGNED NULL,
            type VARCHAR(50) NOT NULL,
            message VARCHAR(255) NOT NULL,
            is_read TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_notifications_designer FOREIGN KEY (designer_id) REFERENCES users(id) ON DELETE CASCADE,
            CONSTRAINT fk_notifications_work FOREIGN KEY (work_id) REFERENCES works(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }
}
function create_notification(int $designerId, ?int $workId, string $type, string $message): void
{
    ensure_notifications_table();
    $stmt = db()->prepare('INSERT INTO notifications (designer_id, work_id, type, message) VALUES (?, ?, ?, ?)');
    $stmt->execute([$designerId, $workId, $type, $message]);
}
function designer_notifications(int $designerId, int $limit = 10): array
{
    ensure_notifications_table();
    $stmt = db()->prepare('SELECT * FROM notifications WHERE designer_id = ? ORDER BY created_at DESC LIMIT ' . (int)$limit);
    $stmt->execute([$designerId]);
    return $stmt->fetchAll();
}
function unread_notifications_count(int $designerId): int
{
    ensure_notifications_table();
    $stmt = db()->prepare('SELECT COUNT(*) FROM notifications WHERE designer_id = ? AND is_read = 0');
    $stmt->execute([$designerId]);
    return (int) $stmt->fetchColumn();
}
function track_work_view(int $workId): void
{
    $token = viewer_token(); $ip = client_ip(); $today = date('Y-m-d');
    $stmt = db()->prepare('INSERT IGNORE INTO work_views (work_id, ip_address, viewer_token, view_date) VALUES (?, ?, ?, ?)');
    $stmt->execute([$workId, $ip, $token, $today]);
    if ($stmt->rowCount() > 0) db()->prepare('UPDATE works SET views = views + 1 WHERE id = ?')->execute([$workId]);
}
function track_profile_view(int $designerId): void
{
    $token = viewer_token(); $ip = client_ip(); $today = date('Y-m-d');
    $stmt = db()->prepare('INSERT IGNORE INTO profile_views (designer_id, ip_address, viewer_token, view_date) VALUES (?, ?, ?, ?)');
    $stmt->execute([$designerId, $ip, $token, $today]);
}
function track_service_view(int $serviceId): void
{
    try { db()->prepare('UPDATE services SET views = views + 1 WHERE id = ?')->execute([$serviceId]); } catch (Throwable $e) {}
}
function likes_count(int $workId): int { $stmt = db()->prepare('SELECT COUNT(*) FROM likes WHERE work_id = ?'); $stmt->execute([$workId]); return (int)$stmt->fetchColumn(); }
function viewer_liked_work(int $workId): bool
{
    $user = current_user();
    if ($user) { $stmt = db()->prepare('SELECT COUNT(*) FROM likes WHERE work_id = ? AND user_id = ?'); $stmt->execute([$workId, $user['id']]); return (bool)$stmt->fetchColumn(); }
    $stmt = db()->prepare('SELECT COUNT(*) FROM likes WHERE work_id = ? AND viewer_token = ?'); $stmt->execute([$workId, viewer_token()]); return (bool)$stmt->fetchColumn();
}
function toggle_like(int $workId): array
{
    $user = current_user(); $token = viewer_token(); $ip = client_ip();
    if ($user) {
        $check = db()->prepare('SELECT id FROM likes WHERE work_id = ? AND user_id = ? LIMIT 1'); $check->execute([$workId, $user['id']]); $row = $check->fetch();
        if ($row) { db()->prepare('DELETE FROM likes WHERE id = ?')->execute([$row['id']]); $liked = false; }
        else { db()->prepare('INSERT INTO likes (work_id, user_id, ip_address, viewer_token) VALUES (?, ?, ?, ?)')->execute([$workId, $user['id'], $ip, $token]); $liked = true; }
    } else {
        $check = db()->prepare('SELECT id FROM likes WHERE work_id = ? AND viewer_token = ? LIMIT 1'); $check->execute([$workId, $token]); $row = $check->fetch();
        if ($row) { db()->prepare('DELETE FROM likes WHERE id = ?')->execute([$row['id']]); $liked = false; }
        else { db()->prepare('INSERT INTO likes (work_id, user_id, ip_address, viewer_token) VALUES (?, NULL, ?, ?)')->execute([$workId, $ip, $token]); $liked = true; }
    }
    return ['liked' => $liked, 'count' => likes_count($workId)];
}
function approved_comments_count(int $workId): int { $stmt = db()->prepare("SELECT COUNT(*) FROM comments WHERE work_id = ? AND status = 'approved'"); $stmt->execute([$workId]); return (int)$stmt->fetchColumn(); }
function service_likes_count(int $serviceId): int { $stmt = db()->prepare('SELECT COUNT(*) FROM service_likes WHERE service_id = ?'); $stmt->execute([$serviceId]); return (int)$stmt->fetchColumn(); }
function viewer_liked_service(int $serviceId): bool
{
    $user = current_user();
    if ($user) { $stmt = db()->prepare('SELECT COUNT(*) FROM service_likes WHERE service_id = ? AND user_id = ?'); $stmt->execute([$serviceId, $user['id']]); return (bool)$stmt->fetchColumn(); }
    $stmt = db()->prepare('SELECT COUNT(*) FROM service_likes WHERE service_id = ? AND viewer_token = ?'); $stmt->execute([$serviceId, viewer_token()]); return (bool)$stmt->fetchColumn();
}
function toggle_service_like(int $serviceId): array
{
    $user = current_user(); $token = viewer_token(); $ip = client_ip();
    if ($user) {
        $check = db()->prepare('SELECT id FROM service_likes WHERE service_id = ? AND user_id = ? LIMIT 1'); $check->execute([$serviceId, $user['id']]); $row = $check->fetch();
        if ($row) { db()->prepare('DELETE FROM service_likes WHERE id = ?')->execute([$row['id']]); $liked = false; }
        else { db()->prepare('INSERT INTO service_likes (service_id, user_id, ip_address, viewer_token) VALUES (?, ?, ?, ?)')->execute([$serviceId, $user['id'], $ip, $token]); $liked = true; }
    } else {
        $check = db()->prepare('SELECT id FROM service_likes WHERE service_id = ? AND viewer_token = ? LIMIT 1'); $check->execute([$serviceId, $token]); $row = $check->fetch();
        if ($row) { db()->prepare('DELETE FROM service_likes WHERE id = ?')->execute([$row['id']]); $liked = false; }
        else { db()->prepare('INSERT INTO service_likes (service_id, user_id, ip_address, viewer_token) VALUES (?, NULL, ?, ?)')->execute([$serviceId, $ip, $token]); $liked = true; }
    }
    return ['liked' => $liked, 'count' => service_likes_count($serviceId)];
}
function service_comments(int $serviceId): array
{
    $stmt = db()->prepare("SELECT c.*, u.name AS user_name FROM service_comments c LEFT JOIN users u ON u.id = c.user_id WHERE c.service_id = ? AND c.status = 'approved' ORDER BY c.created_at DESC");
    $stmt->execute([$serviceId]);
    return $stmt->fetchAll();
}
function viewer_has_purchased_work(int $workId): bool
{
    $user = current_user();
    if ($user) { $stmt = db()->prepare('SELECT COUNT(*) FROM purchases WHERE work_id = ? AND user_id = ?'); $stmt->execute([$workId, $user['id']]); if ((int)$stmt->fetchColumn() > 0) return true; }
    if (!empty($_SESSION['checkout_email'])) { $stmt = db()->prepare('SELECT COUNT(*) FROM purchases WHERE work_id = ? AND customer_email = ?'); $stmt->execute([$workId, $_SESSION['checkout_email']]); return (int)$stmt->fetchColumn() > 0; }
    return false;
}
function trending_works(int $limit = 6): array
{
    $stmt = db()->prepare("SELECT w.*, ((w.views * 1) + ((SELECT COUNT(*) FROM likes l WHERE l.work_id = w.id) * 4) + ((SELECT COUNT(*) FROM comments c WHERE c.work_id = w.id AND c.status = 'approved') * 3)) AS trend_score, (SELECT COUNT(*) FROM likes l WHERE l.work_id = w.id) AS like_count, (SELECT COUNT(*) FROM comments c WHERE c.work_id = w.id AND c.status = 'approved') AS comment_count FROM works w WHERE w.status = 'published' ORDER BY trend_score DESC, w.created_at DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT); $stmt->execute();
    return $stmt->fetchAll();
}


function recent_notifications(int $designerId, int $limit = 6): array
{
    $stmt = db()->prepare('SELECT * FROM notifications WHERE designer_id = ? ORDER BY created_at DESC LIMIT ?');
    $stmt->bindValue(1, $designerId, PDO::PARAM_INT);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function designer_stats(int $designerId): array
{
    $pdo = db();
    $stats = [
        'works' => 0,
        'likes' => 0,
        'views' => 0,
        'profile_views' => 0,
        'pending_comments' => 0,
        'engagement_rate' => 0,
        'payments_successful' => 0,
        'payments_total' => 0,
    ];

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM works WHERE designer_id = ?');
    $stmt->execute([$designerId]);
    $stats['works'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM likes l INNER JOIN works w ON w.id = l.work_id WHERE w.designer_id = ?');
    $stmt->execute([$designerId]);
    $stats['likes'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT COALESCE(SUM(views),0) FROM works WHERE designer_id = ?');
    $stmt->execute([$designerId]);
    $stats['views'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM profile_views WHERE designer_id = ?');
    $stmt->execute([$designerId]);
    $stats['profile_views'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM comments c INNER JOIN works w ON w.id = c.work_id WHERE w.designer_id = ? AND c.status = 'pending'");
    $stmt->execute([$designerId]);
    $stats['pending_comments'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM payments WHERE designer_id = ? AND status = 'success'");
    $stmt->execute([$designerId]);
    $stats['payments_successful'] = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM payments WHERE designer_id = ? AND status = 'success'");
    $stmt->execute([$designerId]);
    $stats['payments_total'] = (float) $stmt->fetchColumn();

    $denom = max(1, $stats['views']);
    $stats['engagement_rate'] = round((($stats['likes'] + $stats['pending_comments']) / $denom) * 100, 1);

    return $stats;
}
