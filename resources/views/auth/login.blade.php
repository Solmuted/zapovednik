<x-guest-layout>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <h2 style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; text-align:center; margin-bottom:24px;">Вход в аккаунт</h2>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" required autofocus placeholder="your@email.com">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label class="form-label mb-0">Пароль</label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="auth-link">Забыли пароль?</a>
                @endif
            </div>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror mt-1"
                required placeholder="••••••••">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4 d-flex align-items-center gap-2">
            <input type="checkbox" name="remember" id="remember" style="accent-color:#4a7c2f;">
            <label for="remember" style="font-size:13px; color:#555; cursor:pointer;">Запомнить меня</label>
        </div>

        <button class="btn-auth">Войти</button>

        <p class="text-center mt-3 mb-0" style="font-size:13px; color:#666;">
            Нет аккаунта?
            <a href="{{ route('register') }}" class="auth-link">Зарегистрироваться</a>
        </p>
    </form>
</x-guest-layout>