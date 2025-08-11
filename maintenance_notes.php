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

// Validate session
if (!isset($_SESSION['admission_number'])) {
    echo "Access Denied. Please log in.";
    exit;
}

$admission_number = $_SESSION['admission_number'];

// Check student info and payment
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
    echo "Access Denied. Please complete your fee payment to continue.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Maintenance Technician Notes</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f2f4f8;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
      background: #ffffff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      color: #2c3e50;
    }

    h2 {
      color: #0066cc;
      margin-top: 40px;
      border-left: 6px solid #0066cc;
      padding-left: 15px;
    }

    h3 {
      color: #333;
      margin-top: 25px;
    }

    p, li {
      font-size: 17px;
      line-height: 1.6;
      color: #444;
    }

    ul {
      margin-left: 20px;
    }

    iframe {
      width: 100%;
      height: 400px;
      border-radius: 10px;
      margin-top: 30px;
    }

    .back-btn {
      text-align: center;
      margin-top: 50px;
    }

    .back-btn a {
      text-decoration: none;
      background-color: #0066cc;
      color: white;
      padding: 12px 25px;
      border-radius: 6px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>🛠️ Maintenance Technician Notes</h1>
  <p><strong>Student:</strong> <?= htmlspecialchars($row['name']) ?> | 
     <strong>Admission No:</strong> <?= htmlspecialchars($admission_number) ?></p>

  <h2>1. Role of a Maintenance Technician</h2>
  <p>Maintenance technicians are responsible for ensuring machinery, equipment, and systems operate efficiently and safely. Their work spans electrical, mechanical, HVAC, and hydraulic systems across industrial and residential settings.</p>

  <h2>2. Types of Maintenance</h2>
  <ul>
    <li><strong>Preventive Maintenance:</strong> Regular inspections to prevent failure</li>
    <li><strong>Corrective Maintenance:</strong> Fixing systems after a fault occurs</li>
    <li><strong>Predictive Maintenance:</strong> Using sensors and monitoring tools to detect early signs of failure</li>
  </ul>

  <h2>3. Tools and Equipment</h2>
  <p>Technicians must be skilled in using:</p>
  <ul>
    <li>Multimeter for electrical testing</li>
    <li>Wrenches, pliers, screwdrivers, torque tools</li>
    <li>Lubrication and alignment tools</li>
    <li>Diagnostic software (for PLCs and HVAC systems)</li>
  </ul>

  <h2>4. Electrical Maintenance</h2>
  <ul>
    <li>Checking continuity and insulation resistance</li>
    <li>Replacing circuit breakers, fuses, and switches</li>
    <li>Wiring diagrams interpretation</li>
    <li>Basic motor control and starter circuits</li>
  </ul>

  <h2>5. Mechanical Maintenance</h2>
  <p>Topics include:</p>
  <ul>
    <li>Bearings, shafts, and couplings</li>
    <li>Vibration analysis and shaft alignment</li>
    <li>Belt tensioning and pulley maintenance</li>
    <li>Gearboxes and lubrication systems</li>
  </ul>

  <h2>6. Safety Standards</h2>
  <ul>
    <li>Lockout/Tagout procedures</li>
    <li>PPE (Personal Protective Equipment)</li>
    <li>Electrical safety protocols</li>
    <li>Fire and hazard control</li>
  </ul>

  <h2>🎥 Training Video: Industrial Maintenance Basics</h2>
  <iframe src="https://www.youtube.com/embed/2cSCFJbMZ7k"
          title="Industrial Maintenance Technician Training"
          allowfullscreen></iframe>

  <div class="back-btn">
    <a href="engineeringstudyonline.php">⬅ Back to Engineering Units</a>
  </div>
</div>

</body>
</html>
