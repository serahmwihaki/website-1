<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>NORDA INSTITUTE – Homepage</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    :root {
      --primary: #0ea5e9;
      --accent: #2563eb;
      --nav-bg: #ffffff;
      --icon-bg: #e0f2fe;
      --card: #ffffff;
      --text: #0f172a;
      --hover: #e0f2fe;
      --shadow: rgba(0,0,0,0.08);
      --nav-height: 60px;
      --slide-duration: 10s;
    }

    *, *::before, *::after {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: #fff;
    }

    nav {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: var(--nav-height);
      background: var(--nav-bg);
      box-shadow: 0 2px 8px var(--shadow);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 20;
    }

    nav a {
      margin: 0 12px;
      padding: 10px 16px;
      color: var(--primary);
      font-weight: 600;
      text-decoration: none;
      border-radius: 8px;
      transition: background .3s;
    }

    nav a:hover {
      background: var(--primary);
      color: #fff;
    }

    .slider {
      margin-top: 0;
      width: 100%;
      height: calc(100vh - var(--nav-height));
      position: relative;
      overflow: hidden;
      z-index: 0;
    }

    .slider img {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      image-rendering: auto;
      opacity: 0;
      animation: fade var(--slide-duration) linear infinite;
    }

    .slider img:nth-child(1) { animation-delay: 0s; }
    .slider img:nth-child(2) { animation-delay: 2s; }
    .slider img:nth-child(3) { animation-delay: 4s; }
    .slider img:nth-child(4) { animation-delay: 6s; }
    .slider img:nth-child(5) { animation-delay: 8s; }
    .slider img:nth-child(6) { animation-delay: 10s; }
		
    @keyframes fade {
      0% { opacity: 0; }
      20% { opacity: 1; }
      40% { opacity: 1; }
      60% { opacity: 0; }
      100% { opacity: 0; }
    }

    .hero-overlay {
      position: absolute;
      top: var(--nav-height);
      left: 0;
      width: 100%;
      height: calc(100vh - var(--nav-height));
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background: rgba(0, 0, 0, 0.3);
      color: #fff;
      z-index: 5;
      padding: 0 20px;
      text-align: center;
    }

    .hero-text-box {
      background: linear-gradient(45deg, rgba(255, 115, 0, 0.7), rgba(14, 165, 233, 0.7));
      padding: 20px 30px;
      border-radius: 12px;
      max-width: 700px;
    }

    .hero-overlay h1 {
      font-size: 3rem;
      margin-bottom: 1rem;
    }

    .hero-overlay p {
      font-size: 1.25rem;
    }

    .welcome-marquee {
      background: linear-gradient(90deg, rgba(255,210,250,0.7), rgba(210,235,255,0.7), rgba(255,250,200,0.7));
      color: #000;
      padding: 10px 0;
      font-size: 1rem;
      font-weight: 600;
      text-align: center;
      border-top: 1px solid #eee;
      border-bottom: 1px solid #eee;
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
      padding-top: 140px;
      box-shadow: 2px 0 8px var(--shadow);
      z-index: 10;
    }

    .hamburger {
      color: var(--primary);
      font-size: 22px;
      width: 100%;
      background: #fff;
      text-align: center;
      padding: 14px 0;
      cursor: pointer;
      border-bottom: 1px solid #ddd;
    }

    .hamburger:hover {
      background: var(--primary);
      color: #fff;
    }

    .icon-buttons {
      flex: 1;
      display: flex;
      flex-direction: column;
      width: 100%;
    }

    .icon-buttons a {
      color: var(--accent);
      text-align: center;
      padding: 14px 0;
      font-size: 18px;
      transition: background .3s, color .3s;
    }

    .icon-buttons a:hover {
      background: var(--primary);
      color: #fff;
    }

    .sidebar {
      width: 220px;
      background: var(--card);
      position: fixed;
      top: 140px;
      left: -220px;
      height: calc(100% - 140px);
      overflow-y: auto;
      transition: left .3s;
      box-shadow: 2px 0 6px var(--shadow);
      z-index: 10;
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
      transition: background .3s;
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
      margin: 0 auto;
      padding: 10px 32px 40px;
      max-width: 1000px;
      transition: margin-left .3s;
    }

    .sidebar.show + #main-content {
      margin-left: 270px;
    }

    .problems-section {
      margin-top: 40px;
      padding: 20px;
      background: #f9fafb;
      border-radius: 10px;
    }

    .section-content {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      align-items: center;
      justify-content: space-between;
    }

    .problems-image {
      max-width: 400px;
      width: 100%;
      height: auto;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .problems-text {
      flex: 1;
      font-size: 1rem;
      color: var(--text);
    }

    footer {
      text-align: center;
      padding: 16px;
      font-size: .95rem;
      font-weight: 500;
      color: var(--text);
      border-top: 1px solid #e5e7eb;
      margin-top: 40px;
      position: relative;
      z-index: 5;
    }
	  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
  }

  #main-content {
    padding: 20px;
  }

  .problems-section {
    margin-bottom: 40px;
	 margin-left: 100px;
	  margin-right: 100px;
    background: linear-gradient(to right, rgba(255, 140, 0, 0.15), rgba(30, 144, 255, 0.15));
    border-radius: 12px;
    overflow: hidden;
    animation: fadeInUp 1s ease-out both;
  }

  .section-content {
	   margin-left: 100px;
    display: flex;
    gap: 20px;
    align-items: flex-start;
    padding: 20px;
    animation: slideInLeft 1.2s ease-out;
  }

  .problems-image {
	   margin-left: 100px;
    width: 200px;
    height: auto;
    border-radius: 10px;
  }

  .problems-text {
    max-width: 600px;
  }

  footer {
    background-color: #f5f5f5;
    padding: 20px;
    font-size: 0.9rem;
  }

  footer a {
    color: #333;
    text-decoration: none;
  }

  /* Animations */
  @keyframes slideInLeft {
    from {
      transform: translateX(-50px);
      opacity: 0;
    }
    to {
      transform: translateX(0);
      opacity: 1;
    }
  }

  @keyframes fadeInUp {
    from {
      transform: translateY(30px);
      opacity: 0;
    }
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }


  </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <a href="homepage.php">Home</a>
  <a href="admission.html">Admission</a>
  <a href="programs.php">Programs</a>
  <a href="report.html">Admin</a>
  <a href="about us.html">About Us</a>
  <a href="contact us.html">Contact Us</a>
  <a href="logout.php">Logout</a>
