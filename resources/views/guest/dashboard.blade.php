@extends('layouts.guest')

@section('title', 'Guest Dashboard')

@section('content')
<main class="max-w-7xl mx-auto px-4 py-8">

    <h2 class="text-2xl font-semibold text-green-700 mb-6">
        Guest Dashboard
    </h2>

    <div class="grid md:grid-cols-2 gap-6">

        <!-- My Bookings -->
        <a href="{{ route('guest.bookings') }}"
           class="group bg-[#f0fff4] border border-green-200 rounded-xl p-6
                  hover:bg-[#d1f7dc] hover:border-green-400
                  transition-all duration-300 shadow-md">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-medium text-green-700">
                    My Bookings
                </h3>
                <span class="text-green-500 group-hover:translate-x-1 transition">
                    →
                </span>
            </div>
            <p class="text-sm text-green-600">
                View your reservation details.
            </p>
        </a>

        <!-- Profile -->
        <a href="{{ route('guest.profile') }}"
           class="group bg-[#f0fff4] border border-green-200 rounded-xl p-6
                  hover:bg-[#d1f7dc] hover:border-green-400
                  transition-all duration-300 shadow-md">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-medium text-green-700">
                    Profile
                </h3>
                <span class="text-green-500 group-hover:translate-x-1 transition">
                    →
                </span>
            </div>
            <p class="text-sm text-green-600">
                Manage your personal information.
            </p>
        </a>

    </div>

</main>
@endsection
