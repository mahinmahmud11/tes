<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\SlaSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $adminRole = Role::create([
            'name' => 'admin',
            'display_name' => 'Administrator',
            'description' => 'Full access to all features',
        ]);

        $technicianRole = Role::create([
            'name' => 'technician',
            'display_name' => 'Teknisi',
            'description' => 'Can handle and manage tickets',
        ]);

        $userRole = Role::create([
            'name' => 'user',
            'display_name' => 'User',
            'description' => 'Can create and view own tickets',
        ]);

        // Create Permissions
        $permissions = [
            ['name' => 'view_all_tickets', 'display_name' => 'View All Tickets', 'group' => 'tickets'],
            ['name' => 'create_ticket', 'display_name' => 'Create Ticket', 'group' => 'tickets'],
            ['name' => 'update_ticket', 'display_name' => 'Update Ticket', 'group' => 'tickets'],
            ['name' => 'delete_ticket', 'display_name' => 'Delete Ticket', 'group' => 'tickets'],
            ['name' => 'assign_ticket', 'display_name' => 'Assign Ticket', 'group' => 'tickets'],
            ['name' => 'view_reports', 'display_name' => 'View Reports', 'group' => 'reports'],
            ['name' => 'export_reports', 'display_name' => 'Export Reports', 'group' => 'reports'],
        ];

        foreach ($permissions as $perm) {
            Permission::create($perm);
        }

        // Assign permissions to roles
        $adminRole->permissions()->attach(Permission::all());
        $technicianRole->permissions()->attach(Permission::whereIn('name', [
            'view_all_tickets',
            'update_ticket',
            'assign_ticket',
            'view_reports',
            'export_reports',
        ])->pluck('id'));

        // Create Users
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@helpzen.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Teknisi 1',
            'email' => 'teknisi@helpzen.com',
            'password' => Hash::make('password'),
            'role_id' => $technicianRole->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'User Test',
            'email' => 'user@helpzen.com',
            'password' => Hash::make('password'),
            'role_id' => $userRole->id,
            'is_active' => true,
        ]);

        // Create Categories
        $category1 = Category::create([
            'name' => 'Hardware',
            'description' => 'Masalah terkait hardware',
            'is_active' => true,
        ]);

        $category2 = Category::create([
            'name' => 'Software',
            'description' => 'Masalah terkait software',
            'is_active' => true,
        ]);

        $category3 = Category::create([
            'name' => 'Network',
            'description' => 'Masalah terkait jaringan',
            'is_active' => true,
        ]);

        // Create Sub Categories
        SubCategory::create([
            'category_id' => $category1->id,
            'name' => 'Printer',
            'description' => 'Masalah printer',
            'is_active' => true,
        ]);

        SubCategory::create([
            'category_id' => $category1->id,
            'name' => 'Monitor',
            'description' => 'Masalah monitor',
            'is_active' => true,
        ]);

        SubCategory::create([
            'category_id' => $category2->id,
            'name' => 'Operating System',
            'description' => 'Masalah OS',
            'is_active' => true,
        ]);

        SubCategory::create([
            'category_id' => $category2->id,
            'name' => 'Application',
            'description' => 'Masalah aplikasi',
            'is_active' => true,
        ]);

        // Create SLA Settings
        SlaSetting::create([
            'name' => 'Standard',
            'response_time_hours' => 24,
            'resolution_time_hours' => 72,
            'is_active' => true,
        ]);

        SlaSetting::create([
            'name' => 'Priority',
            'response_time_hours' => 4,
            'resolution_time_hours' => 24,
            'is_active' => true,
        ]);

        SlaSetting::create([
            'name' => 'Urgent',
            'response_time_hours' => 1,
            'resolution_time_hours' => 8,
            'is_active' => true,
        ]);

        $this->call(NotificationTemplateSeeder::class);
    }
}
