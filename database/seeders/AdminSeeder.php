<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()['cache']->forget('spatie.permission.cache');

        /**
         * Create Permissions
         */
        $permissions = [
            // Admin permissions
            'admin.view',
            'admin.settings.manage',
            'admin.rsvps.view',
            'admin.rsvps.manage',
            'admin.gallery.view',
            'admin.gallery.manage',
            'admin.wishes.view',
            'admin.wishes.manage',
            'admin.gifts.view',
            'admin.gifts.manage',
            'admin.memories.view',
            'admin.memories.manage',
            'admin.checkin.scanner',
            'admin.users.manage',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web']
            );
        }

        /**
         * Create Roles
         */
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $staffScannerRole = Role::firstOrCreate(['name' => 'staff-scanner', 'guard_name' => 'web']);

        // Admin has all permissions
        $adminRole->syncPermissions(Permission::all());

        // Staff scanner only has check-in and RSVP view
        $staffScannerRole->syncPermissions([
            'admin.checkin.scanner',
            'admin.rsvps.view',
            'admin.view',
        ]);

        /**
         * Create Default Admin User
         */
        $coupleEmail = \App\Models\Setting::current()->couple_email ?? 'mannaonunkwo@gmail.com';

        $admin = User::firstOrCreate(
            ['email' => $coupleEmail],
            [
                'name' => 'Couple Admin',
                'password' => bcrypt('MannaTochixcv32*'),
                'email_verified_at' => now(),
            ]
        );

        // Assign admin role
        $admin->syncRoles(['admin']);
    }
}