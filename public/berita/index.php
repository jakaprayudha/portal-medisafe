<?php
// Halaman publik: daftar berita (/berita/), satu tulisan (/berita/<slug>), dan potongan untuk beranda (/berita/terbaru).
declare(strict_types=1);
require __DIR__ . '/../cms/lib.php';

const PER_PAGE = 9;

function card(array $p, string $h = 'h2'): string
{
    $cover = $p['cover'] !== ''
        ? '<img class="news-cover" src="' . e($p['cover']) . '" alt="" loading="lazy">'
        : '<span class="news-cover empty"><img src="/icon.png" alt=""></span>';
    return '<a class="news-card" href="/berita/' . e($p['slug']) . '">' . $cover . '<div class="news-text">'
        . '<span class="news-meta"><b>' . e(CATEGORIES[$p['category']]) . '</b>, ' . tanggal($p['published_at']) . '</span>'
        . "<$h>" . e($p['title']) . "</$h><p>" . e(excerpt_of($p)) . '</p></div></a>';
}

function page(string $title, string $desc, string $content, string $image = '/logo.png', string $head = ''): never
{
    $tpl = (string) file_get_contents(__DIR__ . '/../cms/template/index.html');
    $tpl = preg_replace('~<meta[^>]*%%HEAD%%[^>]*>~', '%%HEAD%%', $tpl);
    header('Content-Type: text/html; charset=utf-8');
    // strtr mengganti sekali jalan, jadi teks "%%...%%" di dalam artikel tidak ikut diproses.
    echo strtr($tpl, [
        '%%TITLE%%' => e($title), '%%DESCRIPTION%%' => e($desc), '%%IMAGE%%' => e($image),
        '%%HEAD%%' => $head, '%%CONTENT%%' => $content,
    ]);
    exit;
}

$origin = (is_https() ? 'https://' : 'http://') . preg_replace('/[^a-zA-Z0-9.:-]/', '', $_SERVER['HTTP_HOST'] ?? '');
$canonical = fn(string $path) => '<link rel="canonical" href="' . e($origin . $path) . '"><meta property="og:url" content="' . e($origin . $path) . '">';
header('Cache-Control: no-cache');

if (isset($_GET['terbaru'])) {
    header('Content-Type: text/html; charset=utf-8');
    header('X-CMS: 1');
    foreach (query('SELECT * FROM posts WHERE ' . VISIBLE . ' ORDER BY published_at DESC, id DESC LIMIT 3', [now()]) as $p) echo card($p, 'h3');
    exit;
}

