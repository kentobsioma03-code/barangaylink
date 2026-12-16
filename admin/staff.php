<?php
require '../includes/config.php'; require '../includes/layout.php';
$u = require_role('admin');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw = (string)($_POST['password'] ?? '');
    if (post('toggle') !== '') {
        q("UPDATE staff SET is_active = 1 - is_active WHERE staff_id=? AND role='staff'", [(int)post('toggle')]);
        go('admin/staff.php');
    } elseif (post('full_name') === '' || !preg_match('/^\w{4,40}$/', post('username')) || strlen($pw) < 8 || strlen($pw) > 72) {
        $error = 'Enter a name, a username (4+ letters or numbers), and a password (8 to 72 characters).';
    } else {
        try {
            q("INSERT INTO staff (full_name,role,username,password_hash) VALUES (?,'staff',?,?)", [post('full_name'), post('username'), password_hash($pw, PASSWORD_DEFAULT)]);
            go('admin/staff.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') throw $ex;
            $error = 'That username is already taken.';
        }
    }
}
page_start('Staff accounts', $u);
if ($error) echo '<p class="error">' . e($error) . '</p>';
echo '<form method="post">' . csrf();
field('full_name','Full name'); field('username','Username'); field('password','Temporary password','password');
echo '<button>Add staff account</button></form><div class="scroll"><table><tr><th>Name</th><th>Username</th><th>Role</th><th>Status</th></tr>';
foreach (q('SELECT * FROM staff ORDER BY full_name') as $r) {
    echo '<tr><td>' . e($r['full_name']) . '</td><td>' . e($r['username']) . '</td><td>' . e($r['role']) . '</td><td>' . ($r['is_active'] ? 'Active' : 'Deactivated');
    if ($r['role'] === 'staff') echo '<form method="post">' . csrf() . '<button name="toggle" value="' . $r['staff_id'] . '">' . ($r['is_active'] ? 'Deactivate' : 'Activate') . '</button></form>';
    echo '</td></tr>';
}
echo '</table></div>';
page_end();
