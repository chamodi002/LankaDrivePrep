<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) { mkdir($uploadDir, 0777, true); }

    $tmpName = $_FILES['image']['tmp_name'];
    $name = basename($_FILES['image']['name']);
    $dest = $uploadDir . $name;

    if (move_uploaded_file($tmpName, $dest)) {
        // Run Python predictor
        $python = 'python'; // or 'py' on Windows if configured
        $script = __DIR__ . '/predict.py';
        $cmd = escapeshellcmd("$python \"$script\" \"$dest\"");
        $output = shell_exec($cmd);
        $result = json_decode($output, true);

        if (isset($result['success']) && $result['success']) {
            $prediction = htmlspecialchars($result['prediction']);
            $prob = isset($result['probability']) ? round($result['probability']*100, 2)."%" : "N/A";
            echo "<h3>Prediction: $prediction</h3>";
            echo "<p>Confidence: $prob</p>";
            echo "<img src='uploads/".htmlspecialchars($name)."' style='max-width:300px;display:block;margin-top:10px;'/>";
        } else {
            $err = htmlspecialchars($result['error'] ?? 'Unknown error');
            echo "<p style='color:red'>Error: $err</p>";
        }
    } else {
        echo "<p style='color:red'>Upload failed</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Image Predictor</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css"/>
</head>
<body class="p-4">
  <div class="container">
    <h2 class="mb-3">Upload an image to predict</h2>
    <form method="POST" enctype="multipart/form-data" class="mb-4">
      <input type="file" name="image" accept="image/*" class="form-control mb-3" required />
      <button class="btn btn-primary">Predict</button>
    </form>
  </div>
</body>
</html>
