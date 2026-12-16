{{-- One compact service tile on the public page. Expects $key, $photo (or null), $icon (used when there is no photo), $i, $svc. --}}
@php($name = __('landing.services.'.$key))
<li data-reveal="pop" style="--d:{{ ($i % 6) * 70 }}">
    @if ($key === 'bbq')
        <button type="button" @click="bbq = true" aria-haspopup="dialog" class="svc-card group block w-full text-left" data-spot>
    @else
        <div class="svc-card group" data-spot>
    @endif
        <div class="landing-img relative aspect-[4/5] overflow-hidden rounded-2xl border border-sand bg-navy shadow-[var(--shadow-card)]">
            @if ($photo)
                <img src="{{ $svc($photo) }}" width="720" height="960" loading="lazy" alt="{{ $name }}" class="size-full object-cover">
            @else
                <div class="landing-hero relative flex size-full items-center justify-center pb-6" aria-hidden="true">
                    <x-icon :name="$icon ?? 'sparkles'" class="size-1/3 text-gold/70 transition-transform duration-700 group-hover:rotate-12 group-hover:scale-110" />
                </div>
            @endif
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-navy/95 via-navy/60 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 flex flex-col items-start gap-1.5 p-2.5 text-offwhite sm:p-3">
                <span class="font-display text-[13px] font-semibold leading-tight sm:text-sm">{{ $name }}</span>
                @if ($key === 'bbq')
                    <span class="inline-flex items-center gap-1 rounded-full bg-gold px-2 py-0.5 text-[11px] font-bold text-navy">{{ __('landing.services.view_photos') }} <x-icon name="arrow-right" class="size-3" /></span>
                @endif
            </div>
            <span class="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-gold transition-transform duration-500 group-hover:scale-x-100" aria-hidden="true"></span>
        </div>
    @if ($key === 'bbq')
        </button>
    @else
        </div>
    @endif
</li>
