<?php
// Configuration
$to_email = "your-email@example.com"; // Change this to your email
$subject_prefix = "[Portfolio Contact] ";

// Security headers
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Rate limiting (simple session-based)
session_start();
$rate_limit_time = 60; // seconds between submissions
if (isset($_SESSION['last_submission'])) {
    $time_since_last = time() - $_SESSION['last_submission'];
    if ($time_since_last < $rate_limit_time) {
        http_response_code(429);
        echo json_encode([
            'success' => false, 
            'message' => 'Please wait ' . ($rate_limit_time - $time_since_last) . ' seconds before submitting again.'
        ]);
        exit;
    }
}

// Sanitize and validate input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Get and validate POST data
$name = isset($_POST['name']) ? sanitize_input($_POST['name']) : '';
$email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
$subject = isset($_POST['subject']) ? sanitize_input($_POST['subject']) : '';
$message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';

// Validation
$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Name must be at least 2 characters long';
}

if (empty($email) || !validate_email($email)) {
    $errors[] = 'Please provide a valid email address';
}

if (empty($subject) || strlen($subject) < 3) {
    $errors[] = 'Subject must be at least 3 characters long';
}

if (empty($message) || strlen($message) < 10) {
    $errors[] = 'Message must be at least 10 characters long';
}

// Check for spam patterns
$spam_patterns = ['viagra', 'cialis', 'casino', 'lottery', 'winner'];
$combined_text = strtolower($name . ' ' . $subject . ' ' . $message);
foreach ($spam_patterns as $pattern) {
    if (strpos($combined_text, $pattern) !== false) {
        $errors[] = 'Your message was flagged as spam';
        break;
    }
}

// Return validation errors
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => implode(', ', $errors)
    ]);
    exit;
}

// Prepare email
$email_subject = $subject_prefix . $subject;
$email_body = "New contact form submission from portfolio website\n\n";
$email_body .= "Name: " . $name . "\n";
$email_body .= "Email: " . $email . "\n";
$email_body .= "Subject: " . $subject . "\n\n";
$email_body .= "Message:\n" . $message . "\n\n";
$email_body .= "---\n";
$email_body .= "Sent from: " . $_SERVER['HTTP_HOST'] . "\n";
$email_body .= "IP Address: " . $_SERVER['REMOTE_ADDR'] . "\n";
$email_body .= "Date: " . date('Y-m-d H:i:s') . "\n";

// Email headers
$headers = [
    'From: ' . $email,
    'Reply-To: ' . $email,
    'X-Mailer: PHP/' . phpversion(),
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8'
];

// Send email
$mail_sent = mail($to_email, $email_subject, $email_body, implode("\r\n", $headers));

if ($mail_sent) {
    // Update rate limiting
    $_SESSION['last_submission'] = time();
    
    // Log successful submission (optional)
    $log_entry = date('Y-m-d H:i:s') . " - Message from: $name ($email)\n";
    file_put_contents('contact_log.txt', $log_entry, FILE_APPEND | LOCK_EX);
    
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your message! I will get back to you soon.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Sorry, there was an error sending your message. Please try again later or contact me directly.'
    ]);
}
?>
