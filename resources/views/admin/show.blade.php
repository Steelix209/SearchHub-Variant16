@extends('layouts.app')
@section('title',$item->title)
@section('content')
@include('admin.nav')
<div class="detail">
    <article>
        <x-cover :item="$item" class="wide-cover"/>
        <div class="category">{{ $item->category->name }}</div>
        <h1>{{ $item->title }}</h1>
        <p class="whitespace-pre-line">{{ $item->description }}</p>
    </article>
    <aside class="panel booking">
        @include('admin.status')
        <dl>
            <dt>Початок</dt><dd>{{ $item->starts_at->format('d.m.Y · H:i') }}</dd>
            <dt>Завершення</dt><dd>{{ $item->ends_at->format('d.m.Y · H:i') }}</dd>
            <dt>Активні заявки</dt><dd>{{ $item->active_applications_count }}</dd>
            <dt>Вільні місця</dt><dd>{{ $item->available }} / {{ $item->capacity }}</dd>
        </dl>
        <a class="btn" href="{{ route('admin.items.edit',$item) }}"><x-icon name="pencil"/>Редагувати</a>
        <a class="secondary mt-3" href="{{ route('admin.items.applications',$item) }}"><x-icon name="users-round"/>Заявки</a>
    </aside>
</div>
@endsection
