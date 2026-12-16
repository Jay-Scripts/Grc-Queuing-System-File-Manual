<?php
require_once __DIR__ . "/../auto_login.php";
include '../connection.php'; // Include your database connection

// Get the department from the session
$dept_name = $_SESSION['department'];

// Fetch windows assigned to the department
$query = "SELECT * FROM tbl_windows WHERE wind_dept = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $dept_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Fetch the current queue number from tbl_queue based on the window and department
        $window_name = $row['wind_name'];
        $queue_query = "SELECT queue_number FROM tbl_queue WHERE window_name = ? AND department = ? AND status = 'Serving' ORDER BY created_at LIMIT 1";
        $queue_stmt = $conn->prepare($queue_query);
        $queue_stmt->bind_param("ss", $window_name, $dept_name);
        $queue_stmt->execute();
        $queue_result = $queue_stmt->get_result();
        $queue_number = $queue_result->fetch_assoc()['queue_number'] ?? '—'; // alt + 0151
        ?>
        <div class="relative bg-white text-black p-8 sm:p-16 md:p-32 rounded-lg flex justify-center items-center shadow-lg queue-number-<?= htmlspecialchars($queue_number); ?>">
            <div class="absolute top-0 left-0 w-full text-center bg-red-900 font-bold text-white p-2 rounded-t-lg">
                <?= htmlspecialchars($window_name); ?>
            </div>
            <div class="text-6xl sm:text-7xl md:text-9xl font-bold">
                <?= htmlspecialchars($queue_number); ?>
            </div>
        </div>
        <?php
        $queue_stmt->close();
    }
} else {
    echo "<p class='text-center text-gray-500 font-bold'>No windows assigned to this department.</p>";
}

$stmt->close();
?>
