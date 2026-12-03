@php
    $img = fn (string $name) => asset('images/about/'.$name.'.jpg');
    // Wraps the last $n words of a heading in a gold highlighter (text stays in one piece for search and screen readers).
    $hl = function (string $text, int $n = 2, string $class = 'hl') {
        $words = explode(' ', $text);
        $n = min($n, count($words));
        $tail = e(implode(' ', array_slice($words, -$n)));
        $lead = $n < count($words) ? e(implode(' ', array_slice($words, 0, -$n))).' ' : '';
        return new \Illuminate\Support\HtmlString($lead.'<span class="'.$class.'">'.$tail.'</span>');
    };
    $nav = [
        'about' => 'about',
        'team' => 'team',
        'approach' => 'approach',
        'philosophy' => 'philosophy',
        'commitment' => 'commitment',
        'contact' => 'contact',
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head', ['title' => null])
    <meta name="description" content="{{ __('landing.meta_description') }}">
    <script>document.documentElement.classList.add('js')</script>
</head>
<body class="bg-canvas" data-landing>
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[60] focus:rounded-lg focus:bg-surface focus:px-4 focus:py-2 focus:text-navy">{{ __('landing.skip') }}</a>

    {{-- Header: logo top left, section menu across the top. --}}
    <header x-data="{ open: false }" data-landing-header
            class="sticky top-0 z-50 border-b border-offwhite/10 bg-navy/95 text-offwhite backdrop-blur transition-shadow duration-300">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:h-20 sm:px-6 lg:px-8">
            <a href="#about" class="shrink-0 rounded-lg" aria-label="{{ __('common.app_name') }}">
                <x-logo variant="dark" :tagline="false" class="w-24 sm:w-28" />
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="{{ __('landing.menu') }}">
                @foreach ($nav as $key => $id)
                    <a href="#{{ $id }}" data-spy="{{ $id }}"
                       class="landing-link rounded-full px-3.5 py-2 text-[15px] font-medium text-offwhite/80 hover:text-white">{{ __('landing.nav.'.$key) }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <x-lang-pill tone="dark" class="hidden sm:inline-flex" />
                <a href="{{ route('login') }}" class="btn-gold inline-flex min-h-11 items-center gap-2 rounded-full px-4 text-sm font-bold sm:px-5">
                    <x-icon name="sign-in" class="size-5" />
                    <span>{{ __('landing.sign_in') }}</span>
                </a>
                <button type="button" class="inline-flex size-11 items-center justify-center rounded-full border border-offwhite/30 lg:hidden"
                        @click="open = ! open" :aria-expanded="open" aria-controls="landing-menu" aria-label="{{ __('common.menu') }}">
                    <x-icon name="menu" x-show="! open" class="size-6" />
                    <x-icon name="close" x-show="open" x-cloak class="size-6" />
                </button>
            </div>
        </div>

        <div class="landing-progress" data-landing-progress aria-hidden="true"></div>

        <nav id="landing-menu" x-show="open" x-cloak x-transition.opacity.duration.200ms @click.outside="open = false"
             class="border-t border-offwhite/10 bg-navy lg:hidden" aria-label="{{ __('landing.menu') }}">
            <div class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6">
                @foreach ($nav as $key => $id)
                    <a href="#{{ $id }}" data-spy="{{ $id }}" @click="open = false"
                       class="landing-link rounded-xl px-4 py-3 text-lg font-medium text-offwhite/85 hover:bg-white/5 hover:text-white">{{ __('landing.nav.'.$key) }}</a>
                @endforeach
                <x-lang-pill tone="dark" class="mt-3 self-start sm:hidden" />
            </div>
        </nav>
    </header>

    <main id="main">
        {{-- About Us (hero) --}}
        <section id="about" class="landing-hero relative scroll-mt-20 overflow-hidden text-offwhite" aria-labelledby="about-title">
            <div class="landing-orb pointer-events-none absolute -top-32 -left-32 size-[28rem] rounded-full bg-sage/25 blur-3xl" aria-hidden="true"></div>
            <div class="landing-orb pointer-events-none absolute -right-24 bottom-10 size-[24rem] rounded-full bg-gold/15 blur-3xl" aria-hidden="true"></div>
            <div class="landing-ring pointer-events-none absolute -right-40 -top-40 hidden size-[34rem] lg:block" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 pb-28 pt-14 sm:px-6 sm:pb-32 sm:pt-20 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:pt-24">
                <div>
                    <h1 id="about-title" data-reveal class="font-display text-5xl leading-tight sm:text-6xl lg:text-7xl"><span class="hl">{{ __('landing.about.title') }}</span></h1>
                    <p data-reveal style="--d:120" class="mt-8 text-xl leading-relaxed text-offwhite sm:text-2xl sm:leading-relaxed">{{ __('landing.about.p1') }}</p>
                    <p data-reveal style="--d:220" class="mt-5 text-lg leading-relaxed text-offwhite/80">{{ __('landing.about.p2') }}</p>
                    <div data-reveal style="--d:320" class="mt-9 flex flex-wrap gap-3">
                        <a href="#contact" class="btn-gold inline-flex min-h-12 items-center gap-2 rounded-full px-6 font-display font-bold">
                            <x-icon name="mail" class="size-5" /> {{ __('landing.nav.contact') }}
                        </a>
                        <a href="#team" class="btn-ghost inline-flex min-h-12 items-center gap-2 rounded-full px-6 font-display font-semibold">
                            {{ __('landing.nav.team') }} <x-icon name="arrow-right" class="size-5" />
                        </a>
                    </div>
                </div>
                <figure data-reveal="zoom" style="--d:150" class="landing-photo">
                    <div class="landing-frame">
                        <div class="landing-tilt" data-tilt>
                            <div class="landing-img rounded-3xl shadow-2xl ring-1 ring-white/10">
                                <img src="{{ $img('team') }}" width="1400" height="1050" alt="{{ __('landing.about.photo_alt') }}" fetchpriority="high"
                                     class="landing-kb aspect-[4/3] w-full object-cover">
                            </div>
                        </div>
                        <span class="landing-chip absolute -left-3 top-6 inline-flex items-center gap-2 rounded-full bg-offwhite px-4 py-2 text-sm font-semibold text-navy shadow-xl sm:-left-6">
                            <x-icon name="calendar" class="size-5 text-gold-700" /> {{ __('landing.about.established') }}
                        </span>
                        <span class="landing-chip alt absolute -bottom-4 right-2 inline-flex items-center gap-2 rounded-full bg-gold px-4 py-2 text-sm font-bold text-navy shadow-xl sm:-right-4">
                            <x-icon name="heart" class="size-5" /> {{ __('landing.about.trusted') }}
                        </span>
                    </div>
                    <figcaption class="mt-8 flex items-center gap-2 text-[15px] text-gold">
                        <x-icon name="sparkles" class="size-5" /> {{ __('landing.about.caption') }}
                    </figcaption>
                </figure>
            </div>
            <svg class="landing-wave absolute inset-x-0 bottom-[-1px] fill-canvas" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 80V40C240 0 480 0 720 28s480 32 720-8v60Z"/></svg>
        </section>

        {{-- Quick facts, overlapping the hero --}}
        <section class="relative z-10 -mt-10 sm:-mt-14" aria-label="{{ __('landing.stats.since') }}">
            <div class="mx-auto grid max-w-5xl gap-4 px-4 sm:grid-cols-3 sm:px-6 lg:px-8">
                @foreach ([
                    ['calendar', 2022, __('landing.stats.since'), __('landing.about.established')],
                    ['users', 3, __('landing.stats.steps'), __('landing.stats.steps_text')],
                    ['badge', 4, __('landing.stats.pillars'), __('landing.approach.pillar1').', '.__('landing.approach.pillar2')],
                ] as $i => [$icon, $num, $label, $hint])
                    <div data-reveal="pop" style="--d:{{ $i * 120 }}" class="landing-stat flex items-center gap-4 rounded-3xl border border-sand bg-surface p-5 shadow-[var(--shadow-card)]">
                        <span class="inline-flex size-14 shrink-0 items-center justify-center rounded-2xl bg-gold-50 text-gold-700"><x-icon :name="$icon" class="size-7" /></span>
                        <div class="min-w-0">
                            <p class="font-display text-4xl font-bold leading-none text-navy"><span data-landing-count="{{ $num }}">{{ $num }}</span></p>
                            <p class="mt-1.5 font-display text-[15px] font-semibold leading-snug">{{ $label }}</p>
                            <p class="truncate text-sm text-navy-500">{{ $hint }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Ticker of the values named further down the page --}}
        <div class="landing-ticker mt-14 overflow-hidden bg-gold py-4 text-navy" aria-hidden="true">
            <div class="landing-ticker-track">
                @foreach ([0, 1] as $copy)
                    <ul class="flex shrink-0 items-center">
                        @foreach (['approach.pillar1', 'approach.pillar2', 'approach.pillar3', 'approach.pillar4', 'philosophy.value1', 'philosophy.value2', 'philosophy.value3', 'philosophy.value4'] as $k)
                            <li class="flex items-center font-display text-lg font-bold sm:text-xl">
                                <span class="px-6">{{ __('landing.'.$k) }}</span>
                                <x-icon name="sparkles" class="size-5 text-navy/60" />
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>

        {{-- Our Team --}}
        <section id="team" class="scroll-mt-20 bg-canvas" aria-labelledby="team-title">
            <div class="mx-auto grid max-w-7xl items-center gap-14 px-4 py-20 sm:px-6 sm:py-28 lg:grid-cols-2 lg:gap-20 lg:px-8">
                <div>
                    <h2 id="team-title" data-reveal class="font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.team.title'), 1, 'hl hl-light') }}</h2>
                    <p data-reveal style="--d:100" class="mt-6 text-lg leading-relaxed text-navy-500">{{ __('landing.team.p1') }}</p>
                    <p data-reveal style="--d:180" class="mt-5 text-lg leading-relaxed text-navy-500">{{ __('landing.team.p2') }}</p>
                    <ol class="landing-steps mt-9 grid gap-3 sm:grid-cols-3">
                        @foreach ([['users', 'step1'], ['cap', 'step2'], ['shield', 'step3']] as $i => [$icon, $key])
                            <li data-reveal="pop" style="--d:{{ 260 + $i * 120 }}" class="landing-pill relative flex items-center gap-3 rounded-2xl border border-sand bg-surface px-4 py-3.5 shadow-[var(--shadow-card)]">
                                <span class="tk inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-sage-50 text-sage-700"><x-icon :name="$icon" class="size-5" /></span>
                                <span class="font-display font-semibold">{{ __('landing.team.'.$key) }}</span>
                                <span class="num absolute -right-2 -top-3 inline-flex size-7 items-center justify-center rounded-full bg-gold font-display text-sm font-bold text-navy shadow" aria-hidden="true"></span>
                            </li>
                        @endforeach
                    </ol>
                </div>
                <figure>
                    <div class="grid grid-cols-2 gap-4">
                        <div data-reveal="left" style="--d:100" class="landing-frame">
                            <div class="landing-img rounded-3xl shadow-[var(--shadow-card)]">
                                <img src="{{ $img('team-window') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.team.photo1_alt') }}" class="aspect-[4/5] w-full object-cover">
                            </div>
                        </div>
                        <div data-reveal="right" style="--d:250" class="mt-12">
                            <div class="landing-img rounded-3xl shadow-[var(--shadow-card)]">
                                <img src="{{ $img('team-kitchen') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.team.photo2_alt') }}" class="aspect-[4/5] w-full object-cover">
                            </div>
                        </div>
                    </div>
                    <figcaption data-reveal style="--d:300" class="mt-6 flex items-center gap-2 text-[15px] text-gold-700">
                        <x-icon name="sparkles" class="size-5" /> {{ __('landing.team.caption') }}
                    </figcaption>
                </figure>
            </div>
        </section>

        {{-- Our Approach --}}
        <section id="approach" class="relative scroll-mt-20 overflow-hidden bg-surface" aria-labelledby="approach-title">
            <div class="pointer-events-none absolute -left-24 top-24 size-72 rounded-full bg-gold/10 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-28 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 id="approach-title" data-reveal class="font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.approach.title'), 2, 'hl hl-light') }}</h2>
                    <p data-reveal style="--d:100" class="mt-6 text-lg leading-relaxed text-navy-500">{{ __('landing.approach.p1') }}</p>
                    <p data-reveal style="--d:180" class="mt-5 font-display text-xl font-semibold">{{ __('landing.approach.p2') }}</p>
                </div>

                <ul class="mx-auto mt-12 grid max-w-5xl gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([['sparkles', 'pillar1'], ['lock', 'pillar2'], ['user', 'pillar3'], ['badge', 'pillar4']] as $i => [$icon, $key])
                        <li data-reveal="pop" style="--d:{{ 100 + $i * 110 }}" class="landing-card flex flex-col items-center gap-4 rounded-3xl border border-sand bg-canvas-50 p-7 text-center shadow-[var(--shadow-card)]">
                            <x-icon :name="$icon" class="wm" />
                            <span class="ic inline-flex size-14 items-center justify-center rounded-full bg-navy text-offwhite"><x-icon :name="$icon" class="size-7" /></span>
                            <span class="font-display text-lg font-semibold">{{ __('landing.approach.'.$key) }}</span>
                        </li>
                    @endforeach
                </ul>

                <figure class="mx-auto mt-16 max-w-4xl">
                    <div class="grid grid-cols-2 gap-4">
                        <div data-reveal="up" class="landing-img rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('detail-mirror') }}" width="1050" height="1400" loading="lazy" alt="{{ __('landing.approach.photo1_alt') }}" class="aspect-[3/4] w-full object-cover">
                        </div>
                        <div data-reveal="up" style="--d:150" class="landing-img mt-8 rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('detail-window') }}" width="1050" height="1400" loading="lazy" alt="{{ __('landing.approach.photo2_alt') }}" class="aspect-[3/4] w-full object-cover">
                        </div>
                        <div data-reveal="zoom" style="--d:100" class="landing-img col-span-2 mt-4 rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('detail-piano') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.approach.photo3_alt') }}"
                                 data-parallax="0.06" class="aspect-[16/10] w-full scale-110 object-cover object-[center_35%]">
                        </div>
                    </div>
                    <figcaption data-reveal class="mt-6 flex items-center justify-center gap-2 text-center text-[15px] text-gold-700">
                        <x-icon name="sparkles" class="size-5" /> {{ __('landing.approach.caption') }}
                    </figcaption>
                </figure>
            </div>
        </section>

        {{-- Our Philosophy --}}
        <section id="philosophy" class="scroll-mt-20 bg-canvas" aria-labelledby="philosophy-title">
            <div class="mx-auto grid max-w-7xl items-center gap-14 px-4 py-20 sm:px-6 sm:py-28 lg:grid-cols-2 lg:gap-20 lg:px-8">
                <figure class="order-2 lg:order-1">
                    <div class="grid grid-cols-2 gap-4">
                        <div data-reveal="left" class="landing-img rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('home-shelf') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.philosophy.photo1_alt') }}" class="aspect-[4/3] w-full object-cover">
                        </div>
                        <div data-reveal="right" style="--d:150" class="landing-img rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('home-lamp') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.philosophy.photo2_alt') }}" class="aspect-[4/3] w-full object-cover">
                        </div>
                        <div data-reveal="zoom" style="--d:100" class="landing-frame col-span-2 mt-2">
                            <div class="landing-img rounded-3xl shadow-[var(--shadow-card)]">
                                <img src="{{ $img('home-tap') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.philosophy.photo3_alt') }}" class="aspect-[16/10] w-full object-cover">
                            </div>
                        </div>
                    </div>
                    <figcaption data-reveal class="mt-8 flex items-center gap-2 text-[15px] text-gold-700">
                        <x-icon name="sparkles" class="size-5" /> {{ __('landing.philosophy.caption') }}
                    </figcaption>
                </figure>
                <div class="order-1 lg:order-2">
                    <span data-reveal="pop" class="inline-flex size-14 items-center justify-center rounded-2xl bg-navy text-gold"><x-icon name="home" class="size-7" /></span>
                    <h2 id="philosophy-title" data-reveal style="--d:80" class="mt-6 font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.philosophy.title'), 3, 'hl hl-light') }}</h2>
                    <p data-reveal style="--d:160" class="mt-6 text-lg leading-relaxed text-navy-500">{{ __('landing.philosophy.p1') }}</p>
                    <p data-reveal style="--d:240" class="mt-5 text-lg leading-relaxed text-navy-500">{{ __('landing.philosophy.p2') }}</p>
                    <ul class="mt-9 grid grid-cols-2 gap-3">
                        @foreach ([['key', 'value1'], ['lock', 'value2'], ['clock', 'value3'], ['search', 'value4']] as $i => [$icon, $key])
                            <li data-reveal="pop" style="--d:{{ 300 + $i * 100 }}" class="landing-pill flex items-center gap-3 rounded-2xl border border-sand bg-surface px-4 py-3.5">
                                <span class="tk inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-sage-50 text-sage-700"><x-icon :name="$icon" class="size-5" /></span>
                                <span class="font-medium">{{ __('landing.philosophy.'.$key) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- Our Commitment --}}
        <section id="commitment" class="landing-hero relative scroll-mt-20 overflow-hidden text-offwhite" aria-labelledby="commitment-title">
            <div class="landing-orb pointer-events-none absolute -right-32 -top-32 size-[26rem] rounded-full bg-gold/15 blur-3xl" aria-hidden="true"></div>
            <div class="landing-ring pointer-events-none absolute -bottom-48 -left-48 hidden size-[30rem] lg:block" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-7xl items-start gap-14 px-4 py-20 sm:px-6 sm:py-28 lg:grid-cols-5 lg:gap-16 lg:px-8">
                <div class="lg:col-span-3">
                    <span data-reveal="pop" class="inline-flex size-14 items-center justify-center rounded-2xl bg-gold text-navy"><x-icon name="heart" class="size-7" /></span>
                    <h2 id="commitment-title" data-reveal style="--d:80" class="mt-6 font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.commitment.title'), 2) }}</h2>
                    <p data-reveal style="--d:140" class="mt-6 text-lg leading-relaxed text-offwhite/85">{{ __('landing.commitment.p1') }}</p>
                    <p data-reveal style="--d:200" class="mt-5 text-lg leading-relaxed text-offwhite/85">{{ __('landing.commitment.p2') }}</p>
                    <blockquote data-reveal style="--d:260" class="relative mt-9 overflow-hidden rounded-3xl border border-gold/40 bg-white/5 p-7 pl-8 text-xl leading-relaxed text-offwhite backdrop-blur-sm">
                        <span class="absolute inset-y-0 left-0 w-1.5 bg-gold" aria-hidden="true"></span>
                        <span class="pointer-events-none absolute -right-2 -top-8 font-display text-[9rem] leading-none text-gold/20" aria-hidden="true">”</span>
                        <p class="relative">{{ __('landing.commitment.p3') }}</p>
                    </blockquote>
                    <p data-reveal style="--d:320" class="mt-9 text-lg leading-relaxed text-offwhite/85">{{ __('landing.commitment.p4') }}</p>
                </div>
                <figure data-reveal="zoom" style="--d:150" class="lg:col-span-2">
                    <div class="landing-frame">
                        <div class="landing-tilt" data-tilt>
                            <div class="landing-img rounded-3xl shadow-2xl ring-1 ring-white/10">
                                <img src="{{ $img('commitment-bath') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.commitment.photo_alt') }}"
                                     data-parallax="0.05" class="aspect-[4/5] w-full scale-110 object-cover">
                            </div>
                        </div>
                    </div>
                    <figcaption class="mt-8 flex items-center gap-2 text-[15px] text-gold">
                        <x-icon name="sparkles" class="size-5" /> {{ __('landing.commitment.caption') }}
                    </figcaption>
                </figure>
            </div>
        </section>

        {{-- Contact Us --}}
        <section id="contact" class="scroll-mt-20 bg-canvas" aria-labelledby="contact-title">
            <div class="mx-auto max-w-6xl px-4 py-20 sm:px-6 sm:py-28 lg:px-8">
                <div class="landing-hero relative overflow-hidden rounded-[2rem] px-5 py-14 text-offwhite shadow-2xl sm:px-10 sm:py-20">
                    <div class="landing-orb pointer-events-none absolute -left-20 -top-20 size-80 rounded-full bg-gold/20 blur-3xl" aria-hidden="true"></div>
                    <div class="relative mx-auto max-w-2xl text-center">
                        <h2 id="contact-title" data-reveal class="font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.contact.title'), 1) }}</h2>
                        <p data-reveal style="--d:100" class="mt-5 text-lg text-offwhite/85">{{ __('landing.contact.intro') }}</p>
                    </div>
                    <ul class="relative mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-{{ $phone ? 3 : 2 }}">
                        <li data-reveal="pop" style="--d:100">
                            <a href="mailto:{{ $email }}" class="landing-card flex h-full flex-col items-center gap-3 rounded-3xl border border-sand bg-surface p-7 text-center text-navy shadow-[var(--shadow-card)]">
                                <x-icon name="mail" class="wm" />
                                <span class="ic inline-flex size-14 items-center justify-center rounded-full bg-navy text-offwhite"><x-icon name="mail" class="size-6" /></span>
                                <span class="label mb-0">{{ __('landing.contact.email') }}</span>
                                <span class="break-all font-display text-lg font-semibold">{{ $email }}</span>
                            </a>
                        </li>
                        @if ($phone)
                            <li data-reveal="pop" style="--d:200">
                                <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="landing-card flex h-full flex-col items-center gap-3 rounded-3xl border border-sand bg-surface p-7 text-center text-navy shadow-[var(--shadow-card)]">
                                    <x-icon name="phone" class="wm" />
                                    <span class="ic inline-flex size-14 items-center justify-center rounded-full bg-navy text-offwhite"><x-icon name="phone" class="size-6" /></span>
                                    <span class="label mb-0">{{ __('landing.contact.phone') }}</span>
                                    <span class="font-display text-lg font-semibold">{{ $phone }}</span>
                                </a>
                            </li>
                        @endif
                        <li data-reveal="pop" style="--d:{{ $phone ? 300 : 200 }}">
                            <a href="{{ route('login') }}" class="landing-card flex h-full flex-col items-center gap-3 rounded-3xl border border-sand bg-gold-50 p-7 text-center text-navy shadow-[var(--shadow-card)]">
                                <x-icon name="sign-in" class="wm" />
                                <span class="ic inline-flex size-14 items-center justify-center rounded-full bg-gold text-navy"><x-icon name="sign-in" class="size-6" /></span>
                                <span class="label mb-0">{{ __('landing.contact.staff') }}</span>
                                <span class="text-[15px] text-navy-500">{{ __('landing.contact.staff_text') }}</span>
                                <span class="mt-auto inline-flex items-center gap-2 font-display font-semibold">{{ __('landing.sign_in') }} <x-icon name="arrow-right" class="size-5" /></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-navy text-offwhite">
        <div class="mx-auto flex max-w-7xl flex-col items-center gap-6 px-4 py-10 sm:px-6 md:flex-row md:justify-between lg:px-8">
            <x-logo variant="dark" :tagline="false" class="w-28" />
            <p class="text-center text-sm text-offwhite/70">{{ __('landing.footer', ['year' => now()->year]) }}</p>
            <a href="#about" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-offwhite/30 px-4 text-sm font-medium hover:border-gold hover:bg-white/10">
                <x-icon name="arrow-up" class="size-4" /> {{ __('landing.back_to_top') }}
            </a>
        </div>
    </footer>
</body>
</html>
