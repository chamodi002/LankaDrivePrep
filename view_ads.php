<?php
// view_ads.php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lankadriveprep_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Data
$textAds = $conn->query("SELECT * FROM text_ads ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$imageAds = $conn->query("SELECT * FROM image_ads ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Advertisements - Lanka Drive Prep</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .header {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            border-bottom: 2px solid #f1f3f4;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
            color: #667eea;
        }

        .header p {
            font-size: 1.1rem;
            color: #555;
        }

        .content-section {
            margin-bottom: 30px;
        }

        .content-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        }

        .content-header i {
            font-size: 1.5rem;
            margin-right: 10px;
            color: #667eea;
        }

        .content-header h2 {
            color: #333;
            font-size: 1.4rem;
        }

        .item-list {
            display: grid;
            gap: 15px;
        }

        .list-item {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between; /* To push button to the right */
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .item-content {
            flex: 1;
            margin-right: 15px; /* Space between content and button */
        }

        .item-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .item-description {
            color: #666;
            font-size: 14px;
        }

        .image-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 15px;
            border: 2px solid #e9ecef;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
            background: #f2f2f2;
            border-radius: 10px;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #6c757d;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s ease;
        }

        .back-link:hover {
            background: #5a6268;
        }

        .view-button {
            background: #667eea;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background 0.3s ease;
        }

        .view-button:hover {
            background: #5a68e0;
        }

        /* Modal Styles */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1000; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0,0,0,0.6); /* Black w/ opacity */
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            width: 80%;
            max-width: 600px;
            position: relative;
            animation: fadeIn 0.3s;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            color: #667eea;
            font-size: 1.5rem;
        }

        .close-button {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close-button:hover,
        .close-button:focus {
            color: #333;
            text-decoration: none;
        }

        .modal-body {
            font-size: 1.1rem;
            color: #444;
            line-height: 1.6;
            word-wrap: break-word; /* Ensure long words break */
        }

        .modal-body img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
            border-radius: 8px;
            margin-top: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-ad"></i> Current Advertisements</h1>
            <p>Check out the latest promotions and announcements.</p>
        </div>

        <div class="content-section">
            <div class="content-header">
                <i class="fas fa-bullhorn"></i>
                <h2>Text Advertisements</h2>
            </div>
            <?php if (empty($textAds)): ?>
                <div class="empty-state">
                    <i class="fas fa-search-dollar"></i>
                    <p>No text advertisements available at the moment.</p>
                </div>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($textAds as $ad): ?>
                        <div class="list-item">
                            <div class="item-content">
                                <div class="item-title"><?= htmlspecialchars($ad['title']) ?></div>
                                <div class="item-description"><?= htmlspecialchars(substr($ad['content'], 0, 100)) ?><?= (strlen($ad['content']) > 100) ? '...' : '' ?></div>
                            </div>
                            <button class="view-button" onclick="openTextModal('<?= htmlspecialchars(addslashes($ad['title'])) ?>', '<?= htmlspecialchars(addslashes($ad['content'])) ?>')">View</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="content-section">
            <div class="content-header">
                <i class="fas fa-images"></i>
                <h2>Image Advertisements</h2>
            </div>
            <?php if (empty($imageAds)): ?>
                <div class="empty-state">
                    <i class="fas fa-image"></i>
                    <p>No image advertisements available at the moment.</p>
                </div>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($imageAds as $img): ?>
                        <div class="list-item">
                            <img src="<?= htmlspecialchars($img['filepath']) ?>" alt="Advertisement" class="image-preview">
                            <div class="item-content">
                                <div class="item-title">Image Advertisement</div>
                                <div class="item-description">Uploaded: <?= date('M j, Y', strtotime($img['created_at'] ?? 'now')) ?></div>
                            </div>
                            <button class="view-button" onclick="openImageModal('<?= htmlspecialchars(addslashes($img['filepath'])) ?>')">View</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <a href="index.html" class="back-link"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div id="adModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"></h3>
                <span class="close-button" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body" id="modalBody">
                </div>
        </div>
    </div>

    <script>
        const adModal = document.getElementById('adModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalBody = document.getElementById('modalBody');

        function openTextModal(title, content) {
            modalTitle.textContent = title;
            modalBody.innerHTML = `<p>${content}</p>`;
            adModal.style.display = 'flex'; // Use flex to center
        }

        function openImageModal(filepath) {
            modalTitle.textContent = 'Image Advertisement';
            modalBody.innerHTML = `<img src="${filepath}" alt="Advertisement Image">`;
            adModal.style.display = 'flex'; // Use flex to center
        }

        function closeModal() {
            adModal.style.display = 'none';
            modalTitle.textContent = '';
            modalBody.innerHTML = '';
        }

        // Close the modal if the user clicks anywhere outside of the modal-content
        window.onclick = function(event) {
            if (event.target == adModal) {
                closeModal();
            }
        }
    </script>
</body>
</html>