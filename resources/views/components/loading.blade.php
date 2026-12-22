@props([
'label' => 'Memuat data...',
'compact' => false,
])

<output class="sipas-font flex {{ $compact ? 'py-3' : 'min-h-32 py-8' }} items-center justify-center" aria-live="polite">
    <div class="flex flex-col items-center gap-3 text-[#64716a]">
        <span class="sipas-spinner" style="border-color: #dfe8e1; border-top-color: #3a6753;"></span>
        <span class="text-xs font-bold">{{ $label }}</span>
    </div>
</output>