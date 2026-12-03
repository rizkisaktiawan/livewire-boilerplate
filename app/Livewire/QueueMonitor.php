<?php

namespace App\Livewire;

use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use stdClass;

#[Title('Queue monitor')]
class QueueMonitor extends Component
{
    use WithPagination;

    public int $perPage = 15;

    /**
     * Failed jobs, newest first.
     *
     * @return LengthAwarePaginator<int, stdClass>
     */
    public function failedJobs(): LengthAwarePaginator
    {
        return DB::table('failed_jobs')
            ->orderByDesc('failed_at')
            ->paginate($this->perPage);
    }

    public function retry(string $uuid): void
    {
        abort_unless(Gate::allows('manage-queue'), 403);

        Artisan::call('queue:retry', ['id' => [$uuid]]);

        Flux::toast(variant: 'success', text: __('Job queued for retry.'));
    }

    public function forget(string $uuid): void
    {
        abort_unless(Gate::allows('manage-queue'), 403);

        Artisan::call('queue:forget', ['id' => $uuid]);

        Flux::toast(text: __('Failed job removed.'));
    }

    public function flush(): void
    {
        abort_unless(Gate::allows('manage-queue'), 403);

        Artisan::call('queue:flush');

        Flux::toast(text: __('All failed jobs removed.'));
    }

    public function render(): View
    {
        abort_unless(Gate::allows('manage-queue'), 403);

        return view('livewire.queue-monitor', [
            'jobs' => $this->failedJobs(),
        ]);
    }
}
