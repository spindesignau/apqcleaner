@props(['src', 'alt' => '', 'overlay' => 'bg-navy/80', 'lazy' => true, 'parallax' => 0.06])
{{-- Full-width photo behind a section's own text (public home page). Put it first inside a `relative overflow-hidden` section. --}}
<div class="band-img" @if ($alt === '') aria-hidden="true" @endif>
    <img src="{{ $src }}" width="1400" height="1050" alt="{{ $alt }}" data-parallax="{{ $parallax }}" @if ($lazy) loading="lazy" @else fetchpriority="high" @endif>
    <div class="absolute inset-0 {{ $overlay }}"></div>
</div>
