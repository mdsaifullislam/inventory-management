@props(['status' => ''])

@php
    $status = trim($status);
    $classes = match (strtolower($status)) {
        'available', 'in stock' => 'bg-emerald-100 text-emerald-800 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-350 dark:border-emerald-900/60',
        'assigned' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-950/40 dark:text-blue-350 dark:border-blue-900/60',
        'maintenance' => 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-950/40 dark:text-amber-350 dark:border-amber-900/60',
        'damaged' => 'bg-red-100 text-red-800 border-red-200 dark:bg-red-950/40 dark:text-red-350 dark:border-red-900/60',
        'disposed', 'retired' => 'bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-800/80 dark:text-gray-400 dark:border-gray-700/60',
        'reserved' => 'bg-purple-100 text-purple-800 border-purple-200 dark:bg-purple-950/40 dark:text-purple-350 dark:border-purple-900/60',
        default => 'bg-slate-100 text-slate-800 border-slate-200 dark:bg-slate-850 dark:text-slate-400 dark:border-slate-750',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border ' . $classes]) }}>
    {{ $slot->isEmpty() ? $status : $slot }}
</span>
