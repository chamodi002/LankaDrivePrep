<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lankadriveprep_db";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$student_id = $_SESSION['student_id'];
$success_message = '';
$error_message = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone = trim($_POST['phone_number']);
    $address = trim($_POST['address']);
    $dob = $_POST['date_of_birth'];

    // Profile image handling (optional)
    $profile_image_path = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile_image'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('profile_', true) . '.' . $ext;
        $target_dir = "profile_images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . $filename;
        move_uploaded_file($file['tmp_name'], $target_file);
        $profile_image_path = $target_file;
    }

    // Cover photo handling (optional)
    $cover_photo_path = null;
    if (isset($_FILES['cover_photo']) && $_FILES['cover_photo']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['cover_photo'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('cover_', true) . '.' . $ext;
        $target_dir = "cover_photos/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . $filename;
        move_uploaded_file($file['tmp_name'], $target_file);
        $cover_photo_path = $target_file;
    }

    // Update query
    $sql = "UPDATE students SET first_name=?, last_name=?, phone_number=?, address=?, date_of_birth=?";
    $params = [$first_name, $last_name, $phone, $address, $dob];
    $types = "sssss";
    
    if ($profile_image_path) {
        $sql .= ", profile_image_path=?";
        $params[] = $profile_image_path;
        $types .= "s";
    }
    
    if ($cover_photo_path) {
        $sql .= ", cover_photo_path=?";
        $params[] = $cover_photo_path;
        $types .= "s";
    }
    
    $sql .= " WHERE student_id=?";
    $params[] = $student_id;
    $types .= "i";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        $success_message = "✅ Profile updated successfully.";
    } else {
        $error_message = "❌ Error updating profile: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch current data
$stmt = $conn->prepare("SELECT first_name, last_name, email, phone_number, address, date_of_birth, license_status, profile_image_path, cover_photo_path FROM students WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $email, $phone, $address, $dob, $license_status, $image, $cover_photo);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - LankaDrivePrep</title>
    
    <link href="img/favicon.ico" rel="icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <link href="css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Original index.html styles */
        :root {
            --primary: #F3BD00;
            --secondary: #757575;
            --light: #F3F6F8;
            --dark: #0C2B4B;
        }

        .py-6 {
            padding-top: 6rem;
            padding-bottom: 6rem;
        }

        .my-6 {
            margin-top: 6rem;
            margin-bottom: 6rem;
        }

        .back-to-top {
            position: fixed;
            display: none;
            right: 30px;
            bottom: 30px;
            z-index: 99;
        }

        .btn {
            font-weight: 500;
            transition: .5s;
        }

        .btn.btn-primary,
        .btn.btn-outline-primary:hover {
            color: #FFFFFF;
        }

        .btn-square {
            width: 38px;
            height: 38px;
        }

        .btn-sm-square {
            width: 32px;
            height: 32px;
        }

        .btn-lg-square {
            width: 48px;
            height: 48px;
        }

        .btn-square,
        .btn-sm-square,
        .btn-lg-square {
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: normal;
        }

        .navbar.sticky-top {
            top: -100px;
            transition: .5s;
        }

        .navbar .navbar-brand,
        .navbar a.btn {
            height: 80px
        }

        .navbar .navbar-nav .nav-link {
            margin-right: 30px;
            padding: 25px 0;
            color: var(--dark);
            font-weight: 500;
            text-transform: uppercase;
            outline: none;
        }

        .navbar .navbar-nav .nav-link:hover,
        .navbar .navbar-nav .nav-link.active {
            color: var(--primary);
        }

        .navbar .dropdown-toggle::after {
            border: none;
            content: "\f107";
            font-family: "Font Awesome 5 Free";
            font-weight: 800;
            vertical-align: middle;
            margin-left: 8px;
        }

        @media (max-width: 991.98px) {
            .navbar .navbar-nav .nav-link {
                margin-right: 0;
                padding: 10px 0;
            }

            .navbar .navbar-nav {
                border-top: 1px solid #EEEEEE;
            }
        }

        @media (min-width: 992px) {
            .navbar .nav-item .dropdown-menu {
                display: block;
                border: none;
                margin-top: 0;
                top: 150%;
                opacity: 0;
                visibility: hidden;
                transition: .5s;
            }

            .navbar .nav-item:hover .dropdown-menu {
                top: 100%;
                visibility: visible;
                transition: .5s;
                opacity: 1;
            }
        }

        .footer .btn.btn-link {
            display: block;
            margin-bottom: 5px;
            padding: 0;
            text-align: left;
            color: var(--light);
            font-weight: normal;
            text-transform: capitalize;
            transition: .3s;
        }

        .footer .btn.btn-link::before {
            position: relative;
            content: "\f105";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            color: var(--light);
            margin-right: 10px;
        }

        .footer .btn.btn-link:hover {
            color: var(--primary);
            letter-spacing: 1px;
            box-shadow: none;
        }

        .copyright {
            background: #092139;
        }

        .copyright a {
            color: var(--primary);
        }

        .copyright a:hover {
            color: var(--light);
        }

        /* Profile page specific styles */
        body {
            font-family: 'Work Sans', sans-serif;
            background: #eef3f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .profile-content {
            margin-top: 100px; /* Account for navbar */
            margin-bottom: 50px;
        }

        .header-gradient {
            height: 350px; /* INCREASED HEIGHT FOR LARGER COVER PHOTO */
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary), var(--dark));
        }

        .header-gradient.has-cover {
            background: none;
        }

        .cover-photo {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
        }

        .cover-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
        }

        .cover-upload-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            z-index: 3;
            transition: all 0.2s;
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cover-upload-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-1px);
        }

        .cover-upload-btn:active {
            transform: translateY(0);
        }

        #cover-photo-input {
            display: none;
        }

        .cover-placeholder {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            z-index: 2;
            pointer-events: none;
        }

        .cover-placeholder-icon {
            font-size: 48px;
            margin-bottom: 10px;
            opacity: 0.6;
        }

        .cover-placeholder-text {
            font-size: 16px;
            font-weight: 500;
        }

        .container-profile {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            min-height: calc(100vh - 340px);
            position: relative;
            border-radius: 12px 12px 0 0;
            margin-top: -50px;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
        }

        .profile-header {
            padding: 40px 40px 30px;
            border-bottom: 1px solid #e9ecef;
            position: relative;
        }

        .profile-avatar {
            position: absolute;
            top: -60px;
            left: 40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 6px solid white;
            object-fit: cover;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            z-index: 4;
        }

        .profile-info {
            margin-left: 140px;
            padding-top: 20px;
        }

        .profile-title {
            font-size: 32px;
            font-weight: 300;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .profile-email {
            color: #6c757d;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .view-profile-btn {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 8px 16px;
            border-radius: 6px;
            color: #495057;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .view-profile-btn:hover {
            background: #e9ecef;
            border-color: #adb5bd;
        }

        .content-area {
            padding: 40px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .section-subtitle {
            color: #6c757d;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.2s;
            background: white;
        }

        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(243, 189, 0, 0.1);
        }

        .form-input[readonly] {
            background: #f8f9fa;
            color: #6c757d;
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            background: #f8f9fa;
            cursor: pointer;
            font-size: 16px;
            color: #6c757d;
            transition: all 0.2s;
        }

        .file-input:hover {
            border-color: var(--primary);
            background: #fff9e6;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #e9ecef;
        }

        .btn-profile {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
        }

        .btn-profile-primary {
            background: var(--primary);
            color: var(--dark);
            border: 2px solid var(--primary);
        }

        .btn-profile-primary:hover {
            background: #e6a800;
            border-color: #e6a800;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(243, 189, 0, 0.3);
        }

        .btn-profile-secondary {
            background: #f8f9fa;
            color: #495057;
            border: 2px solid #dee2e6;
        }

        .btn-profile-secondary:hover {
            background: #e9ecef;
            border-color: #adb5bd;
        }

        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d1f2eb;
            color: #0c5460;
            border: 1px solid #b8e6d0;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f1aeb5;
        }

        @media (max-width: 768px) {
            .profile-header {
                padding: 20px;
                text-align: center;
            }

            .profile-avatar {
                position: relative;
                top: -40px;
                left: 50%;
                transform: translateX(-50%);
                margin-bottom: -40px;
            }

            .profile-info {
                margin-left: 0;
                padding-top: 0;
            }

            .content-area {
                padding: 20px;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid bg-dark text-light p-0">
        <div class="row gx-0 d-none d-lg-flex">
            <div class="col-lg-7 px-5 text-start">
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <small class="fa fa-map-marker-alt text-primary me-2"></small>
                    <small>Colombo, Sri Lanka</small>
                </div>
                <div class="h-100 d-inline-flex align-items-center">
                    <small class="far fa-clock text-primary me-2"></small>
                    <small>24/7 Online Access</small>
                </div>
            </div>
            <div class="col-lg-5 px-5 text-end">
                <div class="h-100 d-inline-flex align-items-center me-4">
                    <small class="fa fa-phone-alt text-primary me-2"></small>
                    <small>+94 77 123 4567</small>
                </div>
                <div class="h-100 d-inline-flex align-items-center">
                    <small class="fa fa-envelope text-primary me-2"></small>
                    <small>support@lankadriveprep.lk</small>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0 shadow-sm">
        <a href="index.html" class="navbar-brand d-flex align-items-center border-end px-4 px-lg-5">
            <h2 class="m-0"><i class="fa fa-car text-primary me-2"></i>LankaDrivePrep</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.html" class="nav-item nav-link">Home</a>
                <a href="about.html" class="nav-item nav-link">About</a>
                <a href="study-materials.html" class="nav-item nav-link">Study Materials</a>
                <a href="mcq-practice.html" class="nav-item nav-link">MCQ Practice</a>
                <a href="mock-exams.html" class="nav-item nav-link">Mock Exams</a>
                <a href="contact.html" class="nav-item nav-link">Contact</a>
                <a href="view_ads.php" class="nav-item nav-link">Advertisements</a>
                <a href="profile.php" class="nav-item nav-link active">My Profile</a>

                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">More</a>
                    <div class="dropdown-menu bg-light m-0">
                        <a href="image-evaluation.html" class="dropdown-item">Image Evaluation (AI)</a>
                        <a href="progress-tracker.html" class="dropdown-item">Progress Tracker</a>
                        <a href="gamification.html" class="dropdown-item">Gamification</a>
                        <a href="faq.html" class="dropdown-item">FAQ</a>
                        <a href="lankabot.html" class="dropdown-item">LankaBot Assistant</a>
                        <a href="404.html" class="dropdown-item">404 Page</a>
                    </div>
                </div>
            </div>

            
        </div>
    </nav>
    <div class="profile-content">
        <div class="header-gradient<?= $cover_photo ? ' has-cover' : '' ?>">
            <?php if ($cover_photo): ?>
                <img src="<?= htmlspecialchars($cover_photo) ?>" alt="Cover Photo" class="cover-photo">
            <?php else: ?>
                <div class="cover-placeholder">
                    <div class="cover-placeholder-icon">🖼️</div>
                    <div class="cover-placeholder-text">Add a cover photo</div>
                </div>
            <?php endif; ?>
            <div class="cover-overlay"></div>
            <button type="button" class="cover-upload-btn" onclick="document.getElementById('cover-photo-input').click()">
                <span>📷</span>
                <span><?= $cover_photo ? 'Change Cover' : 'Add Cover' ?></span>
            </button>
        </div>

        <div class="container-profile">
            <div class="profile-header">
                <?php if ($image): ?>
                    <img src="<?= htmlspecialchars($image) ?>" alt="Profile Image" class="profile-avatar">
                <?php else: ?>
                    <img src="default-avatar.png" alt="Profile Image" class="profile-avatar">
                <?php endif; ?>
                
                <div class="profile-info">
                    <h1 class="profile-title">Settings</h1>
                    <div class="profile-email"><?= htmlspecialchars($email) ?></div>
                    <a href="#" class="view-profile-btn">View profile</a>
                </div>
            </div>

            <div class="content-area">
                <h2 class="section-title">My details</h2>
                <p class="section-subtitle">Update your personal information and profile settings.</p>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?= $success_message ?></div>
                <?php endif; ?>
                <?php if ($error_message): ?>
                    <div class="alert alert-error"><?= $error_message ?></div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" id="profileForm">
                    <input type="file" id="cover-photo-input" name="cover_photo" accept="image/*" onchange="handleCoverPhotoUpload(this)">
                    
                    <div class="form-group">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" value="<?= htmlspecialchars($first_name) ?>" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" value="<?= htmlspecialchars($last_name) ?>" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" value="<?= htmlspecialchars($email) ?>" class="form-input" readonly>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone_number" value="<?= htmlspecialchars($phone) ?>" class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-textarea"><?= htmlspecialchars($address) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="<?= htmlspecialchars($dob) ?>" class="form-input">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Profile Image</label>
                        <input type="file" name="profile_image" accept="image/*" class="file-input">
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-profile btn-profile-primary">Update Profile</button>
                        <button type="button" class="btn-profile btn-profile-secondary" onclick="window.location.href='index.html'">Back to Home</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-light footer my-6 mb-0 py-6 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-4">Get In Touch</h4>
                    <h2 class="text-primary mb-4"><i class="fa fa-car text-white me-2"></i>LankaDrivePrep</h2>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Colombo, Sri Lanka</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+94 77 123 4567</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>support@lankadriveprep.lk</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Quick Links</h4>
                    <a class="btn btn-link" href="about.html">About Us</a>
                    <a class="btn btn-link" href="contact.html">Contact Us</a>
                    <a class="btn btn-link" href="study-materials.html">Study Materials</a>
                    <a class="btn btn-link" href="mcq-practice.html">MCQ Practice</a>
                    <a class="btn btn-link" href="mock-exams.html">Mock Exams</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Popular Links</h4>
                    <a class="btn btn-link" href="progress-tracker.html">Progress Tracker</a>
                    <a class="btn btn-link" href="gamification.html">Gamification</a>
                    <a class="btn btn-link" href="image-evaluation.html">Image Evaluation</a>
                    <a class="btn btn-link" href="lankabot.html">LankaBot Assistant</a>
                    <a class="btn btn-link" href="faq.html">FAQ</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Newsletter</h4>
                    <form action="">
                        <div class="input-group">
                            <input type="text" class="form-control p-3 border-0" placeholder="Your Email Address">
                            <button class="btn btn-primary">Sign Up</button>
                        </div>
                    </form>
                    <h6 class="text-white mt-4 mb-3">Follow Us</h6>
                    <div class="d-flex pt-2">
                        <a class="btn btn-square btn-outline-light me-1" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-square btn-outline-light me-1" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square btn-outline-light me-1" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-square btn-outline-light me-0" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid copyright text-light py-4 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a href="#">LankaDrivePrep</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                    <br>Distributed By: <a href="https://themewagon.com" target="_blank">ThemeWagon</a>
                </div>
            </div>
        </div>
    </div>
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <script src="js/main.js"></script>

    <script>
        function handleCoverPhotoUpload(input) {
            if (input.files && input.files[0]) {
                // Show loading state
                const uploadBtn = document.querySelector('.cover-upload-btn');
                const originalText = uploadBtn.innerHTML;
                uploadBtn.innerHTML = '<span>⏳</span><span>Uploading...</span>';
                uploadBtn.disabled = true;
                
                // Create FormData for just the cover photo
                const formData = new FormData();
                formData.append('cover_photo', input.files[0]);
                
                // Add current form values to maintain other data
                const form = document.getElementById('profileForm');
                const formElements = form.elements;
                for (let i = 0; i < formElements.length; i++) {
                    const element = formElements[i];
                    if (element.name && element.name !== 'cover_photo' && element.type !== 'file') {
                        formData.append(element.name, element.value);
                    }
                }
                
                // Submit via fetch for better UX
                fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(() => {
                    // Reload page to show new cover photo
                    window.location.reload();
                })
                .catch(error => {
                    console.error('Error:', error);
                    uploadBtn.innerHTML = originalText;
                    uploadBtn.disabled = false;
                    alert('Error uploading cover photo. Please try again.');
                });
            }
        }

        // Back to top functionality
        $(window).scroll(function () {
            if ($(this).scrollTop() > 300) {
                $('.back-to-top').fadeIn('slow');
            } else {
                $('.back-to-top').fadeOut('slow');
            }
        });
        $('.back-to-top').click(function () {
            $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
            return false;
        });
    </script>
</body>
</html>