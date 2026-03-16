@extends('layouts.app')

@section('title', 'Чарты — На Репите')

@push('styles')
<style>
    .chart-header { text-align: center; margin-bottom: 24px; background: white; padding: 20px; border-radius: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .chart-title { font-size: 22px; font-weight: 700; }
    .chart-period { color: var(--text-secondary); font-size: 14px; margin-top: 4px; }
    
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
    .entry-author { font-size: 12px; color: var(--text-secondary); }

    .vote-section { display: flex; flex-direction: column; align-items: center; min-width: 40px; }
    .vote-btn { background: none; border: none; font-size: 20px; cursor: pointer; transition: 0.2s; opacity: 0.5; }
    .vote-btn:hover { opacity: 1; transform: scale(1.1); }
    .vote-btn.voted { opacity: 1; color: #e74c3c; }
    .vote-count { font-size: 12px; font-weight: 600; }
    
    .prizes-info { background: #ecfdf5; border-radius: 12px; padding: 16px; margin-bottom: 20px; display: flex; justify-content: space-around; }
    .prize-item { text-align: center; }
    .prize-icon { font-size: 20px; }
    .prize-text { font-size: 12px; color: #047857; font-weight: 600; }
    .download-mini-btn {
        width: 32px; 
        height: 32px; 
        border-radius: 50%;
        background: #f1f5f9; 
        border: none; 
        cursor: pointer;
        display: flex; 
        align-items: center; 
        justify-content: center;
        color: var(--text-secondary);
        transition: 0.2s;
        margin-right: 8px; /* Отступ от лайка */
    }
    .download-mini-btn:hover {
        background: var(--primary);
        color: white;
    }
    .download-mini-btn:disabled {
        opacity: 0.5;
        cursor: wait;
    }
    .delete-mini-btn {
        width: 32px; 
        height: 32px; 
        border-radius: 50%;
        background: #fee2e2; /* Светло-красный фон */
        color: #dc2626;       /* Красная иконка */
        border: none; 
        cursor: pointer;
        display: flex; 
        align-items: center; 
        justify-content: center;
        transition: 0.2s;
        margin-right: 8px;
        font-size: 14px;
    }
    .delete-mini-btn:hover {
        background: #dc2626;
        color: white;
    }
    /* Кнопка информации */
    .info-mini-btn {
        width: 32px; 
        height: 32px; 
        border-radius: 50%;
        background: #e3f2fd;
        color: #1976d2;
        border: none; 
        cursor: pointer;
        display: flex; 
        align-items: center; 
        justify-content: center;
        transition: 0.2s;
        margin-right: 8px;
        font-size: 14px;
    }
    .info-mini-btn:hover {
        background: #1976d2;
        color: white;
    }
    .info-mini-btn.active {
        background: #1976d2;
        color: white;
    }

    /* Раскрывающийся блок с информацией */
    .entry-details {
        display: none;
        background: #f8f9fa;
        border-radius: 0 0 12px 12px;
        padding: 16px;
        margin-top: -12px;
        margin-bottom: 12px;
        border: 1px solid var(--border);
        border-top: none;
        animation: slideDown 0.2s ease;
    }
    .entry-details.show {
        display: block;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .entry-details-row {
        display: flex;
        margin-bottom: 8px;
        font-size: 13px;
    }
    .entry-details-label {
        color: var(--text-secondary);
        min-width: 100px;
        flex-shrink: 0;
    }
    .entry-details-value {
        color: var(--text);
    }
    .entry-lyrics {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid var(--border);
    }
    .entry-lyrics-title {
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 8px;
        color: var(--text);
    }
    .entry-lyrics-text {
        font-size: 13px;
        line-height: 1.5;
        color: var(--text-secondary);
        white-space: pre-wrap;
        max-height: 200px;
        overflow-y: auto;
    }
    .entry-comment {
        background: #fff3cd;
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 12px;
        font-size: 13px;
    }
    .entry-comment-label {
        font-weight: 600;
        color: #856404;
        margin-bottom: 4px;
    }
    .entry-comment-text {
        color: #856404;
    }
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
        background: var(--primary);
        color: white;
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

    .chart-tab.valentine.active {
        background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);
        color: white;
        border: none;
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
    .shuffle-hint {
        text-align: center;
        font-size: 13px;
        color: var(--text-secondary);
        padding: 8px;
        margin-bottom: 12px;
        background: #f0f0f0;
        border-radius: 8px;
    }

    .empty-chart {
        text-align: center;
        padding: 40px 20px;
        background: white;
        border-radius: 16px;
        color: var(--text-secondary);
    }

    .empty-chart-icon {
        font-size: 48px;
        margin-bottom: 16px;
    }
    .sort-bar {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-bottom: 16px;
        background: white;
        padding: 10px;
        border-radius: 12px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.03);
    }

    .sort-btn {
        padding: 8px 16px;
        border-radius: 20px;
        border: none;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        background: #f0f0f0;
        color: var(--text-secondary);
    }

    .sort-btn:hover {
        background: #e0e0e0;
    }

    .sort-btn.active {
        background: var(--primary);
        color: white;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="chart-header">
    <div class="chart-tabs">
        <span class="chart-tab active">Недельный</span>
        <a href="{{ route('charts.allTime') }}" class="chart-tab">За всё время</a>
        <!-- <a href="{{ route('charts.valentine') }}" class="chart-tab valentine">💕 14 февраля</a> -->
    </div>
    <h1 class="chart-title">🏆 {{ $chart->name }}</h1>
    <div class="chart-period">
        {{ $chart->starts_at->format('d.m') }} — {{ $chart->ends_at->format('d.m.Y') }}
    </div>
</div>
<div class="prizes-info">
    <div class="prize-item">
        <div class="prize-icon">🥇</div>
        <div class="prize-text">+15 песен</div>
    </div>
    <div class="prize-item">
        <div class="prize-icon">🥈</div>
        <div class="prize-text">+10 песен</div>
    </div>
    <div class="prize-item">
        <div class="prize-icon">🥉</div>
        <div class="prize-text">+5 песен</div>
    </div>
</div>

@if($entries->isEmpty())
    <div class="empty-chart">
        <div class="empty-chart-icon">🎵</div>
        <p>Пока нет песен в чарте</p>
        <p style="font-size:13px; margin-top:8px;">Добавьте свою песню первым!</p>
    </div>
@else
    <div class="sort-bar">
        <button class="sort-btn active" data-sort="mix" onclick="sortEntries('mix')">🎲 Микс</button>
        <button class="sort-btn" data-sort="top" onclick="sortEntries('top')">🔥 Топ</button>
        <button class="sort-btn" data-sort="new" onclick="sortEntries('new')">🕐 Новые</button>
    </div>
    <div class="chart-list" id="chart-list">
        @foreach($entries as $entry)
            @php
                $rank = $entry->rank;
                $rankClass = $rank <= 3 ? 'top-'.$rank : '';
                $isVoted = in_array($entry->id, $votedEntryIds);
                $isOwn = $entry->user_id === $authUser->user_id;
                $audioUrl = ($entry->variant == 2) ? $entry->song->file_path_2 : $entry->song->file_path;
            @endphp
            <div class="chart-entry {{ $rankClass }}" 
                id="entry-{{ $entry->id }}"
                data-rank="{{ $rank }}"
                data-votes="{{ $entry->votes_count }}"
                data-created="{{ $entry->created_at }}"
                data-entry-id="{{ $entry->id }}"
            >
                <div class="position">
                    @if($rank <= 3 && $entry->votes_count > 0)
                        @if($rank == 1) 🥇
                        @elseif($rank == 2) 🥈
                        @elseif($rank == 3) 🥉
                        @endif
                    @elseif($entry->votes_count > 0)
                        #{{ $rank }}
                    @else
                        🆕
                    @endif
                </div>
                
                @if($audioUrl)
                <button class="play-mini-btn" 
                    data-play-track 
                    data-url="{{ $audioUrl }}"
                    data-title="{{ $entry->song->title }}"
                    data-author="{{ $entry->user->first_name ?? 'Автор' }}"
                >
                    <svg class="icon-play" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    <svg class="icon-pause" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                    <div class="spinner icon-loading"></div>
                </button>
                @endif

                <div class="entry-info">
                    @if($isOwn)
                        <a href="{{ route('songs.show', $entry->song_id) }}" class="entry-title">{{ $entry->song->title }}</a>
                    @else
                        <span class="entry-title" style="cursor:default;">{{ $entry->song->title }}</span>
                    @endif
                    @if(request()->admin) ID: {{ $entry->user->user_id }} @endif
                    <div class="entry-author">
                        {{ $entry->user->first_name ?? $entry->user->username ?? 'Автор' }}
                        @if($isOwn) <span style="color: var(--primary);">(вы)</span> @endif
                    </div>
                </div>

                <div style="display: flex; align-items: center;">
                    <button class="fav-mini-btn {{ in_array($entry->song_id, $favoriteSongIds) ? 'active' : '' }}" 
                        onclick="toggleFavorite(this, {{ $entry->song_id }}, {{ $entry->variant ?? 1 }})"
                        title="В избранное"
                    >❤️</button>

                    <button class="info-mini-btn" 
                        onclick="toggleEntryInfo({{ $entry->id }})"
                        title="Информация о треке"
                        id="info-btn-{{ $entry->id }}"
                    >ℹ️</button>

                    <button class="download-mini-btn" 
                        onclick="downloadChartSong(this, {{ $entry->song_id }}, {{ $entry->variant ?? 1 }})"
                        title="Скачать трек"
                    >⬇</button>

                    @if($isOwn)
                        <button class="delete-mini-btn" 
                            onclick="removeFromChart({{ $entry->song_id }})" 
                            title="Убрать из чарта"
                        >🗑</button>
                    @endif
                </div>

                <div class="vote-section">
                    <button class="vote-btn {{ $isVoted ? 'voted' : '' }}" 
                        @if(!$isOwn)
                            onclick="toggleVote(this, {{ $entry->id }}, false)"
                        @else
                            style="cursor: default; opacity: 1; border-color: transparent;" disabled
                        @endif
                    >❤️</button>
                    <span class="vote-count" id="votes-{{ $entry->id }}">{{ $entry->votes_count }}</span>
                </div>
            </div>
            
            <div class="entry-details" id="details-{{ $entry->id }}" data-details-for="{{ $entry->id }}">
                @if($entry->comment)
                    <div class="entry-comment">
                        <div class="entry-comment-label">💬 Комментарий автора:</div>
                        <div class="entry-comment-text">{{ $entry->comment }}</div>
                    </div>
                @endif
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
                    <span class="entry-details-value">{{ $entry->song->created_at->format('d.m.Y') }}</span>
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

<div style="text-align:center; margin-top:30px; display: flex; flex-direction: column; gap: 12px; align-items: center;">
    <a href="{{ route('charts.allTime') }}" style="display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #ffd700 0%, #ffb800 100%); color: #000; padding: 12px 24px; border-radius: 12px; text-decoration: none; font-weight: 600; font-size: 15px; box-shadow: 0 4px 12px rgba(255, 183, 0, 0.3);">
        🏆 Чарт за всё время
    </a>
    <a href="{{ route('charts.archive') }}" style="color:var(--text-secondary); text-decoration:none; font-size:14px;">
        📚 Архив недельных чартов
    </a>
</div>
@endsection

@push('scripts')
<script>
    // Показать/скрыть информацию о треке
    function toggleEntryInfo(entryId) {
        const details = document.getElementById('details-' + entryId);
        const btn = document.getElementById('info-btn-' + entryId);
        const entry = document.getElementById('entry-' + entryId);
        
        // Закрыть все остальные
        document.querySelectorAll('.entry-details.show').forEach(el => {
            if (el.id !== 'details-' + entryId) {
                el.classList.remove('show');
            }
        });
        document.querySelectorAll('.info-mini-btn.active').forEach(el => {
            if (el.id !== 'info-btn-' + entryId) {
                el.classList.remove('active');
            }
        });
        
        // Переключить текущий
        details.classList.toggle('show');
        btn.classList.toggle('active');
    }
    async function downloadChartSong(btn, songId, variant) {
        // Блокируем кнопку, чтобы не нажимали дважды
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

            // Открываем ссылку
            const tg = window.Telegram?.WebApp;
            
            if (tg && tg.initData) {
                // В Mini App — открываем во внешнем браузере
                tg.openLink(data.download_url);
            } else {
                // В обычном браузере
                window.location.href = data.download_url;
            }

        } catch (error) {
            alert('Ошибка: ' + error.message);
        } finally {
            // Возвращаем вид кнопки
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = originalContent;
            }, 1000);
        }
    }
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
    async function removeFromChart(songId) {
        if (!confirm('Вы уверены? Песня будет удалена из чарта, а голоса сброшены.')) return;

        try {
            const response = await fetch('/api/charts/remove-song', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ song_id: songId }),
            });

            const data = await response.json();

            if (response.ok) {
                window.location.reload();
            } else {
                alert(data.error || 'Ошибка');
            }
        } catch (error) {
            alert('Ошибка запроса: ' + error.message);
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
    function sortEntries(mode) {
        // Обновляем активную кнопку
        document.querySelectorAll('.sort-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.sort === mode);
        });

        const list = document.getElementById('chart-list');
        
        // Собираем пары: entry + details
        const entries = [];
        const allEntries = list.querySelectorAll('.chart-entry');
        
        allEntries.forEach(entry => {
            const entryId = entry.dataset.entryId;
            const details = list.querySelector(`[data-details-for="${entryId}"]`);
            entries.push({
                entryEl: entry,
                detailsEl: details,
                rank: parseInt(entry.dataset.rank),
                votes: parseInt(entry.dataset.votes),
                created: entry.dataset.created,
            });
        });

        // Сортируем
        if (mode === 'top') {
            entries.sort((a, b) => {
                if (b.votes !== a.votes) return b.votes - a.votes;
                return a.rank - b.rank;
            });
        } else if (mode === 'new') {
            entries.sort((a, b) => {
                // Новые первыми
                return new Date(b.created) - new Date(a.created);
            });
        } else {
            // Микс — случайный порядок
            for (let i = entries.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [entries[i], entries[j]] = [entries[j], entries[i]];
            }
        }

        // Перестраиваем DOM
        entries.forEach(item => {
            list.appendChild(item.entryEl);
            if (item.detailsEl) {
                list.appendChild(item.detailsEl);
            }
        });

        // Обновляем отображение позиции
        if (mode === 'top') {
            entries.forEach((item, index) => {
                const posEl = item.entryEl.querySelector('.position');
                const pos = index + 1;
                if (item.votes > 0) {
                    if (pos === 1) posEl.textContent = '🥇';
                    else if (pos === 2) posEl.textContent = '🥈';
                    else if (pos === 3) posEl.textContent = '🥉';
                    else posEl.textContent = '#' + pos;
                } else {
                    posEl.textContent = '🆕';
                }
                
                // Обновляем классы
                item.entryEl.classList.remove('top-1', 'top-2', 'top-3');
                if (item.votes > 0 && pos <= 3) {
                    item.entryEl.classList.add('top-' + pos);
                }
            });
        } else if (mode === 'new') {
            entries.forEach((item, index) => {
                const posEl = item.entryEl.querySelector('.position');
                posEl.textContent = '🕐';
                item.entryEl.classList.remove('top-1', 'top-2', 'top-3');
            });
        } else {
            // Микс — показываем реальный ранг
            entries.forEach(item => {
                const posEl = item.entryEl.querySelector('.position');
                const rank = item.rank;
                if (item.votes > 0) {
                    if (rank === 1) posEl.textContent = '🥇';
                    else if (rank === 2) posEl.textContent = '🥈';
                    else if (rank === 3) posEl.textContent = '🥉';
                    else posEl.textContent = '#' + rank;
                } else {
                    posEl.textContent = '🆕';
                }

                item.entryEl.classList.remove('top-1', 'top-2', 'top-3');
                if (item.votes > 0 && rank <= 3) {
                    item.entryEl.classList.add('top-' + rank);
                }
            });
        }
    }
</script>
@endpush