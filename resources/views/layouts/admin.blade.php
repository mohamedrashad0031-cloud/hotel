<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>RoomEase • Admin</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body { background-color: #e6f4ea; }

/* SIDEBAR */
.nav-item {
    display: block;
    padding: 0.65rem 1rem;
    border-radius: 0.75rem;
    color: #064e3b;
    font-weight: 500;
    transition: all .25s ease;
}
.nav-item:hover {
    background: #d1f7dc;
    transform: translateX(3px);
}
.nav-item.active {
    background: #86efac;
}

/* CARD */
.admin-card {
    background: white;
    border-radius: 1rem;
    padding: 1.75rem;
    box-shadow: 0 10px 30px rgba(34,197,94,.2);
}

/* TOP BAR */
header {
    background: #d1f7dc;
    border-bottom: 1px solid #a7f3d0;
}
</style>
</head>

<body class="min-h-screen flex font-sans">

<!-- SIDEBAR -->
<aside class="w-64 bg-[#f0fff4]/90 border-r border-green-200 flex flex-col">

    <div class="px-6 py-6 border-b border-green-200">
        <h1 class="text-xl font-bold text-green-700">RoomEase</h1>
        <p class="text-xs text-green-600">Admin Panel</p>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.guests') }}" class="nav-item {{ request()->routeIs('admin.guests') ? 'active' : '' }}">Guests</a>
        <a href="{{ route('admin.staffs') }}" class="nav-item {{ request()->routeIs('admin.staffs') ? 'active' : '' }}">Staff</a>
        <a href="{{ route('admin.rooms') }}" class="nav-item {{ request()->routeIs('admin.rooms') ? 'active' : '' }}">Rooms</a>
        <a href="{{ route('admin.bookings') }}" class="nav-item {{ request()->routeIs('admin.bookings') ? 'active' : '' }}">Bookings</a>
        <a href="{{ route('admin.payments') }}" class="nav-item {{ request()->routeIs('admin.payments') ? 'active' : '' }}">Payments</a>
        <a href="{{ route('admin.profile') }}" class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">Profile</a>
    </nav>

    <div class="px-4 py-4 border-t border-green-200">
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



        </form>
        <p class="mt-3 text-xs text-center text-green-700">Admin • © 2026</p>
    </div>
</aside>

<!-- MAIN -->
<div class="flex-1 flex flex-col">

<header class="px-6 py-4 flex justify-between items-center">
    <h2 class="text-sm font-semibold text-green-800">@yield('title','Admin')</h2>
    <span class="text-xs text-green-700">Administrator</span>
</header>

<main class="p-6">
    <div class="admin-card">

@if(session('success'))
<div id="successBox"
     class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3 flex justify-between items-center">
    
    <span>{{ session('success') }}</span>

    <button onclick="closeSuccess()" class="text-green-900 font-bold">
        OK
    </button>
</div>
@endif


        @yield('content')
    </div>
</main>


</main>

</div>
<script>
function closeSuccess() {
    document.getElementById('successBox').style.display = 'none';
}
</script>

</body>
</html>
