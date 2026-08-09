@props(['title' => '', 'headerClass' => '', 'bodyClass' => ''])

<div {{ $attributes->merge(['class' => 'bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-sm rounded-xl overflow-hidden']) }}>
    @if($title || isset($header))
        <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex items-center justify-between {{ $headerClass }}">
            @if($title)
                <h3 class="text-sm font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">
                    {{ $title }}
                </h3>
            @else
                {{ $header }}
            @endif
        </div>
    @endif
    <div class="p-5 {{ $bodyClass }}">
        {{ $slot }}
    </div>
</div>
