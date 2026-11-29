<?php
/**
 * Contact Form Submission Endpoint
 * Handles both AJAX/Fetch JSON requests and standard POST fallback.
 * Arnold A. Malon Jr. Portfolio
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
          || (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false)
          || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
        exit;
    } else {
        header('Location: contact.php');
        exit;
    }
}

// Extract and sanitize inputs
$name    = clean_input($_POST['name'] ?? '');
$email   = clean_input($_POST['email'] ?? '');
$subject = clean_input($_POST['subject'] ?? '');
$message = clean_input($_POST['message'] ?? '');

$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Please provide your full name.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if (empty($subject) || strlen($subject) < 3) {
    $errors[] = 'Please enter a subject (at least 3 characters).';
}

if (empty($message) || strlen($message) < 10) {
    $errors[] = 'Please write a message with at least 10 characters.';
}

if (!empty($errors)) {
    $errMsg = implode(' ', $errors);
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $errMsg]);
        exit;
    } else {
        set_flash('error', $errMsg);
        header('Location: contact.php');
        exit;
    }
}

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message, is_read, created_at) VALUES (?, ?, ?, ?, 0, NOW())");
    $stmt->execute([$name, $email, $subject, $message]);

    $successMsg = "Thank you, {$name}! Your message has been sent successfully. I will get back to you shortly.";

    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => $successMsg]);
        exit;
    } else {
        set_flash('success', $successMsg);
        header('Location: contact.php');
        exit;
    }
} catch (Exception $e) {
    $failMsg = "Sorry, there was a problem saving your message. Please try again.";
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $failMsg]);
        exit;
    } else {
        set_flash('error', $failMsg);
        header('Location: contact.php');
        exit;
    }
}
