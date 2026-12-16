<?php
require 'includes/config.php'; require 'includes/layout.php';
if (user()) go('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = post('login'); $pw = (string)($_POST['password'] ?? '');
    $resident = str_contains($id, '@');
    $row = q($resident ? 'SELECT resident_id AS id, password_hash, is_active FROM residents WHERE email=?'
                       : 'SELECT staff_id AS id, password_hash, is_active FROM staff WHERE username=?', [$id])->fetch();
    if ($row && $row['is_active'] && password_verify($pw, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION = ['uid'=>$row['id'], 'type'=>$resident ? 'resident' : 'staff', 'seen'=>time()];
        go('index.php');
    }
    $error = 'Incorrect email/username or password.';
}
page_start('Log in');
if (isset($_GET['registered'])) echo '<p class="ok">Account created. You can log in now.</p>';
if ($error) echo '<p class="error">' . e($error) . '</p>';
echo '<form method="post">' . csrf();
field('login', 'Email (residents) or username (staff)');
field('password', 'Password', 'password');
echo '<button>Log in</button></form><p>New resident? <a href="register.php">Create an account</a></p>';
page_end();
