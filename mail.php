<?php
// ─── BeaconFMO Contact Form Handler ───

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

// Collect and sanitize inputs
$fname   = htmlspecialchars(trim($_POST['fname'] ?? ''));
$lname   = htmlspecialchars(trim($_POST['lname'] ?? ''));
$email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone   = htmlspecialchars(trim($_POST['phone'] ?? ''));
$product = htmlspecialchars(trim($_POST['product'] ?? ''));
$volume  = htmlspecialchars(trim($_POST['volume'] ?? ''));

// Validate required fields
if (!$fname || !$lname || !$email || !$phone) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Invalid email address.']);
    exit;
}

// Build the email
$to      = 'info@beaconfmo.com';
$subject = "New Contracting Request - $fname $lname";

$body  = "New contracting request from BeaconFMO.com\n";
$body .= "--------------------------------------------\n\n";
$body .= "Name:       $fname $lname\n";
$body .= "Email:      $email\n";
$body .= "Phone:      $phone\n";
$body .= "Product:    " . ($product ?: 'Not specified') . "\n";
$body .= "Volume:     " . ($volume ?: 'Not specified') . "\n";
$body .= "\n--------------------------------------------\n";
$body .= "Submitted: " . date('F j, Y \a\t g:i A T') . "\n";

// Hostinger requires From to be a real mailbox on the domain
$headers  = "From: info@beaconfmo.com\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send with -f flag to set envelope sender (required by many shared hosts)
$sent = mail($to, $subject, $body, $headers, '-f info@beaconfmo.com');

header('Content-Type: application/json');

if ($sent) {
    echo json_encode(['status' => 'success', 'message' => 'Your request has been submitted.']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Something went wrong. Please email us directly at info@beaconfmo.com']);
}
