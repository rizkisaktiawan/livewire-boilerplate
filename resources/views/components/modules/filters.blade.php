@props(['search' => 'search', 'trashedFilter' => 'trashedFilter', 'placeholder' => __('Search...'), 'activeLabel' => __('Active Items'), 'showTrashed' => true])
@php
    $currentTrashed = isset($this) && property_exists($this, $trashedFilter) ? $this->{$trashedFilter} : '';
@endphp
<div class="flex flex-col sm:flex-row items-center justify-between gap-4">
    <div class="w-full sm:max-w-sm">
        <flux:input wire:model.live.debounce.300ms="{{ $search }}" icon="magnifying-glass" :placeholder="$placeholder" />
    </div>

    @if ($showTrashed)
        <div class="flex items-center gap-2 w-full sm:w-auto">
            <flux:dropdown>
                <flux:button variant="outline" icon:trailing="chevron-down" size="sm">
                    @if ($currentTrashed === 'only')
                        {{ __('Only Trashed') }}
                    @elseif ($currentTrashed === 'with')
                        {{ __('With Trashed') }}
                    @else
                        {{ $activeLabel }}
                    @endif
                </flux:button>

                <flux:menu>
                    <flux:menu.radio.group wire:model.live="{{ $trashedFilter }}">
                        <flux:menu.radio value="">{{ $activeLabel }}</flux:menu.radio>
                        <flux:menu.radio value="with">{{ __('With Trashed') }}</flux:menu.radio>
                        <flux:menu.radio value="only">{{ __('Only Trashed') }}</flux:menu.radio>
                    </flux:menu.radio.group>
                </flux:menu>
            </flux:dropdown>
        </div>
    @endif
</div>
