<?php
// Inti CMS Medisafe: database, sesi, keamanan, dan gambar. Tidak boleh dibuka langsung (lihat .htaccess).
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

const CATEGORIES = ['artikel' => 'Artikel', 'berita' => 'Berita'];
const IMAGE_PATH = '/berita/gambar/';
const MAX_UPLOAD = 8 * 1024 * 1024;

/**
 * Folder data berada di LUAR folder website, supaya tidak terhapus saat deploy
 * (rsync --delete) dan tidak bisa diunduh. Bisa diganti lewat env MEDISAFE_CMS_DATA.
 */
function data_dir(): string
{
    static $dir = null;
    if ($dir !== null) return $dir;
    $web = dirname(__DIR__);
    $pos = strpos($web . '/', '/public_html/');
    $dir = getenv('MEDISAFE_CMS_DATA')
        ?: ($pos !== false ? substr($web, 0, $pos) . '/medisafe-cms-data' : dirname($web) . '/cms-data');
    foreach ([$dir, "$dir/uploads", "$dir/sessions"] as $d) {
        if (!is_dir($d) && !mkdir($d, 0700, true) && !is_dir($d)) {
            throw new RuntimeException("Folder data CMS tidak bisa dibuat: $d");
        }
    }
    return $dir;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO('sqlite:' . data_dir() . '/cms.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA busy_timeout = 5000');
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY, username TEXT NOT NULL UNIQUE COLLATE NOCASE,
        name TEXT NOT NULL, password TEXT NOT NULL);
      CREATE TABLE IF NOT EXISTS posts (
        id INTEGER PRIMARY KEY, slug TEXT NOT NULL UNIQUE, title TEXT NOT NULL,
        category TEXT NOT NULL, excerpt TEXT NOT NULL DEFAULT '', body TEXT NOT NULL DEFAULT '',
        cover TEXT NOT NULL DEFAULT '', cover_alt TEXT NOT NULL DEFAULT '', author TEXT NOT NULL DEFAULT '',
        status TEXT NOT NULL DEFAULT 'draft', published_at TEXT NOT NULL, updated_at TEXT NOT NULL);
      CREATE INDEX IF NOT EXISTS posts_public ON posts (status, published_at);
      CREATE TABLE IF NOT EXISTS login_fails (who TEXT NOT NULL, at INTEGER NOT NULL);");
    return $pdo;
}

function query(string $sql, array $args = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($args);
    return $st;
}

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function now(): string
{
    return date('Y-m-d H:i');
}

function tanggal(string $dt, bool $time = false): string
{
    $bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($dt);
    return date('j ', $t) . $bulan[(int) date('n', $t) - 1] . date(' Y', $t) . ($time ? date(', H.i', $t) : '');
}

// ---------- Sesi & keamanan ----------

function is_https(): bool
{
    return ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.gc_maxlifetime', '28800');
    ini_set('session.gc_probability', '1');
    session_save_path(data_dir() . '/sessions');
    session_name('medisafe_admin');
    session_set_cookie_params(['path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => is_https()]);
    session_start();
}

/** Pengguna yang sedang login, atau null. Sesi gugur bila kata sandi diganti. */
function current_user(): ?array
{
    if (empty($_COOKIE['medisafe_admin'])) return null;
    start_session();
    if (empty($_SESSION['uid'])) return null;
    $u = query('SELECT * FROM users WHERE id = ?', [$_SESSION['uid']])->fetch();
    return $u && hash_equals($_SESSION['pw'] ?? '', hash('sha256', $u['password'])) ? $u : null;
}

function login_as(array $u): void
{
    session_regenerate_id(true);
    $_SESSION = ['uid' => $u['id'], 'pw' => hash('sha256', $u['password']), 'csrf' => bin2hex(random_bytes(32))];
}

/** Maksimal 5 kali gagal per username + IP dalam 15 menit. */
function try_login(string $username, string $password): array|string
{
    $who = mb_strtolower($username) . '|' . ($_SERVER['REMOTE_ADDR'] ?? '');
    query('DELETE FROM login_fails WHERE at < ?', [time() - 900]);
    if ((int) query('SELECT COUNT(*) FROM login_fails WHERE who = ?', [$who])->fetchColumn() >= 5) {
        return 'Terlalu banyak percobaan. Coba lagi dalam 15 menit.';
    }
    $u = query('SELECT * FROM users WHERE username = ?', [$username])->fetch();
    // Hash tiruan, supaya waktu respons tidak membocorkan username mana yang ada.
    $hash = $u['password'] ?? '$2y$12$bWAZcGGUoAWE27ikb84RNeAnIOJE40mmlCbmoqbZgW/NtkWiQg3uK';
    if (password_verify($password, $hash) && $u) {
        query('DELETE FROM login_fails WHERE who = ?', [$who]);
        return $u;
    }
    query('INSERT INTO login_fails VALUES (?, ?)', [$who, time()]);
    return 'Username atau kata sandi salah.';
}

function csrf(): string
{
    start_session();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_ok(): bool
{
    $t = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF'] ?? '';
    return is_string($t) && hash_equals(csrf(), $t);
}

// ---------- Artikel ----------

const VISIBLE = "status = 'published' AND published_at <= ?";

function slugify(string $s): string
{
    $s = strtr(mb_strtolower($s), ['&' => ' dan ']);
    $s = trim((string) preg_replace('/[^a-z0-9]+/', '-', $s), '-');
    return rtrim(substr($s, 0, 80), '-') ?: 'artikel';
}

function unique_slug(string $s, int $id): string
{
    $base = slugify($s);
    if (in_array($base, ['gambar', 'index', 'sitemap', 'terbaru'], true)) $base .= '-1';
    $slug = $base;
    for ($n = 2; query('SELECT 1 FROM posts WHERE slug = ? AND id <> ?', [$slug, $id])->fetch(); $n++) $slug = "$base-$n";
    return $slug;
}

function excerpt_of(array $p): string
{
    if ($p['excerpt'] !== '') return $p['excerpt'];
    $text = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $p['body'])), ENT_QUOTES, 'UTF-8')));
    return mb_strlen($text) > 160 ? rtrim(mb_substr($text, 0, 157)) . '…' : $text;
}

