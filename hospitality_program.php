<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hospitality and Catering - NORDA INSTITUTE</title>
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
      background-color: #87CEEB;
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
    <h1>Hospitality and Catering Program</h1>
    <p>Welcome to the Department of Hospitality and Catering</p>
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
  <a href="hospitalitylogin.php" class="study-online-btn">
    <i class="fas fa-laptop-code"></i> Study Online
  </a>
</div>
  <div class="content">
    <h2>About the Hospitality and Catering Program</h2>
    <p>
      The Hospitality and Catering program at NORDA Institute prepares students for dynamic careers in the hospitality industry.
      Students gain hands-on experience in food production, housekeeping, front office operations, and event planning.
    </p>

    <div class="image-section">
      <img src="61a75da61c18b2816300899e47d3483a.jpg" alt="Training Kitchen">
      <div class="description">
        <h3>Fully Equipped Training Kitchen</h3>
        <p>Students learn culinary arts using modern kitchen equipment and techniques, guided by industry professionals.</p>
      </div>
    </div>

    <div class="image-section">
      <img src="72c62340b219883f84698df09791c9fa.jpg" alt="Restaurant Training">
      <div class="description">
        <h3>Restaurant and Service Training</h3>
        <p>Realistic restaurant setup for students to master service, management, and customer engagement skills.</p>
      </div>
    </div>

    <h2>Career Opportunities</h2>
    <ul>
      <li>Hotel Manager</li>
      <li>Chef</li>
      <li>Event Planner</li>
      <li>Restaurant Supervisor</li>
      <li>Front Office Manager</li>
    </ul>

    <h2>Entry Requirements</h2>
    <p>
      KCSE mean grade D (Plain) and above. Interest in hospitality is encouraged.
    </p>

    <h2>Course Duration</h2>
    <p>
      Certificate: 1 Year<br>
      Diploma: 2 Years
    </p>
  </div>

  <footer>
    &copy; <?php echo date("Y"); ?> NORDA INSTITUTE | Hospitality & Catering Department
  </footer>
</body>
</html>
