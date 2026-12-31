<!-- Details Modal -->
<flux:modal wire:model="showLogModal" class="w-full max-w-2xl">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">
                {{ __('Activity Log Details') }}
            </flux:heading>
            <flux:text>
                {{ __('Detailed information and system payload for the selected event.') }}
            </flux:text>
        </div>

        @if ($selectedLog)
            @php
                $formatValue = static function (mixed $value): string {
                    if ($value === null) {
                        return '—';
                    }

                    if (is_bool($value)) {
                        return $value ? 'true' : 'false';
                    }

                    if (is_array($value) || is_object($value)) {
                        return (string) json_encode(
                            $value,
                            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
                        );
                    }

                    $string = (string) $value;

                    return $string === '' ? '""' : $string;
                };

                $rawAttributeChanges = $selectedLog->attribute_changes;
                $attributeChanges =
                    $rawAttributeChanges instanceof \Illuminate\Support\Collection
                        ? $rawAttributeChanges->toArray()
                        : (is_array($rawAttributeChanges)
                            ? $rawAttributeChanges
                            : []);
                $hasDiffShape =
                    array_key_exists('attributes', $attributeChanges) || array_key_exists('old', $attributeChanges);
                $newValues = $hasDiffShape ? $attributeChanges['attributes'] ?? [] : $attributeChanges;
                $oldValues = $hasDiffShape ? $attributeChanges['old'] ?? [] : [];
                $newValues = is_array($newValues) ? $newValues : [];
                $oldValues = is_array($oldValues) ? $oldValues : [];
                $changedFields = array_values(array_unique([...array_keys($oldValues), ...array_keys($newValues)]));
            @endphp

            <div class="-me-2 max-h-[65vh] space-y-4 overflow-y-auto pe-2">
                <!-- Event summary -->
                <flux:card variant="soft" size="sm" class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <flux:badge size="sm" class="font-mono">{{ $selectedLog->action }}</flux:badge>
                        @if ($selectedLog->event)
                            <flux:badge size="sm" color="zinc">{{ $selectedLog->event }}</flux:badge>
                        @endif
                        <flux:text class="ms-auto font-mono text-xs">#{{ $selectedLog->id }}</flux:text>
                    </div>

                    <flux:text class="whitespace-pre-wrap">{{ $selectedLog->description ?? '-' }}</flux:text>

                    <flux:separator variant="subtle" />

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <flux:avatar :name="$selectedLog->user->name ?? __('System')"
                                :initials="optional($selectedLog->user)->initials() ?? 'SYS'" size="sm" />
                            <div class="min-w-0">
                                <flux:text variant="strong" class="truncate">
                                    {{ optional($selectedLog->user)->name ?? __('System / Guest') }}
                                </flux:text>
                                <flux:text size="sm" class="truncate font-mono">
                                    {{ optional($selectedLog->user)->email ?? __('No email associated') }}
                                </flux:text>
                            </div>
                        </div>

                        <div class="text-end">
                            <flux:text variant="strong" size="sm">@datetime($selectedLog->created_at)</flux:text>
                            <flux:text size="sm">{{ $selectedLog->created_at?->diffForHumans() }}</flux:text>
                        </div>
                    </div>
                </flux:card>

                <!-- Metadata -->
                <flux:card variant="outline" size="sm" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="min-w-0">
                        <flux:text size="sm">{{ __('Subject') }}</flux:text>
                        <flux:text variant="strong" class="mt-0.5 truncate">
                            {{ $selectedLog->subject_type ? class_basename($selectedLog->subject_type) : '-' }}
                            @if ($selectedLog->subject_id)
                                <flux:text inline size="sm" class="font-mono">#{{ $selectedLog->subject_id }}
                                </flux:text>
                            @endif
                        </flux:text>
                    </div>
                    <div class="min-w-0">
                        <flux:text size="sm">{{ __('Log Channel') }}</flux:text>
                        <flux:text variant="strong" class="mt-0.5 truncate font-mono">
                            {{ $selectedLog->log_name ?? 'default' }}
                        </flux:text>
                    </div>
                    <div class="min-w-0">
                        <flux:text size="sm">{{ __('IP Address') }}</flux:text>
                        <flux:text variant="strong" class="mt-0.5 truncate font-mono">
                            {{ $selectedLog->ip_address ?? '-' }}
                        </flux:text>
                    </div>
                </flux:card>

                <!-- Attribute Changes -->
                @if ($changedFields !== [])
                    <flux:card variant="outline" size="sm" body="flush">
                        <flux:card.header>
                            <flux:card.heading>{{ __('Attribute Changes') }}</flux:card.heading>
                        </flux:card.header>

                        <flux:card.body>
                            <flux:table bleed class="whitespace-normal">
                                <flux:table.columns>
                                    <flux:table.column>{{ __('Field') }}</flux:table.column>
                                    <flux:table.column>{{ __('Before') }}</flux:table.column>
                                    <flux:table.column>{{ __('After') }}</flux:table.column>
                                </flux:table.columns>

                                <flux:table.rows>
                                    @foreach ($changedFields as $field)
                                        @php
                                            $hasOld = array_key_exists($field, $oldValues);
                                            $hasNew = array_key_exists($field, $newValues);
                                        @endphp
                                        <flux:table.row wire:key="attribute-change-{{ $field }}">
                                            <flux:table.cell variant="strong"
                                                class="align-top font-mono text-xs whitespace-normal">
                                                {{ $field }}
                                            </flux:table.cell>
                                            <flux:table.cell class="align-top wrap-break-word whitespace-normal">
                                                @if ($hasOld)
                                                    <flux:text inline color="rose"
                                                        class="font-mono text-xs whitespace-pre-wrap">
                                                        {{ $formatValue($oldValues[$field]) }}</flux:text>
                                                @else
                                                    <flux:text inline variant="subtle">—</flux:text>
                                                @endif
                                            </flux:table.cell>
                                            <flux:table.cell variant="strong"
                                                class="align-top wrap-break-word whitespace-normal">
                                                @if ($hasNew)
                                                    <flux:text inline color="emerald" variant="strong"
                                                        class="font-mono text-xs whitespace-pre-wrap">
                                                        {{ $formatValue($newValues[$field]) }}</flux:text>
                                                @else
                                                    <flux:text inline variant="subtle">—</flux:text>
                                                @endif
                                            </flux:table.cell>
                                        </flux:table.row>
                                    @endforeach
                                </flux:table.rows>
                            </flux:table>
                        </flux:card.body>
                    </flux:card>
                @endif

                <!-- Properties -->
                @php($logProperties = $selectedLog->properties)
                @if ($logProperties !== null && $logProperties->isNotEmpty())
                    <flux:card variant="outline" size="sm" body="flush">
                        <flux:card.header>
                            <flux:card.heading>{{ __('Properties') }}</flux:card.heading>
                        </flux:card.header>

                        <flux:card.body>
                            <flux:table bleed class="whitespace-normal">
                                <flux:table.columns>
                                    <flux:table.column>{{ __('Key') }}</flux:table.column>
                                    <flux:table.column>{{ __('Value') }}</flux:table.column>
                                </flux:table.columns>

                                <flux:table.rows>
                                    @foreach ($logProperties as $key => $value)
                                        <flux:table.row wire:key="property-{{ $key }}">
                                            <flux:table.cell variant="strong"
                                                class="align-top font-mono text-xs whitespace-normal">
                                                {{ $key }}
                                            </flux:table.cell>
                                            <flux:table.cell class="align-top wrap-break-word whitespace-normal">
                                                <flux:text inline class="font-mono text-xs whitespace-pre-wrap">
                                                    {{ $formatValue($value) }}</flux:text>
                                            </flux:table.cell>
                                        </flux:table.row>
                                    @endforeach
                                </flux:table.rows>
                            </flux:table>
                        </flux:card.body>
                    </flux:card>
                @endif
            </div>
        @endif

        <flux:separator variant="subtle" />

        <div class="flex">
            <flux:spacer />
            <div class="flex gap-2">
                <flux:modal.close>
                    <flux:button variant="primary" size="sm">{{ __('Close') }}</flux:button>
                </flux:modal.close>
            </div>
        </div>
    </div>
</flux:modal>
