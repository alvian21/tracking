<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil role
        $viewOnly = Role::where('name', 'View Only')->first();
        $creator = Role::where('name', 'Creator')->first();
        $admin = Role::where('name', 'Admin')->first();
        $superUser = Role::where('name', 'Super User')->first();

        // View Only
        $userView = User::firstOrCreate(
            ['email' => 'view@demo.test'],
            [
                'name' => 'User View Only',
                'password' => Hash::make('password'),
            ]
        );
        $userView->syncRoles([$viewOnly]);

        // Creator
        $userCreator = User::firstOrCreate(
            ['email' => 'creator@demo.test'],
            [
                'name' => 'User Creator',
                'password' => Hash::make('password'),
            ]
        );
        $userCreator->syncRoles([$creator]);

        // Admin
        $userAdmin = User::firstOrCreate(
            ['email' => 'admin@demo.test'],
            [
                'name' => 'User Admin',
                'password' => Hash::make('password'),
            ]
        );
        $userAdmin->syncRoles([$admin]);

        // Super User
        $userSuper = User::firstOrCreate(
            ['email' => 'super@demo.test'],
            [
                'name' => 'Super User',
                'password' => Hash::make('password'),
            ]
        );
        $userSuper->syncRoles([$superUser]);
    }
}
