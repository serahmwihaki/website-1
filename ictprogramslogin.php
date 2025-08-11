<?php 
session_start();
$host = "localhost";
$user = "root";
$password = "";
$database = "norda_institute";

$conn = new mysqli($host, $user, $password, $database);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admission = trim($_POST['admission_number']);

    $stmt = $conn->prepare("SELECT * FROM students WHERE admission_number = ?");
    $stmt->bind_param("s", $admission);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['admission_number'] = $admission;
        header("Location: ictstudyonline.php");
        exit;
    } else {
        $error = "Invalid admission number.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Login | NORDA Institute</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f8f9fa;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }

    .login-container {
      background: white;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
      color: #002b5c;
    }

    input[type="text"] {
      width: 100%;
      padding: 12px;
      font-size: 16px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
    }

    button {
      background-color: #0056b3;
      color: white;
      border: none;
      padding: 12px 20px;
      font-size: 16px;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #003f7f;
    }

    .error-message {
      color: red;
      margin-top: 15px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Student Login</h2>
    <form method="post">
      <input type="text" name="admission_number" placeholder="Enter Admission Number" required>
      <button type="submit">Login</button>
      <?php if (!empty($error)) echo "<p class='error-message'>$error</p>"; ?>
    </form>
  </div>
</body>
</html>
