<div>
    {{-- Header --}}
    <div class="mb-8">
        <h1 style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
            Guest Memories
        </h1>
        <p style="color: var(--color-muted); font-size: 0.9375rem;">
            View and manage memories uploaded by guests.
        </p>
    </div>

    {{-- Total Memories Card --}}
    <div style="background: white; border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 2rem;">
        <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Memories</p>
        <p style="font-family: var(--font-serif); font-size: 2.75rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $total ?? 0 }}</p>
    </div>

    {{-- Memories Grid --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        @forelse ($memories as $memory)
            <div style="background: white; border: 1px solid var(--color-border); overflow: hidden;">
                {{-- Media Preview --}}
                <div style="aspect-ratio: 1; background: #f5f5f5; overflow: hidden; position: relative;">
                    @if ($memory->type === 'image')
                        <img src="{{ $memory->url }}" alt="Memory" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <video style="width: 100%; height: 100%; object-fit: cover;" muted>
                            <source src="{{ $memory->url }}" type="video/mp4">
                        </video>
                        <div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.3);">
                            <svg style="width: 48px; height: 48px; color: white;" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </div>
                    @endif

                    {{-- Hover Overlay --}}
                    <div style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.6); opacity: 0; transition: opacity 0.2s; display: flex; align-items: center; justify-content: center;" @mouseenter="$el.style.opacity='1'" @mouseleave="$el.style.opacity='0'">
                        <button type="button" wire:click="confirmDelete({{ $memory->id }})" style="background: #ef4444; border: none; padding: 0.5rem; cursor: pointer; border-radius: 50%;">
                            <svg style="width: 24px; height: 24px; color: white;" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Media Type Badge --}}
                    <div style="position: absolute; top: 8px; left: 8px; background: rgba(0, 0, 0, 0.6); color: white; font-size: 10px; padding: 2px 8px; border-radius: 3px;">
                        {{ strtoupper($memory->type) }}
                    </div>
                </div>

                {{-- Info --}}
                <div style="padding: 1rem;">
                    {{-- Uploader --}}
                    <p style="font-size: 0.875rem; color: #6b6b6b; margin: 0 0 0.5rem;">
                        📸 <strong>{{ $memory->uploader_name }}</strong>
                    </p>

                    {{-- Caption --}}
                    @if ($memory->caption)
                        <p style="font-size: 0.8125rem; color: var(--color-muted); margin: 0 0 0.5rem; line-height: 1.4;">
                            "{{ $memory->caption }}"
                        </p>
                    @endif

                    {{-- File Info --}}
                    <p style="font-size: 0.75rem; color: #999; margin: 0;">
                        {{ $memory->file_size_human ?? 'Unknown size' }}
                    </p>
                    <p style="font-size: 0.75rem; color: #999; margin: 0;">
                        {{ $memory->created_at->format('M d, Y') }}
                    </p>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                <p style="color: var(--color-muted); font-size: 0.9375rem;">No memories yet.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-8">
        {{ $memories->links() }}
    </div>

    {{-- Delete Modal --}}
    @if ($showModal)
        <div style="position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
            <div style="background: white; border: 1px solid var(--color-border); padding: 2rem; max-width: 400px;">
                <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1rem;">
                    Delete Memory?
                </h2>
                <p style="color: var(--color-muted); margin-bottom: 2rem;">
                    This action cannot be undone.
                </p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <button type="button" wire:click="cancelDelete" class="btn-outline-gold" style="padding: 0.75rem;">
                        Cancel
                    </button>
                    <button type="button" wire:click="deleteMemory" class="btn-gold" style="padding: 0.75rem; background: #ef4444; border-color: #ef4444;">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>