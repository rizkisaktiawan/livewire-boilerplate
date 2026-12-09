@extends('errors.layout', [
    'code' => '500',
    'title' => 'Kesalahan Peladen',
    'message' => 'Wah, terjadi kesalahan pada peladen kami.',
])

@section('actions')
    <flux:button href="{{ url('/dashboard') }}" variant="primary" icon="home" class="w-full sm:w-auto">
        Kembali ke Dasbor
    </flux:button>
    <flux:button href="{{ url()->current() }}" variant="subtle" icon="arrow-path" class="w-full sm:w-auto">
        Coba Lagi
    </flux:button>
@endsection
