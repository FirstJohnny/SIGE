@props(['title', 'image' => null, 'badge' => null])

<div {{ $attributes->merge(['class' => 'group bg-white rounded-2xl overflow-hidden border border-neutral-100 hover:border-secondary/30 transition-all duration-300 hover:shadow-xl hover:-translate-y-1']) }}>
    @if($image)
        <div class="h-48 overflow-hidden">
            <img src="{{ asset($image) }}" alt="{{ $title }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
        </div>
    @else
        <div class="bg-gradient-to-br from-neutral-50 to-white p-6 h-36 flex flex-col justify-between">
            <h3 class="text-xl font-bold text-primary">{{ $title }}</h3>
            @if($badge)
                <span class="text-xs font-mono bg-secondary/10 text-secondary px-3 py-1 rounded-full w-fit">{{ $badge }}</span>
            @endif
        </div>
    @endif
    @if(!$image)
        <div class="p-6 pt-4 text-neutral-600 text-sm leading-relaxed">
            {{ $slot }}
        </div>
    @else
        <div class="p-6 pt-4">
            <h3 class="text-xl font-bold text-primary mb-2">{{ $title }}</h3>
            @if($badge)
                <span class="inline-block text-xs font-mono bg-secondary/10 text-secondary px-3 py-1 rounded-full mb-3">{{ $badge }}</span>
            @endif
            <p class="text-neutral-600 text-sm leading-relaxed">{{ $slot }}</p>
        </div>
    @endif
</div>