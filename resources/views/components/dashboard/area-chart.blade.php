@props([
    'series',
    'tooltip',
    'color' => 'indigo',
    'monthly' => false,
])

@php
    $palettes = [
        'indigo' => [
            'stroke' => 'stroke-indigo-500',
            'fill' => 'fill-indigo-500/10',
            'dot' => 'bg-indigo-500',
        ],
        'sky' => [
            'stroke' => 'stroke-sky-500',
            'fill' => 'fill-sky-500/10',
            'dot' => 'bg-sky-500',
        ],
    ];

    $palette = $palettes[$color] ?? $palettes['indigo'];

    $points = collect($series)
        ->map(fn (array $point): array => [
            'date' => $point['date'],
            'label' => $monthly
                ? \Illuminate\Support\Carbon::parse($point['date'])->format('M Y')
                : \Illuminate\Support\Carbon::parse($point['date'])->format('M j'),
            'count' => $point['count'],
        ])
        ->values()
        ->all();

    $total = count($points);
    $width = 640;
    $height = 220;
    $topPadding = 16;
    $maxCount = max(max(array_column($points, 'count')), 1);

    $coords = [];

    foreach ($points as $index => $point) {
        $coords[] = [
            'x' => $total > 1 ? round(($index / ($total - 1)) * $width, 2) : $width / 2,
            'y' => round($height - ($point['count'] / $maxCount) * ($height - $topPadding), 2),
        ];
    }

    $linePath = collect($coords)
        ->map(fn (array $coordinate, int $index): string => ($index === 0 ? 'M' : 'L')."{$coordinate['x']} {$coordinate['y']}")
        ->implode(' ');

    $areaPath = "{$linePath} L {$width} {$height} L 0 {$height} Z";

    $labelIndexes = $total <= 5
        ? array_keys($points)
        : array_values(array_unique([0, (int) round(($total - 1) * 0.25), (int) round(($total - 1) * 0.5), (int) round(($total - 1) * 0.75), $total - 1]));
@endphp

<div class="space-y-2"
    x-data="{
        hover: null,
        points: @js($points),
        coords: @js($coords),
        tooltip: @js($tooltip),
        track(event) {
            const rect = event.currentTarget.getBoundingClientRect();
            const ratio = (event.clientX - rect.left) / rect.width;
            this.hover = Math.min(this.points.length - 1, Math.max(0, Math.round(ratio * (this.points.length - 1))));
        },
        leftPercent() {
            return this.hover === null ? 0 : `${(this.coords[this.hover].x / {{ $width }}) * 100}%`;
        },
        topPercent() {
            return this.hover === null ? 0 : `${(this.coords[this.hover].y / {{ $height }}) * 100}%`;
        },
        tooltipText() {
            if (this.hover === null) {
                return '';
            }

            const point = this.points[this.hover];

            return this.tooltip.replace(':date', point.label).replace(':count', point.count);
        },
    }">
    <div class="relative h-64">
        <div class="pointer-events-none absolute inset-0 flex flex-col justify-between">
            <div class="w-full border-b border-dashed border-zinc-200 dark:border-zinc-800"></div>
            <div class="w-full border-b border-dashed border-zinc-200 dark:border-zinc-800"></div>
            <div class="w-full border-b border-dashed border-zinc-200 dark:border-zinc-800"></div>
            <div class="w-full border-b border-dashed border-zinc-200 dark:border-zinc-800"></div>
        </div>

        <svg viewBox="0 0 {{ $width }} {{ $height }}" preserveAspectRatio="none" class="absolute inset-0 h-full w-full"
            aria-hidden="true">
            <path d="{{ $areaPath }}" class="{{ $palette['fill'] }}" />
            <path d="{{ $linePath }}" class="{{ $palette['stroke'] }} fill-none" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
        </svg>

        <div class="absolute inset-0 cursor-crosshair" @mousemove="track($event)" @mouseleave="hover = null"></div>

        <div class="pointer-events-none absolute inset-y-0 w-px bg-zinc-300 dark:bg-zinc-600" x-show="hover !== null"
            x-cloak :style="`left: ${leftPercent()}`"></div>

        <div class="pointer-events-none absolute size-2.5 -translate-x-1/2 -translate-y-1/2 rounded-full ring-2 ring-white dark:ring-zinc-900 {{ $palette['dot'] }}"
            x-show="hover !== null" x-cloak :style="`left: ${leftPercent()}; top: ${topPercent()}`"></div>

        <div class="pointer-events-none absolute z-10 -translate-x-1/2 -translate-y-full whitespace-nowrap rounded-md bg-zinc-900 px-2 py-1 text-[11px] font-medium text-white shadow-sm dark:bg-zinc-100 dark:text-zinc-950"
            x-show="hover !== null" x-cloak :style="`left: ${leftPercent()}; top: calc(${topPercent()} - 6px)`"
            x-text="tooltipText()"></div>
    </div>

    <div class="relative h-4">
        @foreach ($labelIndexes as $index)
            <span class="absolute -translate-x-1/2 text-[11px] text-zinc-400"
                style="left: {{ $total > 1 ? round(($index / ($total - 1)) * 100, 2) : 50 }}%">
                {{ $points[$index]['label'] }}
            </span>
        @endforeach
    </div>
</div>
