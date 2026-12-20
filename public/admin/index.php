<?php
// Panel admin CMS berita.
declare(strict_types=1);
require __DIR__ . '/../cms/lib.php';

header('Cache-Control: no-store');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'none'; script-src 'self'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data: blob:; connect-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");

function view(string $title, string $html, ?array $user): never
{
    $v = fn(string $f) => "/admin/$f?v=" . filemtime(__DIR__ . "/$f");
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">'
        . '<title>' . e($title) . ' | Admin Medisafe</title><link rel="icon" href="/icon.png">'
        . '<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">'
        . '<link rel="stylesheet" href="/admin/vendor/quill.snow.css"><link rel="stylesheet" href="' . $v('admin.css') . '"></head><body>';
    if ($user) {
        echo '<header class="top"><a href="/admin/" class="logo"><img src="/logo.png" alt="Medisafe" height="36"></a><nav><a href="/admin/">Tulisan</a><a href="/admin/?a=akun">Akun</a><a href="/berita/" target="_blank">Lihat situs</a></nav>'
            . '<form method="post" action="/admin/?a=logout"><input type="hidden" name="csrf" value="' . csrf() . '"><span>' . e($user['name']) . '</span><button class="link">Keluar</button></form></header>';
    }
    echo '<main class="' . ($user ? 'wrap' : 'login') . '">' . $html . '</main><script src="/admin/vendor/quill.js"></script><script src="' . $v('admin.js') . '"></script></body></html>';
    exit;
}

