@extends('layouts.app')
@section('title','Заявки на заняття')
@section('content')
@include('admin.nav')
<a href="{{ route('admin.items.index') }}" class="inline-action back"><x-icon name="arrow-left"/>До всіх занять</a>
<div class="section-head"><h1>Заявки на заняття</h1></div>
<div class="surface table-panel">
    <div class="table-caption"><x-cover :item="$item" class="thumb"/><div><h2>{{ $item->title }}</h2><p>{{ $item->starts_at->format('d.m.Y · H:i') }}</p></div></div>
    <table class="stacked">
        <thead><tr><th>Користувач</th><th>Електронна пошта</th><th>Дата заявки</th><th>Статус</th></tr></thead>
        <tbody>
        @forelse($applications as $application)
            <tr>
                <td><strong>{{ $application->user->name }}</strong></td>
                <td data-label="Пошта">{{ $application->user->email }}</td>
                <td data-label="Дата заявки">{{ $application->created_at->format('d.m.Y · H:i') }}</td>
                <td data-label="Статус">@include('parts.state')</td>
            </tr>
        @empty
            <tr><td colspan="4">Заявок на це заняття ще немає.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $applications->links('parts.pages') }}
@endsection
