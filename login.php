<?php

  session_start();

  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request method');
  }

  require_once __DIR__ . '/db.php';

  if (!isset($_POST['username'], $_POST['password'])) {
    exit('Please fill in both username and password');
  }

  if (!is_string($_POST['username']) || !is_string($_POST['password'])) {
    exit('Invalid input type');
  }

  $username = trim($_POST['username']);
  $password = $_POST['password'];

  $sql = 'SELECT id, username, password_hash FROM users WHERE username = :username';
  $stmt = $pdo->prepare($sql);
  $stmt->execute(['username' => $username]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($password, $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['user_id'] = $user['id'];
    header('Location: protected.php');
    exit();
  } else {
    echo 'Invalid username or password';
  }

?>