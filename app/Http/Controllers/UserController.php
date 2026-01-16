<?php namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\User;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public $user;

    // public function __construct(User $uservar)
    // {
    //    $this->user = $uservar;
    // }

    public function index()
    {
       
        
        $users = User::with('roles')->latest()->get();
      
        return view('role-permission.user.index', compact('users',));
    }

    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();
       
        return view('role-permission.user.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'email_name' => 'required|email|max:255|unique:users,email',
            'user_password' => 'required|string|min:6|max:25',
            'roles' => 'required|array|min:1',
        ]);
        
        $user =User::create([
            'name' => $request->user_name,
            'email' => $request->email_name,
            'password' => Hash::make($request->user_password),
        ]);

        
        $user->syncRoles($request->roles);

        return redirect()->route('users.index')->with('status', 'User created successfully with role');
    }
     
    public function edit(User $user)
    {  
       $user->load('roles');
        $roles = Role::pluck('name', 'name')->all(); 
        $userroles = $user->roles->pluck('name')->toArray(); 
        return view('role-permission.user.edit', [
            'user' => $user,
            'roles' => $roles,
            'userroles' => $userroles,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'user_name' => 'required|string|max:255',
            'user_password' => 'nullable|string|min:6|max:25',
            'roles' => 'required|array|min:1',
            'roles.*' => 'required|string|exists:roles,name',
        ]);
       
        $data = [
            'name' => $request->user_name,
        ];

        // Update password only if a new one is provided
        if (!empty($request->user_password)) {
            $data['password'] = Hash::make($request->user_password);
        }

        $user->update($data);

        // Filter out empty values and sync roles
        $roles = array_filter($request->roles, function($role) {
            return !empty($role);
        });
        
        if (!empty($roles)) {
            $user->syncRoles($roles);
        }

        return redirect()->route('users.index')->with('status', 'User updated successfully with role');
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index')->with('status', 'User deleted successfully');
    }
}