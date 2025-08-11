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

// Access Control
if (strtolower($row['department']) !== 'hospitality') {
  echo "Access Denied. Only Hospitality students can access.";
  exit;
}

if (strtolower($row['status']) !== 'paid') {
  echo "Access Denied. Please pay your fees to access this course.";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hospitality & Catering Online Study</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 1000px;
      margin: 50px auto;
      background-color: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    }

    h1 {
      color: #2c3e50;
      text-align: center;
    }

    .student-info {
      text-align: center;
      margin-bottom: 30px;
      font-size: 16px;
      color: #555;
    }

    .unit {
      background-color: #f9f9f9;
      margin-bottom: 15px;
      padding: 18px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      color: #333;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      transition: background-color 0.2s ease;
    }

    .unit:hover {
      background-color: #eef3f7;
    }

    .unit-content {
      display: none;
      padding: 20px;
      background-color: #fff;
      border-left: 4px solid #3498db;
      margin-top: -10px;
      border-radius: 0 0 8px 8px;
      font-size: 16px;
      color: #444;
    }

    h3 {
      color: #2c3e50;
    }
  </style>
  <script>
    function toggleContent(id) {
      const content = document.getElementById(id);
      content.style.display = content.style.display === 'block' ? 'none' : 'block';
    }
  </script>
</head>
<body>

<div class="container">
  <h1>🍽️ Hospitality & Catering - Online Study</h1>

  <div class="student-info">
    <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?> |
       <strong>Admission No:</strong> <?= htmlspecialchars($admission_number) ?> |
       <strong>Status:</strong> <?= ucfirst($row['status']) ?>
    </p>
  </div>

  <!-- Unit 1 -->
  <div class="unit" onclick="toggleContent('unit1')">🏨 Hotel Manager</div>
  <div class="unit-content" id="unit1">
    <h3>Responsibilities:</h3>
    <ul>
      <li>Oversee daily hotel operations</li>
      <li>Manage staff and budgets</li>
      <li>Ensure guest satisfaction</li>
      <li>Develop marketing strategies</li>
    </ul>
    <h3>Key Skills:</h3>
    <ul>
      <li>Leadership & Decision-Making</li>
      <li>Financial Management</li>
      <li>Customer Service Excellence</li>
    </ul>
  </div>

  <!-- Unit 2 -->
  <div class="unit" onclick="toggleContent('unit2')">👨‍🍳 Chef</div>
  <div class="unit-content" id="unit2">
    <h3>Responsibilities:</h3>
    <ul>
      <li>Plan menus and recipes</li>
      <li>Supervise kitchen staff</li>
      <li>Maintain hygiene and safety</li>
      <li>Control food cost and quality</li>
    </ul>
    <h3>Specializations:</h3>
    <ul>
      <li>Sous Chef</li>
      <li>Pastry Chef</li>
      <li>Head Chef (Executive Chef)</li>
    </ul>
  </div>

  <!-- Unit 3 -->
  <div class="unit" onclick="toggleContent('unit3')">🎉 Event Planner</div>
  <div class="unit-content" id="unit3">
    <h3>Tasks:</h3>
    <ul>
      <li>Coordinate weddings, conferences, and parties</li>
      <li>Work with vendors and venues</li>
      <li>Create event timelines and budgets</li>
      <li>Ensure smooth event execution</li>
    </ul>
    <h3>Skills Needed:</h3>
    <ul>
      <li>Attention to Detail</li>
      <li>Negotiation & Communication</li>
      <li>Problem Solving</li>
    </ul>
  </div>

  <!-- Unit 4 -->
  <div class="unit" onclick="toggleContent('unit4')">🍽️ Restaurant Supervisor</div>
  <div class="unit-content" id="unit4">
    <h3>Key Roles:</h3>
    <ul>
      <li>Manage wait staff and floor service</li>
      <li>Ensure customer satisfaction</li>
      <li>Handle daily restaurant reports</li>
      <li>Enforce health and safety standards</li>
    </ul>
    <h3>Traits:</h3>
    <ul>
      <li>Strong Communication</li>
      <li>Organizational Skills</li>
      <li>Team Leadership</li>
    </ul>
  </div>

  <!-- Unit 5 -->
  <div class="unit" onclick="toggleContent('unit5')">🛎️ Front Office Manager</div>
  <div class="unit-content" id="unit5">
    <h3>Roles:</h3>
    <ul>
      <li>Supervise front desk staff</li>
      <li>Manage check-in/check-out operations</li>
      <li>Maintain guest records and reports</li>
      <li>Coordinate with housekeeping and security</li>
    </ul>
    <h3>Technology Used:</h3>
    <ul>
      <li>PMS (Property Management Systems)</li>
      <li>Booking and Reservation Software</li>
      <li>CRM tools</li>
    </ul>
  </div>
</div>

</body>
</html>
