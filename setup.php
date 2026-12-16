<?php
require 'includes/config.php'; require 'includes/layout.php';
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1','::1'], true) || q("SELECT COUNT(*) FROM staff WHERE role='admin'")->fetchColumn()) {
    http_response_code(403); exit('Setup is closed.');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw = (string)($_POST['password'] ?? '');
    if (post('full_name') === '' || !preg_match('/^\w{4,40}$/', post('username')) || strlen($pw) < 8)
        $error = 'Enter a name, a username (4+ letters or numbers), and a password (8+ characters).';
    else {
        q("INSERT INTO staff (full_name,role,username,password_hash) VALUES (?,'admin',?,?)", [post('full_name'), post('username'), password_hash($pw, PASSWORD_DEFAULT)]);
        go('login.php');
    }
}
page_start('Create the first admin');
if ($error) echo '<p class="error">' . e($error) . '</p>';
echo '<form method="post">' . csrf();
field('full_name','Full name'); field('username','Username'); field('password','Password','password');
echo '<button>Create admin</button></form>';
page_end();
