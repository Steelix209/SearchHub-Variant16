@extends('layouts.app')
@section('title',$item->exists?'Редагування':'Створення')
@section('content')
@include('admin.nav')
<div class="section-head"><h1>{{ $item->exists ? 'Редагування заняття' : 'Нове заняття' }}</h1></div>
<form method="POST" enctype="multipart/form-data" class="editor"
      action="{{ $item->exists ? route('admin.items.update',$item) : route('admin.items.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <div class="panel form-stack">
        <label>Назва<input class="field" name="title" required minlength="5" maxlength="150" value="{{ old('title',$item->title) }}"></label>
        <label>Категорія
            <select class="field" name="category_id" required>
                <option value="">Оберіть категорію</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string)old('category_id',$item->category_id)===(string)$category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Опис <small>від 20 до 5000 символів</small><textarea class="field" name="description" rows="5" required minlength="20" maxlength="5000">{{ old('description',$item->description) }}</textarea></label>
        <div class="grid gap-4 sm:grid-cols-2">
            <label>Початок<input class="field" type="datetime-local" name="starts_at" required value="{{ old('starts_at',$item->starts_at?->format('Y-m-d\TH:i')) }}"></label>
            <label>Завершення<input class="field" type="datetime-local" name="ends_at" required value="{{ old('ends_at',$item->ends_at?->format('Y-m-d\TH:i')) }}"></label>
        </div>
    </div>
    <aside class="panel form-stack">
        <label>Місткість<input class="field" type="number" name="capacity" min="1" max="10000" required value="{{ old('capacity',$item->capacity) }}"></label>
        <label>Статус
            <select class="field" name="status">
                @foreach(['draft'=>'Чернетка','published'=>'Опубліковано','archived'=>'Архів'] as $key=>$label)
                    <option value="{{ $key }}" @selected(old('status',$item->status)===$key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Обкладинка <small>JPEG, PNG або WebP до 2 МБ</small>
            <input class="field" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
        </label>
        <x-cover :item="$item" id="preview" class="rounded-xl w-full"/>
        <div class="button-row"><button class="btn"><x-icon name="check"/>Зберегти</button><a class="secondary" href="{{ route('admin.items.index') }}">Назад</a></div>
    </aside>
</form>
@endsection
