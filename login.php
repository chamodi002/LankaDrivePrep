<?php
session_start();

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lankadriveprep_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

$login_message = '';
$message_type = '';

// If redirected after successful registration
if (isset($_SESSION['registration_success_message'])) {
    $login_message = $_SESSION['registration_success_message'];
    $message_type = 'success';
    unset($_SESSION['registration_success_message']);
}

// Handle login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $login_message = "Email and password are required.";
        $message_type = 'error';
    } else {
        $stmt = $conn->prepare("SELECT student_id, password_hash, first_name FROM students WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($student_id, $password_hash, $first_name);
            $stmt->fetch();

            if (password_verify($password, $password_hash)) {
                $_SESSION['student_id'] = $student_id;
                $_SESSION['student_name'] = $first_name;
                header("Location: index.html");
                exit();
            } else {
                $login_message = "Incorrect password.";
                $message_type = 'error';
            }
        } else {
            $login_message = "No account found with this email.";
            $message_type = 'error';
        }

        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lanka Drive Prep</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0f0f23 100%); }

        .main-container { display: flex; width: 100%; min-height: 100vh; }

        /* Left Image Section */
        .image-section { flex: 1; position: relative; background: linear-gradient(45deg, rgba(0,255,157,0.1), rgba(0,191,255,0.1)); display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .image-section::before { content: ''; position: absolute; top:0; left:0; right:0; bottom:0; background: url('https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80') center/cover, linear-gradient(45deg, rgba(0,255,157,0.2), rgba(0,191,255,0.2)); background-blend-mode: overlay; z-index: 1; }
        .image-content { position: relative; z-index: 2; text-align: center; color: white; padding: 40px; backdrop-filter: blur(10px); background: rgba(0,0,0,0.3); border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); max-width: 500px; }
        .image-content h2 { font-size: 2.5rem; font-weight: 700; margin-bottom: 20px; background: linear-gradient(135deg,#00ff9d,#00bfff); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: 0 0 30px rgba(0,255,157,0.3); }
        .image-content p { font-size: 1.1rem; line-height: 1.6; opacity: 0.9; margin-bottom: 30px; }

        /* Right Form Section */
        .form-section { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px; position: relative; }
        .form-section::before { content: ''; position: absolute; top:0; left:0; right:0; bottom:0; background: radial-gradient(circle at 20% 80%, rgba(0,255,157,0.1) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(0,191,255,0.1) 0%, transparent 50%); z-index: 1; }
        .login-container { max-width: 450px; width: 100%; background: rgba(255,255,255,0.02); backdrop-filter: blur(20px); border:1px solid rgba(255,255,255,0.1); border-radius:20px; padding:40px 30px; box-shadow:0 20px 40px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.1); text-align:center; position: relative; z-index: 2; animation: slideIn 0.8s ease-out; }
        @keyframes slideIn { from {opacity:0; transform:translateX(30px) scale(0.95);} to {opacity:1; transform:translateX(0) scale(1);} }

        .login-header { margin-bottom: 30px; }
        .logo { font-size: 1.8rem; color: #00ff9d; margin-bottom:15px; display:flex; align-items:center; justify-content:center; gap:10px; }
        .login-header h1 { font-size:1.6rem; color:#ffffff; margin-bottom:5px; font-weight:600; }
        .login-header p { font-size:0.85rem; color: rgba(255,255,255,0.7); font-weight:300; }

        .form-group { margin-bottom: 18px; text-align: left; position: relative; }
        .form-group label { display:block; margin-bottom:6px; color: rgba(255,255,255,0.8); font-weight:500; font-size:0.8rem; text-transform:uppercase; letter-spacing:0.5px; }
        .form-control { width:100%; padding:12px 16px; background: rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:12px; font-size:13px; color:#ffffff; transition: all 0.3s ease; backdrop-filter: blur(10px); }
        .form-control:focus { outline:none; border-color:#00ff9d; background: rgba(255,255,255,0.08); box-shadow:0 0 0 3px rgba(0,255,157,0.1);}
        .form-control::placeholder { color: rgba(255,255,255,0.4); }

        .btn-login { width: 100%; padding:14px 20px; background: linear-gradient(135deg,#00ff9d 0%,#00bf7f 100%); color:#0a0a0a; border:none; border-radius:12px; font-size:14px; font-weight:600; cursor:pointer; transition: all 0.3s ease; box-shadow:0 10px 30px rgba(0,255,157,0.3); text-transform:uppercase; letter-spacing:0.5px; margin-top:20px; }
        .btn-login:hover { transform: translateY(-2px); box-shadow:0 15px 40px rgba(0,255,157,0.4); }
        .btn-login:active { transform: translateY(0); }

        .message { padding:12px 16px; border-radius:12px; margin-bottom:20px; font-weight:500; text-align:left; backdrop-filter: blur(10px); font-size:0.85rem; }
        .message.success { background: rgba(0,255,157,0.1); color:#00ff9d; border:1px solid rgba(0,255,157,0.3); }
        .message.error { background: rgba(255,107,107,0.1); color:#ff6b6b; border:1px solid rgba(255,107,107,0.3); }

        .register-link { margin-top: 20px; font-size:0.85rem; color: rgba(255,255,255,0.6); }
        .register-link a { color:#00ff9d; text-decoration:none; font-weight:600; }
        .register-link a:hover { color:#00bf7f; }

        @media (max-width:1024px) { .main-container { flex-direction: column; } .image-section { min-height:300px; } .image-content { max-width:100%; margin:20px; } .login-container { margin:0; padding:30px 20px; } }
        @media (max-width:768px) { .image-section { min-height:250px; } .image-content { padding:30px 20px; } .login-header h1 { font-size:1.4rem; } }
        @media (max-width:480px) { .form-section { padding:15px; } .login-container { padding:25px 15px; } .form-control { padding:10px 12px; font-size:12px; } .image-content { padding:20px 15px; } }
    </style>
</head>
<body>
<div class="main-container">
    <!-- Left Image Section -->
    <div class="image-section">
        <div class="image-content">
            <h2>Drive Your Future</h2>
            <p>Join thousands of students who have successfully obtained their driving licenses through our comprehensive preparation program.</p>
        </div>
    </div>

    <!-- Right Form Section -->
    <div class="form-section">
        <div class="login-container">
            <div class="login-header">
                <div class="logo"><i class="fas fa-car"></i>Lanka Drive Prep</div>
                <h1>Login</h1>
                <p>Access your account to continue learning</p>
            </div>

            <?php if ($login_message): ?>
                <div class="message <?= $message_type ?>">
                    <?= htmlspecialchars($login_message) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</button>
            </form>

            <div class="register-link">
                Don't have an account? <a href="register.php">Register here</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
