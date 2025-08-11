<?php
session_start();

// Check login
if (!isset($_SESSION['admission_number'])) {
    echo "Access Denied. Please log in.";
    exit;
}

$name = $_SESSION['name'] ?? 'Student';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Web Developer Course - Full Stack</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f0f4f8;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 960px;
      margin: 40px auto;
      background: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    }

    h1 {
      color: #dc3545;
      text-align: center;
      margin-bottom: 10px;
    }

    h2 {
      color: #333;
      margin-top: 30px;
      border-bottom: 2px solid #eee;
      padding-bottom: 10px;
    }

    p, li {
      font-size: 16px;
      color: #444;
    }

    ul {
      padding-left: 20px;
    }

    .video-container {
      position: relative;
      padding-bottom: 56.25%;
      height: 0;
      overflow: hidden;
      margin-top: 20px;
    }

    .video-container iframe {
      position: absolute;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      border: none;
    }

    .progress {
      height: 25px;
      background-color: #e9ecef;
      border-radius: 8px;
      overflow: hidden;
      margin-top: 10px;
    }

    .progress-bar {
      height: 100%;
      width: 60%;
      background-color: #28a745;
      color: white;
      text-align: center;
      line-height: 25px;
    }

    .section {
      margin-bottom: 40px;
    }

    .btn {
      display: inline-block;
      padding: 10px 15px;
      background-color: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      margin-top: 10px;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    .upload-form input[type="file"] {
      margin-top: 10px;
    }

    .badge {
      background-color: #ffc107;
      color: #212529;
      padding: 15px;
      text-align: center;
      border-radius: 10px;
      font-weight: bold;
      font-size: 16px;
    }

    footer {
      text-align: center;
      margin-top: 40px;
      font-size: 14px;
      color: #999;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Full Stack Web Developer</h1>
  <p style="text-align: center;">Welcome, <?= htmlspecialchars($name) ?>! Let's start building modern web applications.</p>

  <div class="section">
    <h2>📚 Course Overview</h2>
    <p>This unit introduces you to both front-end and back-end technologies, making you a versatile Full Stack Web Developer.</p>
    <ul>
      <li><strong>Frontend:</strong> HTML, CSS, JavaScript</li>
      <li><strong>Backend:</strong> PHP, MySQL</li>
      <li><strong>Tools:</strong> VS Code, Git, XAMPP, Browser Dev Tools</li>
    </ul>
  </div>
  <div style="text-align: center; margin: 30px 0;">
  <h2 style="color: #d9534f;">Web Development Stack Overview</h2>
  <img 
    src="76363c32c398e3bfdbbce4b4644fc317.jpg" 
    alt="Web Development Stack" 
    style="max-width: 100%; height: auto; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); margin: 20px 0;"
  >
  <p style="font-size: 16px; color: #333;">
    This image explains the roles of Frontend, Backend, and Full-Stack developers.<br>
    A Full Stack Developer handles both client-side and server-side development, using technologies like HTML, CSS, JavaScript, PHP, and MySQL.
  </p>
</div>

  <div class="section">
    <h2>🎥 Tutorial: Beginner Full Stack</h2>
    <div class="video-container">
      <iframe src="https://www.youtube.com/embed/Q33KBiDriJY" title="Web Dev Tutorial" allowfullscreen></iframe>
    </div>
  </div>

  <div class="section">
    <h2>✅ Your Progress</h2>
    <div class="progress">
      <div class="progress-bar">60% Complete</div>
    </div>
  </div>

  <div class="section">
    <h2>📄 Download Notes</h2>
    <p>Get a summary of the course for offline reading:</p>
    <a class="btn" href="web_development_basics.html" download>📥 Download PDF</a>
  </div>

<div class="section">
  <h2>🧠 Quick Quiz</h2>
  <p>Test your understanding of Web Development basics (HTML, CSS, JS, PHP).</p>
  <a class="btn" href="quiz_webdev.php">🎯 Take Quiz Now</a>
</div>

<div class="section">
  <h2>📤 Assignment Submission</h2>
  <form class="upload-form" action="upload_assignment.php" method="POST" enctype="multipart/form-data">
    <label>Upload your completed assignment (PDF, ZIP):</label><br>
    <input type="file" name="assignment" required>
    <br><br>
    <button type="submit" class="btn">Submit Assignment</button>
  </form>
</div>
  <div class="section badge">
    🏅 Badge Unlocked: Web Development Beginner
  </div>

  <div class="section" style="text-align: center;">
    <a href="ictstudyonline.php" class="btn" style="background-color: #6c757d;">⬅ Back to ICT Units</a>
  </div>
</div>

<footer>
  &copy; <?= date("Y") ?> Norda Institute | ICT Department
</footer>

</body>
</html>
