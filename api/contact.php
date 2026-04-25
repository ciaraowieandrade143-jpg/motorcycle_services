<?php
header('Content-Type: application/json');
require_once '../config.php';

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

// Validate input
$name = htmlspecialchars($input['name'] ?? '');
$email = filter_var($input['email'] ?? '', FILTER_SANITIZE_EMAIL);
$subject = htmlspecialchars($input['subject'] ?? '');
$message_text = htmlspecialchars($input['message'] ?? '');

// Validate required fields
if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all fields']);
    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Insert into database
$sql = "INSERT INTO contact_messages (name, email, subject, message, created_at) 
        VALUES (?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}

$stmt->bind_param('ssss', $name, $email, $subject, $message_text);

if ($stmt->execute()) {
    // Send confirmation email to user
    $to = $email;
    $subject_conf = 'We received your message - ' . SITE_NAME;
    $message_conf = "Dear " . $name . ",\n\n";
    $message_conf .= "Thank you for contacting " . SITE_NAME . ".\n";
    $message_conf .= "We have received your message and will get back to you shortly.\n\n";
    $message_conf .= "Your message:\n" . $message_text . "\n\n";
    $message_conf .= "Best regards,\n" . SITE_NAME . " Team";
    
    $headers = "From: " . ADMIN_EMAIL . "\r\nContent-Type: text/plain; charset=UTF-8";
    
    mail($to, $subject_conf, $message_conf, $headers);
    
    // Send notification to admin
    $admin_message = "New contact form submission:\n\n";
    $admin_message .= "Name: " . $name . "\n";
    $admin_message .= "Email: " . $email . "\n";
    $admin_message .= "Subject: " . $subject . "\n\n";
    $admin_message .= "Message:\n" . $message_text;
    
    mail(ADMIN_EMAIL, 'New Contact Form Submission: ' . $subject, $admin_message, $headers);
    
    echo json_encode(['success' => true, 'message' => 'Message sent successfully!', 'message_id' => $stmt->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error sending message: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>