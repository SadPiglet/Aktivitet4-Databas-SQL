<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request method');
}

if (!isset($_POST['message'])) {
    exit('Message is required');
}

if (!is_string($_POST['message'])) {
    exit('Invalid message type');
}

$message = trim($_POST['message']);

if ($message === '') {
    exit('Message cannot be empty');
}

if (mb_strlen($message, 'UTF-8') > 5000) {
    exit('Message exceeds maximum length of 5000 characters');
}

require_once __DIR__ . '/db.php';

$sql = 'INSERT INTO messages (user_id, message) VALUES (:user_id, :message)';

try {
  $stmt = $pdo->prepare($sql);
  $stmt->execute([
      'user_id' => $_SESSION['user_id'],
      'message' => $message
  ]);

  $_SESSION['message_success'] = 'Message posted successfully!';

  header('Location: messages.php');
  exit();
} catch (PDOException $e) {
  exit('Database error');
}

?>