</nav>

<!-- SLIDESHOW -->
<div class="slider">
  <img src="65e7df9f15f8a28a1e7d63c15ddfc312.jpg" alt="Slide 1">
    <img src="a9d4674172ffd512b1ba7eae9e2a0709.jpg" alt="Slide 2">
  <img src="6336139b11218d91fa5ae093d7a7df77.jpg" alt="Slide 3">
   <img src="6eb9c013f87b80c0de8e124e6704ba07.jpg" alt="Slide 4">
  <img src="2f9dac110d5b124914ef9e92c91759a8.jpg" alt="Slide 5">
  <img src="8ad6e94478f3ebcbf731120649caf438.jpg" alt="Slide 6">

  <!-- HERO OVERLAY -->
  <div class="hero-overlay">
    <div class="hero-text-box">
      <h1>🏫 NORDA INSTITUTE</h1>
      <p>Empowering learners through digital transformation and inclusive education.</p>
    </div>
  </div>
</div>

<!-- WELCOME MARQUEE -->
<div class="welcome-marquee">
  <marquee behavior="scroll" direction="left" scrollamount="5">
    🎉Welcome to NORDA INSTITUTE — Shaping Future‑Ready Graduates Through Innovation, Excellence, and Inclusive Learning.
  </marquee>
</div>

<!-- FLOATING ICONS -->
<div class="floating-icons">
  <div class="hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></div>
  <div class="icon-buttons">
    <a href="#"><i class="fas fa-home"></i></a>
    <a href="#"><i class="fas fa-chart-line"></i></a>
    <a href="#"><i class="fas fa-tasks"></i></a>
    <a href="#"><i class="fas fa-calendar-alt"></i></a>
    <a href="#"><i class="fas fa-money-bill"></i></a>
    <a href="#"><i class="fas fa-book-reader"></i></a>
    <a href="#"><i class="fas fa-cog"></i></a>
    <a href="#"><i class="fas fa-newspaper"></i></a>
    <a href="#"><i class="fas fa-users"></i></a>
    <a href="#"><i class="fas fa-user-graduate"></i></a>
  </div>
</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-heading">Academic</div>
  <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
  <a href="grading.html"><i class="fas fa-chart-line"></i> Grading</a>
  <div class="sidebar-heading">Utilities</div>
  <a href="fee structure.html"><i class="fas fa-money-bill"></i> Fees</a>
  <a href="resource.html"><i class="fas fa-book-reader"></i> Resources</a>
  <a href="settings.html"><i class="fas fa-cog"></i> Settings</a>
  <div class="sidebar-heading">Community</div>
  <a href="news.html"><i class="fas fa-newspaper"></i> News</a>
  <a href="clubs.html"><i class="fas fa-users"></i> Clubs</a>
