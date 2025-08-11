<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NORDA INSTITUTE - Programs</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('f0722436a868c84f7286ce7e02ec8d26.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
            text-align: center;
        }

        .navbar {
            background-color: #002b5c;
            overflow: hidden;
            padding: 10px 0;
        }

        .navbar a {
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar a:hover {
            background-color: #014c8c;
            border-radius: 5px;
        }

        .container {
            padding: 60px 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .program-card {
            background-color: rgba(255, 94, 98, 0.9);
            border-radius: 10px;
            padding: 20px;
            width: 280px;
            box-shadow: 0 0 10px black;
            transition: transform 0.3s ease;
        }

        .program-card:hover {
            transform: scale(1.05);
        }

        .program-title {
            font-size: 22px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .program-desc {
            font-size: 16px;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="homepage.php">HOME</a>
        <a href="admission.html">ADMISSION</a>
        <a href="programs.php">PROGRAMS</a>
        <a href="contact us.html">CONTACT US</a>
        <a href="about us.html">ABOUT US</a>
        <a href="logout.php">LOGOUT</a>
    </div>

    <h1 style="margin-top: 30px;">Our Programs</h1>

    <div class="container">
    <div class="program-card">
        <div class="program-title">
            <a href="ict_program.php">ICT</a>
        </div>
        <div class="program-desc">Explore computer systems, networks, and digital technologies.</div>
    </div>

    <div class="program-card">
        <div class="program-title">
            <a href="engineering_program.php">Engineering</a>
        </div>
        <div class="program-desc">Learn practical skills in mechanical, electrical, and civil engineering.</div>
    </div>

    <div class="program-card">
        <div class="program-title">
            <a href="hospitality_program.php">Hospitality and Catering</a>
        </div>
        <div class="program-desc">Develop culinary arts, event management, and customer service expertise.</div>
    </div>

    <div class="program-card">
        <div class="program-title">
            <a href="hairdressing_program.php">Hairdressing</a>
        </div>
        <div class="program-desc">Master professional hair styling, cutting, and salon management.</div>
    </div>

    <div class="program-card">
        <div class="program-title">
            <a href="agriculture_program.php">Agriculture</a>
        </div>
        <div class="program-desc">Gain knowledge in crop production, animal farming, and agribusiness.</div>
    </div>

    <div class="program-card">
        <div class="program-title">
            <a href="business_program.php">Business Management</a>
        </div>
        <div class="program-desc">Acquire skills in finance, leadership, and organizational strategy.</div>
    </div>
</div>

    </div>
</body>
</html>
