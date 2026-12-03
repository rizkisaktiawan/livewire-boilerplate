@props([
    'icon',
    'title',
    'description',
])

<div
    class="p-6 rounded-2xl bg-white dark:bg-zinc-900 border border-zinc-200/80 dark:border-zinc-800/80 hover:border-rose-500/40 hover:shadow-lg hover:shadow-rose-500/5 transition group">
    <div
        class="size-10 rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
        <flux:icon :name="$icon" class="size-5" />
    </div>
    <h3 class="font-semibold text-base mb-2 text-zinc-900 dark:text-white">{{ $title }}</h3>
    <p class="text-xs text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ $description }}</p>
</div>
