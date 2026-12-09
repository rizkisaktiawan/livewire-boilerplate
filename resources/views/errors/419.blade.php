@extends('errors.layout', [
    'code' => '419',
    'title' => 'Sesi Berakhir',
    'message' => 'Maaf, sesi Anda telah kedaluwarsa. Silakan muat ulang dan coba lagi.',
])

@section('actions')
    <flux:button href="{{ url()->current() }}" variant="primary" icon="arrow-path" class="w-full sm:w-auto">
        Muat Ulang Halaman
    </flux:button>
    <flux:button href="{{ url('/login') }}" variant="subtle" icon="arrow-right" class="w-full sm:w-auto">
        Masuk
    </flux:button>
@endsection
