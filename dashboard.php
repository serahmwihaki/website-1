<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard | NORDA INSTITUTE</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --primary: #0ea5e9;
      --accent: #2563eb;
      --light: #f9fafb;
      --text: #0f172a;
      --nav-bg: #ffffff;
      --icon-bg: #e0f2fe;
      --card: #ffffff;
      --hover: #e0f2fe;
      --shadow: rgba(0, 0, 0, 0.08);
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: url('696229717d802220de39dc1779c329a3.jpg') no-repeat center center fixed;
      background-size: cover;
      color: var(--text);
      margin: 0;
      padding: 0;
    }
    nav {
      background: var(--nav-bg);
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      padding: 14px 0;
      box-shadow: 0 2px 8px var(--shadow);
      margin-left: 50px;
    }

    nav a {
      color: var(--primary);
      text-decoration: none;
      margin: 6px 12px;
      font-weight: 600;
      padding: 10px 16px;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    nav a:hover {
      background: var(--primary);
      color: #fff;
      box-shadow: 0 2px 6px var(--shadow);
    }

    .floating-icons {
      position: fixed;
      top: 0;
      left: 0;
      width: 50px;
      height: 100vh;
      background: var(--icon-bg);
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 100px;
      box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
      z-index: 1000;
    }

    .hamburger {
      font-size: 24px;
      color: var(--accent);
      cursor: pointer;
      padding: 14px 0;
      width: 100%;
      text-align: center;
      background-color: #fff;
    }

    .icon-buttons {
      display: flex;
      flex-direction: column;
      width: 100%;
    }

    .icon-buttons a {
      color: var(--accent);
      text-align: center;
      padding: 15px 0;
      font-size: 20px;
      width: 100%;
      transition: background 0.3s, color 0.3s;
    }

    .icon-buttons a:hover {
      background-color: var(--primary);
      color: #fff;
    }

    .sidebar {
      width: 220px;
      background: var(--card);
      color: var(--text);
      position: fixed;
      top: 100px;
      left: -220px;
      height: 100%;
      overflow-y: auto;
      transition: left 0.3s ease;
      z-index: 1000;
      box-shadow: 2px 0 6px var(--shadow);
    }

    .sidebar.show {
      left: 50px;
    }

    .sidebar-heading {
      padding: 12px 16px;
      font-size: 12px;
      font-weight: 600;
      color: var(--text);
      background: #f0f4f8;
      text-transform: uppercase;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      padding: 12px 16px;
      font-size: 14px;
      color: var(--text);
      text-decoration: none;
      border-bottom: 1px solid #eee;
      transition: background 0.3s;
    }

    .sidebar a:hover {
      background: var(--hover);
    }

    .sidebar a i {
      width: 24px;
      margin-right: 12px;
      text-align: center;
    }

    #main-content {
      margin-top: 0;
      margin-left: 60px;
      padding: 20px;
      transition: margin-left 0.3s;
    }

    .sidebar.show + #main-content {
      margin-left: 280px;
    }

    section {
      margin: 30px 0;
      padding: 20px;
    }

    .section-content {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 20px;
    }

    .section-content img {
      max-width: 250px;
      border-radius: 8px;
    }

    .card {
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: none;
      background: none;
    }

    .student-portal-button {
      display: inline-block;
      background-color: var(--accent);
      color: white;
      padding: 14px 28px;
      font-size: 16px;
      font-weight: bold;
      text-align: center;
      text-decoration: none;
      border-radius: 10px;
      margin-top: 20px;
      transition: background-color 0.3s ease, transform 0.2s ease;
      box-shadow: 0 4px 10px var(--shadow);
    }

    .student-portal-button:hover {
      background-color: var(--primary);
      transform: translateY(-2px);
    }

    footer {
      text-align: center;
      padding: 15px;
      background: var(--nav-bg);
      color: var(--text);
      margin-top: 40px;
      border-top: 1px solid #e5e7eb;
    }
  </style>
</head>
<body>">

</header>

<nav>
  <a href="homepage.php">Home</a>
  <a href="admission.html">Admission</a>
  <a href="programs.php">Programs</a>
   <a href="report.html">Admin</a>
  <a href="about us.html">About Us</a>
  <a href="contact us.html">Contact Us</a>
  <a href="logout.php">Logout</a>
</nav>

