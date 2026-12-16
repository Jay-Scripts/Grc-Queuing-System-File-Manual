<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/GRC/assets/chalk.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="icon" type="image/png" href="../assets/img/logogrc.png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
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
    <div class="content ml-12 transform ease-in-out duration-500 pt-20 px-2 md:px-5 pb-4">
        <nav class="flex px-5 py-3 text-gray-700 rounded-lg bg-gray-50 dark:bg-[#1E293B]" aria-label="Breadcrumb">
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
                            class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2 dark:text-gray-400 dark:hover:text-white">Window</a>
                    </div>
                </li>
            </ol>
        </nav>
        <div class="flex justify-center items-center min-h-screen">
        <div class="w-full max-w-2xl border-4 border-white rounded-xl overflow-hidden shadow-lg">

       

        <?php
include "../connection.php"; // Ensure database connection

// Ensure user is logged in

require_once __DIR__ . "/../auto_login.php";

$user_name = $_SESSION['name']; // Logged-in user's name
$department = $_SESSION['department'] ?? "REGISTRAR'S OFFICE";

// Fetch department capacity
$capacity = 100; 
$sql_capacity = "SELECT Capacity FROM tbl_department WHERE Dept_name = ?";
$stmt_capacity = $conn->prepare($sql_capacity);
$stmt_capacity->bind_param("s", $department);
$stmt_capacity->execute();
$result_capacity = $stmt_capacity->get_result();

if ($result_capacity->num_rows > 0) {
    $row_capacity = $result_capacity->fetch_assoc();
    $capacity = (int) $row_capacity['Capacity']; // Store capacity
}

$stmt_capacity->close();

// Get the assigned window name
$window_name = "Not Assigned";
$sql_window = "SELECT Wind_name FROM tbl_windows WHERE Window_clerk = ?";
$stmt_window = $conn->prepare($sql_window);
$stmt_window->bind_param("s", $user_name);
$stmt_window->execute();
$result_window = $stmt_window->get_result();

if ($result_window->num_rows > 0) {
    $row_window = $result_window->fetch_assoc();
    $window_name = $row_window['Wind_name'];
}
$stmt_window->close();

