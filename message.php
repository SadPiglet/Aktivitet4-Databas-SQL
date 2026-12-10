<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Message</title>
    <link rel="stylesheet" href="style.css">
  </head>

  <body>
    <main class="container">
      <h1>Post a Message</h1>

      <form action="save_message.php" method="post">
        <label for="message">Message: </label>
        <textarea
        id="message"
        name="message"
        required
        maxlength="5000"
        ></textarea>

        <button type="submit">Post Message</button>
      </form>
      <a href="protected.php" class="back-button">Back to Dashboard</a>
    </main>
  </body>
</html>