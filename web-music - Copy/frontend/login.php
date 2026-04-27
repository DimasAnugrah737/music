<?php
session_start();
require_once ('../config/database.php');

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember_me = isset($_POST['remember_me']);
    
    if (empty($username_or_email) || empty($password)) {
        $error = 'Username/Email dan password harus diisi!';
    } else {
        $conn = getConnection();
        
        // Cari user berdasarkan username atau email
        $stmt = $conn->prepare("SELECT id, username, nama, email, password, role FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username_or_email, $username_or_email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            // Verifikasi password
            if (password_verify($password, $row['password'])) {
                // Set session
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['nama'] = $row['nama'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['role'] = $row['role'];
                
                // Remember me
                if ($remember_me) {
                    setcookie('user_id', $row['id'], time() + (86400 * 30), "/"); // 30 hari
                    setcookie('username', $row['username'], time() + (86400 * 30), "/");
                }
                
                // Redirect berdasarkan role
                if ($row['role'] === 'admin') {
                    header('Location: ../app/admin/index.php');
                } else {
                    header('Location: index.php');
                }
                exit();
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'Username/Email tidak ditemukan!';
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Music Premium</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* CSS SAMA SEPERTI SEBELUMNYA */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #000000 0%, #10002b 100%);
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        .music-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .music-note {
            position: absolute;
            font-size: 2rem;
            color: rgba(157, 78, 221, 0.15);
            animation: floatNote 15s linear infinite;
            pointer-events: none;
        }

        @keyframes floatNote {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.5;
            }
            90% {
                opacity: 0.5;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 450px;
            margin: 20px;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            background: rgba(15, 15, 20, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 32px;
            padding: 48px 40px;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.8);
            border: 1px solid rgba(157, 78, 221, 0.15);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .logo {
            text-align: center;
            margin-bottom: 32px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .logo svg {
            filter: drop-shadow(0 0 10px rgba(157, 78, 221, 0.5));
        }

        .logo h1 {
            font-size: 1.5rem;
            color: #ffffff;
            margin-top: 12px;
            font-weight: 700;
            letter-spacing: -0.5px;
            background: linear-gradient(90deg, #ffffff, #c77dff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .logo p {
            color: #b3b3b3;
            font-size: 0.85rem;
            margin-top: 4px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .input-group {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .input-group i {
            padding: 14px 0 14px 18px;
            color: #b3b3b3;
            font-size: 1rem;
        }

        .input-group input {
            flex: 1;
            background: transparent;
            border: none;
            padding: 14px 18px 14px 12px;
            color: #ffffff;
            font-size: 0.95rem;
            outline: none;
            color-scheme: dark;
        }

        /* Override browser autofill - match input-group background exactly */
        .input-group input:-webkit-autofill,
        .input-group input:-webkit-autofill:hover,
        .input-group input:-webkit-autofill:focus,
        .input-group input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 9999px rgba(255, 255, 255, 0.05) inset !important;
            box-shadow: 0 0 0 9999px rgba(255, 255, 255, 0.05) inset !important;
            -webkit-text-fill-color: #ffffff !important;
            caret-color: #ffffff !important;
        }

        .input-group input::placeholder {
            color: #727272;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: #b3b3b3;
            font-size: 0.9rem;
        }

        .checkbox input {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #9d4edd;
        }

        .forgot-link {
            color: #9d4edd;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
            cursor: pointer;
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: #c77dff;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #9d4edd, #7b2cbf);
            color: #ffffff;
            border: none;
            border-radius: 500px;
            padding: 16px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 24px;
            box-shadow: 0 10px 20px rgba(157, 78, 221, 0.3);
        }

        .btn-login:hover {
            background: #7b2cbf;
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(123, 44, 191, 0.4);
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        .register-link {
            text-align: center;
            color: #b3b3b3;
            font-size: 0.9rem;
        }

        .register-link a {
            color: #9d4edd;
            text-decoration: none;
            font-weight: 600;
            margin-left: 4px;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.5);
            color: #ff6b6b;
        }

        .alert i {
            font-size: 1.2rem;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
            }
            
            .form-options {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="music-bg">
        <div class="music-note" style="left: 10%; animation-duration: 12s; animation-delay: 0s;">♪</div>
        <div class="music-note" style="left: 20%; animation-duration: 14s; animation-delay: 2s;">♫</div>
        <div class="music-note" style="left: 30%; animation-duration: 10s; animation-delay: 4s;">♪</div>
        <div class="music-note" style="left: 50%; animation-duration: 16s; animation-delay: 1s;">♩</div>
        <div class="music-note" style="left: 70%; animation-duration: 13s; animation-delay: 3s;">♫</div>
        <div class="music-note" style="left: 85%; animation-duration: 11s; animation-delay: 5s;">♪</div>
        <div class="music-note" style="left: 95%; animation-duration: 15s; animation-delay: 2.5s;">♩</div>
        <div class="music-note" style="left: 40%; animation-duration: 18s; animation-delay: 6s;">♫</div>
        <div class="music-note" style="left: 60%; animation-duration: 12s; animation-delay: 3.5s;">♪</div>
        <div class="music-note" style="left: 80%; animation-duration: 14s; animation-delay: 1.5s;">♩</div>
    </div>

    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <svg width="64" height="64" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="2" y1="14" x2="38" y2="14" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round" opacity="0.6"/>
                    <line x1="2" y1="20" x2="38" y2="20" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round" opacity="0.6"/>
                    <line x1="2" y1="26" x2="38" y2="26" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round" opacity="0.6"/>
                    <line x1="2" y1="32" x2="38" y2="32" stroke="#9d4edd" stroke-width="1.2" stroke-linecap="round" opacity="0.6"/>
                    <path d="M14.5 31.5V13.5L29.5 9.5V27.5M14.5 18.5L29.5 14.5" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="11.5" cy="31.5" r="4.5" fill="white"/>
                    <circle cx="26.5" cy="27.5" r="4.5" fill="white"/>
                </svg>
                <h1>Welcome Back</h1>
                <p>Login to continue listening</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="bi bi-exclamation-triangle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="" autocomplete="off">
                <div class="form-group">
                    <div class="input-group">
                        <i class="bi bi-person"></i>
                        <input type="text" name="username" placeholder="Username or Email" required autocomplete="off" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" placeholder="Password" required autocomplete="new-password">
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox">
                        <input type="checkbox" name="remember_me">
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="forgot-link" onclick="showForgotPassword()">Forgot password?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </form>

            <div class="register-link">
                Don't have an account?
                <a href="register.php">Sign up now</a>
            </div>
            
            <div class="register-link" style="margin-top: 15px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
                Or want to try first?
                <a href="index.php" style="color: #b3b3b3; font-weight: 400;">Continue as Guest</a>
            </div>
        </div>
    </div>

    <script>
        function showForgotPassword() {
            alert('Password reset link has been sent to your email!');
        }
    </script>
</body>
</html>