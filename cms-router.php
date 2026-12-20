<?php
// Router untuk server lokal (npm run cms). Meniru aturan di public/.htaccess.
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$root = $_SERVER['DOCUMENT_ROOT'];
$run = function (string $file, array $get = []) use ($root) { $_GET = $get + $_GET; require "$root/$file"; return true; };

if (preg_match('~^/cms(/|$)~', $path)) { http_response_code(404); echo '404'; return true; }
if (preg_match('~^/berita/gambar/([a-f0-9]+\.webp)$~', $path, $m)) return $run('berita/gambar.php', ['f' => $m[1]]);
if ($path === '/berita/terbaru') return $run('berita/index.php', ['terbaru' => '1']);
if (preg_match('~^/berita/([a-z0-9-]+)/?$~', $path, $m)) return $run('berita/index.php', ['slug' => $m[1]]);
return false;
