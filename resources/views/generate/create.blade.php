@extends('layouts.app')

@section('title', 'Создать песню — На Репите')

@push('styles')
<style>
    .generate-container { max-width: 700px; margin: 0 auto; }
    .step { display: none; }
    .step.active { display: block; }
    .form-group { margin-bottom: 20px; }
    .form-label { display: block; font-weight: 600; margin-bottom: 8px; color: var(--text); }
    .form-input, .form-textarea, .form-select { width: 100%; padding: 14px 16px; border: 2px solid var(--border); border-radius: 12px; font-size: 16px; transition: border-color 0.2s; background: white; }
    .form-input:focus, .form-textarea:focus, .form-select:focus { outline: none; border-color: var(--primary); }
    .form-textarea { min-height: 120px; resize: vertical; }
    .options-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px; }
    .option-btn { padding: 12px 16px; border: 2px solid var(--border); border-radius: 12px; background: white; cursor: pointer; font-size: 14px; text-align: center; transition: all 0.2s; }
    .option-btn:hover { border-color: var(--primary); }
    .option-btn.selected { border-color: var(--primary); background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; }
    .language-options { display: flex; flex-wrap: wrap; gap: 10px; }
    .language-btn { padding: 10px 20px; border: 2px solid var(--border); border-radius: 10px; background: white; cursor: pointer; font-size: 14px; transition: all 0.2s; }
    .language-btn:hover { border-color: var(--primary); }
    .language-btn.selected { border-color: var(--primary); background: var(--primary); color: white; }
    .lyrics-preview { background: #f8f9fa; border-radius: 12px; padding: 20px; white-space: pre-wrap; font-family: inherit; line-height: 1.6; max-height: 400px; overflow-y: auto; min-height: 200px; }
    .lyrics-preview[contenteditable="true"]:focus { outline: 2px solid var(--primary); }
    .translate-row { display: flex; gap: 8px; align-items: center; margin-top: 12px; padding: 12px; background: #f0f4ff; border-radius: 10px; }
    .translate-row select { flex: 1; padding: 10px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px; }
    .gender-options { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .gender-btn { padding: 16px; border: 2px solid var(--border); border-radius: 12px; background: white; cursor: pointer; text-align: center; transition: all 0.2s; }
    .gender-btn:hover { border-color: var(--primary); }
    .gender-btn.selected { border-color: var(--primary); background: var(--primary); color: white; }
    .gender-btn .icon { font-size: 32px; display: block; margin-bottom: 8px; }
    .gender-btn .sublabel { font-size: 11px; opacity: 0.7; margin-top: 4px; }
    .progress-container { text-align: center; padding: 40px 20px; }
    .progress-spinner { width: 80px; height: 80px; border: 4px solid var(--border); border-top-color: var(--primary); border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 20px; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .progress-text { font-size: 18px; font-weight: 600; margin-bottom: 8px; }
    .progress-subtext { color: var(--text-secondary); }
    .btn-block { width: 100%; padding: 16px; font-size: 16px; }
    .btn-back { background: none; border: none; color: var(--text-secondary); cursor: pointer; font-size: 14px; margin-bottom: 20px; padding: 0; }
    .btn-back:hover { color: var(--text); }
    .error-message { background: #ffe6e6; color: #d63031; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; }
    .success-result { text-align: center; }
    .success-icon { font-size: 64px; margin-bottom: 16px; }
    .artists-grid { display: flex; flex-wrap: wrap; gap: 8px; max-height: 300px; overflow-y: auto; padding: 4px; }
    .artist-chip { padding: 8px 14px; border: 2px solid var(--border); border-radius: 20px; background: white; cursor: pointer; font-size: 13px; transition: all 0.2s; white-space: nowrap; }
    .artist-chip:hover { border-color: var(--primary); background: #f0f4ff; }
    .artist-chip.selected { border-color: var(--primary); background: var(--primary); color: white; }
    .artist-custom-group { padding: 12px; background: #f8f9fa; border-radius: 10px; }
    .artist-custom-group .form-label { font-size: 13px; margin-bottom: 6px; }
    .step-subtitle { color: var(--text-secondary); margin-bottom: 20px; font-size: 14px; }
    .btn-secondary { background: #f0f0f0; color: var(--text); border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-size: 14px; }
    .btn-secondary:hover { background: #e0e0e0; }
    .btn-secondary:disabled { opacity: 0.5; cursor: not-allowed; }
    .loading-inline { display: inline-block; width: 16px; height: 16px; border: 2px solid #ccc; border-top-color: var(--primary); border-radius: 50%; animation: spin 0.8s linear infinite; margin-right: 8px; vertical-align: middle; }
    .feedback-row { display: flex; gap: 8px; margin-top: 12px; }
    .feedback-row input { flex: 1; }
    .duet-warning { background: #fff3cd; color: #856404; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-top: 12px; display: none; }
</style>
@endpush

@section('content')
<div class="generate-container">
    <div class="card">
        <div id="error-container" style="display: none;">
            <div class="error-message" id="error-message"></div>
        </div>

        <!-- Шаг 1: Язык -->
        <div class="step active" id="step-language">
            <h2 class="card-title">🌍 На каком языке песня?</h2>
            <div class="language-options" id="language-options">
                @foreach($languages as $code => $name)
                    <button type="button" class="language-btn {{ $code === 'ru' ? 'selected' : '' }}" data-value="{{ $code }}">
                        @if($code === 'ru') 🇷🇺 Русский @elseif($code === 'en') 🇬🇧 English @elseif($code === 'de') 🇩🇪 Deutsch @elseif($code === 'es') 🇪🇸 Español @elseif($code === 'fr') 🇫🇷 Français @elseif($code === 'it') 🇮🇹 Italiano @endif
                    </button>
                @endforeach
            </div>
            <button type="button" class="btn btn-primary btn-block" style="margin-top: 20px;" onclick="confirmLanguage()">Далее →</button>
        </div>

        <!-- Шаг 2: Повод -->
        <div class="step" id="step-occasion">
            <button type="button" class="btn-back" onclick="goToStep('language')">← Назад</button>
            <h2 class="card-title">🎯 Выбери повод</h2>
            <div class="options-grid" id="occasion-options">
                @foreach($occasions as $key => $label)
                    <button type="button" class="option-btn" data-value="{{ $key }}">{{ $label }}</button>
                @endforeach
            </div>
            <div class="form-group" id="custom-occasion-group" style="display: none; margin-top: 16px;">
                <input type="text" class="form-input" id="custom-occasion" placeholder="Введи свой вариант...">
                <button type="button" class="btn btn-primary btn-block" style="margin-top: 12px;" onclick="submitCustomOccasion()">Продолжить</button>
            </div>
        </div>

        <!-- Шаг 3: Жанр -->
        <div class="step" id="step-genre">
            <button type="button" class="btn-back" onclick="goToStep('occasion')">← Назад</button>
            <h2 class="card-title">🎵 Выбери жанр</h2>
            <div class="options-grid" id="genre-options">
                @foreach($genres as $key => $label)
                    <button type="button" class="option-btn" data-value="{{ $key }}">{{ $label }}</button>
                @endforeach
            </div>
            <div class="form-group" id="custom-genre-group" style="display: none; margin-top: 16px;">
                <input type="text" class="form-input" id="custom-genre" placeholder="Введи свой жанр...">
                <button type="button" class="btn btn-primary btn-block" style="margin-top: 12px;" onclick="submitCustomGenre()">Продолжить</button>
            </div>
        </div>

        <!-- Шаг 3.5: Артист -->
        <div class="step" id="step-artist">
            <button type="button" class="btn-back" onclick="goToStep('genre')">← Назад</button>
            <h2 class="card-title">🎤 Выбери артиста для вдохновения</h2>
            <p class="step-subtitle">ИИ постарается передать стиль и вайб выбранного артиста</p>
            <div class="artists-grid" id="artists-grid"></div>
            <div class="artist-custom-group" style="margin-top: 16px;">
                <label class="form-label">Или введи своего артиста:</label>
                <input type="text" class="form-input" id="custom-artist" placeholder="Например: Imagine Dragons, Макс Корж...">
            </div>
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="button" class="btn btn-secondary" style="flex: 1;" onclick="skipArtist()">Пропустить</button>
                <button type="button" class="btn btn-primary" style="flex: 2;" onclick="confirmArtist()">Далее →</button>
            </div>
        </div>

        <!-- Шаг 4: Голос (ПЕРЕД описанием, как в боте) -->
        <div class="step" id="step-voice-gender">
            <button type="button" class="btn-back" onclick="goToStep('artist')">← Назад</button>
            <h2 class="card-title">🎤 Выбери голос для песни</h2>
            <div class="gender-options">
                <button type="button" class="gender-btn" data-value="m">
                    <span class="icon">👨</span>
                    <span>Мужской</span>
                    <div class="sublabel">Сольный мужской вокал</div>
                </button>
                <button type="button" class="gender-btn" data-value="f">
                    <span class="icon">👩</span>
                    <span>Женский</span>
                    <div class="sublabel">Сольный женский вокал</div>
                </button>
                <button type="button" class="gender-btn" data-value="duet">
                    <span class="icon">👫</span>
                    <span>Дуэт (М+Ж)</span>
                    <div class="sublabel">Мужской и женский вместе</div>
                </button>
                <button type="button" class="gender-btn" data-value="random">
                    <span class="icon">🎲</span>
                    <span>Случайный</span>
                    <div class="sublabel">На усмотрение нейросети</div>
                </button>
            </div>
            <div class="duet-warning" id="duet-warning">
                ⚠️ Модель не всегда идеально распределяет партии между мужским и женским голосом. Иногда партии могут смешаться.
            </div>
        </div>

        <!-- Шаг 5: Описание -->
        <div class="step" id="step-description">
            <button type="button" class="btn-back" onclick="goToStep('voice-gender')">← Назад</button>
            <h2 class="card-title">💬 Расскажи о песне</h2>
            <div class="form-group">
                <label class="form-label">Для кого песня? Что хочешь передать?</label>
                <textarea class="form-textarea" id="description" rows="5" placeholder="Например: Песня для друга Саши на день рождения. Ему 30 лет, любит рыбалку и пиво. Хочу чтобы было весело и с юмором."></textarea>
            </div>
            <div style="display: flex; gap: 10px;">
                <button type="button" class="btn btn-primary" style="flex: 2;" onclick="generateLyrics()">✨ Сгенерировать текст</button>
                <button type="button" class="btn btn-secondary" style="flex: 1;" onclick="goToStep('own-lyrics')">✍️ Свой текст</button>
            </div>
        </div>

        <!-- Шаг 5.5: Свой текст -->
        <div class="step" id="step-own-lyrics">
            <button type="button" class="btn-back" onclick="goToStep('description')">← Назад</button>
            <h2 class="card-title">📝 Вставь свой текст</h2>
            <p class="step-subtitle">Я не буду его менять, а просто использую для генерации музыки. Желательно разметить структуру ([Куплет], [Припев]), но не обязательно.</p>
            <div class="form-group">
                <textarea class="form-textarea" id="own-lyrics-input" rows="10" placeholder="Вставьте полный текст песни..."></textarea>
            </div>
            <button type="button" class="btn btn-primary btn-block" onclick="submitOwnLyrics()">Далее →</button>
        </div>

        <!-- Шаг 6: Текст песни -->
        <div class="step" id="step-lyrics">
            <button type="button" class="btn-back" onclick="goToStep('description')">← Назад</button>
            <h2 class="card-title">📝 Текст песни</h2>
            <div class="form-group">
                <label class="form-label">Название</label>
                <input type="text" class="form-input" id="song-title">
            </div>
            <div class="form-group lyrics-container">
                <label class="form-label">Текст (можно редактировать)</label>
                <div class="lyrics-preview" id="lyrics-preview" contenteditable="true"></div>
            </div>
            <div class="translate-row">
                <span>🌐 Перевести на:</span>
                <select id="translate-language">
                    <option value="">Выбрать язык...</option>
                    @foreach($languages as $code => $name)
                        <option value="{{ $code }}">@if($code === 'ru') 🇷🇺 Русский @elseif($code === 'en') 🇬🇧 English @elseif($code === 'de') 🇩🇪 Deutsch @elseif($code === 'es') 🇪🇸 Español @elseif($code === 'fr') 🇫🇷 Français @elseif($code === 'it') 🇮🇹 Italiano @endif</option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-secondary" id="translate-btn" onclick="translateLyrics()">Перевести</button>
            </div>
            <div class="feedback-row">
                <input type="text" class="form-input" id="feedback" placeholder="Хочешь что-то изменить? Напиши здесь...">
                <button type="button" class="btn btn-secondary" id="improve-btn" onclick="improveLyrics()">Изменить</button>
            </div>
            <button type="button" class="btn btn-primary btn-block" style="margin-top: 20px;" onclick="startGeneration()">🎵 Сгенерировать песню</button>
        </div>

        <!-- Шаг 7: Генерация -->
        <div class="step" id="step-generating">
            <div class="progress-container">
                <div class="progress-spinner"></div>
                <div class="progress-text" id="progress-text">Генерируем музыку...</div>
                <div class="progress-subtext" id="progress-subtext">Обычно это занимает 2-4 минуты</div>
            </div>
        </div>

        <!-- Шаг 8: Результат -->
        <div class="step" id="step-result">
            <div class="success-result">
                <div class="success-icon">🎉</div>
                <h2>Песня готова!</h2>
                <p style="color: var(--text-secondary); margin-bottom: 24px;">Два варианта на выбор</p>
                <a href="#" id="result-link" class="btn btn-primary btn-block">Открыть песню</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const genreArtists = @json($genreArtists);

    const formData = {
        language: 'ru',
        occasion: '',
        genre: '',
        genreKey: '',
        artist: '',
        vocalGender: 'random',
        description: '',
        title: '',
        lyrics: '',       // raw (with EN tags)
    };

    let currentStep = 'language';
    let selectedArtistChip = null;

    function goToStep(step) {
        document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
        document.getElementById('step-' + step).classList.add('active');
        currentStep = step;
        hideError();
    }

    function showError(msg) {
        document.getElementById('error-message').textContent = msg;
        document.getElementById('error-container').style.display = 'block';
    }
    function hideError() { document.getElementById('error-container').style.display = 'none'; }

    // Language
    document.querySelectorAll('#language-options .language-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('#language-options .language-btn').forEach(b => b.classList.remove('selected'));
            this.classList.add('selected');
            formData.language = this.dataset.value;
        });
    });
    function confirmLanguage() { goToStep('occasion'); }

    // Occasion
    document.querySelectorAll('#occasion-options .option-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const value = this.dataset.value;
            document.querySelectorAll('#occasion-options .option-btn').forEach(b => b.classList.remove('selected'));
            this.classList.add('selected');
            if (value === 'custom') {
                document.getElementById('custom-occasion-group').style.display = 'block';
            } else {
                document.getElementById('custom-occasion-group').style.display = 'none';
                formData.occasion = this.textContent.trim();
                goToStep('genre');
            }
        });
    });
    function submitCustomOccasion() {
        const v = document.getElementById('custom-occasion').value.trim();
        if (v) { formData.occasion = v; goToStep('genre'); }
    }

    // Genre
    document.querySelectorAll('#genre-options .option-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const value = this.dataset.value;
            document.querySelectorAll('#genre-options .option-btn').forEach(b => b.classList.remove('selected'));
            this.classList.add('selected');
            if (value === 'custom') {
                document.getElementById('custom-genre-group').style.display = 'block';
            } else {
                document.getElementById('custom-genre-group').style.display = 'none';
                formData.genre = this.textContent.trim();
                formData.genreKey = value;
                showArtistsForGenre(value);
                goToStep('artist');
            }
        });
    });
    function submitCustomGenre() {
        const v = document.getElementById('custom-genre').value.trim();
        if (v) { formData.genre = v; formData.genreKey = 'custom'; showArtistsForGenre('custom'); goToStep('artist'); }
    }

    // Artists
    function showArtistsForGenre(key) {
        const c = document.getElementById('artists-grid');
        c.innerHTML = '';
        selectedArtistChip = null;
        const artists = genreArtists[key] || [];
        if (!artists.length) { c.innerHTML = '<p style="color:var(--text-secondary);font-size:14px;">Для этого жанра нет предложений.</p>'; return; }
        artists.forEach(a => {
            const chip = document.createElement('button');
            chip.type = 'button'; chip.className = 'artist-chip'; chip.textContent = a;
            chip.addEventListener('click', function() {
                if (selectedArtistChip) selectedArtistChip.classList.remove('selected');
                this.classList.add('selected'); selectedArtistChip = this; formData.artist = a;
                document.getElementById('custom-artist').value = '';
            });
            c.appendChild(chip);
        });
    }
    function skipArtist() { formData.artist = ''; goToStep('voice-gender'); }
    function confirmArtist() {
        const custom = document.getElementById('custom-artist').value.trim();
        if (custom) formData.artist = custom;
        goToStep('voice-gender');
    }

    // Voice Gender (BEFORE description, like in bot)
    document.querySelectorAll('.gender-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.gender-btn').forEach(b => b.classList.remove('selected'));
            this.classList.add('selected');
            formData.vocalGender = this.dataset.value;
            document.getElementById('duet-warning').style.display = this.dataset.value === 'duet' ? 'block' : 'none';
            // Go to description after short delay
            setTimeout(() => goToStep('description'), 300);
        });
    });

    // Own lyrics
    function submitOwnLyrics() {
        const text = document.getElementById('own-lyrics-input').value.trim();
        if (!text) { showError('Вставьте текст песни'); return; }
        formData.lyrics = text;
        formData.description = 'Свой текст';

        // Extract title from first line
        const lines = text.split('\n');
        const firstLine = lines[0].trim();
        if (firstLine && firstLine.length < 50 && !firstLine.startsWith('[')) {
            formData.title = firstLine;
        } else {
            formData.title = 'Моя песня';
        }

        document.getElementById('song-title').value = formData.title;
        document.getElementById('lyrics-preview').textContent = text;
        goToStep('lyrics');
    }

    // Generate lyrics
    async function generateLyrics() {
        formData.description = document.getElementById('description').value.trim();
        if (!formData.description) { showError('Опиши идею песни'); return; }

        goToStep('generating');
        document.getElementById('progress-text').textContent = 'Пишем текст...';
        document.getElementById('progress-subtext').textContent = 'ИИ сочиняет песню';

        try {
            const response = await fetch('/api/generate/lyrics', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                credentials: 'same-origin',
                body: JSON.stringify({
                    occasion: formData.occasion,
                    genre: formData.genre,
                    description: formData.description,
                    language: formData.language,
                    artist: formData.artist,
                    vocal_gender: formData.vocalGender,
                }),
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.error || 'Ошибка генерации');

            formData.title = data.title;
            formData.lyrics = data.lyrics;
            document.getElementById('song-title').value = data.title;
            document.getElementById('lyrics-preview').textContent = data.display_lyrics || data.lyrics;
            goToStep('lyrics');
        } catch (e) {
            goToStep('description');
            showError(e.message);
        }
    }

    // Translate
    async function translateLyrics() {
        const lang = document.getElementById('translate-language').value;
        if (!lang) { showError('Выберите язык'); return; }
        const btn = document.getElementById('translate-btn');
        btn.disabled = true; btn.innerHTML = '<span class="loading-inline"></span>...';
        try {
            const r = await fetch('/api/generate/translate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                credentials: 'same-origin',
                body: JSON.stringify({ lyrics: document.getElementById('lyrics-preview').textContent, target_language: lang }),
            });
            const d = await r.json();
            if (!r.ok) throw new Error(d.error || 'Ошибка');
            document.getElementById('lyrics-preview').textContent = d.lyrics;
            formData.lyrics = d.lyrics;
            formData.language = lang;
        } catch (e) { showError(e.message); }
        finally { btn.disabled = false; btn.textContent = 'Перевести'; }
    }

    // Improve
    async function improveLyrics() {
        const fb = document.getElementById('feedback').value.trim();
        if (!fb) return;
        const btn = document.getElementById('improve-btn');
        btn.disabled = true; btn.innerHTML = '<span class="loading-inline"></span>...';
        try {
            const r = await fetch('/api/generate/improve', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                credentials: 'same-origin',
                body: JSON.stringify({
                    lyrics: document.getElementById('lyrics-preview').textContent,
                    feedback: fb,
                    artist: formData.artist,
                    vocal_gender: formData.vocalGender,
                }),
            });
            const d = await r.json();
            if (!r.ok) throw new Error(d.error || 'Ошибка');
            document.getElementById('song-title').value = d.title;
            document.getElementById('lyrics-preview').textContent = d.display_lyrics || d.lyrics;
            document.getElementById('feedback').value = '';
            formData.title = d.title;
            formData.lyrics = d.lyrics;
        } catch (e) { showError(e.message); }
        finally { btn.disabled = false; btn.textContent = 'Изменить'; }
    }

    // Start generation (goes directly to music, gender already selected)
    function startGeneration() {
        formData.title = document.getElementById('song-title').value;
        // Keep raw lyrics (with EN tags) for Suno
        // The preview may show translated tags, but we send raw
        generateMusic();
    }

    // Generate music
    async function generateMusic() {
        goToStep('generating');
        document.getElementById('progress-text').textContent = 'Генерируем музыку...';
        document.getElementById('progress-subtext').textContent = 'Это займёт 2-4 минуты';

        try {
            const r = await fetch('/api/generate/music', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                credentials: 'same-origin',
                body: JSON.stringify({
                    title: formData.title,
                    lyrics: formData.lyrics,
                    genre: formData.artist || formData.genre,
                    vocal_gender: formData.vocalGender,
                }),
            });
            const d = await r.json();
            if (!r.ok) {
                if (d.need_payment) { window.location.href = '/buy'; return; }
                throw new Error(d.error || 'Ошибка');
            }
            pollStatus(d.task_id, d.song_id);
        } catch (e) {
            goToStep('lyrics');
            showError(e.message);
        }
    }

    // Poll status
    async function pollStatus(taskId, songId) {
        const max = 60; let attempts = 0;
        const iv = setInterval(async () => {
            attempts++;
            if (attempts > max) { clearInterval(iv); showError('Генерация заняла слишком долго.'); goToStep('lyrics'); return; }
            try {
                const r = await fetch(`/api/generate/status?task_id=${taskId}&song_id=${songId}`, { headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, credentials: 'same-origin' });
                const d = await r.json();
                if (d.status === 'completed') {
                    clearInterval(iv);
                    document.getElementById('result-link').href = `/songs/${songId}`;
                    goToStep('result');
                } else if (d.status === 'failed') {
                    clearInterval(iv);
                    showError(d.error || 'Ошибка генерации');
                    goToStep('lyrics');
                } else {
                    const msgs = ['Создаём мелодию...', 'Синтезируем вокал...', 'Сводим трек...', 'Финальные штрихи...'];
                    document.getElementById('progress-text').textContent = msgs[Math.min(Math.floor(attempts / 10), msgs.length - 1)];
                }
            } catch (e) { console.error(e); }
        }, 5000);
    }
</script>
@endpush