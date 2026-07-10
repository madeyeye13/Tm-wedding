@extends('layouts.frontend')

@section('content')
<div class="flex flex-col">
    <section class="section-gutter border-b border-neutral-200">
        <div class="container-tight space-y-4">
            <h1 class="font-heading text-5xl md:text-6xl">Gallery</h1>
            <p class="text-lg text-neutral-600">
                Beautiful moments captured
            </p>
        </div>
    </section>

    <section class="section-gutter">
        <div class="container-wide">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse (\App\Models\GalleryImage::get() as $image)
                    <a href="{{ asset('storage/' . $image->path) }}" class="group overflow-hidden bg-neutral-100 aspect-square">
                        <img
                            src="{{ asset('storage/' . $image->thumbnail_path ?? $image->path) }}"
                            alt="{{ $image->caption }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        >
                    </a>
                @empty
                    <div class="col-span-full text-center py-16">
                        <p class="text-neutral-500 italic">Gallery coming soon</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection