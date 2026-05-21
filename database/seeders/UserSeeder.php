<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User, Role};

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $super = User::updateOrCreate(['email' => 'admin@sms.local'], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $super->roles()->sync([Role::where('name','super_admin')->value('id')]);

        $admin = User::updateOrCreate(['email' => 'manager@sms.local'], [
            'name' => 'School Manager',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $admin->roles()->sync([Role::where('name','admin')->value('id')]);
    }
}
