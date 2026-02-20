<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>RoomEase • Guest</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body {
    background-color: #e6f4ea; /* soft pastel green background */
}

/* SIDEBAR NAV */
.nav-item {
    display: block;
    padding: 0.65rem 1rem;
    border-radius: 0.75rem;
    color: #065f46; /* dark mint for readability */
    font-weight: 500;
    transition: all 0.25s ease;
}

.nav-item:hover {
    background: #d1f7dc; /* pastel green hover */
    color: #065f46;
    transform: translateX(3px);
}

.nav-item.active {
    background: #a7f3d0; /* active pastel green */
    color: #065f46;
}

/* CARD */
.admin-card {
    background: #ffffff; /* white card */
    border-radius: 1rem;
    padding: 1.5rem;
    box-shadow: 0 8px 24px rgba(34,197,94,0.15); /* soft green shadow */
}

.admin-card h1, .admin-card h2, .admin-card h3,
.admin-card h4, .admin-card h5 {
    color: #10b981; /* mint green headings */
    font-weight: 600;
}

.admin-card p, .admin-card span, .admin-card label,
.admin-card td, .admin-card th {
    color: #065f46; /* dark mint text */
}

.admin-card input, .admin-card select, .admin-card textarea {
    background: #f0fff4; /* very light mint */
    border: 1px solid #a7f3d0;
    color: #065f46;
    border-radius: 0.5rem;
    padding: 0.5rem;
}

.admin-card a { color: #10b981; }

/* TOP BAR */
header {
    backdrop-filter: blur(12px);
    background: #d1f7dc; /* pastel green topbar */
    border-bottom: 1px solid #a7f3d0;
}

/* LOGO & FOOTER */
aside h1 { color: #16a34a; }
aside p, footer p { color: #065f46; }
button {
    background-color: #10b981;
    color: white;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
    transition: all 0.25s ease;
}
button:hover {
    background-color: #34d399;
}
</style>
</head>

<body class="min-h-screen flex font-sans">

<!-- SIDEBAR -->
<aside class="w-64 bg-[#f0fff4]/90 flex flex-col border-r border-green-200">

    <div class="px-6 py-6 border-b border-green-200">
        <h1 class="text-xl font-bold tracking-wide">RoomEase</h1>
        <p class="text-xs mt-1">Guest Panel</p>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1 text-sm">
        <a href="{{ route('guest.dashboard') }}" class="nav-item {{ request()->routeIs('guest.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('guest.bookings') }}" class="nav-item {{ request()->routeIs('guest.bookings') ? 'active' : '' }}">My Bookings</a>
        <a href="{{ route('guest.payments') }}" class="nav-item {{ request()->routeIs('guest.payments') ? 'active' : '' }}">Payments</a>
        <a href="{{ route('guest.rooms') }}" class="nav-item {{ request()->routeIs('guest.rooms') ? 'active' : '' }}">Rooms</a>
        <a href="{{ route('guest.profile') }}" class="nav-item {{ request()->routeIs('guest.profile') ? 'active' : '' }}">Profile</a>
    </nav>
<a href="{{ route('logout') }}" 
   onclick="event.preventDefault(); 
            if(confirm('Are you sure you want to logout?')) {
                document.getElementById('logout-form').submit();
            }">
    Logout
</a>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
</form>



        <p class="mt-3 text-xs text-green-700 text-center">Rashad • © 2026</p>
    </div>
</aside>

<!-- MAIN CONTENT -->
<div class="flex-1 flex flex-col">

    <header class="px-6 py-4 flex justify-between items-center">
        <h2 class="text-sm font-semibold">@yield('title', 'Guest Dashboard')</h2>
        <div class="flex items-center gap-3">
            <span class="text-xs text-green-700">Guest</span>
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-green-200 to-green-400"></div>
        </div>
    </header>

    <main class="p-6">
        <div class="admin-card">
            @yield('content')
        </div>
    </main>

</div>

</body>
</html>
