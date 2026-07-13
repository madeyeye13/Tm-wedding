<?php

namespace App\Livewire\Admin;

use App\Models\GiftAccount;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class GiftAccountManager extends Component
{
    use WithPagination;

    public bool $showForm = false;
    public ?int $editId = null;
    public string $label = '';
    public string $currency = 'NGN';
    public string $bank_name = '';
    public string $account_name = '';
    public string $account_number = '';
    public ?int $deleteId = null;
    public bool $showModal = false;

    protected function rules(): array
    {
        return [
            'label' => 'nullable|max:120',
            'currency' => 'required|max:10',
            'bank_name' => 'required|max:120',
            'account_name' => 'required|max:120',
            'account_number' => 'required|max:50',
        ];
    }

    public function openForm(?int $id = null): void
    {
        $this->editId = $id;
        if ($id) {
            $acc = GiftAccount::findOrFail($id);
            $this->label = $acc->label ?? '';
            $this->currency = $acc->currency;
            $this->bank_name = $acc->bank_name;
            $this->account_name = $acc->account_name;
            $this->account_number = $acc->account_number;
        } else {
            $this->reset(['label', 'currency', 'bank_name', 'account_name', 'account_number']);
            $this->currency = 'NGN';
        }
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();
        $data = [
            'label' => $this->label ?: null,
            'currency' => $this->currency,
            'bank_name' => $this->bank_name,
            'account_name' => $this->account_name,
            'account_number' => $this->account_number,
        ];
        
        if ($this->editId) {
            GiftAccount::findOrFail($this->editId)->update($data);
            $msg = 'Account updated.';
        } else {
            GiftAccount::create($data + ['sort_order' => GiftAccount::max('sort_order') + 1]);
            $msg = 'Account added.';
        }
        
        $this->showForm = false;
        $this->resetPage();
        $this->dispatch('toast', message: $msg, type: 'success');
    }

    public function toggleEnabled(int $id): void
    {
        $acc = GiftAccount::find($id);
        if ($acc) {
            $acc->update(['enabled' => !$acc->enabled]);
        }
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->showModal = true;
    }

    public function deleteAccount(): void
    {
        GiftAccount::find($this->deleteId)?->delete();
        $this->showModal = false;
        $this->deleteId = null;
        $this->dispatch('toast', message: 'Account deleted.', type: 'success');
    }

    public function cancelDelete(): void
    {
        $this->showModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        return view('livewire.admin.gift-account-manager', [
            'accounts' => GiftAccount::orderBy('sort_order')->paginate(10),
            'total' => GiftAccount::count(),
        ]);
    }
}