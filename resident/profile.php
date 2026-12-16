<?php
require '../includes/config.php'; require '../includes/layout.php';
$u = require_role('resident');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('purok') === '' || post('address') === '' || !preg_match('/^(09|\+639)\d{9}$/', post('contact_no')))
        $msg = 'Fill in all fields and use a mobile number like 09171234567.';
    else {
        q('UPDATE residents SET purok=?, address=?, contact_no=? WHERE resident_id=?', [mb_substr(post('purok'),0,40), mb_substr(post('address'),0,200), post('contact_no'), $u['resident_id']]);
        $u = user(); $msg = 'Profile saved.';
    }
}
page_start('My profile', $u);
if ($msg) echo '<p class="ok">' . e($msg) . '</p>';
echo '<p>' . e($u['full_name']) . ', born ' . e($u['birthdate']) . '<br>' . e($u['email']) . '</p><form method="post">' . csrf();
foreach (['purok'=>'Purok','address'=>'Address','contact_no'=>'Mobile number'] as $k=>$l)
    echo "<label>$l<input name=\"$k\" value=\"" . e($u[$k]) . '" required></label>';
echo '<button>Save profile</button></form>';
page_end();
