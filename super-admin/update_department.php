<?php
include('../connection.php');

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dept_id = $_POST['dept_id'];
    $dept_name = $_POST['dept_name'];
    $capacity = $_POST['dept_capacity'];
    $image_path = null;

    // Handle file upload if a new image is provided
    if (isset($_FILES['dept_image']) && $_FILES['dept_image']['error'] == UPLOAD_ERR_OK) {
        $image_name = uniqid() . "_" . basename($_FILES['dept_image']['name']);
        $image_tmp = $_FILES['dept_image']['tmp_name'];
        $target_dir = "../assets/department_image";

        // Ensure the directory exists
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . "/" . $image_name;

        if (move_uploaded_file($image_tmp, $target_file)) {
            $image_path = $target_file;
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Failed to upload image';
            echo json_encode($response);
            exit;
        }
    }

    // Update the department details in the database
    if ($image_path) {
        $stmt = $conn->prepare("UPDATE tbl_department SET Dept_name = ?, Capacity = ?, Dept_image = ? WHERE Dept_id = ?");
        $stmt->bind_param("sisi", $dept_name, $capacity, $image_path, $dept_id);
    } else {
        $stmt = $conn->prepare("UPDATE tbl_department SET Dept_name = ?, Capacity = ? WHERE Dept_id = ?");
        $stmt->bind_param("sii", $dept_name, $capacity, $dept_id);
    }

    if ($stmt->execute()) {
        $response['status'] = 'success';
        $response['message'] = 'Department updated successfully';
        if ($image_path) {
            $response['image_path'] = $image_path;
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Error: ' . $stmt->error;
    }

    $stmt->close();
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

$conn->close();
echo json_encode($response);
?>