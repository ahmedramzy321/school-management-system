@extends('layouts.app')
@section('title','Dashboard')
@section('page_title','Dashboard Overview')
@section('content')
    <div class="page-head">
        <div>
            <h1>Welcome back 👋</h1>
            <p style="color: var(--text-dim); margin:0;">A real-time look at your institution.</p>
        </div>
    </div>

    <div class="grid grid-4">
        <x-stat-card label="Students" :value="$stats['students']" icon="◆" />
        <x-stat-card label="Teachers" :value="$stats['teachers']" icon="◇" />
        <x-stat-card label="Staff" :value="$stats['staff']" icon="◉" />
        <x-stat-card label="Subjects" :value="$stats['subjects']" icon="✦" />
        <x-stat-card label="Parents" :value="$stats['parents']" icon="◐" />
        <x-stat-card label="Academic Years" :value="$stats['academic_years']" icon="◈" />
        <x-stat-card label="Exams" :value="$stats['exams']" icon="✺" />
        <x-stat-card label="Active Users" :value="$stats['active_users']" icon="✱" />
    </div>

    <div class="grid grid-2" style="margin-top: 24px;">
        <div class="card">
            <h3>Attendance Overview</h3>
            <p style="color: var(--text-dim);">Overall attendance rate</p>
            <div style="height: 14px; background: rgba(255,255,255,0.05); border-radius: 999px; overflow: hidden;">
                <div style="height:100%; width: {{ $stats['attendance_rate'] }}%; background: linear-gradient(90deg, var(--success), var(--neon)); box-shadow: 0 0 20px var(--neon);"></div>
            </div>
            <div style="margin-top: 8px; color: var(--text-dim); font-size: .9rem;">{{ $stats['attendance_rate'] }}% present</div>
        </div>

        <div class="card">
            <h3>Recent Activity</h3>
            @forelse($activities as $a)
                <div style="padding: 10px 0; border-bottom: 1px solid var(--border);">
                    <div style="font-weight:600;">{{ $a->action }} · {{ $a->module }}</div>
                    <div style="color: var(--text-dim); font-size: .85rem;">{{ optional($a->user)->name ?? 'system' }} · {{ $a->created_at?->diffForHumans() }}</div>
                </div>
            @empty
                <p style="color: var(--text-dim);">No recent activity yet.</p>
            @endforelse
        </div>
    </div>
@endsection
