@extends('layouts.app')
@section('title','Керування заняттями')
@section('content')
@include('admin.nav')
<div class="section-head">
    <h1>Усі заняття <span class="count">{{ $items->total() }}</span></h1>
    <a class="btn" href="{{ route('admin.items.create') }}"><x-icon name="plus"/>Створити заняття</a>
</div>
<div class="surface table-panel">
<table class="stacked">
    <thead><tr><th>Заняття</th><th>Категорія</th><th>Статус</th><th>Зайнято</th><th>Дії</th></tr></thead>
    <tbody>
    @forelse($items as $item)
        <tr>
            <td>
                <a class="title-link" href="{{ route('admin.items.show',$item) }}">
                    <x-cover :item="$item" class="thumb"/>
                    <span>{{ $item->title }}<small>{{ $item->starts_at->format('d.m.Y · H:i') }}</small></span>
                </a>
            </td>
            <td data-label="Категорія">{{ $item->category->name }}</td>
            <td data-label="Статус">@include('admin.status')</td>
            <td data-label="Зайнято">
                <div class="capacity">{{ $item->active_applications_count }} / {{ $item->capacity }}
                    <progress aria-label="Зайняті місця" value="{{ $item->active_applications_count }}" max="{{ $item->capacity }}"></progress>
                </div>
            </td>
            <td>
                <div class="row-tools">
                    <a class="secondary" href="{{ route('admin.items.applications',$item) }}">Заявки</a>
                    <a class="square" title="Редагувати" aria-label="Редагувати {{ $item->title }}" href="{{ route('admin.items.edit',$item) }}"><x-icon name="pencil"/></a>
                    <form method="POST" action="{{ route('admin.items.destroy',$item) }}" data-confirm="Видалити заняття? Якщо є заявки, його буде перенесено до архіву.">
                        @csrf @method('DELETE')
                        <button title="Видалити" aria-label="Видалити {{ $item->title }}" class="square danger"><x-icon name="trash-2"/></button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">Занять ще немає.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $items->links('parts.pages') }}
@endsection
