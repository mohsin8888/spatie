# Role-Based Permission Setup Guide

## Overview
This project uses Spatie Laravel Permission package to implement role-based access control for posts.

## Roles and Permissions

### Roles:
1. **viewer** - Can only view posts
2. **editor** - Can view, create, and edit posts (cannot delete)
3. **admin** - Can do everything (view, create, edit, delete)

### Permissions:
- `post-view` - View posts
- `post-create` - Create new posts
- `post-edit` - Edit existing posts
- `post-delete` - Delete posts

## Setup Instructions

### Step 1: Run the Seeder
Run the following command to create roles and permissions:

```bash
php artisan db:seed --class=RolePermissionSeeder
```

Or run all seeders:

```bash
php artisan db:seed
```

### Step 2: Assign Roles to Users

#### Option A: Using the Web Interface
1. Go to `/users` route
2. Create a new user or edit existing user
3. Assign the appropriate role (viewer, editor, or admin)

#### Option B: Using Tinker
```bash
php artisan tinker
```

Then run:
```php
use App\Models\User;
use Spatie\Permission\Models\Role;

// Get or create a user
$user = User::where('email', 'viewer@example.com')->first();

// Assign viewer role
$viewerRole = Role::where('name', 'viewer')->first();
$user->assignRole($viewerRole);

// Assign editor role
$editorRole = Role::where('name', 'editor')->first();
$user->assignRole($editorRole);

// Assign admin role
$adminRole = Role::where('name', 'admin')->first();
$user->assignRole($adminRole);
```

### Step 3: Test the Permissions

1. **Viewer Role:**
   - Can access `/posts` to view all posts
   - Cannot see "Create New Post" button
   - Cannot see "Edit" or "Delete" buttons on posts

2. **Editor Role:**
   - Can access `/posts` to view all posts
   - Can see "Create New Post" button
   - Can see "Edit" button but NOT "Delete" button
   - Can create and edit posts

3. **Admin Role:**
   - Can access `/posts` to view all posts
   - Can see "Create New Post" button
   - Can see both "Edit" and "Delete" buttons
   - Can perform all operations (view, create, edit, delete)

## Permission Checks in Code

### Controller Level (PostController.php)
```php
public function __construct()
{
    $this->middleware('auth');
    $this->middleware('permission:post-view')->only('index');
    $this->middleware('permission:post-create')->only(['create', 'store']);
    $this->middleware('permission:post-edit')->only(['edit', 'update']);
    $this->middleware('permission:post-delete')->only('destroy');
}
```

### View Level (Blade Templates)
```blade
@can('post-create')
    <a href="{{ route('posts.create') }}">Create Post</a>
@endcan

@can('post-edit')
    <a href="{{ route('posts.edit', $post) }}">Edit</a>
@endcan

@can('post-delete')
    <form action="{{ route('posts.destroy', $post) }}" method="POST">
        @csrf
        @method('DELETE')
        <button>Delete</button>
    </form>
@endcan
```

## Quick Test Users Setup

Create test users with different roles:

```php
php artisan tinker
```

```php
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

// Create Viewer User
$viewer = User::create([
    'name' => 'Viewer User',
    'email' => 'viewer@test.com',
    'password' => Hash::make('password'),
]);
$viewer->assignRole('viewer');

// Create Editor User
$editor = User::create([
    'name' => 'Editor User',
    'email' => 'editor@test.com',
    'password' => Hash::make('password'),
]);
$editor->assignRole('editor');

// Create Admin User
$admin = User::create([
    'name' => 'Admin User',
    'email' => 'admin@test.com',
    'password' => Hash::make('password'),
]);
$admin->assignRole('admin');
```

## Notes

- All routes are protected with `auth` middleware
- Permission checks are enforced at both controller and view levels
- Users without permissions will see a 403 Forbidden error when trying to access restricted routes
- Views automatically hide buttons/links based on user permissions using `@can` directive
