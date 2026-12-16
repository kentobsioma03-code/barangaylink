<?php
require '../includes/config.php'; require '../includes/layout.php';
$u = require_role('resident');
page_start('Resident dashboard', $u);
echo '<p>Welcome, ' . e($u['full_name']) . '.</p><p>Registered on ' . e(date('F j, Y', strtotime($u['date_registered']))) . '. Check that <a href="profile.php">your profile</a> is correct.</p>';
page_end();
