<?php

use App\Models\User;

it('asks for confirmation before logging out', function () {
    $user = User::factory()->create();

    $html = $this->actingAs($user)->get(route('dashboard'))->assertOk()->getContent();

    expect($html)
        ->toContain('data-test="logout-confirm-dialog"')
        ->toContain('data-test="logout-confirm-cancel"')
        ->toContain('data-test="logout-confirm-submit"')
        ->toContain('id="logout-form"')
        ->toContain('form="logout-form"')
        ->toContain(route('logout'));
});

it('opens the confirmation dialog from every logout trigger instead of submitting a form', function () {
    $user = User::factory()->create();

    $html = $this->actingAs($user)->get(route('dashboard'))->assertOk()->getContent();

    // One trigger in the desktop user menu, one in the mobile user menu.
    expect(substr_count($html, 'data-test="logout-button"'))->toBe(2)
        ->and(substr_count($html, 'data-flux-modal-trigger'))->toBe(2)
        // Only the hidden confirmation form posts to the logout route.
        ->and(substr_count($html, 'action="'.route('logout').'"'))->toBe(1);
});
