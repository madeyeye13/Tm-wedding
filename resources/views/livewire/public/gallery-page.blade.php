<div>
    {{-- Hero --}}
    <section style="background: white; padding: 4rem 1rem; border-bottom: 1px solid var(--color-border);">
        <div class="container-tight px-gutter text-center">
            <p class="section-eyebrow mb-3">Moments</p>
            <h1 style="font-family: var(--font-serif); font-size: clamp(2rem, 5vw, 3rem); color: var(--color-obsidian); margin-bottom: 1rem;">
                Photo Gallery
            </h1>
            <p style="color: var(--color-muted); font-size: 0.9375rem; line-height: 1.8; max-width: 500px; margin-left: auto; margin-right: auto;">
                Beautiful moments captured on Tochi & Manna's special day.
            </p>
        </div>
    </section>

    {{-- Content --}}
    <section style="background: var(--color-ivory); padding: 3rem 1rem;">
        <div class="container-tight px-gutter">
            @if (!$authenticated && $needsPassword)
                {{-- Password Form --}}
                <div style="max-width: 400px; margin: 0 auto;">
                    <div style="background: white; border: 1px solid var(--color-border); padding: 2rem;">
                        <h2 style="font-family: var(--font-serif); font-size: 1.5rem; color: var(--color-obsidian); margin-bottom: 1rem;">
                            Protected Gallery
                        </h2>
                        <p style="color: var(--color-muted); font-size: 0.9375rem; margin-bottom: 1.5rem;">
                            Enter the gallery password to view photos.
                        </p>

                        <form wire:submit.prevent="unlockGallery">
                            <div>
                                <label class="form-label">Password</label>
                                <input
                                    type="password"
                                    wire:model="password"
                                    placeholder="Enter password"
                                    class="form-input"
                                    autofocus
                                >
                                @if ($wrongPassword)
                                    <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">
                                        Invalid password. Please try again.
                                    </p>
                                @endif
                            </div>

                            <div style="display: flex; align-items: center; gap: 0.5rem; margin: 1rem 0;">
                                <input
                                    type="checkbox"
                                    wire:model="rememberMe"
                                    id="remember"
                                    style="width: 1rem; height: 1rem;"
                                >
                                <label for="remember" style="font-size: 0.875rem; cursor: pointer; margin: 0;">
                                    Remember for 30 days
                                </label>
                            </div>

                            <button type="submit" class="btn-gold w-full" style="padding: 0.75rem;">
                                View Gallery
                            </button>
                        </form>
                    </div>
                </div>
            @else
                {{-- Gallery Grid --}}
                <div x-data="{ open: false, src: '', images: {{ json_encode($imagesData) }}, currentIndex: 0 }">
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
                        @forelse ($images as $index => $image)
                            <div style="cursor: pointer; overflow: hidden; aspect-ratio: 1;" @click="open = true; currentIndex = {{ $index }}; src = images[{{ $index }}].url;">
                                <img
                                    src="{{ $image->getThumbnailAttribute() }}"
                                    alt="Gallery photo"
                                    style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; border: 1px solid var(--color-border);"
                                    @mouseenter="$el.style.transform = 'scale(1.05)'"
                                    @mouseleave="$el.style.transform = 'scale(1)'"
                                >
                            </div>
                        @empty
                            <div style="grid-column: 1 / -1; text-align: center; padding: 2rem;">
                                <p style="color: var(--color-muted); font-size: 0.9375rem;">
                                    No photos yet.
                                </p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Pagination --}}
                    @if ($images instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        <div class="mt-8" style="text-align: center;">
                            {{ $images->links() }}
                        </div>
                    @endif

                    {{-- Lightbox --}}
                    <div x-show="open" @click="open = false" style="position: fixed; inset: 0; background: rgba(0, 0, 0, 0.95); display: flex; align-items: center; justify-content: center; z-index: 50; cursor: zoom-out;">
                        <div @click.stop style="position: relative; width: 90%; max-height: 90vh; display: flex; flex-direction: column; cursor: default;">
                            {{-- Image --}}
                            <img :src="src" style="width: 100%; height: auto; max-height: calc(90vh - 60px); object-fit: contain;">

                            {{-- Caption --}}
                            <div x-show="images[currentIndex].caption" style="padding: 1rem; background: rgba(0, 0, 0, 0.7); color: white; font-size: 0.9375rem; text-align: center;">
                                <p x-text="images[currentIndex].caption" style="margin: 0;"></p>
                            </div>

                            {{-- Navigation --}}
                            <div style="position: absolute; top: 50%; left: 0; right: 0; display: flex; justify-content: space-between; padding: 1rem; pointer-events: none;">
                                <button
                                    @click.stop="currentIndex = (currentIndex - 1 + images.length) % images.length; src = images[currentIndex].url;"
                                    style="pointer-events: auto; background: rgba(255, 255, 255, 0.2); border: none; color: white; width: 44px; height: 44px; border-radius: 50%; cursor: pointer; font-size: 20px; display: flex; align-items: center; justify-content: center; transition: background 0.2s;"
                                    @mouseover="$el.style.background = 'rgba(255, 255, 255, 0.3)'"
                                    @mouseout="$el.style.background = 'rgba(255, 255, 255, 0.2)'"
                                >
                                    ‹
                                </button>
                                <button
                                    @click.stop="currentIndex = (currentIndex + 1) % images.length; src = images[currentIndex].url;"
                                    style="pointer-events: auto; background: rgba(255, 255, 255, 0.2); border: none; color: white; width: 44px; height: 44px; border-radius: 50%; cursor: pointer; font-size: 20px; display: flex; align-items: center; justify-content: center; transition: background 0.2s;"
                                    @mouseover="$el.style.background = 'rgba(255, 255, 255, 0.3)'"
                                    @mouseout="$el.style.background = 'rgba(255, 255, 255, 0.2)'"
                                >
                                    ›
                                </button>
                            </div>

                            {{-- Close --}}
                            <button @click="open = false" style="position: absolute; top: -40px; right: 0; background: white; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                ×
                            </button>

                            {{-- Counter --}}
                            <div style="position: absolute; bottom: 1rem; right: 1rem; background: rgba(0, 0, 0, 0.7); color: white; padding: 0.5rem 1rem; font-size: 0.875rem; border-radius: 4px;">
                                <span x-text="`${currentIndex + 1} / ${images.length}`"></span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>