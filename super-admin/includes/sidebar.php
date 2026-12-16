<?php
require_once __DIR__ . "/../../auto_login.php";



// echo "User ID: " . $_SESSION['user_id'] . "<br>";
// echo "Role: " . $_SESSION['role'] . "<br>";
// echo "Name: " . $_SESSION['name'] . "<br>";
// echo "Department: " . $_SESSION['department'] . "<br>";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/GRC/assets/chalk.css">
    <title>GRC</title>
</head>


<body class="body bg-white dark:bg-[#0F172A]">
    <div class="fixed w-full z-30 flex bg-white dark:bg-[#0F172A] p-2 items-center justify-center h-16 px-10">
        <div
            class="logo ml-12 dark:text-white  transform ease-in-out duration-500 flex-none h-full flex items-center justify-center font-bold">
            GLOBAL RECIPROCAL COLLEGES
        </div>
        <!-- SPACER -->
        <div class="grow h-full flex items-center justify-center"></div>
        <div class="flex-none h-full text-center flex items-center justify-center">

            <div class="flex space-x-3 items-center px-3">
                <div class="flex-none flex justify-center">
                    <div class="w-8 h-8 flex ">
                        <img src="../assets/img/user-icon.jpg" alt="profile" class="shadow rounded-full object-cover" />
                    </div>
                </div>

                <div class="hidden md:block text-sm md:text-md text-black dark:text-white">
                    <?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Guest'; ?>
                </div>

            </div>

        </div>
    </div>
    <aside class="w-60 -translate-x-48 fixed transition transform ease-in-out duration-1000 z-50 flex h-screen bg-gray-200 ">
        <!-- open sidebar button -->
        <div
            class="max-toolbar translate-x-24 scale-x-0 w-full -right-6 transition transform ease-in duration-300 flex items-center justify-between border-4 border-white dark:border-[#0F172A] bg-[#1E293B]  absolute top-2 rounded-full h-12">

            <div class="flex pl-4 items-center space-x-2 ">
                <div>
                    <div onclick="setDark('dark')"
                        class="moon text-white hover:text-blue-500 dark:hover:text-[#38BDF8]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={3}
                            stroke="currentColor" class="w-4 h-4">
                            <path strokeLinecap="round" strokeLinejoin="round"
                                d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </div>
                    <div onclick="setDark('light')"
                        class="sun hidden text-white hover:text-blue-500 dark:hover:text-[#38BDF8]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                        </svg>
                    </div>
                </div>
                <div class="text-white hover:text-blue-500 dark:hover:text-[#38BDF8]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={3}
                        stroke="currentColor" class="w-4 h-4">
                        <path strokeLinecap="round" strokeLinejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                </div>
            </div>
            <div
                class="flex items-center space-x-3 group bg-gradient-to-r dark:from-cyan-500 dark:to-blue-500 from-indigo-500 via-purple-500 to-purple-500  pl-10 pr-2 py-1 rounded-full text-white  ">
                <div class="transform ease-in-out duration-300 mr-12">
                    <?= htmlspecialchars($_SESSION["name"] ?? "Admin") ?>
                </div>
            </div>
        </div>
        <div onclick="openNav()"
            class="-right-6 transition transform ease-in-out duration-500 flex border-4 border-white dark:border-[#0F172A] bg-red-900 dark:hover:bg-blue-500 hover:bg-red-400 absolute top-2 p-3 rounded-full text-white hover:rotate-45">
            <span class="font-bold text-xl">G</span>
        </div>

        <!-- MAX SIDEBAR-->
        <div class="max hidden text-white mt-20 flex-col space-y-2 w-full h-[calc(100vh)]">

            <!-- Logo Section -->
            <div class="flex items-center justify-center mt-3 py-3">
                <img src="../assets/img/grclogo11.png" alt="Logo" class="w-25 h-20 ">
            </div>

            <!-- Dashboard -->
            <a href="./index.php">
                <div
                    class="hover:ml-4 w-full text-black hover:text-red-400 dark:hover:text-blue-500 bg-gray-200 p-2 pl-8 rounded-full transform ease-in-out duration-300 flex flex-row items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    <div>Dashboard</div>
                </div>
            </a>

            <!-- Users -->
            <a href="manage-user.php">
                <div
                    class="hover:ml-4 w-full text-black hover:text-red-400 dark:hover:text-blue-500 bg-gray-200 p-2 pl-8 rounded-full transform ease-in-out duration-300 flex flex-row items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 8.25v-.75a4.5 4.5 0 10-9 0v.75m6 0h-3m6 0a1.5 1.5 0 011.5 1.5v9a1.5 1.5 0 01-1.5 1.5H6.75a1.5 1.5 0 01-1.5-1.5v-9a1.5 1.5 0 011.5-1.5h9z" />
                    </svg>
                    <div>Users</div>
                </div>
            </a>

            <!-- Department -->
            <a href="manage-department.php">
                <div
                    class="hover:ml-4 w-full text-black hover:text-red-400 dark:hover:text-blue-500 bg-gray-200 p-2 pl-8 rounded-full transform ease-in-out duration-300 flex flex-row items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 10.5V6.75A2.25 2.25 0 015.25 4.5h13.5A2.25 2.25 0 0121 6.75v3.75m-18 0v6.75a2.25 2.25 0 002.25 2.25h13.5a2.25 2.25 0 002.25-2.25V10.5m-18 0h18" />
                    </svg>
                    <div>Department</div>
                </div>
            </a>

            <!-- Windows -->
            <a href="manage-windows.php">
                <div
                    class="hover:ml-4 w-full text-black hover:text-red-400 dark:hover:text-blue-500 bg-gray-200 p-2 pl-8 rounded-full transform ease-in-out duration-300 flex flex-row items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor" class="w-4 h-4">
                        <path
                            d="M0 93.1v325.8l183.6 25.7V67.4L0 93.1zM204.4 65.2v381.5L448 469.1V42.9L204.4 65.2zM183.6 390.3L32 368.1v-90.8l151.6 17.7v95.3zM183.6 273.6L32 255.9v-90.8l151.6 17.7v90.8zM204.4 273.6L416 300.1v-92.6L204.4 211v62.6zM204.4 160.5L416 182.9v-92.6L204.4 160.5z" />
                    </svg>
                    <div>Windows</div>
                </div>
            </a>

