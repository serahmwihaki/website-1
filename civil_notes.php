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

// Authentication check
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
    echo "Access Denied. Only Engineering students can access this page.";
    exit;
}

if (strtolower($row['status']) !== 'paid') {
    echo "Access Denied. Please complete your payment to access this content.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Civil Engineering Assistant Notes</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f0f2f5;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 40px;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    h1 {
      text-align: center;
      color: #34495e;
    }

    h2 {
      color: #2c3e50;
      border-left: 5px solid #3498db;
      padding-left: 12px;
      margin-top: 40px;
    }

    h3 {
      color: #333;
      margin-top: 25px;
    }

    p, li {
      font-size: 17px;
      line-height: 1.7;
      color: #444;
    }

    ul {
      margin-left: 20px;
    }

    iframe {
      width: 100%;
      height: 400px;
      border-radius: 8px;
      margin-top: 30px;
    }

    .back {
      text-align: center;
      margin-top: 50px;
    }

    .back a {
      background-color: #3498db;
      color: white;
      padding: 12px 25px;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>🏗️ Civil Engineering Assistant Notes</h1>
  <p><strong>Student:</strong> <?= htmlspecialchars($row['name']) ?> |
     <strong>Admission No:</strong> <?= htmlspecialchars($admission_number) ?></p>

  <h2>1. Introduction to Civil Engineering</h2>
  <p>
    Civil engineering is the branch of engineering concerned with the design, construction, and maintenance of the physical and naturally built environment. This includes works like roads, bridges, canals, dams, and buildings.
  </p>

  <h2>2. Course Outline</h2>
  <ul>
    <li>Basic Civil Engineering Concepts</li>
    <li>Surveying and Mapping</li>
    <li>Construction Materials and Techniques</li>
    <li>Building Design and Planning</li>
    <li>Soil Mechanics and Foundation</li>
    <li>Concrete Technology</li>
    <li>Highway and Transportation Engineering</li>
    <li>Project Management & Safety</li>
  </ul>

  <h2>3. Construction Materials</h2>
  <p>
    Understanding properties and applications of construction materials is critical:
  </p>
  <ul>
    <li><strong>Cement:</strong> Binding material used in concrete.</li>
    <li><strong>Bricks:</strong> Commonly used masonry material.</li>
    <li><strong>Concrete:</strong> Mixture of cement, sand, aggregate, and water.</li>
    <li><strong>Steel:</strong> Used for reinforcement and structural framework.</li>
  </ul>

  <h2>4. Surveying Basics</h2>
  <p>
    Surveying involves measuring land and its features. Key instruments include:
  </p>
  <ul>
    <li>Chain and Tape</li>
    <li>Compass</li>
    <li>Theodolite</li>
    <li>Total Station</li>
  </ul>

  <h2>5. Concrete Technology</h2>
  <p>
    Concrete is the most widely used construction material. Its strength depends on water-cement ratio, curing time, and aggregates.
  </p>
  <ul>
    <li>Types of Concrete</li>
    <li>Mix Design</li>
    <li>Workability and Curing</li>
    <li>Tests: Slump Test, Compression Test</li>
  </ul>
  <div class="back">
    <a href="engineeringstudyonline.php">🔙 Back to Units</a>
  </div>
</div>

</body>
</html>
