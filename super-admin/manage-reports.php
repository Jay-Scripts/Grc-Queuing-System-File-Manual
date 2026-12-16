<?php
include('../connection.php');
include "./includes/sidebar.php";

// Fetch queue data
$sql = "SELECT * FROM tbl_queue";
$result = $conn->query($sql);

// Fetch department list for dropdown
$deptQuery = "SELECT * FROM tbl_department";
$deptResult = $conn->query($deptQuery);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reports</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/GRC/assets/chalk.css">
</head>

<body>
    <div class="content ml-12 pt-20 px-2 md:px-5 pb-4">
        <nav class="flex px-5 py-3 text-gray-700 rounded-lg bg-gray-50" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="#" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        Dashboard
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <a href="#" class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2">Reports</a>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="text-gray-900 bg-gray-200">
            <div class="p-4 flex justify-between items-center">
                <h1 class="text-3xl font-bold">Manage Reports</h1>
            </div>

            <!-- Filter Section -->
            <div class="p-4 bg-white shadow-md rounded-md mb-4">
                <h2 class="text-xl font-semibold mb-2">Filter Records</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" id="filterWindow" class="border p-2 rounded-md w-full" placeholder="Filter by Window Name">
                    <input type="text" id="filterBatch" class="border p-2 rounded-md w-full" placeholder="Filter by Batch ID">
                    <input type="date" id="filterDate" class="border p-2 rounded-md w-full">

                    <!-- Department Dropdown -->
                    <select id="filterDepartment" class="border p-2 rounded-md w-full">
                        <option value="">All Departments</option>
                        <?php while ($row = $deptResult->fetch_assoc()) { ?>
                            <option value="<?= $row['Dept_name'] ?>"><?= $row['Dept_name'] ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mt-4">
                    <button id="startFilter" class="bg-blue-500 text-white px-4 py-2 rounded-md shadow-md hover:bg-blue-600 focus:ring focus:ring-blue-300 transition duration-200 flex items-center justify-center">
                        <span id="filterText">Start Filter</span>
                        <svg id="loadingSpinner" class="hidden w-5 h-5 ml-2 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Table Section -->
            <div class="px-3 py-4 flex justify-center">
                <div class="w-full bg-white shadow-md rounded mb-4 overflow-x-auto">
                    <div class="max-h-80 overflow-y-auto">
                    <table class="w-full text-md" id="dataTable">
    <thead class="bg-gray-300">
        <tr class="border-b">
            <th class="text-left p-3 px-5">ID</th>
            <th class="text-left p-3 px-5">Window Name</th>
            <th class="text-left p-3 px-5">Queue Number</th>
            <th class="text-left p-3 px-5">Status</th>
            <th class="text-left p-3 px-5">Batch ID</th>
            <th class="text-left p-3 px-5">Created At</th>
            <th class="text-left p-3 px-5">Department</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr class='border-b hover:bg-orange-100 bg-gray-100'>";
                echo "<td class='p-3 px-5'>" . $row['id'] . "</td>";
                echo "<td class='p-3 px-5'>" . $row['window_name'] . "</td>";
                echo "<td class='p-3 px-5'>" . $row['queue_number'] . "</td>";
                echo "<td class='p-3 px-5'>" . $row['status'] . "</td>";
                echo "<td class='p-3 px-5'>" . $row['batch_id'] . "</td>";
                echo "<td class='p-3 px-5'>" . $row['created_at'] . "</td>";
                echo "<td class='p-3 px-5'>" . $row['department'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7' class='p-3 px-5 text-center'>No data found</td></tr>";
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
<!-- jQuery and DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>

    <script>
 
    // Function to toggle modal visibility
    function toggleModal(show) {
        const modal = document.getElementById('logoutModal');
        modal.classList.toggle('hidden', !show);
    }

    $(document).ready(function () {
        let table = $('#dataTable').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: 'Export to Excel',
                    className: 'bg-green-500 text-white px-4 py-2 rounded-md shadow-md hover:bg-green-600 focus:ring focus:ring-green-300 transition duration-200',
                    exportOptions: {
                        modifier: {
                            search: 'applied',  // Only export filtered rows
                            order: 'applied'    // Maintain current sorting
                        }
                    }
                }
            ]
        });

        // When filter button is clicked, apply the filters to DataTables
        document.getElementById("startFilter").addEventListener("click", function () {
            const button = document.getElementById("startFilter");
            const filterText = document.getElementById("filterText");
            const loadingSpinner = document.getElementById("loadingSpinner");

            // Show loading spinner
            filterText.classList.add("hidden");
            loadingSpinner.classList.remove("hidden");

            // Get filter values
            let windowFilter = document.getElementById("filterWindow").value;
            let batchFilter = document.getElementById("filterBatch").value;
            let dateFilter = document.getElementById("filterDate").value;
            let departmentFilter = document.getElementById("filterDepartment").value;

            // Clear all previous searches
            table.search('').columns().search('').draw();

            // Apply filters to DataTable
            table.column(1).search(windowFilter); // Window column (0-based index)
            table.column(4).search(batchFilter);  // Batch column
            table.column(5).search(dateFilter);  // Date column
            table.column(6).search(departmentFilter); // Department column
            
            // Redraw the table
            table.draw();

            // Hide loading spinner
            setTimeout(() => {
                filterText.classList.remove("hidden");
                loadingSpinner.classList.add("hidden");
            }, 1000);
        });
    });

    </script>
</body>
</html>
