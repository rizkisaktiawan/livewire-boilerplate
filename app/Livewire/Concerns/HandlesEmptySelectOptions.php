<?php

namespace App\Livewire\Concerns;

trait HandlesEmptySelectOptions
{
    /**
     * Localized placeholder shown when the source table has no rows yet.
     */
    abstract protected function emptyMessage(): string;

    /**
     * Lock the control and show the empty-state placeholder instead of an empty dropdown.
     */
    public function mount(): void
    {
        parent::mount();

        if ($this->data === [] && ! $this->disabled) {
            $this->placeholder = __($this->emptyMessage());
            $this->disabled = true;
        }
    }
}
