<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $totalEmployees = Employee::count();
        
        return view('admin.dashboard', compact('totalProducts', 'totalUsers', 'totalEmployees'));
    }
}
