<?php
require '../includes/config.php'; require '../includes/layout.php';
$u = require_role('staff');
page_start('Staff dashboard', $u);
echo '<p>Welcome, ' . e($u['full_name']) . '.</p><p>Registered residents: <b>' . q('SELECT COUNT(*) FROM residents')->fetchColumn() . '</b></p><p><a href="residents.php">Search resident records</a></p>';
page_end();
