@php
    // Flux-styled wrapper for the wire-tomselect dropdown. The package's Alpine
    // component (wireTomselect) depends on x-data, x-ref="select" and the x-on
    // event listeners below — keep them when editing this view.
    $inputClass = $class ?? '';
@endphp

<div
    wire:ignore
    id="{{ $select_id }}_class"
    class="ts-flux w-full"
    x-data="wireTomselect(@js($tomselect_config))"
    x-on:tom_select_set_value.window="onSetValue($event)"
    x-on:tom_select_set_reset.window="onReset($event)"
    x-on:alert.window="onAlert($event)"
    x-on:{{ $select_id }}_set_value.window="onLegacySetValue($event)"
    x-on:{{ $select_id }}_set_option.window="onLegacySetOption($event)"
    x-on:{{ $select_id }}_set_reset.window="onLegacyReset()">

    <select
        x-ref="select"
        wire:model.change="value"
        id="{{ $select_id }}_select"
        class="{{ $select_id }}_class {{ $inputClass }}"
        placeholder="{{ $placeholder ?? trim('Type to select ' . $label) }}"
        @disabled($disabled)
        {{ $multiple ? 'multiple' : '' }}
    ></select>

    @if ($label ?? false)
        <span class="sr-only" id="{{ $select_id }}_label">{{ $label }}</span>
    @endif

    <span
        class="mt-1.5 block text-sm text-red-600 dark:text-red-400"
        id="{{ $select_id }}_error_msg"
        x-show="error"
        x-text="error"
        style="display: none;"
    ></span>
</div>
