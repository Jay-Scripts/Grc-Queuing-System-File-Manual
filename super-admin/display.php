<?php
require_once __DIR__ . "/../auto_login.php";

require_once __DIR__ . "/../auto_login.php";
$_SESSION['startTransaction'] = 'false';
$transaction = $_SESSION['startTransaction'];
$role = $_SESSION['role']; // Assuming user_role is stored in session

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/GRC/assets/chalk.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="icon" type="image/png" href="../assets/img/logogrc.png">
    <style>
             
@keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        25%, 75% {
            transform: translateY(-20px);
        }
        50% {
            transform: translateY(0);
        }
    }

    @keyframes rotate {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes jump {
        0%, 100% {
            transform: translateY(0);
        }
        25%, 75% {
            transform: translateY(-20px);
        }
        50% {
            transform: translateY(0);
        }
    }

    .loading-logo {
        animation: jump 1s ease-in-out infinite;
    }

    </style>
    <script>
        $(document).ready(function() {
            function fetchQueueNumbers() {
                $.ajax({
                    url: 'fetch_queue_numbers.php',
                    method: 'GET',
                    success: function(data) {
                        $('#queue-numbers').html(data);
                    }
                });
            }

            fetchQueueNumbers();
            setInterval(fetchQueueNumbers, 5000); // Fetch every 5 seconds
        });

        // Hide loading logo after 2 seconds
        window.addEventListener('load', function () {
            setTimeout(function () {
                const loadingLogo = document.getElementById('loadingLogo');
                loadingLogo.style.display = 'none';
            }, 1000); // 1 seconds
        });
    </script>
</head>

<body class="relative">
  <!-- Loading Logo -->
  <div id="loadingLogo" class="fixed inset-0 flex items-center justify-center bg-white z-50">
        <img src="../assets/img/logogrc.png" alt="Loading..." class="loading-logo w-16 h-16">
    </div>
    <!-- End Loading Logo -->

    <!-- Transparent Images Around the Body -->
    <img src="/GRC/assets/img/logogrc.png" class="absolute top-0 left-0 w-30 opacity-50 sm:w-24 md:w-30" alt="Logo 1">
    <img src="/GRC/assets/img/logogrc.png" class="absolute top-0 right-20 w-24 opacity-50 sm:w-20 md:w-24" alt="Logo 2">
    <img src="/GRC/assets/img/logogrc.png" class="absolute bottom-0 left-0 w-24 opacity-20 sm:w-20 md:w-24" alt="Logo 3">
    <img src="/GRC/assets/img/logogrc.png" class="absolute bottom-40 right-0 w-26 opacity-50 sm:w-20 md:w-26" alt="Logo 4">

    <?php
include '../connection.php'; // Include your database connection

// Get the department from the query parameter or session
$dept_name = $_GET['dept_name'] ?? $_SESSION['department'];

if (!$dept_name && $role !== 'super-admin') {
    echo "<p class='text-center text-red-500 font-bold'>No department selected.</p>";
    exit;
}

// Fetch windows assigned to the department or all if super-admin
$query = $role === 'super-admin' ? "SELECT * FROM tbl_windows WHERE wind_dept = ?" : "SELECT * FROM tbl_windows WHERE wind_dept = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $dept_name);
$stmt->execute();
$result = $stmt->get_result();

// Count the number of windows
$num_windows = $result->num_rows;
?>

<!-- Main Content -->
<div class="flex justify-center items-center min-h-screen bg-gray-100 px-4 sm:px-6 md:px-8"> 
    <div class="bg-gray-100 p-12 sm:p-16 md:p-20 rounded-lg w-full max-w-6xl">
        <h1 class="text-center text-5xl font-bold text-gray-800 mb-8 leading-tight">
            Now Serving - <?= htmlspecialchars($dept_name); ?>
        </h1>

        <!-- Grid Layout for Windows -->
        <div id="queue-numbers" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
            <!-- Queue numbers will be loaded here by AJAX -->
        </div>
    </div>
</div>

<?php $stmt->close(); ?>

    <?php include "./includes/footer.php" ?>

</body>

</html>
