@props(['isTree' => false])

<x-modules.segmented :aria-label="__('View mode')" :options="[
    ['label' => __('Table'), 'action' => 'showTable', 'active' => ! $isTree],
    ['label' => __('Tree'), 'action' => 'showTree', 'active' => $isTree],
]" />