function json(array $d, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function go(string $url): never
{
    header("Location: $url", true, 303);
    exit;
}

function flash(?string $msg = null): string
{
    if ($msg !== null) { $_SESSION['flash'] = $msg; return ''; }
    $m = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $m === '' ? '' : '<p class="note ok" role="status">' . e($m) . '</p>';
}

function field(string $k, int $max): string
{
    $v = $_POST[$k] ?? '';
    return is_string($v) && mb_check_encoding($v, 'UTF-8') ? mb_substr(trim($v), 0, $max) : '';
}

$a = is_string($_GET['a'] ?? '') ? ($_GET['a'] ?? '') : '';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$ajax = in_array($a, ['save', 'upload', 'token'], true);
$user = current_user();

// ---------- Login ----------
if (!$user) {
    if ($ajax) json(['error' => 'Sesi Anda habis. Buka /admin di tab baru, login, lalu simpan lagi di sini. Tulisan Anda masih aman di halaman ini.'], 401);
    start_session();
    $err = '';
    if ($post && $a === 'login') {
        $r = csrf_ok() ? try_login(field('username', 40), is_string($_POST['password'] ?? null) ? $_POST['password'] : '') : 'Halaman sudah kedaluwarsa. Silakan coba lagi.';
        if (is_array($r)) { login_as($r); go('/admin/'); }
        $err = '<p class="note bad" role="alert">' . e($r) . '</p>';
    } elseif ($post || $a !== '') go('/admin/');
    $empty = !query('SELECT 1 FROM users LIMIT 1')->fetch();
    view('Masuk', '<form method="post" action="/admin/?a=login" class="panel"><img src="/logo.png" alt="Medisafe" height="48"><h1>Masuk ke admin berita</h1>' . $err
        . ($empty ? '<p class="note bad">Belum ada akun admin. Buat lewat terminal server, lihat README.</p>' : '')
        . '<input type="hidden" name="csrf" value="' . csrf() . '"><label>Username<input name="username" autocomplete="username" autocapitalize="none" required autofocus value="' . e(field('username', 40)) . '"></label>'
        . '<label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label><button class="btn">Masuk</button></form>', null);
}

if ($a === 'token') json(['csrf' => csrf()]);
if ($post && !$_POST && !$_FILES && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) json(['error' => 'File terlalu besar untuk server ini.'], 413);
if ($post && !csrf_ok()) $ajax ? json(['error' => 'Halaman sudah kedaluwarsa. Coba simpan sekali lagi.'], 403) : go('/admin/');

// ---------- Aksi ----------
if ($post) switch ($a) {
    case 'logout':
        $_SESSION = [];
        session_destroy();
        setcookie('medisafe_admin', '', ['expires' => 1, 'path' => '/']);
        go('/admin/');

    case 'upload':
        try {
            json(['url' => save_image($_FILES['image'] ?? [])]);
        } catch (InvalidArgumentException $x) {
            json(['error' => $x->getMessage()], 422);
        }

    case 'save':
        $id = (int) ($_POST['id'] ?? 0);
        $old = $id ? query('SELECT * FROM posts WHERE id = ?', [$id])->fetch() : null;
        if ($id && !$old) json(['error' => 'Tulisan ini sudah dihapus.'], 404);
        $title = field('title', 200);
        $body = clean_html(field('body', 500000));
        $status = field('status', 20) === 'published' ? 'published' : 'draft';
        $date = DateTime::createFromFormat('Y-m-d\TH:i', field('published_at', 16));
        $cover = field('cover', 200);
        if ($title === '') json(['error' => 'Judul belum diisi.'], 422);
        if ($status === 'published' && trim(strip_tags($body, '<img>')) === '') json(['error' => 'Isi tulisan masih kosong. Simpan sebagai draf atau lengkapi dulu.'], 422);
        $slug = field('slug', 80);
        $row = [
            'slug' => $old && $slug === $old['slug'] ? $slug : unique_slug($slug ?: $title, $id),
            'title' => $title,
            'category' => isset(CATEGORIES[field('category', 20)]) ? field('category', 20) : 'artikel',
            'excerpt' => field('excerpt', 300),
            'body' => $body,
            'cover' => is_image_url($cover) ? $cover : '',
            'cover_alt' => field('cover_alt', 200),
            'author' => field('author', 100),
            'status' => $status,
            'published_at' => $date ? $date->format('Y-m-d H:i') : now(),
            'updated_at' => now(),
        ];
        if ($id) {
            query('UPDATE posts SET ' . implode(', ', array_map(fn($k) => "$k = :$k", array_keys($row))) . ' WHERE id = :id', $row + ['id' => $id]);
        } else {
            query('INSERT INTO posts (' . implode(', ', array_keys($row)) . ') VALUES (:' . implode(', :', array_keys($row)) . ')', $row);
            $id = (int) db()->lastInsertId();
        }
        flash($status === 'draft' ? 'Draf tersimpan.' : ($row['published_at'] > now() ? 'Tersimpan. Terbit otomatis ' . tanggal($row['published_at'], true) . '.' : 'Tulisan sudah terbit di situs.'));
        json(['url' => "/admin/?a=edit&id=$id"]);

    case 'delete':
        query('DELETE FROM posts WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        flash('Tulisan dihapus.');
        go('/admin/');

    case 'akun':
        $new = is_string($_POST['new'] ?? null) ? $_POST['new'] : '';
        $err = match (true) {
            !password_verify(is_string($_POST['old'] ?? null) ? $_POST['old'] : '', $user['password']) => 'Kata sandi lama salah.',
            mb_strlen($new) < 10 => 'Kata sandi baru minimal 10 karakter.',
            $new !== ($_POST['again'] ?? '') => 'Ulangi kata sandi baru dengan sama persis.',
            default => '',
        };
        if ($err === '') {
            query('UPDATE users SET password = ? WHERE id = ?', [password_hash($new, PASSWORD_BCRYPT, ['cost' => 12]), $user['id']]);
            login_as(query('SELECT * FROM users WHERE id = ?', [$user['id']])->fetch());
            flash('Kata sandi diganti. Perangkat lain otomatis keluar.');
            go('/admin/?a=akun');
        }
        break;

    default:
        go('/admin/');
}

// ---------- Halaman ----------
if ($a === 'akun') {
    view('Akun', '<div class="narrow">' . flash() . (!empty($err) ? '<p class="note bad" role="alert">' . e($err) . '</p>' : '') . '<h1>Ganti kata sandi</h1><form method="post" action="/admin/?a=akun" class="panel">'
        . '<input type="hidden" name="csrf" value="' . csrf() . '"><input type="hidden" name="username" autocomplete="username" value="' . e($user['username']) . '">'
        . '<label>Kata sandi lama<input type="password" name="old" autocomplete="current-password" required></label>'
        . '<label>Kata sandi baru<input type="password" name="new" autocomplete="new-password" minlength="10" required></label><p class="hint">Minimal 10 karakter.</p>'
        . '<label>Ulangi kata sandi baru<input type="password" name="again" autocomplete="new-password" required></label><button class="btn">Ganti kata sandi</button></form></div>', $user);
}

if ($a === 'edit') {
    $id = (int) ($_GET['id'] ?? 0);
    $p = $id ? query('SELECT * FROM posts WHERE id = ?', [$id])->fetch() : [
        'id' => 0, 'slug' => '', 'title' => '', 'category' => 'artikel', 'excerpt' => '', 'body' => '', 'cover' => '',
        'cover_alt' => '', 'author' => $user['name'], 'status' => 'draft', 'published_at' => now(),
    ];
    if (!$p) { flash('Tulisan tidak ditemukan.'); go('/admin/'); }
    $pub = $p['status'] === 'published';
    $opts = '';
    foreach (CATEGORIES as $k => $l) $opts .= '<option value="' . $k . '"' . ($k === $p['category'] ? ' selected' : '') . '>' . $l . '</option>';
    view($id ? 'Edit tulisan' : 'Tulisan baru', flash() . '<form id="editor" class="edit" method="post" data-id="' . $p['id'] . '">'
        . '<div class="col"><label class="big">Judul<input name="title" maxlength="200" required value="' . e($p['title']) . '"></label>'
        . '<div class="lbl" id="isi">Isi tulisan</div><div class="quill"><div id="body">' . $p['body'] . '</div></div></div>'
        . '<aside class="col">'
        . '<section class="panel"><p class="state">' . badge($p) . '</p><label>Tanggal terbit<input type="datetime-local" name="published_at" value="' . e(str_replace(' ', 'T', $p['published_at'])) . '"></label><p class="hint">Isi tanggal yang akan datang untuk menjadwalkan.</p>'
        . '<p class="note bad" id="err" role="alert" hidden></p>'
        . '<button class="btn" name="status" value="published">' . ($pub ? 'Simpan perubahan' : 'Terbitkan') . '</button>'
        . '<button class="btn alt" name="status" value="draft">' . ($pub ? 'Tarik jadi draf' : 'Simpan draf') . '</button>'
        . ($id ? '<a class="link" href="/berita/' . e($p['slug']) . '" target="_blank">' . ($pub ? 'Lihat tulisan' : 'Lihat pratinjau') . '</a>' : '') . '</section>'
        . '<section class="panel"><label>Kategori<select name="category">' . $opts . '</select></label>'
        . '<label>Penulis<input name="author" maxlength="100" value="' . e($p['author']) . '"></label></section>'
        . '<section class="panel"><div class="lbl">Gambar sampul</div><img id="cover-img" alt="" ' . ($p['cover'] ? 'src="' . e($p['cover']) . '"' : 'hidden') . '><input type="hidden" name="cover" value="' . e($p['cover']) . '">'
        . '<label class="btn alt file">Pilih gambar<input type="file" id="cover-file" accept="image/jpeg,image/png,image/webp"></label><button type="button" class="link" id="cover-del"' . ($p['cover'] ? '' : ' hidden') . '>Hapus sampul</button>'
        . '<p class="hint">JPG, PNG, atau WebP, maksimal 8 MB. Paling pas ukuran 1600 × 900.</p><label>Keterangan gambar<input name="cover_alt" maxlength="200" value="' . e($p['cover_alt']) . '"></label></section>'
        . '<section class="panel"><label>Ringkasan<textarea name="excerpt" rows="4" maxlength="300">' . e($p['excerpt']) . '</textarea></label><p class="hint">Tampil di daftar berita dan hasil Google. Jika kosong, diambil dari awal tulisan.</p>'
        . '<label>Alamat halaman<input name="slug" maxlength="80" value="' . e($p['slug']) . '"></label><p class="hint">Menjadi /berita/nama-alamat. Jika kosong, dibuat dari judul. Mengubahnya membuat link lama tidak berfungsi.</p></section>'
        . '</aside></form>'
        . ($id ? '<form method="post" action="/admin/?a=delete" class="del" data-confirm="Hapus tulisan ini secara permanen?"><input type="hidden" name="csrf" value="' . csrf() . '"><input type="hidden" name="id" value="' . $id . '"><button class="link danger">Hapus tulisan</button></form>' : ''), $user);
}

function badge(array $p): string
{
    [$c, $t] = $p['status'] === 'draft' ? ['draft', 'Draf'] : ($p['published_at'] > now() ? ['soon', 'Terjadwal'] : ['live', 'Terbit']);
    return "<span class=\"badge $c\">$t</span>";
}

$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$n = max(1, (int) ($_GET['hal'] ?? 1));
$like = '%' . addcslashes($q, '%_\\') . '%';
$rows = query("SELECT * FROM posts WHERE title LIKE ? ESCAPE '\\' ORDER BY published_at DESC, id DESC LIMIT 21 OFFSET " . ($n - 1) * 20, [$like])->fetchAll();
$more = count($rows) > 20;
$html = flash() . '<div class="bar"><h1>Tulisan</h1><form><input type="search" name="q" aria-label="Cari judul" placeholder="Cari judul" value="' . e($q) . '"></form><a class="btn" href="/admin/?a=edit">Tulis baru</a></div>';
if (!$rows) {
    $html .= '<p class="empty">' . ($q !== '' ? 'Tidak ada judul yang cocok dengan “' . e($q) . '”.' : 'Belum ada tulisan. Klik “Tulis baru” untuk membuat yang pertama.') . '</p>';
} else {
    $html .= '<div class="scroll"><table><thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal terbit</th></tr></thead><tbody>';
    foreach (array_slice($rows, 0, 20) as $p) {
        $html .= '<tr><td><a href="/admin/?a=edit&amp;id=' . $p['id'] . '">' . e($p['title']) . '</a></td><td>' . CATEGORIES[$p['category']] . '</td><td>' . badge($p) . '</td><td>' . tanggal($p['published_at'], true) . '</td></tr>';
    }
    $html .= '</tbody></table></div>';
}
$link = fn(int $i, string $t) => '<a class="link" href="/admin/?' . e(http_build_query(['q' => $q, 'hal' => $i])) . '">' . $t . '</a>';
if ($n > 1 || $more) $html .= '<p class="pager">' . ($n > 1 ? $link($n - 1, '← Lebih baru') : '') . ($more ? $link($n + 1, 'Lebih lama →') : '') . '</p>';
view('Tulisan', $html, $user);
