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
    <section style="background: var(--color-ivory); padding: 3rem 1.5rem;">
        <div style="max-width: 600px; margin: 0 auto;">
            @if ($wishes->count() > 0)
                <div style="margin-bottom: 2rem; text-align: center;">
                    <div style="border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border); padding: 1rem 0; margin-bottom: 2rem;">
                        <p style="font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-muted); margin: 0;">Wishes from loved ones</p>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                    @foreach($wishes as $wish)
                    @php
                        $userReactions = $myReactions[$wish->id] ?? collect(['heart' => false, 'congrats' => false]);
                        $hasHeart    = $userReactions['heart'] ?? false;
                        $hasCongrats = $userReactions['congrats'] ?? false;
                    @endphp
                    <div style="border: 1px solid var(--color-border); background: white; padding: 1.5rem;" wire:key="wish-{{ $wish->id }}">
                        {{-- Message --}}
                        <p style="font-size: 0.9375rem; line-height: 1.8; color: #3a3a3a; margin-bottom: 1rem; font-style: italic;">
                            "{{ $wish->message }}"
                        </p>

                        {{-- Admin Reply --}}
                        @if($wish->admin_reply)
                        <div style="margin-top: 1rem; margin-bottom: 1rem; padding-left: 1rem; border-left: 2px solid rgba(201, 168, 76, 0.4);">
                            <p style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; margin: 0 0 0.5rem 0; color: var(--color-gold);">Tochi & Ben replied</p>
                            <p style="font-size: 0.9375rem; color: #3a3a3a; line-height: 1.7; margin: 0;">{{ $wish->admin_reply }}</p>
                        </div>
                        @endif

                        {{-- Name & Reactions --}}
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-top: 1rem;">
                            <p style="font-size: 0.9375rem; font-weight: 500; color: var(--color-gold); margin: 0;">— {{ $wish->name }}</p>
                            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                                {{-- Heart Button --}}
                                <button wire:click="react({{ $wish->id }}, 'heart')"
                                        style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; padding: 0.375rem 0.75rem; border: 1px solid var(--color-border); background: {{ $hasHeart ? '#fecaca' : 'white' }}; cursor: pointer; transition: all 0.2s; border-color: {{ $hasHeart ? '#fca5a5' : 'var(--color-border)' }}; color: {{ $hasHeart ? '#dc2626' : 'var(--color-muted)' }};">
                                    <span>{{ $hasHeart ? '❤️' : '🤍' }}</span>
                                    <span>{{ $wish->heart_count ?? 0 }}</span>
                                </button>

                                {{-- Congrats Button --}}
                                <button wire:click="react({{ $wish->id }}, 'congrats')"
                                        style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; padding: 0.375rem 0.75rem; border: 1px solid var(--color-border); background: {{ $hasCongrats ? '#fef08a' : 'white' }}; cursor: pointer; transition: all 0.2s; border-color: {{ $hasCongrats ? '#fcd34d' : 'var(--color-border)' }}; color: {{ $hasCongrats ? '#ca8a04' : 'var(--color-muted)' }};">
                                    <span>🎊</span>
                                    <span>{{ $wish->congrats_count ?? 0 }}</span>
                                </button>

                                {{-- Timestamp --}}
                                <p style="font-size: 0.75rem; color: var(--color-muted); margin: 0;">{{ $wish->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($wishes->hasPages())
                <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; margin-top: 2rem; flex-wrap: wrap;">
                    @if($wishes->onFirstPage())
                        <span style="padding: 0.375rem 1rem; border: 1px solid var(--color-border); font-size: 0.75rem; opacity: 0.4; cursor: not-allowed;">← Prev</span>
                    @else
                        <button wire:click="previousPage" style="padding: 0.375rem 1rem; border: 1px solid var(--color-border); font-size: 0.75rem; cursor: pointer; background: white; transition: all 0.2s;">← Prev</button>
                    @endif
                    <span style="font-size: 0.75rem; color: var(--color-muted);">
                        Page {{ $wishes->currentPage() }} of {{ $wishes->lastPage() }} · {{ $wishes->total() }} wishes
                    </span>
                    @if($wishes->hasMorePages())
                        <button wire:click="nextPage" style="padding: 0.375rem 1rem; border: 1px solid var(--color-border); font-size: 0.75rem; cursor: pointer; background: white; transition: all 0.2s;">Next →</button>
                    @else
                        <span style="padding: 0.375rem 1rem; border: 1px solid var(--color-border); font-size: 0.75rem; opacity: 0.4; cursor: not-allowed;">Next →</span>
                    @endif
                </div>
                @endif
            @else
                <div style="text-align: center; padding: 2rem; background: white; border: 1px solid var(--color-border);">
                    <p style="color: var(--color-muted); font-size: 0.9375rem; margin: 0;">
                        No wishes yet. Be the first to share your blessings! 💛
                    </p>
                </div>
            @endif
        </div>
    </section>
</div>