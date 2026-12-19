# SearchHub — пошукові системи
Курсова робота, варіант 16. Навчальний портал і запис на заняття. Пакет вихідного коду для Laravel 12, PHP 8.2+, MySQL/MariaDB, Blade, Tailwind 4, Vite. Це не готовий vendor-каталог: залежності встановлюються Composer і npm.

## 1. Підготовка
Перевірити `php -v`, `composer -V`, `node -v`, `npm -v`, `php -m`. PHP потрібні стандартні розширення Laravel, зокрема pdo_mysql, mbstring, openssl, dom, xml, fileinfo, curl; gd потрібен для тесту зображень. Запустити MySQL/MariaDB (наприклад, у локальному середовищі XAMPP). Створити окрему порожню базу `searchhub` і користувача БД з правами на неї. Для тестів окрему порожню базу `searchhub_test`.

## 2. Встановлення
Розпакувати ZIP. Відкрити папку SearchHub у VS Code, у терміналі PowerShell виконати `powershell -ExecutionPolicy Bypass -File .\install.ps1`. Linux: `bash install.sh`. Скрипт створює сусідню папку `searchhub-app` та копіює вихідний код. Якщо скрипт недоступний, виконати `composer create-project laravel/laravel searchhub-app "12.*"` і скопіювати в новий проєкт вміст папок app, routes, resources, database, tests, public та package.json, vite.config.js. Не копіювати поверх старого навчального проєкту.

## 3. Налаштування та запуск
У новій папці `searchhub-app` відкрити `.env`, встановити (пароль та користувач — власні):
```dotenv
APP_NAME=SearchHub
APP_LOCALE=uk
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=searchhub
DB_USERNAME=your_user
DB_PASSWORD=your_password
```
Для локального часу у `config/app.php` встановити `'timezone' => 'Europe/Kyiv'`. Далі у терміналі проєкту:
```sh
php artisan key:generate
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```
Відкрити http://127.0.0.1:8000. Для розроблення можна запускати `npm run dev` в окремому терміналі замість збирання. Облікові записи лише для локальної демонстрації: admin@searchhub.test / DemoAdmin2026!; user1@searchhub.test і user2@searchhub.test (також user3–user5) / DemoUser2026!. Не використовувати ці паролі у публічному середовищі.

## 4. Перевірка
Сідер містить 15 занять, 12 опублікованих, 3 категорії, 5 звичайних користувачів і 1 адміністратора, 10 активних та 2 скасовані заявки, одне повністю зайняте заняття. Дати відносні до запуску сідера. Виконувати початкове наповнення на порожній БД.

Для тестів скопіювати `.env` у `.env.testing`, встановити `DB_DATABASE=searchhub_test`, `APP_ENV=testing`, `SESSION_DRIVER=array`, `CACHE_STORE=array`, `QUEUE_CONNECTION=sync`. У phpunit.xml перевірити, що немає активних параметрів DB_CONNECTION=sqlite або DB_DATABASE=:memory: (видалити/закоментувати їх), а DB_DATABASE точно вказує на тестову БД. **RefreshDatabase може очищати таблиці, тому не використовуйте основну БД для тестів.**
```sh
php artisan config:clear
php artisan test --filter=SearchHubTest
php artisan route:list
npm run build
```
Перевірити ручні сценарії за методичкою: каталог, пошук, фільтри, створення облікового запису, заявка/дублікат/скасування, CRUD і завантаження, обмеження ролей, статистика, ліміт місць, 404. Для перевірки конкурентних заявок використати два паралельні запити з різних сеансів на останнє місце. Зробити скриншоти фактично запущеного сайту.

## 5. Git
У папці проєкту: `git init`, `git add .`, `git commit -m "Implement SearchHub course project"`. Не додавати .env, vendor, node_modules. Подальші власні виправлення фіксувати окремими комітами.

## Статус пакета
PHP-код можна перевірити синтаксично, проте функціональні тести, production-збірка, міграції та скриншоти потребують реального встановлення залежностей. Не вважати їх виконаними до запуску. Пояснювальну записку та презентацію завершувати на основі результатів фактичного тестування.
