<?php

namespace App\Livewire\Settings;

use App\Models\Setting;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use RuntimeException;

#[Title('Application settings')]
class Application extends Component
{
    use WithFileUploads;

    public string $appName = '';

    public string $companyName = '';

    public string $companyEmail = '';

    public string $companyPhone = '';

    public string $companyAddress = '';

    public string $timezone = 'UTC';

    public string $locale = 'en';

    public ?string $logoPath = null;

    public mixed $logo = null;

    public function mount(): void
    {
        abort_unless(Gate::allows('manage-settings'), 403);

        $this->appName = Setting::get('app_name') ?? (string) config('app.name');
        $this->companyName = Setting::get('company_name') ?? '';
        $this->companyEmail = Setting::get('company_email') ?? '';
        $this->companyPhone = Setting::get('company_phone') ?? '';
        $this->companyAddress = Setting::get('company_address') ?? '';
        $this->timezone = Setting::get('timezone') ?? (string) config('app.timezone');
        $this->locale = Setting::get('locale') ?? (string) config('app.locale');
        $this->logoPath = Setting::get('logo_path');
    }

    public function save(): mixed
    {
        abort_unless(Gate::allows('manage-settings'), 403);

        $this->validate([
            'appName' => ['required', 'string', 'max:100'],
            'companyName' => ['nullable', 'string', 'max:150'],
            'companyEmail' => ['nullable', 'email', 'max:150'],
            'companyPhone' => ['nullable', 'string', 'max:50'],
            'companyAddress' => ['nullable', 'string', 'max:500'],
            'timezone' => ['required', 'timezone'],
            'locale' => ['required', 'string', 'in:en,id'],
            'logo' => ['nullable', 'image', 'max:1024'],
        ]);

        $logoPath = $this->logoPath;

        if ($this->logo instanceof TemporaryUploadedFile) {
            if ($logoPath !== null) {
                Storage::disk('public')->delete($logoPath);
            }

            $storedPath = $this->logo->store('branding', 'public');

            if ($storedPath === false) {
                throw new RuntimeException('Unable to store the uploaded logo.');
            }

            $logoPath = $storedPath;
        }

        Setting::setMany([
            'app_name' => $this->appName,
            'company_name' => $this->companyName !== '' ? $this->companyName : null,
            'company_email' => $this->companyEmail !== '' ? $this->companyEmail : null,
            'company_phone' => $this->companyPhone !== '' ? $this->companyPhone : null,
            'company_address' => $this->companyAddress !== '' ? $this->companyAddress : null,
            'timezone' => $this->timezone,
            'locale' => $this->locale,
            'logo_path' => $logoPath,
        ]);

        $this->logoPath = $logoPath;
        $this->logo = null;

        app()->setLocale($this->locale);
        session(['locale' => $this->locale]);

        Flux::toast(variant: 'success', text: __('Application settings saved.'));

        return $this->redirect(request()->header('Referer'), navigate: true);
    }

    public function removeLogo(): void
    {
        abort_unless(Gate::allows('manage-settings'), 403);

        if ($this->logoPath !== null) {
            Storage::disk('public')->delete($this->logoPath);
        }

        $this->logoPath = null;
        Setting::setMany(['logo_path' => null]);

        Flux::toast(text: __('Logo removed.'));
    }

    public function render(): View
    {
        abort_unless(Gate::allows('manage-settings'), 403);

        return view('livewire.settings.application', [
            'timezones' => timezone_identifiers_list(),
            'locales' => ['en' => 'English', 'id' => 'Bahasa Indonesia'],
        ]);
    }
}
