<?php
// Simulate a legitimate API endpoint that generates background noise
header('Content-Type: application/json');

// Log API access
error_log("API endpoint accessed from IP: " . $_SERVER['REMOTE_ADDR'] . " - Endpoint: /api.php");

$endpoints = [
    'status' => ['status' => 'healthy', 'version' => '1.2.3', 'uptime' => rand(10000, 99999)],
    'users' => ['total_users' => rand(150, 350), 'active_users' => rand(50, 150)],
    'stats' => ['requests_today' => rand(1000, 5000), 'errors' => rand(0, 10)],
    'health' => ['database' => 'ok', 'cache' => 'ok', 'disk_space' => rand(60, 90) . '%']
];

$endpoint = $_GET['endpoint'] ?? 'status';

if (isset($endpoints[$endpoint])) {
    echo json_encode($endpoints[$endpoint]);
    error_log("API response sent for endpoint: $endpoint");
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint not found']);
    error_log("API 404 error for endpoint: $endpoint from IP: " . $_SERVER['REMOTE_ADDR']);
}
?>