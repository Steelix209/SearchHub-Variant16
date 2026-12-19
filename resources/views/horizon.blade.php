<!doctype html><html lang="uk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SearchHub — Пошукові системи</title>@vite('resources/css/horizon.css')
<link rel="icon" href="{{ asset('hub/mark.svg') }}">
</head><body>
<header>
    <a class=logo href="#home"><svg viewBox="0 0 34 34" fill="none" stroke="currentColor" stroke-width="3.5"><circle cx="14" cy="14" r="11"/><path d="M22 22L31 31" stroke-linecap="round"/><path d="M14 6Q15 13 22 14Q15 15 14 22Q13 15 6 14Q13 13 14 6" fill="#9cdfff" stroke="none"/></svg>SearchHub</a>
    <nav aria-label="Головне меню">
        <a href="#home" data-section="home">Головна</a>
        <a href="#about" data-section="about">Пошукові системи</a>
        <a href="#lab" data-section="lab">Тренажер</a>
        <a href="#catalog" data-section="catalog">Вправи</a>
        <a href="#links" data-section="links">Ресурси</a>
        <a href="{{ route('items.index') }}" data-section="upcoming">Каталог</a>
    </nav>
    <div class="top-actions">
        @auth
            @can('admin')<a href="{{ route('admin.dashboard') }}">Адмінпанель</a>@endcan
            <a class="header-primary" href="{{ route('account') }}">Кабінет</a>
        @else
            <a href="{{ route('login') }}">Увійти</a>
            <a class="header-primary" href="{{ route('register') }}">Реєстрація</a>
        @endauth
    </div>
    <details class="mobile-navigation">
        <summary>Меню</summary>
        <div class="mobile-links">
            <a href="#home">Головна</a><a href="#about">Пошукові системи</a><a href="#lab">Тренажер</a><a href="#catalog">Вправи</a><a href="#links">Ресурси</a>
            <a href="{{ route('items.index') }}">Каталог занять</a>
            @auth
                <a href="{{ route('account') }}">Особистий кабінет</a>
                @can('admin')<a href="{{ route('admin.dashboard') }}">Адмінпанель</a>@endcan
            @else
                <a href="{{ route('login') }}">Увійти</a><a href="{{ route('register') }}">Реєстрація</a>
            @endauth
        </div>
    </details>
</header><main id="main">
<section id=home data-nav="home"><img class=photo alt=""><div class=overlay></div><canvas></canvas><div class="copy intro"><div class=meta>Пошукові системи · Навчальний портал</div><h1>Шукай<span><em>точніше.</em></span></h1><p id=lead></p><div class="hero-actions"><a href="#lab" class="cta">Спробувати запит <i>↘</i></a><a class="cta cta-outline" href="{{ route('items.index') }}">До каталогу <i>↗</i></a></div></div><a href="#lab" class=pointer><b></b><span id=pin></span></a>
<div class="row bottom"><div class=dots><button class=circle aria-label="Попередня тема" onclick="slide(idx-1)">←</button><button class=circle aria-label="Наступна тема" onclick="slide(idx+1)">→</button><small id=count></small><div class=track><i></i></div><small>03</small></div><div class=dots id=thumbs></div></div></section>
@include('horizon.upcoming')
@include('horizon.guide')
<section id=lab data-nav="lab"><div class=appear><div class=meta>Тренажер пошуку</div><h2>Що змінює<br>один символ?</h2><p>Порівняй два запити на тих самих сторінках. Подивись, які результати зникають і чому.</p><div class=modes></div></div>
<div class="panel appear"><small>Навчальна модель · 3 сторінки</small><div class=query><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="M15 15L22 22"/></svg><strong id=q></strong><button id=copy>Копіювати</button></div><button class=switch id=toggle></button><div id=results aria-live=polite></div><p id=why></p></div></section>
<section id=catalog data-nav="catalog"><div class=appear><div class=meta>Практичні заняття</div><div class=row><h2>Перевір себе</h2><div class=dots><button class=circle onclick="move(-1)" aria-label="Назад">←</button><button class=circle onclick="move(1)" aria-label="Далі">→</button></div></div><div class=progress aria-live=polite></div><div class=cards></div><div class=systems><small>Спробуй у пошуковику</small><a target=_blank rel=noopener href=https://google.com>Google ↗</a><a target=_blank rel=noopener href=https://bing.com>Bing ↗</a><a target=_blank rel=noopener href=https://duckduckgo.com>DuckDuckGo ↗</a></div></div></section>
@include('horizon.resources')
</main>
<footer class=row><a class=logo href="#home">SearchHub</a><span>Петрів О. Є. · С-55 · Варіант 16</span><a class="classic-link" href="{{ route('classic.home') }}">Класична версія</a><a href="#home">Нагору ↑</a></footer>
<dialog aria-labelledby=titleQ><div class=row><small id=num></small><button class=circle aria-label="Закрити" onclick="this.closest('dialog').close()">×</button></div><h3 id=titleQ></h3><p id=ask></p><div id=options></div><p id=feedback role=status></p></dialog>
<script src="{{ asset('horizon/app.js') }}" defer></script></body></html>

<!-- Photos: https://images.unsplash.com/photo-1441974231531-c6227db76b6e, https://images.unsplash.com/photo-1446776811953-b23d57bd21aa, https://images.unsplash.com/photo-1462331940025-496dfbfc7564, https://images.unsplash.com/photo-1464822759023-fed622ff2c3b, https://images.unsplash.com/photo-1469474968028-56623f02e42e, https://images.unsplash.com/photo-1470770841072-f978cf4d019e, https://images.unsplash.com/photo-1475274047050-1d0c0975c63e, https://images.unsplash.com/photo-1500530855697-b586d89ba3ee, https://images.unsplash.com/photo-1518837695005-2083093ee35b, https://images.unsplash.com/photo-1519681393784-d120267933ba -->