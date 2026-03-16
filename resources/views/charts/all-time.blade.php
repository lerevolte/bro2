@extends('layouts.app')

@section('title', 'Чарт за всё время — На Репите')

@push('styles')
<style>
    .chart-header { text-align: center; margin-bottom: 24px; background: white; padding: 20px; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .chart-title { font-size: 22px; font-weight: 700; }
    .chart-subtitle { color: var(--text-secondary); font-size: 14px; margin-top: 4px; }
    
    .chart-stats {
        display: flex;
        justify-content: center;
        gap: 24px;
        margin-top: 16px;
    }
    .chart-stat { text-align: center; }
    .chart-stat-value { font-size: 24px; font-weight: 700; color: var(--primary); }
    .chart-stat-label { font-size: 12px; color: var(--text-secondary); }

    .chart-list { display: flex; flex-direction: column; gap: 12px; }
    .chart-entry {
        display: flex; align-items: center; gap: 12px;
        background: white; border-radius: 12px; padding: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.03);
    }
    .chart-entry.top-1 { background: linear-gradient(135deg, #fffbeb 0%, #fff1c1 100%); border: 1px solid #fcd34d; }
    .chart-entry.top-2 { background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border: 1px solid #cbd5e1; }
    .chart-entry.top-3 { background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); border: 1px solid #fdba74; }

    .position { font-weight: 700; width: 24px; text-align: center; color: var(--text-secondary); }
    .top-1 .position { color: #d97706; font-size: 20px; }

    .play-mini-btn {
        width: 40px; height: 40px; border-radius: 50%;
        background: var(--primary); color: white; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .play-mini-btn svg { width: 16px; height: 16px; fill: white; }
    .play-mini-btn.active { background: #d63031; }
    .play-mini-btn .icon-pause, .play-mini-btn .icon-loading { display: none; }

    .entry-info { flex: 1; min-width: 0; }
    .entry-title { font-weight: 600; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; color: var(--text); text-decoration: none; }
    .entry-title:hover { color: var(--primary); }
    .entry-author { font-size: 12px; color: var(--text-secondary); }

    .vote-section { display: flex; flex-direction: column; align-items: center; min-width: 40px; }
    .vote-btn { background: none; border: none; font-size: 20px; cursor: pointer; transition: 0.2s; opacity: 0.5; }
    .vote-btn:hover { opacity: 1; transform: scale(1.1); }
    .vote-btn.voted { opacity: 1; color: #e74c3c; }
    .vote-btn.own-song { opacity: 0.3; cursor: not-allowed; }
    .vote-count { font-size: 12px; font-weight: 600; }

    .download-mini-btn {
        width: 32px; height: 32px; border-radius: 50%;
        background: #f1f5f9; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        color: var(--text-secondary); transition: 0.2s; margin-right: 8px;
    }
    .download-mini-btn:hover { background: var(--primary); color: white; }
    .download-mini-btn:disabled { opacity: 0.5; cursor: wait; }

    .info-mini-btn {
        width: 32px; height: 32px; border-radius: 50%;
        background: #e3f2fd; color: #1976d2; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: 0.2s; margin-right: 8px; font-size: 14px;
    }
    .info-mini-btn:hover { background: #1976d2; color: white; }
    .info-mini-btn.active { background: #1976d2; color: white; }

    .entry-details {
        display: none; background: #f8f9fa; border-radius: 0 0 12px 12px;
        padding: 16px; margin-top: -12px; margin-bottom: 12px;
        border: 1px solid var(--border); border-top: none;
        animation: slideDown 0.2s ease;
    }
    .entry-details.show { display: block; }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .entry-details-row { display: flex; margin-bottom: 8px; font-size: 13px; }
    .entry-details-label { color: var(--text-secondary); min-width: 100px; flex-shrink: 0; }
    .entry-details-value { color: var(--text); }
    .entry-lyrics { margin-top: 12px; padding-top: 12px; border-top: 1px solid var(--border); }
    .entry-lyrics-title { font-weight: 600; font-size: 13px; margin-bottom: 8px; color: var(--text); }
    .entry-lyrics-text { font-size: 13px; line-height: 1.5; color: var(--text-secondary); white-space: pre-wrap; max-height: 200px; overflow-y: auto; }

    .empty-chart { text-align: center; padding: 40px 20px; color: var(--text-secondary); }
    .empty-chart-icon { font-size: 48px; margin-bottom: 16px; }

    .tabs { display: flex; justify-content: center; gap: 12px; margin-bottom: 16px; }
    .tab { padding: 6px 16px; border-radius: 20px; font-size: 13px; text-decoration: none; transition: all 0.2s; }
    .tab.active { background: linear-gradient(135deg, #ffd700 0%, #ffb800 100%); color: #000; font-weight: 600; }
    .tab:not(.active) { background: #f0f0f0; color: var(--text-secondary); }
    .tab:not(.active):hover { background: #e0e0e0; }
    .chart-tabs {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .chart-tab {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 13px;
        text-decoration: none;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .chart-tab:not(.active) {
        background: #f0f0f0;
        color: var(--text-secondary);
    }

    .chart-tab:not(.active):hover {
        background: #e0e0e0;
    }

    .chart-tab.active {
        background: linear-gradient(135deg, #ffd700 0%, #ffb800 100%);
        color: #000;
        font-weight: 600;
    }

    .chart-tab.valentine {
        background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
        color: #be185d;
        border: 1px solid #f9a8d4;
    }

    .chart-tab.valentine:hover {
        background: linear-gradient(135deg, #fbcfe8 0%, #f9a8d4 100%);
    }
    .fav-mini-btn {
        width: 32px; 
        height: 32px; 
        border-radius: 50%;
        background: #f1f5f9; 
        border: none; 
        cursor: pointer;
        display: flex; 
        align-items: center; 
        justify-content: center;
        transition: 0.2s;
        margin-right: 8px;
        font-size: 14px;
        opacity: 0.4;
    }
    .fav-mini-btn:hover {
        opacity: 0.8;
        transform: scale(1.1);
    }
    .fav-mini-btn.active {
        opacity: 1;
        background: #fee2e2;
    }
</style>
@endpush

@section('content')
<div class="chart-header">
    <div class="chart-tabs">
        <a href="{{ route('charts.index') }}" class="chart-tab">Недельный</a>
        <span class="chart-tab active">За всё время</span>
        <!-- <a href="{{ route('charts.valentine') }}" class="chart-tab valentine">💕 14 февраля</a> -->
    </div>
    <h1 class="chart-title">🏆 Чарт за всё время</h1>
    <div class="chart-subtitle">Лучшие песни по общему числу голосов</div>
    <div class="chart-stats">
        <div class="chart-stat">
            <div class="chart-stat-value">{{ $entries->count() }}</div>
            <div class="chart-stat-label">треков</div>
        </div>
        <div class="chart-stat">
            <div class="chart-stat-value">{{ $entries->sum('votes_count') }}</div>
            <div class="chart-stat-label">голосов</div>
        </div>
    </div>
</div>

@if($entries->isEmpty())
    <div class="empty-chart">
        <div class="empty-chart-icon">🎵</div>
        <p>Пока нет песен</p>
        <p>Добавьте песню в недельный чарт!</p>
    </div>
@else
    <div class="chart-list">
        @foreach($entries as $entry)
            @php
                $rank = $entry->position;
                $rankClass = $rank <= 3 ? 'top-'.$rank : '';
                $isOwn = $entry->user_id === $authUser->user_id;
                $entryId = $songEntryMap[$entry->song_id] ?? null;
                $isVoted = $entryId && in_array($entryId, $votedEntryIds);
                $audioUrl = $entry->song->file_path ?? '';
            @endphp
            <div class="chart-entry {{ $rankClass }}" id="entry-{{ $entry->song_id }}">
                <div class="position">{{ $rank }}</div>
                
                @if($audioUrl)
                <button class="play-mini-btn" 
                    data-play-track 
                    data-url="{{ $audioUrl }}"
                    data-title="{{ $entry->song->title ?? 'Без названия' }}"
                    data-author="{{ $entry->user->first_name ?? 'Автор' }}"
                >
                    <svg class="icon-play" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    <svg class="icon-pause" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                    <div class="spinner icon-loading"></div>
                </button>
                @endif

                <div class="entry-info">
                    <a href="javascript:;" class="entry-title">{{ $entry->song->title ?? 'Без названия' }}</a>
                    <div class="entry-author">
                        {{ $entry->user->first_name ?? $entry->user->username ?? 'Автор' }}
                        @if($isOwn) <span style="color: var(--primary);">(вы)</span> @endif
                    </div>
                </div>

                <div style="display: flex; align-items: center;">
                    {{-- Кнопка избранного --}}
                    <button class="fav-mini-btn {{ in_array($entry->song_id, $favoriteSongIds) ? 'active' : '' }}" 
                        onclick="toggleFavorite(this, {{ $entry->song_id }}, 1)"
                        title="В избранное"
                    >
                        ❤️
                    </button>
                    {{-- Кнопка информации --}}
                    <button class="info-mini-btn" 
                        onclick="toggleEntryInfo({{ $entry->song_id }})"
                        title="Информация о треке"
                        id="info-btn-{{ $entry->song_id }}"
                    >
                        ℹ️
                    </button>

                    {{-- Кнопка скачивания --}}
                    @if($audioUrl)
                    <button class="download-mini-btn" 
                        onclick="downloadChartSong(this, {{ $entry->song_id }}, 1)"
                        title="Скачать трек"
                    >
                        ⬇
                    </button>
                    @endif
                </div>

                <div class="vote-section">
                    <button class="vote-btn {{ $isVoted ? 'voted' : '' }} {{ $isOwn ? 'own-song' : '' }}" 
                        @if(!$isOwn)
                            onclick="toggleVote(this, {{ $entry->song_id }}, false)"
                        @else
                            disabled
                        @endif
                        data-song-id="{{ $entry->song_id }}"
                    >
                        ❤️
                    </button>
                    <span class="vote-count" id="votes-{{ $entry->song_id }}">{{ $entry->votes_count }}</span>
                </div>
            </div>
            
            {{-- Раскрывающийся блок с информацией --}}
            <div class="entry-details" id="details-{{ $entry->song_id }}">
                <div class="entry-details-row">
                    <span class="entry-details-label">🎸 Жанр:</span>
                    <span class="entry-details-value">{{ $entry->song->genre ?: 'Не указан' }}</span>
                </div>
                <div class="entry-details-row">
                    <span class="entry-details-label">🎤 Стиль:</span>
                    <span class="entry-details-value">{{ $entry->song->occasion ?: 'Не указан' }}</span>
                </div>
                <div class="entry-details-row">
                    <span class="entry-details-label">📅 Создан:</span>
                    <span class="entry-details-value">{{ $entry->song->created_at ? $entry->song->created_at->format('d.m.Y') : '—' }}</span>
                </div>
                
                @if($entry->song->lyrics)
                    <div class="entry-lyrics">
                        <div class="entry-lyrics-title">📝 Текст песни:</div>
                        <div class="entry-lyrics-text">{{ $entry->song->lyrics }}</div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endif

<div style="text-align:center; margin-top:30px;">
    <a href="{{ route('charts.archive') }}" style="color:var(--text-secondary); text-decoration:none; font-size:14px;">
        📚 Архив недельных чартов
    </a>
</div>
@endsection

@push('scripts')
<script>
    const votedSongs = new Set();

    // Инициализация проголосованных песен
    @foreach($entries as $entry)
        @php
            $entryId = $songEntryMap[$entry->song_id] ?? null;
            $isVoted = $entryId && in_array($entryId, $votedEntryIds);
        @endphp
        @if($isVoted)
            votedSongs.add({{ $entry->song_id }});
        @endif
    @endforeach

    // Показать/скрыть информацию о треке
    function toggleEntryInfo(songId) {
        const details = document.getElementById('details-' + songId);
        const btn = document.getElementById('info-btn-' + songId);
        
        // Закрыть все остальные
        document.querySelectorAll('.entry-details.show').forEach(el => {
            if (el.id !== 'details-' + songId) {
                el.classList.remove('show');
            }
        });
        document.querySelectorAll('.info-mini-btn.active').forEach(el => {
            if (el.id !== 'info-btn-' + songId) {
                el.classList.remove('active');
            }
        });
        
        // Переключить текущий
        details.classList.toggle('show');
        btn.classList.toggle('active');
    }

    // Голосование
    async function toggleVote(btn, entryId, isOwn) {
        if (isOwn) { alert('Нельзя голосовать за себя!'); return; }
        
        try {
            const countEl = document.getElementById(`votes-${entryId}`);
            
            const isVoted = btn.classList.contains('voted');
            
            btn.classList.toggle('voted');
            
            // Обновляем счетчик
            let currentCount = parseInt(countEl.textContent);
            countEl.textContent = currentCount + (isVoted ? -1 : 1);

            const response = await fetch(`/api/charts/${isVoted ? 'unvote' : 'vote'}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ entry_id: entryId }),
            });

            if (!response.ok) throw new Error('Ошибка сети');
        } catch (e) {
            console.error(e);
            alert('Ошибка при голосовании');
            btn.classList.toggle('voted'); 
        }
    }

    // Скачивание
    async function downloadChartSong(btn, songId, variant) {
        const originalContent = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '⏳';

        try {
            const response = await fetch(`/songs/${songId}/download/${variant}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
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

    async function toggleFavorite(btn, songId, variant) {
        try {
            const response = await fetch('/api/favorites/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ song_id: songId, variant: variant }),
            });

            const data = await response.json();

            if (response.ok && data.success) {
                btn.classList.toggle('active');
            } else {
                alert(data.error || 'Ошибка');
            }
        } catch (error) {
            alert('Ошибка: ' + error.message);
        }
    }
</script>
@endpush