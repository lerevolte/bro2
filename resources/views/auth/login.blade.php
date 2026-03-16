<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — На Репите</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 420px;
            width: 90%;
        }

        .logo { font-size: 48px; margin-bottom: 10px; }

        h1 { color: #333; margin-bottom: 10px; font-size: 28px; }

        .subtitle { color: #666; margin-bottom: 24px; font-size: 16px; }

        .error-message {
            background: #ffe6e6;
            color: #d63031;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        /* Форма входа */
        .login-form { text-align: left; margin-bottom: 24px; }

        .form-group { margin-bottom: 16px; }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .login-btn:hover { opacity: 0.9; }

        .login-hint {
            font-size: 12px;
            color: #999;
            margin-top: 12px;
            text-align: center;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: #999;
            font-size: 14px;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }

        .divider::before { margin-right: 12px; }
        .divider::after { margin-left: 12px; }

        .telegram-login { display: flex; justify-content: center; }

        .features { margin-top: 24px; text-align: left; }

        .feature {
            display: flex;
            align-items: center;
            margin: 8px 0;
            color: #555;
            font-size: 14px;
        }

        .feature-icon { margin-right: 10px; font-size: 18px; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">🎵</div>
        <h1>На Репите</h1>
        <p class="subtitle">Создавай уникальные песни с помощью ИИ</p>

        @if(session('error'))
            <div class="error-message">{{ session('error') }}</div>
        @endif

        @if(session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        <!-- Форма входа по email/user_id + пароль -->
        <form class="login-form" method="POST" action="{{ route('password.login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email или ID пользователя</label>
                <input type="text" name="login" class="form-input" placeholder="email@example.com или 123456789" required>
            </div>
            <div class="form-group">
                <label class="form-label">Пароль</label>
                <input type="password" name="password" class="form-input" placeholder="Ваш пароль" required>
            </div>
            <button type="submit" class="login-btn">Войти</button>
            <!-- <div class="login-hint">
                Для существующих пользователей бота:<br>
                Логин — ваш Telegram ID (команда /myid в боте)<br>
                Пароль — ваш контакт из бота или тот же ID
            </div> -->
        </form>

        <div class="divider">или</div>

        <!-- Вход через Telegram -->
        <div class="telegram-login">
            <script 
                async 
                src="https://telegram.org/js/telegram-widget.js?22"
                data-telegram-login="{{ config('telegram.bot_username') }}"
                data-size="large"
                data-radius="10"
                data-auth-url="{{ route('telegram.callback') }}"
                data-request-access="write"
            ></script>
        </div>

        <div class="features">
            <div class="feature">
                <span class="feature-icon">🎤</span>
                <span>Генерация песен на любой повод</span>
            </div>
            <div class="feature">
                <span class="feature-icon">📊</span>
                <span>Участвуй в музыкальных чартах</span>
            </div>
            <div class="feature">
                <span class="feature-icon">🏆</span>
                <span>Голосуй за лучшие треки</span>
            </div>
        </div>
    </div>
</body>
</html>