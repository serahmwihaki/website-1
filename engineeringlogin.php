<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "norda_institute";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admission_number = trim($_POST['admission_number']);

    $sql = "SELECT s.name, s.department, p.status 
            FROM students s 
            JOIN payments p ON s.admission_number = p.admission_number 
            WHERE s.admission_number = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $admission_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $student = $result->fetch_assoc();
        if (strtolower($student['department']) === "engineering" && strtolower($student['status']) === "paid") {
            $_SESSION['admission_number'] = $admission_number;
            header("Location: engineeringstudyonline.php");
            exit;
        } else {
            $error = "Access denied. Only paid Engineering students are allowed.";
        }
    } else {
        $error = "Invalid admission number or student not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Engineering Login</title>
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        .login-container {
            width: 400px;
            margin: 100px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .error {
            margin-top: 15px;
            color: red;
            text-align: center;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 13px;
            color: #aaa;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Engineering Student Login</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="admission_number">Admission Number</label>
        <input type="text" id="admission_number" name="admission_number" required>

        <button type="submit">Login</button>
    </form>
</div>

<div class="footer">
    &copy; <?= date("Y") ?> Norda Institute | Engineering Online Study
</div>

</body>
</html>
