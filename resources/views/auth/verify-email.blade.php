<x-guest-layout>
    <div class="mb-3 text-muted">
        {{ __('Спасибо за регистрацию! Подтвердите адрес электронной почты, перейдя по ссылке из письма. Если письмо не пришло, мы отправим новое.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">{{ __('Новая ссылка подтверждения отправлена на ваш Email.') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-outline-primary">Выслать письмо заново</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link">Выйти</button>
        </form>
    </div>
</x-guest-layout>
