@extends('layouts.app')
@section('title', $song->title . ' — На Репите')

@push('styles')
<style>
    .song-detail-header {
        text-align: center; margin-bottom: 24px;
    }
    .big-cover {
        width: 200px; height: 200px; margin: 0 auto 16px;
        background: linear-gradient(135deg, var(--primary) 0%, #a29bfe 100%);
        border-radius: 20px; display: flex; align-items: center; justify-content: center;
        font-size: 80px; box-shadow: 0 10px 30px rgba(108, 92, 231, 0.3);
    }
    .detail-title { font-size: 24px; font-weight: 700; margin-bottom: 8px; }
    .detail-tags { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; }
    .tag { background: white; padding: 4px 12px; border-radius: 12px; font-size: 13px; color: var(--text-secondary); box-shadow: 0 2px 4px rgba(0,0,0,0.05); }

    .track-row {
        background: white; border-radius: 16px; padding: 16px; margin-bottom: 12px;
        display: flex; align-items: center; gap: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }
    
    .track-play-btn {
        width: 48px; height: 48px; border-radius: 50%;
        background: #f0f0f0; border: none; cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: 0.2s; color: var(--text); flex-shrink: 0;
    }
    .track-play-btn.active { background: var(--primary); color: white; }
    .track-play-btn svg { width: 20px; height: 20px; fill: currentColor; }
    .track-play-btn .icon-pause, .track-play-btn .icon-loading { display: none; }

    .track-info { flex: 1; }
    .track-name { font-weight: 600; font-size: 15px; }
    .track-dl { padding:3px;color: var(--text-secondary); font-size: 13px; text-decoration: none; display: flex; align-items: center; gap: 4px; margin-top: 4px; }

    .track-actions {
        display: flex; gap: 8px; align-items: center;
    }

    .favorite-btn {
        width: 40px; height: 40px;
        border-radius: 50%;
        border: 2px solid var(--border);
        background: white;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
        transition: all 0.2s;
    }
    .favorite-btn:hover {
        border-color: #e74c3c;
        background: #fff5f5;
    }
    .favorite-btn.active {
        border-color: #e74c3c;
        background: #e74c3c;
        color: white;
    }

    .lyrics-box { background: white; padding: 20px; border-radius: 16px; margin-top: 24px; white-space: pre-wrap; font-size: 15px; line-height: 1.6; color: var(--text); }

    /* Блок добавления в чарт */
    .chart-section {
        background: linear-gradient(135deg, #fff9e6 0%, #fff3cd 100%);
        border: 2px solid #ffc107;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 20px;
        text-align: center;
    }
    .chart-section h3 {
        font-size: 16px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .chart-section p {
        font-size: 13px;
        color: var(--text-secondary);
        margin-bottom: 12px;
    }
    .chart-variant-btns {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .chart-variant-btn {
        background: var(--primary);
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .chart-variant-btn:hover {
        background: var(--primary-dark);
    }
    .chart-variant-btn:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .already-in-chart {
        background: #d4edda;
        border: 2px solid #28a745;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 20px;
        text-align: center;
    }
    .already-in-chart a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
    }

    .other-song-in-chart {
        background: #f8f9fa;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 20px;
        text-align: center;
        font-size: 14px;
        color: var(--text-secondary);
    }

    /* Статус генерации */
    .generation-status {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border: 2px solid #2196f3;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        text-align: center;
    }
    .generation-status h3 {
        font-size: 16px;
        margin-bottom: 8px;
        color: #1976d2;
    }
    .generation-status p {
        font-size: 14px;
        color: var(--text-secondary);
        margin-bottom: 12px;
    }
    .generation-spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #e3f2fd;
        border-top: 4px solid #2196f3;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 12px;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .retry-btn {
        background: #2196f3;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .retry-btn:hover {
        background: #1976d2;
    }

    .generation-error {
        background: #ffebee;
        border: 2px solid #f44336;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        text-align: center;
    }
    .generation-error h3 {
        color: #c62828;
    }
    /* Поле комментария для чарта */
    .chart-comment-field {
        margin-bottom: 16px;
    }
    .chart-comment-field textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        resize: vertical;
        min-height: 60px;
        max-height: 120px;
    }
    .chart-comment-field textarea:focus {
        outline: none;
        border-color: var(--primary);
    }

    /* Выбор варианта */
    .chart-variant-select {
        margin-bottom: 16px;
    }

    .chart-variant-select label {
        display: block;
        font-size: 13px;
        color: var(--text-secondary);
        margin-bottom: 8px;
    }


    /* Valentine стили */
    .valentine-section {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe4e6 100%) !important;
        border: 2px solid #fda4af !important;
    }

    .valentine-section h3 {
        color: #be185d;
    }

    .valentine-section p {
        color: #9f1239;
    }

    .valentine-btn {
        background: linear-gradient(135deg, #ec4899 0%, #be185d 100%) !important;
    }

    .valentine-btn:hover {
        background: linear-gradient(135deg, #db2777 0%, #9f1239 100%) !important;
    }

    .valentine-in-chart {
        background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
        border: 2px solid #f9a8d4;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 20px;
        text-align: center;
    }

    .valentine-in-chart p {
        color: #be185d;
        margin-bottom: 8px;
    }

    .valentine-in-chart a {
        color: #9f1239;
        font-weight: 600;
    }

    .valentine-notice {
        background: linear-gradient(135deg, #fff5f5 0%, #ffe4e6 100%);
        border-color: #fda4af;
    }

    .valentine-notice p {
        color: #9f1239;
    }

    #valentine-comment {
        border-color: #fda4af;
    }

    #valentine-comment:focus {
        border-color: #be185d;
    }
    /* Компактные кнопки чартов */
    .chart-buttons-row {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 20px;
    }

    .chart-add-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px 20px;
        border: none;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .chart-add-btn.valentine {
        background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
        color: #be185d;
        border: 2px solid #f9a8d4;
    }

    .chart-add-btn.valentine:hover {
        background: linear-gradient(135deg, #fbcfe8 0%, #f9a8d4 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(236, 72, 153, 0.2);
    }

    .chart-add-btn.weekly {
        background: linear-gradient(135deg, #fff9e6 0%, #fef3c7 100%);
        color: #b45309;
        border: 2px solid #fcd34d;
    }

    .chart-add-btn.weekly:hover {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);
    }

    .chart-status-badge {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 500;
    }

    .chart-status-badge.valentine {
        background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
        color: #be185d;
    }

    .chart-status-badge.weekly {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #047857;
    }

    .chart-status-badge button {
        background: rgba(0,0,0,0.1);
        border: none;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chart-status-badge button:hover {
        background: rgba(0,0,0,0.2);
    }

    .chart-info-hint {
        font-size: 13px;
        color: var(--text-secondary);
        text-align: center;
        padding: 8px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .chart-info-hint a {
        color: var(--primary);
    }

    /* Модальное окно */
    .chart-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 20px;
    }

    .chart-modal-overlay.active {
        display: flex;
    }

    .chart-modal {
        background: white;
        border-radius: 20px;
        max-width: 400px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        animation: modalSlideUp 0.3s ease;
    }

    @keyframes modalSlideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .chart-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        border-bottom: 1px solid var(--border);
    }

    .chart-modal-header h3 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
    }

    .chart-modal-close {
        width: 32px;
        height: 32px;
        border: none;
        background: #f0f0f0;
        border-radius: 50%;
        cursor: pointer;
        font-size: 16px;
    }

    .chart-modal-body {
        padding: 20px;
    }

    .chart-modal-desc {
        font-size: 14px;
        color: var(--text-secondary);
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .chart-modal-section {
        margin-bottom: 20px;
    }

    .chart-modal-section label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 10px;
    }

    .variant-buttons {
        display: flex;
        gap: 10px;
    }

    .variant-btn {
        flex: 1;
        padding: 12px;
        border: 2px solid var(--border);
        background: white;
        border-radius: 10px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
    }

    .variant-btn:hover {
        border-color: var(--primary);
        background: #f8f5ff;
    }

    .variant-btn.active {
        border-color: var(--primary);
        background: var(--primary);
        color: white;
    }

    .chart-modal-section textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid var(--border);
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        resize: vertical;
        min-height: 80px;
        transition: border-color 0.2s;
    }

    .chart-modal-section textarea:focus {
        outline: none;
        border-color: var(--primary);
    }

    .comment-counter {
        text-align: right;
        font-size: 12px;
        color: var(--text-secondary);
        margin-top: 6px;
    }

    .chart-modal-footer {
        display: flex;
        gap: 10px;
        padding: 20px;
        border-top: 1px solid var(--border);
    }

    .chart-modal-cancel {
        flex: 1;
        padding: 12px;
        border: 2px solid var(--border);
        background: white;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .chart-modal-submit {
        flex: 2;
        padding: 12px;
        border: none;
        background: var(--primary);
        color: white;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .chart-modal-submit:hover {
        background: var(--primary-dark, #5a4cdb);
    }

    .chart-modal-submit:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    /* Тема Valentine для модалки */
    .chart-modal.valentine .chart-modal-header {
        background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
    }

    .chart-modal.valentine .chart-modal-header h3 {
        color: #be185d;
    }

    .chart-modal.valentine .chart-modal-submit {
        background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);
    }

    .chart-modal.valentine .variant-btn.active {
        background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);
        border-color: #be185d;
    }

    .editable-title-wrap {
        position: relative;
    }

    .detail-title .edit-icon {
        font-size: 14px;
        opacity: 0;
        transition: opacity 0.2s;
        vertical-align: middle;
    }

    .detail-title:hover .edit-icon {
        opacity: 0.5;
    }

    .detail-title:hover {
        cursor: pointer;
    }

    .edit-title-form {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .title-input {
        width: 100%;
        max-width: 400px;
        padding: 10px 14px;
        border: 2px solid var(--primary);
        border-radius: 10px;
        font-size: 20px;
        font-weight: 700;
        text-align: center;
        font-family: inherit;
        outline: none;
    }

    .title-input:focus {
        border-color: var(--primary-dark, #5a4cdb);
        box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.15);
    }

    .edit-title-buttons {
        display: flex;
        gap: 8px;
    }

    .edit-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }

    .edit-btn.save {
        background: #d1fae5;
        color: #047857;
    }

    .edit-btn.save:hover {
        background: #047857;
        color: white;
    }

    .edit-btn.cancel {
        background: #fee2e2;
        color: #dc2626;
    }

    .edit-btn.cancel:hover {
        background: #dc2626;
        color: white;
    }
    .stem-section {
        margin-top: 16px;
        padding: 16px;
        background: #f8f9fa;
        border-radius: 12px;
        border: 1px solid var(--border);
    }
 
    .stem-section h4 {
        font-size: 14px;
        margin-bottom: 12px;
        color: var(--text);
    }
 
    .stem-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        width: 100%;
        justify-content: center;
    }
 
    .stem-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(108, 92, 231, 0.3);
    }
 
    .stem-btn:disabled {
        background: #ccc;
        cursor: wait;
        transform: none;
        box-shadow: none;
    }
 
    .stem-results {
        display: none;
        margin-top: 12px;
    }
 
    .stem-results.show {
        display: block;
    }
 
    .stem-file {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        background: white;
        border-radius: 8px;
        margin-bottom: 8px;
        border: 1px solid var(--border);
    }
 
    .stem-file-info {
        display: flex;
        align-items: center;
        gap: 8px;
    }
 
    .stem-file-icon {
        font-size: 20px;
    }
 
    .stem-file-name {
        font-size: 13px;
        font-weight: 600;
    }
 
    .stem-file-actions {
        display: flex;
        gap: 8px;
    }
 
    .stem-play-btn {
        padding: 6px 12px;
        border-radius: 8px;
        border: none;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        background: var(--primary, #6c5ce7);
        color: white;
        min-width: 36px;
        text-align: center;
    }
    .stem-play-btn:hover {
        opacity: 0.85;
        transform: scale(1.05);
    }
    .stem-play-btn.active {
        background: #d63031;
    }
 
    .stem-download-btn {
        background: #e0e0e0;
        color: var(--text);
    }
 
    .stem-download-btn:hover {
        background: #ccc;
    }
 
    .stem-error {
        color: #d63031;
        font-size: 13px;
        margin-top: 8px;
    }
 
    .stem-loading-text {
        display: none;
        text-align: center;
        padding: 20px;
        color: var(--text-secondary);
        font-size: 14px;
    }
 
    .stem-loading-text.show {
        display: block;
    }
 
    .stem-loading-spinner {
        width: 32px;
        height: 32px;
        border: 3px solid var(--border);
        border-top-color: var(--primary);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 12px;
    }
 
    @keyframes spin { to { transform: rotate(360deg); } }
</style>
@endpush

@section('content')
<a href="{{ route('songs.index') }}" style="display:inline-flex; align-items:center; gap:6px; color:var(--text-secondary); text-decoration:none; margin-bottom:16px;">
    ← Назад к трекам
</a>

<div class="song-detail-header">
    <div class="big-cover">🎶</div>
    @if($song->user_id === $authUser->user_id)
        <div class="editable-title-wrap">
            <h1 class="detail-title" id="song-title" onclick="startEditTitle()">
                {{ $song->title ?: 'Без названия' }}
                <span class="edit-icon">✏️</span>
            </h1>
            <div class="edit-title-form" id="edit-title-form" style="display:none;">
                <input type="text" id="title-input" class="title-input" value="{{ $song->title }}" maxlength="255">
                <div class="edit-title-buttons">
                    <button class="edit-btn save" onclick="saveTitle()">✓</button>
                    <button class="edit-btn cancel" onclick="cancelEditTitle()">✕</button>
                </div>
            </div>
        </div>
    @else
        <h1 class="detail-title">{{ $song->title ?: 'Без названия' }}</h1>
    @endif
    <div class="detail-tags">
        @if($song->genre) <span class="tag">🎸 {{ $song->genre }}</span> @endif
        @if($song->occasion) <span class="tag">📌 {{ $song->occasion }}</span> @endif
        <span class="tag">📅 {{ $song->created_at->format('d.m.Y') }}</span>
    </div>
</div>

{{-- Если нет файлов, но есть task_id — показываем статус генерации --}}
@if(!$song->file_path && $song->suno_task_id)
    <div class="generation-status" id="generation-status">
        <div class="generation-spinner" id="gen-spinner"></div>
        <h3>⏳ Песня генерируется...</h3>
        <p>Обычно это занимает 1-3 минуты. Страница обновится автоматически.</p>
        <button class="retry-btn" onclick="checkGenerationStatus()" id="retry-btn" style="display:none;">
            Проверить статус
        </button>
    </div>
@elseif(!$song->file_path && !$song->suno_task_id)
    <div class="generation-error">
        <h3>❌ Ошибка генерации</h3>
        <p>К сожалению, что-то пошло не так. Попробуйте создать песню заново.</p>
        <a href="{{ route('generate.create') }}" class="retry-btn" style="display:inline-block; text-decoration:none; margin-top:10px;">
            Создать новую песню
        </a>
    </div>
@endif

{{-- Блок добавления в чарт --}}
{{-- Блок добавления в чарты --}}
{{-- Блок добавления в чарты --}}
@if($song->file_path && $song->user_id === $authUser->user_id)
    <div class="chart-buttons-row">
        {{-- Тематический чарт Valentine --}}
        @if(isset($valentineChart) && $valentineChart && $valentineChart->is_active)
            @if($songInValentineChart)
                <div class="chart-status-badge valentine">
                    <span>💕 В чарте «Песни о любви»</span>
                    <button onclick="removeFromThemeChart({{ $song->id }}, 'valentine')">✕</button>
                </div>
            @elseif(!$userHasOtherSongInValentineChart)
                <button class="chart-add-btn valentine" onclick="openChartModal('valentine')">
                    💕 Добавить в чарт ко Дню влюблённых
                </button>
            @endif
        @endif

        {{-- Недельный чарт --}}
        @if(isset($songInChart) && $songInChart)
            <div class="chart-status-badge weekly">
                <span>🏆 В недельном чарте</span>
                <button onclick="removeFromChart({{ $song->id }})">✕</button>
            </div>
        @elseif(!$userHasOtherSongInChart)
            <button class="chart-add-btn weekly" onclick="openChartModal('weekly')">
                🏆 Добавить в недельный чарт
            </button>
        @endif
    </div>

    {{-- Информация если уже есть песни в чартах --}}
    @if(isset($userHasOtherSongInValentineChart) && $userHasOtherSongInValentineChart && !$songInValentineChart)
        <div class="chart-info-hint">
            💕 У тебя уже есть песня в чарте <a href="{{ route('charts.valentine') }}">«Песни о любви»</a>
        </div>
    @endif
    @if(isset($userHasOtherSongInChart) && $userHasOtherSongInChart && !$songInChart)
        <div class="chart-info-hint">
            🏆 У тебя уже есть песня в <a href="{{ route('charts.index') }}">недельном чарте</a>
        </div>
    @endif
@endif

{{-- Модальное окно добавления в чарт --}}
<div class="chart-modal-overlay" id="chartModal">
    <div class="chart-modal">
        <div class="chart-modal-header">
            <h3 id="chartModalTitle">Добавить в чарт</h3>
            <button class="chart-modal-close" onclick="closeChartModal()">✕</button>
        </div>
        <div class="chart-modal-body">
            <p id="chartModalDesc" class="chart-modal-desc"></p>
            
            <div class="chart-modal-section">
                <label>Выберите вариант песни:</label>
                <div class="variant-buttons" id="modal-variants">
                    @if($song->file_path)
                        <button type="button" class="variant-btn active" data-variant="1" onclick="selectModalVariant(1)">
                            ▶ Вариант 1
                        </button>
                    @endif
                    @if($song->file_path_2)
                        <button type="button" class="variant-btn" data-variant="2" onclick="selectModalVariant(2)">
                            ▶ Вариант 2
                        </button>
                    @endif
                </div>
            </div>
            
            <div class="chart-modal-section">
                <label id="commentLabel">Комментарий (необязательно):</label>
                <textarea 
                    id="modal-comment" 
                    placeholder="Расскажите историю этой песни..."
                    maxlength="500"
                ></textarea>
                <div class="comment-counter"><span id="modal-comment-length">0</span>/500</div>
            </div>
        </div>
        <div class="chart-modal-footer">
            <button class="chart-modal-cancel" onclick="closeChartModal()">Отмена</button>
            <button class="chart-modal-submit" id="chartModalSubmit" onclick="submitToChart()">
                Добавить
            </button>
        </div>
    </div>
</div>

<div class="tracks-list">
    @if($song->file_path)
    <div class="track-row">
        <button class="track-play-btn" 
            data-play-track 
            data-url="{{ $song->file_path }}"
            data-title="{{ $song->title }} (Вариант 1)"
            data-author="Вариант 1"
        >
            <svg class="icon-play" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            <svg class="icon-pause" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
            <div class="spinner icon-loading" style="border-color: rgba(0,0,0,0.2); border-top-color: currentColor;"></div>
        </button>
        <div class="track-info">
            <div class="track-name">Вариант 1</div>
            <button id="dl-btn-1" onclick="downloadSong({{ $song->id }}, 1)" class="track-dl">⬇ Скачать</button>
            <!-- <a href="{{ $song->file_path }}" download class="track-dl">⬇ Скачать</a> -->
        </div>
        <div class="track-actions">
            <button 
                class="favorite-btn {{ in_array($song->id . '_1', $favoriteVariants ?? []) ? 'active' : '' }}" 
                onclick="toggleFavorite({{ $song->id }}, 1)"
                data-variant="1"
                title="Добавить в избранное"
            >
                ❤️
            </button>
        </div>
    </div>
    @endif
    @if($song->file_path)
    <div class="stem-section" id="stem-section-1">
        <h4>✂️ Разделить минус и голос (Вариант 1)</h4>
     
        @if($song->instrumental_url_1)
            {{-- Готово --}}
            <div class="stem-results show" id="stem-results-1">
                <div class="stem-file">
                    <div class="stem-file-info">
                        <span class="stem-file-icon">🎹</span>
                        <span class="stem-file-name">Минусовка</span>
                    </div>
                    <div class="stem-file-actions">
                        <button class="stem-play-btn" data-play-track data-url="{{ $song->instrumental_url_1 }}" data-title="{{ $song->title }} (Instrumental)" data-author="На Репите">▶</button>
                        <a href="{{ $song->instrumental_url_1 }}" download class="stem-download-btn">⬇</a>
                    </div>
                </div>
                @if($song->vocal_url_1)
                <div class="stem-file">
                    <div class="stem-file-info">
                        <span class="stem-file-icon">🎤</span>
                        <span class="stem-file-name">Чистый голос</span>
                    </div>
                    <div class="stem-file-actions">
                        <button class="stem-play-btn" data-play-track data-url="{{ $song->vocal_url_1 }}" data-title="{{ $song->title }} (Vocals)" data-author="На Репите">▶</button>
                        <a href="{{ $song->vocal_url_1 }}" download class="stem-download-btn">⬇</a>
                    </div>
                </div>
                @endif
            </div>
     
        @elseif($song->stem_task_id_1)
            {{-- В процессе --}}
            <div class="stem-loading-text show" id="stem-loading-1">
                <div class="stem-loading-spinner"></div>
                <div>Разделение уже запущено...</div>
                <div style="font-size:12px; margin-top:4px;">Обновите страницу через 1-2 минуты</div>
            </div>
            <button class="stem-btn" id="stem-btn-1" onclick="startStemSeparation({{ $song->id }}, 1)" style="margin-top:12px; background:#888; font-size:13px;">
                🔄 Проверить статус
            </button>
            <div class="stem-results" id="stem-results-1"></div>
            <div class="stem-error" id="stem-error-1"></div>
     
        @else
            {{-- Не запущено --}}
            <button class="stem-btn" id="stem-btn-1" onclick="startStemSeparation({{ $song->id }}, 1)">
                ✂️ Разделить на минус и голос
            </button>
            <div class="stem-loading-text" id="stem-loading-1">
                <div class="stem-loading-spinner"></div>
                <div>Разделяю трек...</div>
                <div style="font-size:12px; margin-top:4px;">Это займёт 1-3 минуты, не закрывайте страницу</div>
            </div>
            <div class="stem-results" id="stem-results-1"></div>
            <div class="stem-error" id="stem-error-1"></div>
        @endif
    </div>
    @endif

    @if($song->file_path_2)
    <div class="track-row">
        <button class="track-play-btn" 
            data-play-track 
            data-url="{{ $song->file_path_2 }}"
            data-title="{{ $song->title }} (Вариант 2)"
            data-author="Вариант 2"
        >
            <svg class="icon-play" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            <svg class="icon-pause" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
            <div class="spinner icon-loading" style="border-color: rgba(0,0,0,0.2); border-top-color: currentColor;"></div>
        </button>
        <div class="track-info">
            <div class="track-name">Вариант 2</div>
            <button id="dl-btn-2" onclick="downloadSong({{ $song->id }}, 2)" class="track-dl">⬇ Скачать</button>
            <!-- <a href="{{ $song->file_path_2 }}" download class="track-dl">⬇ Скачать</a> -->
        </div>
        <div class="track-actions">
            <button 
                class="favorite-btn {{ in_array($song->id . '_2', $favoriteVariants ?? []) ? 'active' : '' }}" 
                onclick="toggleFavorite({{ $song->id }}, 2)"
                data-variant="2"
                title="Добавить в избранное"
            >
                ❤️
            </button>
        </div>
    </div>
    @endif

    @if($song->file_path_2)
    <div class="stem-section" id="stem-section-2">
        <h4>✂️ Разделить минус и голос (Вариант 2)</h4>
     
        @if($song->instrumental_url_2)
            <div class="stem-results show" id="stem-results-2">
                <div class="stem-file">
                    <div class="stem-file-info">
                        <span class="stem-file-icon">🎹</span>
                        <span class="stem-file-name">Минусовка</span>
                    </div>
                    <div class="stem-file-actions">
                        <button class="stem-play-btn" data-play-track data-url="{{ $song->instrumental_url_2 }}" data-title="{{ $song->title }} (Instrumental v2)" data-author="На Репите">▶</button>
                        <a href="{{ $song->instrumental_url_2 }}" download class="stem-download-btn">⬇</a>
                    </div>
                </div>
                @if($song->vocal_url_2)
                <div class="stem-file">
                    <div class="stem-file-info">
                        <span class="stem-file-icon">🎤</span>
                        <span class="stem-file-name">Чистый голос</span>
                    </div>
                    <div class="stem-file-actions">
                        <button class="stem-play-btn" data-play-track data-url="{{ $song->vocal_url_2 }}" data-title="{{ $song->title }} (Vocals v2)" data-author="На Репите">▶</button>
                        <a href="{{ $song->vocal_url_2 }}" download class="stem-download-btn">⬇</a>
                    </div>
                </div>
                @endif
            </div>
     
        @elseif($song->stem_task_id_2)
            <div class="stem-loading-text show" id="stem-loading-2">
                <div class="stem-loading-spinner"></div>
                <div>Разделение уже запущено...</div>
                <div style="font-size:12px; margin-top:4px;">Обновите страницу через 1-2 минуты</div>
            </div>
            <button class="stem-btn" id="stem-btn-2" onclick="startStemSeparation({{ $song->id }}, 2)" style="margin-top:12px; background:#888; font-size:13px;">
                🔄 Проверить статус
            </button>
            <div class="stem-results" id="stem-results-2"></div>
            <div class="stem-error" id="stem-error-2"></div>
     
        @else
            <button class="stem-btn" id="stem-btn-2" onclick="startStemSeparation({{ $song->id }}, 2)">
                ✂️ Разделить на минус и голос
            </button>
            <div class="stem-loading-text" id="stem-loading-2">
                <div class="stem-loading-spinner"></div>
                <div>Разделяю трек...</div>
                <div style="font-size:12px; margin-top:4px;">Это займёт 1-3 минуты, не закрывайте страницу</div>
            </div>
            <div class="stem-results" id="stem-results-2"></div>
            <div class="stem-error" id="stem-error-2"></div>
        @endif
    </div>
    @endif

</div>

@if($song->lyrics)
<div class="lyrics-box">
    <h3 style="font-size:16px; margin-bottom:10px; font-weight:700;">Текст песни</h3>
    {{ $song->lyrics }}
</div>
@endif
@if($song->user_id === $authUser->user_id)
<div style="text-align:center; margin-top:24px; padding-top:24px; border-top:1px solid var(--border);">
    <button onclick="deleteSong({{ $song->id }})" style="background:#fee2e2; color:#dc2626; border:none; padding:12px 24px; border-radius:10px; font-size:14px; font-weight:600; cursor:pointer;">
        🗑 Удалить трек
    </button>
</div>
@endif
@endsection

@push('scripts')
<script>
    let currentChartType = null;
    let selectedVariant = 1;
    const songId = {{ $song->id }};

    // Открыть модалку
    function openChartModal(chartType) {
        currentChartType = chartType;
        selectedVariant = 1;
        
        const modal = document.getElementById('chartModal');
        const modalEl = modal.querySelector('.chart-modal');
        const title = document.getElementById('chartModalTitle');
        const desc = document.getElementById('chartModalDesc');
        const submitBtn = document.getElementById('chartModalSubmit');
        const commentLabel = document.getElementById('commentLabel');
        const comment = document.getElementById('modal-comment');
        
        // Сброс
        comment.value = '';
        document.getElementById('modal-comment-length').textContent = '0';
        document.querySelectorAll('#modal-variants .variant-btn').forEach((btn, i) => {
            btn.classList.toggle('active', i === 0);
        });
        
        // Настройка под тип чарта
        modalEl.classList.remove('valentine');
        
        if (chartType === 'valentine') {
            modalEl.classList.add('valentine');
            title.textContent = '💕 Песни о любви';
            desc.textContent = 'Поделись своей историей любви — победители получат призы 14 февраля!';
            submitBtn.textContent = '💕 Добавить в чарт';
            commentLabel.textContent = '💌 История песни:';
            comment.placeholder = 'Расскажите историю этой песни...\nНапример: Написал для своей девушки на годовщину';
        } else {
            title.textContent = '🏆 Недельный чарт';
            desc.textContent = 'Участвуйте в еженедельном соревновании. Топ-3 получают призы!';
            submitBtn.textContent = '🏆 Добавить в чарт';
            commentLabel.textContent = 'Комментарий (необязательно):';
            comment.placeholder = 'Расскажите о песне...\nНапример: Посвящается маме на день рождения';
        }
        
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Закрыть модалку
    function closeChartModal() {
        document.getElementById('chartModal').classList.remove('active');
        document.body.style.overflow = '';
        currentChartType = null;
    }

    async function deleteSong(songId) {
        if (!confirm('Удалить трек?')) return;

        try {
            const response = await fetch(`/api/songs/${songId}/delete`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
            });

            const data = await response.json();

            if (response.ok && data.success) {
                alert('Трек удалён');
                window.location.href = '/songs';
            } else {
                alert(data.error || 'Ошибка при удалении');
            }
        } catch (error) {
            alert('Ошибка: ' + error.message);
        }
    }
    // Закрыть по клику на оверлей
    document.getElementById('chartModal').addEventListener('click', function(e) {
        if (e.target === this) closeChartModal();
    });

    // Закрыть по Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeChartModal();
    });

    // Выбор варианта
    function selectModalVariant(variant) {
        selectedVariant = variant;
        document.querySelectorAll('#modal-variants .variant-btn').forEach(btn => {
            btn.classList.toggle('active', parseInt(btn.dataset.variant) === variant);
        });
    }

    // Счётчик символов
    document.getElementById('modal-comment').addEventListener('input', function() {
        document.getElementById('modal-comment-length').textContent = this.value.length;
    });

    // Отправка
    async function submitToChart() {
        const comment = document.getElementById('modal-comment').value;
        const btn = document.getElementById('chartModalSubmit');
        const originalText = btn.textContent;
        
        btn.disabled = true;
        btn.textContent = 'Добавляю...';

        try {
            let url, body;
            
            if (currentChartType === 'valentine') {
                url = '/api/charts/theme/add-song';
                body = { song_id: songId, theme: 'valentine', variant: selectedVariant, comment };
            } else {
                url = '/api/charts/add-song';
                body = { song_id: songId, variant: selectedVariant, comment };
            }

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify(body),
            });

            const data = await response.json();

            if (response.ok) {
                closeChartModal();
                alert((currentChartType === 'valentine' ? '💕 ' : '🎉 ') + data.message);
                window.location.reload();
            } else {
                alert('❌ ' + (data.error || 'Ошибка'));
                btn.disabled = false;
                btn.textContent = originalText;
            }
        } catch (error) {
            alert('Ошибка: ' + error.message);
            btn.disabled = false;
            btn.textContent = originalText;
        }
    }

    // Удаление из тематического чарта
    async function removeFromThemeChart(songId, theme) {
        if (!confirm('Убрать песню из чарта? Все голоса будут потеряны.')) return;

        try {
            const response = await fetch('/api/charts/theme/remove-song', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ song_id: songId, theme: theme }),
            });

            if ((await response.json()).success || response.ok) {
                window.location.reload();
            }
        } catch (error) {
            alert('Ошибка: ' + error.message);
        }
    }

    // Удаление из недельного чарта
    async function removeFromChart(songId) {
        if (!confirm('Убрать песню из чарта? Все голоса будут потеряны.')) return;

        try {
            const response = await fetch('/api/charts/remove-song', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ song_id: songId }),
            });

            if ((await response.json()).success || response.ok) {
                window.location.reload();
            }
        } catch (error) {
            alert('Ошибка: ' + error.message);
        }
    }

    // Скачивание
    async function downloadSong(songId, variant) {
        const btn = document.getElementById(`dl-btn-${variant}`);
        const originalText = btn.textContent;
        btn.textContent = '⏳';
        btn.disabled = true;

        try {
            const response = await fetch(`/songs/${songId}/download/${variant}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            });
            const data = await response.json();

            if (data.success) {
                const tg = window.Telegram?.WebApp;
                tg ? tg.openLink(data.download_url) : (window.location.href = data.download_url);
            } else {
                alert(data.error || 'Ошибка');
            }
        } catch (error) {
            alert('Ошибка: ' + error.message);
        } finally {
            btn.textContent = originalText;
            btn.disabled = false;
        }
    }

    // Избранное
    async function toggleFavorite(songId, variant) {
        const btn = document.querySelector(`.favorite-btn[data-variant="${variant}"]`);
        try {
            const response = await fetch('/api/favorites/toggle', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ song_id: songId, variant }),
            });
            if ((await response.json()).success || response.ok) {
                btn.classList.toggle('active');
            }
        } catch (error) {
            alert('Ошибка: ' + error.message);
        }
    }

    function startEditTitle() {
        document.getElementById('song-title').style.display = 'none';
        document.getElementById('edit-title-form').style.display = 'flex';
        const input = document.getElementById('title-input');
        input.focus();
        input.select();
    }

    function cancelEditTitle() {
        document.getElementById('edit-title-form').style.display = 'none';
        document.getElementById('song-title').style.display = '';
    }

    // Сохранение по Enter, отмена по Escape
    document.getElementById('title-input')?.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            saveTitle();
        }
        if (e.key === 'Escape') {
            cancelEditTitle();
        }
    });

    async function saveTitle() {
        const input = document.getElementById('title-input');
        const newTitle = input.value.trim();

        if (!newTitle) {
            alert('Название не может быть пустым');
            return;
        }

        try {
            const response = await fetch(`/api/songs/${songId}/update-title`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ title: newTitle }),
            });

            const data = await response.json();

            if (response.ok && data.success) {
                document.getElementById('song-title').childNodes[0].textContent = data.title + ' ';
                cancelEditTitle();
            } else {
                alert(data.error || 'Ошибка при сохранении');
            }
        } catch (error) {
            alert('Ошибка: ' + error.message);
        }
    }
    const stemRunning = {};
 
    async function startStemSeparation(songId, variant) {
        if (stemRunning[variant]) return;
        stemRunning[variant] = true;
     
        const btn = document.getElementById(`stem-btn-${variant}`);
        const loading = document.getElementById(`stem-loading-${variant}`);
        const results = document.getElementById(`stem-results-${variant}`);
        const errorEl = document.getElementById(`stem-error-${variant}`);
     
        btn.style.display = 'none';
        loading.classList.add('show');
        if (errorEl) errorEl.textContent = '';
     
        try {
            const response = await fetch('/api/stems/separate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                credentials: 'same-origin',
                body: JSON.stringify({ song_id: songId, variant: variant }),
            });
     
            const data = await response.json();
            loading.classList.remove('show');
     
            if (!response.ok || !data.success) {
                throw new Error(data.error || 'Ошибка разделения');
            }
     
            const title = document.querySelector('.song-title, h1, h2')?.textContent?.trim() || 'Трек';
            let html = '';
     
            if (data.instrumental_url) {
                html += `<div class="stem-file">
                    <div class="stem-file-info">
                        <span class="stem-file-icon">🎹</span>
                        <span class="stem-file-name">Минусовка</span>
                    </div>
                    <div class="stem-file-actions">
                        <button class="stem-play-btn" 
                            data-play-track
                            data-url="${data.instrumental_url}" 
                            data-title="${title} (Instrumental)" 
                            data-author="На Репите">▶</button>
                        <a href="${data.instrumental_url}" download class="stem-download-btn">⬇</a>
                    </div>
                </div>`;
            }
            if (data.vocal_url) {
                html += `<div class="stem-file">
                    <div class="stem-file-info">
                        <span class="stem-file-icon">🎤</span>
                        <span class="stem-file-name">Чистый голос</span>
                    </div>
                    <div class="stem-file-actions">
                        <button class="stem-play-btn" 
                            data-play-track
                            data-url="${data.vocal_url}" 
                            data-title="${title} (Vocals)" 
                            data-author="На Репите">▶</button>
                        <a href="${data.vocal_url}" download class="stem-download-btn">⬇</a>
                    </div>
                </div>`;
            }
     
            results.innerHTML = html;
            results.classList.add('show');
     
            // Переинициализация play-кнопок
            reinitStemPlayButtons(results);
     
        } catch (error) {
            loading.classList.remove('show');
            btn.style.display = '';
            if (errorEl) errorEl.textContent = '❌ ' + error.message;
        } finally {
            stemRunning[variant] = false;
        }
    }
     

    function reinitStemPlayButtons(container) {
        if (!container) return;
     
        container.querySelectorAll('[data-play-track]').forEach(btn => {
            // Убираем старый слушатель (если был)
            btn.removeEventListener('click', btn._stemHandler);
     
            btn._stemHandler = function () {
                handleStemPlay(this);
            };
     
            btn.addEventListener('click', btn._stemHandler);
        });
    }
    let stemAudio = null;
    let stemActiveBtn = null;
     
    function handleStemPlay(btn) {
        const url = btn.dataset.url;
        const title = btn.dataset.title || '';
        const author = btn.dataset.author || '';
     
        if (typeof window.playTrack === 'function') {
            window.playTrack(url, title, author);
            return;
        }
     
        if (typeof window.globalPlayer !== 'undefined' && typeof window.globalPlayer.play === 'function') {
            window.globalPlayer.play(url, title, author);
            return;
        }
     
        if (!stemAudio) {
            stemAudio = new Audio();
            stemAudio.addEventListener('ended', () => {
                resetStemBtnState(stemActiveBtn);
                stemActiveBtn = null;
            });
            stemAudio.addEventListener('error', () => {
                resetStemBtnState(stemActiveBtn);
                stemActiveBtn = null;
            });
        }
     
        // Если нажали на ту же кнопку — пауза
        if (stemActiveBtn === btn && !stemAudio.paused) {
            stemAudio.pause();
            resetStemBtnState(btn);
            return;
        }
     
        if (stemActiveBtn && stemActiveBtn !== btn) {
            resetStemBtnState(stemActiveBtn);
        }
     
        stemActiveBtn = btn;
     
        if (stemAudio.src === url && stemAudio.currentTime > 0) {
            stemAudio.play();
            setStemBtnPlaying(btn);
            return;
        }
     
        // Новый трек
        setStemBtnLoading(btn);
        stemAudio.src = url;
        stemAudio.load();
     
        stemAudio.oncanplay = function () {
            stemAudio.oncanplay = null;
            stemAudio.play();
            setStemBtnPlaying(btn);
        };
    }
     
    function setStemBtnPlaying(btn) {
        btn.textContent = '⏸';
        btn.classList.add('active');
    }
     
    function setStemBtnLoading(btn) {
        btn.textContent = '⏳';
        btn.classList.add('active');
    }
     
    function resetStemBtnState(btn) {
        if (!btn) return;
        btn.textContent = '▶';
        btn.classList.remove('active');
    }
     
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.stem-section').forEach(section => {
            reinitStemPlayButtons(section);
        });
    });

    @if(!$song->file_path && $song->suno_task_id)
    let checkCount = 0;
    async function checkGenerationStatus() {
        try {
            const response = await fetch('/api/generate/status?task_id={{ $song->suno_task_id }}&song_id={{ $song->id }}', {
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            });
            const data = await response.json();
            if (data.status === 'completed') window.location.reload();
            else if (data.status !== 'failed' && ++checkCount < 60) setTimeout(checkGenerationStatus, 5000);
        } catch (e) {
            if (++checkCount < 60) setTimeout(checkGenerationStatus, 5000);
        }
    }
    setTimeout(checkGenerationStatus, 3000);


    @endif
</script>
@endpush