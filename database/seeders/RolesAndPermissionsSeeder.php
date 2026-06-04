<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Department;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Cache clear
        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        // ── Departments (sirf data, permission se link nahi) ─────────────
        $departments = ['Writing', 'Editing', 'QA'];
        foreach ($departments as $dept) {
            Department::firstOrCreate(['name' => $dept]);
        }

        // ── Permissions ───────────────────────────────────────────────────
        $permissions = [
            // Order Management — Order Access
            'create_order',
            'view_order',
            'edit_order',

            // Order Management — Order Chat
            'send_order_chat_message',
            'view_order_chat',

            // Order Management — File Management
            'upload_order_files',
            'view_download_order_files',

            // Order Management — Task Management
            'create_order_task',
            'edit_order_task',

            // Order Management — Team Management
            'add_team_member_to_order',
            'view_team_members_in_order',
            'remove_team_member_from_order',

            // Order Management — General Controls
            'change_order_status',

            // User Management — User Access
            'view_users',
            'view_user_details',

            // User Management — User Creation & Editing
            'create_user',
            'edit_user',

            // User Management — User Status Control
            'activate_deactivate_user',
            'delete_user',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate([
                'name'       => $perm,
                'guard_name' => 'web',
            ]);
        }

        // ── Roles (sirf create, koi permission assign nahi) ───────────────
        // Admin = super user, middleware mein bypass hoga
        // Baaki users ko register karte waqt manually permissions deni hongi
        $roles = ['Admin', 'Manager', 'Writer', 'QA', 'Freelancer', 'Client'];
        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name'       => $role,
                'guard_name' => 'web',
            ]);
        }
    }
}