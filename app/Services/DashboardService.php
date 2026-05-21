<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\{Student, Teacher, Staff, Subject, AcademicYear, Exam, Attendance, ParentModel, User, Activity, Notification};

class DashboardService
{
    public function stats(): array
    {
        return Cache::remember('dashboard.stats', 60, function () {
            $totalAttendance   = Attendance::count();
            $presentAttendance = Attendance::where('status','present')->count();

            return [
                'students'        => Student::count(),
                'teachers'        => Teacher::count(),
                'staff'           => Staff::count(),
                'subjects'        => Subject::count(),
                'parents'         => ParentModel::count(),
                'academic_years'  => AcademicYear::count(),
                'exams'           => Exam::count(),
                'active_users'    => User::where('is_active', true)->count(),
                'attendance_rate' => $totalAttendance > 0 ? round($presentAttendance / $totalAttendance * 100, 2) : 0,
            ];
        });
    }

    public function recentActivities(int $limit = 10)
    {
        return Activity::with('user')->latest()->limit($limit)->get();
    }

    public function recentNotifications(int $limit = 10)
    {
        return Notification::latest()->limit($limit)->get();
    }
}
