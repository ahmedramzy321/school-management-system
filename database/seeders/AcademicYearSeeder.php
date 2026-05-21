<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicYear;

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        AcademicYear::updateOrCreate(['name' => '2025-2026'], [
            'start_date' => '2025-09-01',
            'end_date'   => '2026-06-30',
            'is_active'  => true,
            'is_current' => true,
            'status'     => 'active',
        ]);
    }
}
