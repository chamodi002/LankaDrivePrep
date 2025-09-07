<?php
// learner_dashboard.php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lankadriveprep_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Upload Study Material
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'upload_material') {
    $title = trim($_POST['material_title'] ?? '');
    $file = $_FILES['material_file'] ?? null;

    if ($title && $file && $file['error'] === UPLOAD_ERR_OK) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if ($mime === 'application/pdf') {
            $filename = uniqid() . '-' . basename($file['name']);
            $target = 'materials/' . $filename;
            if (move_uploaded_file($file['tmp_name'], $target)) {
                $stmt = $conn->prepare("INSERT INTO study_materials (title, filepath) VALUES (?, ?)");
                $stmt->bind_param("ss", $title, $target);
                $stmt->execute();
            header("Location: learner_login.php");

                exit;
            } else {
                $error = "Failed to save uploaded PDF.";
            }
        } else {
            $error = "Only PDF files allowed.";
        }
    } else {
        $error = "Title and PDF are required.";
    }
}

// Post Text Ad
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'post_text_ad') {
    $title = trim($_POST['text_ad_title'] ?? '');
    $content = trim($_POST['text_ad_content'] ?? '');
    if ($title && $content) {
        $stmt = $conn->prepare("INSERT INTO text_ads (title, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $content);
        $stmt->execute();
        header('Location: learner_dashboard.php');
        exit;
    } else {
        $error = "Title and content required.";
    }
}

// Upload Image Ad
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'upload_image_ad') {
    $file = $_FILES['image_ad_file'] ?? null;

    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (in_array($mime, $allowed)) {
            $filename = uniqid() . '-' . basename($file['name']);
            $target = 'uploads/' . $filename;
            if (move_uploaded_file($file['tmp_name'], $target)) {
                $stmt = $conn->prepare("INSERT INTO image_ads (filepath) VALUES (?)");
                $stmt->bind_param("s", $target);
                $stmt->execute();
                header('Location: learner_dashboard.php');
                exit;
            } else {
                $error = "Failed to save image.";
            }
        } else {
            $error = "Invalid image type.";
        }
    } else {
        $error = "Image required.";
    }
}

// Delete Entries
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strpos($_POST['action'], 'delete_') === 0) {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        if ($_POST['action'] === 'delete_material') {
            $res = $conn->query("SELECT filepath FROM study_materials WHERE id = $id");
            if ($row = $res->fetch_assoc()) {
                if (file_exists($row['filepath'])) unlink($row['filepath']);
            }
            $conn->query("DELETE FROM study_materials WHERE id = $id");
        } elseif ($_POST['action'] === 'delete_text_ad') {
            $conn->query("DELETE FROM text_ads WHERE id = $id");
        } elseif ($_POST['action'] === 'delete_image_ad') {
            $res = $conn->query("SELECT filepath FROM image_ads WHERE id = $id");
            if ($row = $res->fetch_assoc()) {
                if (file_exists($row['filepath'])) unlink($row['filepath']);
            }
            $conn->query("DELETE FROM image_ads WHERE id = $id");
        }
        header('Location: learner_dashboard.php');
        exit;
    }
}

