<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
include('../connection.php');

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if it's a Super-Admin form submission
    if (isset($_POST['createSuperAdmin'])) {
        $emp_id = $_POST['superAdminEmployeeID'];
        $fname = $_POST['superAdminFullName'];
        $password = password_hash('grc123', PASSWORD_DEFAULT); // Default password
        $department = null; // Super-Admin does not have a department
        $role = 'super-admin';
        $status = 'active'; // Default status
        $reg_date = date('Y-m-d H:i:s'); // Current date and time
        $updation = null; // No updation date for new users

        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO tbl_user (emp_id, fname, password, department, role, status, reg_date, updation) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $emp_id, $fname, $password, $department, $role, $status, $reg_date, $updation);

        // Execute the statement
        if ($stmt->execute()) {
            // Show SweetAlert on success
            echo '<script>
                Swal.fire({
                    title: "Drag me!",
                    icon: "success",
                    draggable: true
                }).then(function() {
                    window.location = "manage-user.php";
                });
            </script>';
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    // Check if it's a Staff form submission
    if (isset($_POST['createStaff'])) {
        $emp_id = $_POST['StaffEmployeeID'];
        $fname = $_POST['StaffFullName'];
        $password = password_hash('grc123', PASSWORD_DEFAULT); // Default password
        $department = $_POST['department'];
        $role = 'staff';
        $status = 'active'; // Default status
        $reg_date = date('Y-m-d H:i:s'); // Current date and time
        $updation = null; // No updation date for new users

        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO tbl_user (emp_id, fname, password, department, role, status, reg_date, updation) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $emp_id, $fname, $password, $department, $role, $status, $reg_date, $updation);

        // Execute the statement
        if ($stmt->execute()) {
            // Show SweetAlert on success
            echo '<script>
                Swal.fire({
                    title: "Drag me!",
                    icon: "success",
                    draggable: true
                }).then(function() {
                    window.location = "manage-user.php";
                });
            </script>';
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/GRC/assets/chalk.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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
                            class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2 dark:text-gray-400 dark:hover:text-white">Users</a>
                    </div>
                </li>
            </ol>
        </nav>

        <?php
        include('../connection.php');

        // Fetch users from the database
        $sql = "SELECT * FROM tbl_user";
        $result = $conn->query($sql);
        ?>

        <div class="text-gray-900 bg-gray-200">
            <!-- Header Section -->
            <div class="p-4 flex justify-between items-center">
                <h1 class="text-3xl font-bold">Manage Users</h1>
                <button onclick="toggleAddModal(true)" type="button"
                    class="bg-red-500 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-red-300">
                    Add Users
                </button>
            </div>

            <!-- Table Section -->
            <div class="px-3 py-4 flex justify-center">
                <div class="w-full bg-white shadow-md rounded mb-4 overflow-x-auto">
                    <div class="max-h-80 overflow-y-auto">
                        <table class="w-full text-md">
                            <thead class="bg-gray-300">
                                <tr class="border-b">
                                    <th class="text-left p-3 px-5">Employee#</th>
                                    <th class="text-left p-3 px-5">Fullname</th>
                                    <th class="text-left p-3 px-5">Department</th>
                                    <th class="text-left p-3 px-5">Role</th>
                                    <th class="text-left p-3 px-5">Status</th>
                                    <th class="text-left p-3 px-5">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Check if any rows were returned
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr class='border-b hover:bg-orange-100 bg-gray-100' 
                                        data-id='" . $row['user_id'] . "' 
                                        data-fullname='" . $row['fname'] . "' 
                                        data-password='" . $row['password'] . "' 
                                        data-department='" . $row['department'] . "' 
                                        data-role='" . $row['role'] . "' 
                                        data-status='" . $row['status'] . "' 
                                        data-registration='" . $row['reg_date'] . "' 
                                        data-updation='" . $row['updation'] . "'>";
                                        echo "<td class='p-3 px-5'>" . $row['emp_id'] . "</td>";
                                        echo "<td class='p-3 px-5'>" . $row['fname'] . "</td>";
                                        echo "<td class='p-3 px-5'>" . $row['department'] . "</td>";
                                        echo "<td class='p-3 px-5'>" . $row['role'] . "</td>";
                                        echo "<td class='p-3 px-5'>" . $row['status'] . "</td>";
                                        echo "<td class='p-3 px-5 '>
                                        <button type='button' class='mr-3 text-sm bg-blue-500 hover:bg-blue-700 text-white py-1 px-2 rounded focus:outline-none focus:shadow-outline view-btn'>
                                            <i class='fa fa-eye'></i> Show more
                                        </button>
                                      </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='p-3 px-5 text-center'>No users found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


        <?php
        $conn->close();
        ?>

        <!-- View and Edit Modal -->
        <div id="viewEditModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex justify-center items-center">
            <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full relative">
                <!-- Close Button -->
                <button id="closeModal"
                    class="absolute top-2 right-2 text-gray-600 hover:text-gray-900 bg-gray-200 hover:bg-gray-300 rounded-full p-2 transition">
                    ✕
                </button>

                <h2 class="text-2xl font-bold text-center mb-4">User Details</h2>

                <!-- Tab Navigation -->
                <div class="flex border-b mb-4">
                    <button id="viewTab"
                        class="tab-btn px-4 py-2 text-blue-500 border-b-2 border-blue-500 focus:outline-none">View</button>
                    <button id="editTab"
                        class="tab-btn px-4 py-2 text-gray-500 border-b-2 border-transparent hover:text-blue-500 focus:outline-none">Edit</button>
                </div>

                <!-- View Content -->
                <div id="viewContent" class="tab-content">
                    <div class="mb-2"><strong>Full Name:</strong> <span id="emp-fullname"></span></div>

                    <div class="mb-2"><strong>Department:</strong> <span id="emp-department"></span></div>
                    <div class="mb-2"><strong>Role:</strong> <span id="emp-role"></span></div>
                    <div class="mb-2"><strong>Status:</strong> <span id="emp-status"></span></div>
                    <div class="mb-2"><strong>Registration Date:</strong> <span id="emp-registration"></span></div>
                    <div class="mb-2"><strong>Last Update:</strong> <span id="emp-updation"></span></div>
                </div>
                <?php
                // Include the connection file
                include('../connection.php');

                // Fetch departments from the database
                $departments = [];
                $dept_sql = "SELECT Dept_id, Dept_name FROM tbl_department";
                if ($dept_result = $conn->query($dept_sql)) {
                    while ($row = $dept_result->fetch_assoc()) {
                        $departments[] = $row;
                    }
                }
                // Check if the form is submitted
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    // Get form data
                    $user_id = $_POST['emp_id'];  // Use 'emp_id' as the identifier
                    $fname = $_POST['fullname'];   // Full name
                    $password = $_POST['password']; // Password
                    $department = $_POST['department']; // Department
                    $status = $_POST['status'];     // Status
                
                    // Hash the password if it's not empty
                    $hashed_password = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;

                    // Prepare the SQL update query
                    if (!empty($hashed_password)) {
                        $sql = "UPDATE tbl_user SET fname=?, password=?, department=?, status=? WHERE user_id=?";
                    } else {
                        $sql = "UPDATE tbl_user SET fname=?, department=?, status=? WHERE user_id=?";
                    }

                    // Use prepared statements to prevent SQL injection
                    if ($stmt = $conn->prepare($sql)) {
                        if (!empty($hashed_password)) {
                            $stmt->bind_param("ssssi", $fname, $hashed_password, $department, $status, $user_id);
                        } else {
                            $stmt->bind_param("sssi", $fname, $department, $status, $user_id);
                        }

                        // Execute the query
                        if ($stmt->execute()) {
                            // Success alert using SweetAlert2
                            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                  <script>
                      Swal.fire({
                          title: 'Success!',
                          text: 'User  updated successfully!',
                          icon: 'success',
                          confirmButtonText: 'OK'
                      }).then(() => {
                          window.location.href='manage-user.php';
                      });
                  </script>";
                        } else {
                            echo "Error executing query: " . $stmt->error; // More descriptive error message
                        }

                        // Close the statement
                        $stmt->close();
                    } else {
                        echo "Error preparing statement: " . $conn->error; // Output the error if prepare fails
                    }

                    // Close the connection
                    $conn->close();
                }
                ?>
                <!-- Edit Content (Initially Hidden) -->
        

         
                <form id="editContent" class="tab-content hidden" method="POST" action="">
                    <input type="hidden" id="edit-emp-id" name="emp_id"> <!-- emp_id instead of edit-user_id -->
                    <div class="mb-2">
                        <label class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" id="edit-fullname" name="fullname" class="w-full px-3 py-2 border rounded">
                        <!-- fullname instead of edit-fname -->
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm font-medium text-gray-700">Password</label>
                        <input type="password" id="edit-password" name="password"
                            class="w-full px-3 py-2 border rounded">
                            <span class="text-gray-500 text-sm mb-1">Default Password: grc123</span> <br>
                        <button type="button" id="resetPasswordBtn" class="mt-2 px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">Reset Password</button>
                    </div>

                    <div class="mb-2">
                        <label class="block text-sm font-medium text-gray-700">Department</label>
                        <select id="edit-department" name="department" class="w-full px-3 py-2 border rounded">
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $department): ?>
                                <option value="<?php echo $department['Dept_name']; ?>">
                                    <?php echo $department['Dept_name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select id="edit-status" name="status" class="w-full px-3 py-2 border rounded">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="flex justify-end space-x-2 mt-3">
                        <button type="button" id="cancelEdit"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600"
                            id="saveChangesBtn">Save Changes</button>
                    </div>
                </form>

            </div>
        </div>

        <script>
            document.querySelectorAll('.view-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const row = button.closest('tr');
                    const fullname = row.getAttribute('data-fullname');
                    const password = row.getAttribute('data-password');
                    const department = row.getAttribute('data-department');
                    const role = row.getAttribute('data-role');
                    const status = row.getAttribute('data-status');
                    const registrationDate = row.getAttribute('data-registration');
                    const updation = row.getAttribute('data-updation');
                    const empId = row.getAttribute('data-id');

                    // Populate modal data
                    document.getElementById('emp-fullname').textContent = fullname;

                    document.getElementById('emp-department').textContent = department;

                    document.getElementById('emp-status').textContent = status;
                    document.getElementById('emp-registration').textContent = registrationDate;
                    document.getElementById('emp-updation').textContent = updation;

                    // Populate edit form
                    document.getElementById('edit-emp-id').value = empId;
                    document.getElementById('edit-fullname').value = fullname;
                    document.getElementById('edit-password').value = password;
                    document.getElementById('edit-department').value = department; // Set the department name
                    document.getElementById('edit-status').value = status;

                    // Show modal
                    document.getElementById('viewEditModal').classList.remove('hidden');

                    // Reset to View Tab
                    document.getElementById('viewTab').classList.add('text-blue-500', 'border-blue-500');
                    document.getElementById('editTab').classList.remove('text-blue-500', 'border-blue-500');
                    document.getElementById('viewContent').classList.remove('hidden');
                    document.getElementById('editContent').classList.add('hidden');
                });
            });

            // Tab Switching
            document.getElementById('viewTab').addEventListener('click', function () {
                document.getElementById('viewTab').classList.add('text-blue-500', 'border-blue-500');
                document.getElementById('editTab').classList.remove('text-blue-500', 'border-blue-500');
                document.getElementById('viewContent').classList.remove('hidden');
                document.getElementById('editContent').classList.add('hidden');
            });

            document.getElementById('editTab').addEventListener('click', function () {
                document.getElementById('editTab').classList.add('text-blue-500', 'border-blue-500');
                document.getElementById('viewTab').classList.remove('text-blue-500', 'border-blue-500');
                document.getElementById('editContent').classList.remove('hidden');
                document.getElementById('viewContent').classList.add('hidden');
            });

            // Close Modal
            document.getElementById('closeModal').addEventListener('click', function () {
                document.getElementById('viewEditModal').classList.add('hidden');
            });

            // Cancel Edit (Switch back to View tab)
            document.getElementById('cancelEdit').addEventListener('click', function () {
                document.getElementById('viewTab').click();
            });

            document.getElementById('editContent').addEventListener('submit', function (event) {
                event.preventDefault(); // Prevent the default form submission

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to save the changes!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, save it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const formData = new FormData(this);

                        fetch('update_user.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    Swal.fire({
                                        title: 'Success!',
                                        text: data.message,
                                        icon: 'success',
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        // Update the table row dynamically
                                        const row = document.querySelector(`tr[data-id='${formData.get('emp_id')}']`);
                                        if (row) {
                                            row.setAttribute('data-fullname', formData.get('fullname'));
                                            row.setAttribute('data-department', formData.get('department'));
                                            row.setAttribute('data-status', formData.get('status'));

                                            row.querySelector('td:nth-child(2)').textContent = formData.get('fullname');
                                            row.querySelector('td:nth-child(3)').textContent = formData.get('department');
                                            row.querySelector('td:nth-child(5)').textContent = formData.get('status');
                                        }

                                        // Close the modal
                                        document.getElementById('viewEditModal').classList.add('hidden');
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Error!',
                                        text: data.message,
                                        icon: 'error',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            })
                            .catch(error => {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'An error occurred while updating the user.',
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            });
                    }
                });
            });

            document.getElementById('resetPasswordBtn').addEventListener('click', function () {
                const defaultPassword = 'grc123';
                const passwordInput = document.getElementById('edit-password');
                
                // Show loading indicator
                passwordInput.value = 'Loading...';
                passwordInput.disabled = true;

                setTimeout(() => {
                    // Set the default password after 3 seconds
                    passwordInput.value = defaultPassword;
                    passwordInput.disabled = false;

                    // Show message to save changes
                    Swal.fire({
                        title: 'Password Reset',
                        text: 'Your password has been reset. Please click "Save Changes" to save the new password.',
                        icon: 'info',
                        confirmButtonText: 'OK'
                    });
                }, 1000);
            });
        </script>

        <!-- Add Users Modal -->
        <div id="addUsersModal" class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
            <div
                class="bg-white rounded-lg shadow-lg p-6 w-96 transform scale-95 opacity-0 transition-all duration-300 ease-out">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Add Users</h2>
                <!-- Tabs -->
                <div class="flex border-b mb-4">
                    <button
                        class="tab-button px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-500 border-b-2 border-transparent focus:outline-none focus:border-blue-500"
                        onclick="showTab('superAdminForm')" id="superAdminTab">
                        Super-Admin Tab
                    </button>
                    <button
                        class="tab-button px-4 py-2 text-sm font-medium text-gray-600 hover:text-blue-500 border-b-2 border-transparent focus:outline-none focus:border-blue-500"
                        onclick="showTab('staffForm')" id="staffTab">
                        Staff Tab
                    </button>
                </div>

                <!-- Super-Admin Form -->
                <div id="superAdminForm" class="tab-content hidden">
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="superAdminFullName" class="block text-sm font-medium text-gray-700">Full
                                Name</label>
                            <input type="text" id="superAdminFullName" name="superAdminFullName"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                placeholder="Enter Full Name" required>
                        </div>
                        <div class="mb-4">
    <label for="superAdminEmployeeID" class="block text-sm font-medium text-gray-700">EmployeeID</label>
    <input type="text" id="superAdminEmployeeID" name="superAdminEmployeeID"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
        placeholder="Enter EmployeeID" value="Grc-" required>
