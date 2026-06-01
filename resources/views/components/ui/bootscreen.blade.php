@props([
    'logo' => asset('assets/image/logo.png'),
    'title' => 'FONTE DE SABER',
    'titleColor' => '#5A2385',
    'subtitle' => 'Complexo Escolar Privado',
    'subtitleColor' => '#33A9E0',
    'slogan' => '"Juntos construímos um futuro melhor"',
    'minDisplayMs' => 1500,
    'fallbackMs' => 5000
])

<div id="bootscreen" class="fixed inset-0 z-[9999] flex items-center justify-center bg-gradient-to-br from-primary to-primary-light transition-opacity duration-700">
    <div class="text-center px-6 animate-slide-up">
        <div class="mb-8 flex justify-center">
            <img src="{{ $logo }}" alt="Logo" class="h-24 md:h-32 w-auto drop-shadow-2xl">
        </div>
        <h1 class="text-3xl md:text-5xl font-bold text-white mb-3">
            <span style="color: {{ $titleColor }}">{{ $title }}</span>
        </h1>
        <p class="text-white/80 text-base md:text-lg mb-8">
            <span style="color: {{ $subtitleColor }}">{{ $subtitle }}</span>
        </p>
        <p class="text-secondary text-xl md:text-2xl font-medium italic mb-10">
            {{ $slogan }}
        </p>
        <div class="flex flex-col items-center gap-3">
            <div class="w-10 h-10 border-4 border-white/30 rounded-full animate-spin" style="border-top-color: #5A2385;"></div>
            <span class="text-white/70 text-sm tracking-wide">Carregando...</span>
        </div>
    </div>
</div>

<script>
    (function() {
        const bootscreen = document.getElementById('bootscreen');
        if (!bootscreen) return;
        let pageLoaded = false;
        let minDisplayTimer = null;
        const MIN_DISPLAY_MS = {{ $minDisplayMs }};
        const FALLBACK_MS = {{ $fallbackMs }};

        function hideBootscreen() {
            if (!bootscreen) return;
            bootscreen.style.opacity = '0';
            setTimeout(() => {
                bootscreen.style.display = 'none';
            }, 700);
        }

        function checkAndHide() {
            if (pageLoaded) {
                if (minDisplayTimer) clearTimeout(minDisplayTimer);
                hideBootscreen();
            }
        }

        window.addEventListener('load', function() {
           // pageLoaded = true;
            checkAndHide();
        });

        minDisplayTimer = setTimeout(function() {
            checkAndHide();
        }, MIN_DISPLAY_MS);

        setTimeout(function() {
            hideBootscreen();
        }, FALLBACK_MS);
    })();
</script>