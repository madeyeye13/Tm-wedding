@php
    use App\Models\Setting;
    
    $settings = Setting::current();
    $palette = $settings->palette ?? [
        'primary' => '#C9A84C',
        'secondary' => '#E8D5A3',
        'accent' => '#FAF7F2',
        'text' => '#0D0D0D',
    ];
@endphp

<meta name="theme-color" content="{{ $palette['primary'] ?? '#0D0D0D' }}">

<style>
    :root {
        /* Font families — custom CSS variables that override @theme defaults */
        --font-heading-name: "Cormorant Garamond";
        --font-sans-name: "Instrument Sans";

        /* Color palette — custom CSS variables that override @theme defaults */
        --color-primary-value: {{ $palette['primary'] ?? '#C9A84C' }};
        --color-secondary-value: {{ $palette['secondary'] ?? '#E8D5A3' }};
        --color-accent-value: {{ $palette['accent'] ?? '#FAF7F2' }};
        --color-text-value: {{ $palette['text'] ?? '#0D0D0D' }};

        /* Spacing — responsive gutter */
        --spacing-gutter: 1.5rem;
    }

    @media (max-width: 640px) {
        :root {
            --spacing-gutter: 1rem;
        }
    }
</style>

{{-- Load fonts dynamically from Google Fonts --}}
<link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Instrument+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet"
    fetchpriority="high"
>