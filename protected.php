<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/db.php';

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
  </head>

  <body>
    
    <main class="container">
      <h1>Welcome to the Dashboard, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></h1>
      <p>You are successfully logged in!</p>
      <a href="logout.php" class="logout-button">Logout</a>
    </main>

    <div class="message-container">
      <h2>Messages</h2>
      <p>Post a message or view existing messages.</p>
      <a href="message.php" class="message-button">Post a Message</a>
      <a href="messages.php" class="view-messages-button">View Messages</a>
    </div>

  </body>

</html>