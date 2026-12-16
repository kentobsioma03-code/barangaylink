<?php
const BASE = '/barangaylink';
const TIMEOUT = 900;
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
header('Cache-Control: no-store');

$db = new PDO('mysql:host=localhost;dbname=barangaylink;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function go($path) { header('Location: ' . BASE . '/' . $path); exit; }
function post($k) { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }
function csrf() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', post('csrf'))) {
    http_response_code(400); exit('Your form expired. Go back, reload the page, and try again.');
}

// Reads the account from the database on every request, so deactivation applies at once.
function user() {
    if (empty($_SESSION['uid'])) return null;
    if (time() - $_SESSION['seen'] > TIMEOUT) { $_SESSION = []; return null; }
    $_SESSION['seen'] = time();
    $u = $_SESSION['type'] === 'resident'
        ? q("SELECT *, 'resident' AS role, CONCAT(first_name,' ',last_name) AS full_name FROM residents WHERE resident_id=? AND is_active=1", [$_SESSION['uid']])->fetch()
        : q('SELECT * FROM staff WHERE staff_id=? AND is_active=1', [$_SESSION['uid']])->fetch();
    return $u ?: null;
}
function require_role(...$roles) {
    $u = user();
    if (!$u) go('login.php');
    if (!in_array($u['role'], $roles, true)) {
        http_response_code(403);
        exit('403: You do not have access to this page. <a href="' . BASE . '/index.php">Go to your dashboard</a>');
    }
    return $u;
}
