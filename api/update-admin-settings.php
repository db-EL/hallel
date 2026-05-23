<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');
verify_csrf();

$updates = [
    'platform_bank_name' => trim($_POST['platform_bank_name'] ?? ''),
    'platform_account_name' => trim($_POST['platform_account_name'] ?? ''),
    'platform_account_number' => trim($_POST['platform_account_number'] ?? ''),
    'platform_commission_pct' => trim((string) ($_POST['platform_commission_pct'] ?? '10')),
    'standard_local_charge' => trim($_POST['standard_local_charge'] ?? ''),
    'standard_international_charge' => trim($_POST['standard_international_charge'] ?? ''),
];

$stmt = db()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
foreach ($updates as $key => $value) {
    $stmt->execute([$key, $value]);
}

flash('success', 'Platform settings updated successfully.');
redirect('/admin/dashboard.php');
