@extends('layouts.admin')

@section('title','Add Guest')

@section('content')

<h2 class="text-lg font-semibold mb-4">Add New Guest</h2>

<form action="{{ route('admin.guests.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="block mb-1">Name</label>
        <input type="text" name="name" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div class="mb-3">
        <label class="block mb-1">Email</label>
        <input type="email" name="email" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div class="mb-3">
        <label class="block mb-1">Phone</label>
        <input type="text" name="phone" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div class="mb-3">
        <label class="block mb-1">Password</label>
        <input type="password" name="password" class="w-full border px-3 py-2 rounded" required>
    </div>

    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Save Guest
    </button>

    <a href="{{ route('admin.guests') }}" class="ml-2 text-gray-600 hover:underline">
        Cancel
    </a>
</form>

@endsection
