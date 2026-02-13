<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $exists = DB::table('roles')->where('name', 'supervisor')->exists();
        if (!$exists) {
            $roleId = DB::table('roles')->insertGetId([
                'name' => 'supervisor',
                'display_name' => 'Supervisor',
                'description' => 'Can assign technicians and monitoring like admin; cannot manage users, categories, notification templates, or logo.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $permissionIds = DB::table('permissions')
                ->whereIn('name', ['view_all_tickets', 'update_ticket', 'assign_ticket', 'view_reports', 'export_reports'])
                ->pluck('id');
            foreach ($permissionIds as $permId) {
                DB::table('role_permission')->insert(['role_id' => $roleId, 'permission_id' => $permId]);
            }
        }
    }

    public function down(): void
    {
        $roleId = DB::table('roles')->where('name', 'supervisor')->value('id');
        if ($roleId) {
            DB::table('role_permission')->where('role_id', $roleId)->delete();
            DB::table('roles')->where('id', $roleId)->delete();
        }
    }
};
