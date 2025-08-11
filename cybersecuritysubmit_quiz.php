<?php
// Define correct answers
$answers = [
    'q1' => 'b', // Firewall blocks unauthorized access
    'q2' => 'b', // Phishing is disguising to steal info
    'q3' => 'c', // VPN = Virtual Private Network
    'q4' => 'c', // Strong password
    'q5' => 'b', // Trojan = malicious software
    'q6' => 'c', // Social engineering = tricking people
    'q7' => 'c', // 2FA = Password + OTP
    'q8' => 'a', // Worm replicates
    'q9' => 'c', // SSH = Secure Shell
    'q10' => 'c', // Ransomware encrypts files
];

$score = 0;
$total = count($answers);
$feedback = [];

foreach ($answers as $question => $correctAnswer) {
    $userAnswer = $_POST[$question] ?? '';
    $isCorrect = $userAnswer === $correctAnswer;
    if ($isCorrect) $score++;

    $feedback[] = [
        'question' => strtoupper($question),
        'your_answer' => $userAnswer ?: 'No Answer',
        'correct_answer' => $correctAnswer,
        'is_correct' => $isCorrect
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Quiz Result - Cybersecurity</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8fafc;
      padding: 30px;
      max-width: 900px;
      margin: auto;
      color: #333;
    }

    .result {
      background-color: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
    }

    .score {
      font-size: 22px;
      color: #28a745;
      text-align: center;
      margin-bottom: 30px;
    }

    .feedback {
      margin-bottom: 20px;
    }

    .feedback-item {
      background: #f1f1f1;
      padding: 15px;
      margin-bottom: 10px;
      border-radius: 6px;
    }

    .correct {
      color: #28a745;
      font-weight: bold;
    }

    .wrong {
      color: #d9534f;
      font-weight: bold;
    }

    .back-btn {
      display: inline-block;
      margin-top: 25px;
      padding: 12px 20px;
      background-color: #007bff;
      color: white;
      border-radius: 6px;
      text-decoration: none;
    }

    .back-btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

<div class="result">
  <h1>Cybersecurity Quiz Results</h1>
  <div class="score">
    You scored <?= $score ?> out of <?= $total ?>
  </div>

  <div class="feedback">
    <?php foreach ($feedback as $item): ?>
      <div class="feedback-item">
        <strong><?= $item['question'] ?></strong><br>
        Your Answer: <span class="<?= $item['is_correct'] ? 'correct' : 'wrong' ?>">
          <?= strtoupper($item['your_answer']) ?>
        </span><br>
        Correct Answer: <strong><?= strtoupper($item['correct_answer']) ?></strong>
      </div>
    <?php endforeach; ?>
  </div>

  <a class="back-btn" href="cybersecurity.php">← Back to Cybersecurity Course</a>
</div>

</body>
</html>
