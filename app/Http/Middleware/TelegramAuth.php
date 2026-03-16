<?php

namespace App\Http\Middleware;

use App\Services\TelegramAuthService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TelegramAuth
{
    private TelegramAuthService $authService;

    public function __construct(TelegramAuthService $authService)
    {
        $this->authService = $authService;
    }

    public function handle(Request $request, Closure $next)
    {
        // Получаем токен из cookie или из URL параметра (fallback для Mini App)
        $token = $request->cookie('tg_session') ?? $request->input('_token');
        
        Log::debug('TelegramAuth middleware', [
            'has_cookie' => !empty($request->cookie('tg_session')),
            'has_url_token' => !empty($request->input('_token')),
            'token_preview' => $token ? substr($token, 0, 10) . '...' : 'none',
        ]);

        if (!$token) {
            Log::info('TelegramAuth: no token, redirecting to login');
            
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            
            return redirect('/login')->with('error', 'Требуется авторизация');
        }

        // Проверяем сессию
        $user = $this->authService->getUserBySessionToken($token);

        if (!$user) {
            Log::info('TelegramAuth: invalid/expired session', [
                'token_preview' => substr($token, 0, 10) . '...',
            ]);
            
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Session expired'], 401);
            }
            
            // Удаляем невалидный cookie
            $cookie = cookie()->forget('tg_session');
            return redirect('/login')->with('error', 'Сессия истекла')->withCookie($cookie);
        }

        Log::debug('TelegramAuth: user authenticated', ['user_id' => $user->user_id]);

        // Передаём пользователя в request
        $request->attributes->set('auth_user', $user);
        
        // Делаем доступным во view
        view()->share('authUser', $user);

        $response = $next($request);

        // Если токен был из URL — устанавливаем cookie для следующих запросов
        if ($request->input('_token') && !$request->cookie('tg_session')) {
            $cookie = cookie(
                'tg_session',
                $token,
                60 * 24 * 7, // 7 дней
                '/',
                null,
                true,  // secure
                true,  // httpOnly
                false, // raw
                'None' // sameSite - None для работы в iframe/webview
            );
            $response = $response->withCookie($cookie);
            Log::debug('TelegramAuth: cookie set from URL token');
        }

        return $response;
    }
}