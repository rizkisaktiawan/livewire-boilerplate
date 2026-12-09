<!-- System Health / Quick Info Banner -->
<div
    class="rounded-xl border border-zinc-200 dark:border-zinc-800 bg-linear-to-r from-zinc-50 via-white to-zinc-50 dark:from-zinc-900/80 dark:via-zinc-900 dark:to-zinc-900/80 p-4 shadow-xs flex flex-wrap items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <div class="p-2 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
            <flux:icon name="check-circle" class="size-5" />
        </div>
        <div>
            <h4 class="text-xs font-semibold text-zinc-900 dark:text-zinc-100">
                {{ __('System Status: Operational') }}</h4>
            <p class="text-[11px] text-zinc-500">
                {{ __('Laravel 13 • PHP 8.5 • Database Connected • All Services Active') }}</p>
        </div>
    </div>
    <div class="flex items-center gap-4 text-xs text-zinc-500">
        <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
            {{ __('Live Monitoring') }}</span>
        <span>{{ now()->format('D, M j, Y') }}</span>
    </div>
</div>
