<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ICT Program - NORDA INSTITUTE</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('3e94212d6b391454612211ab75db9b55.jpg') no-repeat center center fixed;
      background-size: 110%;
      color: #222; /* Darker text for visibility */
      font-size: 18px; /* Increased base size */
    }

    header {
      background-color: #002b5c;
      color: white;
      padding: 20px;
      text-align: center;
    }

    nav {
      background-color: #87CEEB; /* Sky blue */
      padding: 10px;
      text-align: center;
    }

    nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
      font-size: 18px;
    }

    nav a:hover {
      text-decoration: underline;
    }

    .program-navigation {
      background-color: #003b6f;
      padding: 10px;
      text-align: center;
    }

    .program-navigation a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: bold;
      font-size: 18px;
    }

    .program-navigation a:hover {
      text-decoration: underline;
    }

    .content {
      padding: 40px;
      max-width: 1000px;
      margin: auto;
    }

    h2, h3 {
      color: #002b5c;
      font-weight: bold;
      font-size: 24px;
    }

    p, li {
      font-weight: bold;
      font-size: 18px;
      line-height: 1.6;
    }

    ul {
      padding-left: 20px;
    }

    .image-section {
      display: flex;
      gap: 20px;
      margin: 30px 0;
      flex-wrap: wrap;
    }

    .image-section img {
      width: 100%;
      max-width: 400px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .description {
      flex: 1;
      min-width: 300px;
    }
	    .study-online-btn {
            background-color: #d9534f; /* Red container */
      color: #fff;
      padding: 16px 30px;
      font-size: 18px;
      font-weight: bold;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }

    .study-online-btn i {
      font-size: 20px;
    }

    .study-online-btn:hover {
      background: linear-gradient(135deg, #005fa3, #004080);
      transform: scale(1.05);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }
.button-wrapper {
  text-align: center;
  margin: 30px auto;
}

    footer {
      background-color: #002b5c;
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: 40px;
      font-size: 16px;
    }
  </style>
</head>
<body>
  <header>
    <h1>ICT Program</h1>
    <p style="font-weight:bold; font-size:20px;">Welcome to the Information and Communication Technology Department</p>
  </header>

  <nav>
    <a href="homepage.php">Home</a>
    <a href="admission.html">Admission</a>
    <a href="programs.php">Programs</a>
    <a href="viewreport.php" style="color:white;">Report</a>
    <a href="about us.html">About Us</a>
    <a href="contact us.html">Contact Us</a>
    <a href="logout.php">Logout</a>
  </nav>

  <div class="program-navigation">
    <a href="ict_program.php">ICT</a>
    <a href="engineering_program.php">Engineering</a>
    <a href="hospitality_program.php">Hospitality</a>
    <a href="hairdressing_program.php">Hairdressing</a>
    <a href="agriculture_program.php">Agriculture</a>
    <a href="business_program.php">Business</a>
  </div>

<div class="button-wrapper">
  <a href="ictprogramslogin.php" class="study-online-btn">
    <i class="fas fa-laptop-code"></i> Study Online
  </a>
</div>

  <div class="content">
    <h2>About the ICT Program</h2>
    <p>
      The ICT program at NORDA Institute equips students with practical skills and theoretical knowledge in computing,
      networking, software development, cybersecurity, and digital innovation. Our curriculum is designed to meet the
      current market needs and prepare learners for both employment and entrepreneurship.
    </p>

    <div class="image-section">
      <img src="6eb9c013f87b80c0de8e124e6704ba07.jpg" alt="ICT Lab">
      <div class="description">
        <h3>Modern ICT Labs</h3>
        <p>Our fully equipped labs allow students to engage in hands-on learning, projects, and simulations that mirror real-world ICT environments.</p>
      </div>
    </div>

    <div class="image-section">
      <img src="3a61d803b23fc77c5df360a8c0a2fe8a.jpg" alt="Students coding">
      <div class="description">
        <h3>Student Projects</h3>
        <p>Students build websites, mobile apps, and network infrastructures during their training, giving them confidence and experience.</p>
      </div>
    </div>

    <h2>Career Opportunities</h2>
    <ul>
      <li>Web Developer</li>
      <li>Network Administrator</li>
      <li>IT Support Technician</li>
      <li>Cybersecurity Specialist</li>
      <li>Database Administrator</li>
    </ul>

    <h2>Entry Requirements</h2>
    <p>
      KCSE mean grade D (Plain) and above. Prior computer knowledge is an added advantage.
    </p>

    <h2>Course Duration</h2>
    <p>
      Certificate: 1 Year<br>
      Diploma: 2 Years
    </p>
  </div>

  <footer>
    &copy; <?php echo date("Y"); ?> NORDA INSTITUTE | ICT Department
  </footer>
</body>
</html>
