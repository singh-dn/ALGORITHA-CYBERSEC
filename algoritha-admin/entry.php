<?php
declare(strict_types=1);

// The website's existing front controller delegates this prefix only.
$prefix = '/algoritha-admin/';
$resource = substr(explode('?', $_SERVER['REQUEST_URI'], 2)[0], strlen($prefix));
$assets = [
    'algoritha.png'=>['image/png',dirname(__DIR__).'/public/assets/algoritha.png'],
    'manrope-latin.woff2'=>['font/woff2',dirname(__DIR__).'/public/assets/manrope-latin.woff2'],
    'admin.css'=>['text/css',__DIR__.'/admin.css'],
    'signin.js'=>['application/javascript',__DIR__.'/signin.js'],
    'sheets.js'=>['application/javascript',__DIR__.'/sheets.js'],
    'admin.js'=>['application/javascript',__DIR__.'/admin.js'],
];
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow, noarchive');
if (isset($assets[$resource])) {
    [$mime,$asset] = $assets[$resource];
    header('Content-Type: '.$mime);
    header('Cache-Control: public, max-age=3600');
    readfile($asset);
    exit;
}
if (!in_array($resource,['','index.php','sheets-sync'],true)) {
    http_response_code(404);
    exit;
}
if (!in_array($_SERVER['REQUEST_METHOD'],['GET','POST','HEAD'],true)) {
    http_response_code(405);
    header('Allow: GET, POST, HEAD');
    exit;
}

// Store account state outside the public directory and the Git checkout.
$root = dirname(rtrim($_SERVER['DOCUMENT_ROOT'],'/'));
define('ADMIN_STATE', $root.'/algoritha-deploy/enquiries-admin');
if (!is_dir(ADMIN_STATE) && @mkdir(ADMIN_STATE,0700,true)) {
    file_put_contents(ADMIN_STATE.'/pending','1',LOCK_EX);
}
if (!is_dir(ADMIN_STATE) || !is_writable(ADMIN_STATE)) {
    http_response_code(503);
    exit('Private admin storage is unavailable.');
}
require __DIR__.'/index.php';
