<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>StayNest | Hotel Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Custom animations */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fade-up {
            animation: fadeUp 0.9s ease forwards;
        }

        .animate-fade-in {
            animation: fadeIn 1s ease forwards;
        }

        .animate-zoom-in {
            animation: zoomIn 1s ease forwards;
        }

        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }
    </style>
</head>

<body class="bg-white text-gray-800 overflow-x-hidden">

<!-- NAVBAR -->
<nav class="border-b animate-fade-down">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center animate-fade-in">
        <h1 class="text-2xl font-semibold tracking-wide">
            StayNest
        </h1>
        <a href="/register"
           class="px-5 py-2 border border-gray-800 rounded hover:bg-gray-800 hover:text-white transition">
            Register
        </a>
    </div>
</nav>

<!-- HERO -->
<section class="max-w-7xl mx-auto px-6 py-24 grid md:grid-cols-2 gap-16 items-center">

    <!-- Text -->
    <div class="opacity-0 animate-fade-up">
        <h2 class="text-5xl font-light leading-tight mb-6">
            Simple hotel <br>
            management, <br>
            done right.
        </h2>

        <p class="text-gray-600 text-lg mb-8">
            StayNest helps hotels manage rooms, bookings, and daily operations
            with a clean and reliable system.
        </p>

        <a href="/login"
           class="inline-block px-8 py-3 bg-gray-800 text-white rounded hover:bg-gray-900 transition">
            Get Started
        </a>
    </div>

    <!-- Image -->
    <div class="opacity-0 animate-zoom-in delay-1">
        <img
            src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb"
            class="rounded-lg shadow-lg hover:scale-105 transition duration-500"
            alt="Hotel lobby">
    </div>

</section>

<!-- FEATURES -->
<section class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-12 text-center">

        <div class="opacity-0 animate-fade-up delay-1">
            <h3 class="text-xl font-medium mb-2">Room Management</h3>
            <p class="text-gray-600">
                Track availability, pricing, and room status easily.
            </p>
        </div>

        <div class="opacity-0 animate-fade-up delay-2">
            <h3 class="text-xl font-medium mb-2">Booking Control</h3>
            <p class="text-gray-600">
                Smooth check-in and check-out experience.
            </p>
        </div>

        <div class="opacity-0 animate-fade-up delay-3">
            <h3 class="text-xl font-medium mb-2">Staff Access</h3>
            <p class="text-gray-600">
                Secure role-based access for hotel staff.
            </p>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="py-6 text-center text-gray-500 animate-fade-in delay-2">
    © {{ date('Y') }} StayNest. All rights reserved.
</footer>

</body>
</html>
