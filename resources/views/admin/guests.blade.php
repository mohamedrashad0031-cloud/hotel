@extends('layouts.admin')

@section('title', 'Guests List')

@section('content')

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-4">
    <h2 class="text-lg font-semibold">All Guests</h2>

    <a href="{{ route('admin.guests.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded text-sm hover:bg-green-700 flex items-center gap-2">
        <!-- Plus icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
             stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Add Guest
    </a>
</div>

<table class="w-full border-collapse shadow-sm">
    <thead>
        <tr class="bg-gray-100 border-b">
            <th class="text-left py-2 px-3">ID</th>
            <th class="text-left py-2 px-3">Name</th>
            <th class="text-left py-2 px-3">Email</th>
            <th class="text-left py-2 px-3">Role</th>
            <th class="text-left py-2 px-3">Action</th>
        </tr>
    </thead>
        
    <tbody>
        @forelse($guests as $guest)
            <tr class="border-b hover:bg-green-50 transition-colors">
                <td class="py-2 px-3">{{ $guest->id }}</td>
                <td class="py-2 px-3">{{ $guest->name }}</td>
                <td class="py-2 px-3">{{ $guest->email }}</td>
                <td class="py-2 px-3 capitalize">{{ $guest->role }}</td>
                <td class="py-2 px-3 flex gap-2">

                    <!-- Edit Button -->
                    <a href="{{ route('admin.guests.edit', $guest->id) }}"
                       class="flex items-center gap-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15.232 5.232l3.536 3.536M9 11l6-6 3 3-6 6H9v-3z"/>
                        </svg>
                        <span class="sr-only">Edit Guest</span>
                        Edit
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('admin.guests.delete', $guest->id) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this guest?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="flex items-center gap-1 bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span class="sr-only">Delete Guest</span>
                            Delete
                        </button>
                    </form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="py-4 text-center text-red-500">
                    No guests found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
