<header class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn-icon sidebar-toggle" onclick="toggleSidebar()"><i class="bi bi-list"></i></button>
        <span class="page-title">@yield('title', 'Storehouse')</span>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="text-secondary d-none d-md-inline" style="font-size:.8rem;">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->format('d M Y') }}
        </span>
        <a href="{{ route('profile.edit') }}" class="btn-icon text-decoration-none" title="Perfil" style="overflow: hidden; padding: 0;">
            @if(Auth::user()->photo)
                <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Foto" style="width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">
            @else
                <i class="bi bi-person"></i>
            @endif
        </a>
    </div>
</header>
