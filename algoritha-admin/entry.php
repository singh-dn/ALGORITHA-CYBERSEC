<?php
declare(strict_types=1);

// Only this entry point and static assets are copied under public_html.
$deploy = dirname(__DIR__, 2) . '/algoritha-deploy';
$entry = $deploy . '/current/algoritha-admin/index.php';
if (!is_file($entry)) {
    http_response_code(404);
    exit;
}
define('ADMIN_STATE', $deploy . '/enquiries-admin');
require $entry;
