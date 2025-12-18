<?php
// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database configuration
require_once 'config/database.php';

// Set JSON header for AJAX response
header('Content-Type: application/json');

// Initialize response array
$response = ['success' => false, 'message' => ''];

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method';
    echo json_encode($response);
    exit;
}

// Get and sanitize input data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validate required fields
if (empty($name)) {
    $response['message'] = 'Please enter your name';
    echo json_encode($response);
    exit;
}

if (empty($email)) {
    $response['message'] = 'Please enter your email address';
    echo json_encode($response);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['message'] = 'Please enter a valid email address';
    echo json_encode($response);
    exit;
}

if (empty($subject)) {
    $response['message'] = 'Please select a subject';
    echo json_encode($response);
    exit;
}

if (empty($message)) {
    $response['message'] = 'Please enter your message';
    echo json_encode($response);
    exit;
}

// Additional security checks
if (strlen($name) > 100) {
    $response['message'] = 'Name is too long (max 100 characters)';
    echo json_encode($response);
    exit;
}

if (strlen($email) > 100) {
    $response['message'] = 'Email is too long (max 100 characters)';
    echo json_encode($response);
    exit;
}

if (strlen($message) > 5000) {
    $response['message'] = 'Message is too long (max 5000 characters)';
    echo json_encode($response);
    exit;
}

// Get client IP address
function getClientIP() {
    $ip_keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($ip_keys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, 
                    FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0';
}

// Get user agent
$user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';

try {
    // Create database connection
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }
    
    // Set charset to handle special characters
    $conn->set_charset("utf8mb4");
    
    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO contact_submissions (name, email, subject, message, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    // Bind parameters
    $ip_address = getClientIP();
    $stmt->bind_param("ssssss", $name, $email, $subject, $message, $ip_address, $user_agent);
    
    // Execute the statement
    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Thank you for your message! We will get back to you soon.';
        
        // Optional: Send email notification (uncomment if needed)
        // sendEmailNotification($name, $email, $subject, $message);
        
    } else {
        throw new Exception("Failed to save your message. Please try again.");
    }
    
    // Close statement and connection
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    $response['message'] = 'An error occurred: ' . $e->getMessage();
}

// Send JSON response
echo json_encode($response);

// Optional: Function to send email notification
function sendEmailNotification($name, $email, $subject, $message) {
    $to = "support@learnquest.com";
    $subject = "New Contact Form Submission: " . $subject;
    $body = "Name: $name\nEmail: $email\nSubject: $subject\n\nMessage:\n$message";
    $headers = "From: $email";
    
    // Use mail() function or PHPMailer for better email handling
    @mail($to, $subject, $body, $headers);
}
?>
