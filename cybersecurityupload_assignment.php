<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $uploadDir = "assignments/";
  $filename = basename($_FILES["assignment"]["name"]);
  $targetFile = $uploadDir . $filename;

  // Create folder if not exists
  if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
  }

  if (move_uploaded_file($_FILES["assignment"]["tmp_name"], $targetFile)) {
    $message = "✅ Assignment uploaded successfully!";
  } else {
    $message = "❌ There was an error uploading your assignment.";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Upload Assignment</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
      padding: 50px;
      text-align: center;
    }

    .upload-box {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      display: inline-block;
    }

    h2 {
      color: #c0392b;
    }

    .message {
      margin-top: 20px;
      font-weight: bold;
      color: green;
    }

    input[type="file"] {
      padding: 10px;
      margin-top: 15px;
    }

    .btn {
      margin-top: 20px;
      padding: 12px 25px;
      background-color: #27ae60;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .btn:hover {
      background-color: #1e8449;
    }
  </style>
</head>
<body>

  <div class="upload-box">
    <h2>📤 Upload Your Assignment</h2>
    <form method="post" enctype="multipart/form-data">
      <input type="file" name="assignment" required><br>
      <button class="btn" type="submit">Upload</button>
    </form>

    <?php if ($message): ?>
      <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
  </div>

</body>
</html>
