@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Dashboard</h2>
    <p class="text-gray-600">Welcome back, {{ auth()->guard('admin')->user()->name }}!</p>
</div>

<!-- Management Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <!-- Products Card -->
    <a href="{{ route('admin.products.index') }}" class="block">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-8 hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-white bg-opacity-30 rounded-full p-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-white text-opacity-90 text-sm font-medium">Total</p>
                    <p class="text-white text-4xl font-bold">{{ $totalProducts }}</p>
                </div>
            </div>
            <h3 class="text-white text-2xl font-bold mb-2">Products</h3>
            <p class="text-white text-opacity-80 text-sm mb-4">Manage all products</p>
            <div class="flex items-center text-white text-sm font-medium">
                <span>View All Products</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </div>
    </a>

    <!-- Users Card -->
    <a href="{{ route('admin.users.index') }}" class="block">
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-8 hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-white bg-opacity-30 rounded-full p-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-white text-opacity-90 text-sm font-medium">Total</p>
                    <p class="text-white text-4xl font-bold">{{ $totalUsers }}</p>
                </div>
            </div>
            <h3 class="text-white text-2xl font-bold mb-2">Users</h3>
            <p class="text-white text-opacity-80 text-sm mb-4">Manage all users</p>
            <div class="flex items-center text-white text-sm font-medium">
                <span>View All Users</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </div>
    </a>

    <!-- Employees Card -->
    <a href="{{ route('admin.employees.index') }}" class="block">
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-8 hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-white bg-opacity-30 rounded-full p-4">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-white text-opacity-90 text-sm font-medium">Total</p>
                    <p class="text-white text-4xl font-bold">{{ $totalEmployees }}</p>
                </div>
            </div>
            <h3 class="text-white text-2xl font-bold mb-2">Employees</h3>
            <p class="text-white text-opacity-80 text-sm mb-4">Manage all employees</p>
            <div class="flex items-center text-white text-sm font-medium">
                <span>View All Employees</span>
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </div>
    </a>

</div>
@endsection
