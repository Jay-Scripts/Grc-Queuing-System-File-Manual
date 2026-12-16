<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/GRC/assets/chalk.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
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
    </style>
</head>

<body class="bg-red-800">




    <div>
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





        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-4 py-12">
  <div class="text-center pb-12">
    <h1 class="font-bold text-3xl md:text-4xl lg:text-5xl font-heading text-white">
      Choose Department.
    </h1>
  </div>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Registrar Card -->
    <a href="ticket.php" class="w-full bg-gray-300 rounded-lg p-12 flex flex-col justify-center items-center hover:bg-gray-400 transition duration-300">
      <div class="mb-8">
        <img class="object-center object-cover rounded-full h-36 w-36" src="./assets/img/logogrc.png" alt="Registrar">
      </div>
      <div class="text-center">
        <p class="text-xl text-gray-700 font-bold mb-2">Registrar</p>
      </div>
    </a>
    <!-- Cashier Card -->
    <a href="ticket.php" class="w-full bg-gray-300 rounded-lg p-12 flex flex-col justify-center items-center hover:bg-gray-400 transition duration-300">
      <div class="mb-8">
        <img class="object-center object-cover rounded-full h-36 w-36" src="./assets/img/logogrc.png" alt="Cashier">
      </div>
      <div class="text-center">
        <p class="text-xl text-gray-700 font-bold mb-2">Cashier</p>
      </div>
    </a>
    <!-- Admission Card -->
    <a href="ticket.php" class="w-full bg-gray-300 rounded-lg p-12 flex flex-col justify-center items-center hover:bg-gray-400 transition duration-300">
      <div class="mb-8">
        <img class="object-center object-cover rounded-full h-36 w-36" src="./assets/img/logogrc.png" alt="Admission">
      </div>
      <div class="text-center">
        <p class="text-xl text-gray-700 font-bold mb-2">Admission</p>
      </div>
    </a>
  </div>
</section>


</html>
</body>