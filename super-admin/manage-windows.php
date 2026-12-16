<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRC</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/GRC/assets/chalk.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
                            class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2 dark:text-gray-400 dark:hover:text-white">Windows</a>
                    </div>
                </li>
            </ol>
        </nav>
      
     
<!-- table -->
<div class="text-gray-900 bg-gray-200">
    <!-- Header Section -->

   <!-- Add Windows Button -->
<div class="p-4 flex justify-between items-center">
    <h1 class="text-3xl font-bold">Manage Windows</h1>
    <button onclick="toggleAddModal(true)" type="button" class="bg-red-500 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-red-300">
        Add Windows
    </button>
</div>
    </div>

    <?php
include '../connection.php';

$sql = "SELECT Wind_id, Wind_name, wind_dept, Window_clerk FROM tbl_windows";
$result = $conn->query($sql);
?>

<div class="px-3 py-4 flex justify-center">
    <div class="w-full overflow-auto" style="max-height: 400px;">
        <table class="w-full text-md bg-white shadow-md rounded mb-4">
            <thead>
                <tr class="border-b">
                    <th class="text-left p-3 px-5">ID</th>
                    <th class="text-left p-3 px-5">Window#</th>
                    <th class="text-left p-3 px-5">Department</th>
                    <th class="text-left p-3 px-5">Window Clerk</th>
                    <th class="text-left p-3 px-5">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr class='border-b hover:bg-orange-100 bg-gray-100'>";
                        echo "<td class='p-3 px-5'>" . $row['Wind_id'] . "</td>";
                        echo "<td class='p-3 px-5'>" . $row['Wind_name'] . "</td>";
                        echo "<td class='p-3 px-5'>" . $row['wind_dept'] . "</td>";
                        echo "<td class='p-3 px-5'>" . $row['Window_clerk'] . "</td>";
                        echo "<td class='p-3 px-5'>";
                      
                        echo "<button type='button' class='mr-3 text-sm bg-blue-500 hover:bg-blue-700 text-white py-1 px-2 rounded focus:outline-none focus:shadow-outline view-btn' data-id='" . $row['Wind_id'] . "' data-name='" . $row['Wind_name'] . "' data-dept='" . $row['wind_dept'] . "' data-clerk='" . $row['Window_clerk'] . "'>
                        <i class='fa fa-eye'></i> Show more
                      </button>";
                
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='p-3 px-5 text-center'>No data available</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include "../connection.php";

// Fetch data from tbl_users
$sql = "SELECT user_id, fname, role FROM tbl_user";
$result = $conn->query($sql);

$users = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<?php
// Include your database connection
include('../connection.php');

// Fetch departments from the database
$sql = "SELECT Dept_id, Dept_name FROM tbl_department";
$result = mysqli_query($conn, $sql);
$departments = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $departments[] = $row;
    }
}
?>

<!-- Modal for Edit Form -->
<div id="editModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-lg w-full">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">Edit Window</h2>
        <form action="edit_window.php" method="POST">
            <input type="hidden" id="modal-id" name="Wind_id">
            
            <div class="mb-4">
                <label for="Wind_name" class="block text-sm font-medium text-gray-600">Window #</label>
                <input type="text" id="Wind_name" name="Wind_name" class="w-full p-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="wind_dept" class="block text-sm font-medium text-gray-600">Department</label>
                <input type="text" id="wind_dept" name="wind_dept" class="w-full p-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
    <label for="Window_clerk" class="block text-sm font-medium text-gray-600">Window Clerk</label>
    <select id="Window_clerk" name="Window_clerk" class="w-full p-2 border border-gray-300 rounded-lg" required>
        <option value="">Select a Clerk</option>
        <?php foreach ($users as $user): ?>
            <?php if ($user['role'] === 'staff'): ?>
                <option value="<?php echo $user['fname']; ?>">
                    <?php echo htmlspecialchars($user['fname']) . " - " . htmlspecialchars($user['role']); ?>
                </option>
            <?php endif; ?>
        <?php endforeach; ?>
    </select>
