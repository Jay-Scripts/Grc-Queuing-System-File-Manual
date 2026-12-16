
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/GRC/assets/chalk.css">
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
</head>

<body>
     <!-- Loading Logo -->
     <div id="loadingLogo" class="fixed inset-0 flex items-center justify-center bg-white z-50">
        <img src="../assets/img/grclogo1.jpg" alt="Loading..." class="loading-logo w-18 h-20">
    </div>
    <!-- End Loading Logo -->
    <?php
    include "./includes/sidebar.php";

    ?>


    <!-- CONTENT -->
    <div class="content ml-12 transform ease-in-out duration-500 pt-20 px-2 md:px-5 pb-4 ">
        <nav class="flex px-5 py-3 text-gray-700  rounded-lg bg-gray-50 dark:bg-[#1E293B] " aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="#"
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                            </path>
                        </svg>
                        Dashboard
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fillRule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clipRule="evenodd"></path>
                        </svg>
                        <a href="#"
                            class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2 dark:text-gray-400 dark:hover:text-white">Dashboard</a>
                    </div>
                </li>
            </ol>
        </nav>
        <?php

include '../connection.php'; // Include database connection

// Check if user department is set in session
require_once __DIR__ . "/../auto_login.php";

$user_department = $_SESSION['department']; // Retrieve department from session
$name = $_SESSION['name']; // Retrieve department from session

// Use prepared statements and avoid direct insertion of variables in query
$query = "SELECT DISTINCT w.wind_id, w.wind_name, w.wind_dept, u.fname AS clerk_name 
          FROM tbl_windows w 
          LEFT JOIN tbl_user u ON w.Window_clerk = u.fname 
          WHERE w.wind_dept = ? AND w.Window_clerk != '' AND u.fname = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $user_department, $name); // Bind both department and name
$stmt->execute();
$result = $stmt->get_result();
?>

<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-4 py-12">
  <div class="text-center pb-12">
    <h1 class="font-bold text-3xl md:text-4xl lg:text-5xl font-heading text-gray-900">
      Windows for <?= htmlspecialchars($user_department); ?>
    </h1>
  </div>

  <?php if ($result->num_rows > 0): ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php while ($row = $result->fetch_assoc()): ?>
        <a href="window.php?wind_id=<?= $row['wind_id']; ?>" class="w-full bg-gray-300 rounded-lg p-12 flex flex-col justify-center items-center transform transition duration-300 hover:scale-105 hover:bg-gray-400">

          <div class="text-center">
            <p class="text-xl text-gray-700 font-bold mb-2"><?= htmlspecialchars($row['wind_name']); ?></p>
            <p class="text-sm text-gray-600">Assigned Clerk: <strong><?= htmlspecialchars($row['clerk_name'] ?? 'Not Assigned'); ?></strong></p>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="text-center text-gray-700">
      <p>No windows assigned to this department yet.</p>
    </div>
  <?php endif; ?>

</section>

<?php
$stmt->close();
$conn->close();
?>


    <!-- Modal -->
    <div id="logoutModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-white rounded-lg shadow-lg p-6 w-96">
            <h2 class="text-lg font-semibold text-gray-800">Are you sure you want to log out?</h2>
            <div class="mt-4 flex justify-end space-x-3">
                <button onclick="toggleModal(false)"
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                    Cancel
                </button>
                <a href="/GRC/logout.php" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                    Log Out
                </a>
            </div>
        </div>
    </div>


    <script>
        // Function to toggle modal visibility
        function toggleModal(show) {
            const modal = document.getElementById('logoutModal');
            modal.classList.toggle('hidden', !show);
        }

        // Function to handle logout
        function logOut() {
            // Add your logout logic here
            alert("You have been logged out!");
            toggleModal(false);
        }


         // Hide loading logo after 2 seconds
         window.addEventListener('load', function () {
            setTimeout(function () {
                const loadingLogo = document.getElementById('loadingLogo');
                loadingLogo.style.display = 'none';
            }, 1000); // 1 seconds
        });
    </script>

    <?php

    include "./includes/footer.php" ?>
</body>

</html>