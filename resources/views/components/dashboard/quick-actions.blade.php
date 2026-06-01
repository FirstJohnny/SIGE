@props(['actions' => []])

<div class="quick-card">
    <div class="card-header">
        <div class="card-title">Acções Rápidas</div>
    </div>
    <div class="quick-list">
        @foreach($actions as $action)
        <button class="quick-btn">
            <span class="qb-icon"><x-ui.icon name="plus" class="w-4 h-4" /></span>
            <span>{{ $action }}</span>
        </button>
        @endforeach
    </div>
</div>