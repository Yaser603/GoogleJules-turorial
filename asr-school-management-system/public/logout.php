<?php
require_once '../app/core/config.php';

// Unset all session values
$_SESSION = array();

// Destroy session
session_destroy();

// Redirect to login page
redirect('public/index.php');
?>