</div>

<!-- MAIN CONTENT -->
<div id="main-content">
  <section class="problems-section">
    <h2>🛠 Problems Solved</h2>
    <div class="section-content">
      <img src="fb391fcd1fec4d3e7a17ba4cb2959f73.jpg"
           alt="Problems Solved" class="problems-image">
      <div class="problems-text">
        <b><u>Analyzing students’ poor performance in public institutes in Kisumu County</u></b>
        <ul>
          <li>Limited access to learning resources</li>
          <li>Lack of institute branding and identity</li>
          <li>Transparency gaps in school operations</li>
        </ul>
      </div>
    </div>
  </section>
</div>
    <!-- PRINCIPAL'S MESSAGE SECTION -->
    <section class="problems-section">
      <h2>👨‍🏫 Principal's Message</h2>
      <div class="section-content">
        <img src="ChatGPT Image Jul 4, 2025, 10_31_18 PM.png" alt="Principal" class="problems-image">
        <div class="problems-text">
          <p>Welcome to NORDA INSTITUTE! With 17 years of dedication in education, I take pride in leading a team that empowers over 8,000 students through quality training and inclusive learning. Together with 150+ dedicated trainers, we aim to build future-ready graduates.</p>
          <ul>
            <li><strong>Years of Experience:</strong> 17</li>
            <li><strong>Total Number of Students:</strong> 8,000+</li>
            <li><strong>Number of Trainers:</strong> 150+</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- COUNTDOWN SECTION -->
    <section class="problems-section">
      <h2>⏰ Countdown to September 2025 Intake</h2>
      <div class="section-content" style="flex-direction: column; align-items: center;">
        <div id="countdown" style="font-size: 1.5rem; font-weight: bold;"></div>
      </div>
    </section>
  </div>

  <!-- FOOTER -->
  <footer>
    <p>© 2025 NORDA INSTITUTE | Kisumu | info@norda‎institute.ac.ke</p>
    <p>Skills for Empowerment</p>
    <p>P.O BOX 2033-20300, Nyahururu</p>
    <p>Call: 0727 256 001</p>
    <br>
    <div style="display: flex; flex-direction: column; gap: 4px; font-size: 0.95rem;">
      <strong>Useful Links</strong>
    <a href="studentportal.html">Student/ Staff Portal</a>
<a href="https://www.knec.ac.ke/category/downloads/">KNEC Past Papers</a>
<a href="https://www.research4life.org/">Research 4 Life</a>
<a href="application.html">Online Application</a> <!-- Replace with your actual form link -->
<a href="https://ajiradigital.go.ke/">Ajira Digital</a>
<a href="https://itax.kra.go.ke/KRA-Portal/">KRA Returns</a>
<a href="https://www.helb.co.ke/">Helb Portal</a>
<a href="https://www.education.go.ke/">Ministry of Education</a>
<a href="https://www.ecitizen.go.ke/">Ecitizen</a>

     
    </div>
  </footer>

  <!-- COUNTDOWN SCRIPT -->
  <script>
    const countdownElement = document.getElementById("countdown");
    const targetDate = new Date("September 1, 2025 00:00:00").getTime();

    function updateCountdown() {
      const now = new Date().getTime();
      const distance = targetDate - now;

      const days = Math.floor(distance / (1000 * 60 * 60 * 24));
      const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((distance % (1000 * 60)) / 1000);

      countdownElement.innerHTML = `
        ${days} <strong>Days</strong>  | 
        ${hours} <strong>Hours</strong>  | 
        ${minutes} <strong>Minutes</strong>  | 
        ${seconds} <strong>Seconds</strong>
      `;
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();
  </script>
</body>
</html>

<!-- FOOTER -->
<footer>
  © 2025 NORDA INSTITUTE | Kisumu | info@norda‑institute.ac.ke
</footer>

<!-- TOGGLE SIDEBAR -->
<script>
  function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('show');
  }
</script>

<script>
  const observer = new IntersectionObserver(
    entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add("slide-in");
          observer.unobserve(entry.target); // Animate only once
        }
      });
    },
    {
      threshold: 0.2
    }
  );

  document.querySelectorAll(".animate-slide").forEach(section => {
    observer.observe(section);
  });
</script>

</body>
</html>
