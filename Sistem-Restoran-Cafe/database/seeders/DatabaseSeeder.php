<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $admin = User::query()->firstOrNew(['email' => 'admin@resto.test']);
        $admin->fill([
            'name' => 'Admin Resto',
            'password' => Hash::make('admin12345'),
        ]);
        $admin->role = User::ROLE_ADMIN;
        $admin->email_verified_at ??= now();
        $admin->save();

        $user = User::query()->firstOrNew(['email' => 'user@resto.test']);
        $user->fill([
            'name' => 'User Resto',
            'password' => Hash::make('user12345'),
        ]);
        $user->role = User::ROLE_USER;
        $user->email_verified_at ??= now();
        $user->save();
    }
}   