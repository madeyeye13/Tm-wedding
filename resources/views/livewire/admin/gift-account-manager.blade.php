<div>
    <style>
        @media (max-width: 768px) {
            .admin-table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                border: 1px solid var(--color-border);
                width: 100%;
                max-width: 100%;
                box-sizing: border-box;
            }
            .admin-table-wrapper table {
                width: 100%;
                min-width: 0 !important;
                border-collapse: collapse;
                margin: 0;
            }
            .admin-table-wrapper thead {
                display: none;
            }
            .admin-table-wrapper tr {
                display: block;
                border: 1px solid rgba(0, 0, 0, 0.08);
                border-radius: 0.75rem;
                margin-bottom: 1rem;
                background: white;
                overflow: hidden;
            }
            .admin-table-wrapper td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                width: 100%;
                padding: 0.75rem 1rem;
                border: none;
                border-bottom: 1px solid rgba(0, 0, 0, 0.08);
                white-space: normal !important;
                word-break: break-word;
                overflow-wrap: anywhere;
                box-sizing: border-box;
            }
            .admin-table-wrapper td:last-child {
                border-bottom: none;
            }
            .admin-table-wrapper td:before {
                content: '';
                width: 40%;
                flex-shrink: 0;
                font-weight: 600;
                color: var(--color-obsidian);
                padding-right: 0.75rem;
                white-space: normal;
                text-align: left;
            }
            .admin-table-wrapper td:nth-of-type(1):before { content: 'Label'; }
            .admin-table-wrapper td:nth-of-type(2):before { content: 'Account Name'; }
            .admin-table-wrapper td:nth-of-type(3):before { content: 'Bank'; }
            .admin-table-wrapper td:nth-of-type(4):before { content: 'Currency'; }
            .admin-table-wrapper td:nth-of-type(5):before { content: 'Status'; }
            .admin-table-wrapper td:nth-of-type(6):before { content: 'Actions'; }
            .admin-table-wrapper td > * {
                max-width: 60%;
            }
            .action-buttons {
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
                justify-content: flex-start;
                width: 100%;
            }
            .action-buttons button {
                flex: 1 1 auto;
                min-width: 0;
            }
            .responsive-grid-cols-2 {
                display: grid;
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }
    </style>

    {{-- Header --}}
    <div class="mb-8">
        <h1 style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
            Gift Accounts
        </h1>
        <p style="color: var(--color-muted); font-size: 0.9375rem;">
            Manage bank accounts and payment details for receiving gifts.
        </p>
    </div>

    {{-- Total Card --}}
    <div style="background: white; border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 2rem;">
        <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Accounts</p>
        <p style="font-family: var(--font-serif); font-size: 2.75rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $total }}</p>
    </div>

    {{-- Add Button --}}
    <div style="margin-bottom: 2rem;">
        <button wire:click="openForm()" class="btn-gold" style="padding: 0.75rem 1.5rem;">
            + Add Account
        </button>
    </div>

    {{-- Accounts Table --}}
    <div class="admin-table-wrapper" style="background: white; border: 1px solid var(--color-border); overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--color-ivory); border-bottom: 1px solid var(--color-border);">
                        <th style="padding: 1rem; text-align: left; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">Label</th>
                        <th style="padding: 1rem; text-align: left; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">Account Name</th>
                        <th style="padding: 1rem; text-align: left; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">Bank</th>
                        <th style="padding: 1rem; text-align: left; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">Currency</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $account)
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem;">
                                <span style="font-weight: 500;">{{ $account->label ?? '—' }}</span>
                            </td>
                            <td style="padding: 1rem;">
                                <span>{{ $account->account_name }}</span>
                            </td>
                            <td style="padding: 1rem;">
                                <span style="font-size: 0.875rem;">{{ $account->bank_name }}</span>
                            </td>
                            <td style="padding: 1rem;">
                                <span style="display: inline-block; background: var(--color-gold); color: white; padding: 0.25rem 0.75rem; border-radius: 3px; font-size: 0.75rem; font-weight: 600;">{{ $account->currency }}</span>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <button wire:click="toggleEnabled({{ $account->id }})" style="background: none; border: none; cursor: pointer; font-size: 1.5rem;">
                                    {{ $account->enabled ? '✅' : '❌' }}
                                </button>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <div class="action-buttons" style="display: flex; gap: 0.5rem; justify-content: center;">
                                    <button wire:click="openForm({{ $account->id }})" style="padding: 0.5rem 0.75rem; border: 1px solid var(--color-border); background: white; cursor: pointer; font-size: 0.75rem;">
                                        Edit
                                    </button>
                                    <button wire:click="confirmDelete({{ $account->id }})" style="padding: 0.5rem 0.75rem; border: 1px solid #ef4444; background: #fee2e2; color: #dc2626; cursor: pointer; font-size: 0.75rem;">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 2rem; text-align: center; color: var(--color-muted);">
                                No accounts yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-8">
        {{ $accounts->links() }}
    </div>

    {{-- Form Modal --}}
    @if($showForm)
        <div style="position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
            <div style="background: white; border: 1px solid var(--color-border); padding: 2rem; max-width: 500px; width: 90%;">
                <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
                    {{ $editId ? 'Edit Account' : 'Add Account' }}
                </h2>

                <form wire:submit.prevent="save" class="space-y-4">
                    <div>
                        <label class="form-label">Label (Optional)</label>
                        <input wire:model="label" type="text" placeholder="e.g. Naira Account" class="form-input">
                    </div>

                    <div class="grid grid-cols-2 gap-4 responsive-grid-cols-2">
                        <div>
                            <label class="form-label">Currency</label>
                            <select wire:model="currency" class="form-input">
                                <option value="NGN">NGN (Nigeria)</option>
                                <option value="USD">USD (US)</option>
                                <option value="GBP">GBP (UK)</option>
                                <option value="EUR">EUR (Europe)</option>
                                <option value="CAD">CAD (Canada)</option>
                                <option value="AUD">AUD (Australia)</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Bank Name</label>
                            <input wire:model="bank_name" type="text" placeholder="e.g. First Bank" class="form-input">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Account Name</label>
                        <input wire:model="account_name" type="text" placeholder="e.g. Tochi & Manna" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Account Number</label>
                        <input wire:model="account_number" type="text" placeholder="e.g. 1234567890" class="form-input">
                    </div>

                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <button type="button" wire:click="$set('showForm', false)" class="btn-outline-gold" style="flex: 1; padding: 0.75rem;">
                            Cancel
                        </button>
                        <button type="submit" class="btn-gold" style="flex: 1; padding: 0.75rem;">
                            {{ $editId ? 'Update' : 'Add' }} Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Delete Modal --}}
    @if($showModal)
        <div style="position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
            <div style="background: white; border: 1px solid var(--color-border); padding: 2rem; max-width: 400px;">
                <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1rem;">
                    Delete Account?
                </h2>
                <p style="color: var(--color-muted); margin-bottom: 2rem;">
                    This action cannot be undone.
                </p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <button wire:click="cancelDelete" class="btn-outline-gold" style="padding: 0.75rem;">
                        Cancel
                    </button>
                    <button wire:click="deleteAccount" class="btn-gold" style="padding: 0.75rem; background: #ef4444; border-color: #ef4444;">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>