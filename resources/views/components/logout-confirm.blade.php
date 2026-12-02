{{--
    Shared logout confirmation dialog. Every "Log out" trigger opens this dialog
    (flux:modal.trigger name="confirm-logout") and the real POST happens here.
--}}
<form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
    @csrf
</form>

<flux:modal name="confirm-logout" class="max-w-sm">
    {{-- Flux forwards extra attributes to the <ui-modal> host, so name the native dialog itself. --}}
    <div class="space-y-6" data-test="logout-confirm-dialog"
        x-init="$el.closest('dialog')?.setAttribute('aria-labelledby', 'logout-confirm-heading')">
        <div>
            <flux:heading size="lg" id="logout-confirm-heading">{{ __('Log out?') }}</flux:heading>
            <flux:text class="mt-2">
                {{ __('You will be signed out of your account and need to log in again to continue.') }}
            </flux:text>
        </div>

        <div class="flex justify-end gap-2">
            <flux:modal.close>
                <flux:button variant="ghost" size="sm" autofocus data-test="logout-confirm-cancel">
                    {{ __('Cancel') }}
                </flux:button>
            </flux:modal.close>

            <flux:button type="submit" form="logout-form" variant="danger" size="sm"
                icon="arrow-right-start-on-rectangle" data-test="logout-confirm-submit">
                {{ __('Log out') }}
            </flux:button>
        </div>
    </div>
</flux:modal>
