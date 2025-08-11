<?php
session_start();

// Ensure the student is logged in
if (!isset($_SESSION['admission_number'])) {
    echo "Access Denied. Please log in.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cybersecurity Quiz</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
      padding: 40px;
    }

    .quiz-container {
      max-width: 900px;
      margin: auto;
      background: #fff;
      border-radius: 10px;
      padding: 30px 40px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    h1 {
      color: #dc3545;
      text-align: center;
      margin-bottom: 30px;
    }

    .question {
      margin-bottom: 25px;
    }

    .question p {
      font-weight: bold;
      margin-bottom: 8px;
    }

    label {
      display: block;
      margin-left: 20px;
      margin-bottom: 6px;
      font-weight: normal;
      cursor: pointer;
    }

    button {
      background-color: #dc3545;
      color: white;
      padding: 12px 25px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 20px;
    }

    button:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>

<div class="quiz-container">
  <h1>Cybersecurity Quiz</h1>
  <form action="cybersecuritysubmit_quiz.php" method="POST">

    <div class="question">
      <p>1. What does a firewall do?</p>
      <label><input type="radio" name="q1" value="a" required> Blocks unauthorized access</label>
      <label><input type="radio" name="q1" value="b"> Encrypts data</label>
      <label><input type="radio" name="q1" value="c"> Stores passwords</label>
      <label><input type="radio" name="q1" value="d"> None of the above</label>
    </div>

    <div class="question">
      <p>2. What is phishing?</p>
      <label><input type="radio" name="q2" value="a" required> Fraudulent attempt to get sensitive info</label>
      <label><input type="radio" name="q2" value="b"> Strong password technique</label>
      <label><input type="radio" name="q2" value="c"> Type of firewall</label>
      <label><input type="radio" name="q2" value="d"> A network monitoring tool</label>
    </div>

    <div class="question">
      <p>3. Which is a common type of malware?</p>
      <label><input type="radio" name="q3" value="a" required> Virus</label>
      <label><input type="radio" name="q3" value="b"> Modem</label>
      <label><input type="radio" name="q3" value="c"> Compiler</label>
      <label><input type="radio" name="q3" value="d"> Router</label>
    </div>

    <div class="question">
      <p>4. What does HTTPS stand for?</p>
      <label><input type="radio" name="q4" value="a" required> Hypertext Transfer Protocol Secure</label>
      <label><input type="radio" name="q4" value="b"> Hyperlink Text Protocol Standard</label>
      <label><input type="radio" name="q4" value="c"> Secure Transfer Packet Service</label>
      <label><input type="radio" name="q4" value="d"> None of the above</label>
    </div>

    <div class="question">
      <p>5. What is Two-Factor Authentication (2FA)?</p>
      <label><input type="radio" name="q5" value="a" required> Verification using password and a second method</label>
      <label><input type="radio" name="q5" value="b"> Using two usernames</label>
      <label><input type="radio" name="q5" value="c"> Encrypting twice</label>
      <label><input type="radio" name="q5" value="d"> None of the above</label>
    </div>

    <div class="question">
      <p>6. What is a strong password?</p>
      <label><input type="radio" name="q6" value="a" required> A mix of letters, numbers, and symbols</label>
      <label><input type="radio" name="q6" value="b"> Your name</label>
      <label><input type="radio" name="q6" value="c"> 123456</label>
      <label><input type="radio" name="q6" value="d"> Birthdate</label>
    </div>

    <div class="question">
      <p>7. What is social engineering?</p>
      <label><input type="radio" name="q7" value="a" required> Manipulating people to gain confidential info</label>
      <label><input type="radio" name="q7" value="b"> Programming technique</label>
      <label><input type="radio" name="q7" value="c"> Network setup</label>
      <label><input type="radio" name="q7" value="d"> A type of malware</label>
    </div>

    <div class="question">
      <p>8. Which of the following is a secure web address?</p>
      <label><input type="radio" name="q8" value="a" required> https://example.com</label>
      <label><input type="radio" name="q8" value="b"> http://example.com</label>
      <label><input type="radio" name="q8" value="c"> ftp://example.com</label>
      <label><input type="radio" name="q8" value="d"> none://example.com</label>
    </div>

    <div class="question">
      <p>9. What is encryption?</p>
      <label><input type="radio" name="q9" value="a" required> Transforming data to unreadable form</label>
      <label><input type="radio" name="q9" value="b"> Deleting data</label>
      <label><input type="radio" name="q9" value="c"> Copying data</label>
      <label><input type="radio" name="q9" value="d"> Formatting disks</label>
    </div>

    <div class="question">
      <p>10. Which of the following is NOT a cyber threat?</p>
      <label><input type="radio" name="q10" value="a" required> Antivirus</label>
      <label><input type="radio" name="q10" value="b"> Ransomware</label>
      <label><input type="radio" name="q10" value="c"> Spyware</label>
      <label><input type="radio" name="q10" value="d"> Phishing</label>
    </div>

    <button type="submit">Submit Quiz</button>
  </form>
</div>

</body>
</html>
