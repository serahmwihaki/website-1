<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "norda_institute";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form submitted
$student = null;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admission_number = trim($_POST['admission_number']);

    if (empty($admission_number)) {
        $error = "Please enter your admission number.";
    } else {
        $admission_number_safe = $conn->real_escape_string($admission_number);

        $sql = "
            SELECT 
                s.admission_number, s.name, s.intake, s.entry_year, s.department, s.gender,
                p.score, p.grade, p.comment
            FROM students s
            LEFT JOIN performance p ON s.admission_number = p.admission_number
            WHERE LOWER(TRIM(s.admission_number)) = LOWER(TRIM('$admission_number_safe'))
            LIMIT 1
        ";

        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $student = $result->fetch_assoc();
        } else {
            $error = "No student found with that admission number.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Portal - NORDA Institute</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #2193b0, #6dd5ed);
            color: #333;
            text-align: center;
            padding: 40px;
        }

        h1 {
            color: #fff;
            text-shadow: 1px 1px 2px #000;
        }

        form {
            margin-top: 20px;
        }

        input[type="text"] {
            padding: 12px;
            font-size: 16px;
            width: 300px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            padding: 12px 20px;
            font-size: 16px;
            background: #007BFF;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-left: 10px;
        }

        button:hover {
            background: #0056b3;
        }

        table {
            margin: 30px auto;
            border-collapse: collapse;
            width: 80%;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background: #007BFF;
            color: #fff;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .error {
            color: red;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<h1>Student Portal - NORDA Institute</h1>

<form method="POST">
    <input type="text" name="admission_number" placeholder="Enter Admission Number (e.g., ENG199)">
    <button type="submit">Search</button>
</form>

<?php if (!empty($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($student): ?>
    <table>
        <tr><th>Admission Number</th><td><?= htmlspecialchars($student['admission_number']) ?></td></tr>
        <tr><th>Name</th><td><?= htmlspecialchars($student['name']) ?></td></tr>
        <tr><th>Department</th><td><?= htmlspecialchars($student['department']) ?></td></tr>
        <tr><th>Intake</th><td><?= htmlspecialchars($student['intake']) ?></td></tr>
        <tr><th>Entry Year</th><td><?= htmlspecialchars($student['entry_year']) ?></td></tr>
        <tr><th>Gender</th><td><?= htmlspecialchars($student['gender']) ?></td></tr>
        <tr><th>Score</th><td><?= is_numeric($student['score']) ? $student['score'] : 'N/A' ?></td></tr>
        <tr><th>Grade</th><td><?= htmlspecialchars($student['grade'] ?? 'N/A') ?></td></tr>
        <tr><th>Comment</th><td><?= htmlspecialchars($student['comment'] ?? 'N/A') ?></td></tr>
    </table>
<?php endif; ?>

</body>
</html>

<?php $conn->close(); ?>
