<?php

namespace App\Livewire\Admin;

use App\Models\GiftLink;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class GiftLinkManager extends Component
{
    public bool $showForm = false;
    public ?int $editId = null;
    public string $label = '';
    public string $url = '';
    public string $currency_tag = '';
    public string $description = '';
    public ?int $deleteId = null;
    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'label' => 'required|max:120',
            'url' => 'required|url|max:500',
            'currency_tag' => 'nullable|max:10',
            'description' => 'nullable|max:200',
        ];
    }

    public function openForm(?int $id = null): void
    {
        $this->editId = $id;
        if ($id) {
            $link = GiftLink::findOrFail($id);
            $this->label = $link->label;
            $this->url = $link->url;
            $this->currency_tag = $link->currency_tag ?? '';
            $this->description = $link->description ?? '';
        } else {
            $this->reset(['label', 'url', 'currency_tag', 'description']);
        }
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();
        $data = [
            'label' => $this->label,
            'url' => $this->url,
            'currency_tag' => $this->currency_tag ?: null,
            'description' => $this->description ?: null,
        ];
        
        if ($this->editId) {
            GiftLink::findOrFail($this->editId)->update($data);
            $msg = 'Link updated.';
        } else {
            GiftLink::create($data + ['sort_order' => GiftLink::max('sort_order') + 1]);
            $msg = 'Link added.';
        }
        
        $this->showForm = false;
        $this->dispatch('toast', message: $msg, type: 'success');
    }

    public function toggleEnabled(int $id): void
    {
        $link = GiftLink::find($id);
        if ($link) {
            $link->update(['enabled' => !$link->enabled]);
        }
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->showModal = true;
    }

    public function deleteLink(): void
    {
        GiftLink::find($this->deleteId)?->delete();
        $this->showModal = false;
        $this->deleteId = null;
        $this->dispatch('toast', message: 'Link deleted.', type: 'success');
    }

    public function cancelDelete(): void
    {
        $this->showModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        return view('livewire.admin.gift-link-manager', [
            'links' => GiftLink::orderBy('sort_order')->get(),
            'total' => GiftLink::count(),
        ]);
    }
}