<?php
session_start();

// Unset all session variables
$_SESSION = [];

// Get session cookie parameters
$params = session_get_cookie_params();

// Delete the session cookie
setcookie(
  session_name(),
  '',
  time() - 3600,
  $params['path'],
  $params['domain'],
  $params['secure'],
  $params['httponly']
  );

// Destroy the session
session_destroy();

// Redirect to the login page
header('Location: index.php');

// Ensure no further code is executed after the redirect
exit();
?>