<?php
// Gateway de archivos de public/upload/: exige sesión iniciada.
session_start();
if (empty($_SESSION['rol'])) {
    http_response_code(403);
    exit('403');
}

$base = realpath(__DIR__ . '/public/upload');
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$pos = strpos($path, '/public/upload/');
$rel = $pos === false ? '' : substr($path, $pos + strlen('/public/upload/'));

$file = (strpos($rel, "\0") === false && $rel !== '') ? realpath($base . DIRECTORY_SEPARATOR . $rel) : false;
if ($file === false || strpos($file, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($file)) {
    http_response_code(404);
    exit('404');
}
if (preg_match('/\.(php\d?|phtml|phar|pl|py|cgi|sh)$/i', $file)) {
    http_response_code(403);
    exit('403');
}

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($file) ?: 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($file));
header('X-Content-Type-Options: nosniff');
readfile($file);
