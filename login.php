<?php
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $LastName = trim($_POST['LastName']);
    $Password = $_POST['password'];

    $conn = new mysqli('localhost','root','','norda_institute');
    if ($conn->connect_error) {
        die("Connection failed: ".$conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT id, FirstName, Password FROM users WHERE LastName = ?");
    $stmt->bind_param("s", $LastName);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($id, $dbFirst, $dbHash);
        $stmt->fetch();

        if (password_verify($Password, $dbHash)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $id;
            $_SESSION['FirstName'] = $dbFirst;
            $_SESSION['LastName'] = $LastName;
            header("Location: homepage.php");
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        // No redirect — stay on this page and display an error
        $error = "No user found with that Last Name.";
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF‑8" />
  <meta name="viewport" content="width=device‑width,initial‑scale=1.0" />
  <title>NORDA INSTITUTE LOGIN</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to bottom, #4cb3f7, #e6f2fa, #4cb3f7);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-container {
      text-align: center;
      background: transparent;
      padding: 20px;
      width: 90%;
      max-width: 400px;
    }
    h2 {
      color: #000;
      font-size: 28px;
      margin-bottom: 20px;
    }
    label {
      display: block;
      text-align: left;
      margin: 10px 0 5px;
      font-size: 16px;
    }
    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      border: 2px solid #000;
      box-sizing: border-box;
      border-radius: 4px;
    }
    button {
      margin-top: 20px;
      padding: 12px 40px;
      background: #000;
      color: #fff;
      font-size: 20px;
      font-weight: 700;
      border: none;
      border-radius: 50px;
      cursor: pointer;
    }
    button:hover {
      opacity: 0.9;
    }
    p {
      margin-top: 20px;
      font-size: 16px;
      color: #fff;
    }
    a {
      color: #000;
      font-weight: bold;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>NORDA INSTITUTE LOGIN</h2>

    <?php if ($error): ?>
      <p style="color:red;font-weight:bold;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form action="" method="post">
      <label for="FirstName">First Name:</label>
      <input type="text" id="FirstName" name="FirstName" 
             value="<?php echo htmlspecialchars($_POST['FirstName'] ?? ''); ?>" required>

      <label for="LastName">Last Name:</label>
      <input type="text" id="LastName" name="LastName" 
             value="<?php echo htmlspecialchars($_POST['LastName'] ?? ''); ?>" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>

      <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="signup.html">Signup here</a></p>
  </div>
</body>
</html>