// Initialize queue number and status
$queue_number = null;

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     if (isset($_POST['start_transaction'])) {
//         $_SESSION['transaction_status'] = $_SESSION['transaction_status'] ?? false;
//         $_SESSION['transaction_status'] = !$_SESSION['transaction_status']; // Toggle status

//         if ($_SESSION['transaction_status']) {
//             // Get latest batch ID
//             $sql_get_batch = "SELECT MAX(batch_id) AS latest_batch FROM tbl_queue WHERE department = ?";
//             $stmt_get_batch = $conn->prepare($sql_get_batch);
//             $stmt_get_batch->bind_param("s", $department);
//             $stmt_get_batch->execute();
//             $result_get_batch = $stmt_get_batch->get_result();
//             $row_batch = $result_get_batch->fetch_assoc();
//             $batch_id = ($row_batch['latest_batch'] ?? 0) + 1; // Next batch
//             $stmt_get_batch->close();

//             // Count queues in the current batch
//             $sql_count_queue = "SELECT COUNT(*) AS queue_count FROM tbl_queue WHERE batch_id = ?";
//             $stmt_count_queue = $conn->prepare($sql_count_queue);
//             $stmt_count_queue->bind_param("i", $batch_id);
//             $stmt_count_queue->execute();
//             $result_count_queue = $stmt_count_queue->get_result();
//             $row_count = $result_count_queue->fetch_assoc();
//             $queue_count = (int) $row_count['queue_count'];
//             $stmt_count_queue->close();

//             // Compute next queue number
//             $new_queue_number = ($queue_count >= $capacity) ? 1 : $queue_count + 1;
//             if ($new_queue_number === 1) {
//                 $batch_id++; // Start new batch if reset
//             }

//             // Insert new queue
//             $sql_insert_queue = "INSERT INTO tbl_queue (window_name, queue_number, status, batch_id, department) VALUES (?, ?, 'Serving', ?, ?)";
//             $stmt_insert_queue = $conn->prepare($sql_insert_queue);
//             $stmt_insert_queue->bind_param("siis", $window_name, $new_queue_number, $batch_id, $department);
//             $stmt_insert_queue->execute();
//             $stmt_insert_queue->close();

//             $queue_number = $new_queue_number;
//         }
//     }

//     // Check the current queue status if a transaction is started
//     if (isset($_SESSION['transaction_status']) && $_SESSION['transaction_status']) {
//         // Get the current queue number of the window
//         $sql_get_current_queue = "SELECT queue_number FROM tbl_queue WHERE window_name = ? AND status = 'Serving' LIMIT 1";
//         $stmt_get_current_queue = $conn->prepare($sql_get_current_queue);
//         $stmt_get_current_queue->bind_param("s", $window_name);

//         $stmt_get_current_queue->execute();
//         $result_current_queue = $stmt_get_current_queue->get_result();

//         if ($result_current_queue->num_rows > 0) {
//             $row_current_queue = $result_current_queue->fetch_assoc();
//             $queue_number = $row_current_queue->queue_number;
//         } else {
//             $queue_number = 0; // Default if no queue
//         }
//         $stmt_get_current_queue->close();
//     }

//     // Handle Next button
//     if (isset($_POST['next']) && isset($_SESSION['transaction_status']) && $_SESSION['transaction_status']) {
//         // Mark the current queue as 'Completed'
//         $sql_complete_queue = "UPDATE tbl_queue SET status = 'Completed' WHERE queue_number = ? AND window_name = ?";
//         $stmt_complete_queue = $conn->prepare($sql_complete_queue);
//         $stmt_complete_queue->bind_param("is", $queue_number, $window_name);
//         $stmt_complete_queue->execute();
//         $stmt_complete_queue->close();

//         // Get the latest batch_id
//         $sql_get_batch = "SELECT MAX(batch_id) AS latest_batch FROM tbl_queue WHERE department = ?";
//         $stmt_get_batch = $conn->prepare($sql_get_batch);
//         $stmt_get_batch->bind_param("s", $department);
//         $stmt_get_batch->execute();
//         $result_get_batch = $stmt_get_batch->get_result();
//         $row_batch = $result_get_batch->fetch_assoc();
//         $batch_id = $row_batch['latest_batch'] ?? 1;
//         $stmt_get_batch->close();

//         // Count the number of queues in the current batch
//         $sql_count_queue = "SELECT COUNT(*) AS queue_count FROM tbl_queue WHERE batch_id = ?";
//         $stmt_count_queue = $conn->prepare($sql_count_queue);
//         $stmt_count_queue->bind_param("i", $batch_id);
//         $stmt_count_queue->execute();
//         $result_count_queue = $stmt_count_queue->get_result();
//         $row_count = $result_count_queue->fetch_assoc();
//         $queue_count = (int) $row_count['queue_count'];
//         $stmt_count_queue->close();

//         // Compute next queue number
//         $new_queue_number = ($queue_count >= $capacity) ? 1 : $queue_count + 1;
//         if ($new_queue_number === 1) {
//             $batch_id++; // Start new batch if reset
//         }

//         // Insert new queue
//         $sql_insert_new_queue = "INSERT INTO tbl_queue (window_name, queue_number, status, batch_id, department) VALUES (?, ?, 'Serving', ?, ?)";
//         $stmt_insert_new_queue = $conn->prepare($sql_insert_new_queue);
//         $stmt_insert_new_queue->bind_param("siis", $window_name, $new_queue_number, $batch_id, $department);
//         $stmt_insert_new_queue->execute();
//         $stmt_insert_new_queue->close();

//         $queue_number = $new_queue_number;
//     }

//     // Return the updated HTML for the queue display
//     echo '<div class="bg-gray-300 text-center rounded-lg p-6 mb-4">
//             <p class="text-lg font-semibold">NOW SERVING</p>
//             <p class="text-6xl font-bold">' . ($queue_number ?? 'Available') . '</p>
//             <p class="text-lg font-medium mt-4">' . htmlspecialchars($window_name) . '</p>
//           </div>';
//     exit(); // Stop further execution
// }

?>

<!-- Header -->
<div class="bg-gray-300 py-4 flex items-center justify-center relative">
    <h1 id="windowDepartment" class="text-xl font-bold text-black"><?php echo htmlspecialchars($department); ?></h1>
</div>

<!-- Main Content -->
<div class="bg-white p-6">
    <div class="bg-gray-300 text-center rounded-lg p-6 mb-4">
    
        
        <!-- Display the queue number only if the transaction is started -->
        <?php if (isset($transaction) && $transaction === 'true'): ?>
            <p class="text-6xl font-bold"><?php echo $queue_number; ?></p>
        <?php else: ?>
            <p class="text-6xl font-bold">Unavailable</p>
        <?php endif; ?>

        <p id="window_name" class="text-lg font-medium mt-4"><?php echo htmlspecialchars($window_name); ?></p>
    </div>

    <!-- Display current queue details -->
    <div id="currentQueueDetails" class="text-center text-lg font-medium mt-4"></div>

    <!-- Buttons -->
<form id="transactionForm">
    <div class="flex justify-between items-center">
        <!-- Start Transaction Button -->
        <button type="button" id="startTransaction" class="bg-blue-500 text-white font-bold py-2 px-6 rounded-lg shadow hover:bg-blue-700 flex items-center justify-center">
    <span id="startText">Start Transaction</span>
    <svg id="loadingSpinner" class="hidden ml-2 w-5 h-5 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
    </svg>
</button>

<!-- End Transaction Button -->
<button type="button" id="endTransaction" class="bg-red-500 text-white font-bold py-2 px-6 rounded-lg shadow hover:bg-red-700 hidden flex items-center justify-center gap-2">
    <span id="endText">End Transaction</span>
    <svg id="loadingSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 100 16v-4l-3 3 3 3v-4a8 8 0 01-8-8z"></path>
    </svg>
</button>


        <!-- Button Group: Next, Call & End Call -->
        <div class="flex gap-2">
            <!-- Next Button -->
            <button type="button" id="nextButton" class="bg-red-500 text-white font-bold py-2 px-6 rounded-lg shadow hover:bg-red-700 hidden">
                NEXT
            </button>

            <!-- Call Button -->
            <button type="button" id="callButton" class="bg-green-500 text-white font-bold py-2 px-6 rounded-lg shadow hover:bg-green-700 hidden">
                CALL
            </button>

            <!-- End Call Button -->
            <button type="button" id="endCallButton" class="bg-yellow-500 text-white font-bold py-2 px-6 rounded-lg shadow hover:bg-yellow-700 hidden">
                END CALL
            </button>
        </div>
    </div>
</form>

</div>

<!-- Include jQuery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
$(document).ready(function() {
    // Restore state from local storage
    const transactionStatus = localStorage.getItem('transactionStatus');
    const queueNumber = localStorage.getItem('queueNumber');
    const windowName = localStorage.getItem('windowName');
    const department = localStorage.getItem('department');
    const lastTransactionDate = localStorage.getItem('lastTransactionDate');
    const today = new Date().toLocaleDateString();

    if (lastTransactionDate !== today) {
        localStorage.removeItem('transactionStatus');
        localStorage.removeItem('queueNumber');
        localStorage.removeItem('windowName');
        localStorage.removeItem('department');
    }

    if (transactionStatus === 'true') {
        $('#startTransaction').addClass('hidden');
        $('#endTransaction').removeClass('hidden');
        $('#nextButton').removeClass('hidden');
        $('#callButton').removeClass('hidden');
        $('.bg-gray-300.text-center .text-6xl').text(queueNumber);
    }


    // Handle Start Transaction button click
    $('#startTransaction').click(function() {
    console.log('Start Transaction button clicked');

    const startTransaction = $(this).text();
    const windowDepartment = $('#windowDepartment').text();
    const window_name = $('#window_name').text();
    console.log('Start Transaction:', startTransaction);
    console.log('Department:', windowDepartment);

    // Show loading spinner and disable button
    $('#startTransaction').prop('disabled', true);
    $('#startText').text('Starting Transaction...');
    $('#loadingSpinner').removeClass('hidden');

    // Delay the AJAX request by 2 seconds to show the spinner animation
    setTimeout(function() {
        $.ajax({
            type: 'POST',
            url: 'window-action.php',
            data: { 
                startTransaction: startTransaction,
                windowDepartment: windowDepartment,
                window_name: window_name
            },
            success: function(response) {
                const res = jQuery.parseJSON(response);

                if (res.status === 200) {
                    $('#startTransaction').prop('disabled', false).addClass('hidden');
                    $('#endTransaction').removeClass('hidden');
                    $('#nextButton').removeClass('hidden');
                    $('#callButton').removeClass('hidden');
                    console.log(res.message);
                    console.log('Queue Number:', res.queue_number);

                    $('.bg-gray-300.text-center .text-6xl').text(res.queue_number);

                    localStorage.setItem('transactionStatus', 'true');
                    localStorage.setItem('queueNumber', res.queue_number);
                    localStorage.setItem('windowName', window_name);
                    localStorage.setItem('department', windowDepartment);
                    localStorage.setItem('lastTransactionDate', today);
                }
            },
            error: function(xhr, status, error) {
                alert('Error starting transaction. Please try again.');
            },
            complete: function() {
                // Hide loading spinner and reset button text
                $('#startTransaction').prop('disabled', false);
                $('#startText').text('Start Transaction');
                $('#loadingSpinner').addClass('hidden');
            }
        });
    }, 2000); // 2 seconds delay
});



  // Handle End Transaction button click
$('#endTransaction').click(function() {
    Swal.fire({
        title: "Are you sure you want to end this transaction?",
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: "Yes",
        denyButtonText: `No`
    }).then((result) => {
        if (result.isConfirmed) {
            const window_name = $('#window_name').text();
            const department = $('#windowDepartment').text();

            $.ajax({
                type: 'POST',
                url: 'window-action.php',
                data: { 
                    endTransaction: true,
                    window_name: window_name,
                    department: department
                },
                beforeSend: function(){
                    $('#endTransaction').prop('disabled', true).text('Ending Transaction...');
                },
                success: function(response) {
                    const res = jQuery.parseJSON(response);

                    if(res.status === 200){
                        // Delay the execution by 2 seconds (2000ms)
                        setTimeout(function() {
                            $('#endTransaction').prop('disabled', false).addClass('hidden');
                            $('#startTransaction').removeClass('hidden').text('Start Transaction');
                            $('#nextButton').addClass('hidden');
                            $('#callButton').addClass('hidden');
                            $('.bg-gray-300.text-center .text-6xl').text('Unavailable');
                            localStorage.removeItem('transactionStatus');
                            localStorage.removeItem('queueNumber');
                            localStorage.removeItem('windowName');
                            localStorage.removeItem('department');
                            Swal.fire("End Transaction!", "", "success");
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error ending transaction. Please try again.');
                }
            });
        } else if (result.isDenied) {
            Swal.fire("Changes are not saved", "", "info");
        }
    });
});


    // Handle Next button click
    $('#nextButton').click(function() {
        const window_name = $('#window_name').text();
        const department = $('#windowDepartment').text();
        const capacity = <?php echo $capacity; ?>;

        $.ajax({
            type: 'POST',
            url: 'window-action.php',
            data: { 
                next: true,
                window_name: window_name,
                department: department,
                capacity: capacity
            },
            beforeSend: function() {
                $('#nextButton').prop('disabled', true); // Disable Next button
            },
            success: function(response) {
                const res = jQuery.parseJSON(response);

                if (res.status === 200) {
                    console.log(res.message);
                    console.log('Next Queue Number:', res.queue_number);
                    // Update the UI with the new queue number
                    $('.bg-gray-300.text-center .text-6xl').text(res.queue_number);
                    $('#callButton').removeClass('hidden'); // Ensure Call button is visible
                    localStorage.setItem('queueNumber', res.queue_number);
                } else {
                    alert(res.message);
                }
            },
            error: function(xhr, status, error) {
                alert('Error processing next queue. Please try again.');
            },
            complete: function() {
                $('#nextButton').prop('disabled', false); // Re-enable Next button
            }
        });
    });

// Handle Call button click
$('#callButton').click(function() {
    const queueNumber = $('.bg-gray-300.text-center .text-6xl').text();
    const window_name = $('#window_name').text();
    const department = $('#windowDepartment').text();

    $.ajax({
        type: 'POST',
        url: 'trigger_animation.php',
        data: {
            queue_number: queueNumber,
            window_name: window_name,
            department: department // Send the department
        },
        success: function(response) {
            console.log('Animation and sound triggered for queue number:', queueNumber);
            $('#callButton').addClass('hidden');
            $('#endCallButton').removeClass('hidden');
            $('#nextButton').prop('disabled', true); // Disable Next button
        },
        error: function(xhr, status, error) {
            alert('Error triggering animation and sound. Please try again.');
        }
    });
});


    // Handle End Call button click
    $('#endCallButton').click(function() {
        const window_name = $('#window_name').text();
        const department = $('#windowDepartment').text();

        $.ajax({
            type: 'POST',
            url: 'window-action.php',
            data: {
                endCall: true,
                window_name: window_name,
                department: department
            },
            success: function(response) {
                const res = jQuery.parseJSON(response);
                if (res.status === 200) {
                    console.log(res.message);
                    $('#endCallButton').addClass('hidden');
                    $('#callButton').removeClass('hidden');
                    $('#nextButton').prop('disabled', false); // Re-enable Next button
                } else {
                    alert(res.message);
                }
            },
            error: function(xhr, status, error) {
                alert('Error ending call. Please try again.');
            }
        });
    });

});
</script>


        </div>
        </div>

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
        include "./includes/footer.php"
        ?>
    </body>

</html>

