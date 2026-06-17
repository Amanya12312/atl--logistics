<p class="text-muted mb-4">Обновите информацию своего профиля и адрес электронной почты.</p>

<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="mb-3">
        <label for="name" class="form-label">Имя</label>
        <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email) }}" required autocomplete="username">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-2">
                <small class="text-warning">
                    Ваш email не подтвержден.
                    <button form="send-verification" class="btn btn-link btn-sm p-0 text-decoration-none">
                        Отправить письмо подтверждения повторно
                    </button>
                </small>

                @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success mt-2 py-2">
                        Новое письмо подтверждения отправлено на ваш email.
                    </div>
                @endif
            </div>
        @endif
    </div>

    <button type="submit" class="btn btn-primary">Сохранить</button>
</form>
