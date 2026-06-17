<p class="text-muted mb-4">Убедитесь, что ваш аккаунт использует длинный, случайный пароль для безопасности.</p>

<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="mb-3">
        <label for="update_password_current_password" class="form-label">Текущий пароль</label>
        <input id="update_password_current_password" name="current_password" type="password"
               class="form-control @error('current_password') is-invalid @enderror"
               autocomplete="current-password">
        @error('current_password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="update_password_password" class="form-label">Новый пароль</label>
        <input id="update_password_password" name="password" type="password"
               class="form-control @error('password') is-invalid @enderror"
               autocomplete="new-password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="update_password_password_confirmation" class="form-label">Подтвердите новый пароль</label>
        <input id="update_password_password_confirmation" name="password_confirmation" type="password"
               class="form-control @error('password_confirmation') is-invalid @enderror"
               autocomplete="new-password">
        @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Сохранить</button>
</form>