/** Hanya tag dan atribut di daftar ini yang disimpan; sisanya (script, style, onclick, dll.) dibuang. */
function clean_html(string $html): string
{
    $allowed = ['p', 'br', 'strong', 'em', 'u', 's', 'a', 'h2', 'h3', 'ul', 'ol', 'li', 'blockquote', 'img'];
    $drop = ['script', 'style', 'iframe', 'object', 'embed', 'template', 'noscript', 'svg', 'math', 'form', 'textarea', 'select', 'title'];
    $doc = new DOMDocument();
    $old = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"><body>' . str_replace(['&nbsp;', "\u{00A0}"], ' ', $html) . '</body>');
    libxml_clear_errors();
    libxml_use_internal_errors($old);
    $body = $doc->getElementsByTagName('body')->item(0);
    if (!$body) return '';

    $walk = function (DOMNode $parent) use (&$walk, $allowed, $drop, $doc): void {
        foreach (iterator_to_array($parent->childNodes) as $n) {
            if ($n instanceof DOMText && !$n instanceof DOMCdataSection) continue;
            $tag = strtolower($n->nodeName);
            if (!$n instanceof DOMElement || in_array($tag, $drop, true)) {
                $parent->removeChild($n);
                continue;
            }
            $walk($n);
            if (!in_array($tag, $allowed, true)) {
                while ($n->firstChild) $parent->insertBefore($n->firstChild, $n);
                $parent->removeChild($n);
                continue;
            }
            $href = trim($n->getAttribute('href'));
            $src = $n->getAttribute('src');
            $alt = $n->getAttribute('alt');
            foreach (iterator_to_array($n->attributes) as $a) $n->removeAttributeNode($a);
            if ($tag === 'a' && preg_match('~^(https?://|mailto:|tel:|/(?!/)|#)~i', $href)) {
                $n->setAttribute('href', $href);
                if (preg_match('~^https?:~i', $href)) {
                    $n->setAttribute('target', '_blank');
                    $n->setAttribute('rel', 'noopener');
                }
            }
            if ($tag === 'img') {
                if (!is_image_url($src)) {
                    $parent->removeChild($n);
                    continue;
                }
                $n->setAttribute('src', $src);
                $n->setAttribute('alt', $alt);
                $n->setAttribute('loading', 'lazy');
            }
        }
    };
    $walk($body);
    $out = '';
    foreach ($body->childNodes as $c) $out .= $doc->saveHTML($c);
    return trim((string) preg_replace('~<p>(\s|<br>)*</p>~', '', $out));
}

// ---------- Gambar ----------

function is_image_url(string $u): bool
{
    return (bool) preg_match('~^' . IMAGE_PATH . '[a-f0-9]{24}\.webp$~', $u);
}

/** Gambar selalu dibuat ulang sebagai WebP (maks. 1600px), jadi file selain gambar tidak pernah tersimpan. */
function save_image(array $f): string
{
    if (in_array($f['error'] ?? UPLOAD_ERR_NO_FILE, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || ($f['size'] ?? 0) > MAX_UPLOAD) {
        throw new InvalidArgumentException('Gambar terlalu besar. Maksimal 8 MB.');
    }
    if (($f['error'] ?? 4) !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
        throw new InvalidArgumentException('Gambar gagal diunggah. Coba lagi.');
    }
    $info = @getimagesize($f['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
        throw new InvalidArgumentException('File harus berupa gambar JPG, PNG, atau WebP.');
    }
    if ($info[0] * $info[1] > 40_000_000) {
        throw new InvalidArgumentException('Dimensi gambar terlalu besar. Maksimal 40 megapiksel.');
    }
    ini_set('memory_limit', '512M');
    $img = @imagecreatefromstring((string) file_get_contents($f['tmp_name']));
    if (!$img) throw new InvalidArgumentException('Gambar rusak atau tidak bisa dibaca.');
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $turn = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($f['tmp_name'])['Orientation'] ?? 1] ?? 0;
        if ($turn) $img = imagerotate($img, $turn, 0);
    }
    imagepalettetotruecolor($img);
    $scale = min(1, 1600 / max(imagesx($img), imagesy($img)));
    if ($scale < 1) $img = imagescale($img, max(1, (int) round(imagesx($img) * $scale)), max(1, (int) round(imagesy($img) * $scale)));
    imagealphablending($img, false);
    imagesavealpha($img, true);
    $name = bin2hex(random_bytes(12)) . '.webp';
    if (!imagewebp($img, data_dir() . "/uploads/$name", 82)) throw new RuntimeException('Gambar gagal disimpan.');
    return IMAGE_PATH . $name;
}
