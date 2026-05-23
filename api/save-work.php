<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
verify_csrf();
$user = current_user();
$workId = (int) ($_POST['work_id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$category = $_POST['category'] ?? 'graphic';
$status = $_POST['status'] ?? 'published';
$allowComments = isset($_POST['allow_comments']) ? 1 : 0;
$allowedMedia = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'mp4', 'webm', 'ogg', 'mov', 'pdf'];

if (!$title || !$description || !in_array($category, work_categories(), true) || !in_array($status, ['published', 'draft', 'archived'], true)) {
    flash('error', 'Please complete all required work fields.');
    redirect('/designer/manage-works.php');
}

try {
    $coverMedia = upload_file($_FILES['cover_media'] ?? [], 'works', $allowedMedia);
    $mediaItems = uploaded_files_from_input($_FILES['media_files'] ?? [], 'works', $allowedMedia, MAX_WORK_MEDIA_ITEMS);

    if (!$coverMedia && !$mediaItems && $workId === 0) {
        throw new RuntimeException('Please add at least one image, video, or PDF for this work post.');
    }

    if ($workId > 0) {
        $check = db()->prepare('SELECT id, thumbnail_url FROM works WHERE id = ? AND designer_id = ? LIMIT 1');
        $check->execute([$workId, $user['id']]);
        $existing = $check->fetch();
        if (!$existing) throw new RuntimeException('That work could not be found.');

        $thumbnail = $coverMedia ?: ($existing['thumbnail_url'] ?: ($mediaItems[0] ?? 'assets/img/placeholder-work.svg'));
        $stmt = db()->prepare('UPDATE works SET title=?, description=?, category=?, price=0, status=?, allow_comments=?, thumbnail_url=? WHERE id=? AND designer_id=?');
        $stmt->execute([$title, $description, $category, $status, $allowComments, $thumbnail, $workId, $user['id']]);
        if ($coverMedia || $mediaItems) save_work_media_items($workId, $mediaItems, $thumbnail);
        flash('success', 'Work updated successfully.');
    } else {
        $thumbnail = $coverMedia ?: ($mediaItems[0] ?? 'assets/img/placeholder-work.svg');
        $stmt = db()->prepare('INSERT INTO works (designer_id, title, description, category, thumbnail_url, price, status, allow_comments, is_featured, created_at) VALUES (?, ?, ?, ?, ?, 0, ?, ?, 0, NOW())');
        $stmt->execute([$user['id'], $title, $description, $category, $thumbnail, $status, $allowComments]);
        $workId = (int) db()->lastInsertId();
        save_work_media_items($workId, $mediaItems, $thumbnail);
        flash('success', 'New work added successfully.');
    }
} catch (Throwable $e) {
    flash('error', $e->getMessage());
}

redirect('/designer/manage-works.php');
