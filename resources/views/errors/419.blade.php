@extends('errors.layout', [
    'code' => '419',
    'title' => __('Page Expired'),
    'message' => __('Sorry, your session has expired. Please refresh and try again.'),
])

@section('actions')
    <flux:button href="{{ url()->current() }}" variant="primary" icon="arrow-path" class="w-full sm:w-auto">
        {{ __('Refresh Page') }}
    </flux:button>
    <flux:button href="{{ url('/login') }}" variant="subtle" icon="arrow-right" class="w-full sm:w-auto">
        {{ __('Log In') }}
    </flux:button>
@endsection
