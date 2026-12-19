@extends('layouts.app')
@section('title','Каталог занять')
@section('content')
<div class="section-head"><h1>Каталог занять</h1><span class="count">Знайдено: {{ $items->total() }}</span></div>
<form method="GET" action="{{ route('items.index') }}" class="filters panel">
    <label>Пошук за назвою
        <span class="field-icon"><x-icon name="search"/><input type="search" class="field" name="q" maxlength="150" value="{{ request('q') }}" placeholder="Наприклад, Bing"></span>
    </label>
    <label>Категорія
        <select class="field" name="category">
            <option value="">Усі категорії</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string)request('category')===(string)$category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </label>
    <label>Від<input class="field" type="date" name="from" value="{{ request('from') }}"></label>
    <label>До<input class="field" type="date" name="to" value="{{ request('to') }}"></label>
    <div class="button-row">
        <button class="btn"><x-icon name="list-filter"/>Застосувати</button>
        <a class="secondary" href="{{ route('items.index') }}">Скинути</a>
    </div>
</form>
<div class="cards">
    @forelse($items as $item)
        @include('items.card')
    @empty
        <div class="empty"><x-icon name="folder-search"/><h3>Занять не знайдено</h3>
            <p>Спробуйте іншу назву або змініть діапазон дат.</p>
            <a class="inline-action" href="{{ route('items.index') }}">Скинути фільтри <x-icon name="arrow-right"/></a>
        </div>
    @endforelse
</div>
{{ $items->links('parts.pages') }}
@endsection
