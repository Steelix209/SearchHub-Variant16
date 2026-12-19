@extends('layouts.app')
@section('title','Користувачі')
@section('content')
@include('admin.nav')
<div class="section-head"><h1>Облікові записи <span class="count">{{ $users->total() }}</span></h1></div>
<div class="surface table-panel">
    <table class="stacked">
        <thead><tr><th>Ім’я</th><th>Електронна пошта</th><th>Роль</th><th>Усі заявки</th></tr></thead>
        <tbody>
        @foreach($users as $user)
            <tr>
                <td><div class="title-link"><span class="avatar">{{ mb_strtoupper(mb_substr($user->name,0,1)) }}</span>{{ $user->name }}</div></td>
                <td data-label="Пошта">{{ $user->email }}</td>
                <td data-label="Роль"><span class="state {{ $user->role }}">{{ $user->role==='admin' ? 'Адміністратор' : 'Користувач' }}</span></td>
                <td data-label="Усі заявки">{{ $user->applications_count }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $users->links('parts.pages') }}
@endsection
