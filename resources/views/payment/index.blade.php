@extends('layouts.app')

@section('title', 'Купить песни — На Репите')

@push('styles')
<style>
    .packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .package-card {
        background: white;
        border: 2px solid var(--border);
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 15px;
    }

    .package-card:hover {
        border-color: var(--primary);
        transform: translateY(-2px);
    }

    .package-card.selected {
        border-color: var(--primary);
        background: linear-gradient(135deg, #f0f4ff 0%, #e8f0fe 100%);
    }

    .package-card.popular {
        position: relative;
    }

    .package-card.popular::before {
        content: '🔥 Популярный';
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--primary);
        color: white;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .package-songs {
        font-size: 48px;
        font-weight: 700;
        color: var(--primary);
    }

    .package-label {
        font-size: 14px;
        color: var(--text-secondary);
        margin-bottom: 12px;
    }

    .package-price {
        font-size: 24px;
        font-weight: 700;
    }

    .package-per-song {
        font-size: 12px;
        color: var(--text-secondary);
        margin-top: 4px;
    }

    .contact-section {
        margin-bottom: 24px;
    }

    .contact-input {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid var(--border);
        border-radius: 12px;
        font-size: 16px;
    }

    .contact-input:focus {
        outline: none;
        border-color: var(--primary);
    }

    .contact-hint {
        font-size: 12px;
        color: var(--text-secondary);
        margin-top: 8px;
    }

    .balance-info {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 24px;
        text-align: center;
    }

    .balance-value {
        font-size: 24px;
        font-weight: 700;
        color: #2e7d32;
    }
    .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-primary {
            background: var(--primary, #6c5ce7);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark, #5b4cdb);
        }

        .btn-primary:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        .btn-secondary {
            background: #f0f0f0;
            color: var(--text, #2d3436);
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        .btn-block {
            display: flex;
            width: 100%;
        }

        .btn-lg {
            padding: 16px 32px;
            font-size: 18px;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 14px;
        }
</style>
@endpush

@section('content')
<div class="card">
    <h2 class="card-title">💰 Купить песни</h2>

    <div class="balance-info">
        <div>Текущий баланс</div>
        <div class="balance-value">{{ $user->balance }} песен</div>
    </div>

    <h3 style="margin-bottom: 16px;">Выберите пакет:</h3>

    <div class="packages-grid">
        @foreach($packages as $count => $package)
            <div class="package-card {{ $count == 7 ? 'popular' : '' }}" data-count="{{ $count }}" data-price="{{ $package['price'] }}">
                <div class="package-songs">{{ $count }}</div>
                <div class="package-label">@if($count == 2) песни @else песен @endif</div>
                <div class="package-price">{{ number_format($package['price'], 0, '', ' ') }} ₽</div>
            </div>
        @endforeach
    </div>

    <div class="contact-section">
        <label style="font-weight: 600; display: block; margin-bottom: 8px;">
            Email или телефон (для чека)
        </label>
        <input 
            type="text" 
            class="contact-input" 
            id="contact" 
            placeholder="email@example.com или +7 900 000 00 00"
            value="{{ $user->contact ?? '' }}"
        >
        <div class="contact-hint">
            Нужно для отправки электронного чека согласно 54-ФЗ
        </div>
    </div>

    <button class="btn btn-primary btn-block" id="pay-btn" disabled>
        Оплатить
    </button>

    <div id="error-message" style="display: none; color: #d63031; margin-top: 12px; text-align: center;"></div>
</div>
@endsection

@push('scripts')
<script>
    let selectedPackage = null;

    // Выбор пакета
    document.querySelectorAll('.package-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.package-card').forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            selectedPackage = {
                count: parseInt(this.dataset.count),
                price: parseInt(this.dataset.price),
            };
            updatePayButton();
        });
    });

    function updatePayButton() {
        const btn = document.getElementById('pay-btn');
        if (selectedPackage) {
            btn.disabled = false;
            btn.textContent = `Оплатить ${selectedPackage.price} ₽`;
        } else {
            btn.disabled = true;
            btn.textContent = 'Оплатить';
        }
    }

    // Оплата
    document.getElementById('pay-btn').addEventListener('click', async function() {
        if (!selectedPackage) return;

        const contact = document.getElementById('contact').value.trim();
        const errorEl = document.getElementById('error-message');
        
        this.disabled = true;
        this.textContent = 'Создание платежа...';
        errorEl.style.display = 'none';

        try {
            const response = await fetch('/api/payment/create', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    songs_count: selectedPackage.count,
                    contact: contact || null,
                }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || 'Ошибка');
            }

            // Переходим на страницу оплаты
            window.location.href = data.payment_url;

        } catch (error) {
            errorEl.textContent = error.message;
            errorEl.style.display = 'block';
            this.disabled = false;
            updatePayButton();
        }
    });

    // Выбираем популярный пакет по умолчанию
    document.querySelector('.package-card.popular')?.click();
</script>
@endpush