<?php
require_once __DIR__ . "/../auto_login.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $queue_number = $_POST['queue_number'];
    $window_name = $_POST['window_name'];
    $department = $_POST['department'];

    // Get current data
    $data = json_decode(file_get_contents('animation_trigger.txt'), true) ?? [];
    
    // Initialize department array if not exists
    if (!isset($data[$department])) {
        $data[$department] = [];
    }
    
    // Add new call to the department's queue
    $data[$department][] = [
        'queue_number' => $queue_number,
        'window_name' => $window_name,
        'timestamp' => time() // Add timestamp for ordering
    ];
    
    file_put_contents('animation_trigger.txt', json_encode($data));
    echo json_encode(['status' => 200, 'message' => 'Animation queued']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $window_name = $_POST['window_name'];
    $department = $_POST['department'];

    // Get current data
    $data = json_decode(file_get_contents('animation_trigger.txt'), true) ?? [];
    
    // Remove only the specific window's animation
    if (isset($data[$department])) {
        $data[$department] = array_filter($data[$department], function ($entry) use ($window_name) {
            return $entry['window_name'] !== $window_name;
        });
    }
    
    file_put_contents('animation_trigger.txt', json_encode($data));
    echo json_encode(['status' => 200, 'message' => 'Animation removed for the specific window']);
    exit();
}

// SSE endpoint
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');

$data = json_decode(file_get_contents('animation_trigger.txt'), true) ?? [];
echo "data: " . json_encode($data) . "\n\n";
flush();
?>