<?php
include('../connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['emp_id'];
    $fname = $_POST['fullname'];
    $password = $_POST['password'];
    $department_name = $_POST['department']; // Get the department name
    $status = $_POST['status'];

    $hashed_password = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;

    if (!empty($hashed_password)) {
        $sql = "UPDATE tbl_user SET fname=?, password=?, department=?, status=? WHERE user_id=?";
    } else {
        $sql = "UPDATE tbl_user SET fname=?, department=?, status=? WHERE user_id=?";
    }

    if ($stmt = $conn->prepare($sql)) {
        if (!empty($hashed_password)) {
            $stmt->bind_param("ssssi", $fname, $hashed_password, $department_name, $status, $user_id);
        } else {
            $stmt->bind_param("sssi", $fname, $department_name, $status, $user_id);
        }

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "User updated successfully!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error executing query: " . $stmt->error]);
        }

        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "Error preparing statement: " . $conn->error]);
    }

    $conn->close();
}
?>