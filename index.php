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

        /* Fade-in animation for text */
        .fade-in {
            opacity: 0;
            animation: fadeIn 2s ease-in-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Bounce-in animation for carousel */
        .bounce-in {
            opacity: 0;
            animation: bounceIn 1.5s ease-out forwards;
        }

        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.5);
            }
            50% {
                opacity: 0.5;
                transform: scale(1.1);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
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


<!-- content -->
        <div
            class="w-screen h-screen overflow-hidden relative bg-red-500 before:block before:absolute before:bg-gradient-to-r from-black via-gray-800 to-black before:h-full before:w-full before:top-0 before:left-0 before:z-10 before:opacity-60">
            <div
                class="relative z-20 max-w-screen-lg mx-auto grid grid-cols-1 md:grid-cols-12 h-full items-center gap-4">
                <!-- Left Text Section -->
                <div class="col-span-1 md:col-span-6 px-4 text-center md:text-left">
                    <span class="uppercase text-red-400 text-xs font-bold mb-2 block tracking-widest">GRC</span>
                    <h1 class="text-white font-extrabold text-3xl md:text-5xl mb-8 leading-tight fade-in">
                        Global Reciprocal Colleges
                    </h1>
                    <p id="typing-text" class="text-stone-100 text-base leading-relaxed fade-in" style="animation-delay: 1s;">
                        Empowering minds for a better future.
                    </p>
                    <br>
                    <a href="get_your_ticket.php"
                        class="mt-8 text-white uppercase py-4 text-base font-medium px-10 border border-red-400 hover:bg-red-500 hover:text-white hover:border-transparent transition duration-300 fade-in"
                        style="animation-delay: 1.5s;">
                        Get your ticket
                    </a>
                </div>

                <!-- Right Image Carousel -->
                <div class="col-span-1 md:col-span-6 flex justify-center items-center px-4">
                    <div class="swiper w-full h-full rounded-2xl shadow-xl bounce-in" style="animation-delay: 2s;">
                        <!-- Swiper Wrapper -->
                        <div class="swiper-wrapper">
                            <div class="swiper-slide flex items-center justify-center">
                                <img src="./assets/img/grcpic1.jpg" alt="Image 1"
                                    class="w-full h-full object-cover rounded-2xl">
                            </div>
                            <div class="swiper-slide flex items-center justify-center">
                                <img src="./assets/img/grcpic2.jpg" alt="Image 2"
                                    class="w-full h-full object-cover rounded-2xl">
                            </div>
                            <div class="swiper-slide flex items-center justify-center">
                                <img src="./assets/img/grcpic3.jpg" alt="Image 3"
                                    class="w-full h-full object-cover rounded-2xl">
                            </div>
                        </div>
                        <!-- Navigation Arrows -->
                        <div class="swiper-button-next text-white"></div>
                        <div class="swiper-button-prev text-white"></div>
                    </div>
                </div>
            </div>
        </div>

<!-- end content -->
        <script>
            const swiper = new Swiper('.swiper', {
                effect: 'coverflow', // Cylinder-like effect
                grabCursor: true,
                centeredSlides: true,
                slidesPerView: 'auto',
                coverflowEffect: {
                    rotate: 50,
                    stretch: 0,
                    depth: 100,
                    modifier: 1,
                    slideShadows: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                autoplay: {
                    delay: 3000, // Change image every 3 seconds
                    disableOnInteraction: false, // Don't stop autoplay when interacting with the carousel
                },
                loop: true, // Restart the carousel from the beginning after the last image
            });
        </script>

        <script>
            // Array of phrases to display
            const phrases = [
                "TOUCHING HEARTS",
                "RENEWING MINDS",
                "TRANSFORMING LIVES"
            ];
            const typingTextElement = document.getElementById('typing-text');
            const typingSpeed = 100; // Typing speed in milliseconds
            const delayBetweenPhrases = 1000; // Delay before switching to the next phrase
            let phraseIndex = 0;
            let charIndex = 0;

            function typeLetter() {
                // If the current phrase is fully typed
                if (charIndex < phrases[phraseIndex].length) {
                    typingTextElement.innerHTML = phrases[phraseIndex].slice(0, charIndex + 1) + '<span class="typing-cursor"></span>';
                    charIndex++;
                    setTimeout(typeLetter, typingSpeed);
                } else {
                    // Wait before removing the text and moving to the next phrase
                    setTimeout(() => {
                        deleteLetter();
                    }, delayBetweenPhrases);
                }
            }

            function deleteLetter() {
                // If the current phrase is fully deleted
                if (charIndex > 0) {
                    typingTextElement.innerHTML = phrases[phraseIndex].slice(0, charIndex - 1) + '<span class="typing-cursor"></span>';
                    charIndex--;
                    setTimeout(deleteLetter, typingSpeed);
                } else {
                    // Move to the next phrase
                    phraseIndex = (phraseIndex + 1) % phrases.length;
                    setTimeout(typeLetter, typingSpeed);
                }
            }

            // Start the typing effect
            window.onload = typeLetter;
            
 // Hide loading logo after 2 seconds
        window.addEventListener('load', function () {
            setTimeout(function () {
                const loadingLogo = document.getElementById('loadingLogo');
                loadingLogo.style.display = 'none';
            }, 1000); // 1 seconds
        });

        // Add fade-in effect to text and bounce-in effect to carousel
        const contentSections = document.querySelectorAll('.fade-in, .bounce-in');
        contentSections.forEach((section, index) => {
            section.style.animationDelay = `${index * 0.5}s`;
        });
        </script>


<?php

include "./footer.php" ?>
</body>

</html>