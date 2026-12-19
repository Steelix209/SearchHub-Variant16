@extends('layouts.app')
@section('title','Головна')
@section('content')
<section class="journey" aria-label="Як працює пошук">
    <div class="stage">
        <div class="landscape" aria-hidden="true">
            <img class="day" alt="" fetchpriority="high" src="{{ asset('hub/day.webp') }}">
            <img class="night" alt="" src="{{ asset('hub/night.webp') }}">
            <img class="dawn" alt="" src="{{ asset('hub/dawn.webp') }}">
            <div class="haze"></div>
            <div class="optic">
                <div class="simple-glass"></div>
                <canvas></canvas>
                <div class="glint"></div>
                <svg class="network" viewBox="0 0 200 200" fill="none">
                    <g stroke="white" stroke-width=".7">
                        <path pathLength="1" d="M48 78 92 51 144 79 134 129 76 151 48 78 99 101 144 79M92 51 99 101 134 129M99 101 76 151"/>
                    </g>
                    <g fill="white">
                        <circle cx="48" cy="78" r="3.4"/><circle cx="92" cy="51" r="3"/>
                        <circle cx="144" cy="79" r="3.5"/><circle cx="134" cy="129" r="2.5"/>
                        <circle cx="76" cy="151" r="3"/><circle cx="99" cy="101" r="5"/>
                    </g>
                </svg>
                <div class="peak"><b>Говерла</b><span>2 061 м</span></div>
            </div>
        </div>
        <div class="wrap stage-inner">
            <div class="scene">
                <h1>Пошукові<br><span>системи</span></h1>
                <p>Як пошуковик за мить знаходить висоту Говерли? Простежте шлях від першого посилання до відповіді.</p>
                <div class="button-row">
                    <a class="btn" href="{{ route('items.index') }}">До занять <x-icon name="arrow-right"/></a>
                    <a class="secondary" href="{{ route('resources') }}#how"><x-icon name="book-open"/>Як працює пошук</a>
                </div>
            </div>
            <div class="scene" inert aria-hidden="true">
                <h2>Як виникає<br><span>індекс</span></h2>
                <p>Ще до вашого запиту робот переходить за посиланнями. Система аналізує знайдені сторінки й може зберегти відомості про них в індексі.</p>
                <div class="button-row">
                    <a class="secondary" href="{{ route('resources') }}#how">Етапи пошуку <x-icon name="arrow-right"/></a>
                </div>
            </div>
            <div class="scene" inert aria-hidden="true">
                <h2>Від запиту<br><span>до відповіді</span></h2>
                <p>За запитом «висота Говерли» пошуковик знаходить в індексі відповідні сторінки й упорядковує їх. У довідці про гору знаходимо відповідь — 2 061 м.</p>
                <div class="button-row">
                    <a class="btn" href="#practice" data-query="висота Говерли">Спробувати пошук <x-icon name="search"/></a>
                    <a class="secondary" href="#lessons">До занять <x-icon name="arrow-right"/></a>
                </div>
            </div>
            <div class="playbar">
                <div class="meter" aria-hidden="true"><strong>01</strong><span><i></i></span>03</div>
                <button class="down" type="button"><x-icon name="chevron-down"/><span>Гортайте вниз</span></button>
                <div class="arrows">
                    <button type="button" aria-label="Попередня сцена" data-back><x-icon name="arrow-left"/></button>
                    <button type="button" aria-label="Наступна сцена" data-forward><x-icon name="arrow-right"/></button>
                </div>
                <div class="sr-only" aria-live="polite" aria-atomic="true"></div>
            </div>
        </div>
    </div>
</section>
<section class="block-space wrap" id="lessons">
    <div class="section-head">
        <h2>Найближчі заняття</h2>
        <a class="inline-action" href="{{ route('items.index') }}">Усі заняття <x-icon name="arrow-right"/></a>
    </div>
    <div class="cards">
        @forelse($items as $item)
            @include('items.card')
        @empty
            <p class="empty">Нових дат поки немає. У каталозі можна переглянути попередні заняття.</p>
        @endforelse
    </div>
</section>
<div class="wrap">@include('parts.experiment')</div>
@endsection
