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
            .admin-table-wrapper td:nth-of-type(2):before { content: 'Currency'; }
            .admin-table-wrapper td:nth-of-type(3):before { content: 'URL'; }
            .admin-table-wrapper td:nth-of-type(4):before { content: 'Status'; }
            .admin-table-wrapper td:nth-of-type(5):before { content: 'Actions'; }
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
            Gift Links
        </h1>
        <p style="color: var(--color-muted); font-size: 0.9375rem;">
            Manage payment links (Revolut, Cash App, etc.) with currency tags and descriptions
        </p>
    </div>

    {{-- Total Card --}}
    <div style="background: white; border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 2rem;">
        <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Links</p>
        <p style="font-family: var(--font-serif); font-size: 2.75rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $total }}</p>
    </div>

    {{-- Add Button --}}
    <div style="margin-bottom: 2rem;">
        <button wire:click="openForm()" class="btn-gold" style="padding: 0.75rem 1.5rem;">
            + Add Link
        </button>
    </div>

    {{-- Links Table --}}
    <div class="admin-table-wrapper" style="background: white; border: 1px solid var(--color-border); overflow: hidden;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--color-ivory); border-bottom: 1px solid var(--color-border);">
                        <th style="padding: 1rem; text-align: left; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">Label</th>
                        <th style="padding: 1rem; text-align: left; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">Currency</th>
                        <th style="padding: 1rem; text-align: left; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">URL</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                        <th style="padding: 1rem; text-align: center; font-size: 0.8125rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($links as $link)
                        <tr style="border-bottom: 1px solid var(--color-border);">
                            <td style="padding: 1rem;">
                                <span style="font-weight: 500;">{{ $link->label }}</span>
                            </td>
                            <td style="padding: 1rem;">
                                @if($link->currency_tag)
                                    <span style="display: inline-block; background: var(--color-gold); color: white; padding: 0.25rem 0.75rem; border-radius: 3px; font-size: 0.75rem; font-weight: 600;">{{ $link->currency_tag }}</span>
                                @else
                                    <span style="color: var(--color-muted); font-size: 0.875rem;">—</span>
                                @endif
                            </td>
                            <td style="padding: 1rem;">
                                <a href="{{ $link->url }}" target="_blank" style="color: var(--color-gold); font-size: 0.875rem; text-decoration: none; word-break: break-all;">
                                    {{ Str::limit($link->url, 50) }} ↗
                                </a>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <button wire:click="toggleEnabled({{ $link->id }})" style="background: none; border: none; cursor: pointer; font-size: 1.5rem;">
                                    {{ $link->enabled ? '✅' : '❌' }}
                                </button>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <div class="action-buttons" style="display: flex; gap: 0.5rem; justify-content: center;">
                                    <button wire:click="openForm({{ $link->id }})" style="padding: 0.5rem 0.75rem; border: 1px solid var(--color-border); background: white; cursor: pointer; font-size: 0.75rem;">
                                        Edit
                                    </button>
                                    <button wire:click="confirmDelete({{ $link->id }})" style="padding: 0.5rem 0.75rem; border: 1px solid #ef4444; background: #fee2e2; color: #dc2626; cursor: pointer; font-size: 0.75rem;">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 2rem; text-align: center; color: var(--color-muted);">
                                No links yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Form Modal --}}
    @if($showForm)
        <div style="position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
            <div style="background: white; border: 1px solid var(--color-border); padding: 2rem; max-width: 500px; width: 90%;">
                <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
                    {{ $editId ? 'Edit Link' : 'Add Link' }}
                </h2>

                <form wire:submit.prevent="save" class="space-y-4">
                    <div>
                        <label class="form-label">Label</label>
                        <input wire:model="label" type="text" placeholder="e.g. Revolut, Cash App" class="form-input">
                    </div>

                    <div>
                        <label class="form-label">URL</label>
                        <input wire:model="url" type="url" placeholder="https://revolut.me/..." class="form-input">
                    </div>

                    <div class="grid grid-cols-2 gap-4 responsive-grid-cols-2">
                        <div>
                            <label class="form-label">Currency Tag (Optional)</label>
                            <input wire:model="currency_tag" type="text" placeholder="e.g. USD, GBP, AUD" class="form-input">
                            <p class="text-xs mt-1" style="color:var(--color-muted);">Shows as a badge on the button</p>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Description (Optional)</label>
                        <input wire:model="description" type="text" placeholder="e.g. Follow this link to send me money on Revolut" class="form-input">
                        <p class="text-xs mt-1" style="color:var(--color-muted);">Shown under the link label on the gifts page</p>
                    </div>

                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <button type="button" wire:click="$set('showForm', false)" class="btn-outline-gold" style="flex: 1; padding: 0.75rem;">
                            Cancel
                        </button>
                        <button type="submit" class="btn-gold" style="flex: 1; padding: 0.75rem;">
                            {{ $editId ? 'Update' : 'Add' }} Link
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
                    Delete Link?
                </h2>
                <p style="color: var(--color-muted); margin-bottom: 2rem;">
                    This action cannot be undone.
                </p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <button wire:click="cancelDelete" class="btn-outline-gold" style="padding: 0.75rem;">
                        Cancel
                    </button>
                    <button wire:click="deleteLink" class="btn-gold" style="padding: 0.75rem; background: #ef4444; border-color: #ef4444;">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>