<section id="links" class="resources-area" data-nav="links">
    <div class="meta">Корисні ресурси</div>
    <h2>Відкрий власний пошук.</h2>
    <div class="resources-grid">
        <div class="live-search">
            <h3>Один запит, різні результати</h3>
            <p>Введіть власний запит, оберіть сервіс і порівняйте результати в новій вкладці.</p>
            <form action="https://www.google.com/search" method="GET" target="_blank" rel="noopener noreferrer">
                <label for="web-query">Пошуковий запит</label>
                <input id="web-query" name="q" type="search" required maxlength="250" placeholder="Наприклад, Карпати взимку">
                <div class="engine-actions">
                    <button type="submit">Google ↗</button>
                    <button type="submit" formaction="https://www.bing.com/search">Bing ↗</button>
                    <button type="submit" formaction="https://duckduckgo.com/">DuckDuckGo ↗</button>
                   
                </div>
            </form>
        </div>
        <div class="resource-list">
            <h3>Довідкові матеріали</h3>
            <a href="https://developers.google.com/search/docs/fundamentals/how-search-works" target="_blank" rel="noopener noreferrer">Як працює Google Пошук <span>↗</span></a>
            <a href="https://support.google.com/websearch/" target="_blank" rel="noopener noreferrer">Довідка Google Пошуку <span>↗</span></a>
            <a href="https://duckduckgo.com/duckduckgo-help-pages/" target="_blank" rel="noopener noreferrer">Довідка DuckDuckGo <span>↗</span></a>
            <a href="{{ route('resources') }}#how">Етапи пошуку в деталях <span>↗</span></a>
        </div>
    </div>
</section>

