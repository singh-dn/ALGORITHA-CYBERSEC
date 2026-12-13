<?php
declare(strict_types=1);
ini_set('display_errors', '0');
header('Cache-Control: private, no-store');
header('X-Robots-Tag: noindex, nofollow, noarchive');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; object-src 'none'; base-uri 'none'; form-action 'self'");
$secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!$secure && !in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Use HTTPS to open this page.');
}
if (($resource ?? '')==='sheets-sync') {
    require __DIR__.'/sheets.php';
    sheetEndpoint(false, is_string($_POST['action'] ?? null) ? $_POST['action'] : '');
}
$path = '/algoritha-admin/';
session_name('AlgorithaEnquiries');
session_set_cookie_params(['path'=>$path,'httponly'=>true,'secure'=>$secure,'samesite'=>'Strict']);
ini_set('session.use_strict_mode','1');
ini_set('session.use_only_cookies','1');
if (!session_start()) stopRequest(503, 'Session storage unavailable.');
date_default_timezone_set('Asia/Kolkata');
function field(string $key): string {
    return is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
}
function stopRequest(int $status, string $reason): never {
    http_response_code($status);
    header('Content-Type: text/plain; charset=UTF-8');
    exit($reason);
}
function restart(): never {
    $_SESSION = [];
    session_regenerate_id(true);
    header('Location: index.php', true, 303);
    exit;
}
$csrf = $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post && !hash_equals($csrf, field('csrf'))) stopRequest(403, 'Session expired. Refresh the dashboard.');
$action = $post ? field('action') : '';
if ($action === 'logout') restart();

// The first login uses a signed invitation. The server only needs the public key.
const ADMIN_ID = 'admin@algoritha.in';
const INVITE_END = '2026-12-20T23:59:59+05:30';
function validInvitation(string $token, string $publicKey): bool {
    $signature = base64_decode(strtr(trim($token), '-_', '+/'),true);
    $message = 'algoritha.in/algoritha-admin|'.ADMIN_ID.'|'.INVITE_END;
    return $signature !== false && strlen($signature) >= 68 && strlen($signature) <= 72
        && openssl_verify($message,$signature,$publicKey,OPENSSL_ALGO_SHA256) === 1;
}
$credentials = ADMIN_STATE.'/access.php';
$initial = ADMIN_STATE.'/pending';
$temporary = !is_file($credentials);
$prefix = '<?php exit; // ';
if ($temporary) {
    if (!is_file($initial) || time()>strtotime(INVITE_END)) stopRequest(403,'Admin setup invitation expired.');
    $hash = file_get_contents(__DIR__.'/setup-public.pem');
} else {
    $record = (string)@file_get_contents($credentials);
    if (!str_starts_with($record,$prefix)) stopRequest(503,'Admin login unavailable.');
    $hash = trim(substr($record,strlen($prefix)));
    if (!password_get_info($hash)['algo']) stopRequest(503,'Invalid admin configuration.');
}
$fingerprint = hash('sha256', $hash);
$loggedIn = !$temporary && hash_equals($fingerprint, $_SESSION['login'] ?? '')
    && time() - ($_SESSION['seen'] ?? 0) < 1800 && time() - ($_SESSION['start'] ?? 0) < 28800;
$change = $temporary && hash_equals($fingerprint, $_SESSION['pending'] ?? '')
    && time() - ($_SESSION['issued'] ?? 0) < 600;
