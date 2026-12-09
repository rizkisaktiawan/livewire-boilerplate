@extends('errors.layout', [
    'code' => '429',
    'title' => 'Terlalu Banyak Permintaan',
    'message' => 'Maaf, Anda membuat terlalu banyak permintaan ke peladen kami. Harap tunggu sebentar.',
])

@section('actions')
    <flux:button href="{{ url('/dashboard') }}" variant="primary" icon="home" class="w-full sm:w-auto">
        Kembali ke Dasbor
    </flux:button>
@endsection
