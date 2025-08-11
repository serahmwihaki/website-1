<?php
session_start();

// DB connection
$host = "localhost";
$user = "root";
$password = "";
$database = "norda_institute";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Auth check
if (!isset($_SESSION['admission_number'])) {
    echo "Access Denied. Please log in first.";
    exit;
}

$admission_number = $_SESSION['admission_number'];

// Fetch user info
$sql = "
    SELECT s.name, s.department, p.status 
    FROM students s
    JOIN payments p ON s.admission_number = p.admission_number
    WHERE s.admission_number = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $admission_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Student record not found.";
    exit;
}

$row = $result->fetch_assoc();

if (strtolower($row['department']) !== 'ict') {
    echo "Access Denied. This page is for ICT students only.";
    exit;
}

if (strtolower($row['status']) !== 'paid') {
    echo "Access Denied. Please pay your fees to access online learning.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Database Administrator Course</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      margin: 0;
      background: #f4f6f9;
      padding: 40px;
    }

    .container {
      max-width: 900px;
      margin: auto;
      background: white;
      border-radius: 12px;
      padding: 40px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    h1 {
      color: #007bff;
      font-size: 28px;
      text-align: center;
      margin-bottom: 30px;
    }

    .course-description {
      font-size: 16px;
      line-height: 1.6;
      color: #444;
      margin-bottom: 30px;
    }

    iframe {
      width: 100%;
      height: 400px;
      border: none;
      border-radius: 8px;
      margin-bottom: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      justify-content: center;
      margin-top: 20px;
    }

    .btn {
      background: #007bff;
      color: white;
      text-decoration: none;
      padding: 12px 20px;
      border-radius: 8px;
      font-weight: bold;
      transition: 0.3s ease;
    }

    .btn:hover {
      background: #0056b3;
    }

    .section {
      margin-top: 40px;
    }

    .section h2 {
      color: #007bff;
      margin-bottom: 10px;
    }

    .notes {
      margin-top: 10px;
      text-align: center;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>📊 Database Administrator</h1>

  <div class="course-description">
    <p>As a <strong>Database Administrator (DBA)</strong>, your role is to manage, optimize, and secure databases for storing and retrieving structured information.</p>
    <p>In this unit, you will:</p>
    <ul>
      <li>Understand database architecture and relational models</li>
      <li>Write and optimize SQL queries</li>
      <li>Design, normalize, and backup MySQL databases</li>
      <li>Ensure data security, indexing, and access control</li>
    </ul>
  </div>

  <div class="section">
    <h2>🎬 Video Tutorial</h2>
    <iframe src="https://www.youtube.com/embed/h0nxCDiD-zg" 
            title="Database Tutorial for Beginners"
            allowfullscreen>
    </iframe>
  </div>


  <div class="buttons">
 
    <a class="btn" href="ictstudyonline.php">⬅ Back to ict units</a>
  </div>
</div>

</body>
</html>