<div class="floating-icons">
  <div class="hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></div>
  <div class="icon-buttons">
    <a href="dashboard.php"><i class="fas fa-home" title="Dashboard"></i></a>
    <a href="grading.html"><i class="fas fa-chart-line" title="Grading"></i></a>
    <a href="fee structure.html"><i class="fas fa-money-bill" title="Fees"></i></a>
    <a href="resource.html"><i class="fas fa-book-reader" title="Resources"></i></a>
    <a href="settings.html"><i class="fas fa-cog" title="Settings"></i></a>
    <a href="news.html"><i class="fas fa-newspaper" title="News"></i></a>
    <a href="clubs.html"><i class="fas fa-users" title="Clubs"></i></a>
  </div>
</div>

<div class="sidebar" id="sidebar">
  <div class="sidebar-heading">Academic</div>
  <a href="dashboard.php"><i class="fas fa-home"></i><span class="label">Dashboard</span></a>
  <a href="grading.html"><i class="fas fa-chart-line"></i><span class="label">Grading</span></a>
  <div class="sidebar-heading">Utilities</div>
  <a href="fee structure.html"><i class="fas fa-money-bill"></i><span class="label">Fees</span></a>
  <a href="resource.html"><i class="fas fa-book-reader"></i><span class="label">Resources</span></a>
  <a href="settings.html"><i class="fas fa-cog"></i><span class="label">Settings</span></a>
  <div class="sidebar-heading">Community</div>
  <a href="news.html"><i class="fas fa-newspaper"></i><span class="label">News</span></a>
  <a href="clubs.html"><i class="fas fa-users"></i><span class="label">Clubs</span></a>
</div>

<div id="main-content">
 <div style="text-align: center;">
    <a href="studentportal.php" class="student-portal-button">🎓Student Portal</a>
  </div>

 
  <section>
    <h2>🎯 Audience</h2>
    <div class="section-content">
      <img src="abbad0ac887f9fdcaef280d163ded5d6.jpg" alt="Audience">
      <p>Students, parents, teachers, staff, and the broader community. Audience may range from 1,000–10,000 seeking skills and knowledge.</p>
    </div>
  </section>

  <section>
    <h2>🎯 Purpose</h2>
    <div class="section-content">
      <img src="2e3d13b5502b13f4b60a61196a0803c8.jpg" alt="Purpose">
      <ul>
        <li>Promotion of school activities</li>
        <li>Central hub for important info</li>
        <li>Support for online learning</li>
        <li>Enhance administrative efficiency</li>
      </ul>
    </div>
  </section>

  <section>
    <h2>🏆 Goals</h2>
    <div class="section-content">
      <img src="1a3a4e85e744e7abfcd37d6c5af0472d.jpg" alt="Goals">
      <ul>
        <li>Enhance communication</li>
        <li>Foster community engagement</li>
        <li>Improve public satisfaction</li>
      </ul>
    </div>
  </section>

  <section>
    <h2>🗺 Site Map</h2>
    <div class="section-content">
      <img src="5693e7a3dc966c6dfe6a89f40d6f1e9c.jpg" alt="Site Map">
      <ul>
        <li>Homepage – Call to action buttons</li>
        <li>About Us – Mission, Vision, History, Leadership, Tours</li>
        <li>Resources – Library, Student Portal, Counseling</li>
      </ul>
    </div>
  </section>

  <section>
    <h2>💡 How This Website Solves the Student Performance Problem</h2>
    <div class="section-content">
      <img src="9dab3de132fa26f0bd62ffca6539f8de.jpg" alt="Solution">
      <ul>
        <li>📊 Data dashboard to track performance per student and subject</li>
        <li>📚 Free digital learning resources & quizzes</li>
        <li>🧠 Access to expert guidance and counseling online</li>
        <li>📅 Timely academic reminders and communication</li>
        <li>🔁 Feedback tools to identify weak areas early</li>
        <li>📱 Remote/mobile access for continuous learning</li>
      </ul>
    </div>
  </section>

  <div class="card">
    <h3>Quick Links</h3>
    <ul>
      <li><a href="programs.php">Explore Programs</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </div>

  <div class="card">
    <h3>About Norda Institute</h3>
    <p>Norda Institute provides high-quality vocational training in ICT, Engineering, Hospitality, Business Management, and more. We aim to empower students through skill-based learning, accessible education, and digital tools like this dashboard.</p>
  </div>
</div>

<footer>
  &copy; <?php echo date("Y"); ?> NORDA INSTITUTE | Kisumu | info@norda-institute.ac.ke
</footer>

<script>
  function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("show");
  }
</script>

</body>
</html>
