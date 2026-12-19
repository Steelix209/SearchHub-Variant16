<section class="experiment block-space" id="practice">
    <div>
        <h2>Один запит, різні результати</h2>
        <p>Введіть запит і відкрийте його у двох пошукових системах. Порівняйте перші три посилання та їхній порядок.</p>
    </div>
    <form method="GET" action="https://www.google.com/search" target="_blank" rel="noopener noreferrer">
        <label class="searchbox"><x-icon name="search"/><input type="search" name="q" aria-label="Пошуковий запит" required maxlength="250" placeholder="Наприклад, Карпати взимку"></label>
        <div class="button-row">
            <button class="secondary">Google <x-icon name="arrow-up-right"/></button>
            <button class="secondary" formaction="https://www.bing.com/search">Bing <x-icon name="arrow-up-right"/></button>
            <button class="secondary" formaction="https://duckduckgo.com/">DuckDuckGo <x-icon name="arrow-up-right"/></button>
        </div>
        <small>Запит отримає обраний сервіс. Результати відкриються в новій вкладці.</small>
    </form>
</section>
