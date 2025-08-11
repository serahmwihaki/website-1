<?php
// Redirect if not POST or GET
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    header("Location: report.html");
    exit;
}

$host = "localhost";
$user = "root";
$password = "";
$database = "norda_institute";
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_password = $_POST['admin_password'] ?? '';
    $department = '';
} else {
    $admin_password = $_GET['admin_password'] ?? '';
    $department = $conn->real_escape_string($_GET['department'] ?? '');
}

// Filter inputs
$filter_month = $_GET['filter_month'] ?? '';
$filter_year = $_GET['filter_year'] ?? '';
$valid_admin_password = 'admin123';

if (!$admin_password) {
    die("All fields are required.");
}

if ($admin_password !== $valid_admin_password) {
    die("Access denied: Invalid admin password.");
}

// Month → Intake Suffix
$month_map = [
    'January' => 'J',
    'May' => 'M',
    'September' => 'S',
];

// Build intake prefix (e.g. "24" for 2024)
$intake_prefix = '';
if (!empty($filter_year) && preg_match('/^\d{4}$/', $filter_year)) {
    $intake_prefix = substr($filter_year, 2, 2); // 2024 → "24"
}

// Build intake pattern like 24J
$intake_code = '';
if ($intake_prefix && isset($month_map[$filter_month])) {
    $intake_code = $intake_prefix . $month_map[$filter_month];
}

// Build SQL
$sql = "
    SELECT 
        s.admission_number, s.name, s.intake, s.entry_year, s.gender,
        p.score, p.grade, p.comment
    FROM students s
    LEFT JOIN performance p ON s.admission_number = p.admission_number
    WHERE 1=1
";

// Optional department
if (!empty($department)) {
    $sql .= " AND s.department = '$department'";
}

// Optional intake filter
if ($intake_code) {
    $sql .= " AND s.intake = '$intake_code'";
}

$sql .= " ORDER BY s.admission_number";

$result = $conn->query($sql);
if (!$result) {
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Norda Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f9f9f9; }
        h2 { text-align: center; }

        .filter-box {
            text-align: center;
            margin: 20px 0;
        }

        .filter-box form {
            display: inline-block;
        }

        input[type="text"], select {
            padding: 8px 12px;
            font-size: 16px;
            border-radius: 4px;
            border: 1px solid #ccc;
            min-width: 200px;
            margin: 5px;
        }

        button {
            padding: 8px 16px;
            background-color: #007BFF;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #007BFF;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>Norda Institute - Student Report</h2>

<div class="filter-box">
    <form method="GET" action="report.php">
        <input type="hidden" name="admin_password" value="<?= htmlspecialchars($admin_password) ?>">

        <select name="department">
            <option value="">-- Choose Department --</option>
            <option <?= $department === 'ICT' ? 'selected' : '' ?>>ICT</option>
            <option <?= $department === 'Engineering' ? 'selected' : '' ?>>Engineering</option>
            <option <?= $department === 'Hospitality and Catering' ? 'selected' : '' ?>>Hospitality and Catering</option>
            <option <?= $department === 'Hairdressing' ? 'selected' : '' ?>>Hairdressing</option>
            <option <?= $department === 'Agriculture' ? 'selected' : '' ?>>Agriculture</option>
            <option <?= $department === 'Business Management' ? 'selected' : '' ?>>Business Management</option>
        </select>

        <select name="filter_month" required>
            <option value="">-- Month --</option>
            <option <?= $filter_month === 'January' ? 'selected' : '' ?>>January</option>
            <option <?= $filter_month === 'May' ? 'selected' : '' ?>>May</option>
            <option <?= $filter_month === 'September' ? 'selected' : '' ?>>September</option>
        </select>

        <input type="text" name="filter_year" placeholder="e.g. 2024" value="<?= htmlspecialchars($filter_year) ?>" required>

        <button type="submit">Filter</button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>Admission No.</th>
            <th>Name</th>
            <th>Intake</th>
            <th>Entry Year</th>
            <th>Gender</th>
            <th>Score</th>
            <th>Grade</th>
            <th>Comment</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['admission_number']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['intake']) ?></td>
                    <td><?= htmlspecialchars($row['entry_year']) ?></td>
                    <td><?= htmlspecialchars($row['gender']) ?></td>
                    <td><?= is_numeric($row['score']) ? $row['score'] : 'N/A' ?></td>
                    <td><?= htmlspecialchars($row['grade'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['comment'] ?? 'N/A') ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8" style="text-align: center;">No students found for this filter.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<a class="back-link" href="report.html">← Back to Report Login</a>

</body>
</html>
<?php $conn->close(); ?>
