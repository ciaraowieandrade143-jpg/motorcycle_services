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
$serviceName = htmlspecialchars($input['serviceName'] ?? '');
$servicePrice = floatval($input['servicePrice'] ?? 0);
$customerName = htmlspecialchars($input['customerName'] ?? '');
$customerEmail = filter_var($input['customerEmail'] ?? '', FILTER_SANITIZE_EMAIL);
$customerPhone = htmlspecialchars($input['customerPhone'] ?? '');
$motorcycleModel = htmlspecialchars($input['motorcycleModel'] ?? '');
$bookingDate = htmlspecialchars($input['bookingDate'] ?? '');
$bookingNotes = htmlspecialchars($input['bookingNotes'] ?? '');

// Validate required fields
if (empty($customerName) || empty($customerEmail) || empty($customerPhone) || empty($bookingDate)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit;
}

// Validate email
if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Insert into database
$sql = "INSERT INTO bookings (service_name, service_price, customer_name, customer_email, customer_phone, motorcycle_model, booking_date, notes, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}

$stmt->bind_param('sdsssss', $serviceName, $servicePrice, $customerName, $customerEmail, $customerPhone, $motorcycleModel, $bookingDate, $bookingNotes);

if ($stmt->execute()) {
    // Send confirmation email
    $to = $customerEmail;
    $subject = 'Booking Confirmation - ' . SITE_NAME;
    $message = "Thank you for booking with " . SITE_NAME . "!\n\n";
    $message .= "Booking Details:\n";
    $message .= "Service: " . $serviceName . "\n";
    $message .= "Price: \$" . $servicePrice . "\n";
    $message .= "Motorcycle: " . $motorcycleModel . "\n";
    $message .= "Booking Date: " . $bookingDate . "\n\n";
    $message .= "We will contact you at " . $customerPhone . " to confirm.\n\n";
    $message .= "Contact us: " . ADMIN_EMAIL;
    
    $headers = "From: " . ADMIN_EMAIL . "\r\nContent-Type: text/plain; charset=UTF-8";
    
    mail($to, $subject, $message, $headers);
    
    // Send notification to admin
    $admin_subject = 'New Booking - ' . $serviceName;
    $admin_message = "New booking received:\n\n";
    $admin_message .= "Customer: " . $customerName . "\n";
    $admin_message .= "Email: " . $customerEmail . "\n";
    $admin_message .= "Phone: " . $customerPhone . "\n";
    $admin_message .= "Service: " . $serviceName . "\n";
    $admin_message .= "Motorcycle: " . $motorcycleModel . "\n";
    $admin_message .= "Booking Date: " . $bookingDate . "\n";
    $admin_message .= "Notes: " . $bookingNotes;
    
    mail(ADMIN_EMAIL, $admin_subject, $admin_message, $headers);
    
    echo json_encode(['success' => true, 'message' => 'Booking confirmed!', 'booking_id' => $stmt->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error creating booking: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>