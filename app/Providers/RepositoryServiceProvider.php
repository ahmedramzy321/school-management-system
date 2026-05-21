<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\{StudentRepositoryInterface,TeacherRepositoryInterface,StaffRepositoryInterface,SubjectRepositoryInterface,AcademicYearRepositoryInterface,AttendanceRepositoryInterface,ExamRepositoryInterface};
use App\Repositories\{StudentRepository,TeacherRepository,StaffRepository,SubjectRepository,AcademicYearRepository,AttendanceRepository,ExamRepository};

class RepositoryServiceProvider extends ServiceProvider
{
    public array $bindings = [
        StudentRepositoryInterface::class      => StudentRepository::class,
        TeacherRepositoryInterface::class      => TeacherRepository::class,
        StaffRepositoryInterface::class        => StaffRepository::class,
        SubjectRepositoryInterface::class      => SubjectRepository::class,
        AcademicYearRepositoryInterface::class => AcademicYearRepository::class,
        AttendanceRepositoryInterface::class   => AttendanceRepository::class,
        ExamRepositoryInterface::class         => ExamRepository::class,
    ];

    public function register(): void {}
    public function boot(): void {}
}
