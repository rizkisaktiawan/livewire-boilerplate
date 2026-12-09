<?php

namespace App\Modules\Files\Livewire;

use App\Modules\Files\Models\Attachment;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Title('Files')]
class Index extends Component
{
    use WithFileUploads;

    public mixed $file = null;

    public function upload(): void
    {
        abort_unless(Gate::allows('manage-files'), 403);

        $this->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,gif,webp,pdf,csv,txt,doc,docx,xls,xlsx'],
        ]);

        if (! $this->file instanceof TemporaryUploadedFile) {
            return;
        }

        $path = $this->file->store('attachments', config('filesystems.default'));

        if ($path === false) {
            throw new RuntimeException(__('Unable to store the uploaded file.'));
        }

        Attachment::create([
            'user_id' => auth()->id(),
            'name' => $this->file->getClientOriginalName(),
            'path' => $path,
            'disk' => config('filesystems.default'),
            'mime_type' => $this->file->getMimeType(),
            'size' => $this->file->getSize(),
        ]);

        $this->file = null;

        Flux::toast(variant: 'success', text: __('File uploaded.'));
    }

    public function delete(string $id): void
    {
        abort_unless(Gate::allows('manage-files'), 403);

        $attachment = Attachment::findOrFail($id);

        Storage::disk($attachment->disk)->delete($attachment->path);
        $attachment->delete();

        Flux::toast(text: __('File deleted.'));
    }

    public function download(string $id): StreamedResponse
    {
        abort_unless(Gate::allows('manage-files'), 403);

        $attachment = Attachment::findOrFail($id);

        return Storage::disk($attachment->disk)->download($attachment->path, $attachment->name);
    }

    public function render(): View
    {
        abort_unless(Gate::allows('manage-files'), 403);

        return view('files::index', [
            'attachments' => Attachment::with('user')->latest()->paginate(15),
        ]);
    }
}
