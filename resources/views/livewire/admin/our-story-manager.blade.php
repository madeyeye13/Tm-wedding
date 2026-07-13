<div>
    <style>
        @media (max-width: 768px) {
            .our-story-layout {
                display: block !important;
            }
            .our-story-layout > div {
                width: 100% !important;
            }
            .story-panel {
                padding: 1.5rem !important;
            }
            .chapter-card {
                padding: 1rem !important;
                margin-bottom: 1.5rem !important;
            }
            .chapter-card .chapter-header {
                display: flex !important;
                flex-direction: column !important;
                gap: 0.75rem !important;
                align-items: flex-start !important;
            }
            .hero-button-group,
            .upload-button-group {
                display: grid !important;
                grid-template-columns: 1fr !important;
                gap: 0.75rem !important;
            }
            .hero-image-box,
            .story-preview img {
                width: 100% !important;
                height: auto !important;
            }
            .story-panel input,
            .story-panel textarea,
            .story-panel select {
                width: 100% !important;
            }
            .story-panel textarea {
                min-height: 180px !important;
            }
            .story-panel button {
                width: 100% !important;
            }
        }
    </style>

    {{-- Header --}}
    <div class="mb-12">
        <h1 style="font-family: var(--font-serif); font-size: 2.5rem; color: var(--color-obsidian); margin-bottom: 0.5rem;">
            Our Story
        </h1>
        <p style="color: var(--color-muted); font-size: 0.9375rem;">
            Craft your love story with multiple chapters like DheeOnlyOne
        </p>
    </div>

    {{-- Two Column Layout --}}
    <div class="our-story-layout" style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; max-width: 1400px;">

        {{-- LEFT: Chapters Editor --}}
        <div>
            <div class="story-panel" style="background: white; border: 1px solid var(--color-border); padding: 2rem; margin-bottom: 2rem;">
                <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin: 0 0 1.5rem;">
                    📖 Chapters
                </h2>

                {{-- Existing Chapters --}}
                @forelse($chapters as $index => $chapter)
                <div class="chapter-card" style="background: var(--color-ivory); border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="chapter-header" style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <p style="font-size: 0.75rem; text-transform: uppercase; color: var(--color-gold); letter-spacing: 0.1em; margin: 0; font-weight: 600;">
                            Chapter {{ $index + 1 }}
                        </p>
                        <button
                            wire:click="deleteChapter({{ $index }})"
                            type="button"
                            style="background: #ef4444; color: white; border: none; padding: 0.5rem 0.75rem; cursor: pointer; font-size: 0.75rem; font-weight: 600;"
                        >
                            🗑️ Delete
                        </button>
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--color-obsidian); font-size: 0.875rem;">
                            Chapter Title
                        </label>
                        <input
                            type="text"
                            wire:model="chapters.{{ $index }}.title"
                            wire:change="updateChapter({{ $index }})"
                            placeholder="e.g., How It All Began"
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); font-size: 0.9375rem;"
                        >
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--color-obsidian); font-size: 0.875rem;">
                            Chapter Content
                        </label>
                        <textarea
                            wire:model="chapters.{{ $index }}.content"
                            wire:change="updateChapter({{ $index }})"
                            placeholder="Tell this chapter of your story..."
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); font-size: 0.9375rem; min-height: 200px; resize: vertical; font-family: var(--font-body);"
                        ></textarea>
                        <p style="color: var(--color-muted); font-size: 0.875rem; margin-top: 0.5rem;">
                            <strong>{{ strlen($chapter['content']) }}</strong> characters
                        </p>
                    </div>
                </div>
                @empty
                <div style="background: #f5f0e8; border: 1px solid var(--color-border); padding: 2rem; text-align: center;">
                    <p style="color: var(--color-muted); margin: 0;">No chapters yet. Add your first chapter below!</p>
                </div>
                @endforelse
            </div>

            {{-- Add New Chapter Form --}}
            <div class="story-panel" style="background: white; border: 1px solid var(--color-border); padding: 2rem;">
                <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-obsidian); margin: 0 0 1.5rem;">
                    ➕ Add New Chapter
                </h3>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--color-obsidian); font-size: 0.875rem;">
                        Chapter Title *
                    </label>
                    <input
                        type="text"
                        wire:model="newChapterTitle"
                        placeholder="e.g., The Journey to Love"
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); font-size: 0.9375rem;"
                    >
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--color-obsidian); font-size: 0.875rem;">
                        Chapter Content *
                    </label>
                    <textarea
                        wire:model="newChapterContent"
                        placeholder="Tell this chapter of your story..."
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); font-size: 0.9375rem; min-height: 250px; resize: vertical; font-family: var(--font-body);"
                    ></textarea>
                    <p style="color: var(--color-muted); font-size: 0.875rem; margin-top: 0.5rem;">
                        <strong>{{ strlen($newChapterContent) }}</strong> characters
                    </p>
                </div>

                <button
                    wire:click="addChapter"
                    type="button"
                    class="btn-gold"
                    style="width: 100%; padding: 1rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; font-size: 0.875rem;"
                >
                    ➕ Add Chapter
                </button>
            </div>
        </div>

        {{-- RIGHT: Hero Image Manager --}}
        <div class="story-panel" style="background: white; border: 1px solid var(--color-border); padding: 2rem; height: fit-content;">
            <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin: 0 0 1.5rem;">
                📸 Hero Image
            </h2>

            {{-- Current Photo Display --}}
            @if($story_photo_path)
            <div style="margin-bottom: 1.5rem;">
                <div style="border: 1px solid var(--color-border); width: 100%; height: 300px; display: flex; align-items: center; justify-content: center; background: var(--color-ivory); overflow: hidden; margin-bottom: 1rem;">
                    <img 
                        src="{{ $photoUrl }}" 
                        alt="Hero image"
                        style="width: 100%; height: 100%; object-fit: cover;"
                    >
                </div>
                <div class="hero-button-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                    <button
                        wire:click="deletePhoto"
                        type="button"
                        style="background: #ef4444; color: white; border: none; padding: 0.75rem; cursor: pointer; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; font-size: 0.75rem;"
                    >
                        🗑️ Delete
                    </button>
                    <button
                        wire:click="toggleShowPhotoUpload"
                        type="button"
                        class="btn-gold"
                        style="padding: 0.75rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; font-size: 0.75rem;"
                    >
                        🔄 Replace
                    </button>
                </div>
            </div>
            @else
            <div style="border: 2px dashed var(--color-border); width: 100%; height: 300px; display: flex; align-items: center; justify-content: center; background: var(--color-ivory); margin-bottom: 1.5rem;">
                <div style="text-align: center;">
                    <p style="font-size: 2.5rem; margin: 0;">📸</p>
                    <p style="color: var(--color-muted); margin: 0.5rem 0 0; font-size: 0.9375rem;">No hero image</p>
                </div>
            </div>

            <button
                wire:click="toggleShowPhotoUpload"
                type="button"
                class="btn-gold"
                style="width: 100%; padding: 1rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; font-size: 0.875rem; margin-bottom: 1.5rem;"
            >
                📤 Upload Hero Image
            </button>
            @endif

            {{-- Upload Form --}}
            @if($showPhotoUpload)
            <div style="background: var(--color-ivory); border: 1px solid var(--color-border); padding: 1.5rem; margin-bottom: 1.5rem;">
                <form wire:submit.prevent="uploadPhoto">
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--color-obsidian); font-size: 0.875rem;">
                            Select Image (Max 5MB) *
                        </label>
                        <input
                            type="file"
                            wire:model="story_photo"
                            accept="image/*"
                            style="width: 100%; padding: 0.75rem; border: 1px solid var(--color-border); cursor: pointer;"
                            required
                        >
                        @error('story_photo')
                            <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    @if($story_photo)
                    <div style="border: 1px solid var(--color-border); padding: 1rem; background: white; margin-bottom: 1rem; text-align: center;">
                        <img 
                            src="{{ $story_photo->temporaryUrl() }}" 
                            alt="Preview"
                            style="max-width: 100%; max-height: 250px;"
                        >
                    </div>
                    @endif

                    <div class="upload-button-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                        <button
                            wire:click="toggleShowPhotoUpload"
                            type="button"
                            style="background: transparent; border: 1px solid var(--color-gold); color: var(--color-gold); padding: 0.75rem; cursor: pointer; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; font-size: 0.75rem;"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="btn-gold"
                            style="padding: 0.75rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; font-size: 0.75rem;"
                        >
                            <span wire:loading.remove>✓ Upload</span>
                            <span wire:loading>Uploading...</span>
                        </button>
                    </div>
                </form>
            </div>
            @endif

            {{-- Tips --}}
            <div style="background: #f5f0e8; border-left: 4px solid var(--color-gold); padding: 1rem;">
                <p style="color: #6b6b6b; font-size: 0.875rem; margin: 0; line-height: 1.6;">
                    <strong>📸 Tips:</strong><br>
                    • High quality couple photo<br>
                    • 1200x800px recommended<br>
                    • Will appear in hero section<br>
                    • Dark overlay applied
                </p>
            </div>
        </div>

    </div>

</div>