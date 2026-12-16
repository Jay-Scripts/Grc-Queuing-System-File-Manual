<?php
require_once __DIR__ . "/../auto_login.php";

require_once __DIR__ . "/../auto_login.php";
$_SESSION['startTransaction'] = 'false';
$transaction = $_SESSION['startTransaction'];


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
        @keyframes heartbeat {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.2);
            }
        }

        .heartbeat {
            animation: heartbeat 1s ease-in-out 3;
        }
    </style>
    <script>
 $(document).ready(function() {
    // Fetch initial queue numbers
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
    setInterval(fetchQueueNumbers, 1000);

    // Get the department from PHP session
    const currentDepartment = "<?= $_SESSION['department']; ?>";
    let animationInterval = null;
    let currentAnimationIndex = 0;

    // Listen for animation triggers
    const eventSource = new EventSource('trigger_animation.php');
    eventSource.onmessage = function(event) {
        const eventData = JSON.parse(event.data);
        const departmentData = eventData[currentDepartment] || [];

        // Clear any existing animation
        clearInterval(animationInterval);
        $('.heartbeat').removeClass('heartbeat');

        if (departmentData.length > 0) {
            // Start alternating animation
            animateAlternately(departmentData);
        }
    };

    function animateAlternately(queueItems) {
        // Clear any existing interval
        clearInterval(animationInterval);
        
        // Start new interval for alternating animation
        animationInterval = setInterval(function() {
            // Get the current item to animate
            const currentItem = queueItems[currentAnimationIndex % queueItems.length];
            
            // Animate this item
            const element = $(`.queue-number-${currentItem.queue_number}`);
            element.addClass('heartbeat');
            
            // Play sound
            const audio = new Audio('./dingdong.mp3');
            audio.play();
            
            // Remove animation after 2 seconds (before next animation starts)
            setTimeout(() => {
                element.removeClass('heartbeat');
            }, 2000);
            
            // Move to next item
            currentAnimationIndex++;
            
        }, 3000); // Change animation every 3 seconds
    }

    // Handle BRK (Break) status
    eventSource.addEventListener('break', function(event) {
        const eventData = JSON.parse(event.data);
        if (eventData.queue_number === 'BRK') {
            $('#queue-numbers').html('<p class="text-6xl font-bold">BRK</p>');
        }
    });
});

$(document).ready(function() {
    const currentDepartment = "<?= $_SESSION['department']; ?>";
    const eventSource = new EventSource('trigger_animation.php');
    let animationQueue = [];
    let animationIndex = 0;

    eventSource.onmessage = function(event) {
        const eventData = JSON.parse(event.data);
        const departmentData = eventData[currentDepartment] || [];

        if (departmentData.length > 0) {
            animationQueue = departmentData;
            startAnimation();
        } else {
            stopAnimation();
        }
    };

    function startAnimation() {
        if (animationQueue.length === 0) return;

        const { queue_number, window_name } = animationQueue[animationIndex];
        const element = $(`.queue-number-${queue_number}`);
        element.addClass('heartbeat');

        const audio = new Audio('./dingdong.mp3');
        audio.play();

        setTimeout(() => {
            element.removeClass('heartbeat');
            animationIndex = (animationIndex + 1) % animationQueue.length;
            startAnimation();
        }, 3000); // Alternate every 3 seconds
    }

    function stopAnimation() {
        animationQueue = [];
        animationIndex = 0;
        $('.heartbeat').removeClass('heartbeat');
    }
});
    </script>
</head>

<body class="relative">

   

    <?php
include '../connection.php'; // Include your database connection

// Get the department from the session
$dept_name = $_SESSION['department'];

if (!$dept_name) {
    echo "<p class='text-center text-red-500 font-bold'>No department selected.</p>";
    exit;
}

// Fetch windows assigned to the department
$query = "SELECT * FROM tbl_windows WHERE wind_dept = ?";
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
