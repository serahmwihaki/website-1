<?php 
session_start();

// DB Connection
$host = "localhost";
$user = "root";
$password = "";
$database = "norda_institute";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check session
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

// Validation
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
  <title>IT Support Technician - ICT Online</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      margin: 0;
      background-color: #f0f4f8;
    }

    .container {
      max-width: 900px;
      margin: 50px auto;
      padding: 30px;
      background-color: #ffffff;
      border-left: 6px solid #007bff;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    h1, h2 {
      color: #007bff;
    }

    .student-info {
      margin-bottom: 20px;
    }

    .student-info p {
      margin: 5px 0;
      font-size: 16px;
    }

    p {
      font-size: 16px;
      color: #444;
      margin-bottom: 15px;
    }

    ul {
      padding-left: 20px;
      margin-bottom: 20px;
    }

    ul li {
      margin-bottom: 8px;
    }

    .video-container {
      position: relative;
      padding-bottom: 56.25%;
      height: 0;
      overflow: hidden;
      margin: 20px 0;
    }

    .video-container iframe {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      border-radius: 8px;
    }

    .download-section {
      margin-top: 30px;
      text-align: center;
    }

    .btn {
      display: inline-block;
      background-color: #007bff;
      color: white;
      padding: 12px 25px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 16px;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    .back-link {
      margin-top: 40px;
      display: block;
      text-align: center;
    }

    .back-link a {
      text-decoration: none;
      color: #007bff;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>IT Support Technician</h1>

  <div class="student-info">
    <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
    <p><strong>Admission No:</strong> <?= htmlspecialchars($admission_number) ?></p>
    <p><strong>Status:</strong> <?= ucfirst($row['status']) ?></p>
  </div>

  <p>An <strong>IT Support Technician</strong> provides assistance to users with hardware, software, and network issues. This role is critical in ensuring smooth operations across an organization’s IT infrastructure.</p>

  <h2>Key Responsibilities</h2>
  <ul>
    <li>Troubleshoot computer hardware and software issues.</li>
    <li>Install, configure, and maintain operating systems.</li>
    <li>Assist users with email, printer, and network connectivity problems.</li>
    <li>Provide technical support remotely or on-site.</li>
    <li>Manage IT inventory and documentation.</li>
  </ul>

  <h2>Essential Skills</h2>
  <ul>
    <li>Strong communication and problem-solving abilities</li>
    <li>Knowledge of Windows, Linux, and macOS environments</li>
    <li>Understanding of computer networking and IP addressing</li>
    <li>Basic cybersecurity awareness</li>
  </ul>

<div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin-top:15px;">
  <iframe width="100%" height="315"
    src="https://www.youtube.com/embed/nu_pCVPKzTk"
    title="Full Stack Web Development Course - Learn HTML, CSS, JavaScript, Node.js, MongoDB"
    frameborder="0"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
    allowfullscreen>
  </iframe>
</div>


  <div class="download-section">
    <h2>📄 Download Notes</h2>
    <p>Get a summary of IT Support basics in PDF format:</p>
    <a class="btn" href="it_support_basics.html" download>📥 Download PDF</a>
  </div>

  <div class="back-link">
    <a href="ictstudyonline.php">⬅️ Back to units</a>
  </div>
</div>

</body>
</html>
