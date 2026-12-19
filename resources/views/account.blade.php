@extends('layouts.app')
@section('title','Особистий кабінет')
@section('content')
<div class="section-head"><h1>Особистий кабінет</h1></div>
<div class="account">
    <aside class="panel identity">
        <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</span>
        <h2>{{ auth()->user()->name }}</h2>
        <p>{{ auth()->user()->email }}</p>
        @can('admin')
            <a class="secondary" href="{{ route('admin.dashboard') }}"><x-icon name="layout-dashboard"/>Адмінпанель</a>
        @endcan
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="inline-action"><x-icon name="log-out"/>Вийти</button></form>
    </aside>
    <section>
        <div class="surface table-panel">
            <div class="table-caption"><h2>Мої заявки <span class="count">{{ $applications->total() }}</span></h2></div>
            @if($applications->isEmpty())
                <div class="empty">
                    <x-icon name="calendar-days"/><h3>Ви ще не подавали заявок.</h3>
                    <a class="btn" href="{{ route('items.index') }}">Обрати заняття <x-icon name="arrow-right"/></a>
                </div>
            @else
                <table class="stacked">
                    <thead><tr><th>Заняття</th><th>Дата заявки</th><th>Статус</th><th>Дія</th></tr></thead>
                    <tbody>
                    @foreach($applications as $application)
                        <tr>
                            <td>
                                @if($application->item->status==='published')
                                    <a class="link" href="{{ route('items.show',$application->item) }}">{{ $application->item->title }}</a>
                                @else
                                    {{ $application->item->title }}
                                @endif
                            </td>
                            <td data-label="Подано">{{ $application->created_at->format('d.m.Y H:i') }}</td>
                            <td data-label="Статус">@include('parts.state')</td>
                            <td>
                                @if($application->status==='active')
                                    <form method="POST" action="{{ route('applications.cancel',$application) }}" data-confirm="Скасувати заявку?">
                                        @csrf @method('DELETE')
                                        <button class="secondary">Скасувати</button>
                                    </form>
                                @else
                                    <span aria-hidden="true">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>
        {{ $applications->links('parts.pages') }}
    </section>
</div>
@endsection
