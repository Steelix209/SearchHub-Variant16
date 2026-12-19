@extends('layouts.app')
@section('title','Статистика')
@section('content')
@include('admin.nav')
<div class="section-head"><h1>Статистика</h1></div>
<div class="metrics">
    @foreach($stats as $label=>$value)
        <article class="surface">
            <span class="icon-frame"><x-icon :name="['calendar-days','circle-check','users-round','calendar-check-2'][$loop->index]"/></span>
            <span>{{ $label }}</span><strong>{{ $value }}</strong>
        </article>
    @endforeach
</div>
<section class="panel ranks">
    <h2>П’ять найпопулярніших занять</h2>
    <table>
        <thead><tr><th>Заняття</th><th>Активні заявки</th></tr></thead>
        <tbody>
        @forelse($top as $item)
            <tr>
                <td><a class="title-link" href="{{ route('admin.items.applications',$item) }}"><x-cover :item="$item" class="thumb"/>{{ $item->title }}</a></td>
                <td><div class="bar"><progress value="{{ $item->active_applications_count }}" max="{{ max(1,$top->first()->active_applications_count) }}" aria-label="Активні заявки"></progress>{{ $item->active_applications_count }}</div></td>
            </tr>
        @empty
            <tr><td colspan="2">Поки немає занять.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
