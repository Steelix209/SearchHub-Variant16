@props(['item'])
@php
    // Власна обкладинка адміністратора має пріоритет перед тематичними.
    $cover = match ($item->title) {
        'Google: основи вебпошуку' => 'google',
        'Bing: пошук інформації' => 'bing',
        'DuckDuckGo і приватність' => 'duck',
        'Сканування вебсторінок' => 'crawl',
        'Індексація вебресурсів' => 'index',
        'Ранжування результатів' => 'ranking',
        'Оператори пошуку Google' => 'operators',
        'Перевірка достовірності джерел' => 'compass',
        'Безпечний пошук в Інтернеті' => 'privacy',
        'Пошук зображень' => 'image',
        'Google Scholar: науковий пошук' => 'scholar',
        'Порівняння пошукових систем' => 'compare',
        'Пошук документів і PDF' => 'pdf',
        'Основи SEO та індексації' => 'seo',
        'Історія розвитку вебпошуку' => 'history',
        default => 'seo',
    };
@endphp
<img {{ $attributes }} src="{{ $item->image_path ? asset('storage/'.$item->image_path) : asset('hub/'.$cover.'.webp') }}" alt="">
