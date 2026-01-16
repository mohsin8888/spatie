<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserManagementController as AdminUserManagementController;
use App\Http\Controllers\Admin\EmployeeManagementController as AdminEmployeeManagementController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Employees Module (Auth Only)
|--------------------------------------------------------------------------
*/
Route::get('/test', [EmployeeController::class, 'Test']);
Route::middleware('auth')->group(function () {

    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/employees/store', [EmployeeController::class, 'store'])->name('employees.store');
    Route::get('/employees/edit/{id}', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::post('/employees/update/{id}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::get('/employees/delete/{id}', [EmployeeController::class, 'destroy'])->name('employees.delete');

});

/*
|--------------------------------------------------------------------------
| Posts Module (Auth + Permission)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'permission:post-view'])->group(function () {
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
});

Route::middleware(['auth', 'permission:post-create'])->group(function () {
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
});

Route::middleware(['auth', 'permission:post-edit'])->group(function () {
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
});

Route::middleware(['auth', 'permission:post-delete'])->group(function () {
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});

/*
|--------------------------------------------------------------------------
| Users Module (Auth Only)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class);
});

/*
|--------------------------------------------------------------------------
| Roles Module (Auth Only)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::resource('roles', RoleController::class);
});

/*
|--------------------------------------------------------------------------
| Permissions Module (Auth Only)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::resource('permissions', PermissionController::class);
});

Route::middleware(['auth'])->group(function () {
    Route::resource('products', ProductController::class);
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
// Admin Login & Register Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AdminAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AdminAuthController::class, 'register'])->name('register.post');
});

// Admin Protected Routes
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    
    // Admin Products Management
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    
    // Admin Users Management
    Route::get('/users', [AdminUserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserManagementController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserManagementController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminUserManagementController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminUserManagementController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminUserManagementController::class, 'destroy'])->name('users.destroy');
    
    // Admin Employees Management
    Route::get('/employees', [AdminEmployeeManagementController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [AdminEmployeeManagementController::class, 'create'])->name('employees.create');
    Route::post('/employees', [AdminEmployeeManagementController::class, 'store'])->name('employees.store');
    Route::get('/employees/{id}/edit', [AdminEmployeeManagementController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{id}', [AdminEmployeeManagementController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{id}', [AdminEmployeeManagementController::class, 'destroy'])->name('employees.destroy');
});

require __DIR__.'/auth.php';
