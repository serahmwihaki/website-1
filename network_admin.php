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

if (strtolower($row['department']) !== 'ict') {
    echo "Access Denied. Only ICT students can access this content.";
    exit;
}

if (strtolower($row['status']) !== 'paid') {
    echo "Access Denied. Please pay your fees to continue.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Network Administrator</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 950px;
      margin: 50px auto;
      padding: 30px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }
    h1, h2 {
      color: #0275d8;
    }
    p {
      line-height: 1.6;
      color: #333;
    }
    ul {
      padding-left: 20px;
    }
    .video {
      position: relative;
      padding-bottom: 56.25%;
      height: 0;
      overflow: hidden;
      margin-top: 20px;
    }
    .video iframe {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
    }
    .btn-back {
      display: inline-block;
      margin-top: 30px;
      padding: 10px 20px;
      background: #0275d8;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
    }
    .btn-back:hover {
      background: #025aa5;
    }
    .section {
      margin-bottom: 40px;
    }
    code {
      background: #f1f1f1;
      padding: 3px 6px;
      border-radius: 4px;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>🖧 Network Administrator Track</h1>
  <p><strong>Student:</strong> <?= htmlspecialchars($row['name']) ?> | <strong>Admission:</strong> <?= htmlspecialchars($admission_number) ?></p>

  <div class="section">
    <h2>🌐 What Does a Network Administrator Do?</h2>
    <p>Network administrators design, implement, and maintain computer networks for organizations. Their responsibilities include:</p>
    <ul>
      <li>Setting up LANs, WANs, and wireless networks</li>
      <li>Managing routers, switches, firewalls, and VPNs</li>
      <li>Monitoring network performance and ensuring uptime</li>
      <li>Securing networks against unauthorized access</li>
    </ul>
  </div>

  <div class="section">
    <h2>🧠 Core Networking Concepts</h2>
    <ul>
      <li><strong>IP Addressing:</strong> IPv4, IPv6, subnetting</li>
      <li><strong>Routing:</strong> Static vs Dynamic (RIP, OSPF)</li>
      <li><strong>Switching:</strong> VLANs, MAC address tables</li>
      <li><strong>Firewalling:</strong> ACLs, NAT, Port Forwarding</li>
    </ul>
  </div>

  <div class="section">
    <h2>🛠️ Common Tools</h2>
    <ul>
      <li><strong>Wireshark:</strong> Packet capture and analysis</li>
      <li><strong>Putty:</strong> SSH into network devices</li>
      <li><strong>Cisco Packet Tracer:</strong> Network simulation</li>
      <li><strong>Nmap:</strong> Network scanning and audit</li>
    </ul>
  </div>

  <div class="section">
    <h2>📚 Certifications</h2>
    <ul>
      <li>CompTIA Network+</li>
      <li>Cisco CCNA</li>
      <li>Juniper Networks Certification</li>
    </ul>
  </div>

  <div class="section">
    <h2>🎓 Video: Introduction to Networking</h2>
    <div class="video">
      <iframe src="https://www.youtube.com/embed/qiQR5rTSshw" 
              title="Networking Basics Tutorial"
              frameborder="0" 
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
              allowfullscreen></iframe>
    </div>
  </div>

  <div class="section">
    <h2>📥 Download Notes</h2>
    <p>Get a full summary of this course module as a PDF:</p>
    <a class="btn-back" href="network_admin_basics.html" download>Download PDF</a>
  </div>

  <a href="ictstudyonline.php" class="btn-back">⬅️ Back to ICT Units</a>
</div>

</body>
</html>
