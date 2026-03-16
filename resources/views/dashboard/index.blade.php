@extends('layouts.app')

@section('title', 'Личный кабинет — На Репите')

@push('styles')
<style>
    .stats-grid {
        display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 24px;
    }
    .stat-card {
        background: white; padding: 16px; border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04); text-align: center;
    }
    .stat-value { font-size: 24px; font-weight: 700; color: var(--primary); }
    .stat-label { font-size: 13px; color: var(--text-secondary); }

    .section-title { 
        font-size: 20px; font-weight: 700; margin-bottom: 16px; 
        display: flex; align-items: center; justify-content: space-between; 
    }
    
    /* Избранные треки */
    .favorites-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 24px;
    }

    .favorite-item {
        background: white;
        border-radius: 12px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .favorite-play-btn {
        width: 44px; height: 44px;
        border-radius: 50%;
        background: var(--primary);
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .favorite-play-btn svg { width: 18px; height: 18px; fill: white; }
    .favorite-play-btn .icon-pause, .favorite-play-btn .icon-loading { display: none; }

    .favorite-info {
        flex: 1;
        min-width: 0;
    }

    .favorite-title {
        font-weight: 600;
        font-size: 14px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: var(--text);
        text-decoration: none;
        display: block;
    }
    .favorite-title:hover {
        color: var(--primary);
    }

    .favorite-variant {
        font-size: 12px;
        color: var(--text-secondary);
    }

    .favorite-heart {
        color: #e74c3c;
        font-size: 18px;
    }

    /* Последние треки (сетка) */
    .songs-grid {
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); 
        gap: 16px;
    }
    .song-card {
        background: white; border-radius: 16px; overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: transform 0.2s;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .song-card:hover { transform: translateY(-4px); }
    
    .song-cover {
        aspect-ratio: 1;
        background: linear-gradient(135deg, #a8c0ff 0%, #3f2b96 100%);
        position: relative;
        display: flex; align-items: center; justify-content: center;
        font-size: 40px;
    }

    .song-info { padding: 12px; }
    .song-title { 
        font-weight: 600; font-size: 14px; margin-bottom: 4px; 
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis; 
    }
    .song-date { font-size: 12px; color: var(--text-secondary); }
    
    .empty-state {
        text-align: center; padding: 40px 20px;
        background: white; border-radius: 16px;
    }

    .empty-favorites {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        color: var(--text-secondary);
        font-size: 14px;
        margin-bottom: 24px;
    }
    .info-mini-btn {
        width: 32px; height: 32px; border-radius: 50%;
        background: #e3f2fd; color: #1976d2; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: 0.2s; font-size: 14px; flex-shrink: 0;
    }
    .info-mini-btn:hover { background: #1976d2; color: white; }
    .info-mini-btn.active { background: #1976d2; color: white; }

    .fav-entry-details {
        display: none; background: #f8f9fa; border-radius: 12px;
        padding: 16px; margin-top: -4px; margin-bottom: 12px;
        border: 1px solid var(--border);
        animation: slideDown 0.2s ease;
    }
    .fav-entry-details.show { display: block; }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .fav-details-row { display: flex; margin-bottom: 8px; font-size: 13px; }
    .fav-details-label { color: var(--text-secondary); min-width: 100px; flex-shrink: 0; }
    .fav-details-value { color: var(--text); }
    .fav-lyrics { margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border); }
    .fav-lyrics-title { font-weight: 600; font-size: 13px; margin-bottom: 8px; color: var(--text); }
    .fav-lyrics-text { font-size: 13px; line-height: 1.5; color: var(--text-secondary); white-space: pre-wrap; max-height: 200px; overflow-y: auto; }
    .download-mini-btn {
        width: 32px; height: 32px; border-radius: 50%;
        background: #f1f5f9; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        color: var(--text-secondary); transition: 0.2s; font-size: 14px; flex-shrink: 0;
        margin-right: 4px;
    }
    .download-mini-btn:hover { background: var(--primary); color: white; }
    .download-mini-btn:disabled { opacity: 0.5; cursor: wait; }
</style>
@endpush

@section('content')
    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ $stats['total_songs'] }}</div>
            <div class="stat-label">Треков</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['balance'] }}</div>
            <div class="stat-label">Баланс</div>
        </div>
    </div>

    <!-- Избранные треки -->
    <div>
        <div class="section-title">
            <span>❤️ Избранное</span>
        </div>

        @if($favoriteSongs->count() > 0)
            <div class="favorites-list">
                @foreach($favoriteSongs as $favorite)
                    @php
                        $audioUrl = $favorite->variant == 1 
                            ? $favorite->song->file_path 
                            : $favorite->song->file_path_2;
                        $favId = 'fav-' . $favorite->id;
                    @endphp
                    <div class="favorite-item">
                        <button class="favorite-play-btn" 
                            data-play-track 
                            data-url="{{ $audioUrl }}"
                            data-title="{{ $favorite->song->title ?: 'Без названия' }}"
                            data-author="{{ $favorite->song->user->first_name ?? $favorite->song->user->username ?? 'Автор' }}"
                        >
                            <svg class="icon-play" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            <svg class="icon-pause" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                            <div class="spinner icon-loading"></div>
                        </button>
                        <div class="favorite-info">
                            @if($favorite->song->user_id === $authUser->user_id)
                                <a href="{{ route('songs.show', $favorite->song->id) }}" class="favorite-title">
                                    {{ $favorite->song->title ?: 'Без названия' }}
                                </a>
                            @else
                                <span class="favorite-title" style="cursor:default;">
                                    {{ $favorite->song->title ?: 'Без названия' }}
                                </span>
                            @endif
                            <div class="favorite-variant">
                                {{ $favorite->song->user->first_name ?? $favorite->song->user->username ?? 'Автор' }}
                                · Вариант {{ $favorite->variant }}
                            </div>
                        </div>
                        <button class="info-mini-btn" 
                            onclick="toggleFavInfo('{{ $favId }}')"
                            id="info-btn-{{ $favId }}"
                            title="Информация"
                        >
                            ℹ️
                        </button>
                        @if($audioUrl)
                        <button class="download-mini-btn" 
                            onclick="downloadFavSong(this, {{ $favorite->song->id }}, {{ $favorite->variant }})"
                            title="Скачать трек"
                        >
                            ⬇
                        </button>
                        @endif
                        <span class="favorite-heart">❤️</span>
                    </div>

                    {{-- Раскрывающийся блок --}}
                    <div class="fav-entry-details" id="details-{{ $favId }}">
                        <div class="fav-details-row">
                            <span class="fav-details-label">👤 Автор:</span>
                            <span class="fav-details-value">{{ $favorite->song->user->first_name ?? $favorite->song->user->username ?? 'Автор' }}</span>
                        </div>
                        <div class="fav-details-row">
                            <span class="fav-details-label">🎸 Жанр:</span>
                            <span class="fav-details-value">{{ $favorite->song->genre ?: 'Не указан' }}</span>
                        </div>
                        <div class="fav-details-row">
                            <span class="fav-details-label">🎤 Стиль:</span>
                            <span class="fav-details-value">{{ $favorite->song->occasion ?: 'Не указан' }}</span>
                        </div>
                        <div class="fav-details-row">
                            <span class="fav-details-label">📅 Создан:</span>
                            <span class="fav-details-value">{{ $favorite->song->created_at ? $favorite->song->created_at->format('d.m.Y') : '—' }}</span>
                        </div>
                        @if($favorite->song->lyrics)
                            <div class="fav-lyrics">
                                <div class="fav-lyrics-title">📝 Текст песни:</div>
                                <div class="fav-lyrics-text">{{ $favorite->song->lyrics }}</div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-favorites">
                <p>💡 Добавляй треки в избранное, чтобы они отображались здесь</p>
            </div>
        @endif
    </div>

    <!-- Последние треки -->
    <!-- <div>
        <div class="section-title">
            <span>🎵 Мои треки</span>
            <a href="/songs" style="font-size: 14px; color: var(--primary); text-decoration: none;">Все →</a>
        </div>

        @if($recentSongs->count() > 0)
            <div class="songs-grid">
                @foreach($recentSongs as $song)
                    <a href="{{ route('songs.show', $song->id) }}" class="song-card">
                        <div class="song-cover">
                            🎶
                        </div>
                        <div class="song-info">
                            <div class="song-title">
                                {{ $song->title ?: 'Без названия' }}
                            </div>
                            <div class="song-date">
                                {{ $song->created_at->format('d.m.Y') }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div style="font-size: 40px; margin-bottom: 10px;">🎤</div>
                <h3>Нет треков</h3>
                <p style="color:#666; margin-bottom: 15px;">Создай свой первый хит!</p>
                <a href="{{ route('generate.create') }}" class="btn" style="background:var(--primary); color:white; padding:10px 20px; border-radius:8px; text-decoration:none;">
                    Создать песню
                </a>
            </div>
        @endif
    </div> -->

@endsection
@push('scripts')
<script>
function toggleFavInfo(favId) {
    const details = document.getElementById('details-' + favId);
    const btn = document.getElementById('info-btn-' + favId);
    
    // Закрыть все остальные
    document.querySelectorAll('.fav-entry-details.show').forEach(el => {
        if (el.id !== 'details-' + favId) el.classList.remove('show');
    });
    document.querySelectorAll('.info-mini-btn.active').forEach(el => {
        if (el.id !== 'info-btn-' + favId) el.classList.remove('active');
    });
    
    details.classList.toggle('show');
    btn.classList.toggle('active');
}
async function downloadFavSong(btn, songId, variant) {
    const originalContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '⏳';

    try {
        const response = await fetch(`/songs/${songId}/download/${variant}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            alert(data.error || 'Ошибка при создании ссылки');
            return;
        }

        const tg = window.Telegram?.WebApp;
        if (tg && tg.initData) {
            tg.openLink(data.download_url);
        } else {
            window.location.href = data.download_url;
        }
    } catch (error) {
        alert('Ошибка: ' + error.message);
    } finally {
        setTimeout(() => {
            btn.disabled = false;
            btn.innerHTML = originalContent;
        }, 1000);
    }
}
</script>
@endpush