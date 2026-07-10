<div>
    {{-- Hero Section --}}
    <section class="py-20 md:py-24 bg-ivory border-b border-border">
        <div class="container-tight px-gutter text-center">
            <p class="section-eyebrow mb-3">Share Your Love</p>
            <h1 style="font-family: var(--font-serif); font-size: clamp(2rem, 5vw, 3rem); color: var(--color-obsidian); margin-bottom: 1rem;">
                Leave Your Wishes
            </h1>
            <p style="color: var(--color-muted); font-size: 0.9375rem; line-height: 1.8; max-width: 500px; margin-left: auto; margin-right: auto;">
                Share your blessings, memories, and warm wishes for our special day. Your words mean the world to us.
            </p>
        </div>
    </section>

    {{-- Wishes Form Section --}}
    <section class="section-gutter bg-white border-b border-border">
        <div class="container-tight">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                {{-- Form --}}
                <div>
                    <p class="section-eyebrow mb-3">Write to Us</p>
                    <h2 style="font-family: var(--font-serif); font-size: 1.75rem; color: var(--color-obsidian); margin-bottom: 2rem;">
                        Your Kind Words
                    </h2>

                    @if ($submitted)
                        <div style="background: #f0fdf4; border: 1px solid #86efac; padding: 1.5rem; margin-bottom: 1.5rem; text-align: center;">
                            <p style="color: #166534; font-size: 0.9375rem; margin: 0;">
                                ✅ Thank you! Your wish has been received. We'll share it shortly.
                            </p>
                            <button
                                wire:click="resetForm"
                                style="background: none; border: none; color: var(--color-gold); cursor: pointer; text-decoration: underline; font-size: 0.875rem; margin-top: 1rem;"
                            >
                                Write another wish →
                            </button>
                        </div>
                    @else
                        <form wire:submit.prevent="submitWish" class="space-y-5">
                            {{-- Name --}}
                            <div>
                                <label class="form-label">Your Name</label>
                                <input
                                    type="text"
                                    wire:model="name"
                                    placeholder="Enter your name"
                                    class="form-input"
                                >
                                @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Message --}}
                            <div>
                                <label class="form-label">Your Wish</label>
                                <textarea
                                    wire:model="message"
                                    placeholder="Share your wishes, blessings, or memories..."
                                    class="form-input"
                                    rows="6"
                                    style="resize: vertical; min-height: 150px;"
                                ></textarea>
                                @error('message') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Submit Button --}}
                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="btn-gold w-full justify-center"
                                style="min-height: 2.75rem;"
                            >
                                <span wire:loading.remove>Submit Wish</span>
                                <span wire:loading>Sending...</span>
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Info Panel --}}
                <div>
                    <div style="background: var(--color-ivory); border: 1px solid var(--color-border); padding: 2rem;">
                        <p class="section-eyebrow mb-3">Why Share?</p>
                        <h3 style="font-family: var(--font-serif); font-size: 1.25rem; color: var(--color-obsidian); margin-bottom: 1.5rem;">
                            Leave a Memory
                        </h3>
                        <ul style="list-style: none; padding: 0; margin: 0; space-y: 1rem;">
                            <li style="margin-bottom: 1.5rem; display: flex; gap: 1rem;">
                                <span style="color: var(--color-gold); font-size: 1.25rem; flex-shrink: 0;">💌</span>
                                <div>
                                    <p style="font-weight: 500; color: var(--color-obsidian); margin: 0 0 0.25rem;">Share Your Love</p>
                                    <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Tell us what our union means to you</p>
                                </div>
                            </li>
                            <li style="margin-bottom: 1.5rem; display: flex; gap: 1rem;">
                                <span style="color: var(--color-gold); font-size: 1.25rem; flex-shrink: 0;">✨</span>
                                <div>
                                    <p style="font-weight: 500; color: var(--color-obsidian); margin: 0 0 0.25rem;">Create Memories</p>
                                    <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Your words will be treasured forever</p>
                                </div>
                            </li>
                            <li style="display: flex; gap: 1rem;">
                                <span style="color: var(--color-gold); font-size: 1.25rem; flex-shrink: 0;">🌟</span>
                                <div>
                                    <p style="font-weight: 500; color: var(--color-obsidian); margin: 0 0 0.25rem;">Be Part of Our Story</p>
                                    <p style="color: var(--color-muted); font-size: 0.875rem; margin: 0;">Your wishes inspire and strengthen us</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Display Wishes Section --}}
    <section class="section-gutter bg-ivory">
        <div class="container-tight">
            <div class="text-center mb-12">
                <p class="section-eyebrow mb-3">From Our Guests</p>
                <h2 style="font-family: var(--font-serif); font-size: clamp(1.75rem, 4vw, 2.75rem); color: var(--color-obsidian); margin-bottom: 1rem;">
                    Wishes Shared
                </h2>
                <p style="color: var(--color-muted); font-size: 0.9375rem;">
                    {{ \App\Models\Wish::where('is_visible', true)->count() }} beautiful wishes from loved ones
                </p>
            </div>

            @if ($wishes->count() > 0)
                {{-- Wishes Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    @foreach ($wishes as $wish)
                        <div style="border: 1px solid var(--color-border); padding: 1.75rem; background: white; display: flex; flex-direction: column;">
                            <p style="font-family: var(--font-serif); font-size: 1.125rem; color: var(--color-gold); margin: 0 0 0.75rem;">
                                {{ $wish->name }}
                            </p>
                            <p style="color: var(--color-muted); font-size: 0.9375rem; line-height: 1.8; margin: 0 0 auto; flex: 1;">
                                "{{ $wish->message }}"
                            </p>
                            <p style="color: #999; font-size: 0.8125rem; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--color-border);">
                                {{ $wish->created_at->format('M d, Y') }}
                            </p>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-12">
                    {{ $wishes->links() }}
                </div>
            @else
                <div style="text-align: center; padding: 3rem 1.5rem; background: white; border: 1px solid var(--color-border);">
                    <p style="color: var(--color-muted); font-size: 0.9375rem; margin: 0;">
                        No wishes yet. Be the first to share your blessings! 💛
                    </p>
                </div>
            @endif
        </div>
    </section>
</div>