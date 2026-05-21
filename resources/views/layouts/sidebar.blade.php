<aside class="sidebar">
    <div class="brand">⬡ SMS Console</div>
    <nav>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">◆ Dashboard</a>
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">◇ Students</a>
        <a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.*') ? 'active' : '' }}">◇ Teachers</a>
        <a href="{{ route('staff.index') }}" class="{{ request()->routeIs('staff.*') ? 'active' : '' }}">◇ Staff</a>
        <a href="{{ route('parents.index') }}" class="{{ request()->routeIs('parents.*') ? 'active' : '' }}">◇ Parents</a>
        <a href="{{ route('subjects.index') }}" class="{{ request()->routeIs('subjects.*') ? 'active' : '' }}">◇ Subjects</a>
        <a href="{{ route('academic-years.index') }}" class="{{ request()->routeIs('academic-years.*') ? 'active' : '' }}">◇ Academic Years</a>
        <a href="{{ route('classrooms.index') }}" class="{{ request()->routeIs('classrooms.*') ? 'active' : '' }}">◇ Classrooms</a>
        <a href="{{ route('sections.index') }}" class="{{ request()->routeIs('sections.*') ? 'active' : '' }}">◇ Sections</a>
        <a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">◇ Attendance</a>
        <a href="{{ route('exams.index') }}" class="{{ request()->routeIs('exams.*') ? 'active' : '' }}">◇ Exams</a>
        <a href="{{ route('exam-results.index') }}" class="{{ request()->routeIs('exam-results.*') ? 'active' : '' }}">◇ Exam Results</a>
        <a href="{{ route('notifications.index') }}" class="{{ request()->routeIs('notifications.*') ? 'active' : '' }}">◇ Notifications</a>
        @auth
            @if(auth()->user()->hasPermission('access_query_console'))
                <a href="{{ route('query-console.index') }}" class="{{ request()->routeIs('query-console.*') ? 'active' : '' }}">⌘ Query Console</a>
            @endif
            @if(auth()->user()->hasPermission('manage_roles'))
                <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">◇ Users</a>
                <a href="{{ route('roles.index') }}" class="{{ request()->routeIs('roles.*') ? 'active' : '' }}">◇ Roles</a>
            @endif
            @if(auth()->user()->hasPermission('manage_settings'))
                <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">◇ Settings</a>
            @endif
        @endauth
        <a href="{{ route('activities.index') }}" class="{{ request()->routeIs('activities.*') ? 'active' : '' }}">◇ Activity Logs</a>
        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">◇ Profile</a>
    </nav>
</aside>
