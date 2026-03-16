@extends('layouts.app')

@section('title', 'Все треки — На Репите')

@push('styles')
<style>
    .songs-grid {
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); 
        gap: 16px;
    }
    
    .song-card {
        background: white; 
        border-radius: 16px; 
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
        transition: transform 0.2s;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .song-card:hover { 
        transform: translateY(-4px); 
    }
    
    .song-cover {
        aspect-ratio: 1;
        background: linear-gradient(135deg, #a8c0ff 0%, #3f2b96 100%);
        position: relative;
        display: flex; 
        align-items: center; 
        justify-content: center;
        font-size: 40px;
    }

    .song-info { 
        padding: 12px; 
    }
    .song-title { 
        font-weight: 600; 
        font-size: 14px; 
        margin-bottom: 4px; 
        white-space: nowrap; 
        overflow: hidden; 
        text-overflow: ellipsis; 
    }
    .song-date { 
        font-size: 12px; 
        color: var(--text-secondary); 
    }
    
    .pagination { 
        display: flex; 
        justify-content: center; 
        gap: 8px; 
        margin-top: 24px; 
    }
    .pagination a, .pagination span { 
        padding: 8px 14px; 
        background: white; 
        border-radius: 8px; 
        text-decoration: none; 
        color: var(--text); 
        font-size: 14px; 
    }
    .pagination .active span { 
        background: var(--primary); 
        color: white; 
    }

    /* Бейдж участия в чарте */
    .chart-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: #ffc107;
        color: #000;
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 8px;
        font-weight: 600;
    }
    ul li {
        list-style: none;
    }
    .song-card-wrapper {
        position: relative;
    }

    .song-delete-btn {
        position: absolute;
        top: 8px;
        left: 8px;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(220, 38, 38, 0.85);
        border: none;
        cursor: pointer;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.2s;
        z-index: 2;
    }

    .song-card-wrapper:hover .song-delete-btn,
    .song-card-wrapper:active .song-delete-btn {
        opacity: 1;
    }

    /* На мобильных всегда показываем */
    @media (max-width: 768px) {
        .song-delete-btn {
            opacity: 0.7;
        }
    }
</style>
@endpush

@section('content')
    <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 20px;">🎵 Все мои треки</h2>
    
    @if($songs->count() > 0)
        <div class="songs-grid">
            @foreach($songs as $song)
                <div class="song-card-wrapper">
                    <a href="{{ route('songs.show', $song->id) }}" class="song-card">
                        <div class="song-cover">
                            🎶
                            @if(isset($chartSongIds) && in_array($song->id, $chartSongIds))
                                <span class="chart-badge">В чарте</span>
                            @endif
                        </div>
                        <div class="song-info">
                            <div class="song-title">
                                {{ $song->title ?: 'Без названия' }}
                            </div>
                            <div class="song-date">
                                {{ $song->created_at->timezone('Asia/Irkutsk')->format('d.m.Y') }}
                            </div>
                        </div>
                    </a>
                    <button class="song-delete-btn" onclick="deleteSong(event, {{ $song->id }})" title="Удалить трек">🗑</button>
                </div>
            @endforeach
        </div>

        <div class="pagination">
            {{ $songs->links('pagination::bootstrap-4') }}
        </div>
    @else
        <div style="text-align: center; padding: 40px; background: white; border-radius: 16px;">
            <h3>Пока нет треков</h3>
            <p style="color:#666; margin-top: 10px;">Создай свой первый хит!</p>
            <a href="{{ route('generate.create') }}" style="display: inline-block; margin-top: 15px; background: var(--primary); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">
                Создать песню
            </a>
        </div>
    @endif
@endsection

@push('scripts')
<script>
async function deleteSong(event, songId) {
    event.preventDefault();
    event.stopPropagation();
    
    if (!confirm('Удалить трек?')) return;

    try {
        const response = await fetch(`/api/songs/${songId}/delete`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
        });

        const data = await response.json();

        if (response.ok && data.success) {
            // Убираем карточку из DOM
            event.target.closest('.song-card-wrapper').remove();
        } else {
            alert(data.error || 'Ошибка при удалении');
        }
    } catch (error) {
        alert('Ошибка: ' + error.message);
    }
}
</script>
@endpush