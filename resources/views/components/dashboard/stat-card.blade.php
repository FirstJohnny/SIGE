@props(['color' => 'blue', 'icon' => 'chart', 'value' => '0', 'label' => 'Label', 'trend' => null])

<div class="stat-card {{ $color }}">
    <div class="stat-icon">
        <x-ui.icon name="{{ $icon }}" class="w-6 h-6" />
    </div>
    <div class="stat-info">
        <div class="stat-value">{{ $value }}</div>
        <div class="stat-label">{{ $label }}</div>
        @if($trend)
            <div class="stat-trend up">▲ {{ $trend }}</div>
        @endif
    </div>
</div>