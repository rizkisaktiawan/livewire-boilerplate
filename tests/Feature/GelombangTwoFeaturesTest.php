<?php

use App\Livewire\GlobalSearch;
use App\Livewire\NotificationsMenu;
use App\Livewire\Settings\Security;
use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

test('global search component returns results', function () {
    $user = actingAsAdmin();
    $targetUser = User::factory()->create(['name' => 'Searchable User Test']);

    Livewire::test(GlobalSearch::class)
        ->set('query', 'Searchable')
        ->assertSeeText('Searchable User Test');
});

test('global search can search modules and pages', function () {
    $user = actingAsAdmin();

    Livewire::test(GlobalSearch::class)
        ->set('query', 'Dashboard')
        ->assertSee('Modules & Pages')
        ->assertSee('Dashboard');
});

test('global search resets query when closed', function () {
    actingAsAdmin();

    Livewire::test(GlobalSearch::class)
        ->set('query', 'Searchable')
        ->assertSet('query', 'Searchable')
        ->call('close')
        ->assertSet('query', '')
        ->assertSet('open', false);
});

test('notifications menu marks notifications as read', function () {
    $user = actingAsAdmin();

    $user->notify(new class extends Notification
    {
        public function via($notifiable): array
        {
            return ['database'];
        }

        public function toArray($notifiable): array
        {
            return [
                'title' => 'Test Notification',
                'body' => 'This is a test notification body',
                'icon' => 'information-circle',
            ];
        }
    });

    expect($user->unreadNotifications()->count())->toBe(1);

    $notificationId = $user->unreadNotifications()->first()->id;

    Livewire::test(NotificationsMenu::class)
        ->call('markAsRead', $notificationId);

    expect($user->fresh()->unreadNotifications()->count())->toBe(0);
});

test('security settings displays browser sessions and allows logout', function () {
    $user = actingAsAdmin();

    // Insert mock session
    DB::table('sessions')->insert([
        'id' => 'mock-session-id-123',
        'user_id' => $user->id,
        'ip_address' => '127.0.0.1',
        'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
        'payload' => 'test',
        'last_activity' => time(),
    ]);

    Livewire::test(Security::class)
        ->assertSee('127.0.0.1')
        ->call('logoutSession', 'mock-session-id-123');

    expect(DB::table('sessions')->where('id', 'mock-session-id-123')->exists())->toBeFalse();
});
