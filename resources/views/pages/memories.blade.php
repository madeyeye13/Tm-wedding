@extends('layouts.frontend')

@section('content')
<div class="flex flex-col">
    <section class="section-gutter border-b border-neutral-200">
        <div class="container-tight space-y-4">
            <h1 class="font-heading text-5xl md:text-6xl">Memories</h1>
            <p class="text-lg text-neutral-600">
                Moments shared by our loved ones
            </p>
        </div>
    </section>

    <section class="section-gutter">
        <div class="container-tight space-y-12">
            {{-- Upload Section (only visible if memories are open) --}}
            @php $settings = \App\Models\Setting::current(); @endphp

            @if ($settings->isMemoriesPageVisible())
                <div class="border border-neutral-200 p-8 space-y-4">
                    <h2 class="font-heading text-2xl">Share Your Memory</h2>
                    <p class="text-neutral-600 text-sm">
                        Upload a photo or video from the celebration. All submissions are reviewed before being posted.
                    </p>

                    <div class="space-y-4">
                        <form class="space-y-4">
                            <div>
                                <label class="block text-sm text-neutral-600 mb-1">Your Name</label>
                                <input type="text" class="w-full border border-neutral-300 px-3 py-2.5 text-base focus:outline-none focus:border-neutral-800">
                            </div>

                            <div>
                                <label class="block text-sm text-neutral-600 mb-2">Upload Photo or Video</label>
                                <input type="file" accept="image/*,video/*" class="w-full border border-neutral-300 px-3 py-2.5 text-sm focus:outline-none focus:border-neutral-800">
                                <p class="text-xs text-neutral-500 mt-1">Max 100MB. Formats: JPG, PNG, MP4, WebM</p>
                            </div>

                            <div>
                                <label class="block text-sm text-neutral-600 mb-1">Caption <span class="text-neutral-400">(optional)</span></label>
                                <textarea rows="2" placeholder="Describe your memory..." class="w-full border border-neutral-300 px-3 py-2.5 text-sm focus:outline-none focus:border-neutral-800"></textarea>
                            </div>

                            <button type="submit" class="bg-neutral-800 text-white px-6 py-2.5 text-sm hover:bg-neutral-700">
                                Upload Memory
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-neutral-500 italic">The memories section will open during the celebration.</p>
                </div>
            @endif

            {{-- Memories Gallery --}}
            <div class="space-y-6">
                <h2 class="font-heading text-2xl">Shared Moments</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse (\App\Models\Memory::approved()->latest()->get() as $memory)
                        <div class="group overflow-hidden bg-neutral-100 aspect-video border border-neutral-200">
                            @if ($memory->isVideo())
                                {{-- Video thumbnail --}}
                                <div class="relative w-full h-full">
                                    <img
                                        src="{{ asset('storage/' . $memory->thumbnail_path) }}"
                                        alt="{{ $memory->caption }}"
                                        class="w-full h-full object-cover"
                                    >
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/30 group-hover:bg-black/50 transition-colors">
                                        <span class="text-white text-2xl">▶</span>
                                    </div>
                                </div>
                            @else
                                {{-- Image --}}
                                <img
                                    src="{{ asset('storage/' . $memory->path) }}"
                                    alt="{{ $memory->caption }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                >
                            @endif
                        </div>
                    @empty
                        <div class="col-span-full text-center py-16">
                            <p class="text-neutral-500 italic">No memories shared yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</div>
@endsection