<section class="auth surface">
    <img class="auth-image" src="{{ asset('hub/hero.webp') }}" alt="">
    <div class="auth-content">
        <h1>{{ $register ? 'Реєстрація' : 'Вхід у SearchHub' }}</h1>
        <form class="form-stack" method="POST" action="{{ route($register ? 'register' : 'login') }}">
            @csrf
            @if($register)
                <label>Ім’я<input class="field" required name="name" autocomplete="name" maxlength="100" value="{{ old('name') }}"></label>
            @endif
            <label>Електронна пошта<input class="field" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"></label>
            <label>Пароль @if($register) <small>від 8 символів</small> @endif
                <input class="field" name="password" type="password" required autocomplete="{{ $register?'new-password':'current-password' }}" @if($register) minlength="8" @endif>
            </label>
            @if($register)
                <label>Повторіть пароль<input class="field" required type="password" autocomplete="new-password" name="password_confirmation"></label>
            @endif
            <button class="btn">{{ $register ? 'Зареєструватися' : 'Увійти' }} <x-icon name="arrow-right"/></button>
        </form>
        @if($register)
            <p>Уже маєте акаунт? <a href="{{ route('login') }}" class="link">Увійти</a></p>
        @else
            <p>Немає акаунта? <a href="{{ route('register') }}" class="link">Зареєструватися</a></p>
        @endif
    </div>
</section>
