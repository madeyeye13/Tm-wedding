<div>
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
            .admin-table-wrapper td:nth-of-type(2):before { content: 'Email'; }
            .admin-table-wrapper td:nth-of-type(3):before { content: 'Attending'; }
            .admin-table-wrapper td:nth-of-type(4):before { content: 'Party Size'; }
            .admin-table-wrapper td:nth-of-type(5):before { content: 'Check-in'; }
            .admin-table-wrapper td:nth-of-type(6):before { content: 'Actions'; }
            .admin-table-wrapper td > * {
                width: auto;
                max-width: 60%;
            }
            .admin-table-wrapper td span,
            .admin-table-wrapper td div {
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
            .responsive-grid-cols-3 {
                grid-template-columns: 1fr !important;
            }
            .responsive-grid-cols-3 > div {
                min-width: 0;
            }
        }
    </style>

    {{-- Header --}}
    <div class="mb-8">
        <h1 style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
            Guest Responses
        </h1>
        <p style="color: var(--color-muted); font-size: 0.9375rem;">
            Manage all RSVP responses and track check-ins
        </p>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
        {{-- Total RSVPs --}}
        <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total RSVPs</p>
            <p style="font-family: var(--font-serif); font-size: 2.75rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $stats['total'] }}</p>
        </div>

        {{-- Attending --}}
        <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">✓ Attending</p>
            <p style="font-family: var(--font-serif); font-size: 2.75rem; color: #10b981; margin: 0.75rem 0;">{{ $stats['attending'] }}</p>
        </div>

        {{-- Declined --}}
        <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">✗ Declined</p>
            <p style="font-family: var(--font-serif); font-size: 2.75rem; color: #ef4444; margin: 0.75rem 0;">{{ $stats['declined'] }}</p>
        </div>

        {{-- Headcount --}}
        <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Headcount</p>
            <p style="font-family: var(--font-serif); font-size: 2.75rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $stats['totalHeadcount'] }}</p>
        </div>

        {{-- Checked In --}}
        <div style="border: 1px solid var(--color-border); padding: 1.5rem; background: white;">
            <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Checked In</p>
            <p style="font-family: var(--font-serif); font-size: 2.75rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $stats['checkedIn'] }}</p>
        </div>
    </div>

    {{-- Controls --}}
    <div style="background: white; border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 2rem;">
        <div class="responsive-grid-cols-3" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
            {{-- Search --}}
            <div>
                <label class="form-label" style="font-size: 0.875rem;">Search by Name/Email/Phone</label>
                <input
                    type="text"
                    wire:model.live.debounce-300ms="search"
                    placeholder="Search..."
                    class="form-input"
                    style="font-size: 0.9375rem;"
                >
            </div>

            {{-- Filter --}}
            <div>
                <label class="form-label" style="font-size: 0.875rem;">Filter</label>
                <select wire:model.live="filter" class="form-input" style="font-size: 0.9375rem;">
                    <option value="all">All Responses</option>
                    <option value="attending">Attending Only</option>
                    <option value="declined">Declined Only</option>
                    <option value="pending">Pending Check-in</option>
                    <option value="checked_in">Already Checked In</option>
                </select>
            </div>

            {{-- Sort --}}
            <div>
                <label class="form-label" style="font-size: 0.875rem;">Sort By</label>
                <select wire:model.live="sortBy" class="form-input" style="font-size: 0.9375rem;">
                    <option value="created_at">Date (Newest)</option>
                    <option value="name">Name (A-Z)</option>
                    <option value="attending">Attendance Status</option>
                </select>
            </div>
        </div>
    </div>

    {{-- RSVPs Table --}}
    <div class="admin-table-wrapper" style="background: white; border: 1px solid var(--color-border); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: var(--color-ivory); border-bottom: 2px solid var(--color-border);">
                <tr>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: var(--color-obsidian); font-size: 0.9375rem;">Name</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: var(--color-obsidian); font-size: 0.9375rem;">Email</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: var(--color-obsidian); font-size: 0.9375rem;">Attending</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: var(--color-obsidian); font-size: 0.9375rem;">Party Size</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: var(--color-obsidian); font-size: 0.9375rem;">Check-in</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: var(--color-obsidian); font-size: 0.9375rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rsvps as $rsvp)
                    <tr style="border-bottom: 1px solid var(--color-border); hover:background: var(--color-ivory);">
                        <td style="padding: 1rem;">
                            <div style="font-weight: 500; color: var(--color-obsidian);">{{ $rsvp->full_name }}</div>
                            <div style="font-size: 0.875rem; color: var(--color-muted);">{{ $rsvp->relationship }}</div>
                        </td>
                        <td style="padding: 1rem; color: #6b6b6b; font-size: 0.9375rem;">
                            {{ $rsvp->email }}
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            @if ($rsvp->attending)
                                <span style="display: inline-block; background: #f0fdf4; color: #166534; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 600;">
                                    ✓ Yes
                                </span>
                            @else
                                <span style="display: inline-block; background: #fee2e2; color: #991b1b; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 600;">
                                    ✗ No
                                </span>
                            @endif
                        </td>
                        <td style="padding: 1rem; text-align: center; font-weight: 500; color: var(--color-gold);">
                            {{ $rsvp->getTotalPartySize() }}
                        </td>
                        <td style="padding: 1rem; text-align: center;">
                            @if ($rsvp->isCheckedIn())
                                <span style="display: inline-block; background: #f0fdf4; color: #166534; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 600;">
                                    ✓ {{ $rsvp->checked_in_at->format('g:i A') }}
                                </span>
                            @else
                                <span style="display: inline-block; background: #fef3c7; color: #92400e; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 600;">
                                    Pending
                                </span>
                            @endif
                        </td>
                        <td class="action-buttons" style="padding: 1rem; text-align: center;">
                            <button
                                wire:click="viewDetails({{ $rsvp->id }})"
                                style="background: none; border: none; color: var(--color-gold); cursor: pointer; text-decoration: underline; font-weight: 500; font-size: 0.875rem; margin-right: 1rem;"
                            >
                                View
                            </button>
                            <button
                                wire:click="editRsvp({{ $rsvp->id }})"
                                style="background: none; border: none; color: var(--color-gold); cursor: pointer; text-decoration: underline; font-weight: 500; font-size: 0.875rem; margin-right: 1rem;"
                            >
                                Edit
                            </button>
                            <button
                                wire:click="deleteRsvp({{ $rsvp->id }})"
                                onclick="confirm('Delete this RSVP? This cannot be undone.') || event.stopImmediatePropagation()"
                                style="background: none; border: none; color: #ef4444; cursor: pointer; text-decoration: underline; font-weight: 500; font-size: 0.875rem;"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 2rem; text-align: center; color: var(--color-muted);">
                            No RSVPs found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $rsvps->links() }}
    </div>

    {{-- Edit Modal --}}
    @if ($showEditModal && $selectedRsvp)
        <div style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
            <div style="background: white; border: 1px solid var(--color-border); width: 90%; max-width: 600px; max-height: 90vh; overflow-y-auto;">
                <div style="padding: 2rem;">
                    {{-- Close Button --}}
                    <button
                        wire:click="closeEditModal"
                        style="float: right; background: none; border: none; font-size: 1.5rem; color: #999; cursor: pointer;"
                    >
                        ×
                    </button>

                    <h2 style="font-family: var(--font-serif); font-size: 1.75rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
                        Edit RSVP
                    </h2>

                    <form wire:submit.prevent="saveChanges" class="space-y-5">
                        {{-- Full Name --}}
                        <div>
                            <label class="form-label">Full Name</label>
                            <input
                                type="text"
                                wire:model="editName"
                                class="form-input"
                            >
                            @error('editName') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="form-label">Email</label>
                            <input
                                type="email"
                                wire:model="editEmail"
                                class="form-input"
                            >
                            @error('editEmail') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label class="form-label">Phone (optional)</label>
                            <input
                                type="text"
                                wire:model="editPhone"
                                class="form-input"
                            >
                        </div>

                        {{-- Relationship --}}
                        <div>
                            <label class="form-label">Relationship</label>
                            <select wire:model="editRelationship" class="form-input">
                                <option value="">Select...</option>
                                <option value="bride_family">Bride's Family</option>
                                <option value="bride_friend">Bride's Friend</option>
                                <option value="groom_family">Groom's Family</option>
                                <option value="groom_friend">Groom's Friend</option>
                                <option value="other">Other</option>
                            </select>
                            @error('editRelationship') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Attending --}}
                        <div style="padding: 1rem; background: var(--color-ivory); border: 1px solid var(--color-border);">
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input
                                    type="checkbox"
                                    wire:model="editAttending"
                                    style="width: 1rem; height: 1rem; margin-right: 0.75rem;"
                                >
                                <span>Guest is Attending</span>
                            </label>
                        </div>

                        {{-- Additional Guests (if attending) --}}
                        @if ($editAttending)
                            <div>
                                <label class="form-label">Number of Additional Guests</label>
                                <input
                                    type="number"
                                    wire:model="editAdditionalGuests"
                                    min="0"
                                    max="10"
                                    class="form-input"
                                >
                            </div>

                            {{-- Guest Names --}}
                            @if ($editAdditionalGuests > 0)
                                <div style="padding: 1rem; background: var(--color-ivory); border: 1px solid var(--color-border);">
                                    <p style="font-weight: 600; margin-bottom: 1rem; color: var(--color-obsidian);">Guest Names</p>
                                    @for ($i = 0; $i < $editAdditionalGuests; $i++)
                                        <input
                                            type="text"
                                            wire:model="editGuestNames.{{ $i }}"
                                            placeholder="Guest {{ $i + 1 }} name"
                                            class="form-input"
                                            style="margin-bottom: 0.75rem;"
                                        >
                                    @endfor
                                </div>
                            @endif
                        @endif

                        {{-- Message --}}
                        <div>
                            <label class="form-label">Message (optional)</label>
                            <textarea
                                wire:model="editMessage"
                                class="form-input"
                                style="min-height: 100px;"
                                placeholder="Any message from the guest..."
                            ></textarea>
                        </div>

                        {{-- Action Buttons --}}
                        <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                            <button
                                type="button"
                                wire:click="closeEditModal"
                                class="btn-outline-gold"
                                style="padding: 0.75rem 1.5rem;"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="btn-gold"
                                style="padding: 0.75rem 1.5rem;"
                            >
                                <span wire:loading.remove>Save Changes</span>
                                <span wire:loading>Saving...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Detail Modal --}}
    @if ($showDetailModal && $selectedRsvp)
        <div style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
            <div style="background: white; border: 1px solid var(--color-border); width: 90%; max-width: 500px; max-height: 90vh; overflow-y-auto;">
                <div style="padding: 2rem;">
                    {{-- Close Button --}}
                    <button
                        wire:click="closeDetailModal"
                        style="float: right; background: none; border: none; font-size: 1.5rem; color: #999; cursor: pointer;"
                    >
                        ×
                    </button>

                    <h2 style="font-family: var(--font-serif); font-size: 1.75rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
                        {{ $selectedRsvp->full_name }}
                    </h2>

                    {{-- Details --}}
                    <div style="space-y: 1rem;">
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                            <span style="color: #6b6b6b;">Email</span>
                            <span style="font-weight: 500;">{{ $selectedRsvp->email }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                            <span style="color: #6b6b6b;">Phone</span>
                            <span style="font-weight: 500;">{{ $selectedRsvp->phone ?? 'N/A' }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                            <span style="color: #6b6b6b;">Relationship</span>
                            <span style="font-weight: 500;">{{ ucfirst($selectedRsvp->relationship) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                            <span style="color: #6b6b6b;">Attending</span>
                            <span style="font-weight: 500; color: {{ $selectedRsvp->attending ? '#10b981' : '#ef4444' }};">
                                {{ $selectedRsvp->attending ? '✓ Yes' : '✗ No' }}
                            </span>
                        </div>
                        @if ($selectedRsvp->attending)
                            <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                                <span style="color: #6b6b6b;">Party Size</span>
                                <span style="font-weight: 500; color: var(--color-gold);">{{ $selectedRsvp->getTotalPartySize() }}</span>
                            </div>
                            @if ($selectedRsvp->additional_guest_names && count($selectedRsvp->additional_guest_names) > 0)
                                <div style="padding: 1rem 0; border-bottom: 1px solid var(--color-border);">
                                    <p style="color: #6b6b6b; font-size: 0.875rem; margin: 0 0 0.5rem;">Guests</p>
                                    <ul style="list-style: none; padding: 0; margin: 0;">
                                        @foreach ($selectedRsvp->additional_guest_names as $name)
                                            <li style="color: #333; font-size: 0.9375rem;">• {{ $name }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endif
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--color-border);">
                            <span style="color: #6b6b6b;">Check-in Status</span>
                            <span style="font-weight: 500;">
                                @if ($selectedRsvp->isCheckedIn())
                                    ✓ {{ $selectedRsvp->checked_in_at->format('M d, g:i A') }}
                                @else
                                    Pending
                                @endif
                            </span>
                        </div>
                        @if ($selectedRsvp->message)
                            <div style="padding: 1rem 0;">
                                <p style="color: #6b6b6b; font-size: 0.875rem; margin: 0 0 0.5rem;">Message</p>
                                <p style="color: #333; font-style: italic; margin: 0;">{{ $selectedRsvp->message }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Action Buttons --}}
                    <div style="display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap;">
                        <button
                            wire:click="editRsvp({{ $selectedRsvp->id }})"
                            class="btn-gold"
                            style="padding: 0.75rem 1.5rem;"
                        >
                            Edit
                        </button>
                        <button
                            wire:click="toggleCheckIn({{ $selectedRsvp->id }})"
                            class="btn-outline-gold"
                            style="padding: 0.75rem 1.5rem;"
                        >
                            {{ $selectedRsvp->isCheckedIn() ? 'Undo Check-in' : 'Mark Checked In' }}
                        </button>
                        <button
                            wire:click="resendEmail({{ $selectedRsvp->id }})"
                            class="btn-outline-gold"
                            style="padding: 0.75rem 1.5rem;"
                        >
                            Send Email
                        </button>
                        <button
                            wire:click="closeDetailModal"
                            class="btn-outline-gold"
                            style="padding: 0.75rem 1.5rem;"
                        >
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>