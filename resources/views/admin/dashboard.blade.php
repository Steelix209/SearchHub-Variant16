@extends('layouts.app')
@section('title','Адміністрування')
@section('content')
@include('admin.nav')
<div class="section-head"><h1>Адміністративна панель</h1><a class="btn" href="{{ route('admin.items.create') }}"><x-icon name="plus"/>Створити заняття</a></div>
<div class="cards">
    @foreach([
        ['items.index','index','Керування заняттями','Змініть розклад, перевірте кількість місць або відкрийте список заявок.'],
        ['statistics','ranking','Статистика','Перегляньте кількість записів і п’ять найпопулярніших занять.'],
        ['users','compass','Користувачі','Перевірте ролі, електронні адреси та кількість заявок користувачів.']
    ] as [$path,$cover,$title,$description])
        <a class="surface guide-card" href="{{ route('admin.'.$path) }}">
            <img src="{{ asset('hub/'.$cover.'.webp') }}" alt="">
            <div><h3>{{ $title }} <x-icon name="arrow-right"/></h3><p>{{ $description }}</p></div>
        </a>
    @endforeach
</div>
@endsection
