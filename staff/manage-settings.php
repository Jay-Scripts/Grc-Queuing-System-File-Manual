<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/GRC/assets/chalk.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    include "../connection.php";
    $userId = $_SESSION['user_id'];
   
    $sql = "SELECT * FROM tbl_user WHERE user_id='$userId'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
    ?>

    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-semibold mb-6">Update Information</h2>
        <form method="POST" action="update-user.php" id="updateForm">
            <div class="mb-4">
                <label class="block text-gray-700">Full Name</label>
                <input type="text" name="fname" value="<?php echo $user['fname']; ?>" class="w-full px-3 py-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">New Password</label>
                <input type="password" name="password" id="password" class="w-full px-3 py-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="w-full px-3 py-2 border rounded">
            </div>
            <div class="mb-4">
                <input type="checkbox" onclick="togglePassword()"> Show Password
            </div>
            <div class="flex justify-end">
                <button type="button" onclick="confirmUpdate()" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Saved</button>
            </div>
        </form>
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

        // Function to toggle password visibility
        function togglePassword() {
            var password = document.getElementById("password");
            var confirmPassword = document.getElementById("confirm_password");
            if (password.type === "password") {
                password.type = "text";
                confirmPassword.type = "text";
            } else {
                password.type = "password";
                confirmPassword.type = "password";
            }
        }

        // Function to confirm update
        function confirmUpdate() {
            Swal.fire({
                title: "Do you want to save the changes?",
                showDenyButton: true,
                showCancelButton: true,
                confirmButtonText: "Save",
                denyButtonText: `Don't save`
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire("Saved!", "", "success");
                    document.getElementById('updateForm').submit();
                } else if (result.isDenied) {
                    Swal.fire("Changes are not saved", "", "info");
                }
            });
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