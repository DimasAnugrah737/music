<?php
session_start();
require_once ('../config/database.php');

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($fullname) || empty($email) || empty($username) || empty($password)) {
        $error = 'Semua field harus diisi!';
    } elseif ($password !== $confirm_password) {
        $error = 'Konfirmasi password tidak cocok!';
    } else {
        $conn = getConnection();
        
        // Cek apakah username atau email sudah ada
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Username atau Email sudah terdaftar!';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user';
            
            // Simpan ke database
            $stmt_insert = $conn->prepare("INSERT INTO users (username, nama, email, password, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt_insert->bind_param("sssss", $username, $fullname, $email, $hashed_password, $role);
            
            if ($stmt_insert->execute()) {
                $success = 'Akun berhasil dibuat! Silakan login.';
                // Optional: Langsung redirect setelah beberapa detik
                header("refresh:2;url=login.php");
            } else {
                $error = 'Gagal mendaftar: ' . $conn->error;
            }
            $stmt_insert->close();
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
    <title>Register - Music Premium</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* CSS SAMA SEPERTI SEBELUMNYA - TETAP SAMA */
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

        .register-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 500px;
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

        .register-card {
            background: rgba(15, 15, 20, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 32px;
            padding: 48px 40px;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.8);
            border: 1px solid rgba(157, 78, 221, 0.15);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .register-card:hover {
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
            margin-bottom: 20px;
        }

        .input-group {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .input-group:hover {
            border-color: rgba(157, 78, 221, 0.5);
            background: rgba(255, 255, 255, 0.08);
        }

        .input-group:focus-within {
            border-color: #9d4edd;
            box-shadow: 0 0 0 3px rgba(157, 78, 221, 0.2);
        }

        .input-group i {
            padding: 12px 0 12px 18px;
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
        }

        .input-group input::placeholder {
            color: #727272;
        }

        .password-strength {
            margin-top: 8px;
            display: flex;
            gap: 8px;
        }

        .strength-bar {
            flex: 1;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .strength-bar.weak { background: #ff6b6b; }
        .strength-bar.medium { background: #ffd93d; }
        .strength-bar.strong { background: #9d4edd; }

        .strength-text {
            font-size: 0.75rem;
            color: #b3b3b3;
            margin-top: 4px;
        }

        .terms {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
        }

        .terms input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #9d4edd;
        }

        .terms label {
            color: #b3b3b3;
            font-size: 0.85rem;
            cursor: pointer;
        }

        .terms a {
            color: #9d4edd;
            text-decoration: none;
        }

        .terms a:hover {
            text-decoration: underline;
        }

        .btn-register {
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

        .btn-register:hover {
            background: #7b2cbf;
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(123, 44, 191, 0.4);
        }

        .btn-register:active {
            transform: scale(0.98);
        }

        .login-link {
            text-align: center;
            color: #b3b3b3;
            font-size: 0.9rem;
        }

        .login-link a {
            color: #9d4edd;
            text-decoration: none;
            font-weight: 600;
            margin-left: 4px;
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

        .alert-error {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.5);
            color: #ff6b6b;
        }

        .alert-success {
            background: rgba(157, 78, 221, 0.2);
            border: 1px solid rgba(157, 78, 221, 0.5);
            color: #c77dff;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 32px 24px;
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

    <div class="register-container">
        <div class="register-card">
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
                <h1>Create Account</h1>
                <p>Start your music journey with us</p>
            </div>

            <div id="alertPlaceholder">
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i>
                        <span><?php echo $success; ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <form id="registerForm" method="POST" action="">
                <div class="form-group">
                    <div class="input-group">
                        <i class="bi bi-person"></i>
                        <input type="text" name="fullname" id="fullname" placeholder="Full Name" required value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" id="email" placeholder="Email Address" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <i class="bi bi-person-badge"></i>
                        <input type="text" name="username" id="username" placeholder="Username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" id="password" placeholder="Password" required onkeyup="checkPasswordStrength()">
                    </div>
                    <div class="password-strength" id="passwordStrength">
                        <div class="strength-bar"></div>
                        <div class="strength-bar"></div>
                        <div class="strength-bar"></div>
                    </div>
                    <div class="strength-text" id="strengthText">Enter a strong password</div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <i class="bi bi-lock-fill"></i>
                        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
                    </div>
                </div>

                <div class="terms">
                    <input type="checkbox" id="termsCheckbox" required>
                    <label for="termsCheckbox">
                        I agree to the <a href="#" onclick="showTerms()">Terms of Service</a> and 
                        <a href="#" onclick="showPrivacy()">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="btn-register" id="registerBtn">
                    <i class="bi bi-person-plus"></i> Create Account
                </button>
            </form>

            <div class="divider">
                <span>Or sign up with</span>
            </div>

            <div class="login-link">
                Already have an account?
                <a href="login.php">Sign in</a>
            </div>
        </div>
    </div>

    <script>
        function showAlert(message, type = 'error') {
            const alertDiv = document.getElementById('alertMessage');
            alertDiv.innerHTML = `
                <div class="alert alert-${type}">
                    <i class="bi bi-${type === 'success' ? 'check-circle' : type === 'info' ? 'info-circle' : 'exclamation-triangle'}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            setTimeout(() => {
                alertDiv.innerHTML = '';
            }, 5000);
        }

        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const bars = document.querySelectorAll('.strength-bar');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (/\d/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) strength++;
            
            bars.forEach(bar => {
                bar.style.background = 'rgba(255,255,255,0.1)';
            });
            
            if (password.length === 0) {
                strengthText.textContent = 'Enter a strong password';
                strengthText.style.color = '#b3b3b3';
                return;
            }
            
            if (strength <= 1) {
                bars[0].style.background = '#ff6b6b';
                strengthText.textContent = 'Weak password';
                strengthText.style.color = '#ff6b6b';
            } else if (strength <= 2) {
                bars[0].style.background = '#ffd93d';
                bars[1].style.background = '#ffd93d';
                strengthText.textContent = 'Medium password';
                strengthText.style.color = '#ffd93d';
            } else {
                bars.forEach(bar => {
                    bar.style.background = '#6bcf7f';
                });
                strengthText.textContent = 'Strong password';
                strengthText.style.color = '#6bcf7f';
            }
        }

        function validateEmail(email) {
            const re = /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/;
            return re.test(email);
        }

        function validateUsername(username) {
            const re = /^[a-zA-Z0-9_]{3,20}$/;
            return re.test(username);
        }

        function handleRegister(event) {
            event.preventDefault();
            
            const fullname = document.getElementById('fullname').value.trim();
            const email = document.getElementById('email').value.trim();
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const termsChecked = document.getElementById('termsCheckbox').checked;
            
            // Validation
            if (!fullname || !email || !username || !password) {
                showAlert('Please fill in all fields', 'error');
                return;
            }
            
            if (!validateEmail(email)) {
                showAlert('Please enter a valid email address', 'error');
                return;
            }
            
            if (!validateUsername(username)) {
                showAlert('Username must be 3-20 characters (letters, numbers, underscore only)', 'error');
                return;
            }
            
            if (password.length < 6) {
                showAlert('Password must be at least 6 characters', 'error');
                return;
            }
            
            if (password !== confirmPassword) {
                showAlert('Passwords do not match', 'error');
                return;
            }
            
            if (!termsChecked) {
                showAlert('Please agree to the Terms of Service and Privacy Policy', 'error');
                return;
            }
            
            // Get existing users
            let users = [];
            const storedUsers = localStorage.getItem('music_app_users');
            if (storedUsers) {
                users = JSON.parse(storedUsers);
            }
            
            // Check if username or email already exists
            const userExists = users.some(u => 
                u.username === username || u.email === email
            );
            
            if (userExists) {
                showAlert('Username or email already exists', 'error');
                return;
            }
            
            // Show loading state
            const registerBtn = document.getElementById('registerBtn');
            registerBtn.classList.add('loading');
            registerBtn.innerHTML = '<i class="bi bi-person-plus"></i> Creating account...';
            
            // Simulate registration
            setTimeout(() => {
                // Create new user
                const newUser = {
                    id: Date.now(),
                    username: username,
                    email: email,
                    password: password, // In production, this should be hashed
                    fullname: fullname,
                    createdAt: new Date().toISOString()
                };
                
                users.push(newUser);
                localStorage.setItem('music_app_users', JSON.stringify(users));
                
                showAlert('Account created successfully! Redirecting to login...', 'success');
                
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1500);
            }, 1000);
        }

        function socialRegister(provider) {
            showAlert(`${provider} registration coming soon!`, 'info');
        }

        function showTerms() {
            showAlert('Terms of Service: By using this service, you agree to our terms and conditions.', 'info');
        }

        function showPrivacy() {
            showAlert('Privacy Policy: We value your privacy. Your data is safe with us.', 'info');
        }

        document.getElementById('confirmPassword').addEventListener('keyup', function() {
            const password = document.getElementById('password').value;
            const confirm = this.value;
            const inputGroup = this.closest('.input-group');
            
            if (confirm && password !== confirm) {
                inputGroup.style.borderColor = '#ff6b6b';
            } else {
                inputGroup.style.borderColor = 'rgba(255,255,255,0.1)';
            }
        });

        window.onload = function() {
            // Check if already logged in
            const loggedInUser = localStorage.getItem('music_app_current_user');
            if (loggedInUser) {
                window.location.href = 'index.php';
            }
        };
    </script>
</body>
</html>