$error = '';
function authorize(string $hash, bool $first): never {
    session_regenerate_id(true);
    $_SESSION = $first
        ? ['pending'=>hash('sha256',$hash), 'issued'=>time()]
        : ['login'=>hash('sha256',$hash), 'seen'=>time(), 'start'=>time()];
    header('Location: index.php',true,303);
    exit;
}
if ($action === 'change') {
    if (!$change) restart();
    $new=field('password');
    if (strlen($new)<14 || strlen($new)>72 || str_contains($new,chr(0)) || trim($new)==='') {
        $error = 'Choose a password of at least 14 characters and up to 72 bytes.';
    } elseif ($new !== field('confirm')) {
        $error = 'The passwords don’t match. Please enter them again.';
    } else {
        $newHash = password_hash($new,PASSWORD_DEFAULT);
        // Exclusive creation keeps concurrent first sign-ins from replacing a saved password.
        $handle = @fopen($credentials,'x');
        if (!$handle) stopRequest(409,'Could not save the password. Refresh the page and check folder permissions.');
        chmod($credentials,0600);
        $content = $prefix.$newHash;
        $saved = fwrite($handle,$content)===strlen($content);
        fclose($handle);
        if (!$saved) { unlink($credentials); stopRequest(503, 'Check available disk space.'); }
        @unlink($initial);
        authorize($newHash,false);
    }
}
if ($action === 'login') {
    // Limit failed sign-ins even if a client starts a new session.
    $limitFile = ADMIN_STATE.'/attempts.php';
    $handleLimit = @fopen($limitFile, 'c+');
    if (!$handleLimit || !flock($handleLimit, LOCK_EX)) stopRequest(503, 'Check admin folder permissions.');
    chmod($limitFile,0600);
    $prefix = '<?php exit; // ';
    $recent = json_decode(substr(stream_get_contents($handleLimit),strlen($prefix)),true) ?: [];
    $recent = array_filter($recent, static fn($a)=>$a[0] > time()-600);
    $address = hash('sha256',$_SERVER['REMOTE_ADDR']);
    [$start,$count] = $recent[$address] ?? [time(),0];
    if ($count>=8) {
        header('Retry-After: '.max(1,600+$start-time()));
        stopRequest(429, 'Too many sign-in attempts. Wait ten minutes and try again.');
    }
    $saveAttempts = static function(array $recent) use ($handleLimit,$prefix) {
        rewind($handleLimit);
        ftruncate($handleLimit,0);
        fwrite($handleLimit,$prefix.json_encode(array_slice($recent,-2048,null,true)));
        fclose($handleLimit);
    };
    $password = field('password');
    $error = 'Check your login ID and password and try again.';
    $valid = $temporary
        ? strlen($password)<=128 && validInvitation($password,$hash)
        : strlen($password)<=72 && !str_contains($password,chr(0)) && password_verify($password,$hash);
    if ($valid && hash_equals(ADMIN_ID, strtolower(trim(field('username'))))) {
        unset($recent[$address]);
        $saveAttempts($recent);
        authorize($hash,$temporary);
    }
    $recent[$address]=[$start,$count+1];
    $saveAttempts($recent);
    usleep(650000);
}
if (in_array($action,['sheets-status','sheets-setup','sheets-stop'],true)) {
    if (!$loggedIn) stopRequest(401,'Sign in again to continue.');
    session_write_close();
    require __DIR__.'/sheets.php';
    sheetEndpoint(true,$action);
}
if (in_array($action,['list','export'],true)) {
    if (!$loggedIn) stopRequest(401,'Sign in again to continue.');
    $_SESSION['seen'] = time();
    session_write_close();
    try {
        require __DIR__.'/data.php';
    } catch (Throwable $e) {
        error_log('Algoritha admin data error '.get_class($e).' code '.$e->getCode());
        stopRequest(503,'Enquiries unavailable. Check the database configuration and SELECT permission.');
    }
    exit;
}
if ($loggedIn) $_SESSION['seen'] = time();
session_write_close();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= $csrf ?>">
<title><?= $loggedIn ? 'Enquiries' : 'Sign in' ?> | Algoritha Admin</title>
<link rel="stylesheet" href="admin.css?v=2.1.0">
</head>
<body>
<?php if ($loggedIn): ?>
<?php require __DIR__.'/panel.php'; ?>
<script defer src="admin.js?v=2.1.0"></script>
<script defer src="sheets.js?v=2.1.0"></script>
<?php else: ?>
<?php require __DIR__.'/signin.php'; ?>
<script src="signin.js?v=2.0.0" defer></script>
<?php endif ?>
</body></html>
