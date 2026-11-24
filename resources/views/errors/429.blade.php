@extends('errors.layout', [
    'code' => '429',
    'title' => __('Too Many Requests'),
    'message' => __('Sorry, you are making too many requests to our servers. Please slow down.'),
])

@section('actions')
    <flux:button href="{{ url('/dashboard') }}" variant="primary" icon="home" class="w-full sm:w-auto">
        {{ __('Back to Dashboard') }}
    </flux:button>
@endsection