</div>

            <div class="flex justify-end space-x-4">
                <button type="button" class="bg-gray-500 text-white py-2 px-4 rounded" id="closeModal">Cancel</button>
                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white py-2 px-4 rounded">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal for Show More -->
<div id="showMoreModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex justify-center items-center">
    <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full relative">
        <!-- Close Button -->
        <button id="closeShowMoreModal" class="absolute top-2 right-2 text-gray-600 hover:text-gray-900 bg-gray-200 hover:bg-gray-300 rounded-full p-2 transition">
            ✕
        </button>

        <h2 class="text-2xl font-bold text-center mb-4">Window Details</h2>

        <!-- Tab Navigation -->
        <div class="flex border-b mb-4">
            <button id="viewTab" class="tab-btn px-4 py-2 text-blue-500 border-b-2 border-blue-500 focus:outline-none">View</button>
            <button id="editTab" class="tab-btn px-4 py-2 text-gray-500 border-b-2 border-transparent hover:text-blue-500 focus:outline-none">Edit</button>
        </div>

        <!-- View Content -->
        <div id="viewContent" class="tab-content">
            <div class="mb-2"><strong>ID:</strong> <span id="view-wind-id"></span></div>
            <div class="mb-2"><strong>Window #:</strong> <span id="view-wind-name"></span></div>
            <div class="mb-2"><strong>Department:</strong> <span id="view-wind-dept"></span></div>
            <div class="mb-2"><strong>Window Clerk:</strong> <span id="view-wind-clerk"></span></div>
        </div>

        <!-- Edit Content (Initially Hidden) -->
        <form id="editContent" class="tab-content hidden" method="POST" action="edit_window.php">
            <input type="hidden" id="edit-wind-id" name="Wind_id">
            <div class="mb-2">
                <label class="block text-sm font-medium text-gray-700">Window #</label>
                <input type="text" id="edit-wind-name" name="Wind_name" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-2">
                <label class="block text-sm font-medium text-gray-700">Department</label>
                <select id="edit-wind-dept" name="wind_dept" class="w-full px-3 py-2 border rounded" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $department): ?>
                        <option value="<?php echo $department['Dept_name']; ?>">
                            <?php echo htmlspecialchars($department['Dept_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-2">
                <label class="block text-sm font-medium text-gray-700">Window Clerk</label>
                <select id="edit-wind-clerk" name="Window_clerk" class="w-full px-3 py-2 border rounded" required>
                    <option value="">Select a Clerk</option>
                    <?php foreach ($users as $user): ?>
                        <?php if ($user['role'] === 'staff'): ?>
                            <option value="<?php echo $user['fname']; ?>">
                                <?php echo htmlspecialchars($user['fname']) . " - " . htmlspecialchars($user['role']); ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
                <div class="flex justify-end space-x-2 mt-3"></div></div>
                <button type="button" id="cancelEdit" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Save Changes</button>
            </div>
            </div>

        </form>
    </div>
</div>

<?php $conn->close(); ?>

<script>
    // Open the modal when the "Edit" button is clicked
    const editBtns = document.querySelectorAll('.edit-btn');
    const editModal = document.getElementById('editModal');
    const closeModal = document.getElementById('closeModal');
    
    editBtns.forEach(button => {
        button.addEventListener('click', function () {
            // Fill modal with data from the button
            const wind_id = this.getAttribute('data-id');
            const wind_name = this.getAttribute('data-name');
            const wind_dept = this.getAttribute('data-dept');
            const Window_clerk = this.getAttribute('data-clerk');

            document.getElementById('modal-id').value = wind_id;
            document.getElementById('Wind_name').value = wind_name;
            document.getElementById('wind_dept').value = wind_dept;
            document.getElementById('Window_clerk').value = Window_clerk;

            // Show modal with animation
            editModal.classList.remove('hidden');
            editModal.classList.add('flex', 'animate-fadeIn');
        });
    });

    // Close the modal
    closeModal.addEventListener('click', function () {
        editModal.classList.add('hidden');
    });

    // Open the modal when the "Show more" button is clicked
    const viewBtns = document.querySelectorAll('.view-btn');
    const showMoreModal = document.getElementById('showMoreModal');
    const closeShowMoreModal = document.getElementById('closeShowMoreModal');
    const viewContent = document.getElementById('viewContent');
    const editContent = document.getElementById('editContent');
    const viewTab = document.getElementById('viewTab');
    const editTab = document.getElementById('editTab');
    const cancelEdit = document.getElementById('cancelEdit');

    viewBtns.forEach(button => {
        button.addEventListener('click', function () {
            // Fill modal with data from the button
            const wind_id = this.getAttribute('data-id');
            const wind_name = this.getAttribute('data-name');
            const wind_dept = this.getAttribute('data-dept');
            const Window_clerk = this.getAttribute('data-clerk');

            document.getElementById('view-wind-id').innerText = wind_id;
            document.getElementById('view-wind-name').innerText = wind_name;
            document.getElementById('view-wind-dept').innerText = wind_dept;
            document.getElementById('view-wind-clerk').innerText = Window_clerk;

            document.getElementById('edit-wind-id').value = wind_id;
            document.getElementById('edit-wind-name').value = wind_name;
            document.getElementById('edit-wind-dept').value = wind_dept;
            document.getElementById('edit-wind-clerk').value = Window_clerk;

            // Show modal with animation
            showMoreModal.classList.remove('hidden');
            showMoreModal.classList.add('flex', 'animate-fadeIn');
        });
    });

    // Close the modal
    closeShowMoreModal.addEventListener('click', function () {
        showMoreModal.classList.add('hidden');
    });

    cancelEdit.addEventListener('click', function () {
        showMoreModal.classList.add('hidden');
    });

    // Tab switching logic
    viewTab.addEventListener('click', function () {
        viewTab.classList.add('text-blue-500', 'border-blue-500');
        viewTab.classList.remove('text-gray-500', 'border-transparent');
        editTab.classList.add('text-gray-500', 'border-transparent');
        editTab.classList.remove('text-blue-500', 'border-blue-500');
        viewContent.classList.remove('hidden');
        editContent.classList.add('hidden');
    });

    editTab.addEventListener('click', function () {
        editTab.classList.add('text-blue-500', 'border-blue-500');
        editTab.classList.remove('text-gray-500', 'border-transparent');
        viewTab.classList.add('text-gray-500', 'border-transparent');
        viewTab.classList.remove('text-blue-500', 'border-blue-500');
        editContent.classList.remove('hidden');
        viewContent.classList.add('hidden');
    });
</script>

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

    <?php
// Include your database connection
include('../connection.php');

// Fetch departments from the database
$sql = "SELECT Dept_id, Dept_name FROM tbl_department";
$result = mysqli_query($conn, $sql);
?>

<!-- Add Windows Modal -->
<div id="addWindowsModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg p-6 w-96 transform scale-95 opacity-0 transition-all duration-300 ease-out">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Add Window</h2>
        <form id="addWindowForm" method="POST" action="save_window.php">
            <!-- Window Name -->
            <div class="mb-4">
                <label for="windowName" class="block text-sm font-medium text-gray-700">Window Name</label>
                <input type="text" id="windowName" name="windowName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter Window Name" required>
            </div>

         <!-- Department Dropdown -->
<div class="mb-4">
    <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
    <select id="department" name="department" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
        <option value="">Select Department</option>
        <?php
        // Loop through the departments and add them to the dropdown
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                // Change the value to Dept_name
                echo '<option value="' . $row['Dept_name'] . '">' . $row['Dept_name'] . '</option>';
            }
        } else {
            echo '<option value="">No departments found</option>';
        }
        ?>
    </select>
</div>


            <!-- Actions -->
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="toggleAddModal(false)" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Create</button>
            </div>
        </form>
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

           // Function to toggle Add Windows Modal visibility with animation
    function toggleAddModal(show) {
        const modal = document.getElementById('addWindowsModal');
        const modalContent = modal.querySelector('div');

        if (show) {
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10); // Delay for smooth transition
        } else {
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 300); // Match the duration
        }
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