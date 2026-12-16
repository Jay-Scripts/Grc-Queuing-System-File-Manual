<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRC</title>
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
                            class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2 dark:text-gray-400 dark:hover:text-white">Department</a>
                    </div>
                </li>
            </ol>
        </nav>

        <?php

        include '../connection.php';
        $query = "SELECT * FROM tbl_department";
        $result = $conn->query($query);
        ?>

        <!-- table -->
        <div class="text-gray-900 bg-gray-200">
            <!-- Header Section -->
            <div class="p-4 flex justify-between items-center">
                <h1 class="text-3xl font-bold">Manage Department</h1>
                <button onclick="toggleAddModal(true)" type="button"
                    class="bg-red-500 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-red-300">
                    Add Department
                </button>
            </div>

            <!-- Table Section -->
            <div class="px-3 py-4 flex justify-center">
                <div class="w-full bg-white shadow-md rounded mb-4 overflow-x-auto">
                    <div class="max-h-80 overflow-y-auto">
                        <table id="departmentTable" class="w-full text-md">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left p-3 px-5">ID</th>
                                    <th class="text-left p-3 px-5">Department Name</th>
                                    <th class="text-left p-3 px-5">Capacity</th>
                                    <th class="text-left p-3 px-5">Image</th>
                                    <th class="text-left p-3 px-5">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()) { ?>
                                    <tr class="border-b hover:bg-orange-100 bg-gray-100"
                                        data-id="<?php echo $row['Dept_id']; ?>"
                                        data-name="<?php echo $row['Dept_name']; ?>"
                                        data-capacity="<?php echo $row['Capacity']; ?>"
                                        data-image="<?php echo $row['Dept_image']; ?>">
                                        <td class="p-3 px-5"><?php echo $row['Dept_id']; ?></td>
                                        <td class="p-3 px-5"><?php echo $row['Dept_name']; ?></td>
                                        <td class="p-3 px-5"><?php echo $row['Capacity']; ?></td>
                                        <td class="p-3 px-5">
                                            <img src="<?php echo $row['Dept_image']; ?>" alt="Dept Image"
                                                class="h-12 w-12 rounded-md object-cover">
                                        </td>
                                        <td class='p-3 px-5 '>
                                            <button type='button'
                                                class='mr-3 text-sm bg-blue-500 hover:bg-blue-700 text-white py-1 px-2 rounded focus:outline-none focus:shadow-outline view-btn'>
                                                <i class='fa fa-eye'></i> Show more
                                            </button>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- View and Edit Modal -->
        <div id="viewEditModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex justify-center items-center">
            <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full relative">
                <!-- Close Button -->
                <button id="closeModal"
                    class="absolute top-2 right-2 text-gray-600 hover:text-gray-900 bg-gray-200 hover:bg-gray-300 rounded-full p-2 transition">
                    ✕
                </button>

                <h2 class="text-2xl font-bold text-center mb-4">Department Details</h2>

                <!-- Tab Navigation -->
                <div class="flex border-b mb-4">
                    <button id="viewTab"
                        class="tab-btn px-4 py-2 text-blue-500 border-b-2 border-blue-500 focus:outline-none">View</button>
                    <button id="editTab"
                        class="tab-btn px-4 py-2 text-gray-500 border-b-2 border-transparent hover:text-blue-500 focus:outline-none">Edit</button>
                </div>

                <!-- View Content -->
                <div id="viewContent" class="tab-content">
                    <div class="mb-2"><strong>ID:</strong> <span id="dept-id"></span></div>
                    <div class="mb-2"><strong>Name:</strong> <span id="dept-name"></span></div>
                    <div class="mb-2"><strong>Capacity:</strong> <span id="dept-capacity"></span></div>
                    <div class="mb-2"><strong>Image:</strong> <img id="dept-image"
                            class="h-12 w-12 rounded-md object-cover"></div>
                </div>

                <!-- Edit Content (Initially Hidden) -->
                <form id="editContent" class="tab-content hidden" method="POST" enctype="multipart/form-data">
                    <input type="hidden" id="edit-dept-id" name="dept_id">
                    <div class="mb-2">
                        <label class="block text-sm font-medium text-gray-700">Department Name</label>
                        <input type="text" id="edit-dept-name" name="dept_name" class="w-full px-3 py-2 border rounded">
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm font-medium text-gray-700">Capacity</label>
                        <div class="relative">
                            <select id="edit-dept-capacity" name="dept_capacity" class="w-full px-3 py-2 border rounded">
                                <option value="50">1-50</option>
                                <option value="100">1-100</option>
                                <option value="200">1-200</option>
                                <option value="300">1-300</option>
                                <option value="custom">Custom</option>
                            </select>
                            <input type="number" id="edit-custom-capacity" name="edit_custom_capacity" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm hidden" placeholder="Enter custom capacity">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="block text-sm font-medium text-gray-700">Department Image</label>
                        <input type="file" id="edit-dept-image" name="dept_image"
                            class="w-full px-3 py-2 border rounded" accept="image/*">
                        <img id="edit-dept-image-preview" class="h-12 w-12 rounded-md object-cover mt-2">
                    </div>
                    <div class="flex justify-end space-x-2 mt-3">
                        <button type="button" id="cancelEdit"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Save
                            Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <script>

// reload table only 

function reloadTable() {
    $.ajax({
            url: 'manage-department.php', // Your PHP file to fetch table data
            type: 'GET',
            success: function(data) {
                $('#departmentTable').html(data); // Replace tbody content
            },
            error: function() {
                alert('Failed to load data.');
            }
        });
}


            document.querySelectorAll('.view-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const row = button.closest('tr');
                    const id = row.getAttribute('data-id');
                    const name = row.getAttribute('data-name');
                
                    const capacity = row.getAttribute('data-capacity');
                    const image = row.getAttribute('data-image');

                    // Populate modal data
                    document.getElementById('dept-id').textContent = id;
                    document.getElementById('dept-name').textContent = name;
                    document.getElementById('dept-capacity').textContent = capacity;
                    document.getElementById('dept-image').src = image;

                    // Populate edit form
                    document.getElementById('edit-dept-id').value = id;
                    document.getElementById('edit-dept-name').value = name;
                    document.getElementById('edit-dept-capacity').value = capacity;
                    document.getElementById('edit-dept-image-preview').src = image;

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

            // Handle form submission
            document.getElementById('editContent').addEventListener('submit', function (event) {
                event.preventDefault(); // Prevent the default form submission

                const formData = new FormData(this);
                const capacity = formData.get('dept_capacity') === 'custom' ? formData.get('edit_custom_capacity') : formData.get('dept_capacity');
                formData.set('dept_capacity', capacity);

                fetch('update_department.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status == 'success') {
                            // alert('Department updated successfully!');
                            Swal.fire({
                                title: data.message,
                                icon: "success",
                                draggable: true,
                                timer: 3000, // Display alert for 3 seconds
                                timerProgressBar: true,
                                showConfirmButton: false
                            }).then(() => {
                                // Update the table row dynamically
                                const row = document.querySelector(`tr[data-id='${formData.get('dept_id')}']`);
                                if (row) {
                                    row.setAttribute('data-name', formData.get('dept_name'));
                                    row.setAttribute('data-capacity', formData.get('dept_capacity'));
                                    row.setAttribute('data-image', data.image_path); // Assuming the server returns the new image path

                                    row.querySelector('td:nth-child(2)').textContent = formData.get('dept_name');
                                    row.querySelector('td:nth-child(3)').textContent = formData.get('dept_capacity');
                                    row.querySelector('td:nth-child(4) img').src = data.image_path;
                                }

                                // Close the modal
                                document.getElementById('viewEditModal').classList.add('hidden');

                                // Reload the page after the alert
                                setTimeout(() => {
                                    location.reload();
                                }, 3000); // Wait for 3 seconds before reloading
                            });

                            // Update the table row dynamically
                            // const row = document.querySelector(`tr[data-id='${formData.get('dept_id')}']`);
                            // if (row) {
                            //     row.setAttribute('data-name', formData.get('dept_name'));
                            //     row.setAttribute('data-capacity', formData.get('dept_capacity'));
                            //     row.setAttribute('data-image', data.image_path); // Assuming the server returns the new image path

                            //     row.querySelector('td:nth-child(2)').textContent = formData.get('dept_name');
                            //     row.querySelector('td:nth-child(3)').textContent = formData.get('dept_capacity');
                            //     row.querySelector('td:nth-child(4) img').src = data.image_path;
                            // }

                            // 
                            

                            // Close the modal
                            // document.getElementById('viewEditModal').classList.add('hidden');
                        } else {
                            // alert('Error updating department: ' + data.message);
                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "Something went wrong!",
                                // footer: '<a href="#">Why do I have this issue?</a>'
                            });
                        }
                    })
                    .catch(error => {
                       
                    });
            });

            function fetchDepartments() {
                fetch('get-departments.php')
                    .then(response => response.json())
                    .then(data => {
                        const tableBody = document.querySelector('table tbody');
                        tableBody.innerHTML = ''; // Clear existing rows

                        data.forEach(department => {
                            const row = document.createElement('tr');
                            row.classList.add('border-b', 'hover:bg-orange-100', 'bg-gray-100');
                            row.setAttribute('data-id', department.Dept_id);
                            row.setAttribute('data-name', department.Dept_name);
                            row.setAttribute('data-capacity', department.Capacity);
                            row.setAttribute('data-image', department.Dept_image);

                            row.innerHTML = `
                                <td class="p-3 px-5">${department.Dept_id}</td>
                                <td class="p-3 px-5">${department.Dept_name}</td>
                                <td class="p-3 px-5">${department.Capacity}</td>
                                <td class="p-3 px-5">
                                    <img src="${department.Dept_image}" alt="Dept Image" class="h-12 w-12 rounded-md object-cover">
                                </td>
                                <td class='p-3 px-5 '>
                                    <button type='button' class='mr-3 text-sm bg-blue-500 hover:bg-blue-700 text-white py-1 px-2 rounded focus:outline-none focus:shadow-outline view-btn'>
                                        <i class='fa fa-eye'></i> Show more
                                    </button>
                                </td>
                            `;

                            tableBody.appendChild(row);
                        });

                        // Re-attach event listeners for the new buttons
                        document.querySelectorAll('.view-btn').forEach(button => {
                            button.addEventListener('click', function () {
                                const row = button.closest('tr');
                                const id = row.getAttribute('data-id');
                                const name = row.getAttribute('data-name');
                                const capacity = row.getAttribute('data-capacity');
                                const image = row.getAttribute('data-image');

                                // Populate modal data
                                document.getElementById('dept-id').textContent = id;
                                document.getElementById('dept-name').textContent = name;
                                document.getElementById('dept-capacity').textContent = capacity;
                                document.getElementById('dept-image').src = image;

                                // Populate edit form
                                document.getElementById('edit-dept-id').value = id;
                                document.getElementById('edit-dept-name').value = name;
                                document.getElementById('edit-dept-capacity').value = capacity;
                                document.getElementById('edit-dept-image-preview').src = image;

                                // Show modal
                                document.getElementById('viewEditModal').classList.remove('hidden');

                                // Reset to View Tab
                                document.getElementById('viewTab').classList.add('text-blue-500', 'border-blue-500');
                                document.getElementById('editTab').classList.remove('text-blue-500', 'border-blue-500');
                                document.getElementById('viewContent').classList.remove('hidden');
                                document.getElementById('editContent').classList.add('hidden');
                            });
                        });
                    })
                    .catch(error => console.error('Error fetching departments:', error));
            }

            // Fetch departments on page load
            document.addEventListener('DOMContentLoaded', fetchDepartments);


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

        <!-- Add Department Modal -->
        <div id="addDepartmentModal"
            class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center hidden">
            <div
                class="bg-white rounded-lg shadow-lg p-6 w-96 transform scale-95 opacity-0 transition-all duration-300 ease-out">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Add Department</h2>
                <form id="addDepartmentForm" method="POST" enctype="multipart/form-data">
                    <!-- Department Name -->
                    <div class="mb-4">
                        <label for="department" class="block text-sm font-medium text-gray-700">Department Name</label>
                        <input type="text" id="department" name="department"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                            placeholder="Enter Department Name" required>
                    </div>

                    <!-- Capacity -->
                    <div class="mb-4">
                        <label for="capacity" class="block text-sm font-medium text-gray-700">Capacity</label>
                        <div class="relative">
                            <select id="capacity" name="capacity"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                required>
                                <option value="">Select Capacity</option>
                                <option value="50">1-50</option>
                                <option value="100">1-100</option>
                                <option value="200">1-200</option>
                                <option value="300">1-300</option>
                                <option value="custom">Custom</option>
                            </select>
                            <input type="number" id="customCapacity" name="custom_capacity" class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm hidden" placeholder="Enter custom capacity">
                        </div>
                    </div>

                    <!-- Department Image -->
                    <div class="mb-4">
                        <label for="department_image" class="block text-sm font-medium text-gray-700">Department
                            Image</label>
                        <input type="file" id="department_image" name="department_image"
                            class="mt-1 block w-full text-sm text-gray-700 file:py-2 file:px-4 file:border file:rounded-md file:bg-indigo-100 file:text-indigo-700 focus:ring-indigo-500 focus:border-indigo-500"
                            accept="image/*">
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="toggleAddModal(false)"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Cancel</button>
                        <button type="submit" name="save_department"
                            class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Create</button>
                    </div>
                </form>
            </div>
        </div>

        <?php
        // Include the database connection
        include('../connection.php');

        // Handle form submission
        if (isset($_POST['save_department'])) {
            $dept_name = $_POST['department'];
            $capacity = $_POST['capacity'] === 'custom' ? $_POST['custom_capacity'] : $_POST['capacity'];

            // Check if department name already exists
            $check_query = $conn->prepare("SELECT COUNT(*) FROM tbl_department WHERE Dept_name = ?");
            $check_query->bind_param("s", $dept_name);
            $check_query->execute();
            $check_query->bind_result($count);
            $check_query->fetch();
            $check_query->close();

            if ($count > 0) {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                      <script>
                          Swal.fire({
                              title: 'Error!',
                              text: 'Department name already exists!',
                              icon: 'error',
                              draggable: true
                          });
                      </script>";
            } else {
                // Handle file upload
                $default_image = "../assets/img/default.jpg"; // Default image path
                $image_name = !empty($_FILES['department_image']['name']) ? uniqid() . "_" . basename($_FILES['department_image']['name']) : null;
                $image_tmp = $_FILES['department_image']['tmp_name'];
                $target_dir = "../assets/department_image";

                // Ensure the directory exists
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true); // Create the directory with proper permissions
                }

                $target_file = $image_name ? $target_dir . "/" . $image_name : $default_image;

                if ($image_name && move_uploaded_file($image_tmp, $target_file)) {
                    // Image uploaded successfully, use the uploaded image path
                } else {
                    // Use default image if no image is uploaded
                    $target_file = $default_image;
                }

                // Insert data into database
                $stmt = $conn->prepare("INSERT INTO tbl_department (Dept_name, Capacity, Dept_image) VALUES (?, ?, ?)");
                $stmt->bind_param("sis", $dept_name, $capacity, $target_file);

                if ($stmt->execute()) {
                    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                          <script>
                              Swal.fire({
                                  title: 'Department Added Successfully!',
                                  icon: 'success',
                                  draggable: true
                              });
                          </script>";
                } else {
                    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                          <script>
                              Swal.fire({
                                  title: 'Error!',
                                  text: '" . $stmt->error . "',
                                  icon: 'error',
                                  draggable: true
                              });
                          </script>";
                }

                $stmt->close();
            }

            $conn->close();
        }
        ?>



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
                const modal = document.getElementById('addDepartmentModal');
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

        document.getElementById('capacity').addEventListener('change', function() {
            const customCapacityInput = document.getElementById('customCapacity');
            if (this.value === 'custom') {
                customCapacityInput.classList.remove('hidden');
                customCapacityInput.setAttribute('required', 'required');
            } else {
                customCapacityInput.classList.add('hidden');
                customCapacityInput.removeAttribute('required');
            }
        });

        document.getElementById('edit-dept-capacity').addEventListener('change', function() {
            const editCustomCapacityInput = document.getElementById('edit-custom-capacity');
            if (this.value === 'custom') {
                editCustomCapacityInput.classList.remove('hidden');
                editCustomCapacityInput.setAttribute('required', 'required');
            } else {
                editCustomCapacityInput.classList.add('hidden');
                editCustomCapacityInput.removeAttribute('required');
            }
        });

        document.getElementById('editContent').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent the default form submission

            const formData = new FormData(this);
            const capacity = formData.get('dept_capacity') === 'custom' ? formData.get('edit_custom_capacity') : formData.get('dept_capacity');
            formData.set('dept_capacity', capacity);

            fetch('update_department.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status == 'success') {
                    Swal.fire({
                        title: data.message,
                        icon: "success",
                        draggable: true,
                        timer: 3000, // Display alert for 3 seconds
                        timerProgressBar: true,
                        showConfirmButton: false
                    }).then(() => {
                        // Update the table row dynamically
                        const row = document.querySelector(`tr[data-id='${formData.get('dept_id')}']`);
                        if (row) {
                            row.setAttribute('data-name', formData.get('dept_name'));
                            row.setAttribute('data-capacity', formData.get('dept_capacity'));
                            row.setAttribute('data-image', data.image_path); // Assuming the server returns the new image path

                            row.querySelector('td:nth-child(2)').textContent = formData.get('dept_name');
                            row.querySelector('td:nth-child(3)').textContent = formData.get('dept_capacity');
                            row.querySelector('td:nth-child(4) img').src = data.image_path;
                        }

                        // Close the modal
                        document.getElementById('viewEditModal').classList.add('hidden');

                        // Reload the page after the alert
                        setTimeout(() => {
                            location.reload();
                        }, 3000); // Wait for 3 seconds before reloading
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "Something went wrong!",
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
        </script>

        <?php

        include "./includes/footer.php" ?>
</body>

</html>