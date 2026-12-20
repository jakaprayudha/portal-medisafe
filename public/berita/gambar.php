<?php
declare(strict_types=1);
require __DIR__ . '/../cms/lib.php';

$f = is_string($_GET['f'] ?? null) ? $_GET['f'] : '';
$path = data_dir() . "/uploads/$f";
if (!is_image_url(IMAGE_PATH . $f) || !is_file($path)) { http_response_code(404); exit; }
header('Content-Type: image/webp');
header('Content-Length: ' . filesize($path));
header('Cache-Control: public, max-age=31536000, immutable');
header('X-Content-Type-Options: nosniff');
readfile($path);
