@extends('errors.layout', [
    'code' => '503',
    'title' => 'Layanan Tidak Tersedia',
    'message' => 'Layanan sedang tidak tersedia untuk sementara waktu. Silakan coba beberapa saat lagi.',
])

@section('actions')
    <flux:button href="{{ url()->current() }}" variant="primary" icon="arrow-path" class="w-full sm:w-auto">
        Coba Lagi
    </flux:button>
@endsection
