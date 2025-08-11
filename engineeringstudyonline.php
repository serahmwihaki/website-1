<?php
session_start();

// DB connection
$host = "localhost";
$user = "root";
$password = "";
$db = "norda_institute";

$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check login and payment
if (!isset($_SESSION['admission_number'])) {
    echo "Access Denied. Please log in.";
    exit;
}

$admission = $_SESSION['admission_number'];

$query = "
    SELECT s.name, s.department, p.status 
    FROM students s 
    JOIN payments p ON s.admission_number = p.admission_number 
    WHERE s.admission_number = ?
    LIMIT 1
";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $admission);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Student not found.";
    exit;
}

$row = $result->fetch_assoc();

if (strtolower($row['status']) !== 'paid') {
    echo "Access Denied. You must pay your full fees to access this content.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Engineering Study Online</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f7fa;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 960px;
      margin: 60px auto;
      padding: 30px;
      background-color: #ffffff;
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    }

    h1 {
      color: #2c3e50;
      text-align: center;
      margin-bottom: 30px;
    }

    .student-info {
      text-align: center;
      margin-bottom: 20px;
    }

    .student-info p {
      font-size: 16px;
      margin: 5px;
    }

    .units {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 20px;
    }

    .unit-card {
      background-color: #e9f2fc;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      transition: 0.3s;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .unit-card:hover {
      background-color: #d1e7fd;
      box-shadow: 0 6px 14px rgba(0,0,0,0.1);
    }

    .unit-card a {
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
      font-size: 18px;
    }

    .unit-card a:hover {
      text-decoration: underline;
    }

    .logout {
      text-align: center;
      margin-top: 30px;
    }

    .logout a {
      color: #dc3545;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Engineering Study Online</h1>

  <div class="student-info">
    <p><strong>Student:</strong> <?= htmlspecialchars($row['name']) ?></p>
    <p><strong>Admission No:</strong> <?= htmlspecialchars($admission) ?></p>
    <p><strong>Status:</strong> <?= ucfirst($row['status']) ?></p>
  </div>

  <div class="units">
    <div class="unit-card">
      <a href="electrical_notes.php" target="_blank">⚡ Electrical Technician</a>
    </div>
    <div class="unit-card">
      <a href="mechanical_notes.php" target="_blank">⚙️ Mechanical Engineer Assistant</a>
    </div>
    <div class="unit-card">
      <a href="site_supervisor_notes.php" target="_blank">🏗️ Site Supervisor</a>
    </div>
    <div class="unit-card">
      <a href="civil_notes.php" target="_blank">🧱 Civil Engineering Assistant</a>
    </div>
    <div class="unit-card">
      <a href="maintenance_notes.php" target="_blank">🔧 Maintenance Technician</a>
    </div>
  </div>

  <div class="logout">
    <p><a href="programs.php">🚪back to programs</a></p>
  </div>
</div>

</body>
</html>
