@extends('layouts.app')
@section('title','Не знайдено')
@section('content')
<section class="panel empty">
    <img class="mx-auto max-w-sm w-full rounded-xl mb-6" src="{{ asset('hub/compass.webp') }}" alt="">
    <h1>404</h1><p>Сторінку або заняття не знайдено.</p>
    <a class="btn" href="{{ route('items.index') }}">До каталогу <x-icon name="arrow-right"/></a>
</section>
@endsection
