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

if (file_put_contents(__DIR__ . '/messages.txt',
json_encode($message, JSON_UNESCAPED_UNICODE) . PHP_EOL,
FILE_APPEND) === false) {
    exit('Failed to save message');
}

$_SESSION['message_success'] = 'Message posted successfully!';

header('Location: messages.php');
exit();
?>