<flux:callout color="green" icon="check-circle" heading="{{ __('System Status: Operational') }}"
    text="{{ __('PHP :version · Database :driver connected · :date', [
        'version' => PHP_VERSION,
        'driver' => config('database.default'),
        'date' => now()->format('D, M j, Y'),
    ]) }}" />
