<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
verify_csrf();

$user = current_user();

try {
    $avatar = upload_file($_FILES['avatar'] ?? [], 'avatars', ['jpg', 'jpeg', 'png', 'webp', 'svg']);
    $cover = upload_file($_FILES['cover_image'] ?? [], 'covers', ['jpg', 'jpeg', 'png', 'webp', 'svg']);

    $social = json_encode([
        'instagram' => trim($_POST['instagram'] ?? ''),
        'behance'   => trim($_POST['behance'] ?? ''),
    ], JSON_UNESCAPED_SLASHES);

    $stmt = db()->prepare('
        UPDATE users
        SET
            name = ?,
            profession_title = ?,
            email = ?,
            phone = ?,
            bio = ?,
            about_designer = ?,
            bank_name = ?,
            account_name = ?,
            account_number = ?,
            social_links = ?,
            avatar_url = COALESCE(?, avatar_url),
            cover_image_url = COALESCE(?, cover_image_url),
            avatar_position = ?,
            cover_position = ?,
            avatar_zoom = ?,
            cover_zoom = ?
        WHERE id = ?
    ');

    $stmt->execute([
        trim($_POST['name'] ?? ''),
        trim($_POST['profession_title'] ?? ''),
        trim($_POST['email'] ?? ''),
        trim($_POST['phone'] ?? ''),
        trim($_POST['bio'] ?? ''),
        trim($_POST['about_designer'] ?? ''),
        trim($_POST['bank_name'] ?? ''),
        trim($_POST['account_name'] ?? ''),
        trim($_POST['account_number'] ?? ''),
        $social,
        $avatar,
        $cover,
        parse_position_fields('avatar'),
        parse_position_fields('cover'),
        max(80, min(180, (int)($_POST['avatar_zoom'] ?? 100))),
        max(80, min(180, (int)($_POST['cover_zoom'] ?? 100))),
        $user['id'],
    ]);

    flash('success', 'Profile updated successfully.');
} catch (Throwable $e) {
    flash('error', $e->getMessage());
}

redirect('/designer/profile.php');
