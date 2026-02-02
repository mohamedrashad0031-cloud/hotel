@extends('layouts.admin')

@section('title', 'Staffs List')

@section('content')

<h2 class="text-lg font-semibold mb-4">All Staffs</h2>

<table class="w-full border-collapse">
    <thead>
        <tr class="border-b">
            <th class="text-left py-2">ID</th>
            <th class="text-left py-2">Name</th>
            <th class="text-left py-2">Email</th>
            <th class="text-left py-2">Role</th>
            <th class="text-left py-2">Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse($staffs as $staff)
            <tr class="border-b hover:bg-green-50">
                <td class="py-2">{{ $staff->id }}</td>
                <td class="py-2">{{ $staff->name }}</td>
                <td class="py-2">{{ $staff->email }}</td>
                <td class="py-2 capitalize">{{ $staff->role }}</td>

                <td class="py-2 flex gap-2">

                    <!-- Edit -->
                    <a href="{{ route('admin.staffs.edit', $staff->id) }}"
                       class="bg-blue-500 text-white px-3 py-1 rounded text-sm">
                        Edit
                    </a>

                    <!-- Delete -->
                    <form action="{{ route('admin.staffs.delete', $staff->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded text-sm">
                            Delete
                        </button>
                    </form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="py-4 text-center text-red-500">
                    No staffs found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
