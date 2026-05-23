<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('APP_NAME', "Hall-EL Omotayo");
define('APP_URL', 'http://localhost/hallel');
define('UPLOAD_DIR', __DIR__ . '/../uploads');

define('DB_HOST', 'localhost');
define('DB_NAME', 'hallel');
define('DB_USER', 'root');
define('DB_PASS', '');

define('PAYSTACK_PUBLIC_KEY', 'pk_test_replace_me');
define('PAYSTACK_SECRET_KEY', 'sk_test_replace_me');
define('PAYSTACK_WEBHOOK_SECRET', '');
define('PAYMENT_CURRENCY', 'NGN');

if (!is_dir(UPLOAD_DIR)) {
    @mkdir(UPLOAD_DIR, 0777, true);
}


define('MAX_WORK_MEDIA_ITEMS', 25);
define('MAX_UPLOAD_FILESIZE_BYTES', 420 * 1024 * 1024);
