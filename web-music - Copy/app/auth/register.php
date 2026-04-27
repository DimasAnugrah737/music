<?php
session_start();
require_once '../../../config/database.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Simpan ke database (contoh sederhana)
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;
    
    header('Location: ../../frontend/index.php');
    exit;
}
?>
