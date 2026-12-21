@if(!request()->is('current-affairs*'))
@php
    try {
        $todayCas = \Illuminate\Support\Facades\DB::connection('senaprep_backend')
            ->table('current_affairs')
            ->orderBy('event_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();
    } catch (\Exception $e) {
        $todayCas = collect();
    }
@endphp

@if(count($todayCas) > 0)
<style>
    .ca-floating-widget {
        position: fixed;
        bottom: 25px;
        right: 25px;
        z-index: 9999;
        background: linear-gradient(135deg, #001f3f 0%, #001226 100%);
        border: 1px solid rgba(212, 175, 55, 0.6);
        border-radius: 16px;
        padding: 14px 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
        color: #ffffff;
        max-width: 320px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        animation: floatSlideUp 0.5s ease-out forwards;
        backdrop-filter: blur(10px);
        transition: transform 0.3s ease, opacity 0.3s ease;
    }
    .ca-floating-widget:hover {
        transform: translateY(-4px);
    }
    .ca-floating-close {
        position: absolute;
        top: 8px;
        right: 12px;
        background: transparent;
        border: none;
        color: rgba(255, 255, 255, 0.6);
        font-size: 1rem;
        cursor: pointer;
        transition: color 0.2s;
    }
    .ca-floating-close:hover {
        color: #ffffff;
    }
    .ca-floating-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--accent-gold, #d4af37);
    }
    .ca-floating-pulse {
        width: 7px;
        height: 7px;
        background-color: #e63946;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 0 rgba(230, 57, 70, 0.7);
        animation: caPulse 1.5s infinite;
    }
    .ca-floating-title-box {
        min-height: 40px;
        display: flex;
        align-items: center;
    }
    .ca-floating-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #f8fafc;
        line-height: 1.35;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: opacity 0.3s ease;
    }
    .ca-floating-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: var(--accent-gold, #d4af37);
        color: #001f3f;
        padding: 7px 14px;
        border-radius: 50px;
        font-size: 0.78rem;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s ease;
        margin-top: 4px;
    }
    .ca-floating-btn:hover {
        background: #ffffff;
        color: #001f3f;
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);
    }

    @keyframes floatSlideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes caPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(230, 57, 70, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(230, 57, 70, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(230, 57, 70, 0); }
    }

    @media (max-width: 576px) {
        .ca-floating-widget {
            bottom: 15px;
            right: 15px;
            left: 15px;
            max-width: none;
        }
    }
</style>

<div class="ca-floating-widget" id="caFloatingWidget">
    <button type="button" class="ca-floating-close" onclick="dismissCaWidget()" title="Dismiss">
        &times;
    </button>
    
    <div class="ca-floating-badge">
        <span class="ca-floating-pulse"></span>
        <span id="caCategoryLabel">Today's UPSC Current Affairs</span>
    </div>

    <div class="ca-floating-title-box">
        <p class="ca-floating-title" id="caFloatingTitleText">
            {{ $todayCas[0]->title }}
        </p>
    </div>

    <a href="{{ route('current-affairs') }}" class="ca-floating-btn">
        <i class="fas fa-newspaper"></i> Read Today's Digest <i class="fas fa-arrow-right" style="font-size: 0.7rem;"></i>
    </a>
</div>

<script>
function dismissCaWidget() {
    const el = document.getElementById('caFloatingWidget');
    if (el) {
        el.style.opacity = '0';
        el.style.transform = 'translateY(15px)';
        setTimeout(() => el.remove(), 300);
        sessionStorage.setItem('ca_widget_dismissed', '1');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    if (sessionStorage.getItem('ca_widget_dismissed') === '1') {
        const el = document.getElementById('caFloatingWidget');
        if (el) el.remove();
        return;
    }

    const headlines = @json($todayCas);
    if (headlines && headlines.length > 1) {
        let currentIndex = 0;
        const titleEl = document.getElementById('caFloatingTitleText');
        const catLabel = document.getElementById('caCategoryLabel');

        setInterval(function() {
            currentIndex = (currentIndex + 1) % headlines.length;
            if (titleEl) {
                titleEl.style.opacity = '0';
                setTimeout(function() {
                    const item = headlines[currentIndex];
                    titleEl.innerText = item.title;
                    if (catLabel && item.category) {
                        catLabel.innerText = item.category + " • UPSC Daily Update";
                    }
                    titleEl.style.opacity = '1';
                }, 300);
            }
        }, 5000);
    }
});
</script>
@endif
@endif
