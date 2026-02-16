<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>StayNest | Smart Hotel Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>

<style>
/* Page Load Animations */
@keyframes fadeUp { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }
@keyframes fadeIn { from { opacity:0; } to { opacity:1; } }
.animate-fade-up { animation: fadeUp 0.8s ease forwards; }
.animate-fade-in { animation: fadeIn 1s ease forwards; }
.animate-fade-delay-1 { animation-delay: 0.2s; }
.animate-fade-delay-2 { animation-delay: 0.4s; }
.animate-fade-delay-3 { animation-delay: 0.6s; }
.animate-fade-delay-4 { animation-delay: 0.8s; }

/* Optional: scroll animations */
.animate-on-scroll { opacity:0; }
</style>
</head>

<body class="bg-[#e6f4ea] text-green-900">

<!-- NAVBAR -->
<nav class="bg-[#f0fff4] border-b border-green-200 animate-fade-up animate-fade-delay-1">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-green-700">StayNest</h1>
        <div class="space-x-3">
            <a href="/login" class="px-4 py-2 text-green-700 font-medium hover:underline">Login</a>
            <a href="/register" class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">Get Started</a>
            <a href="#locations" class="px-4 py-2 text-green-700 font-medium hover:underline">Locations</a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 py-28 grid md:grid-cols-2 gap-16 items-center">

        <div class="animate-fade-up animate-fade-delay-1">
            <span class="inline-block mb-4 text-sm font-semibold text-green-600 tracking-wide">
                HOTEL MANAGEMENT SYSTEM
            </span>

            <h2 class="text-4xl md:text-5xl font-semibold leading-tight mb-6 text-green-900">
                Manage your hotel <br>
                operations with confidence
            </h2>

            <p class="text-green-700 text-lg mb-8 max-w-xl">
                StayNest is a modern hotel management platform built to help
                hotels handle rooms, reservations, staff and daily operations
                with accuracy and simplicity.
            </p>

            <div class="flex gap-4">
                <a href="/login" class="px-7 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                    Access Dashboard
                </a>

                <a href="#features" class="px-7 py-3 border border-green-300 text-green-700 rounded-lg hover:bg-green-100 transition font-medium">
                    Learn more
                </a>
            </div>
        </div>

        <div class="animate-fade-in animate-fade-delay-2">
            <img
                src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?q=80&w=1600&auto=format&fit=crop"
                class="rounded-2xl shadow-xl object-cover w-full h-[380px] md:h-[460px]"
                alt="Professional hotel reception">
        </div>

    </div>
</section>

<!-- TRUST BAR -->
<section class="bg-[#f0fff4] border-t border-green-200 animate-fade-up animate-fade-delay-2">
    <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">

        <div>
            <h3 class="text-2xl font-bold text-green-800">120+</h3>
            <p class="text-sm text-green-700">Hotels onboarded</p>
        </div>

        <div>
            <h3 class="text-2xl font-bold text-green-800">24/7</h3>
            <p class="text-sm text-green-700">System availability</p>
        </div>

        <div>
            <h3 class="text-2xl font-bold text-green-800">10k+</h3>
            <p class="text-sm text-green-700">Bookings processed</p>
        </div>

        <div>
            <h3 class="text-2xl font-bold text-green-800">Secure</h3>
            <p class="text-sm text-green-700">Role-based access</p>
        </div>

    </div>
</section>

<!-- FEATURES -->
<section id="features" class="py-24 bg-[#e6f4ea]">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-14 animate-fade-up animate-fade-delay-1">
            <h2 class="text-3xl font-semibold text-green-900 mb-3">Everything your hotel needs</h2>
            <p class="text-green-700 max-w-2xl mx-auto">
                Designed for front desk, managers and staff to work together on one reliable platform.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow border border-green-100 animate-fade-up animate-fade-delay-1">
                <h3 class="text-lg font-semibold mb-2 text-green-800">Room & Availability Management</h3>
                <p class="text-green-700 text-sm">Monitor room status, availability and categories in real-time across your property.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow border border-green-100 animate-fade-up animate-fade-delay-2">
                <h3 class="text-lg font-semibold mb-2 text-green-800">Reservation & Check-in Control</h3>
                <p class="text-green-700 text-sm">Manage bookings, check-ins and check-outs smoothly without paperwork.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow border border-green-100 animate-fade-up animate-fade-delay-3">
                <h3 class="text-lg font-semibold mb-2 text-green-800">Staff & Role Management</h3>
                <p class="text-green-700 text-sm">Give controlled system access to reception, managers and staff securely.</p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow border border-green-100 animate-fade-up animate-fade-delay-4">
                <h3 class="text-lg font-semibold mb-2 text-green-800">Payments & Records</h3>
                <p class="text-green-700 text-sm">Track payments, invoices and booking history from a single dashboard.</p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow border border-green-100 animate-fade-up animate-fade-delay-1">
                <h3 class="text-lg font-semibold mb-2 text-green-800">Daily Operational Overview</h3>
                <p class="text-green-700 text-sm">View daily arrivals, departures and room readiness at a glance.</p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow border border-green-100 animate-fade-up animate-fade-delay-2">
                <h3 class="text-lg font-semibold mb-2 text-green-800">Secure & Reliable Platform</h3>
                <p class="text-green-700 text-sm">Built with modern security and role-based access controls.</p>
            </div>
        </div>

    </div>
</section>

<!-- LOCATIONS -->
<section id="locations" class="py-24 bg-[#f0fff4] border-t border-green-200">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14 animate-fade-up animate-fade-delay-1">
            <h2 class="text-3xl font-semibold text-green-900 mb-3">Our hotel locations</h2>
            <p class="text-green-700 max-w-2xl mx-auto">StayNest is trusted by hotels across multiple cities.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 animate-fade-in animate-fade-delay-2">
            <div class="bg-white p-6 rounded-2xl shadow border border-green-100">Chennai<br><span class="text-sm text-green-700">Anna Nagar, Chennai – 600040</span></div>
            <div class="bg-white p-6 rounded-2xl shadow border border-green-100">Coimbatore<br><span class="text-sm text-green-700">Gandhipuram, Coimbatore – 641012</span></div>
            <div class="bg-white p-6 rounded-2xl shadow border border-green-100">Madurai<br><span class="text-sm text-green-700">KK Nagar, Madurai – 625020</span></div>
            <div class="bg-white p-6 rounded-2xl shadow border border-green-100">Trichy<br><span class="text-sm text-green-700">Cantonment, Trichy – 620001</span></div>
            <div class="bg-white p-6 rounded-2xl shadow border border-green-100">Salem<br><span class="text-sm text-green-700">Fairlands, Salem – 636016</span></div>
            <div class="bg-white p-6 rounded-2xl shadow border border-green-100">Tirunelveli<br><span class="text-sm text-green-700">Palayamkottai – 627002</span></div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="bg-green-700 animate-fade-up animate-fade-delay-2">
    <div class="max-w-7xl mx-auto px-6 py-20 text-center text-white">
        <h2 class="text-3xl font-semibold mb-4">Ready to modernize your hotel operations?</h2>
        <p class="text-green-100 mb-8">Start managing rooms, staff and bookings from one secure system.</p>
        <a href="/register" class="inline-block px-8 py-3 bg-white text-green-700 font-semibold rounded-lg hover:bg-green-100 transition">Create your account</a>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-[#f0fff4] border-t border-green-200 animate-fade-up animate-fade-delay-3">
    <div class="max-w-7xl mx-auto px-6 py-10 text-center text-green-700 text-sm">
        © {{ date('Y') }} StayNest. All rights reserved.
    </div>
</footer>

</body>
</html>
