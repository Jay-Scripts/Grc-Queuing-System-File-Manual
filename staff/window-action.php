<?php
include '../connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['startTransaction'])) {
        $windowDepartment = $_POST['windowDepartment'];
        $window_name = $_POST['window_name'];

        date_default_timezone_set('Asia/Manila');
        $created_at = date("Y-m-d H:i:s");
        $today = date("Y-m-d");

        try {
            // Start a transaction
            $conn->begin_transaction();

            // Lock relevant rows to prevent race conditions
            $lockQuery = "SELECT * FROM tbl_queue WHERE DATE(created_at) = ? AND department = ? FOR UPDATE";
            $stmt_lock = $conn->prepare($lockQuery);
            $stmt_lock->bind_param("ss", $today, $windowDepartment);
            $stmt_lock->execute();
            $lockResult = $stmt_lock->get_result();

            if ($lockResult->num_rows > 0) {
                // Update the first pending queue to "Serving"
                $updateQuery = "UPDATE tbl_queue 
                                SET window_name = ?, status = 'Serving' 
                                WHERE status = 'Pending' 
                                AND department = ? 
                                ORDER BY queue_number ASC LIMIT 1";
                $stmt_update = $conn->prepare($updateQuery);
                $stmt_update->bind_param("ss", $window_name, $windowDepartment);
                if (!$stmt_update->execute()) {
                    throw new Exception("Error updating queue status.");
                }

                // Get the assigned queue number
                $getQueueQuery = "SELECT queue_number FROM tbl_queue 
                                  WHERE window_name = ? 
                                  AND status = 'Serving' 
                                  AND department = ? 
                                  LIMIT 1";
                $stmt_getQueue = $conn->prepare($getQueueQuery);
                $stmt_getQueue->bind_param("ss", $window_name, $windowDepartment);
                $stmt_getQueue->execute();
                $queueResult = $stmt_getQueue->get_result();
                $rowQueue = $queueResult->fetch_assoc();
                $current_queue_number = $rowQueue['queue_number'];

                $res = [
                    'status' => 200,
                    'message' => 'Transaction started successfully',
                    'queue_number' => $current_queue_number
                ];
            } else {
                // Generate a unique batch ID for the department
                $batchQuery = "SELECT IFNULL(MAX(batch_id), 0) + 1 AS new_batch FROM tbl_queue WHERE department = ?";
                $stmt_batch = $conn->prepare($batchQuery);
                $stmt_batch->bind_param("s", $windowDepartment);
                $stmt_batch->execute();
                $batchResult = $stmt_batch->get_result();
                $batchRow = $batchResult->fetch_assoc();
                $batch_id = $batchRow['new_batch'];
                $stmt_batch->close();

                // Fetch department capacity
                $capacityQuery = "SELECT Capacity FROM tbl_department WHERE Dept_name = ?";
                $stmt_capacity = $conn->prepare($capacityQuery);
                $stmt_capacity->bind_param("s", $windowDepartment);
                $stmt_capacity->execute();
                $capacityResult = $stmt_capacity->get_result();
                $capacityRow = $capacityResult->fetch_assoc();
                $capacity = $capacityRow['Capacity'];

                // Insert new queue numbers
                $insertQuery = "INSERT INTO tbl_queue (queue_number, batch_id, created_at, department, status) 
                                VALUES (?, ?, ?, ?, 'Pending')";
                $stmt_insert = $conn->prepare($insertQuery);

                for ($queue_number = 1; $queue_number <= $capacity; $queue_number++) {
                    $stmt_insert->bind_param("iiss", $queue_number, $batch_id, $created_at, $windowDepartment);
                    if (!$stmt_insert->execute()) {
                        throw new Exception("Error inserting queue numbers.");
                    }
                }

                // Assign the first queue to the window
                $assignQuery = "UPDATE tbl_queue 
                                SET window_name = ?, status = 'Serving' 
                                WHERE queue_number = 1 
                                AND batch_id = ? 
                                AND department = ?";
                $stmt_assign = $conn->prepare($assignQuery);
                $stmt_assign->bind_param("sis", $window_name, $batch_id, $windowDepartment);
                if (!$stmt_assign->execute()) {
                    throw new Exception("Error assigning queue to window.");
                }

                $res = [
                    'status' => 200,
                    'message' => 'Transaction started successfully',
                    'queue_number' => 1
                ];
            }

            // Commit the transaction
            $conn->commit();
        } catch (Exception $e) {
            $conn->rollback();
            $res = [
                'status' => 500,
                'message' => 'Failed to start transaction: ' . $e->getMessage()
            ];
        }

        echo json_encode($res);
        exit;
    }

 elseif (isset($_POST['endTransaction'])) {
        $window_name = $_POST['window_name'];
        $department = $_POST['department'];

        try {
            // Mark all serving queues as completed for the current window
            $sql_complete_queue = "UPDATE tbl_queue SET status = 'Completed' WHERE window_name = ? AND status = 'Serving' AND department = ?";
            $stmt_complete_queue = $conn->prepare($sql_complete_queue);
            $stmt_complete_queue->bind_param("ss", $window_name, $department);
            $stmt_complete_queue->execute();
            $stmt_complete_queue->close();

            // Check if any other windows in the department are still serving
            $sql_check_serving = "SELECT COUNT(*) AS serving_count FROM tbl_queue WHERE status = 'Serving' AND department = ?";
            $stmt_check_serving = $conn->prepare($sql_check_serving);
            $stmt_check_serving->bind_param("s", $department);
            $stmt_check_serving->execute();
            $result_check_serving = $stmt_check_serving->get_result();
            $row_check_serving = $result_check_serving->fetch_assoc();
            $serving_count = $row_check_serving['serving_count'];
            $stmt_check_serving->close();

            if ($serving_count == 0) {
                // If no windows are serving, delete all pending queues for the department
                $sql_delete_pending = "DELETE FROM tbl_queue WHERE status = 'Pending' AND department = ?";
                $stmt_delete_pending = $conn->prepare($sql_delete_pending);
                $stmt_delete_pending->bind_param("s", $department);
                $stmt_delete_pending->execute();
                $stmt_delete_pending->close();
            }

            $res = [
                'status' => 200,
                'message' => 'Transaction ended successfully' . ($serving_count == 0 ? ' and pending queues deleted' : '')
            ];
        } catch (Exception $e) {
            $res = [
                'status' => 500,
                'message' => 'Failed to end the transaction: ' . $e->getMessage()
            ];
        }

        echo json_encode($res);
        exit;
    } elseif (isset($_POST['next'])) {
        $window_name = $_POST['window_name'];
        $department = $_POST['department'];
    
        try {
            // Get department capacity
            $sql_capacity = "SELECT Capacity FROM tbl_department WHERE Dept_name = ?";
            $stmt_capacity = $conn->prepare($sql_capacity);
            $stmt_capacity->bind_param("s", $department);
            $stmt_capacity->execute();
            $result_capacity = $stmt_capacity->get_result();
            $row_capacity = $result_capacity->fetch_assoc();
            $capacity = $row_capacity['Capacity'];
            $stmt_capacity->close();
    
            // Mark current queue as completed
            $sql_complete_queue = "UPDATE tbl_queue SET status = 'Completed' 
                                   WHERE window_name = ? AND status = 'Serving' AND department = ?";
            $stmt_complete_queue = $conn->prepare($sql_complete_queue);
            $stmt_complete_queue->bind_param("ss", $window_name, $department);
            $stmt_complete_queue->execute();
            $stmt_complete_queue->close();
    
            // Get the next pending queue (regardless of batch, ordered by batch and queue_number)
            $sql_get_next_queue = "SELECT queue_number, batch_id FROM tbl_queue 
                                   WHERE status = 'Pending' AND department = ? 
                                   ORDER BY batch_id ASC, queue_number ASC LIMIT 1";
            $stmt_get_next_queue = $conn->prepare($sql_get_next_queue);
            $stmt_get_next_queue->bind_param("s", $department);
            $stmt_get_next_queue->execute();
            $result_next_queue = $stmt_get_next_queue->get_result();
            $row_next_queue = $result_next_queue->fetch_assoc();
            $stmt_get_next_queue->close();
    
            if ($row_next_queue) {
                $next_queue_number = $row_next_queue['queue_number'];
                $next_batch_id = $row_next_queue['batch_id'];
    
                // Assign next pending queue to the window
                $sql_update_next_queue = "UPDATE tbl_queue SET window_name = ?, status = 'Serving' 
                                          WHERE queue_number = ? AND batch_id = ? AND department = ?";
                $stmt_update_next_queue = $conn->prepare($sql_update_next_queue);
                $stmt_update_next_queue->bind_param("siis", $window_name, $next_queue_number, $next_batch_id, $department);
                $stmt_update_next_queue->execute();
                $stmt_update_next_queue->close();
    
                $res = [
                    'status' => 200,
                    'message' => 'Next queue number served successfully!',
                    'queue_number' => $next_queue_number
                ];
            } else {
                // If no pending queue found, create a new batch
                $sql_get_max_batch = "SELECT MAX(batch_id) AS max_batch FROM tbl_queue WHERE department = ?";
                $stmt_get_max_batch = $conn->prepare($sql_get_max_batch);
                $stmt_get_max_batch->bind_param("s", $department);
                $stmt_get_max_batch->execute();
                $result_max_batch = $stmt_get_max_batch->get_result();
                $row_max_batch = $result_max_batch->fetch_assoc();
                $current_batch_id = $row_max_batch ? $row_max_batch['max_batch'] : 0;
                $stmt_get_max_batch->close();
    
                $new_batch_id = $current_batch_id + 1;
                for ($i = 1; $i <= $capacity; $i++) {
                    $sql_insert_queue = "INSERT INTO tbl_queue (queue_number, batch_id, created_at, department, status) 
                                         VALUES (?, ?, NOW(), ?, 'Pending')";
                    $stmt_insert_queue = $conn->prepare($sql_insert_queue);
                    $stmt_insert_queue->bind_param("iis", $i, $new_batch_id, $department);
                    $stmt_insert_queue->execute();
                    $stmt_insert_queue->close();
                }
    
                // Assign the first queue in the new batch
                $sql_update_new_batch = "UPDATE tbl_queue SET window_name = ?, status = 'Serving' 
                                         WHERE queue_number = 1 AND batch_id = ? AND department = ?";
                $stmt_update_new_batch = $conn->prepare($sql_update_new_batch);
                $stmt_update_new_batch->bind_param("sis", $window_name, $new_batch_id, $department);
                $stmt_update_new_batch->execute();
                $stmt_update_new_batch->close();
    
                $res = [
                    'status' => 200,
                    'message' => 'New batch created and first queue served!',
                    'queue_number' => 1
                ];
            }
        } catch (Exception $e) {
            $res = [
                'status' => 500,
                'message' => 'Failed to process the next queue: ' . $e->getMessage()
            ];
        }
    
        echo json_encode($res);
        exit;
    } elseif (isset($_POST['break'])) {
        $window_name = $_POST['window_name'];
        $department = $_POST['department'];

        try {
            // Mark the current serving queue as 'Break'
            $sql_break_queue = "UPDATE tbl_queue SET status = 'Break' WHERE window_name = ? AND status = 'Serving' AND department = ?";
            $stmt_break_queue = $conn->prepare($sql_break_queue);
            $stmt_break_queue->bind_param("ss", $window_name, $department);
            $stmt_break_queue->execute();
            $stmt_break_queue->close();

            $res = [
                'status' => 200,
                'message' => 'Break status set successfully',
                'queue_number' => 'BRK'
            ];
        } catch (Exception $e) {
            $res = [
                'status' => 500,
                'message' => 'Failed to set break status: ' . $e->getMessage()
            ];
        }

        echo json_encode($res);
        exit;
    } elseif (isset($_POST['endBreak'])) {
        $window_name = $_POST['window_name'];
        $department = $_POST['department'];

        try {
            // Get the next pending queue (regardless of batch, ordered by batch and queue_number)
            $sql_get_next_queue = "SELECT queue_number, batch_id FROM tbl_queue 
                                   WHERE status = 'Pending' AND department = ? 
                                   ORDER BY batch_id ASC, queue_number ASC LIMIT 1";
            $stmt_get_next_queue = $conn->prepare($sql_get_next_queue);
            $stmt_get_next_queue->bind_param("s", $department);
            $stmt_get_next_queue->execute();
            $result_next_queue = $stmt_get_next_queue->get_result();
            $row_next_queue = $result_next_queue->fetch_assoc();
            $stmt_get_next_queue->close();

            if ($row_next_queue) {
                $next_queue_number = $row_next_queue['queue_number'];
                $next_batch_id = $row_next_queue['batch_id'];

                // Assign next pending queue to the window
                $sql_update_next_queue = "UPDATE tbl_queue SET window_name = ?, status = 'Serving' 
                                          WHERE queue_number = ? AND batch_id = ? AND department = ?";
                $stmt_update_next_queue = $conn->prepare($sql_update_next_queue);
                $stmt_update_next_queue->bind_param("siis", $window_name, $next_queue_number, $next_batch_id, $department);
                $stmt_update_next_queue->execute();
                $stmt_update_next_queue->close();

                $res = [
                    'status' => 200,
                    'message' => 'Break ended and next queue number served successfully!',
                    'queue_number' => $next_queue_number
                ];
            } else {
                $res = [
                    'status' => 404,
                    'message' => 'No pending queue found to serve after break.'
                ];
            }
        } catch (Exception $e) {
            $res = [
                'status' => 500,
                'message' => 'Failed to end break: ' . $e->getMessage()
            ];
        }

        echo json_encode($res);
        exit;
    } elseif (isset($_POST['endCall'])) {
        $window_name = $_POST['window_name'];
        $department = $_POST['department'];

        try {
            // Clear animations for the specific window only
            $data = json_decode(file_get_contents('animation_trigger.txt'), true) ?? [];
            if (isset($data[$department])) {
                $data[$department] = array_filter($data[$department], function ($entry) use ($window_name) {
                    return $entry['window_name'] !== $window_name;
                });
            }
            file_put_contents('animation_trigger.txt', json_encode($data));

            $res = [
                'status' => 200,
                'message' => 'End call triggered successfully for the specific window'
            ];
        } catch (Exception $e) {
            $res = [
                'status' => 500,
                'message' => 'Failed to end call: ' . $e->getMessage()
            ];
        }

        echo json_encode($res);
        exit();
    }
}
?>