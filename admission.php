<?php
// Only process when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Database connection
    $host = 'localhost';
    $db = 'norda_institute';
    $user = 'root';
    $pass = '';

    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Get POST values
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $program = $_POST['program'] ?? '';
    $message = $_POST['message'] ?? '';

    // Prepare and bind
    $sql = "INSERT INTO applications (fullname, email, phone, gender, program, message) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssss", $fullname, $email, $phone, $gender, $program, $message);

        if ($stmt->execute()) {
            echo "<h2 style='text-align:center;'>Application submitted successfully!</h2>";
        } else {
            echo "Execution error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "SQL error: " . $conn->error;
    }

    $conn->close();
} else {
    echo "<h3>Access Denied. Please submit the form first.</h3>";
}
?>
