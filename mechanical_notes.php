<?php
session_start();

// Database Connection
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
  <title>Mechanical Engineering Assistant Notes</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f7f9;
      margin: 0;
      padding: 0;
      line-height: 1.7;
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
      color: #d35400;
      margin-top: 40px;
      border-left: 6px solid #d35400;
      padding-left: 15px;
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
      background-color: #27ae60;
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
  <h1>🔧 Mechanical Engineering Assistant Notes</h1>
  <p><strong>Student:</strong> <?= htmlspecialchars($row['name']) ?> | <strong>Admission No:</strong> <?= htmlspecialchars($admission_number) ?></p>

  <h2>1. Introduction to Mechanical Engineering</h2>
  <p>Mechanical engineering is the application of physics and material science for analysis, design, manufacturing, and maintenance of mechanical systems. It's one of the oldest and broadest branches of engineering.</p>
  <ul>
    <li>Deals with forces, motion, and energy</li>
    <li>Applies principles of thermodynamics, mechanics, and materials science</li>
    <li>Used in automotive, aerospace, manufacturing, robotics, etc.</li>
  </ul>

  <h2>2. Mechanics: Statics and Dynamics</h2>
  <h3>Statics</h3>
  <p>Study of bodies at rest or moving at constant velocity. Key concepts include:</p>
  <ul>
    <li>Equilibrium of forces</li>
    <li>Free body diagrams (FBD)</li>
    <li>Moments and torque</li>
  </ul>

  <h3>Dynamics</h3>
  <p>Concerned with objects in motion and the forces that cause them.</p>
  <ul>
    <li>Newton's laws of motion</li>
    <li>Linear and rotational motion</li>
    <li>Kinetic and potential energy</li>
  </ul>
  <img class="img-diagram" src="https://www.learnmechanical.com/wp-content/uploads/2022/01/FBD-diagram.jpg" alt="Free Body Diagram Example">

  <h2>3. Thermodynamics Basics</h2>
  <p>Thermodynamics deals with heat, work, temperature, and energy transformations. Important laws include:</p>
  <ul>
    <li><strong>First Law:</strong> Conservation of energy</li>
    <li><strong>Second Law:</strong> Entropy and direction of energy flow</li>
    <li><strong>Third Law:</strong> Absolute zero temperature</li>
  </ul>

  <h2>4. Materials & Strength of Materials</h2>
  <p>Understanding material behavior is crucial in designing durable and safe mechanical systems.</p>
  <ul>
    <li>Stress, strain, elasticity, plasticity</li>
    <li>Types of materials: metals, polymers, composites</li>
    <li>Material failure: fatigue, fracture, creep</li>
  </ul>

  <h2>5. Manufacturing Processes</h2>
  <p>Mechanical engineers must understand how parts are fabricated:</p>
  <ul>
    <li>Machining: turning, drilling, milling</li>
    <li>Welding and joining</li>
    <li>Casting and molding</li>
    <li>3D printing and modern techniques</li>
  </ul>

  <h2>6. Mechanical Design</h2>
  <p>Designing mechanical components requires knowledge of standards, tolerances, and system integration.</p>
  <ul>
    <li>CAD tools (AutoCAD, SolidWorks)</li>
    <li>Gears, shafts, bearings</li>
    <li>Safety factors and design constraints</li>
  </ul>

  <img class="img-diagram" src="c403097fda1cecf7965ce94b27dd8c73.jpg" alt="Mechanical Design Components">

  <div class="back-btn">
    <a href="engineeringstudyonline.php">⬅ Back to Engineering Units</a>
  </div>
</div>

</body>
</html>
