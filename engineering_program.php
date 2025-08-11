<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Engineering Program - NORDA INSTITUTE</title>
  <style>
      body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f4f4;
      color: #333;
    }

    header {
      background-color: #003b6f; /* Match programs navigation bar */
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
    }

    nav a:hover {
      text-decoration: underline;
    }

    .content {
      padding: 40px;
      max-width: 1000px;
      margin: auto;
    }

    h2 {
      color: #002b5c;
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
    }

    .program-navigation a:hover {
      text-decoration: underline;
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
    footer {
      background-color: #002b5c;
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: 40px;
    }

  </style>
</head>
<body>

  <header>
    <h1>Engineering Program</h1>
    <p>Welcome to the Engineering Department</p>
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
  <a href="engineeringlogin.php" class="study-online-btn">
    <i class="fas fa-laptop-code"></i> Study Online
  </a>
</div>

  <div class="content">
    <h2>About the Engineering Program</h2>
    <p>
      The Engineering program at NORDA Institute offers practical and theoretical training in electrical, mechanical, and civil engineering. Students engage in real-life projects, gaining technical knowledge to excel in the workforce or pursue higher education.
    </p>

    <div class="image-section">
      <img src="25b1a82266c68cb4fc9806b92879f616.jpg" alt="Engineering Lab">
      <div class="description">
        <h3>Modern Labs</h3>
        <p>Our engineering labs are equipped with industry-standard tools and equipment for hands-on learning in mechanical and electrical engineering.</p>
      </div>
    </div>

    <div class="image-section">
      <img src="01a86314d08b222e2f3e0729a08c46d3.jpg" alt="Field Work">
      <div class="description">
        <h3>Field Training</h3>
        <p>Students participate in workshops, site visits, and internships to apply their knowledge in real-world scenarios.</p>
      </div>
    </div>

    <h2>Career Opportunities</h2>
    <ul>
      <li>Electrical Technician</li>
      <li>Mechanical Engineer Assistant</li>
      <li>Site Supervisor</li>
      <li>Civil Engineering Assistant</li>
      <li>Maintenance Technician</li>
    </ul>

    <h2>Entry Requirements</h2>
    <p>
      KCSE mean grade D+ (Plus) and above. Physics and Mathematics are an added advantage.
    </p>

    <h2>Course Duration</h2>
    <p>
      Certificate: 1 Year<br>
      Diploma: 2 Years
    </p>
  </div>

  <footer>
    &copy; <?php echo date("Y"); ?> NORDA INSTITUTE | Engineering Department
  </footer>
</body>
</html>
