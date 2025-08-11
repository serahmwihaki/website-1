<?php
session_start();

// Check login
if (!isset($_SESSION['admission_number'])) {
    echo "Access Denied. Please log in.";
    exit;
}

$uploadSuccess = "";
$uploadError = "";

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admission = $_SESSION['admission_number'];
    $targetDir = "uploads/";

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $filename = basename($_FILES["assignment"]["name"]);
    $targetFile = $targetDir . $admission . "_" . time() . "_" . $filename;

    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['pdf', 'docx', 'zip', 'rar'];

    if ($_FILES["assignment"]["size"] > 5000000) {
        $uploadError = "File size must be less than 5MB.";
    } elseif (!in_array($fileType, $allowedTypes)) {
        $uploadError = "Only PDF, DOCX, ZIP, and RAR files are allowed.";
    } else {
        if (move_uploaded_file($_FILES["assignment"]["tmp_name"], $targetFile)) {
            $uploadSuccess = "✅ Assignment uploaded successfully.";
        } else {
            $uploadError = "❌ Failed to upload the file.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload Assignment</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fb;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 600px;
      margin: 60px auto;
      padding: 40px;
      background-color: white;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      color: #d9534f;
      margin-bottom: 30px;
    }

    .form-group {
      margin-bottom: 25px;
    }

    input[type="file"] {
      display: block;
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
      background-color: #fafafa;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #007bff;
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background-color: #0056b3;
    }

    .message {
      margin-top: 20px;
      text-align: center;
      font-size: 16px;
      font-weight: bold;
    }

    .success {
      color: green;
    }

    .error {
      color: red;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>📤 Upload Your Assignment</h2>

  <form method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label for="assignment">Choose file (PDF, DOCX, ZIP, RAR):</label>
      <input type="file" name="assignment" id="assignment" required>
    </div>

    <button type="submit">Upload Assignment</button>

    <?php if ($uploadSuccess): ?>
      <p class="message success"><?= htmlspecialchars($uploadSuccess) ?></p>
    <?php elseif ($uploadError): ?>
      <p class="message error"><?= htmlspecialchars($uploadError) ?></p>
    <?php endif; ?>
  </form>
</div>
<div style="text-align: center; margin-top: 30px;">
  <a href="web_developer.php" style="
    display: inline-block;
    padding: 10px 20px;
    background-color: #6c757d;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    transition: background 0.3s;
  " onmouseover="this.style.backgroundColor='#5a6268'" onmouseout="this.style.backgroundColor='#6c757d'">
    ← Back to Full Stack Web Developer

  </a>
</div>


</body>
</html>
