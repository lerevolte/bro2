@extends('layouts.app')

@section('title', 'Профиль — На Репите')

@push('styles')
<style>
    .profile-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .profile-card h3 {
        font-size: 18px;
        margin-bottom: 16px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
        font-size: 14px;
    }

    .info-row:last-child { border-bottom: none; }
    .info-label { color: #636e72; }
    .info-value { font-weight: 600; }

    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; }
    .form-input {
        width: 100%; padding: 12px 16px;
        border: 2px solid #e0e0e0; border-radius: 10px;
        font-size: 16px; transition: border-color 0.2s;
    }
    .form-input:focus { outline: none; border-color: #6c5ce7; }

    .save-btn {
        background: #6c5ce7; color: white; border: none;
        padding: 12px 24px; border-radius: 10px;
        font-size: 16px; font-weight: 600; cursor: pointer;
        width: 100%; transition: opacity 0.2s;
    }
    .save-btn:hover { opacity: 0.9; }
    .save-btn:disabled { background: #ccc; cursor: not-allowed; }

    .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 14px; }
    .alert-success { background: #d4edda; color: #155724; }
    .alert-error { background: #ffe6e6; color: #d63031; }

    .login-info {
        background: #f0f4ff;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 16px;
        font-size: 13px;
        color: #555;
    }
    .login-info strong { color: #333; }

    .logout-btn {
        background: #e74c3c; color: white; border: none;
        padding: 12px 24px; border-radius: 10px;
        font-size: 16px; font-weight: 600; cursor: pointer;
        width: 100%; margin-top: 8px;
    }
    .logout-btn:hover { opacity: 0.9; }
</style>
@endpush

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $err)
                {{ $err }}<br>
            @endforeach
        </div>
    @endif

    <!-- Информация о профиле -->
    <div class="profile-card">
        <h3>👤 Профиль</h3>
        <div class="info-row">
            <span class="info-label">Имя</span>
            <span class="info-value">{{ $authUser->first_name ?? 'Не указано' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Username</span>
            <span class="info-value">{{ $authUser->username ? '@' . $authUser->username : '—' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Telegram ID</span>
            <span class="info-value">{{ $authUser->user_id }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Баланс</span>
            <span class="info-value">{{ $authUser->balance }} песен</span>
        </div>
        <div class="info-row">
            <span class="info-label">Треков создано</span>
            <span class="info-value">{{ $authUser->songs()->count() }}</span>
        </div>
    </div>

    <!-- Данные для входа -->
    <div class="profile-card">
        <h3>🔐 Данные для входа</h3>

        <!-- <div class="login-info">
            Сейчас вы можете войти на сайт:
            <ul style="margin-top: 8px; padding-left: 20px;">
                <li>Через <strong>Telegram Login Widget</strong></li>
                <li>По <strong>Email/ID</strong>: <code>{{ $authUser->email ?? $authUser->user_id }}</code> + пароль</li>
            </ul>
        </div> -->

        <form method="POST" action="{{ route('profile.update-credentials') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Email (для входа)</label>
                <input type="email" name="email" class="form-input" 
                    value="{{ old('email', $authUser->email) }}" 
                    placeholder="your@email.com">
            </div>

            <div class="form-group">
                <label class="form-label">Новый пароль</label>
                <input type="password" name="new_password" class="form-input" 
                    placeholder="Оставьте пустым, если не меняете">
            </div>

            <div class="form-group">
                <label class="form-label">Подтверждение пароля</label>
                <input type="password" name="new_password_confirmation" class="form-input" 
                    placeholder="Повторите новый пароль">
            </div>

            <button type="submit" class="save-btn">Сохранить</button>
        </form>
    </div>

    <!-- Выход -->
    <div class="profile-card">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Выйти</button>
        </form>
    </div>
@endsection