@php
    $stats = [
        ['value' => '125+', 'label' => __('Tests Passing')],
        ['value' => '0', 'label' => __('Known N+1 Issues')],
        ['value' => '6+', 'label' => __('Core Modules')],
        ['value' => '100%', 'label' => __('Pint Compliant')],
    ];
@endphp

<section class="border-y border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900/50">
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            @foreach ($stats as $stat)
                <div class="space-y-1">
                    <div class="text-3xl font-bold text-zinc-900 dark:text-white">{{ $stat['value'] }}</div>
                    <div class="text-xs text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
