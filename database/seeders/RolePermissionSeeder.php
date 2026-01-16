<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'post-view',
            'post-create',
            'post-edit',
            'post-delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles
        $viewer = Role::firstOrCreate(['name' => 'viewer']);
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $admin = Role::firstOrCreate(['name' => 'admin']);

        // Assign Permissions to Roles
        // Viewer: Only view posts
        $viewer->givePermissionTo('post-view');

        // Editor: View, create, and edit posts (no delete)
        $editor->givePermissionTo(['post-view', 'post-create', 'post-edit']);

        // Admin: All permissions
        $admin->givePermissionTo(['post-view', 'post-create', 'post-edit', 'post-delete']);

        $this->command->info('Roles and Permissions created successfully!');
        $this->command->info('Roles: viewer, editor, admin');
        $this->command->info('Permissions: post-view, post-create, post-edit, post-delete');
    }
}
