@props([
'icon' => 'inbox',
'title' => 'Belum ada data',
'description' => 'Data akan tampil ketika tersedia.',
])

<div class="sipas-empty sipas-font">
    <span class="sipas-empty-icon">
        <span class="material-symbols-outlined text-[26px]" aria-hidden="true">{{ $icon }}</span>
    </span>
    <p class="text-sm font-bold text-[#26352d]">{{ $title }}</p>
    <p class="mt-1 max-w-sm text-xs leading-5">{{ $description }}</p>
</div>