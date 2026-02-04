<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'surat-jalan.read',
            'surat-jalan.create',
            'surat-jalan.update',
            'surat-jalan.delete',
            'scan-tracking.read',
            'scan-tracking.create',
            'scan-tracking.update',
            'scan-tracking.delete',
            'scan-tracking.scan',
            'audit-log.read',
        ];

        foreach ($permissions as $p)
            Permission::firstOrCreate(['name' => $p]);

        Role::firstOrCreate(['name' => 'View Only'])->syncPermissions([
            'surat-jalan.read',
            'scan-tracking.read',
            'audit-log.read'
        ]);

        Role::firstOrCreate(['name' => 'Creator'])->syncPermissions([
            'surat-jalan.read',
            'surat-jalan.create',
            'surat-jalan.update',
            'scan-tracking.read',
            'scan-tracking.create',
            'scan-tracking.update',
            'audit-log.read',
        ]);

        Role::firstOrCreate(['name' => 'Admin'])->syncPermissions([
            'surat-jalan.read',
            'scan-tracking.read',
            'scan-tracking.scan',
            'audit-log.read',
        ]);

        Role::firstOrCreate(['name' => 'Super User'])->syncPermissions($permissions);
    }
}
