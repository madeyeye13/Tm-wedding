<div>
<div>
    {{-- Header --}}
    <style>
        @media (max-width: 768px) {
            .admin-table-wrapper {
                display: block;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                border: 1px solid var(--color-border);
                width: 100%;
                max-width: 100%;
                box-sizing: border-box;
                padding: 0.25rem;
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
                border: 1px solid rgba(0, 0, 0, 0.06);
                border-radius: 0.75rem;
                margin-bottom: 1rem;
                padding: 0.5rem 0;
                background: white;
            }
            .admin-table-wrapper td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                width: 100%;
                padding: 0.75rem 0.75rem 0.75rem 0;
                border: none;
                border-bottom: 1px solid rgba(0, 0, 0, 0.06);
                position: relative;
                white-space: normal !important;
                overflow-wrap: anywhere;
                word-break: break-word;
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
            .admin-table-wrapper td:nth-of-type(1):before { content: 'Name'; }
            .admin-table-wrapper td:nth-of-type(2):before { content: 'Message'; }
            .admin-table-wrapper td:nth-of-type(3):before { content: 'Status'; }
            .admin-table-wrapper td:nth-of-type(4):before { content: 'Actions'; }
            .admin-table-wrapper td > * {
                width: auto;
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
        }
    </style>
    <div class="mb-8">
        <h1 style="font-family: var(--font-serif); font-size: 2rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
            Wishes Manager
        </h1>
        <p style="color: var(--color-muted);">
            Review and approve wishes from your guests
        </p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
        <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">
                Hidden (Pending)
            </p>
            <p style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-gold); margin: 0.5rem 0;">
                {{ $totalPending }}
            </p>
        </div>

        <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">
                Visible (Approved)
            </p>
            <p style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-gold); margin: 0.5rem 0;">
                {{ $totalApproved }}
            </p>
        </div>
    </div>

    {{-- Filters & Search --}}
    <div style="background: white; border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 1.5rem;">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Filter --}}
            <div>
                <label class="form-label">Filter</label>
                <select wire:model.live="filter" class="form-input">
                    <option value="pending">Hidden (Pending Review)</option>
                    <option value="approved">Visible (Approved)</option>
                    <option value="all">All Wishes</option>
                </select>
            </div>

            {{-- Search --}}
            <div>
                <label class="form-label">Search</label>
                <input
                    type="text"
                    wire:model.live="search"
                    placeholder="Search by name or message..."
                    class="form-input"
                >
            </div>
        </div>
    </div>

    {{-- Wishes Table --}}
    @if ($wishes->count() > 0)
        <div class="admin-table-wrapper" style="background: white; border: 1px solid var(--color-border); overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--color-border); background: #fafafa;">
                        <th style="padding: 1rem; text-align: left; font-weight: 600; font-size: 0.875rem; color: var(--color-obsidian);">Name</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; font-size: 0.875rem; color: var(--color-obsidian);">Message</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600; font-size: 0.875rem; color: var(--color-obsidian);">Status</th>
                        <th style="padding: 1rem; text-align: center; font-weight: 600; font-size: 0.875rem; color: var(--color-obsidian);">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($wishes as $wish)
                        <tr style="border-bottom: 1px solid var(--color-border); hover:background: #fafafa;">
                            <td style="padding: 1rem; color: var(--color-obsidian); font-weight: 500;">{{ $wish->name }}</td>
                            <td style="padding: 1rem; color: var(--color-muted); font-size: 0.875rem;">
                                {{ Str::limit($wish->message, 60) }}
                            </td>
                            <td style="padding: 1rem;">
                                @if ($wish->is_visible)
                                    <span style="display: inline-block; background: #f0fdf4; color: #166534; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 600;">
                                        ✓ Visible
                                    </span>
                                @else
                                    <span style="display: inline-block; background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 600;">
                                        Hidden
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <div class="action-buttons">
                                @if (!$wish->is_visible)
                                    <button
                                        wire:click="approve({{ $wish->id }})"
                                        style="background: none; border: none; color: var(--color-gold); cursor: pointer; font-weight: 500; font-size: 0.875rem; text-decoration: underline;"
                                    >
                                        Approve
                                    </button>
                                @else
                                    <button
                                        wire:click="reject({{ $wish->id }})"
                                        style="background: none; border: none; color: #999; cursor: pointer; font-weight: 500; font-size: 0.875rem; text-decoration: underline;"
                                    >
                                        Hide
                                    </button>
                                @endif

                                <button
                                    wire:click="reject({{ $wish->id }})"
                                    style="background: none; border: none; color: #ef4444; cursor: pointer; font-weight: 500; font-size: 0.875rem; text-decoration: underline;"
                                    onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                                >
                                    Delete
                                </button>
                            </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $wishes->links() }}
        </div>
    @else
        <div style="background: white; border: 1px solid var(--color-border); padding: 2rem; text-align: center;">
            <p style="color: var(--color-muted); margin: 0;">
                No wishes found matching your filters.
            </p>
        </div>
    @endif
</div>