<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Role, AcademicYear, Classroom, Section, Subject, Student, Teacher, Staff, ParentModel, Exam, Attendance, Notification};

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::where('is_current', true)->first() ?? AcademicYear::factory()->create();

        // Classrooms + Sections
        $classrooms = Classroom::factory(6)->create(['academic_year_id' => $year->id]);
        $sections = collect();
        foreach ($classrooms as $c) {
            $sections = $sections->concat(Section::factory(2)->create(['classroom_id' => $c->id]));
        }

        // Subjects
        $subjects = Subject::factory(8)->create(['academic_year_id' => $year->id]);

        // Teachers
        $teacherRole = Role::where('name','teacher')->first();
        $teachers = Teacher::factory(10)->create();
        $teachers->each(function ($t) use ($teacherRole) {
            $t->user?->roles()->syncWithoutDetaching([$teacherRole?->id]);
        });
        $teachers->each(fn($t) => $t->subjects()->syncWithoutDetaching($subjects->random(2)->pluck('id')->all()));

        // Staff
        Staff::factory(6)->create();

        // Parents
        $parents = ParentModel::factory(15)->create();

        // Students
        $students = collect();
        foreach ($sections as $sec) {
            $students = $students->concat(Student::factory(8)->create([
                'academic_year_id' => $year->id,
                'section_id' => $sec->id,
            ]));
        }
        $students->each(function ($s) use ($subjects, $parents) {
            $s->subjects()->syncWithoutDetaching($subjects->random(4)->pluck('id')->all());
            $s->parents()->syncWithoutDetaching($parents->random(rand(1,2))->pluck('id')->all());
        });

        // Exams
        $exams = collect();
        foreach ($subjects as $subj) {
            $exams = $exams->concat(Exam::factory(2)->create(['subject_id' => $subj->id]));
        }

        // Attendance
        foreach ($students->take(40) as $s) {

            $days = rand(3, 8);

            foreach (range(1, $days) as $i) {

                Attendance::factory()->create([
                    'student_id' => $s->id,
                    'date' => now()->subDays($i),
                ]);
            }
        }

        // Notifications
        User::all()->each(fn($u) => Notification::factory(rand(1,4))->create(['user_id' => $u->id]));
    }
}