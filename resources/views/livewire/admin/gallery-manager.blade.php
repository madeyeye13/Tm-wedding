<div>
    {{-- Header --}}
    <div class="mb-8">
        <h1 style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
            Photo Gallery
        </h1>
        <p style="color: var(--color-muted); font-size: 0.9375rem;">
            Upload and manage wedding photos. Images are automatically optimized.
        </p>
    </div>

    {{-- Total Images Card --}}
    <div style="background: white; border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 2rem;">
        <p style="color: var(--color-muted); font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Images</p>
        <p style="font-family: var(--font-serif); font-size: 2.75rem; color: var(--color-gold); margin: 0.75rem 0;">{{ $total }}</p>
    </div>

    {{-- Upload Zone --}}
    <div style="background: white; border: 2px dashed var(--color-border); padding: 2.5rem; margin-bottom: 2rem; text-align: center;">
        <div wire:loading.remove>
            <p style="font-size: 2rem; margin: 0 0 1rem;">📸</p>
            <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
                Upload Photos
            </h3>
            <p style="color: var(--color-muted); margin-bottom: 1.5rem;">
                Select images to upload. Max 20MB per image, auto-compressed.
            </p>

            {{-- File Input --}}
            <input type="file" wire:model.live="uploads" multiple accept="image/*" id="gallery-file-input" style="display: block; margin-bottom: 1rem;">

            {{-- Button to trigger file picker --}}
            <button type="button" class="btn-gold" style="padding: 0.75rem 2rem; cursor: pointer;" onclick="document.getElementById('gallery-file-input').click();">
                Choose Photos
            </button>

            {{-- Preview --}}
            @if (count($uploads) > 0)
                <div style="margin-top: 2rem; display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 1rem;">
                    @foreach ($uploads as $upload)
                        <div style="aspect-ratio: 1; background: var(--color-ivory); border: 1px solid var(--color-border); overflow: hidden;">
                            <img src="{{ $upload->temporaryUrl() }}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    @endforeach
                </div>

                <p style="color: #6b6b6b; font-size: 0.875rem; margin-top: 1rem;">
                    {{ count($uploads) }} file(s) selected
                </p>

                <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 1.5rem;">
                    <button type="button" wire:click="$set('uploads', [])" class="btn-outline-gold" style="padding: 0.75rem 1.5rem;">
                        Clear
                    </button>
                    <form wire:submit.prevent="uploadImages" style="display: inline;">
                        <button type="submit" class="btn-gold" style="padding: 0.75rem 1.5rem;">
                            Upload {{ count($uploads) }} {{ count($uploads) === 1 ? 'Photo' : 'Photos' }}
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div wire:loading>
            <div style="display: flex; align-items: center; justify-content: center; gap: 1rem;">
                <div style="width: 12px; height: 12px; background: var(--color-gold); border-radius: 50%; animation: pulse 1.5s ease-in-out infinite;"></div>
                <span style="color: var(--color-obsidian); font-weight: 500;">Uploading and compressing images...</span>
            </div>
        </div>
    </div>

    {{-- Image Grid --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        @forelse ($images as $image)
            <div style="background: white; border: 1px solid var(--color-border); overflow: hidden; cursor: pointer;" @click="openLightbox('{{ $image->getUrlAttribute() }}')">
                {{-- Image --}}
                <div style="aspect-ratio: 1; background: #f5f5f5; overflow: hidden; position: relative;">
                    <img src="{{ $image->getThumbnailAttribute() }}" alt="Gallery image" style="width: 100%; height: 100%; object-fit: cover;">

                    {{-- Hover Overlay --}}
                    <div style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.6); opacity: 0; transition: opacity 0.2s; display: flex; align-items: center; justify-content: center; gap: 1rem;" @mouseenter="$el.style.opacity='1'" @mouseleave="$el.style.opacity='0'">
                        <button type="button" style="background: white; border: none; padding: 0.5rem; cursor: pointer; border-radius: 50%;" @click.stop="openLightbox('{{ $image->getUrlAttribute() }}')">
                            <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                        <button type="button" wire:click="confirmDelete({{ $image->id }})" style="background: #ef4444; border: none; padding: 0.5rem; cursor: pointer; border-radius: 50%;" @click.stop>
                            <svg style="width: 20px; height: 20px; color: white;" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12 19 6.41z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Info --}}
                <div style="padding: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                        <p style="color: #6b6b6b; font-size: 0.75rem; margin: 0;">ID: {{ $image->id }}</p>
                        <button
                            type="button"
                            wire:click="toggleActive({{ $image->id }})"
                            style="background: none; border: none; cursor: pointer; font-size: 1.25rem; padding: 0; opacity: {{ $image->active ? '1' : '0.5' }};"
                        >
                            {{ $image->active ? '👁️' : '🚫' }}
                        </button>
                    </div>
                    @if ($image->width && $image->height)
                        <p style="color: #999; font-size: 0.75rem; margin: 0;">
                            {{ $image->width }}×{{ $image->height }}
                        </p>
                    @endif
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                <p style="color: var(--color-muted); font-size: 0.9375rem;">No photos yet. Upload some photos above!</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-8">
        {{ $images->links() }}
    </div>

    {{-- Delete Modal --}}
    @if ($showModal)
        <div style="position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
            <div style="background: white; border: 1px solid var(--color-border); padding: 2rem; max-width: 400px;">
                <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1rem;">
                    Delete Image?
                </h2>
                <p style="color: var(--color-muted); margin-bottom: 2rem;">
                    This action cannot be undone.
                </p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <button type="button" wire:click="cancelDelete" class="btn-outline-gold" style="padding: 0.75rem;">
                        Cancel
                    </button>
                    <button type="button" wire:click="deleteImage" class="btn-gold" style="padding: 0.75rem; background: #ef4444; border-color: #ef4444;">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Lightbox --}}
    <div x-data="{ open: false, src: '' }" @open-lightbox.window="open = true; src = $event.detail.src">
        <div x-show="open" @click="open = false" style="position: fixed; inset: 0; background: rgba(0, 0, 0, 0.9); display: flex; align-items: center; justify-content: center; z-index: 60; cursor: pointer;">
            <div @click.stop style="position: relative; max-width: 90%; max-height: 90%; cursor: default;">
                <img :src="src" style="width: 100%; height: auto; max-height: 85vh; object-fit: contain;">
                <button @click="open = false" style="position: absolute; top: -40px; right: 0; background: white; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    ×
                </button>
            </div>
        </div>
    </div>

    <script>
        function openLightbox(src) {
            window.dispatchEvent(new CustomEvent('open-lightbox', { detail: { src: src } }));
        }
    </script>
</div>