<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Initialize values
$firstName = $lastName = $email = $password = $confirmPassword = $gender = "";
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstName       = trim($_POST["FirstName"]);
    $lastName        = trim($_POST["LastName"]);
    $email           = trim($_POST["Email"]);
    $password        = $_POST["Password"];
    $confirmPassword = $_POST["ConfirmPassword"];
    $gender          = $_POST["Gender"] ?? '';

    // Validate
    if ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        // Connect to DB
        $conn = new mysqli('localhost', 'root', '', 'norda_institute');
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Check if email exists
        $check = $conn->prepare("SELECT id FROM users WHERE Email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "An account with this email already exists.";
        } else {
            // Insert user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (FirstName, LastName, Email, Password, Gender) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $firstName, $lastName, $email, $hashedPassword, $gender);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Error creating account. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NORDA INSTITUTE - Signup</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to bottom, #4cb3f7, #e6f2fa, #4cb3f7);
      min-height: 100dvh;
      padding-top: 80px; /* Push content below browser bars */
      box-sizing: border-box;
      display: flex;
      align-items: flex-start;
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
      text-shadow: 1px 1px 2px #fff;
    }
    label {
      display: block;
      text-align: left;
      margin: 10px 0 5px;
      font-size: 16px;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      border: 2px solid #000;
      box-sizing: border-box;
      border-radius: 4px;
    }
    .gender-group {
      text-align: left;
      margin: 10px 0;
    }
    .gender-group input[type="radio"] {
      margin-right: 5px;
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
    .error {
      color: red;
      font-weight: bold;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>NORDA INSTITUTE SIGNUP</h2>

    <?php if (!empty($error)) echo "<p class='error'>" . htmlspecialchars($error) . "</p>"; ?>

    <form action="signup.php" method="post">
      <label for="FirstName">First Name:</label>
      <input type="text" id="FirstName" name="FirstName" required value="<?php echo htmlspecialchars($firstName); ?>">

      <label for="LastName">Last Name:</label>
      <input type="text" id="LastName" name="LastName" required value="<?php echo htmlspecialchars($lastName); ?>">

      <label for="Email">Email:</label>
      <input type="email" id="Email" name="Email" required value="<?php echo htmlspecialchars($email); ?>">

      <label for="Password">Password:</label>
      <input type="password" id="Password" name="Password" required>

      <label for="ConfirmPassword">Confirm Password:</label>
      <input type="password" id="ConfirmPassword" name="ConfirmPassword" required>

      <label>Gender:</label>
        <input type="radio" id="male" name="gender" value="male" required> Male
        <input type="radio" id="female" name="gender" value="female" required> Female

      <br><button type="submit">SUBMIT</button><br><br>


      <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
  </div>
</body>
</html>
