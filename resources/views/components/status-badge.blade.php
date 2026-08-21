@props([
    'status',
    'label' => null,
])

@php
    $value = $status instanceof \BackedEnum ? $status : null;
    $text = $label ?? ($value?->label() ?? (string) $status);
    $color = method_exists($status, 'color') ? $status->color() : 'slate';
    $classes = [
        'green' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'red' => 'bg-red-50 text-red-700 ring-red-200',
        'blue' => 'bg-blue-50 text-blue-700 ring-blue-200',
        'teal' => 'bg-teal-50 text-teal-800 ring-teal-200',
        'orange' => 'bg-orange-50 text-orange-700 ring-orange-200',
        'slate' => 'bg-slate-100 text-slate-600 ring-slate-200',
    ][$color] ?? 'bg-slate-100 text-slate-600 ring-slate-200';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {$classes}"]) }}>
    {{ $text }}
</span>
