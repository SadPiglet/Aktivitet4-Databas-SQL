<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
  if (!isset($_POST['username']) || !isset($_POST['password'])) {
    exit('Username and password are required');
  }

  if (!is_string($_POST['username']) || !is_string($_POST['password'])) {
    exit('Invalid input type');
  }

  $username = trim($_POST['username']);
  $password = $_POST['password'];

  if ($username === '' || $password === '') {
    exit('Username and password cannot be empty');
  }

  if (mb_strlen($username, 'UTF-8') > 50) {
    exit('Username exceeds maximum length of 50 characters');
  }

  if (mb_strlen($password, 'UTF-8') < 8) {
    exit('Password must be at least 8 characters long');
  }

  $password_hash = password_hash($password, PASSWORD_DEFAULT);

  require_once __DIR__ . '/db.php';

  $sql = 'INSERT INTO users (username, password_hash) VALUES (:username, :password_hash)';

  try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => $username, 'password_hash' => $password_hash]);
    $_SESSION['registration_success'] = 'Registration successful! You can now log in.';
    header('Location: index.php');
    exit();
  } catch (PDOException $e) {
    if ($e->errorInfo[1] === 1062) {
      exit('Username already exists');
    } else {
      exit('Registration failed');
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
  </head>

  <body>
    <main class="container">
      <h1>Register</h1>
      <form action="register.php" method="POST" class="auth-form">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Register</button>
      </form>

      <p class="auth-switch">
        Already have an account?
        <a href="index.php" class="auth-link">Login here</a>
      </p>
    </main>
  </body>

</html>