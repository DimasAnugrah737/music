<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$conn = getConnection();
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Ambil data profil
    $stmt = $conn->prepare("SELECT id, username, nama, email, photo FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    if ($user) {
        echo json_encode(['success' => true, 'data' => $user]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update data profil
    $username = trim($_POST['username'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $photo = trim($_POST['photo'] ?? ''); // URL fallback atau current path
    $password = $_POST['password'] ?? '';
    
    // File upload handling
    if (isset($_FILES['photo_file']) && $_FILES['photo_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['photo_file']['tmp_name'];
        $fileName = $_FILES['photo_file']['name'];
        $fileSize = $_FILES['photo_file']['size'];
        $fileType = $_FILES['photo_file']['type'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $allowedfileExtensions = array('jpg', 'gif', 'png', 'jpeg', 'webp');
        if (in_array($fileExtension, $allowedfileExtensions)) {
            $uploadFileDir = '../../uploads/profiles/';
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;

            if(move_uploaded_file($fileTmpPath, $dest_path)) {
                $photo = 'uploads/profiles/' . $newFileName; // Simpan path relatif
            }
        }
    }
    
    if (empty($username) || empty($nama) || empty($email)) {
        echo json_encode(['success' => false, 'message' => 'Username, Nama, dan Email harus diisi']);
        exit();
    }

    // Validasi username unik (kecuali milik sendiri)
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $stmt->bind_param("si", $username, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Username sudah digunakan oleh akun lain']);
        exit();
    }
    
    // Validasi email unik (kecuali milik sendiri)
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $user_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Email sudah digunakan oleh akun lain']);
        exit();
    }
    
    if (!empty($password)) {
        if (strlen($password) < 6) {
            echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter']);
            exit();
        }
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username = ?, nama = ?, email = ?, photo = ?, password = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $username, $nama, $email, $photo, $hashed_password, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username = ?, nama = ?, email = ?, photo = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $username, $nama, $email, $photo, $user_id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['username'] = $username;
        $_SESSION['nama'] = $nama;
        $_SESSION['email'] = $email;
        $_SESSION['photo'] = $photo;
        echo json_encode([
            'success' => true, 
            'message' => 'Profil berhasil diperbarui',
            'new_photo_path' => $photo
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui profil: ' . $conn->error]);
    }
}
$conn->close();
?>
