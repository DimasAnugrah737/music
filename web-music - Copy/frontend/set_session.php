<?php
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $_SESSION['user_id'] = $data['id'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama'] = $data['fullname'];
    $_SESSION['email'] = $data['email'];
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false]);
}
?>