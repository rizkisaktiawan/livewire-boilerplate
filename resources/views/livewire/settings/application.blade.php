<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Application settings') }}</flux:heading>

    <x-settings.layout :heading="__('Application')" :subheading="__('Branding, regional preferences and company details')">
        <form wire:submit="save" class="my-6 w-full space-y-6">
            <flux:input wire:model="appName" :label="__('Application name')" type="text" required />

            <div>
                <flux:label>{{ __('Logo') }}</flux:label>

                <div class="mt-2 flex items-center gap-4">
                    @if ($logo && $logo->isPreviewable())
                        <img src="{{ $logo->temporaryUrl() }}" alt="" class="size-12 rounded-md object-cover" />
                    @elseif ($logoPath)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) }}" alt="" class="size-12 rounded-md object-cover" />
                    @endif

                    <flux:input type="file" wire:model="logo" accept="image/*" />

                    @if ($logoPath)
                        <flux:button type="button" variant="ghost" wire:click="removeLogo"
                            wire:confirm="{{ __('Remove the application logo?') }}">{{ __('Remove') }}</flux:button>
                    @endif
                </div>

                @error('logo')
                    <flux:text class="mt-1 text-sm text-red-600">{{ $message }}</flux:text>
                @enderror
            </div>

            <flux:separator variant="subtle" />

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:select wire:model="timezone" :label="__('Timezone')">
                    @foreach ($timezones as $zone)
                        <flux:select.option :value="$zone">{{ $zone }}</flux:select.option>
                    @endforeach
                </flux:select>

                <flux:select wire:model="locale" :label="__('Locale')">
                    @foreach ($locales as $code => $label)
                        <flux:select.option :value="$code">{{ $label }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>

            <flux:separator variant="subtle" />

            <flux:input wire:model="companyName" :label="__('Company name')" type="text" />
            <flux:input wire:model="companyEmail" :label="__('Company email')" type="email" />
            <flux:input wire:model="companyPhone" :label="__('Company phone')" type="text" />

            <flux:textarea wire:model="companyAddress" :label="__('Company address')" rows="3" />

            <div class="flex items-center gap-4">
                <flux:button variant="primary" type="submit">{{ __('Save') }}</flux:button>
            </div>
        </form>
    </x-settings.layout>
</section>
