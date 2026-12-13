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

require_once __DIR__ . '/db.php';

$sql = '
  SELECT users.username, messages.message, messages.created_at
  FROM messages
  INNER JOIN users ON messages.user_id = users.id
  ORDER BY messages.created_at DESC
';

$stmt = $pdo->query($sql);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

      <?php foreach ($messages as $message): ?>
        <div class="message">
          <h3>
            <?= htmlspecialchars($message['username'], ENT_QUOTES, 'UTF-8') ?>
          </h3>

          <p>
            <?= nl2br(htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8')) ?>
          </p>

          <small>
            <?= htmlspecialchars($message['created_at'], ENT_QUOTES, 'UTF-8') ?>
          </small>
        </div>
      <?php endforeach; ?>

      <a href="message.php" class="back-button">Post a New Message</a>
      <a href="protected.php" class="back-button">Back to Dashboard</a>
    </main>
  </body>
</html>