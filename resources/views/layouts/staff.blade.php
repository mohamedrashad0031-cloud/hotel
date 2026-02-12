<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>RoomEase • Staff</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
body { background:#eefdf6; }
.nav-item {
    display:block; padding:.65rem 1rem; border-radius:.75rem;
    color:#065f46; font-weight:500;
}
.nav-item:hover { background:#ccfbf1; }
.nav-item.active { background:#99f6e4; }
.card {
    background:#fff; border-radius:1rem; padding:1.5rem;
    box-shadow:0 8px 24px rgba(20,184,166,.2);
}
</style>
</head>

<body class="min-h-screen flex">

<aside class="w-64 bg-white border-r">
    <div class="p-6 border-b">
        <h1 class="text-xl font-bold">RoomEase</h1>
        <p class="text-xs">Staff Panel</p>
    </div>

    <nav class="p-4 space-y-1">
        <a href="{{ route('staff.dashboard') }}" class="nav-item {{ request()->routeIs('staff.dashboard')?'active':'' }}">Dashboard</a>
        <a href="{{ route('staff.bookings') }}" class="nav-item {{ request()->routeIs('staff.bookings')?'active':'' }}">Bookings</a>
        <a href="{{ route('staff.booking') }}" class="nav-item {{ request()->routeIs('staff.booking')?'active':'' }}">my booking</a>
        <a href="{{ route('staff.rooms') }}" class="nav-item {{ request()->routeIs('staff.rooms')?'active':'' }}">Rooms</a>
        <a href="{{ route('staff.profile') }}" class="nav-item {{ request()->routeIs('staff.profile')?'active':'' }}">Profile</a>
    </nav>

    <div class="p-4 border-t">
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>


    </div>
</aside>

<div class="flex-1">
    <header class="p-4 bg-white border-b flex justify-between">
        <h2>@yield('title','Staff')</h2>
        <span class="text-sm">Staff</span>
    </header>

    <main class="p-6">
        <div class="card">
            @yield('content')
        </div>
    </main>
</div>

</body>
</html>
