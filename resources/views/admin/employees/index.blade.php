@extends('admin.layouts.app')

@section('title', 'Employees Management')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-bold text-gray-800">Employees Management</h2>
        <p class="text-gray-600">Manage all employees</p>
    </div>
    <div class="flex space-x-2">
        <a href="{{ route('admin.dashboard') }}" 
           class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition duration-200">
            Dashboard
        </a>
        <a href="{{ route('admin.employees.create') }}" 
           class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-200">
            + Add Employee
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Address</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Created At</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($employees as $employee)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $employee->id }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $employee->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $employee->email }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $employee->phone ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($employee->address ?? 'N/A', 30) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $employee->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="{{ route('admin.employees.edit', $employee->id) }}" 
                           class="inline-block bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                            Edit
                        </a>
                        <form action="{{ route('admin.employees.destroy', $employee->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
                                    onclick="return confirm('Are you sure you want to delete this employee?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">No employees found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $employees->links() }}
    </div>
</div>
@endsection
