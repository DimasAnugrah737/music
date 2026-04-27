<?php
session_start();
require_once '../../../config/database.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Query ke database (contoh sederhana)
    if ($email && $password) {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = explode('@', $email)[0];
        $_SESSION['email'] = $email;
    }
    
    header('Location: ../../frontend/index.php');
    exit;
}
?>
