<?php
session_start();
require_once 'class/AjaxHandler.php';

// Set headers for AJAX
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

try {
    // Get action from POST data
    $action = $_POST['action'] ?? '';
    
    if (empty($action)) {
        throw new Exception('Action is required');
    }

    // Create AJAX handler instance
    $ajaxHandler = new AjaxHandler();
    
    // Handle the request
    $result = $ajaxHandler->handleRequest($action, $_POST);
    
    // Send response
    echo json_encode($result);
    
} catch (Exception $e) {
    // Log error for debugging
    error_log('AJAX Handler Error: ' . $e->getMessage());
    
    // Send error response
    echo json_encode([
        'success' => false,
        'message' => 'System error occurred',
        'debug' => false // Set to true for debugging
    ]);
}
?>
