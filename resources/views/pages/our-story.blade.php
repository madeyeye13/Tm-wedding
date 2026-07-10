@extends('layouts.frontend')

@section('content')
<div class="flex flex-col">
    <section class="section-gutter border-b border-neutral-200">
        <div class="container-tight space-y-8">
            <h1 class="font-heading text-5xl md:text-6xl">Our Story</h1>
            <p class="text-lg text-neutral-600">
                The journey of Manna & Tochi
            </p>
        </div>
    </section>

    <section class="section-gutter">
        <div class="container-tight prose prose-neutral max-w-none">
            @php $settings = \App\Models\Setting::current(); @endphp

            @if ($settings->love_story)
                {!! nl2br(e($settings->love_story)) !!}
            @else
                <p class="text-neutral-500 italic text-center py-12">
                    Our love story is being written. Check back soon!
                </p>
            @endif
        </div>
    </section>

    {{-- Photo gallery section (optional) --}}
    <section class="section-gutter border-t border-neutral-200 bg-neutral-50">
        <div class="container-wide space-y-8">
            <h2 class="font-heading text-4xl text-center">Photos</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                {{-- Pre-wedding photos would go here --}}
                <div class="aspect-square bg-neutral-200 flex items-center justify-center text-neutral-400">
                    <span class="text-sm">Photo gallery coming soon</span>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection