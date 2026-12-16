<?php
require 'includes/config.php';
$u = user();
go($u ? $u['role'] . '/dashboard.php' : 'login.php');
