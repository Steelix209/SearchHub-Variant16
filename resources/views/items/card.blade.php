<article class="lesson surface">
    <div class="cover">
        <x-cover :item="$item" loading="lazy"/>
        <time datetime="{{ $item->starts_at->toIso8601String() }}"><x-icon name="calendar-days"/>{{ $item->starts_at->locale('uk')->isoFormat('D MMM') }}</time>
    </div>
    <div class="lesson-body">
        <div class="category">{{ $item->category->name }}</div>
        <h3>{{ $item->title }}</h3>
        <p>{{ \Illuminate\Support\Str::limit($item->description,130) }}</p>
        <div class="meta">
            <span><x-icon name="clock-3"/>{{ $item->starts_at->format('d.m.Y · H:i') }}</span>
            <span><x-icon name="users-round"/>Вільно {{ $item->available }}/{{ $item->capacity }}</span>
        </div>
        <a class="inline-action" href="{{ route('items.show',$item) }}" aria-label="Детальніше про заняття {{ $item->title }}">Детальніше <x-icon name="arrow-right"/></a>
    </div>
</article>
