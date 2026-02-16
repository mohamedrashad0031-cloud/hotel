@extends('layouts.staff')

@section('title', 'My Profile')

@section('content')

<h2 class="text-2xl font-bold mb-6">My Profile</h2>

<div class="bg-white shadow rounded p-6 max-w-3xl mx-auto">

    <div class="flex flex-col md:flex-row items-center gap-6">

        <!-- Left side - Image -->
        <div class="w-full md:w-1/3 flex justify-center">
            <img
                src="{{ auth()->user()->profile_image ?? 'https://i.pravatar.cc/150?img=5' }}"
                class="w-36 h-36 rounded-full object-cover"
                alt="Staff Profile"
            >
        </div>

        <!-- Right side - Details -->
        <div class="w-full md:w-2/3">

            <p class="mb-3">
                <strong>Name :</strong> {{ auth()->user()->name }}
            </p>

            <p class="mb-3">
                <strong>Email :</strong> {{ auth()->user()->email }}
            </p>

            <p class="mb-3">
                <strong>Role :</strong> {{ auth()->user()->role }}
            </p>

        </div>

    </div>

</div>

@endsection
