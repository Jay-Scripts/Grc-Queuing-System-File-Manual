<?php
include '../connection.php';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve the form data
    $Wind_id = $_POST['Wind_id'];
    $Wind_name = $_POST['Wind_name'];
    $wind_dept = $_POST['wind_dept'];
    $Window_clerk = $_POST['Window_clerk']; // Assuming you want to update the window clerk as well

    // SQL query to update the window details
    $sql = "UPDATE tbl_windows SET 
                Wind_name = ?, 
                wind_dept = ?, 
                Window_clerk = ? 
            WHERE Wind_id = ?";

    // Prepare and bind parameters
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssi", $Wind_name, $wind_dept, $Window_clerk, $Wind_id);

        // Execute the statement
        if ($stmt->execute()) {
            ?>
           
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>;
            <script>
                    Swal.fire({
                        title: 'Update Successful!',
                        icon: 'success',
                        draggable: true
                    }).then(() => {
                        window.location.href = 'manage-windows.php';
                    });
                  </script>
            <?php
        } else {
            // Handle the error
            echo "<script>alert('Error updating record.'); window.location.href = 'your_page.php';</script>";
        }
        
        $stmt->close();
    } else {
        // If preparation fails
        echo "<script>alert('Failed to prepare the SQL statement.'); window.location.href = 'your_page.php';</script>";
    }
}

$conn->close();
?>
