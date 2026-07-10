@extends('layouts.frontend')

@section('content')
<div class="flex flex-col">
    <section class="section-gutter border-b border-neutral-200">
        <div class="container-tight space-y-4">
            <h1 class="font-heading text-5xl md:text-6xl">Wishes & Blessings</h1>
            <p class="text-lg text-neutral-600">
                Share your love and blessings with us
            </p>
        </div>
    </section>

    <section class="section-gutter">
        <div class="container-tight space-y-12">
            {{-- Wish submission form --}}
            <div class="border border-neutral-200 p-6 space-y-4">
                <h2 class="font-heading text-2xl">Leave a Wish</h2>
                <form class="space-y-4">
                    <div>
                        <label class="block text-sm text-neutral-600 mb-1">Your Name</label>
                        <input type="text" class="w-full border border-neutral-300 px-3 py-2.5 text-base focus:outline-none focus:border-neutral-800">
                    </div>
                    <div>
                        <label class="block text-sm text-neutral-600 mb-1">Your Email <span class="text-neutral-400">(optional)</span></label>
                        <input type="email" class="w-full border border-neutral-300 px-3 py-2.5 text-base focus:outline-none focus:border-neutral-800">
                    </div>
                    <div>
                        <label class="block text-sm text-neutral-600 mb-1">Your Message</label>
                        <textarea rows="4" class="w-full border border-neutral-300 px-3 py-2.5 text-base focus:outline-none focus:border-neutral-800"></textarea>
                    </div>
                    <button type="submit" class="bg-neutral-800 text-white px-6 py-2.5 text-sm hover:bg-neutral-700">
                        Submit Wish
                    </button>
                </form>
            </div>

            {{-- Wishes display --}}
            <div class="space-y-6">
                <h2 class="font-heading text-2xl">Recent Wishes</h2>

                @forelse (\App\Models\Wish::visible()->latest()->get() as $wish)
                    <div class="border border-neutral-200 p-6 space-y-2">
                        <h3 class="font-medium">{{ $wish->name }}</h3>
                        <p class="text-neutral-700">{{ $wish->message }}</p>
                        @if ($wish->admin_reply)
                            <div class="mt-4 pt-4 border-t border-neutral-200 space-y-2">
                                <p class="text-sm text-neutral-600 italic">Reply from Manna & Tochi:</p>
                                <p class="text-neutral-700">{{ $wish->admin_reply }}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-neutral-500 italic text-center py-8">
                        No wishes yet. Be the first to share!
                    </p>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection