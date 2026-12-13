<?php
session_start();

if (isset($_SESSION['registration_success'])) {
    $registration_success = $_SESSION['registration_success'];
    unset($_SESSION['registration_success']);
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="style.css" />
  </head>

  <body>
    <main class="container">
      <h1>Login</h1>
      <?php if (isset($registration_success)): ?>
        <div class="success-message">
          <?= htmlspecialchars($registration_success, ENT_QUOTES, 'UTF-8') ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST" class="auth-form">
        <label for="username">Username:</label>
        <input
        type="text"
        id="username"
        name="username"
        required
        >

        <label for="password">Password:</label>
        <input
        type="password"
        id="password"
        name="password"
        required
        >

        <button type="submit">Login</button>

      </form>

      <p class="auth-switch">
        Don't have an account?
        <a href="register.php" class="auth-link">Register here</a>
      </p>
    </main>
  </body>
</html>