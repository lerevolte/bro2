<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'На Репите')</title>
    
    @if($isMiniApp ?? false)
    <script src="https://telegram.org/js/telegram-web-app.js"></script>
    @endif
    
    <style>
        :root {
            --primary: #6c5ce7;
            --primary-dark: #5b4cdb;
            --text: #2d3436;
            --text-secondary: #636e72;
            --border: #e0e0e0;
            --bg: #f8f9fa;
            --card-bg: #ffffff;
            --player-height: 80px;
            
            /* Telegram theme variables */
            @if($isMiniApp ?? false)
            --tg-bg: var(--tg-theme-bg-color, #ffffff);
            --tg-text: var(--tg-theme-text-color, #000000);
            --tg-hint: var(--tg-theme-hint-color, #999999);
            --tg-link: var(--tg-theme-link-color, #3390ec);
            --tg-button: var(--tg-theme-button-color, #3390ec);
            --tg-button-text: var(--tg-theme-button-text-color, #ffffff);
            --tg-secondary-bg: var(--tg-theme-secondary-bg-color, #f0f0f0);
            @endif
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.5;
            color: var(--text);
            background: var(--bg);
            padding-bottom: calc(var(--player-height) + 100px + env(safe-area-inset-bottom));
        }

        /* Helpers */
        .btn { cursor: pointer; border: none; outline: none; transition: 0.2s; }
        .btn:active { transform: scale(0.95); }

        /* --- Header --- */
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 16px 20px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        @if($isMiniApp ?? false)
        .header { display: none; }
        .miniapp-header { padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; background: var(--bg); }
        .miniapp-title { font-size: 17px; font-weight: 600; }
        @endif

        .header-content {
            max-width: 800px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;
        }
        .logo { font-size: 20px; font-weight: 700; color: white; text-decoration: none; }
        .user-panel { display: flex; gap: 12px; align-items: center; }
        .user-avatar { width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; font-weight: 600; }
        .balance-badge { background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; color: white; text-decoration: none; font-size: 14px; }

        /* --- Main --- */
        .main-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        /* --- Bottom Nav --- */
        .bottom-nav {
            position: fixed; bottom: 0; left: 0; right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-top: 1px solid var(--border);
            display: flex; justify-content: space-around;
            padding: 8px 0;
            padding-bottom: max(8px, env(safe-area-inset-bottom));
            z-index: 90;
        }
        .nav-item { display: flex; flex-direction: column; align-items: center; text-decoration: none; color: var(--text-secondary); font-size: 10px; padding: 4px 12px; }
        .nav-item.active { color: var(--primary); }
        .nav-icon { font-size: 24px; margin-bottom: 2px; }

        /* Default Songs Grid (Fallback) */
        .songs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        /* --- GLOBAL STICKY PLAYER --- */
        #global-sticky-player {
            position: fixed;
            bottom: calc(60px + env(safe-area-inset-bottom)); /* Above nav */
            left: 50%;
            transform: translateX(-50%) translateY(170%);
            width: 95%;
            max-width: 780px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 16px;
            padding: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            border: 1px solid rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 200;
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        #global-sticky-player.visible {
            transform: translateX(-50%) translateY(-30%);
        }

        .gsp-cover {
            width: 48px; height: 48px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--primary), #a29bfe);
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; flex-shrink: 0; color: white;
        }

        .gsp-info {
            flex: 1; min-width: 0;
            display: flex; flex-direction: column; justify-content: center;
        }

        .gsp-title {
            font-weight: 600; font-size: 14px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            color: var(--text);
        }

        .gsp-author {
            font-size: 12px; color: var(--text-secondary);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .gsp-controls {
            display: flex; align-items: center; gap: 12px;
        }

        .gsp-btn {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(108, 92, 231, 0.3);
        }
        .gsp-btn svg { width: 18px; height: 18px; fill: white; }
        
        .gsp-close {
            width: 24px; height: 24px;
            background: transparent; color: var(--text-secondary);
            display: flex; align-items: center; justify-content: center;
        }

        /* Progress Bar in Sticky Player */
        .gsp-progress-container {
            position: absolute;
            top: 0; left: 12px; right: 12px;
            height: 3px;
            background: transparent;
            cursor: pointer;
        }
        .gsp-progress-bg {
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.05);
            border-radius: 2px;
            overflow: hidden;
        }
        .gsp-progress-fill {
            height: 100%; background: var(--primary); width: 0%;
            transition: width 0.1s linear;
        }

        /* Loading Spinner */
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .spinner {
            border: 2px solid rgba(255,255,255,0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            width: 18px; height: 18px;
            animation: spin 1s linear infinite;
        }

        /* General Button Styles for Grid Items */
        .play-overlay-btn {
            width: 48px; height: 48px;
            border-radius: 50%;
            background: rgba(255,255,255,0.9);
            display: flex; align-items: center; justify-content: center;
            border: none; cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .play-overlay-btn:hover { transform: scale(1.1); background: white; }
        .play-overlay-btn svg { width: 20px; height: 20px; fill: var(--primary); }
        .play-overlay-btn .icon-pause, .play-overlay-btn .icon-loading { display: none; }
        
        /* Spinner for local buttons */
        .spinner-dark {
            border: 2px solid rgba(108, 92, 231, 0.2);
            border-top: 2px solid var(--primary);
            border-radius: 50%;
            width: 20px; height: 20px;
            animation: spin 1s linear infinite;
        }
        
        
    </style>
    
    @stack('styles')
</head>
<body>
    @if($isMiniApp ?? false)
    <!-- Mini App Header -->
    <div class="miniapp-header">
        <span class="miniapp-title">🎵 На Репите</span>
        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="{{ route('payment.index') }}" onclick="navigateTo(event, '{{ route('payment.index') }}')" class="miniapp-balance" style="text-decoration: none;">🎵 {{ $authUser->balance ?? 0 }}</a>
            <a href="{{ route('profile') }}" class="user-avatar" style="width: 32px; height: 32px; border-radius: 50%; background: rgba(108,92,231,0.2); display: flex; align-items: center; justify-content: center; text-decoration: none; color: var(--primary); font-weight: 600; font-size: 14px;">
                @if($authUser->avatar_url ?? false)
                    <img src="{{ $authUser->avatar_url }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                @else
                    {{ mb_substr($authUser->first_name ?? $authUser->username ?? 'U', 0, 1) }}
                @endif
            </a>
        </div>
    </div>
    @else
    <!-- Regular Header -->
    <header class="header">
        <div class="header-content">
            <a href="{{ route('dashboard') }}" class="logo">🎵 На Репите</a>
            <div class="user-panel">
                <a href="{{ route('generate.create') }}" class="btn" style="background:rgba(255,255,255,0.2); color:white; padding: 6px 12px; border-radius:8px; font-size:14px; text-decoration:none;">
                    + Создать
                </a>
                <a href="{{ route('payment.index') }}" onclick="navigateTo(event, '{{ route('payment.index') }}')" class="balance-badge">
                    🎵 {{ $authUser->balance ?? 0 }}
                </a>
                <a href="{{ route('profile') }}" class="user-avatar">
                    @if($authUser->avatar_url)
                        <img src="{{ $authUser->avatar_url }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                    @else
                        {{ mb_substr($authUser->first_name ?? $authUser->username ?? 'U', 0, 1) }}
                    @endif
                </a>
            </div>
        </div>
    </header>
    @endif

    <main class="main-content">
        @yield('content')
    </main>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav">
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">🏠</span>
            <span>Главная</span>
        </a>
        <a href="{{ route('generate.create') }}" class="nav-item {{ request()->routeIs('generate.create') ? 'active' : '' }}">
            <span class="nav-icon">✨</span>
            <span>Создать</span>
        </a>
        <a href="{{ route('charts.index') }}" class="nav-item {{ request()->routeIs('charts.*') ? 'active' : '' }}">
            <span class="nav-icon">🏆</span>
            <span>Чарты</span>
        </a>
        <a href="/songs" class="nav-item {{ request()->is('songs') ? 'active' : '' }}">
            <span class="nav-icon">🎵</span>
            <span>Треки</span>
        </a>
    </nav>

    <!-- GLOBAL STICKY PLAYER -->
    <div id="global-sticky-player">
        <div class="gsp-progress-container" id="gsp-progress-bar">
            <div class="gsp-progress-bg">
                <div class="gsp-progress-fill" id="gsp-progress-fill"></div>
            </div>
        </div>
        
        <div class="gsp-cover" id="gsp-cover">🎵</div>
        
        <div class="gsp-info">
            <div class="gsp-title" id="gsp-title">Название трека</div>
            <div class="gsp-author" id="gsp-author">Исполнитель</div>
            <div style="font-size: 10px; color: #999; margin-top:2px;">
                <span id="gsp-current-time">0:00</span> / <span id="gsp-duration">0:00</span>
            </div>
        </div>

        <div class="gsp-controls">
            <button class="btn gsp-btn" id="gsp-play-btn">
                <!-- Play Icon -->
                <svg id="gsp-play-icon" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                <!-- Pause Icon -->
                <svg id="gsp-pause-icon" style="display:none;" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                <!-- Loader -->
                <div class="spinner" id="gsp-loader-icon" style="display:none;"></div>
            </button>
            
            <button class="btn gsp-close" id="gsp-close-btn">
                <svg style="width:20px; height:20px; fill:currentColor;" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </button>
        </div>
    </div>

    @if($isMiniApp ?? false)
    <script>
        const tg = window.Telegram.WebApp;
        tg.expand();
        tg.ready();
        const handleBack = () => window.history.back();

        tg.BackButton.offClick(handleBack);
        tg.BackButton.onClick(handleBack);

        const rootPaths = ['/', '/dashboard', '/charts', '/login'];

        if (rootPaths.includes(window.location.pathname)) {
            tg.BackButton.hide();
        } else {
            tg.BackButton.show();
        }
    </script>
    @endif
    
    <script src="/js/player.js?v={{ time() }}"></script>
    @stack('scripts')
    <script>
    function navigateTo(event, url) {
        event.preventDefault();
        window.location.href = url;
    }
    </script>
</body>
</html>