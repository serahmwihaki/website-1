<?php 
session_start();

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "norda_institute";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if student is logged in
if (!isset($_SESSION['admission_number'])) {
    echo "Access Denied. Please log in first.";
    exit;
}

$admission_number = $_SESSION['admission_number'];

// Fetch student and payment info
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

// Department and payment validation
if (strtolower($row['department']) !== 'ict') {
    echo "Access Denied. This page is only for ICT students.";
    exit;
}

if (strtolower($row['status']) !== 'paid') {
    echo "Access Denied. You must pay your full fees to access online study.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Study Online - ICT Program</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 900px;
      margin: 60px auto;
      padding: 30px;
      background-color: #fff;
      border-left: 8px solid #d9534f;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    h1 {
      color: #d9534f;
      text-align: center;
      margin-bottom: 20px;
    }

    .student-info {
      text-align: center;
      margin-bottom: 20px;
    }

    .student-info p {
      font-size: 16px;
      margin: 5px;
    }

    .success-message {
      color: green;
      font-size: 18px;
      text-align: center;
      margin-bottom: 20px;
    }

    .unit-link {
      display: block;
      text-decoration: none;
      background-color: #f9f9f9;
      padding: 15px 20px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 18px;
      font-weight: bold;
      color: #333;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      transition: background-color 0.3s;
    }

    .unit-link:hover {
      background-color: #eef3f7;
    }

    .unit-link span {
      display: inline-block;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Welcome to ICT Online Learning</h1>

  <div class="student-info">
    <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
    <p><strong>Admission No:</strong> <?= htmlspecialchars($admission_number) ?></p>
    <p><strong>Status:</strong> <?= ucfirst($row['status']) ?></p>
  </div>

  <div class="success-message">Access granted. You are eligible to study online.</div>

  <a href="web_developer.php" class="unit-link"><span>Web Developer</span></a>
  <a href="network_admin.php" class="unit-link"><span>Network Administrator</span></a>
  <a href="it_support.php" class="unit-link"><span>IT Support Technician</span></a>
  <a href="cybersecurity.php" class="unit-link"><span>Cybersecurity Specialist</span></a>
  <a href="database_admin.php" class="unit-link"><span>Database Administrator</span></a>

</div>

</body>
</html>
