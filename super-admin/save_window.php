<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
include '../connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $windowName = mysqli_real_escape_string($conn, $_POST['windowName']);
    $department = mysqli_real_escape_string($conn, $_POST['department']); // This will now hold Dept_name

    // Validate form data
    if (!empty($windowName) && !empty($department)) {
        // Check if the combination of windowName and department already exists
        $checkQuery = "SELECT * FROM tbl_windows WHERE Wind_name = '$windowName' AND wind_dept = '$department'";
        $checkResult = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            // If the combination exists, redirect back with an error message
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'A window with the same name and department already exists.',
                        icon: 'error',
                        confirmButtonText: 'Back'
                    }).then(() => {
                        window.history.back();
                    });
                });
            </script>";
        } else {
            // Insert data into tbl_windows, using the Dept_name
            $sql = "INSERT INTO tbl_windows (Wind_name, wind_dept) VALUES ('$windowName', '$department')";

            if (mysqli_query($conn, $sql)) {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Window added successfully!',
                            icon: 'success',
                            draggable: true,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = 'manage-windows.php'; // Redirect after success
                        });
                    });
                </script>";
            } else {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Error!',
                            text: '" . mysqli_error($conn) . "',
                            icon: 'error',
                            confirmButtonText: 'Back'
                        }).then(() => {
                            window.history.back();
                        });
                    });
                </script>";
            }
        }
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Incomplete Fields!',
                    text: 'Please fill in all fields.',
                    icon: 'warning',
                    confirmButtonText: 'Back'
                }).then(() => {
                    window.history.back();
                });
            });
        </script>";
    }
}

mysqli_close($conn);
?>
