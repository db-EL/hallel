<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('designer');
verify_csrf();
mark_notifications_read((int) current_user()['id']);
flash('success', 'Notifications marked as read.');
redirect('/designer/dashboard.php');
