<section id="upcoming" class="upcoming" data-nav="upcoming">
    <div class="row section-title">
        <div><div class="meta">Актуальні заняття</div><h2>Від теорії до практики.</h2></div>
        <a class="outline-link" href="{{ route('items.index') }}">Усі заняття ↗</a>
    </div>
    <div class="upcoming-grid">
        @forelse($items as $item)
            <article class="upcoming-card">
                <x-cover :item="$item" class="upcoming-cover" loading="lazy"/>
                <div class="upcoming-body">
                    <small>{{ $item->category->name }}</small>
                    <h3>{{ $item->title }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($item->description,130) }}</p>
                    <div class="lesson-meta">
                        <time datetime="{{ $item->starts_at->toIso8601String() }}">{{ $item->starts_at->format('d.m.Y · H:i') }}</time>
                        <span>Вільно {{ $item->available }}/{{ $item->capacity }}</span>
                    </div>
                    <a class="outline-link" href="{{ route('items.show',$item) }}">Детальніше ↗</a>
                </div>
            </article>
        @empty
            <p>Нових дат поки немає. Переглянути всі опубліковані заняття можна в каталозі.</p>
        @endforelse
    </div>
</section>
