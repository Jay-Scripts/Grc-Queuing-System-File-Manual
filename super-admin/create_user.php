<?php
include('../connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emp_id = $_POST['superAdminEmployeeID'] ?? $_POST['StaffEmployeeID'];
    $fname = $_POST['superAdminFullName'] ?? $_POST['StaffFullName'];
    $password = password_hash($_POST['superAdminPassword'] ?? $_POST['StaffPassword'], PASSWORD_DEFAULT);
    $department = $_POST['department'] ?? null;
    $role = isset($_POST['createSuperAdmin']) ? 'Super-Admin' : 'Staff';
    $status = 'active';
    $reg_date = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO tbl_user (emp_id, fname, password, department, role, status, reg_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $emp_id, $fname, $password, $department, $role, $status, $reg_date);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