<!-- Reports -->
<a href="manage-reports.php">
    <div
        class="hover:ml-4 w-full text-black hover:text-red-400 dark:hover:text-blue-500 bg-gray-200 p-2 pl-8 rounded-full transform ease-in-out duration-300 flex flex-row items-center space-x-3">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
            stroke="currentColor" class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 6h18M3 12h18m-9 6h9" />
        </svg>
        <div>Reports</div>
    </div>
</a>


            <!-- Settings -->
            <a href="manage-settings.php">
                <div
                    class="hover:ml-4 w-full text-black hover:text-red-400 dark:hover:text-blue-500 bg-gray-200 p-2 pl-8 rounded-full transform ease-in-out duration-300 flex flex-row items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M11.25 3c.41 0 .75.34.75.75v1.16c.79.13 1.52.42 2.19.83l.81-.47a.75.75 0 01.97.22l1.25 1.5c.24.29.2.71-.07.97l-.81.68c.4.66.7 1.4.82 2.19h1.16a.75.75 0 01.75.75v2.25a.75.75 0 01-.75.75h-1.16a5.974 5.974 0 01-.82 2.19l.81.68c.27.23.31.64.07.97l-1.25 1.5a.75.75 0 01-.97.22l-.81-.47a5.976 5.976 0 01-2.19.83v1.16c0 .41-.34.75-.75.75h-2.25a.75.75 0 01-.75-.75v-1.16a5.976 5.976 0 01-2.19-.83l-.81.47a.75.75 0 01-.97-.22l-1.25-1.5a.75.75 0 01.07-.97l.81-.68a5.974 5.974 0 01-.82-2.19H3.75a.75.75 0 01-.75-.75v-2.25c0-.41.34-.75.75-.75h1.16c.13-.79.42-1.52.83-2.19l-.47-.81a.75.75 0 01.22-.97l1.5-1.25c.29-.24.71-.2.97.07l.68.81c.66-.4 1.4-.7 2.19-.82V3.75c0-.41.34-.75.75-.75h2.25zm.75 9a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <div>Settings</div>
                </div>
            </a>


            <!-- Logout Button -->
            <div onclick="toggleModal(true)"
                class="hover:ml-4 w-full text-black hover:text-red-400 dark:hover:text-blue-500 bg-gray-200 p-2 pl-8 rounded-full transform ease-in-out duration-300 flex flex-row items-center space-x-3 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-7.5a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 006 21h7.5a2.25 2.25 0 002.25-2.25V15m-4.5 0h9m0 0l-3-3m3 3l-3 3" />
                </svg>
                <div>Log Out</div>
            </div>




        </div>

        <!-- MINI SIDEBAR -->
        <div class="mini mt-20 flex flex-col space-y-2 w-full h-[calc(100vh)]">

            <!-- Dashboard -->
            <a href="index.php"
                class="hover:ml-4 justify-end pr-5 text-black hover:text-red-400 dark:hover:text-blue-500 w-full bg-gray-200 p-3 rounded-full transform ease-in-out duration-300 flex">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5"
                    stroke="currentColor" class="w-4 h-4">
                    <path strokeLinecap="round" strokeLinejoin="round"
                        d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
            </a>

            <!-- Users -->
            <a href="manage-user.php"
                class="hover:ml-4 justify-end pr-5 text-black hover:text-red-400 dark:hover:text-blue-500 w-full bg-gray-200 p-3 rounded-full transform ease-in-out duration-300 flex">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5"
                    stroke="currentColor" class="w-4 h-4">
                    <path strokeLinecap="round" strokeLinejoin="round"
                        d="M15.75 8.25v-.75a4.5 4.5 0 10-9 0v.75m6 0h-3m6 0a1.5 1.5 0 011.5 1.5v9a1.5 1.5 0 01-1.5 1.5H6.75a1.5 1.5 0 01-1.5-1.5v-9a1.5 1.5 0 011.5-1.5h9z" />
                </svg>
            </a>

            <!-- Department -->
            <a href="manage-department.php"
                class="hover:ml-4 justify-end pr-5 text-black hover:text-red-400 dark:hover:text-blue-500 w-full bg-gray-200 p-3 rounded-full transform ease-in-out duration-300 flex">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5"
                    stroke="currentColor" class="w-4 h-4">
                    <path strokeLinecap="round" strokeLinejoin="round"
                        d="M3 10.5V6.75A2.25 2.25 0 015.25 4.5h13.5A2.25 2.25 0 0121 6.75v3.75m-18 0v6.75a2.25 2.25 0 002.25 2.25h13.5a2.25 2.25 0 002.25-2.25V10.5m-18 0h18" />
                </svg>
            </a>
            <!-- Window -->
            <a href="manage-windows.php"
                class="hover:ml-4 justify-end pr-5 text-black hover:text-red-400 dark:hover:text-blue-500 w-full bg-gray-200 p-3 rounded-full transform ease-in-out duration-300 flex">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                    <path
                        d="M3 3l8-1.5v9L3 11V3zm9.5-1.5L21 0v9l-8.5 1.5V1.5zM3 13l8-1.5v9L3 21v-8zm9.5-1.5L21 12v9l-8.5 1.5v-9z" />
                </svg>
            </a>


  <!-- Reports -->
  <a href="manage-reports.php"
        class="hover:ml-4 justify-end pr-5 text-black hover:text-red-400 dark:hover:text-blue-500 w-full bg-gray-200 p-3 rounded-full transform ease-in-out duration-300 flex">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5"
            stroke="currentColor" class="w-4 h-4">
            <path strokeLinecap="round" strokeLinejoin="round"
                d="M3 6h18M3 12h18m-9 6h9" />
        </svg>
    </a>


            <!-- Settings -->
            <a href="manage-settings.php"
                class="hover:ml-4 justify-end pr-5 text-black hover:text-red-400 dark:hover:text-blue-500 w-full bg-gray-200 p-3 rounded-full transform ease-in-out duration-300 flex">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="1.5"
                    stroke="currentColor" class="w-4 h-4">
                    <path strokeLinecap="round" strokeLinejoin="round"
                        d="M11.25 3c.41 0 .75.34.75.75v1.16c.79.13 1.52.42 2.19.83l.81-.47a.75.75 0 01.97.22l1.25 1.5c.24.29.2.71-.07.97l-.81.68c.4.66.7 1.4.82 2.19h1.16a.75.75 0 01.75.75v2.25a.75.75 0 01-.75.75h-1.16a5.974 5.974 0 01-.82 2.19l.81.68c.27.23.31.64.07.97l-1.25 1.5a.75.75 0 01-.97.22l-.81-.47a5.976 5.976 0 01-2.19.83v1.16c0 .41-.34.75-.75.75h-2.25a.75.75 0 01-.75-.75v-1.16a5.976 5.976 0 01-2.19-.83l-.81.47a.75.75 0 01-.97-.22l-1.25-1.5a.75.75 0 01.07-.97l.81-.68a5.974 5.974 0 01-.82-2.19H3.75a.75.75 0 01-.75-.75v-2.25c0-.41.34-.75.75-.75h1.16c.13-.79.42-1.52.83-2.19l-.47-.81a.75.75 0 01.22-.97l1.5-1.25c.29-.24.71-.2.97.07l.68.81c.66-.4 1.4-.7 2.19-.82V3.75c0-.41.34-.75.75-.75h2.25zm.75 9a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </a>

        </div>


    </aside>


    <script>
        const sidebar = document.querySelector("aside");
        const maxSidebar = document.querySelector(".max")
        const miniSidebar = document.querySelector(".mini")
        const roundout = document.querySelector(".roundout")
        const maxToolbar = document.querySelector(".max-toolbar")
        const logo = document.querySelector('.logo')
        const content = document.querySelector('.content')
        const moon = document.querySelector(".moon")
        const sun = document.querySelector(".sun")

        function setDark(val) {
            if (val === "dark") {
                document.documentElement.classList.add('dark')
                moon.classList.add("hidden")
                sun.classList.remove("hidden")
            } else {
                document.documentElement.classList.remove('dark')
                sun.classList.add("hidden")
                moon.classList.remove("hidden")
            }
        }

        function openNav() {
            if (sidebar.classList.contains('-translate-x-48')) {
                // max sidebar 
                sidebar.classList.remove("-translate-x-48")
                sidebar.classList.add("translate-x-none")
                maxSidebar.classList.remove("hidden")
                maxSidebar.classList.add("flex")
                miniSidebar.classList.remove("flex")
                miniSidebar.classList.add("hidden")
                maxToolbar.classList.add("translate-x-0")
                maxToolbar.classList.remove("translate-x-24", "scale-x- 0")
                logo.classList.remove("ml-12")
                content.classList.remove("ml-12")
                content.classList.add("ml-12", "md:ml-60 ")
            } else {
                // mini sidebar
                sidebar.classList.add("-translate-x-48")
                sidebar.classList.remove("translate-x-none")
                maxSidebar.classList.add("hidden")
                maxSidebar.classList.remove("flex")
                miniSidebar.classList.add("flex")
                miniSidebar.classList.remove("hidden")
                maxToolbar.classList.add("translate-x-24", "scale-x- 0")
                maxToolbar.classList.remove("translate-x-0")
                logo.classList.add('ml-12')
                content.classList.remove("ml-12", "md:ml-60 ")
                content.classList.add("ml-12")

            }

        }
        
    </script>

    <body>

    </body>

</html>