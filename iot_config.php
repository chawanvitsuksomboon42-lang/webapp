<?php
// IoT Configuration and Helper Functions

// Check API key for IoT requests
function iot_check_key() {
    $key = isset($_REQUEST['key']) ? $_REQUEST['key'] : '';
    $validKey = 'mysecretkey123'; // Change this to your actual secret key
    
    if ($key !== $validKey) {
        http_response_code(401);
        iot_json(['ok' => false, 'error' => 'Invalid API key']);
        exit;
    }
}

// Return JSON response with proper headers
function iot_json($data) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
?>
