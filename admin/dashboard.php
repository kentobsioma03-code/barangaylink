<?php
require '../includes/config.php'; require '../includes/layout.php';
$u = require_role('admin');
page_start('Admin dashboard', $u);
echo '<p>Welcome, ' . e($u['full_name']) . '.</p><p>Registered residents: <b>' . q('SELECT COUNT(*) FROM residents')->fetchColumn() . '</b></p><p>Staff and admin accounts: <b>' . q('SELECT COUNT(*) FROM staff')->fetchColumn() . '</b></p>';
page_end();
