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

// Validate login
if (!isset($_SESSION['admission_number'])) {
    echo "Access Denied. Please log in.";
    exit;
}

$admission_number = $_SESSION['admission_number'];

// Validate department and payment
$sql = "SELECT s.name, s.department, p.status 
        FROM students s 
        JOIN payments p ON s.admission_number = p.admission_number 
        WHERE s.admission_number = ? LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $admission_number);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Student record not found.";
    exit;
}

$row = $result->fetch_assoc();

if (strtolower($row['department']) !== 'engineering') {
    echo "Access Denied. This page is only for Engineering students.";
    exit;
}

if (strtolower($row['status']) !== 'paid') {
    echo "Access Denied. You must pay your full fees to access the content.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Site Supervisor Notes</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
      background: #ffffff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
    }

    h1 {
      color: #2c3e50;
      text-align: center;
    }

    h2 {
      color: #2980b9;
      border-left: 6px solid #2980b9;
      padding-left: 15px;
      margin-top: 40px;
    }

    h3 {
      color: #34495e;
      margin-top: 30px;
    }

    p, li {
      font-size: 17px;
      color: #2f2f2f;
    }

    ul {
      padding-left: 25px;
    }

    iframe {
      margin: 30px 0;
      border-radius: 10px;
    }

    .img-diagram {
      max-width: 100%;
      margin: 20px auto;
      display: block;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .back-btn {
      margin-top: 50px;
      text-align: center;
    }

    .back-btn a {
      background-color: #3498db;
      color: white;
      padding: 12px 28px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>🏗️ Site Supervisor Notes</h1>
  <p><strong>Student:</strong> <?= htmlspecialchars($row['name']) ?> | <strong>Admission No:</strong> <?= htmlspecialchars($admission_number) ?></p>

  <h2>1. Introduction to Site Supervision</h2>
  <p>A site supervisor plays a critical role in ensuring that construction projects are executed efficiently, safely, and within regulations. They act as the bridge between site workers and project managers or engineers.</p>

  <h2>2. Roles and Responsibilities</h2>
  <ul>
    <li>Monitoring on-site activities and workers</li>
    <li>Ensuring compliance with building codes and safety standards</li>
    <li>Managing subcontractors and daily site progress</li>
    <li>Handling materials and equipment logistics</li>
    <li>Reporting issues to senior engineers or project managers</li>
  </ul>

  <h2>3. Safety Management</h2>
  <p>Site supervisors must enforce occupational safety regulations and practices:</p>
  <ul>
    <li>Use of personal protective equipment (PPE)</li>
    <li>Safety signage and hazard identification</li>
    <li>Fire prevention and first aid readiness</li>
    <li>Accident and incident reporting</li>
  </ul>
  <img class="img-diagram" src="7c1c3f1c0c76c9aa81490c0ec0c90b47.jpg" alt="Site Safety Supervisor">

  <h2>4. Site Documentation & Communication</h2>
  <p>Accurate record-keeping is crucial:</p>
  <ul>
    <li>Daily logs and checklists</li>
    <li>Progress reports</li>
    <li>Labor records and material delivery logs</li>
    <li>Verbal and written communication with teams</li>
  </ul>

  <h2>5. Quality Assurance & Inspections</h2>
  <p>Supervisors inspect work for quality and conformity to design/specs:</p>
  <ul>
    <li>Ensure correct techniques and materials are used</li>
    <li>Monitor concrete curing, welding joints, plumbing, etc.</li>
    <li>Coordinate with quality control officers or engineers</li>
  </ul>

  <div class="back-btn">
    <a href="engineeringstudyonline.php">⬅ Back to Engineering Units</a>
  </div>
</div>

</body>
</html>
