<header class="topbar">
    <div class="topbar-left">
        <button class="hamburger" id="hamburgerBtn">
            <img src="{{ asset('images/svg/Hamburger.svg') }}" alt="" class="hamburger-icon">
        </button>
        <span class="topbar-title">{{ $title ?? 'Dashboard' }}</span>
    </div>
    <div class="topbar-user">
        <div class="topbar-user-info">
            <div class="topbar-user-name">{{ auth()->user()?->name ?? 'Admin' }}</div>
            <div class="topbar-user-email">{{ auth()->user()?->email ?? 'admin@adminnmspoliban.ac.id' }}</div>
        </div>
        <div class="topbar-avatar">
            @if(auth()->user()?->avatar)
                <img src="{{ str_starts_with(auth()->user()->avatar, 'http') ? auth()->user()->avatar : asset('storage/' . auth()->user()->avatar) }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">
            @else
                {{ auth()->user() ? strtoupper(substr(trim(auth()->user()->name), 0, 2)) : 'AD' }}
            @endif
        </div>
    </div>
</header>