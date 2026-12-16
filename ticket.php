<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/GRC/assets/chalk.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
    <link rel="icon" type="image/png" href="./assets/img/logogrc.png">
    <title>GRC</title>
    <style>
        /* Add some customization for the typing effect */
        .typing-cursor {
            display: inline-block;
            width: 2px;
            height: 1em;
            background-color: white;
            margin-left: 2px;
            animation: blink 0.7s step-end infinite;
        }

        @keyframes blink {
            50% {
                opacity: 0;
            }
        }

             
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
        <img src="./assets/img/grclogo1.jpg" alt="Loading..." class="loading-logo w-18 h-20">
    </div>
    <!-- End Loading Logo -->

    <div class="bg-red-400">
        <nav class="flex items-center justify-between bg-white px-6 py-4">
           <!-- Logo -->
           <a href="index.php">
                <div class="text-white font-bold text-lg">
                    <img src="./assets/img/grclogo1.jpg" alt="Logo" class="h-12">
                </div>
            </a>

            <!-- Login -->
            <div>
                <a href="login.php" class="text-red-500 text-sm font-medium hover:text-red-300">Login</a>
            </div>
        </nav>



        <div class=" bg-red-500">
   

        <div class="flex justify-center items-center min-h-screen bg-gray-100">
    <div class="w-full max-w-2xl border-4 border-gray-200 rounded-2xl shadow-2xl bg-white overflow-hidden">

        <!-- Header -->
        <div class="bg-gray-800 py-4 flex items-center justify-center relative text-white">
            <div class="absolute top-1/2 left-4 transform -translate-y-1/2 flex items-center space-x-2">
                <div class="bg-red-500 w-6 h-6 rounded-full"></div>
                <div class="bg-white w-6 h-6 rounded-full"></div>
            </div>
            <h1 class="text-xl font-bold">REGISTRAR'S OFFICE</h1>
            <div class="absolute top-1/2 right-4 transform -translate-y-1/2 flex items-center space-x-2">
                <div class="bg-red-500 w-6 h-6 rounded-full"></div>
                <div class="bg-white w-6 h-6 rounded-full"></div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="p-8">
            <div class="bg-gray-200 text-center rounded-xl p-8 mb-6">
                <p class="text-lg font-semibold text-gray-700">Here is your Ticket Number:</p>
                <p class="text-6xl font-bold text-gray-900">52</p>
            </div>

            <!-- Buttons -->
            <div class="flex justify-center">
                <button class="bg-red-500 text-white font-bold py-3 px-8 rounded-lg shadow-md hover:bg-red-600 transition duration-200">CLAIM YOUR TICKET</button>
            </div>
        </div>
    </div>
</div>


<script>
     // Hide loading logo after 2 seconds
     window.addEventListener('load', function () {
            setTimeout(function () {
                const loadingLogo = document.getElementById('loadingLogo');
                loadingLogo.style.display = 'none';
            }, 1000); // 1 seconds
        });
</script>

</body>
<?php

include "./footer.php" ?>
</html>