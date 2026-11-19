@props(['paginator' => null])

<x-datatable :paginator="$paginator">
    @isset($head)
        <x-slot:head>
            {{ $head }}
        </x-slot:head>
    @endisset

    {{ $slot }}
</x-datatable>
