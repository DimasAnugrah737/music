<?php
session_start();
session_destroy();

// Hapus cookie
setcookie('user_id', '', time() - 3600, '/');
setcookie('user_data', '', time() - 3600, '/');

// Redirect ke login
header('Location: login.php');
exit();
?>