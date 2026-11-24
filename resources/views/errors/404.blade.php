@extends('errors.layout', [
    'code' => '404',
    'title' => __('Page Not Found'),
    'message' => __('Sorry, the page you are looking for could not be found.'),
])

@section('actions')
    <flux:button href="{{ url('/dashboard') }}" variant="primary" icon="home" class="w-full sm:w-auto">
        {{ __('Back to Dashboard') }}
    </flux:button>
    <flux:button href="javascript:history.back()" variant="subtle" icon="arrow-left" class="w-full sm:w-auto">
        {{ __('Go Back') }}
    </flux:button>
@endsection
