<?php
// === Database settings (default XAMPP) ===
const DB_HOST = 'localhost';
const DB_NAME = 'pokemon_db';
const DB_USER = 'root';
const DB_PASS = '';

session_start();

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $ex) {
    die('Database error: import database.sql in phpMyAdmin first. (' . htmlspecialchars($ex->getMessage()) . ')');
}

const TYPES = ['Normal','Fire','Water','Grass','Electric','Ice','Fighting','Poison','Ground','Flying','Psychic','Bug','Rock','Ghost','Dragon','Dark','Steel','Fairy'];

// Pokeball placeholder when an image fails to load
const FALLBACK_IMG = "data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='46' fill='%23fff' stroke='%231B2A49' stroke-width='6'/><path d='M4 50a46 46 0 0 1 92 0z' fill='%23D62F2F' stroke='%231B2A49' stroke-width='6'/><circle cx='50' cy='50' r='12' fill='%23fff' stroke='%231B2A49' stroke-width='6'/></svg>";

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function flash($msg, $kind = 'success') { $_SESSION['flash'] = [$msg, $kind]; }

// === Auth: users table + default admin ===
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
)");
if (!$pdo->query('SELECT id FROM users LIMIT 1')->fetch()) {
    // DEFAULT LOGIN: admin / admin123  (palitan bago i-present sa totoong gamit)
    $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)')
        ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT)]);
}

function is_admin() { return !empty($_SESSION['user']); }
function require_admin() {
    if (!is_admin()) { flash('Mag-login muna bilang admin.', 'warning'); header('Location: login.php'); exit; }
}
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        die('Invalid request token. Bumalik sa nakaraang page at subukan ulit.');
    }
}

// === File upload ===
const LOCAL_IMG_RE = '#^uploads/[a-f0-9]{24}\.(jpg|png|webp|gif)$#';

// Returns saved path (e.g. "uploads/abc.png"), or null (no file / error set in $error)
function save_upload(array $f, &$error) {
    if ($f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) { $error = 'Hindi na-upload. Max 2 MB lang ang image.'; return null; }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
    if (!$ext || !@getimagesize($f['tmp_name'])) { $error = 'JPG, PNG, WEBP, o GIF lang ang pwede.'; return null; }
    if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0755, true);
    $path = 'uploads/' . bin2hex(random_bytes(12)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/' . $path)) { $error = 'Hindi ma-save ang file. I-check ang uploads folder.'; return null; }
    return $path;
}
function delete_local_image($path) {
    if ($path && preg_match(LOCAL_IMG_RE, $path) && is_file(__DIR__ . '/' . $path)) unlink(__DIR__ . '/' . $path);
}

// === Shared UI helpers ===
// Flash message (in-flow, sa ilalim ng banner). Isang beses lang lumalabas.
function show_flash() {
    if (empty($_SESSION['flash'])) return;
    [$m, $k] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    echo '<div class="container mt-3"><div class="alert alert-' . e($k) . ' alert-dismissible fade show mb-0" role="alert">'
       . e($m) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>';
}
function page_hero($heading, $sub = '') {
    echo '<section class="hero hero-sm"><div class="container position-relative"><h1 class="h2 fw-semibold mb-1">' . e($heading) . '</h1>'
       . ($sub !== '' ? '<p class="mb-0 opacity-75">' . e($sub) . '</p>' : '') . '</div></section>';
    show_flash();
}
// True kung default password (admin123) pa rin ang gamit ng user
function default_pw_in_use(PDO $pdo, $username) {
    $s = $pdo->prepare('SELECT password FROM users WHERE username = ?');
    $s->execute([$username]);
    $h = $s->fetchColumn();
    return $h && password_verify('admin123', $h);
}

// === Pagination (Bootstrap) — pinapanatili ang search/filter sa URL ===
function page_url($n) { $q = $_GET; $q['page'] = $n; return '?' . http_build_query($q); }
function pager($total, $per, $page) {
    $pages = (int)ceil($total / $per);
    if ($pages < 2) return;
    $nums = array_unique(array_filter([1, $pages, $page - 2, $page - 1, $page, $page + 1, $page + 2], fn($n) => $n >= 1 && $n <= $pages));
    sort($nums);
    echo '<nav aria-label="Pages"><ul class="pagination justify-content-center flex-wrap mb-0">';
    echo '<li class="page-item' . ($page <= 1 ? ' disabled' : '') . '"><a class="page-link" href="' . e(page_url($page - 1)) . '">&laquo; Prev</a></li>';
    $prev = 0;
    foreach ($nums as $n) {
        if ($n - $prev > 1) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
        echo '<li class="page-item' . ($n == $page ? ' active' : '') . '"><a class="page-link" href="' . e(page_url($n)) . '">' . $n . '</a></li>';
        $prev = $n;
    }
    echo '<li class="page-item' . ($page >= $pages ? ' disabled' : '') . '"><a class="page-link" href="' . e(page_url($page + 1)) . '">Next &raquo;</a></li>';
    echo '</ul></nav>';
}
