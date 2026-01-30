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
        </tr>
    </thead>

    <tbody>
        @forelse($staffs as $staff)
            <tr class="border-b hover:bg-green-50">
                <td class="py-2">{{ $staff->id }}</td>
                <td class="py-2">{{ $staff->name }}</td>
                <td class="py-2">{{ $staff->email }}</td>
                <td class="py-2 capitalize">{{ $staff->role }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="py-4 text-center text-red-500">
                    No staffs found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
