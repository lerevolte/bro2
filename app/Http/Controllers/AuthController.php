<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TelegramAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Страница входа
     */
    public function login(Request $request)
    {
        // Если уже авторизован — редирект
        $token = $request->cookie('tg_session');
        
        if ($token) {
            $authService = app(TelegramAuthService::class);
            $user = $authService->getUserBySessionToken($token);
            
            if ($user) {
                return redirect()->route('dashboard');
            }
        }

        $error = session('error');
        $success = session('success');
        return view('auth.login', compact('error', 'success'));
    }

    /**
     * Вход по email/user_id + пароль
     */
    public function passwordLogin(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim($request->input('login'));
        $password = $request->input('password');

        // Ищем пользователя по email ИЛИ по user_id
        $user = User::where('email', $login)->first();

        if (!$user) {
            // Пробуем как user_id (числовой)
            if (is_numeric($login)) {
                $user = User::where('user_id', (int) $login)->first();
            }
        }

        if (!$user) {
            return redirect('/login')->with('error', 'Пользователь не найден');
        }

        // Проверяем пароль
        if (!Hash::check($password, $user->password)) {
            return redirect('/login')->with('error', 'Неверный пароль');
        }

        // Создаём сессию (используем тот же механизм что и для Telegram)
        $authService = app(TelegramAuthService::class);
        $session = $authService->createSession($user);

        $cookie = cookie(
            'tg_session',
            $session->session_token,
            60 * 24 * 7,
            '/',
            null,
            true,
            true,
            false,
            'Lax'
        );

        return redirect()->route('dashboard')->withCookie($cookie);
    }

    /**
     * Callback от Telegram Login Widget
     */
    public function telegramCallback(Request $request, TelegramAuthService $authService)
    {
        Log::info('Telegram callback received', $request->all());

        $data = $request->all();

        if (!$authService->verifyLoginWidget($data)) {
            Log::warning('Telegram callback: verification failed');
            return redirect('/login')->with('error', 'Ошибка верификации Telegram');
        }

        $user = $authService->getOrCreateUser($data);

        // Если у пользователя нет пароля — ставим user_id как пароль
        if (empty($user->password)) {
            $user->update([
                'password' => Hash::make((string) $user->user_id),
            ]);
        }

        $session = $authService->createSession($user);

        $cookie = cookie(
            'tg_session',
            $session->session_token,
            60 * 24 * 7,
            '/',
            null,
            true,
            true,
            false,
            'Lax'
        );

        return redirect()->route('dashboard')->withCookie($cookie);
    }

    /**
     * Выход
     */
    public function logout(Request $request)
    {
        $token = $request->cookie('tg_session');
        
        if ($token) {
            \App\Models\TelegramSession::where('session_token', $token)->delete();
        }

        $cookie = cookie()->forget('tg_session');

        return redirect('/login')->withCookie($cookie);
    }

    /**
     * Страница входа (алиас)
     */
    public function showLogin()
    {
        return view('auth.login');
    }
}