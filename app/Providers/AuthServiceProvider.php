<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\{Student,Teacher,Staff,Subject,AcademicYear,Classroom,Section,Exam,User,Role};
use App\Policies\{StudentPolicy,TeacherPolicy,StaffPolicy,SubjectPolicy,AcademicYearPolicy,ClassroomPolicy,SectionPolicy,ExamPolicy,UserPolicy,RolePolicy};

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Student::class       => StudentPolicy::class,
        Teacher::class       => TeacherPolicy::class,
        Staff::class         => StaffPolicy::class,
        Subject::class       => SubjectPolicy::class,
        AcademicYear::class  => AcademicYearPolicy::class,
        Classroom::class     => ClassroomPolicy::class,
        Section::class       => SectionPolicy::class,
        Exam::class          => ExamPolicy::class,
        User::class          => UserPolicy::class,
        Role::class          => RolePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(function ($user) {
            return $user->hasRole('super_admin') ? true : null;
        });
    }
}
