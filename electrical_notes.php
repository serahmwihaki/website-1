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

// Check login & payment status
if (!isset($_SESSION['admission_number'])) {
    echo "Access Denied. Please log in.";
    exit;
}

$admission_number = $_SESSION['admission_number'];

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
  <title>Electrical Technician Notes</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 0;
      line-height: 1.8;
    }
    .container {
      max-width: 1000px;
      margin: 40px auto;
      background: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    h1 {
      color: #2c3e50;
      text-align: center;
    }
    h2 {
      color: #d9534f;
      margin-top: 40px;
      border-left: 6px solid #d9534f;
      padding-left: 15px;
    }
    h3 {
      color: #34495e;
      margin-top: 30px;
    }
    p, li {
      font-size: 17px;
      color: #333;
    }
    ul {
      padding-left: 25px;
    }
    iframe {
      margin: 25px 0;
      border-radius: 10px;
    }
    .img-diagram {
      display: block;
      max-width: 100%;
      margin: 20px auto;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .back-btn {
      margin-top: 50px;
      text-align: center;
    }
    .back-btn a {
      text-decoration: none;
      background-color: #5cb85c;
      color: white;
      padding: 12px 30px;
      border-radius: 6px;
      font-weight: bold;
      display: inline-block;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>📘 Electrical Technician Notes</h1>
  <p><strong>Student:</strong> <?= htmlspecialchars($row['name']) ?> | <strong>Admission No:</strong> <?= htmlspecialchars($admission_number) ?></p>

  <h2>1. Introduction to Electricity</h2>
  <p>Electricity is the flow of electric charge. It powers homes, industries, and infrastructure. As a technician, understanding the nature of electric current is foundational.</p>
  <ul>
    <li><strong>Voltage (V):</strong> Potential difference that drives current</li>
    <li><strong>Current (I):</strong> Flow of electrons (measured in amperes)</li>
    <li><strong>Resistance (R):</strong> Opposition to current (measured in ohms)</li>
  </ul>
  <img class="img-diagram" src="393edb57c329ee5c2eb953c7be7dfe74.jpg" alt="Ohm's Law Diagram">

  <h2>2. Ohm’s Law and Applications</h2>
  <p>Ohm’s Law defines the relationship between voltage, current, and resistance.</p>
  <p><strong>Formula:</strong> <code>V = I × R</code></p>
  <ul>
    <li>Used for circuit analysis and component sizing</li>
    <li>Helps determine power consumption: <code>P = V × I</code></li>
  </ul>

  <h2>3. Electrical Components</h2>
  <h3>Resistors</h3>
  <p>Limit current flow, often used in voltage dividers.</p>

  <h3>Capacitors</h3>
  <p>Store electrical energy temporarily and smoothen voltages.</p>

  <h3>Inductors</h3>
  <p>Store energy in magnetic fields, common in filters and transformers.</p>

  <h3>Diodes</h3>
  <p>Allow current to flow in one direction only. Essential for rectification.</p>

  <h3>Transistors</h3>
  <p>Act as switches or amplifiers in circuits.</p>

  <img class="img-diagram" src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2f/Electronic_components.svg/1200px-Electronic_components.svg.png" alt="Electronic Components Diagram">

  <h2>4. Types of Circuits</h2>
  <ul>
    <li><strong>Series Circuit:</strong> One path, current is the same throughout</li>
    <li><strong>Parallel Circuit:</strong> Multiple paths, voltage remains the same</li>
  </ul>

  <h2>5. Electrical Safety</h2>
  <ul>
    <li>Use insulated tools and wear gloves</li>
    <li>Never touch live wires with bare hands</li>
    <li>Understand fuse ratings and circuit breakers</li>
    <li>Test for voltage using a multimeter before starting work</li>
  </ul>

  <h2>6. Wiring & Schematic Diagrams</h2>
  <p>Technicians must read circuit schematics for diagnostics and installation.</p>
  <ul>
    <li>Symbols represent components (e.g., resistors, capacitors)</li>
    <li>Line diagrams show how devices are physically connected</li>
  </ul>
  <img class="img-diagram" src="https://www.researchgate.net/publication/323082424/figure/fig1/AS:614401099812865@1523473795552/Electrical-wiring-diagram-of-a-three-phase-motor.png" alt="Wiring Diagram Example">

  <h2>7. Power Distribution</h2>
  <ul>
    <li><strong>Single-phase:</strong> Used in households</li>
    <li><strong>Three-phase:</strong> Used in industrial motors and equipment</li>
    <li><strong>Transformers:</strong> Change voltage levels for transmission</li>
  </ul>

  <div class="back-btn">
    <a href="engineeringstudyonline.php">⬅ Back to Engineering Units</a>
  </div>
</div>

</body>
</html>