$slug = $_GET['slug'] ?? null;
if (is_string($slug)) {
    $p = query('SELECT * FROM posts WHERE slug = ?', [$slug])->fetch();
    $public = $p && $p['status'] === 'published' && $p['published_at'] <= now();
    if (!$p || (!$public && !current_user())) {
        http_response_code(404);
        page('Tulisan tidak ditemukan | Medisafe', 'Tulisan ini tidak ada atau sudah dihapus.',
            '<div class="post"><h1>Tulisan tidak ditemukan</h1><p class="news-empty">Tulisan ini tidak ada atau sudah dihapus.</p><a class="news-back" href="/berita/">Lihat semua berita dan artikel</a></div>',
            head: '<meta name="robots" content="noindex">');
    }
    $html = '';
    if (!$public) {
        header('Cache-Control: no-store');
        $html .= '<p class="post-draft">Pratinjau. Tulisan ini ' . ($p['status'] === 'draft' ? 'masih draf' : 'baru terbit ' . tanggal($p['published_at'], true)) . ' dan hanya terlihat oleh admin.</p>';
    }
    $html .= '<article class="post"><a class="news-back" href="/berita/">← Semua berita dan artikel</a><h1>' . e($p['title']) . '</h1>'
        . '<p class="news-meta"><b>' . e(CATEGORIES[$p['category']]) . '</b>, <time datetime="' . e(date('c', strtotime($p['published_at']))) . '">' . tanggal($p['published_at']) . '</time>'
        . ($p['author'] !== '' ? ', oleh ' . e($p['author']) : '') . '</p>'
        . ($p['cover'] !== '' ? '<img class="post-cover" src="' . e($p['cover']) . '" alt="' . e($p['cover_alt']) . '">' : '')
        . '<div class="post-body">' . $p['body'] . '</div></article>';
    $more = query('SELECT * FROM posts WHERE ' . VISIBLE . ' AND id <> ? ORDER BY published_at DESC, id DESC LIMIT 3', [now(), $p['id']])->fetchAll();
    if ($more) $html .= '<aside class="post-more"><h2>Baca juga</h2><div class="news-grid">' . implode('', array_map(fn($m) => card($m, 'h3'), $more)) . '</div></aside>';

    $image = $origin . ($p['cover'] ?: '/logo.png');
    $ld = ['@context' => 'https://schema.org', '@type' => $p['category'] === 'berita' ? 'NewsArticle' : 'Article',
        'headline' => $p['title'], 'description' => excerpt_of($p), 'image' => $image,
        'datePublished' => date('c', strtotime($p['published_at'])), 'dateModified' => date('c', strtotime($p['updated_at'])),
        'author' => $p['author'] !== '' ? ['@type' => 'Person', 'name' => $p['author']] : ['@type' => 'Organization', 'name' => 'Medisafe'],
        'publisher' => ['@type' => 'Organization', 'name' => 'Medisafe']];
    page($p['title'] . ' | Medisafe', excerpt_of($p), $html, $image,
        ($public ? $canonical("/berita/{$p['slug']}") : '<meta name="robots" content="noindex">') . '<meta property="og:type" content="article">'
        . '<script type="application/ld+json">' . json_encode($ld, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>');
}

$cat = $_GET['kategori'] ?? '';
$cat = is_string($cat) && isset(CATEGORIES[$cat]) ? $cat : '';
$where = VISIBLE . ($cat ? ' AND category = ?' : '');
$args = $cat ? [now(), $cat] : [now()];
$pages = max(1, (int) ceil(query("SELECT COUNT(*) FROM posts WHERE $where", $args)->fetchColumn() / PER_PAGE));
$n = min($pages, max(1, (int) ($_GET['hal'] ?? 1)));
$posts = query("SELECT * FROM posts WHERE $where ORDER BY published_at DESC, id DESC LIMIT " . PER_PAGE . ' OFFSET ' . ($n - 1) * PER_PAGE, $args)->fetchAll();
$url = fn(string $c, int $i = 1) => '/berita/' . (($q = http_build_query(array_filter(['kategori' => $c, 'hal' => $i > 1 ? $i : null]))) ? "?$q" : '');

$html = '<header class="news-head"><h1>Berita &amp; artikel</h1><p>Kabar terbaru Medisafe dan panduan seputar pengelolaan klinik.</p></header><nav class="news-tabs" aria-label="Kategori">';
foreach (['' => 'Semua'] + CATEGORIES as $k => $label) $html .= '<a href="' . e($url($k)) . '"' . ($k === $cat ? ' aria-current="page"' : '') . '>' . e($label) . '</a>';
$html .= '</nav>';
$html .= $posts ? '<div class="news-grid">' . implode('', array_map('card', $posts)) . '</div>' : '<p class="news-empty">Belum ada tulisan di sini.</p>';
if ($pages > 1) {
    $html .= '<nav class="news-pages" aria-label="Halaman"><span>' . ($n > 1 ? '<a href="' . e($url($cat, $n - 1)) . '">← Lebih baru</a>' : '') . "</span><span>Halaman $n dari $pages</span><span>"
        . ($n < $pages ? '<a href="' . e($url($cat, $n + 1)) . '">Lebih lama →</a>' : '') . '</span></nav>';
}
page('Berita & Artikel | Medisafe', 'Kabar terbaru Medisafe dan panduan seputar pengelolaan klinik.', $html, "$origin/logo.png", $canonical($url($cat, $n)));
