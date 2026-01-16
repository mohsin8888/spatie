<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Employee;
use App\Models\Post;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $totalEmployees = Employee::count();
        $totalPosts = Post::count();
         $totalRoles = Role::count();
        
        return view('dashboard', compact('totalProducts','totalRoles', 'totalUsers', 'totalEmployees', 'totalPosts'));
    }
}
