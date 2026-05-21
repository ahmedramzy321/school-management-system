<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Role, Permission};

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'super_admin' => ['display' => 'Super Admin',  'perms' => Permission::pluck('id')->all()],
            'admin'       => ['display' => 'Administrator','perms' => Permission::whereIn('name', ['create','edit','delete','view','manage_students','manage_staff','manage_subjects','manage_academic_years','access_query_console','manage_settings'])->pluck('id')->all()],
            'staff'       => ['display' => 'Staff',        'perms' => Permission::whereIn('name', ['view','create','edit'])->pluck('id')->all()],
            'teacher'     => ['display' => 'Teacher',      'perms' => Permission::whereIn('name', ['view','create','edit'])->pluck('id')->all()],
        ];

        foreach ($roles as $name => $cfg) {
            $role = Role::updateOrCreate(['name'=>$name], ['display_name'=>$cfg['display']]);
            $role->permissions()->sync($cfg['perms']);
        }
    }
}
