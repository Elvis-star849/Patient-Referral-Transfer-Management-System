@props(['label', 'value', 'hint' => null])

<div class="rounded-xl border border-line bg-white p-5 shadow-sm">
    <div class="text-sm text-muted">{{ $label }}</div>
    @if ($hint)
        <div class="text-xs text-muted">{{ $hint }}</div>
    @endif
    <div class="mt-3 text-[28px] font-bold tracking-tight text-ink">{{ $value }}</div>
</div>
