@extends('layouts.app')
@section('title',$item->title)
@section('content')
<a class="inline-action back" href="{{ route('items.index') }}"><x-icon name="arrow-left"/>До каталогу</a>
<div class="detail">
    <article>
        <x-cover :item="$item" class="wide-cover"/>
        <div class="category">{{ $item->category->name }}</div>
        <h1>{{ $item->title }}</h1>
        <p class="whitespace-pre-line">{{ $item->description }}</p>
        <a class="inline-action" href="{{ route('resources') }}"><x-icon name="book-open"/>Матеріали про пошукові системи</a>
    </article>
    <aside class="panel booking">
        <h2>Запис на заняття</h2>
        <dl>
            <dt>Початок</dt><dd>{{ $item->starts_at->format('d.m.Y · H:i') }}</dd>
            <dt>Завершення</dt><dd>{{ $item->ends_at->format('d.m.Y · H:i') }}</dd>
            <dt>Усього місць</dt><dd>{{ $item->capacity }}</dd>
            <dt>Активні заявки</dt><dd>{{ $item->active_applications_count }}</dd>
            <dt>Вільні місця</dt><dd>{{ $item->available }}</dd>
        </dl>
        <progress aria-label="Зайняті місця" value="{{ $item->active_applications_count }}" max="{{ $item->capacity }}"></progress>
        @if($application)
            <div class="notice"><x-icon name="circle-check"/>Ви записані на заняття</div>
            <form method="POST" action="{{ route('applications.cancel',$application) }}" data-confirm="Скасувати заявку?">
                @csrf @method('DELETE')
                <button class="secondary">Скасувати заявку</button>
            </form>
        @elseif(!$item->starts_at->isFuture())
            <p class="count">Запис завершено</p>
        @elseif(!$item->available)
            <p class="count">Усі місця зайняті</p>
        @else
            @auth
                <form method="POST" action="{{ route('apply',$item) }}">@csrf
                    <button class="btn"><x-icon name="calendar-plus"/>Записатися на заняття</button>
                </form>
            @else
                <a class="btn" href="{{ route('login') }}">Увійти для запису <x-icon name="arrow-right"/></a>
            @endauth
        @endif
    </aside>
</div>
@endsection
