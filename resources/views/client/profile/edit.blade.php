@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="mb-4">Профиль пользователя</h1>

            @if(session('status') === 'profile-updated')
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Профиль успешно обновлен!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('status') === 'password-updated')
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Пароль успешно обновлен!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Информация профиля -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Информация профиля</h5>
                </div>
                <div class="card-body">
                    @include('client.profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Изменение пароля -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Изменить пароль</h5>
                </div>
                <div class="card-body">
                    @include('client.profile.partials.update-password-form')
                </div>
            </div>

            <!-- Удаление аккаунта -->
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Удалить аккаунт</h5>
                </div>
                <div class="card-body">
                    @include('client.profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
