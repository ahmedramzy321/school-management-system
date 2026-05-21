<header class="navbar">
    <div class="title">@yield('page_title', 'Overview')</div>
    <div class="user">
        @auth
            <span style="color: var(--text-dim); font-size: .9rem;">{{ auth()->user()->email }}</span>
            <div class="avatar">{{ initials(auth()->user()->name) }}</div>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">@csrf
                <button class="btn" type="submit">Logout</button>
            </form>
        @endauth
    </div>
</header>
