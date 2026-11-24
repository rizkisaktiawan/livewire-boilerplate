@extends('errors.layout', [
    'code' => '403',
    'title' => __('Forbidden'),
    'message' => __($exception->getMessage() ?: 'Sorry, you are not authorized to access this page.'),
])

@section('actions')
    <flux:button href="{{ url('/dashboard') }}" variant="primary" icon="home" class="w-full sm:w-auto">
        {{ __('Back to Dashboard') }}
    </flux:button>
    <flux:button href="javascript:history.back()" variant="subtle" icon="arrow-left" class="w-full sm:w-auto">
        {{ __('Go Back') }}
    </flux:button>
@endsection
