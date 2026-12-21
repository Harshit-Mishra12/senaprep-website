@php
    try {
        $caItems = \Illuminate\Support\Facades\DB::connection('senaprep_backend')
            ->table('current_affairs')
            ->orderBy('event_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(6)
            ->get();
    } catch (\Exception $e) {
        $caItems = collect();
    }
@endphp

@if(count($caItems) > 0)
<div class="ca-widget-card" style="margin-top: 20px; background: #ffffff; border-radius: 12px; padding: 18px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.04); position: relative; overflow: hidden;">
    
    <!-- Widget Header -->
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 2px solid var(--accent-gold, #d4af37);">
        <h4 style="font-size: 0.88rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 800; color: #001f3f; margin: 0; display: flex; align-items: center; gap: 6px;">
            <span style="width: 8px; height: 8px; background-color: #e63946; border-radius: 50%; display: inline-block; animation: pulse-dot 1.5s infinite;"></span>
            Today's PIB Feed
        </h4>
        <span style="font-size: 0.7rem; font-weight: 700; background: #e0f2fe; color: #0369a1; padding: 2px 7px; border-radius: 4px;">UPSC NDA</span>
    </div>

    <!-- Scrolling Ticker Container -->
    <div class="ca-ticker-container" style="height: 160px; overflow: hidden; position: relative;">
        <div class="ca-ticker-track" style="animation: ticker-slide 20s linear infinite;">
            @foreach($caItems as $ca)
            <div class="ca-ticker-item" style="padding: 8px 0; border-bottom: 1px dashed #f1f5f9;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3px;">
                    <span style="font-size: 0.68rem; font-weight: 700; color: #991b1b; background: #fee2e2; padding: 1px 6px; border-radius: 3px;">{{ $ca->category }}</span>
                    <span style="font-size: 0.68rem; color: #94a3b8;">{{ \Carbon\Carbon::parse($ca->event_date)->format('d M') }}</span>
                </div>
                <a href="{{ route('current-affairs', ['category' => $ca->category]) }}" style="font-size: 0.82rem; font-weight: 600; color: #1e293b; text-decoration: none; line-height: 1.35; display: block;" 
                   onmouseenter="this.style.color='#001f3f'" onmouseleave="this.style.color='#1e293b'">
                    {{ $ca->title }}
                </a>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Footer Action -->
    <div style="margin-top: 14px; text-align: center;">
        <a href="{{ route('current-affairs') }}" class="btn btn-outline-primary btn-sm w-100" style="display: block; font-size: 0.82rem; font-weight: 700; padding: 7px 12px; border-radius: 6px; text-decoration: none; border: 1px solid #001f3f; color: #001f3f; transition: all 0.2s ease;"
           onmouseenter="this.style.background='#001f3f'; this.style.color='#ffffff';"
           onmouseleave="this.style.background='transparent'; this.style.color='#001f3f';">
            View All Current Affairs <i class="fas fa-arrow-right" style="margin-left: 4px; font-size: 0.75rem;"></i>
        </a>
    </div>

</div>

<style>
@keyframes pulse-dot {
    0% { transform: scale(0.9); opacity: 0.7; }
    50% { transform: scale(1.2); opacity: 1; }
    100% { transform: scale(0.9); opacity: 0.7; }
}
@keyframes ticker-slide {
    0% { transform: translateY(0); }
    100% { transform: translateY(-50%); }
}
.ca-ticker-container:hover .ca-ticker-track {
    animation-play-state: paused;
}
</style>
@endif
