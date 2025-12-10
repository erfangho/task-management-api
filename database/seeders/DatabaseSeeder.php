<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $adminEmail = config('auth.admin.email', env('ADMIN_EMAIL'));
        $adminPassword = config('auth.admin.password', env('ADMIN_PASSWORD'));

        if ($adminEmail && $adminPassword) {
            $admin = User::firstOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => 'Administrator',
                    'password' => Hash::make($adminPassword),
                ]
            );

            if (Role::whereName('admin')->exists()) {
                $admin->assignRole('admin');
            }
        }
    }
}
