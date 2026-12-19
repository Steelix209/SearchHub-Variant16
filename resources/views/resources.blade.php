@extends('layouts.app')
@section('title','Пошукові системи')
@section('content')
<section id="purpose" class="guide-head">
    <div><h1>Пошукові системи</h1>
        <p>Пошукова система допомагає знайти сторінку, зображення або документ за кількома словами. Щоб дізнатися висоту Говерли, достатньо ввести «висота Говерли». Адресу сторінки з відповіддю знати не потрібно.</p>
        <div class="button-row"><a href="#practice" class="btn">Порівняти результати <x-icon name="arrow-right"/></a><a href="#how" class="secondary">Як працює пошук</a></div>
    </div>
    <img src="{{ asset('hub/compass.webp') }}" alt="">
</section>
<section class="block-space" id="popular">
    <div class="section-head"><h2>Популярні пошукові системи</h2></div>
    <div class="cards">
        @foreach([
            ['Google','google','https://www.google.com/', 'Щоб знайти матеріал на конкретному сайті, додайте до теми запиту обмеження за доменом.', 'Карпати site:gov.ua'],
            ['Bing','bing','https://www.bing.com/', 'Шукаєте фото для презентації? Уточніть місце й пору року та перейдіть до зображень. Перевірте умови використання оригіналу.', 'озеро Синевир восени'],
            ['DuckDuckGo','duck','https://duckduckgo.com/', 'Цей сервіс орієнтований на приватність. Для порівняння з іншими системами введіть той самий запит і звірте джерела.', 'маршрути на Говерлу']
        ] as [$name,$image,$url,$description,$example])
            <article class="surface guide-card">
                <img src="{{ asset('hub/'.$image.'.webp') }}" alt="">
                <div>
                    <h3><a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $name }} <x-icon name="arrow-up-right"/></a></h3>
                    <p>{{ $description }}</p>
                    <a href="#practice" class="query-example" data-query="{{ $example }}"><x-icon name="search"/> {{ $example }}</a>
                </div>
            </article>
        @endforeach
    </div>
</section>
<section id="how" class="block-space how">
    <div>
        <h2>Як працює пошук</h2>
        <p>Що відбувається до і після того, як ви вводите «висота Говерли»?</p>
        <a href="{{ route('items.index') }}" class="inline-action">Перейти до занять <x-icon name="arrow-right"/></a>
    </div>
    <div class="steps">
        @foreach([
            ['globe','Сканування','Пошуковий робот іде за посиланням із туристичного довідника й завантажує сторінку про Говерлу. Це відбувається ще до вашого запиту.'],
            ['layers-3','Індексація','Система аналізує заголовок, текст і зображення. Відомості про сторінку можуть потрапити до індексу, у якому можна швидко знайти матеріали про гору.'],
            ['search','Оброблення запиту','За словами «висота Говерли» система визначає, що потрібне числове значення, і шукає відповідні документи в індексі.'],
            ['chart-no-axes-column','Ранжування','Серед знайдених сторінок система впорядковує результати за відповідністю запиту та іншими ознаками. Довідка про вершину може опинитися вище за опис маршруту.']
        ] as [$icon,$title,$description])
            <details class="surface" @if($loop->first) open @endif>
                <summary><x-icon :name="$icon"/>{{ $title }}<x-icon name="chevron-down"/></summary>
                <p>{{ $description }}</p>
            </details>
        @endforeach
    </div>
</section>
@include('parts.experiment')
<section id="links" class="block-space">
    <div class="section-head"><h2>Корисні ресурси</h2></div>
    <div class="cards">
        <a class="panel jump-card" href="https://developers.google.com/search/docs/fundamentals/how-search-works" target="_blank" rel="noopener noreferrer"><x-icon name="globe"/>Як працює Google Пошук<x-icon name="arrow-up-right"/></a>
        <a class="panel jump-card" href="https://support.google.com/websearch/" target="_blank" rel="noopener noreferrer"><x-icon name="book-open"/>Довідка Google Пошуку<x-icon name="arrow-up-right"/></a>
        <a class="panel jump-card" href="https://duckduckgo.com/duckduckgo-help-pages/" target="_blank" rel="noopener noreferrer"><x-icon name="shield-check"/>Довідка DuckDuckGo<x-icon name="arrow-up-right"/></a>
    </div>
</section>
@endsection
