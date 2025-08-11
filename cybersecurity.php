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

// Check if logged in
if (!isset($_SESSION['admission_number'])) {
    echo "Access Denied. Please log in first.";
    exit;
}

$admission_number = $_SESSION['admission_number'];

// Fetch student info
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

// Access control
if (strtolower($row['department']) !== 'ict' || strtolower($row['status']) !== 'paid') {
    echo "Access Denied. You must be a paid ICT student to access this page.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cybersecurity Specialist - Online Study</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 950px;
      margin: 50px auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    h1 {
      color: #b23cfd;
      text-align: center;
      margin-bottom: 30px;
    }
    .section {
      margin-bottom: 30px;
    }
    .section h2 {
      color: #333;
      margin-bottom: 15px;
      border-left: 4px solid #b23cfd;
      padding-left: 10px;
    }
    iframe {
      width: 100%;
      height: 360px;
      border: none;
      border-radius: 8px;
    }
    .btn {
      display: inline-block;
      padding: 10px 16px;
      background-color: #b23cfd;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
    }
    .btn:hover {
      background-color: #8e2de2;
    }
    .quiz-section label {
      display: block;
      margin-bottom: 5px;
      margin-top: 10px;
    }
    .quiz-section input[type="radio"] {
      margin-right: 8px;
    }
    .upload-form {
      border: 1px solid #ddd;
      padding: 15px;
      border-radius: 8px;
      background: #fafafa;
    }
    .back-link {
      text-align: center;
      margin-top: 40px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Cybersecurity Specialist</h1>

    <div class="section">
      <h2>🛡️ Course Overview</h2>
      <p>This course equips you with the foundational and practical knowledge to become a Cybersecurity Specialist. Topics include:</p>
      <ul>
        <li>Introduction to Cybersecurity</li>
        <li>Threat Types and Attack Vectors</li>
        <li>Firewall and IDS/IPS Systems</li>
        <li>Cryptography and Secure Communications</li>
        <li>Ethical Hacking and Penetration Testing</li>
        <li>Security Policies and Risk Management</li>
      </ul>
    </div>

   <iframe 
  width="100%" 
  height="360" 
  src="https://www.youtube.com/embed/inWWhr5tnEA" 
  title="Cybersecurity Full Course - Learn Cyber Security In 8 Hours | Cyber Security Training | Simplilearn"
  frameborder="0" 
  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
  allowfullscreen>
</iframe>


    <div class="section">
      <h2>📄 Download Notes</h2>
      <p>Download the PDF summary of this course:</p>
      <a class="btn" href="cybersecurity_basics.html" download>📥 Download PDF</a>
    </div>

    <div class="section">
      <h2>📤 Submit Assignment</h2>
      <form class="upload-form" action="cybersecurityupload_assignment.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="unit" value="cybersecurity">
        <label for="assignment">Upload your assignment (PDF or DOCX):</label><br>
        <input type="file" name="assignment" accept=".pdf,.doc,.docx" required><br><br>
        <button class="btn" type="submit">📨 Submit Assignment</button>
      </form>
    </div>

 <div class="section">
  <h2>🧠 Quick Quiz</h2>
  <p>Test your understanding of Cybersecurity basics.</p>
  <a class="btn" href="cybersecurityquiz.php">🎯 Take Quiz Now</a>
</div>
       

    <div class="back-link">
      <a class="btn" href="ictstudyonline.php">⬅ Back to ICT units</a>
    </div>
  </div>
</body>
</html>
