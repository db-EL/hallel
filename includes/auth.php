<?php
require_once __DIR__ . '/db.php';

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    static $user = null;
    if ($user !== null) {
        return $user;
    }

    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch() ?: null;
    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }
}

function render_error_screen(string $title, string $message, int $status = 400): void
{
    http_response_code($status);
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>' . $safeTitle . '</title><style>body{margin:0;font-family:Inter,Arial,sans-serif;background:#0b0b10;color:#fff;display:grid;place-items:center;min-height:100vh;padding:1.2rem}.error-card{width:min(100%,560px);background:#111118;border:1px solid rgba(255,90,31,.22);border-radius:28px;padding:2rem;box-shadow:0 0 0 1px rgba(255,90,31,.08),0 0 28px rgba(255,90,31,.15)}h1{margin:0 0 .65rem;font-size:clamp(1.6rem,3vw,2.2rem)}p{margin:0;color:#d7d7e4;line-height:1.7}.error-badge{display:inline-flex;align-items:center;gap:.45rem;padding:.4rem .8rem;border-radius:999px;border:1px solid rgba(255,90,31,.28);background:rgba(255,90,31,.08);margin-bottom:1rem;color:#ff8a5c;font-weight:700}</style></head><body><div class="error-card"><div class="error-badge">Access Notice</div><h1>' . $safeTitle . '</h1><p>' . $safeMessage . '</p></div></body></html>';
    exit;
}

function require_role(string $role): void
{
    require_login();
    $user = current_user();
    if (!$user || $user['role'] !== $role) {
        render_error_screen('Access denied', 'You do not have permission to open this dashboard area.', 403);
    }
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
    $postMax = ini_get('post_max_size');
    $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($contentLength > 0 && $postMax) {
        $unit = strtolower(substr($postMax, -1));
        $size = (int) $postMax;
        $bytes = match($unit) {
            'g' => $size * 1024 * 1024 * 1024,
            'm' => $size * 1024 * 1024,
            'k' => $size * 1024,
            default => (int) $postMax,
        };
        if ($bytes > 0 && $contentLength > $bytes) {
            if (session_status() === PHP_SESSION_ACTIVE) {
                $_SESSION['flash'] = ['type' => 'error', 'message' => 'Upload limit reached. A single work or service post can contain up to 25 files, and the total upload size per post must stay within 450MB. Individual files should stay below 420MB. Please reduce the file count or file sizes and try again.'];
            }
            $back = $_SERVER['HTTP_REFERER'] ?? (APP_URL . '/designer/manage-works.php');
            header('Location: ' . $back);
            exit;
        }
    }

    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['flash'] = ['type' => 'error', 'message' => 'Your upload session expired, or the upload was larger than the allowed limit. Please try again with fewer files or smaller file sizes.'];
        }
        $back = $_SERVER['HTTP_REFERER'] ?? (APP_URL . '/index.php');
        header('Location: ' . $back);
        exit;
    }
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
