@props(['current' => ''])

<x-modules.segmented :aria-label="__('Status filter')" :options="[
    ['label' => __('Active'), 'action' => 'showActive', 'active' => $current !== 'only'],
    ['label' => __('Trash Bin'), 'action' => 'showTrashed', 'active' => $current === 'only'],
]" />
