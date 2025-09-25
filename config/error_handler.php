<?php
// Error handling configuration
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '../logs/error.log');

// Create logs directory if it doesn't exist
$logDir = '../logs/';
if (!file_exists($logDir)) {
    mkdir($logDir, 0777, true);
}

// Custom error handler
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    $errorMessage = date('Y-m-d H:i:s') . " Error [$errno]: $errstr in $errfile on line $errline\n";
    error_log($errorMessage, 3, '../logs/error.log');
    
    // For critical errors, you might want to send an email or notification
    if ($errno == E_ERROR || $errno == E_PARSE || $errno == E_CORE_ERROR) {
        // Log critical error
        error_log("CRITICAL ERROR: " . $errorMessage, 3, '../logs/critical.log');
    }
    
    return true; // Don't execute PHP internal error handler
}

// Set custom error handler
set_error_handler("customErrorHandler");

// Exception handler
function customExceptionHandler($exception) {
    $errorMessage = date('Y-m-d H:i:s') . " Exception: " . $exception->getMessage() . 
                   " in " . $exception->getFile() . " on line " . $exception->getLine() . "\n";
    error_log($errorMessage, 3, '../logs/exception.log');
    
    // For production, you might want to show a generic error page
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        // AJAX request
        header('Content-Type: application/json');
        echo json_encode(['error' => 'An error occurred. Please try again.']);
    } else {
        // Regular request
        include '../view/error.php';
    }
}

// Set exception handler
set_exception_handler("customExceptionHandler");

// Function to log user actions
function logUserAction($action, $details = '') {
    $logMessage = date('Y-m-d H:i:s') . " Action: $action - $details\n";
    error_log($logMessage, 3, '../logs/user_actions.log');
}

// Function to validate input
function validateInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to sanitize file uploads
function sanitizeFileName($fileName) {
    // Remove any path information
    $fileName = basename($fileName);
    
    // Remove special characters
    $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '', $fileName);
    
    // Ensure unique filename
    $extension = pathinfo($fileName, PATHINFO_EXTENSION);
    $name = pathinfo($fileName, PATHINFO_FILENAME);
    $counter = 1;
    $newFileName = $fileName;
    
    while (file_exists('../view/img/movieImg/' . $newFileName)) {
        $newFileName = $name . '_' . $counter . '.' . $extension;
        $counter++;
    }
    
    return $newFileName;
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['customerID']) || isset($_SESSION['adminID']);
}

// Function to check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Function to redirect with message
function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header("Location: $url");
    exit();
}

// Function to display messages
function displayMessages() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'info';
        unset($_SESSION['message'], $_SESSION['message_type']);
        
        return "<div class='alert alert-$type alert-dismissible fade show' role='alert'>
                    $message
                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                </div>";
    }
    return '';
}

// CSRF protection
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Rate limiting
function checkRateLimit($action, $limit = 10, $timeWindow = 60) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $key = "rate_limit:$action:$ip";
    
    // This is a simple implementation. In production, use Redis or similar
    $currentTime = time();
    $attempts = isset($_SESSION[$key]) ? $_SESSION[$key] : [];
    
    // Remove old attempts
    $attempts = array_filter($attempts, function($timestamp) use ($currentTime, $timeWindow) {
        return $timestamp > ($currentTime - $timeWindow);
    });
    
    // Check if limit exceeded
    if (count($attempts) >= $limit) {
        return false;
    }
    
    // Add current attempt
    $attempts[] = $currentTime;
    $_SESSION[$key] = $attempts;
    
    return true;
}
?>
