@extends('layouts.admin')

@section('title','Admin Dashboard')

@section('content')
<h1 class="text-2xl font-semibold text-green-700 mb-4">
    Welcome Admin 🌿
</h1>

<p class="text-green-700 mb-6">
    Full control over guests, staff, rooms & bookings.
</p>

<div class="grid md:grid-cols-3 gap-6">
    <div class="p-4 bg-green-50 rounded-xl">👤 Guests</div>
    <div class="p-4 bg-green-50 rounded-xl">🧑‍💼 Staff</div>
    <div class="p-4 bg-green-50 rounded-xl">🏨 Rooms</div>
</div>
@endsection