</div>

                        <div class="mb-4">
                            <label for="superAdminPassword"
                                class="block text-sm font-medium text-gray-700">Password</label>
                            <input type="password" id="superAdminPassword" name="superAdminPassword"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                placeholder="Default Password: grc123" value="grc123" disabled>
                                <span class="text-sm text-gray-500">Default Password: <strong>grc123</strong></span>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="toggleAddModal(false)"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Cancel</button>
                            <button type="submit" name="createSuperAdmin"
                                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Create</button>
                        </div>
                    </form>
                </div>

                <!-- Staff Form -->
                <div id="staffForm" class="tab-content hidden">
                    <form method="POST" action="">
                        <div class="mb-4">
                            <label for="StaffFullName" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" id="StaffFullName" name="StaffFullName"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                placeholder="Enter Full Name" required>
                        </div>
                        <div class="mb-4">
    <label for="StaffEmployeeID" class="block text-sm font-medium text-gray-700">EmployeeID</label>
    <input type="text" id="StaffEmployeeID" name="StaffEmployeeID"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
        placeholder="Enter EmployeeID" value="Grc-" required>
</div>

                        <div class="mb-4">
                            <label for="StaffPassword" class="block text-sm font-medium text-gray-700">Password</label>
                            <input type="password" id="StaffPassword" name="StaffPassword"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                placeholder="Default Password: grc123" value="grc123" disabled>
                                <span class="text-sm text-gray-500">Default Password: <strong>grc123</strong></span>
                        </div>
                        <div class="mb-4">
                            <label for="department" class="block text-sm font-medium text-gray-700">Department</label>
                            <select id="department" name="department"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                required>
                                <option value="">Select Department</option>
                                <?php
                                // Fetch departments from the database
                                $dept_sql = "SELECT Dept_name FROM tbl_department";
                                $dept_result = $conn->query($dept_sql);
                                if ($dept_result->num_rows > 0) {
                                    while ($dept_row = $dept_result->fetch_assoc()) {
                                        echo '<option value="' . htmlspecialchars($dept_row['Dept_name']) . '">' . htmlspecialchars($dept_row['Dept_name']) . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="toggleAddModal(false)"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Cancel</button>
                            <button type="submit" name="createStaff"
                                class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>




        <!-- JS to handle modal -->
        <script>
            document.querySelectorAll('.view-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const row = button.closest('tr');
                    const empId = row.getAttribute('data-emp-id');
                    const firstname = row.getAttribute('data-firstname');
                    const lastname = row.getAttribute('data-lastname');
                    const password = row.getAttribute('data-password');
                    const role = row.getAttribute('data-role');
                    const email = row.getAttribute('data-email');
                    const registrationDate = row.getAttribute('data-registration');

                    // Populate modal with data
                    document.getElementById('emp-id').textContent = empId;
                    document.getElementById('emp-firstname').textContent = firstname;
                    document.getElementById('emp-lastname').textContent = lastname;
                    document.getElementById('emp-password').textContent = password;
                    document.getElementById('emp-role').textContent = role;
                    document.getElementById('emp-email').textContent = email;
                    document.getElementById('emp-registration').textContent = registrationDate;

                    // Show modal
                    document.getElementById('viewModal').classList.remove('hidden');
                });
            });

            // Close modal
            document.getElementById('closeModal').addEventListener('click', function () {
                document.getElementById('viewModal').classList.add('hidden');
            });

            // Show the selected tab and hide the others
            function showTab(tabId) {
                document.querySelectorAll('.tab-content').forEach((content) => {
                    content.classList.add('hidden');
                });
                document.getElementById(tabId).classList.remove('hidden');

                // Update tab button styling
                document.querySelectorAll('.tab-button').forEach((tab) => {
                    tab.classList.remove('text-blue-500', 'border-blue-500');
                    tab.classList.add('text-gray-600', 'border-transparent');
                });
                document.querySelector(`#${tabId}Tab`).classList.add('text-blue-500', 'border-blue-500');
            }

            // Set default active tab
            document.addEventListener('DOMContentLoaded', () => {
                showTab('superAdminForm');
            });

            function toggleAddModal(show) {
                const modal = document.getElementById('addUsersModal');
                if (show) {
                    modal.classList.remove('hidden');
                    setTimeout(() => modal.classList.add('scale-100', 'opacity-100'), 10);
                } else {
                    modal.classList.remove('scale-100', 'opacity-100');
                    setTimeout(() => modal.classList.add('hidden'), 300);
                }
            }

            function showTab(tabId) {
                document.getElementById('superAdminForm').classList.add('hidden');
                document.getElementById('staffForm').classList.add('hidden');
                document.getElementById(tabId).classList.remove('hidden');
            }

            function toggleAddModal(show) {
                const modal = document.getElementById('addUsersModal');
                modal.classList.toggle('hidden', !show);
            }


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
                const modal = document.getElementById('addUsersModal');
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
