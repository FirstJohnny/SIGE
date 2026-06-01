@props(['title' => 'Gráfico', 'labels' => [], 'data' => [], 'type' => 'bar'])

<div class="chart-card">
    <div class="card-header">
        <div class="card-title">{{ $title }}</div>
    </div>
    <canvas id="chartCanvas" width="460" height="180"></canvas>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('chartCanvas').getContext('2d');
        new Chart(ctx, {
            type: '{{ $type }}',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Evolução',
                    data: @json($data),
                    borderColor: '#F59E0B',
                    backgroundColor: '{{ $type === "bar" ? "rgba(245,158,11,0.2)" : "transparent" }}',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: { responsive: true, maintainAspectRatio: true }
        });
    });
</script>
@endpush