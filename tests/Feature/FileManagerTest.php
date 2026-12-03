<?php

use App\Models\User;
use App\Modules\Files\Livewire\Index;
use App\Modules\Files\Models\Attachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('local');
    config(['filesystems.default' => 'local']);
});

test('a user with permission can upload and download a file', function () {
    actingAsAdmin();

    Livewire::test(Index::class)
        ->set('file', UploadedFile::fake()->create('report.pdf', 100, 'application/pdf'))
        ->call('upload')
        ->assertHasNoErrors();

    $attachment = Attachment::firstOrFail();

    Storage::disk('local')->assertExists($attachment->path);

    Livewire::test(Index::class)
        ->call('download', $attachment->id)
        ->assertFileDownloaded('report.pdf');
});

test('a user without permission cannot upload a file', function () {
    $user = User::factory()->create();
    Auth::guard('web')->setUser($user);
    Auth::shouldUse('web');

    Livewire::test(Index::class)
        ->assertForbidden();
});

test('uploaded files are validated', function () {
    actingAsAdmin();

    Livewire::test(Index::class)
        ->set('file', UploadedFile::fake()->create('script.exe', 10, 'application/octet-stream'))
        ->call('upload')
        ->assertHasErrors(['file']);

    expect(Attachment::count())->toBe(0);
});

test('deleting a file removes the record and the stored file', function () {
    actingAsAdmin();

    Livewire::test(Index::class)
        ->set('file', UploadedFile::fake()->create('notes.txt', 1, 'text/plain'))
        ->call('upload');

    $attachment = Attachment::firstOrFail();

    Livewire::test(Index::class)
        ->call('delete', $attachment->id);

    expect(Attachment::count())->toBe(0);
    Storage::disk('local')->assertMissing($attachment->path);
});
