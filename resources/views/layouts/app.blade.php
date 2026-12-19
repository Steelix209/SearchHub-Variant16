<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Пошукові системи') · SearchHub</title>
    <link rel="icon" href="{{ asset('hub/mark.svg') }}">
    <script>
        try { if (localStorage.getItem('searchhub-theme') === 'dark') document.documentElement.classList.add('dark'); } catch {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @if(request()->routeIs('classic.home')) class="front" @endif>
<a class="skip" href="#main">До вмісту</a>
<header class="mast">
    <div class="wrap head-row">
        <a class="brand" href="{{ route('home') }}"><img src="{{ asset('hub/mark.svg') }}" alt="" width="36" height="36">Search<span>Hub</span></a>
        <nav id="main-menu" class="main-menu" aria-label="Головне меню">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Головна</a>
            <a href="{{ route('resources') }}" @if(request()->routeIs('resources')) aria-current="page" @endif>Пошукові системи</a>
            <a href="{{ route('items.index') }}" @if(request()->routeIs('items.*')) aria-current="page" @endif>Заняття</a>
            <a href="{{ route('resources') }}#links">Ресурси</a>
            @guest<a class="mobile-only" href="{{ route('register') }}">Реєстрація</a>@endguest
            @can('admin')<a class="mobile-only" href="{{ route('admin.dashboard') }}">Адмінпанель</a>@endcan
        </nav>
        <div class="actions">
            <button id="theme-toggle" type="button" class="square" aria-label="Темна тема" title="Перемкнути тему">
                <x-icon name="moon" class="on-light"/><x-icon name="sun" class="on-dark"/>
            </button>
            @auth
                @can('admin')
                    <a href="{{ route('admin.dashboard') }}" class="admin-link desktop-only" @if(request()->routeIs('admin.*')) aria-current="page" @endif><x-icon name="layout-dashboard"/>Адмінпанель</a>
                @endcan
                <details class="profile">
                    <summary aria-label="Меню профілю"><span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</span><x-icon name="chevron-down"/></summary>
                    <div class="profile-list surface">
                        <strong>{{ auth()->user()->name }}</strong>
                        <a href="{{ route('account') }}"><x-icon name="user-round"/>Особистий кабінет</a>
                        @can('admin')<a href="{{ route('admin.dashboard') }}"><x-icon name="layout-dashboard"/>Адмінпанель</a>@endcan
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button><x-icon name="log-out"/>Вийти</button>
                        </form>
                    </div>
                </details>
            @else
                <a class="login-link" href="{{ route('login') }}">Увійти</a>
                <a class="btn desktop-only" href="{{ route('register') }}">Реєстрація</a>
            @endauth
            <button id="menu-toggle" class="mobile-only square" aria-controls="main-menu" aria-expanded="false" aria-label="Меню"><x-icon name="menu"/><x-icon name="x"/></button>
        </div>
    </div>
</header>
<main class="wrap" id="main">
    @if(session('success'))
        <div role="status" class="notice"><x-icon name="circle-check"/> {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" class="notice danger">
            <x-icon name="circle-alert"/><div><strong>Перевірте введені дані</strong>
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        </div>
    @endif
    @yield('content')
</main>
<footer class="footer"><div class="wrap">
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('hub/mark.svg') }}" width="26" height="26" alt="">Search<span>Hub</span></a>
    <span>Петрів О. Є. · Варіант 16 · 2026</span>
    <a class="inline-action" href="{{ route('resources') }}#links">Корисні ресурси <x-icon name="arrow-up-right"/></a>
</div></footer>
</body>
</html>
