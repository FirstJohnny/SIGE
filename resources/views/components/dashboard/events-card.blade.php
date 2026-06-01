@props(['events' => []])

<div class="events-card">
    <div class="card-header">
        <div class="card-title">Próximos Eventos</div>
    </div>
    <div class="events-list">
        @forelse($events as $event)
        <div class="event-item">
            <div class="event-date-box">
                <span class="ev-day">{{ $event['day'] }}</span>
                <span class="ev-mon">{{ $event['month'] }}</span>
            </div>
            <div class="event-info">
                <div class="event-name">{{ $event['title'] }}</div>
                <div class="event-meta">{{ $event['time'] }}</div>
            </div>
            <span class="ev-pill {{ $event['pillColor'] ?? 'blue' }}-pill">{{ $event['pill'] }}</span>
        </div>
        @empty
        <p class="text-light text-sm">Sem eventos próximos</p>
        @endforelse
    </div>
</div>