<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12" style="background-color: #f3f4f6;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Message -->
            <div class="mb-8">
                <h3 style="font-size: 30px; font-weight: bold; color: #1f2937; margin-bottom: 8px;">Dashboard</h3>
                <p style="color: #6b7280;">Welcome back, {{ auth()->user()->name }}!</p>
            </div>

            <!-- Management Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
                
                <!-- Users Card -->
                <a href="{{ route('users.index') }}" style="text-decoration: none;">
                    <div style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 12px; padding: 32px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <div style="background: rgba(255,255,255,0.3); border-radius: 50%; padding: 16px;">
                                <svg style="width: 40px; height: 40px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <div style="text-align: right;">
                                <p style="color: rgba(255,255,255,0.9); font-size: 14px; margin: 0;">Total</p>
                                <p style="color: white; font-size: 36px; font-weight: bold; margin: 0;">{{ $totalUsers }}</p>
                            </div>
                        </div>
                        <h3 style="color: white; font-size: 24px; font-weight: bold; margin-bottom: 8px;">Users</h3>
                        <p style="color: rgba(255,255,255,0.8); font-size: 14px; margin-bottom: 16px;">Manage all users</p>
                        <div style="display: flex; align-items: center; color: white; font-size: 14px; font-weight: 500;">
                            <span>View All Users</span>
                            <svg style="width: 16px; height: 16px; margin-left: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- Roles Card -->
                <a href="{{ route('roles.index') }}" style="text-decoration: none;">
                    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; padding: 32px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <div style="background: rgba(255,255,255,0.3); border-radius: 50%; padding: 16px;">
                                <svg style="width: 40px; height: 40px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <div style="text-align: right;">
                                <p style="color: rgba(255,255,255,0.9); font-size: 14px; margin: 0;">Total</p>
                                <p style="color: white; font-size: 36px; font-weight: bold; margin: 0;">{{ $totalRoles }}</p>
                            </div>
                        </div>
                        <h3 style="color: white; font-size: 24px; font-weight: bold; margin-bottom: 8px;">Roles</h3>
                        <p style="color: rgba(255,255,255,0.8); font-size: 14px; margin-bottom: 16px;">Manage user roles</p>
                        <div style="display: flex; align-items: center; color: white; font-size: 14px; font-weight: 500;">
                            <span>View All Roles</span>
                            <svg style="width: 16px; height: 16px; margin-left: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- Permissions Card -->
                <a href="{{ route('permissions.index') }}" style="text-decoration: none;">
                    <div style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 12px; padding: 32px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <div style="background: rgba(255,255,255,0.3); border-radius: 50%; padding: 16px;">
                                <svg style="width: 40px; height: 40px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <div style="text-align: right;">
                                <p style="color: rgba(255,255,255,0.9); font-size: 14px; margin: 0;">Total</p>
                                <p style="color: white; font-size: 36px; font-weight: bold; margin: 0;">{{ \Spatie\Permission\Models\Permission::count() }}</p>
                            </div>
                        </div>
                        <h3 style="color: white; font-size: 24px; font-weight: bold; margin-bottom: 8px;">Permissions</h3>
                        <p style="color: rgba(255,255,255,0.8); font-size: 14px; margin-bottom: 16px;">Manage permissions</p>
                        <div style="display: flex; align-items: center; color: white; font-size: 14px; font-weight: 500;">
                            <span>View All Permissions</span>
                            <svg style="width: 16px; height: 16px; margin-left: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- Posts Card -->
                <a href="{{ route('posts.index') }}" style="text-decoration: none;">
                    <div style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); border-radius: 12px; padding: 32px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <div style="background: rgba(255,255,255,0.3); border-radius: 50%; padding: 16px;">
                                <svg style="width: 40px; height: 40px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                </svg>
                            </div>
                            <div style="text-align: right;">
                                <p style="color: rgba(255,255,255,0.9); font-size: 14px; margin: 0;">Total</p>
                                <p style="color: white; font-size: 36px; font-weight: bold; margin: 0;">{{ $totalPosts }}</p>
                            </div>
                        </div>
                        <h3 style="color: white; font-size: 24px; font-weight: bold; margin-bottom: 8px;">Posts</h3>
                        <p style="color: rgba(255,255,255,0.8); font-size: 14px; margin-bottom: 16px;">Manage all posts</p>
                        <div style="display: flex; align-items: center; color: white; font-size: 14px; font-weight: 500;">
                            <span>View All Posts</span>
                            <svg style="width: 16px; height: 16px; margin-left: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- Employees Card -->
                <a href="{{ route('employees.index') }}" style="text-decoration: none;">
                    <div style="background: linear-gradient(135deg, #ec4899 0%, #db2777 100%); border-radius: 12px; padding: 32px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <div style="background: rgba(255,255,255,0.3); border-radius: 50%; padding: 16px;">
                                <svg style="width: 40px; height: 40px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div style="text-align: right;">
                                <p style="color: rgba(255,255,255,0.9); font-size: 14px; margin: 0;">Total</p>
                                <p style="color: white; font-size: 36px; font-weight: bold; margin: 0;">{{ $totalEmployees }}</p>
                            </div>
                        </div>
                        <h3 style="color: white; font-size: 24px; font-weight: bold; margin-bottom: 8px;">Employees</h3>
                        <p style="color: rgba(255,255,255,0.8); font-size: 14px; margin-bottom: 16px;">Manage all employees</p>
                        <div style="display: flex; align-items: center; color: white; font-size: 14px; font-weight: 500;">
                            <span>View All Employees</span>
                            <svg style="width: 16px; height: 16px; margin-left: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- Products Card -->
                <a href="{{ route('products.index') }}" style="text-decoration: none;">
                    <div style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); border-radius: 12px; padding: 32px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.1)';">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <div style="background: rgba(255,255,255,0.3); border-radius: 50%; padding: 16px;">
                                <svg style="width: 40px; height: 40px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <div style="text-align: right;">
                                <p style="color: rgba(255,255,255,0.9); font-size: 14px; margin: 0;">Total</p>
                                <p style="color: white; font-size: 36px; font-weight: bold; margin: 0;">{{ $totalProducts }}</p>
                            </div>
                        </div>
                        <h3 style="color: white; font-size: 24px; font-weight: bold; margin-bottom: 8px;">Products</h3>
                        <p style="color: rgba(255,255,255,0.8); font-size: 14px; margin-bottom: 16px;">Manage all products</p>
                        <div style="display: flex; align-items: center; color: white; font-size: 14px; font-weight: 500;">
                            <span>View All Products</span>
                            <svg style="width: 16px; height: 16px; margin-left: 8px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
