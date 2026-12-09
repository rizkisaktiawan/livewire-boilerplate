@extends('errors.layout', [
    'code' => '403',
    'title' => 'Akses Dilarang',
    'message' => 'Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.',
])

@section('actions')
    <flux:button href="{{ url('/dashboard') }}" variant="primary" icon="home" class="w-full sm:w-auto">
        Kembali ke Dasbor
    </flux:button>
    <flux:button href="javascript:history.back()" variant="subtle" icon="arrow-left" class="w-full sm:w-auto">
        Kembali
    </flux:button>
@endsection
