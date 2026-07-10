{{-- 
Icon component. Usage:
  <x-icon name="check" class="w-5 h-5" />
  <x-icon name="arrow-right" class="w-4 h-4 text-secondary" />

All icons are 24x24 base, scale with w-* h-* classes.
Color inherited from parent or override with text-* classes.
--}}

@props(['name' => 'check'])

@switch($name)
    @case('check')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
    @break

    @case('x')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    @break

    @case('menu')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="4" y1="6" x2="20" y2="6"></line>
            <line x1="4" y1="12" x2="20" y2="12"></line>
            <line x1="4" y1="18" x2="20" y2="18"></line>
        </svg>
    @break

    @case('arrow-right')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
    @break

    @case('arrow-left')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
    @break

    @case('upload')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
            <polyline points="17 8 12 3 7 8"></polyline>
            <line x1="12" y1="3" x2="12" y2="15"></line>
        </svg>
    @break

    @case('gallery')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
            <circle cx="8.5" cy="8.5" r="1.5"></circle>
            <polyline points="21 15 16 10 5 21"></polyline>
        </svg>
    @break

    @case('camera')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
            <circle cx="12" cy="13" r="4"></circle>
        </svg>
    @break

    @case('qr')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="currentColor">
            <rect x="3" y="3" width="6" height="6"></rect>
            <rect x="15" y="3" width="6" height="6"></rect>
            <rect x="3" y="15" width="6" height="6"></rect>
            <rect x="10" y="10" width="2" height="2"></rect>
            <rect x="12" y="10" width="2" height="2"></rect>
            <rect x="10" y="12" width="2" height="2"></rect>
            <rect x="12" y="12" width="2" height="2"></rect>
            <rect x="15" y="15" width="2" height="2"></rect>
            <rect x="17" y="15" width="2" height="2"></rect>
            <rect x="15" y="17" width="2" height="2"></rect>
            <rect x="17" y="17" width="2" height="2"></rect>
        </svg>
    @break

    @case('heart')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="currentColor">
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
        </svg>
    @break

    @case('star')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="0">
            <polygon points="12 2 15.09 10.26 24 10.27 17.55 16.16 19.64 24.43 12 18.54 4.36 24.43 6.45 16.16 0 10.27 8.91 10.26 12 2"></polygon>
        </svg>
    @break

    @default
        <!-- Unknown icon: {{ $name }} -->
@endswitch