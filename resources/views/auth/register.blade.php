<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <h2 style="font-family:'Playfair Display',serif; color:#1a3a0f; font-size:22px; text-align:center; margin-bottom:24px;">Регистрация</h2>

        <div class="mb-3">
            <label class="form-label">Имя</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}" required autofocus placeholder="Ваше имя">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" required placeholder="your@email.com">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Пароль</label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                required placeholder="Минимум 8 символов">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Повторите пароль</label>
            <input type="password" name="password_confirmation" class="form-control"
                required placeholder="••••••••">
        </div>
        
        <div class="mb-4">
		    <label class="form-label">Подтверждение: сколько будет <strong>{{ session('captcha_q') }}</strong>?</label>
		    <input type="number" name="captcha" class="form-control @error('captcha') is-invalid @enderror"
		        placeholder="Введите ответ" required>
		    @error('captcha')<div class="invalid-feedback">{{ $message }}</div>@enderror
		</div>

        <button class="btn-auth">Зарегистрироваться</button>

        <p class="text-center mt-3 mb-0" style="font-size:13px; color:#666;">
            Уже есть аккаунт?
            <a href="{{ route('login') }}" class="auth-link">Войти</a>
        </p>
    </form>
</x-guest-layout>