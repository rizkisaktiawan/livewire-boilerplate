@extends('errors.layout', [
    'code' => '500',
    'title' => __('Server Error'),
    'message' => __('Whoops, something went wrong on our servers.'),
])

@section('actions')
    <flux:button href="{{ url('/dashboard') }}" variant="primary" icon="home" class="w-full sm:w-auto">
        {{ __('Back to Dashboard') }}
    </flux:button>
    <flux:button href="{{ url()->current() }}" variant="subtle" icon="arrow-path" class="w-full sm:w-auto">
        {{ __('Try Again') }}
    </flux:button>
@endsection
