<?php
$questions = [
    "What does HTML stand for?" => [
        "options" => [
            "a" => "Home Tool Markup Language",
            "b" => "Hyper Text Markup Language",
            "c" => "Hyperlinks and Text Markup Language",
            "d" => "None of the above"
        ],
        "answer" => "b"
    ],
    "Which CSS property controls the text size?" => [
        "options" => [
            "a" => "font-size",
            "b" => "text-style",
            "c" => "text-size",
            "d" => "font-style"
        ],
        "answer" => "a"
    ],
    "Which symbol is used for ID selector in CSS?" => [
        "options" => [
            "a" => ".",
            "b" => "*",
            "c" => "#",
            "d" => "&"
        ],
        "answer" => "c"
    ],
    "Which tag is used to insert JavaScript into HTML?" => [
        "options" => [
            "a" => "<script>",
            "b" => "<js>",
            "c" => "<javascript>",
            "d" => "<code>"
        ],
        "answer" => "a"
    ],
    "What does PHP stand for?" => [
        "options" => [
            "a" => "Private Home Page",
            "b" => "Personal Hypertext Processor",
            "c" => "PHP: Hypertext Preprocessor",
            "d" => "Programming Home Page"
        ],
        "answer" => "c"
    ],
    "Which of the following is a server-side language?" => [
        "options" => [
            "a" => "JavaScript",
            "b" => "PHP",
            "c" => "HTML",
            "d" => "CSS"
        ],
        "answer" => "b"
    ],
    "Which is used to connect MySQL with PHP?" => [
        "options" => [
            "a" => "mysql()",
            "b" => "connect_db()",
            "c" => "mysqli_connect()",
            "d" => "db_connect()"
        ],
        "answer" => "c"
    ],
    "What is Bootstrap used for?" => [
        "options" => [
            "a" => "Database management",
            "b" => "Server communication",
            "c" => "JavaScript debugging",
            "d" => "Responsive design"
        ],
        "answer" => "d"
    ],
    "Which input type is used for passwords?" => [
        "options" => [
            "a" => "password",
            "b" => "text",
            "c" => "secure",
            "d" => "hidden"
        ],
        "answer" => "a"
    ],
    "Which one is a PHP superglobal variable?" => [
        "options" => [
            "a" => "\$_POST",
            "b" => "\$POST",
            "c" => "POST",
            "d" => "\$post_data"
        ],
        "answer" => "a"
    ]
];

$score = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $score = 0;
    $index = 1;
    foreach ($questions as $question => $data) {
        $correct = $data["answer"];
        if (isset($_POST["q$index"]) && $_POST["q$index"] === $correct) {
            $score++;
        }
        $index++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Web Developer Quiz</title>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f4f6f8;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 800px;
      margin: 40px auto;
      padding: 30px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    h1 {
      color: #d9534f;
      text-align: center;
      margin-bottom: 25px;
    }

    .question {
      margin-bottom: 25px;
    }

    .question h4 {
      font-size: 17px;
      margin-bottom: 10px;
      color: #333;
    }

    .options label {
      display: block;
      padding: 8px 12px;
      background: #f9f9f9;
      border-radius: 6px;
      margin-bottom: 8px;
      transition: background-color 0.2s;
      cursor: pointer;
    }

    .options label:hover {
      background: #eaeaea;
    }

    input[type="radio"] {
      margin-right: 10px;
      transform: scale(1.1);
    }

    .submit-btn {
      background-color: #d9534f;
      color: #fff;
      border: none;
      padding: 12px 25px;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      display: block;
      margin: 30px auto 10px;
      transition: background-color 0.2s;
    }

    .submit-btn:hover {
      background-color: #c9302c;
    }

    .result {
      text-align: center;
      font-size: 20px;
      color: #3c763d;
      margin-top: 25px;
    }

    .back-link {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
    }

    .back-link a {
      color: #337ab7;
      text-decoration: none;
    }

    .back-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="container">
  <h1>Web Developer Quiz</h1>

  <?php if ($score !== null): ?>
    <div class="result">
      🎉 You scored <strong><?= $score ?>/<?= count($questions) ?></strong>
    </div>
  <?php endif; ?>

  <form method="post">
    <?php
    $qNumber = 1;
    foreach ($questions as $question => $data) {
        echo "<div class='question'>";
        echo "<h4>Q$qNumber. " . htmlspecialchars($question) . "</h4>";
        echo "<div class='options'>";
        foreach ($data["options"] as $key => $value) {
            $checked = isset($_POST["q$qNumber"]) && $_POST["q$qNumber"] === $key ? "checked" : "";
            echo "<label><input type='radio' name='q$qNumber' value='$key' required $checked> " . htmlspecialchars($value) . "</label>";
        }
        echo "</div></div>";
        $qNumber++;
    }
    ?>
    <button class="submit-btn" type="submit">Submit Quiz</button>
  </form>

  <div class="back-link">
    🔙 <a href="web_developer.php">Back to Web Developer Unit</a>
  </div>
</div>

</body>
</html>
