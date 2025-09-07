<?php
// register.php

// Start the session. This must be the very first thing in your PHP file.
session_start();

// Database connection parameters
$servername = "localhost";
$username = "root"; // Your database username
$password = "";     // Your database password
$dbname = "lankadriveprep_db"; // Your database name

// Create a new database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    // If connection fails, terminate script and display error
    die("Connection failed: " . $conn->connect_error);
}

$registration_message = ''; // Message to display after registration attempt
$message_type = ''; // 'success' or 'error'

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and retrieve form data
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone_number = trim($_POST['phone_number'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $date_of_birth = trim($_POST['date_of_birth'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $profile_image_path = null; // Initialize profile image path

    // Basic validation for required fields and password match/length
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $registration_message = "All required fields (First Name, Last Name, Email, Password, Confirm Password) are missing.";
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $registration_message = "Invalid email format. Please enter a valid email address.";
        $message_type = 'error';
    } elseif ($password !== $confirm_password) {
        $registration_message = "Passwords do not match. Please ensure both password fields are identical.";
        $message_type = 'error';
    } elseif (strlen($password) < 6) {
        $registration_message = "Password must be at least 6 characters long.";
        $message_type = 'error';
    } else {
        // Handle profile image upload
        // Only proceed if no prior validation errors for text fields
        if ($message_type !== 'error' && isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['profile_image'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_file_size = 5 * 1024 * 1024; // 5 MB

            // Get MIME type using finfo for better security than just file extension
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime_type, $allowed_types)) {
                $registration_message = "Invalid image type. Only JPG, PNG, GIF, WEBP are allowed for profile image.";
                $message_type = 'error';
            } elseif ($file['size'] > $max_file_size) {
                $registration_message = "Profile image file size exceeds 5MB limit.";
                $message_type = 'error';
            } else {
                // Define upload directory and create it if it doesn't exist
                $upload_dir = 'profile_images/';
                if (!is_dir($upload_dir)) {
                    // 0777 permissions are very permissive; consider 0755 for production if possible
                    mkdir($upload_dir, 0777, true); 
                }

                // Generate a unique filename to prevent overwrites and security issues
                $filename = uniqid() . '-' . basename($file['name']);
                $target_path = $upload_dir . $filename;

                if (move_uploaded_file($file['tmp_name'], $target_path)) {
                    $profile_image_path = $target_path;
                } else {
                    $registration_message = "Failed to upload profile image. Please try again.";
                    $message_type = 'error';
                }
            }
        }

        // Only proceed with database insertion if no validation or file upload errors occurred
        if ($message_type !== 'error') {
            // Hash the password securely using bcrypt
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Check if email already exists to prevent duplicate registrations
            $stmt_check = $conn->prepare("SELECT student_id FROM students WHERE email = ?");
            $stmt_check->bind_param("s", $email);
            $stmt_check->execute();
            $stmt_check->store_result(); // Store result to check num_rows

            if ($stmt_check->num_rows > 0) {
                $registration_message = "This email is already registered. Please use a different email or log in.";
                $message_type = 'error';
            } else {
                // Insert new student data into the database
                $stmt_insert = $conn->prepare("INSERT INTO students (first_name, last_name, email, password_hash, phone_number, address, date_of_birth, license_status, profile_image_path) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', ?)");
                // 'ssssssss' corresponds to 8 string parameters
                $stmt_insert->bind_param("ssssssss", $first_name, $last_name, $email, $password_hash, $phone_number, $address, $date_of_birth, $profile_image_path);

                if ($stmt_insert->execute()) {
                    // Registration successful, redirect to login page
                    $_SESSION['registration_success_message'] = "Registration successful! You can now log in.";
                    header("Location: login.php"); // Redirect to login page
                    exit(); // Always exit after a header redirect
                } else {
                    $registration_message = "Error during registration: " . $stmt_insert->error;
                    $message_type = 'error';
                }
                $stmt_insert->close();
            }
            $stmt_check->close();
        }
    }
}

// Close the database connection at the end of the script
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Lanka Drive Prep</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* General reset and body styling */
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0f0f23 100%);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        /* Main layout container */
        .main-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* Left side image section */
        .image-section {
            flex: 1;
            position: relative;
            background: linear-gradient(45deg, rgba(0, 255, 157, 0.1), rgba(0, 191, 255, 0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .image-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                url('https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80') center/cover,
                linear-gradient(45deg, rgba(0, 255, 157, 0.2), rgba(0, 191, 255, 0.2));
            background-blend-mode: overlay;
            z-index: 1;
        }

        .image-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            padding: 40px;
            backdrop-filter: blur(10px);
            background: rgba(0, 0, 0, 0.3);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            max-width: 500px;
        }

        .image-content h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #00ff9d, #00bfff);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 30px rgba(0, 255, 157, 0.3);
        }

        .image-content p {
            font-size: 1.1rem;
            line-height: 1.6;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .feature-list {
            text-align: left;
            list-style: none;
            margin: 30px 0;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }

        .feature-list li i {
            color: #00ff9d;
            margin-right: 15px;
            font-size: 1.2rem;
        }

        /* Right side form section */
        .form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
        }

        .form-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(0, 255, 157, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(0, 191, 255, 0.1) 0%, transparent 50%);
            z-index: 1;
        }

        .register-container {
            max-width: 450px;
            width: 100%;
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            text-align: center;
            animation: slideIn 0.8s ease-out;
            position: relative;
            z-index: 2;
        }

        @keyframes slideIn {
            from { 
                opacity: 0; 
                transform: translateX(30px) scale(0.95); 
            }
            to { 
                opacity: 1; 
                transform: translateX(0) scale(1); 
            }
        }

        /* Header section */
        .register-header {
            margin-bottom: 30px;
            position: relative;
        }

        .logo {
            font-size: 1.8rem;
            color: #00ff9d;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .register-header h1 {
            font-size: 1.6rem;
            color: #ffffff;
            margin-bottom: 5px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        .register-header p {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 300;
        }

        /* Tab navigation */
        .tab-nav {
            display: flex;
            margin-bottom: 25px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 4px;
        }

        .tab-nav a {
            flex: 1;
            padding: 10px 15px;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 500;
            font-size: 0.85rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .tab-nav a.active {
            background: rgba(0, 255, 157, 0.15);
            color: #00ff9d;
            border: 1px solid rgba(0, 255, 157, 0.3);
        }

        .tab-nav a:hover:not(.active) {
            color: rgba(255, 255, 255, 0.8);
            background: rgba(255, 255, 255, 0.05);
        }

        /* Form styling */
        .form-group {
            margin-bottom: 18px;
            text-align: left;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Input styling */
        .form-control {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            font-size: 13px;
            color: #ffffff;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .form-control:focus {
            outline: none;
            border-color: #00ff9d;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(0, 255, 157, 0.1);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        /* File input specific styling */
        .form-control-file {
            padding: 10px 12px;
            cursor: pointer;
        }

        .form-control-file::-webkit-file-upload-button {
            background: rgba(0, 255, 157, 0.1);
            border: 1px solid rgba(0, 255, 157, 0.3);
            border-radius: 8px;
            color: #00ff9d;
            padding: 6px 12px;
            margin-right: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.75rem;
        }

        .form-control-file::-webkit-file-upload-button:hover {
            background: rgba(0, 255, 157, 0.2);
        }

        .form-text {
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 4px;
            display: block;
        }

        /* Register button */
        .btn-register {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px 20px;
            background: linear-gradient(135deg, #00ff9d 0%, #00bf7f 100%);
            color: #0a0a0a;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 255, 157, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 20px;
            position: relative;
            overflow: hidden;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(0, 255, 157, 0.4);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .btn-register i {
            margin-right: 8px;
        }

        /* Message styling */
        .message {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
            text-align: left;
            backdrop-filter: blur(10px);
            font-size: 0.85rem;
        }

        .message.success {
            background: rgba(0, 255, 157, 0.1);
            color: #00ff9d;
            border: 1px solid rgba(0, 255, 157, 0.3);
        }

        .message.error {
            background: rgba(255, 107, 107, 0.1);
            color: #ff6b6b;
            border: 1px solid rgba(255, 107, 107, 0.3);
        }

        /* Login link */
        .login-link {
            margin-top: 20px;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
        }

        .login-link a {
            color: #00ff9d;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            color: #00bf7f;
            text-shadow: 0 0 10px rgba(0, 255, 157, 0.5);
        }

        /* Social icons (decorative) */
        .social-links {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.6);
            transition: all 0.3s ease;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .social-link:hover {
            background: rgba(0, 255, 157, 0.1);
            border-color: rgba(0, 255, 157, 0.3);
            color: #00ff9d;
        }

        /* Responsive design */
        @media (max-width: 1024px) {
            .main-container {
                flex-direction: column;
            }
            
            .image-section {
                min-height: 300px;
            }
            
            .image-content {
                max-width: 100%;
                margin: 20px;
            }
            
            .image-content h2 {
                font-size: 2rem;
            }
            
            .form-section {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .image-section {
                min-height: 250px;
            }
            
            .image-content {
                padding: 30px 20px;
            }
            
            .image-content h2 {
                font-size: 1.8rem;
            }
            
            .register-container {
                margin: 0;
                padding: 30px 20px;
            }
            
            .register-header h1 {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 480px) {
            .form-section {
                padding: 15px;
            }
            
            .register-container {
                padding: 25px 15px;
            }
            
            .form-control {
                padding: 10px 12px;
                font-size: 12px;
            }
            
            .image-content {
                padding: 20px 15px;
            }
            
            .feature-list {
                display: none;
            }
        }

        /* Glassmorphism effects */
        .register-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        }

        /* Scrollbar styling for webkit browsers */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(0, 255, 157, 0.3);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 255, 157, 0.5);
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Left Side Image Section -->
        <div class="image-section">
            <div class="image-content">
                <h2>Drive Your Future</h2>
                <p>Join thousands of students who have successfully obtained their driving licenses through our comprehensive preparation program.</p>
                
                <ul class="feature-list">
                    <li><i class="fas fa-check-circle"></i> Expert-designed curriculum</li>
                    <li><i class="fas fa-road"></i> Real-world driving scenarios</li>
                    <li><i class="fas fa-trophy"></i> 95% success rate</li>
                    <li><i class="fas fa-mobile-alt"></i> Learn anywhere, anytime</li>
                    <li><i class="fas fa-certificate"></i> Official certification</li>
                </ul>
            </div>
        </div>

        <!-- Right Side Form Section -->
        <div class="form-section">
            <div class="register-container">
                <div class="register-header">
                    <div class="logo">
                        <i class="fas fa-car"></i>
                        Lanka Drive Prep
                    </div>
                    <h1>Create Account</h1>
                    <p>Join the future of driving education</p>
                </div>

                <div class="tab-nav">
                    <a href="login.php">Sign In</a>
                    <a href="#" class="active">Sign Up</a>
                </div>

                <?php if ($registration_message): ?>
                    <div class="message <?= $message_type ?>">
                        <?= htmlspecialchars($registration_message) ?>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" class="form-control" placeholder="Enter your first name" required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Enter your last name" required value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone_number">Phone Number</label>
                        <input type="text" id="phone_number" name="phone_number" class="form-control" placeholder="Enter your phone number (optional)" value="<?= htmlspecialchars($_POST['phone_number'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="2" placeholder="Enter your address (optional)"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth</label>
                        <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" value="<?= htmlspecialchars($_POST['date_of_birth'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="profile_image">Profile Image</label>
                        <input type="file" id="profile_image" name="profile_image" class="form-control form-control-file" accept="image/jpeg, image/png, image/gif, image/webp">
                        <small class="form-text">Max 5MB. JPG, PNG, GIF, WEBP formats only.</small>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Create a strong password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm your password" required>
                    </div>

                    <button type="submit" class="btn-register">
                        <i class="fas fa-user-plus"></i>
                        Create Account
                    </button>
                </form>

                <div class="login-link">
                    Already have an account? <a href="login.php">Sign in here</a>
                </div>

                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-google"></i></a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>