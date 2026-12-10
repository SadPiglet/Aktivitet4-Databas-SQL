<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

if (isset($_SESSION['message_success'])) {
    $successMessage = $_SESSION['message_success'];
    unset($_SESSION['message_success']);
}

$messages = [];

$filePath = __DIR__ . '/messages.txt';

if (file_exists($filePath)) {
    $messages = file($filePath,
    FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <link rel="stylesheet" href="style.css">
  </head>

  <body>
    <main class="container">
      <h1>Messages</h1>

      <?php if (isset($successMessage)): ?>
        <div class="success-message">
          <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <?php foreach ($messages as $line): ?>
        <?php
          $decodedMessage = json_decode($line);
        ?>

        <?php if (is_string($decodedMessage)): ?>
          <div class="message">
            <?= nl2br(htmlspecialchars($decodedMessage, ENT_QUOTES, 'UTF-8')) ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>

      <a href="message.php" class="back-button">Post a New Message</a>
      <a href="protected.php" class="back-button">Back to Dashboard</a>
    </main>
  </body>
</html>