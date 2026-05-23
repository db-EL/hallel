<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
verify_csrf();

$serviceId = (int) ($_POST['service_id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$price = (float) ($_POST['price'] ?? 0);
$deliveryTime = trim($_POST['delivery_time'] ?? '');
$concepts = (int) ($_POST['concepts_count'] ?? 0);
$revisions = (int) ($_POST['revisions_count'] ?? 0);
$sortOrder = (int) ($_POST['sort_order'] ?? 0);
$aboutService = trim($_POST['about_service'] ?? '');
$offerContents = trim($_POST['offer_contents'] ?? '');
$whyChooseMe = trim($_POST['why_choose_me'] ?? '');
$isActive = isset($_POST['is_active']) ? 1 : 0;

if ($title === '' || $aboutService === '' || $offerContents === '' || $whyChooseMe === '') {
    flash('error', 'Please complete the service title, description, offer contents, and why choose me fields.');
    redirect('/designer/services.php');
}

try {
    $cover = upload_file($_FILES['cover_media'] ?? [], 'services', ['jpg','jpeg','png','webp','svg','pdf','mp4','webm','ogg','mov']);

    if ($serviceId > 0) {
        $stmt = db()->prepare('UPDATE services SET title=?, price=?, delivery_time=?, concepts_count=?, revisions_count=?, about_service=?, offer_contents=?, why_choose_me=?, cover_media=COALESCE(?, cover_media), is_active=?, sort_order=? WHERE id=?');
        $stmt->execute([$title, $price, $deliveryTime, $concepts, $revisions, $aboutService, $offerContents, $whyChooseMe, $cover, $isActive, $sortOrder, $serviceId]);
    } else {
        $stmt = db()->prepare('INSERT INTO services (title, price, delivery_time, concepts_count, revisions_count, about_service, offer_contents, why_choose_me, cover_media, is_active, sort_order, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$title, $price, $deliveryTime, $concepts, $revisions, $aboutService, $offerContents, $whyChooseMe, $cover ?: 'assets/img/placeholder-work.svg', $isActive, $sortOrder]);
        $serviceId = (int) db()->lastInsertId();
    }

    $existingCountStmt = db()->prepare('SELECT COUNT(*) FROM service_assets WHERE service_id = ?');
    $existingCountStmt->execute([$serviceId]);
    $existingAssetCount = (int) $existingCountStmt->fetchColumn();

    if (!empty($_FILES['service_files']['name'][0])) {
        $count = count(array_filter($_FILES['service_files']['name']));
        if ($count + $existingAssetCount > MAX_WORK_MEDIA_ITEMS) {
            throw new RuntimeException('A service post can contain a maximum of ' . MAX_WORK_MEDIA_ITEMS . ' files including the cover media.');
        }
        $insert = db()->prepare('INSERT INTO service_assets (service_id, file_url, file_type, created_at) VALUES (?, ?, ?, NOW())');
        for ($i = 0; $i < count($_FILES['service_files']['name']); $i++) {
            $file = [
                'name' => $_FILES['service_files']['name'][$i] ?? '',
                'type' => $_FILES['service_files']['type'][$i] ?? '',
                'tmp_name' => $_FILES['service_files']['tmp_name'][$i] ?? '',
                'error' => $_FILES['service_files']['error'][$i] ?? 4,
                'size' => $_FILES['service_files']['size'][$i] ?? 0,
            ];
            $saved = upload_file($file, 'service-assets', ['jpg','jpeg','png','webp','svg','pdf','mp4','webm','ogg','mov']);
            if ($saved) $insert->execute([$serviceId, $saved, file_extension($saved)]);
        }
    }

    flash('success', 'Service saved successfully.');
} catch (Throwable $e) {
    flash('error', $e->getMessage());
}

redirect('/designer/services.php');
