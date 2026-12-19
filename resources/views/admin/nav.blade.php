<nav class="admin-nav" aria-label="Меню адміністратора">
    @foreach([
        ['dashboard','layout-dashboard','Огляд'],
        ['items.index','calendar-days','Керування заняттями'],
        ['statistics','chart-column','Статистика'],
        ['users','users-round','Користувачі']
    ] as [$path,$icon,$label])
        <a href="{{ route('admin.'.$path) }}" @if(request()->routeIs($path==='items.index' ? 'admin.items.*' : 'admin.'.$path)) aria-current="page" @endif>
            <x-icon :name="$icon"/>{{ $label }}
        </a>
    @endforeach
</nav>
