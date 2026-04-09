<?php
/**
 * submit_contact.php — Handles contact form submissions
 */
session_start();

// CSRF validation
if (!isset($_POST['csrf_token'], $_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf_token'])) {
    $_SESSION['error'] = 'Security token mismatch.';
    header('Location: index.php');
    exit;
}

// Validate fields
$name    = mb_substr(strip_tags($_POST['name'] ?? ''), 0, 100);
$email   = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$message = mb_substr(strip_tags($_POST['message'] ?? ''), 0, 2000);

if (!$name || !$email || strlen($message) < 5) {
    $_SESSION['error'] = 'Please fill in all required fields.';
    header('Location: index.php');
    exit;
}

// Save to JSON file
if (!is_dir('data')) mkdir('data', 0750, true);
$contacts = json_decode(file_get_contents('data/contacts.json') ?: '[]', true);
$contacts[] = ['timestamp' => date('Y-m-d H:i:s'), 'name' => $name, 'email' => $email, 'message' => $message];
file_put_contents('data/contacts.json', json_encode($contacts, JSON_PRETTY_PRINT), LOCK_EX);

// Auto-reply email
$subject = 'Thank you for reaching out — EndoAware';
$body    = "Hi {$name},\n\nThank you for your message. We will get back to you soon.\n\nThe EndoAware Team";
$headers = "From: noreply@endoaware.org\r\nContent-Type: text/plain; charset=UTF-8";
mail($email, $subject, $body, $headers);

$_SESSION['success'] = "Thank you, {$name}! Your message has been received.";
header('Location: index.php');
exit;
