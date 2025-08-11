<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Agriculture Program - NORDA INSTITUTE</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f4f4;
      color: #333;
    }

    header {
      background-color: #003b6f;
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
    <h1>Agriculture Program</h1>
    <p>Welcome to the Department of Agriculture at NORDA INSTITUTE</p>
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
  <a href="studyonline.php" class="study-online-btn">
    <i class="fas fa-laptop-code"></i> Study Online
  </a>
</div>
  <div class="content">
    <h2>About the Agriculture Program</h2>
    <p>
      The Agriculture program at NORDA Institute offers students knowledge and skills in modern agricultural practices,
      agribusiness management, animal husbandry, crop production, and sustainable farming. The program prepares learners
      for careers in agricultural technology, entrepreneurship, and food security.
    </p>

    <div class="image-section">
      <img src="253c651f007f749aad7714ebfbdd6043.jpg" alt="Agriculture Practical Field">
      <div class="description">
        <h3>Practical Field Training</h3>
        <p>Students engage in hands-on learning on demonstration farms and greenhouses, acquiring real-world skills in planting and harvesting.</p>
      </div>
    </div>

    <div class="image-section">
      <img src="d2c5ffed4567aa5bba67d87b8549e20a.jpg" alt="Agribusiness students">
      <div class="description">
        <h3>Agribusiness Skills</h3>
        <p>Our curriculum integrates business management principles into farming practices, helping students succeed in agricultural enterprises.</p>
      </div>
    </div>

    <h2>Career Opportunities</h2>
    <ul>
      <li>Farm Manager</li>
      <li>Agribusiness Entrepreneur</li>
      <li>Extension Officer</li>
      <li>Greenhouse Technician</li>
      <li>Livestock Officer</li>
    </ul>

    <h2>Entry Requirements</h2>
    <p>
      KCSE mean grade D (Plain) and above. Passion for agriculture and basic science knowledge is recommended.
    </p>

    <h2>Course Duration</h2>
    <p>
      Certificate: 1 Year<br>
      Diploma: 2 Years
    </p>
  </div>

  <footer>
    &copy; <?php echo date("Y"); ?> NORDA INSTITUTE | Agriculture Department
  </footer>
</body>
</html>
