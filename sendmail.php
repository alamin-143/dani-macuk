<?php
// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set header to return JSON
header('Content-Type: application/json');

// Check if it's a POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get and sanitize input data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validate required fields
if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Name is required']);
    exit;
}

if (empty($email)) {
    echo json_encode(['success' => false, 'message' => 'Email is required']);
    exit;
}

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Message is required']);
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address']);
    exit;
}

// Sanitize inputs for security
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// YOUR EMAIL ADDRESS - WHERE YOU WANT TO RECEIVE FORM SUBMISSIONS
$to = "alamininsta@gmail.com"; // 🔴 CHANGE THIS TO YOUR EMAIL ADDRESS

// Email subject
$subject = "New Contact Form Submission from $name";

// Email body (HTML format)
$body = "
<!DOCTYPE html>
<html>
<head>
    <title>New Contact Form Submission</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        h2 { color: #444; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #555; }
        .value { margin-top: 5px; padding: 10px; background: #f9f9f9; border-left: 4px solid #007bff; }
        .footer { margin-top: 30px; font-size: 12px; color: #777; text-align: center; }
    </style>
</head>
<body>
    <div class='container'>
        <h2>📬 New Contact Form Submission</h2>
        
        <div class='field'>
            <div class='label'>Name:</div>
            <div class='value'>" . $name . "</div>
        </div>
        
        <div class='field'>
            <div class='label'>Email:</div>
            <div class='value'>" . $email . "</div>
        </div>
        
        <div class='field'>
            <div class='label'>Message:</div>
            <div class='value'>" . nl2br($message) . "</div>
        </div>
        
        <div class='field'>
            <div class='label'>Submitted:</div>
            <div class='value'>" . date('F j, Y, g:i a') . "</div>
        </div>
        
        <div class='field'>
            <div class='label'>IP Address:</div>
            <div class='value'>" . $_SERVER['REMOTE_ADDR'] . "</div>
        </div>
        
        <div class='footer'>
            This email was sent from your website contact form.
        </div>
    </div>
</body>
</html>
";

// Email headers
$headers = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: " . $email . "\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Optional: Add CC or BCC
// $headers .= "Cc: your-cc@example.com\r\n";
// $headers .= "Bcc: your-bcc@example.com\r\n";

// Send email
if (mail($to, $subject, $body, $headers)) {
    echo json_encode(['success' => true, 'message' => 'Message sent successfully! We\'ll get back to you soon.']);
} else {
    // Log error for debugging
    error_log("Failed to send email from contact form. Name: $name, Email: $email");
    echo json_encode(['success' => false, 'message' => 'Failed to send message. Please try again later.']);
}
?>