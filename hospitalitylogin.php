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

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $admission = strtoupper(trim($_POST['admission_number'])); // normalize

    $query = "
        SELECT s.name, s.department, p.status
        FROM students s
        INNER JOIN payments p ON s.admission_number = p.admission_number
        WHERE s.admission_number = ?
        LIMIT 1
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $admission);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();

        $department = strtolower(trim($data['department']));
        $status = strtolower(trim($data['status']));

        if ($department === 'hospitality') {
            if ($status === 'paid') {
                $_SESSION['admission_number'] = $admission;
                header("Location: hospitality_study.php");
                exit;
            } else {
                $error = "Access denied: Your payment status is '$status'. Please pay your fees to continue.";
            }
        } else {
            $error = "Access denied: You are not registered under the Hospitality department.";
        }
    } else {
        $error = "Invalid admission number or no payment record found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hospitality & Catering Login</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .login-box {
      background: #fff;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      width: 100%;
      max-width: 400px;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #003366;
    }
    input[type="text"] {
      width: 100%;
      padding: 12px;
      margin: 15px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #003366;
      color: white;
      border: none;
      font-weight: bold;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background: #002244;
    }
    .error {
      color: red;
      margin-top: 15px;
      font-weight: bold;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Hospitality Student Login</h2>
    <form method="post">
      <input type="text" name="admission_number" placeholder="Enter Admission Number (e.g. HOS344)" required>
      <button type="submit">Login</button>
      <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    </form>
  </div>
</body>
</html>