// Fetch Data
$materials = $conn->query("SELECT * FROM study_materials ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$textAds = $conn->query("SELECT * FROM text_ads ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$imageAds = $conn->query("SELECT * FROM image_ads ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learner Dashboard - Lanka Drive Prep</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6f9;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px 15px;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            transition: all 0.3s ease;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 1.6rem;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            margin: 5px 0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            transition: 0.3s;
        }
        .sidebar a i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }

        /* Main content */
        .main-content {
            margin-left: 250px;
            padding: 30px;
            width: calc(100% - 250px);
            transition: all 0.3s ease;
        }

        .header {
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 2rem;
            color: #333;
        }
        .header p {
            color: #666;
        }
        .btn-view-ads {
            background: #667eea;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            margin-top: 10px;
            text-decoration: none;
        }
        .btn-view-ads:hover { background: #5a67d8; }

        /* Cards & Sections */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(330px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .card-header {
            display: flex; align-items: center; margin-bottom: 15px;
        }
        .card-header i { color: #667eea; margin-right: 10px; }
        .card-header h2 { font-size: 1.2rem; color: #333; }

        /* Forms */
        .form-group { margin-bottom: 15px; }
        label { font-weight: 500; display: block; margin-bottom: 5px; }
        .form-control {
            width: 100%; padding: 10px;
            border: 1px solid #ddd; border-radius: 6px;
        }
        .btn {
            display: inline-flex; align-items: center;
            padding: 10px 18px; border: none; border-radius: 6px;
            cursor: pointer; font-weight: 500;
        }
        .btn-primary {
            background: #667eea; color: white;
        }
        .btn-primary:hover { background: #5a67d8; }
        .btn-danger {
            background: #e53e3e; color: white;
            font-size: 13px; padding: 7px 12px;
            margin-left: 8px;
        }
        .btn-danger:hover { background: #c53030; }

        /* Content sections */
        .content-section {
            background: white; padding: 20px;
            border-radius: 12px; margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .content-header {
            display: flex; align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px; margin-bottom: 15px;
        }
        .content-header i { margin-right: 10px; color: #667eea; }
        .item-list { display: grid; gap: 12px; }
        .list-item {
            display: flex; justify-content: space-between;
            align-items: center; padding: 12px;
            background: #f8f9fa; border-radius: 8px;
        }
        .list-item:hover { background: #edf2f7; }
        .item-title { font-weight: 600; }
        .image-preview {
            width: 50px; height: 50px;
            border-radius: 6px; object-fit: cover;
            margin-right: 12px;
        }
        .empty-state { text-align: center; padding: 20px; color: #888; }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 200px; }
            .main-content { margin-left: 200px; width: calc(100% - 200px); }
        }
        @media (max-width: 600px) {
            .sidebar { position: fixed; width: 100%; height: auto; flex-direction: row; overflow-x: auto; }
            .main-content { margin-left: 0; width: 100%; margin-top: 80px; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2><i class="fas fa-car"></i> LankaDrive</h2>
        <a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="#materials"><i class="fas fa-book"></i> Study Materials</a>
        <a href="#textads"><i class="fas fa-ad"></i> Text Ads</a>
        <a href="#imageads"><i class="fas fa-images"></i> Image Ads</a>
        <a href="view_ads.php"><i class="fas fa-eye"></i> View Ads</a>
        <a href="Choose Portal.html"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-graduation-cap"></i> Learner Dashboard</h1>
            <p>Manage your study materials and advertisements</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error-message" style="background:#fed7d7;color:#742a2a;padding:10px;border-radius:6px;margin-bottom:15px;">
                <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Upload Forms -->
        <div class="dashboard-grid">
            <!-- Upload Study Material -->
            <div class="card">
                <div class="card-header"><i class="fas fa-upload"></i><h2>Upload Study Material</h2></div>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="upload_material">
                    <div class="form-group">
                        <label for="material_title">Title</label>
                        <input type="text" id="material_title" name="material_title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="material_file">PDF File</label>
                        <input type="file" id="material_file" name="material_file" class="form-control" accept="application/pdf" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-cloud-upload-alt"></i> Upload</button>
                </form>
            </div>

            <!-- Post Text Advertisement -->
            <div class="card">
                <div class="card-header"><i class="fas fa-edit"></i><h2>Post Text Advertisement</h2></div>
                <form method="post">
                    <input type="hidden" name="action" value="post_text_ad">
                    <div class="form-group">
                        <label for="text_ad_title">Ad Title</label>
                        <input type="text" id="text_ad_title" name="text_ad_title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="text_ad_content">Ad Content</label>
                        <textarea id="text_ad_content" name="text_ad_content" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-bullhorn"></i> Post Ad</button>
                </form>
            </div>

            <!-- Upload Image Advertisement -->
            <div class="card">
                <div class="card-header"><i class="fas fa-image"></i><h2>Upload Image Advertisement</h2></div>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="upload_image_ad">
                    <div class="form-group">
                        <label for="image_ad_file">Image File</label>
                        <input type="file" id="image_ad_file" name="image_ad_file" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-camera"></i> Upload</button>
                </form>
            </div>
        </div>

        <!-- Study Materials -->
        <div id="materials" class="content-section">
            <div class="content-header"><i class="fas fa-book"></i><h2>Study Materials</h2></div>
            <?php if (empty($materials)): ?>
                <div class="empty-state"><i class="fas fa-book-open"></i> No study materials uploaded yet.</div>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($materials as $material): ?>
                        <div class="list-item">
                            <div>
                                <a href="<?= htmlspecialchars($material['filepath']) ?>" target="_blank" class="item-title">
                                    <i class="fas fa-file-pdf" style="color:red;"></i> <?= htmlspecialchars($material['title']) ?>
                                </a>
                            </div>
                            <form method="post" style="display:inline">
                                <input type="hidden" name="action" value="delete_material">
                                <input type="hidden" name="id" value="<?= $material['id'] ?>">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this material?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Text Ads -->
        <div id="textads" class="content-section">
            <div class="content-header"><i class="fas fa-ad"></i><h2>Text Advertisements</h2></div>
            <?php if (empty($textAds)): ?>
                <div class="empty-state"><i class="fas fa-bullhorn"></i> No text ads posted yet.</div>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($textAds as $ad): ?>
                        <div class="list-item">
                            <div>
                                <div class="item-title"><?= htmlspecialchars($ad['title']) ?></div>
                                <div><?= htmlspecialchars($ad['content']) ?></div>
                            </div>
                            <form method="post">
                                <input type="hidden" name="action" value="delete_text_ad">
                                <input type="hidden" name="id" value="<?= $ad['id'] ?>">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this ad?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Image Ads -->
        <div id="imageads" class="content-section">
            <div class="content-header"><i class="fas fa-images"></i><h2>Image Advertisements</h2></div>
            <?php if (empty($imageAds)): ?>
                <div class="empty-state"><i class="fas fa-camera"></i> No image ads uploaded yet.</div>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($imageAds as $img): ?>
                        <div class="list-item">
                            <img src="<?= htmlspecialchars($img['filepath']) ?>" class="image-preview">
                            <div>
                                <div class="item-title">Image Advertisement</div>
                                <small>Uploaded: <?= date('M j, Y', strtotime($img['created_at'] ?? 'now')) ?></small>
                            </div>
                            <form method="post">
                                <input type="hidden" name="action" value="delete_image_ad">
                                <input type="hidden" name="id" value="<?= $img['id'] ?>">
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this image?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
