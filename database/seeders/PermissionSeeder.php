<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['create','Create','crud'],['edit','Edit','crud'],['delete','Delete','crud'],['view','View','crud'],
            ['manage_students','Manage Students','students'],
            ['manage_staff','Manage Staff','staff'],
            ['manage_subjects','Manage Subjects','subjects'],
            ['manage_academic_years','Manage Academic Years','academic_years'],
            ['access_query_console','Access Query Console','console'],
            ['manage_roles','Manage Roles','admin'],
            ['manage_settings','Manage Settings','admin'],
        ];
        foreach ($items as [$name,$display,$module]) {
            Permission::updateOrCreate(['name'=>$name], [
                'display_name'=>$display, 'module'=>$module,
            ]);
        }
    }
}
