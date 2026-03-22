<style>
    /* ══════════════════════════════════════
       INSTAGRAM-STYLE NAVBAR
    ══════════════════════════════════════ */
    .ig-nav {
        position: sticky;
        top: 0;
        z-index: 1000;
        background: #fff;
        border-bottom: 1px solid #dbdbdb;
        height: 60px;
        display: flex;
        align-items: center;
    }

    .ig-nav-inner {
        max-width: 975px;
        width: 100%;
        margin: 0 auto;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    /* ── Logo ── */
    .ig-logo {
        font-family: 'Billabong', 'Dancing Script', cursive;
        font-size: 26px;
        font-weight: 400;
        color: #262626;
        text-decoration: none;
        white-space: nowrap;
        letter-spacing: -0.5px;
        flex-shrink: 0;
    }

    .ig-logo:hover { color: #262626; }

    /* ── Search bar (desktop) ── */
    .ig-search {
        flex: 1;
        max-width: 268px;
        position: relative;
    }

    .ig-search input {
        width: 100%;
        background: #efefef;
        border: none;
        border-radius: 8px;
        padding: 7px 12px 7px 36px;
        font-size: 14px;
        color: #262626;
        outline: none;
    }

    .ig-search input::placeholder { color: #8e8e8e; }

    .ig-search .ig-search-icon {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #8e8e8e;
        font-size: 13px;
        pointer-events: none;
    }

    /* ── Icon nav (desktop) ── */
    .ig-icons {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .ig-icon-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        border-radius: 8px;
        color: #262626;
        font-size: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        position: relative;
        transition: background .15s ease;
    }

    .ig-icon-btn:hover {
        background: #f0f0f0;
        color: #262626;
    }

    .ig-icon-btn.active i { font-weight: 900; }

    /* ── Avatar / dropdown ── */
    .ig-avatar-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 2px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ig-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 12px;
        border: 2px solid transparent;
        transition: border-color .2s;
    }

    .ig-avatar-btn:hover .ig-avatar,
    .ig-avatar-btn:focus .ig-avatar {
        border-color: #262626;
    }

    /* Dropdown */
    .ig-dropdown {
        position: absolute;
        top: calc(100% + 8px);
        right: 0;
        background: #fff;
        border-radius: 6px;
        box-shadow: 0 4px 24px rgba(0,0,0,.15);
        min-width: 230px;
        display: none;
        z-index: 200;
        overflow: hidden;
        border: 1px solid #dbdbdb;
    }

    .ig-avatar-wrap { position: relative; }

    .ig-avatar-wrap:hover .ig-dropdown,
    .ig-avatar-wrap:focus-within .ig-dropdown {
        display: block;
    }

    .ig-dropdown a,
    .ig-dropdown button {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 10px 16px;
        text-align: left;
        font-size: 14px;
        color: #262626;
        text-decoration: none;
        background: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
        transition: background .1s;
    }

    .ig-dropdown a:hover,
    .ig-dropdown button:hover { background: #fafafa; }

    .ig-dropdown-divider {
        height: 1px;
        background: #dbdbdb;
        margin: 0;
    }

    .ig-dropdown-logout {
        color: #ed4956 !important;
    }

    /* ── Guest buttons ── */
    .ig-btn-login {
        padding: 7px 16px;
        font-size: 14px;
        font-weight: 600;
        color: #0095f6;
        background: none;
        border: none;
        cursor: pointer;
        text-decoration: none;
        border-radius: 8px;
        transition: background .15s;
    }
    .ig-btn-login:hover { background: #e8f4fd; color: #0095f6; }

    .ig-btn-register {
        padding: 7px 16px;
        font-size: 14px;
        font-weight: 600;
        color: #fff;
        background: #0095f6;
        border: none;
        cursor: pointer;
        text-decoration: none;
        border-radius: 8px;
        transition: background .15s;
    }
    .ig-btn-register:hover { background: #1877f2; color: #fff; }

    /* ══════════════════════════════════════
       MOBILE BOTTOM TAB BAR
    ══════════════════════════════════════ */
    .ig-bottom-nav {
        display: none;
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        height: 50px;
        background: #fff;
        border-top: 1px solid #dbdbdb;
        z-index: 1000;
        align-items: center;
        justify-content: space-around;
        padding: 0 8px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    .ig-bottom-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px 12px;
        color: #262626;
        font-size: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        flex: 1;
    }

    .ig-bottom-avatar {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 11px;
    }

    /* Hamburger (mobile top bar) */
    .ig-mobile-menu-btn {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 22px;
        color: #262626;
        padding: 6px;
    }

    /* Mobile dropdown menu */
    .ig-mobile-dropdown {
        display: none;
        position: fixed;
        top: 60px;
        left: 0;
        right: 0;
        background: #fff;
        border-bottom: 1px solid #dbdbdb;
        z-index: 999;
        padding: 8px 0;
        box-shadow: 0 4px 12px rgba(0,0,0,.08);
    }

    .ig-mobile-dropdown.open { display: block; }

    .ig-mobile-dropdown a,
    .ig-mobile-dropdown button {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 12px 20px;
        font-size: 14px;
        color: #262626;
        text-decoration: none;
        background: none;
        border: none;
        cursor: pointer;
        font-family: inherit;
    }

    .ig-mobile-dropdown a:hover,
    .ig-mobile-dropdown button:hover { background: #fafafa; }

    .ig-mobile-dropdown .divider { height: 1px; background: #efefef; margin: 4px 0; }

    /* ── Responsive breakpoint ── */
    @media (max-width: 768px) {
        .ig-search { display: none; }
        .ig-icons  { display: none; }
        .ig-mobile-menu-btn { display: flex; }
        .ig-bottom-nav { display: flex; }
        body { padding-bottom: 50px; }
    }
</style>

{{-- Load Billabong font for logo --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">

{{-- ══════════════════ TOP NAVBAR ══════════════════ --}}
<nav class="ig-nav">
    <div class="ig-nav-inner">

        {{-- Logo --}}
        <a class="ig-logo" href="{{ route('welcome') }}" style="font-family:'Dancing Script',cursive;">
            📸 MyApp
        </a>

        @auth
        {{-- Search --}}
        <div class="ig-search">
            <span class="ig-search-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input type="text" placeholder="Rechercher">
        </div>

        {{-- Desktop icon nav --}}
        <div class="ig-icons">
            {{-- Home --}}
            <a class="ig-icon-btn active" href="{{ route('welcome') }}" title="Accueil">
                <i class="fa-solid fa-house"></i>
            </a>

            {{-- Publications --}}
            <a class="ig-icon-btn" href="{{ route('publications.index') }}" title="Publications">
                <i class="fa-regular fa-compass"></i>
            </a>

            {{-- Profiles --}}
            <a class="ig-icon-btn" href="{{ route('profiles.index') }}" title="Profils">
                <i class="fa-regular fa-address-book"></i>
            </a>

            @can('showHistoriquePublications', App\Models\Publication::class)
            <a class="ig-icon-btn" href="{{ route('historiquePublications') }}" title="Historique Publications">
                <i class="fa-regular fa-clock"></i>
            </a>
            @endcan

            @can('showHistoriqueProfiles', App\Models\Profile::class)
            <a class="ig-icon-btn" href="{{ route('historiqueProfiles') }}" title="Historique Profils">
                <i class="fa-regular fa-rectangle-list"></i>
            </a>
            @endcan

            {{-- User avatar + dropdown --}}
            <div class="ig-avatar-wrap">
                <button class="ig-avatar-btn" title="{{ Auth::user()->name }}">
                    <div class="ig-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </button>
                <div class="ig-dropdown">
                    <a href="{{ route('profiles.show', Auth::user()->id) }}">
                        <i class="fa-regular fa-user"></i>
                        Mon profil
                    </a>
                    <div class="ig-dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="ig-dropdown-logout">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Mobile hamburger --}}
        <button class="ig-mobile-menu-btn" onclick="toggleMobileMenu()" title="Menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        @endauth

        @guest
        <div class="d-flex align-items-center gap-2">
            <a class="ig-btn-login"    href="{{ route('showLogin') }}">Se connecter</a>
            <a class="ig-btn-register" href="{{ route('showRegister') }}">S'inscrire</a>
        </div>
        @endguest

    </div>
</nav>

@auth
{{-- ══════════════════ MOBILE DROPDOWN MENU ══════════════════ --}}
<div class="ig-mobile-dropdown" id="igMobileMenu">
    <a href="{{ route('welcome') }}">
        <i class="fa-solid fa-house"></i> Accueil
    </a>
    <a href="{{ route('publications.index') }}">
        <i class="fa-regular fa-compass"></i> Publications
    </a>
    <a href="{{ route('profiles.index') }}">
        <i class="fa-regular fa-address-book"></i> Profils
    </a>
    @can('showHistoriquePublications', App\Models\Publication::class)
    <a href="{{ route('historiquePublications') }}">
        <i class="fa-regular fa-clock"></i> Historique Publications
    </a>
    @endcan
    @can('showHistoriqueProfiles', App\Models\Profile::class)
    <a href="{{ route('historiqueProfiles') }}">
        <i class="fa-regular fa-rectangle-list"></i> Historique Profils
    </a>
    @endcan
    <div class="divider"></div>
    <a href="{{ route('profiles.show', Auth::user()->id) }}">
        <i class="fa-regular fa-user"></i> Mon profil
    </a>
    <div class="divider"></div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" style="color:#ed4956;">
            <i class="fa-solid fa-arrow-right-from-bracket"></i> Déconnexion
        </button>
    </form>
</div>

{{-- ══════════════════ MOBILE BOTTOM TAB BAR ══════════════════ --}}
<nav class="ig-bottom-nav">
    <a class="ig-bottom-btn" href="{{ route('welcome') }}" title="Accueil">
        <i class="fa-solid fa-house"></i>
    </a>
    <a class="ig-bottom-btn" href="{{ route('publications.index') }}" title="Publications">
        <i class="fa-regular fa-compass"></i>
    </a>
    <a class="ig-bottom-btn" href="{{ route('profiles.index') }}" title="Profils">
        <i class="fa-regular fa-address-book"></i>
    </a>
    <a class="ig-bottom-btn" href="{{ route('profiles.show', Auth::user()->id) }}" title="Mon profil">
        <div class="ig-bottom-avatar">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
    </a>
</nav>
@endauth

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('igMobileMenu');
        menu.classList.toggle('open');
    }
    // Close mobile menu on outside click
    document.addEventListener('click', function(e) {
        const menu = document.getElementById('igMobileMenu');
        const btn   = document.querySelector('.ig-mobile-menu-btn');
        if (menu && btn && !menu.contains(e.target) && !btn.contains(e.target)) {
            menu.classList.remove('open');
        }
    });
</script>