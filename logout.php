<?php
require 'includes/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('index.php');
$_SESSION = [];
setcookie(session_name(), '', time() - 3600, '/');
session_destroy();
go('login.php');
