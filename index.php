<?php
// Enable CORS for frontend connection
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config/database.php';

// Get the request URI and method
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Parse the path - extract endpoint from URL
$path = parse_url($requestUri, PHP_URL_PATH);
$pathParts = explode('/', trim($path, '/'));

// Find the 'api' segment and get what comes after
$apiIndex = array_search('api', $pathParts);
$endpoint = isset($pathParts[$apiIndex + 1]) ? $pathParts[$apiIndex + 1] : '';
$id = isset($pathParts[$apiIndex + 2]) ? $pathParts[$apiIndex + 2] : null;

// Route to correct handler
switch ($endpoint) {
    case 'students':
        require_once 'api/students.php';
        handleStudents($requestMethod, $id);
        break;
    default:
        http_response_code(404);
        echo json_encode([
            "success" => false,
            "message" => "Endpoint not found. Available endpoints: /api/students"
        ]);
        break;
}
?>
