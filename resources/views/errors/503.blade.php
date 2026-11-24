@extends('errors.layout', [
    'code' => '503',
    'title' => __('Service Unavailable'),
    'message' => __('Service is temporarily unavailable. Please check back soon.'),
])

@section('actions')
    <flux:button href="{{ url()->current() }}" variant="primary" icon="arrow-path" class="w-full sm:w-auto">
        {{ __('Try Again') }}
    </flux:button>
@endsection
