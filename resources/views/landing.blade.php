@php
    $img = fn (string $name) => asset('images/about/'.$name.'.jpg');
    $svc = fn (string $name) => asset('images/services/'.$name.'.jpg');
    // Service groups: [text key, photo name in public/images/services, fallback icon]. With no photo a navy tile with the icon shows instead.
    $groups = [
        'residential' => [['regular', 'regular', null], ['deep', 'deep', null], ['airbnb', 'airbnb', null]],
        'commercial' => [['office', 'office', null], ['business', 'business', null], ['professional', 'professional', null]],
        'specialised' => [['lease', 'lease', null], ['construction', 'construction', null], ['window', 'window', null], ['oven', 'oven', null], ['bbq', 'bbq', null], ['steam', 'steam', null], ['appliance', 'appliance', null], ['outdoor', 'outdoor', null], ['bespoke', 'bespoke', null]],
    ];
    // Puts the last $n words of a heading in their own tilted box with a moving dashed border
    // ($dark = the glass version for navy sections). The text stays in one piece for search and screen readers.
    $hl = function (string $text, int $n = 2, bool $dark = false) {
        $words = explode(' ', $text);
        $n = min($n, count($words));
        $tail = e(implode(' ', array_slice($words, -$n)));
        $lead = $n < count($words) ? e(implode(' ', array_slice($words, 0, -$n))).' ' : '';
        return new \Illuminate\Support\HtmlString($lead.'<span class="tagbox'.($dark ? ' tagbox-dark' : '').'">'.$tail.'</span>');
    };
    $telHref = 'tel:'.preg_replace('/[^\d+]/', '', (string) $phone);
    $rotating = collect(['residential', 'commercial', 'lease', 'construction', 'window', 'oven', 'bbq', 'steam', 'appliance', 'outdoor', 'bespoke'])
        ->map(fn ($k) => __('landing.services.'.$k))->all();
    // Value tiles: icon, text key, photo behind the word.
    $values = [
        ['sparkles', 'approach.pillar1', 'detail-piano'], ['lock', 'approach.pillar2', 'detail-window'], ['user', 'approach.pillar3', 'team-kitchen'], ['badge', 'approach.pillar4', 'team-window'],
        ['key', 'philosophy.value1', 'home-shelf'], ['shield', 'philosophy.value2', 'commitment-bath'], ['clock', 'philosophy.value3', 'home-lamp'], ['search', 'philosophy.value4', 'home-tap'],
    ];
    $nav = [
        'about' => 'about',
        'team' => 'team',
        'approach' => 'approach',
        'services' => 'services',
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
        <div class="mx-auto flex h-16 max-w-none items-center justify-between gap-4 px-4 sm:h-20 sm:px-6 lg:px-12 2xl:px-20">
            <a href="#top" class="shrink-0 rounded-lg" aria-label="{{ __('common.app_name') }}">
                <x-logo variant="dark" :tagline="false" class="w-24 sm:w-28" />
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="{{ __('landing.menu') }}">
                @foreach ($nav as $key => $id)
                    <a href="#{{ $id }}" data-spy="{{ $id }}"
                       class="landing-link rounded-full px-2.5 py-2 text-sm font-medium xl:px-3.5 xl:text-[15px] text-offwhite/80 hover:text-white">{{ __('landing.nav.'.$key) }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ $telHref }}" class="inline-flex size-11 items-center justify-center gap-2 rounded-full border border-offwhite/30 text-offwhite hover:border-gold hover:text-gold 2xl:w-auto 2xl:px-4" aria-label="{{ __('landing.hero.call', ['phone' => $phone]) }}">
                    <x-icon name="phone" class="size-5" /><span class="hidden text-sm font-semibold 2xl:inline">{{ $phone }}</span>
                </a>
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
            <div class="mx-auto flex max-w-none flex-col gap-1 px-4 py-4 sm:px-6">
                @foreach ($nav as $key => $id)
                    <a href="#{{ $id }}" data-spy="{{ $id }}" @click="open = false"
                       class="landing-link rounded-xl px-4 py-3 text-lg font-medium text-offwhite/85 hover:bg-white/5 hover:text-white">{{ __('landing.nav.'.$key) }}</a>
                @endforeach
                <a href="{{ $telHref }}" class="rounded-xl px-4 py-3 text-lg font-medium text-gold hover:bg-white/5">{{ $phone }}</a>
                <a href="mailto:{{ $email }}" class="break-all rounded-xl px-4 py-3 text-lg font-medium text-gold hover:bg-white/5">{{ $email }}</a>
                <x-lang-pill tone="dark" class="mt-3 self-start sm:hidden" />
            </div>
        </nav>
    </header>

    <main id="main">
        {{-- Hero: full-width photo, spotlight and layers that follow the pointer, rotating service name --}}
        <section id="top" data-hero class="hero relative flex min-h-[calc(100svh-4rem)] items-center overflow-hidden text-offwhite sm:min-h-[calc(100svh-5rem)]" aria-labelledby="hero-title">
            <div class="band-img" aria-hidden="true">
                <img src="{{ $img('home-tap') }}" width="1400" height="1050" alt="" fetchpriority="high" data-parallax="0.08">
                <div class="absolute inset-0 bg-gradient-to-r from-navy via-navy/85 to-navy/45"></div>
                <div class="absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-navy to-transparent"></div>
            </div>
            <div class="hero-spot" aria-hidden="true"></div>
            <div class="landing-orb pointer-events-none absolute -left-32 -top-32 z-[1] size-[28rem] rounded-full bg-sage/25 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-0 z-[1]" aria-hidden="true">
                @foreach ([[12, 18], [30, 70], [48, 12], [62, 82], [78, 26], [90, 64], [20, 45], [70, 50]] as $k => [$x, $y])
                    <span class="landing-spark" style="left:{{ $x }}%;top:{{ $y }}%;--t:{{ $k * 0.7 }}s"></span>
                @endforeach
            </div>

            <div class="relative z-[2] mx-auto grid w-full max-w-none items-center gap-10 px-4 pb-32 pt-12 sm:px-6 lg:grid-cols-5 lg:px-12 2xl:px-20">
                <div class="lg:col-span-3">
                    <h1 id="hero-title" class="font-display text-5xl leading-[1.15] sm:text-6xl lg:text-7xl">
                        @php($heroWords = explode(' ', __('landing.hero.title')))
                        @foreach (array_slice($heroWords, 0, -2) as $w)<span class="word" style="--i:{{ $loop->index }}">{{ $w }}</span> @endforeach<span class="word" style="--i:{{ max(count($heroWords) - 2, 0) }}"><span class="tagbox tagbox-dark">{{ implode(' ', array_slice($heroWords, -2)) }}</span></span>
                    </h1>
                    <p data-reveal style="--d:300" class="mt-8 flex flex-wrap items-center gap-3 font-display text-xl text-offwhite sm:text-2xl">
                        <x-icon name="sparkles" class="size-6 text-gold" />
                        <span class="rot" data-rotate data-words='@json($rotating)' aria-live="off">{{ $rotating[0] }}</span>
                    </p>
                    <p data-reveal style="--d:420" class="mt-5 max-w-2xl text-lg leading-relaxed text-offwhite/85">{{ __('landing.approach.p2') }}</p>
                    <div data-reveal style="--d:540" class="mt-9 flex flex-wrap gap-3">
                        <a href="{{ $telHref }}" class="btn-gold inline-flex min-h-12 items-center gap-2 rounded-full px-6 font-display font-bold">
                            <x-icon name="phone" class="size-5" /> {{ __('landing.hero.call', ['phone' => $phone]) }}
                        </a>
                        <a href="mailto:{{ $email }}" class="btn-ghost inline-flex min-h-12 items-center gap-2 rounded-full px-6 font-display font-semibold">
                            <x-icon name="mail" class="size-5" /> {{ __('landing.hero.email') }}
                        </a>
                    </div>
                </div>

                <div class="relative hidden lg:col-span-2 lg:block" aria-hidden="true">
                    <div class="hero-badge mx-auto max-w-sm" data-depth style="--k:-14">
                        <span class="inline-flex size-28 items-center justify-center rounded-full bg-gold text-navy shadow-2xl"><x-icon name="sparkles" class="size-14" /></span>
                    </div>
                    <span data-depth style="--k:26" class="landing-chip absolute left-0 top-6 inline-flex items-center gap-2 rounded-full bg-offwhite px-4 py-2 text-sm font-semibold text-navy shadow-xl">
                        <x-icon name="calendar" class="size-5 text-gold-700" /> {{ __('landing.about.established') }}
                    </span>
                    <span data-depth style="--k:34" class="landing-chip alt absolute bottom-6 right-0 inline-flex items-center gap-2 rounded-full bg-gold px-4 py-2 text-sm font-bold text-navy shadow-xl">
                        <x-icon name="heart" class="size-5" /> {{ __('landing.about.trusted') }}
                    </span>
                    <span data-depth style="--k:-22" class="landing-chip absolute right-6 top-0 inline-flex items-center gap-2 rounded-full border border-gold/50 bg-navy/70 px-4 py-2 text-sm font-semibold text-gold backdrop-blur">
                        <x-icon name="badge" class="size-5" /> {{ __('landing.approach.pillar4') }}
                    </span>
                </div>
            </div>

            <a href="#about" class="scroll-cue absolute bottom-16 left-1/2 z-[2] hidden -translate-x-1/2 flex-col items-center gap-1 text-xs text-offwhite/70 hover:text-gold sm:flex">
                {{ __('landing.hero.scroll') }} <x-icon name="arrow-down" class="size-5" />
            </a>
            <svg class="landing-wave absolute inset-x-0 bottom-[-1px] z-[2] fill-canvas" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 80V40C240 0 480 0 720 28s480 32 720-8v60Z"/></svg>
        </section>

        {{-- Quick facts, overlapping the hero --}}
        <section class="relative z-10 -mt-10 sm:-mt-14" aria-label="{{ __('landing.stats.since') }}">
            <div class="mx-auto grid max-w-none gap-4 px-4 sm:grid-cols-3 sm:px-6 lg:px-12 2xl:px-20">
                @foreach ([
                    ['calendar', 2022, __('landing.stats.since'), __('landing.about.established')],
                    ['users', 3, __('landing.stats.steps'), __('landing.stats.steps_text')],
                    ['badge', 4, __('landing.stats.pillars'), __('landing.approach.pillar1').', '.__('landing.approach.pillar2')],
                ] as $i => [$icon, $num, $label, $hint])
                    <div data-reveal="pop" style="--d:{{ $i * 120 }}" class="landing-stat flex items-center gap-4 rounded-3xl border border-sand bg-surface p-5 shadow-[var(--shadow-card)]">
                        <span class="inline-flex size-16 shrink-0 items-center justify-center rounded-2xl bg-navy text-gold"><x-icon :name="$icon" class="size-9" /></span>
                        <div class="min-w-0">
                            <p class="font-display text-4xl font-bold leading-none text-navy"><span data-landing-count="{{ $num }}">{{ $num }}</span></p>
                            <p class="mt-1.5 font-display text-[15px] font-semibold leading-snug">{{ $label }}</p>
                            <p class="truncate text-sm text-navy-500">{{ $hint }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- About Us: its own section, photo runs to the edge of the screen --}}
        <section id="about" class="scroll-mt-20 bg-canvas pt-16 sm:pt-24 lg:grid lg:grid-cols-2" aria-labelledby="about-title">
            <div class="px-4 pb-16 sm:px-6 sm:pb-24 lg:py-16 lg:pl-12 lg:pr-16 2xl:pl-20">
                <h2 id="about-title" data-reveal class="font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.about.title'), 1) }}</h2>
                <p data-reveal style="--d:120" class="mt-8 text-xl leading-relaxed sm:text-2xl sm:leading-relaxed">{{ __('landing.about.p1') }}</p>
                <p data-reveal style="--d:220" class="mt-5 text-lg leading-relaxed text-navy-500">{{ __('landing.about.p2') }}</p>
                <div data-reveal style="--d:320" class="mt-9 flex flex-wrap gap-3">
                    <a href="#contact" class="btn-gold inline-flex min-h-12 items-center gap-2 rounded-full px-6 font-display font-bold"><x-icon name="mail" class="size-5" /> {{ __('landing.nav.contact') }}</a>
                    <a href="#team" class="inline-flex min-h-12 items-center gap-2 rounded-full border border-sand-600 px-6 font-display font-semibold hover:border-gold">{{ __('landing.nav.team') }} <x-icon name="arrow-right" class="size-5" /></a>
                </div>
            </div>
            <figure class="relative min-h-[22rem] overflow-hidden lg:min-h-[34rem]">
                <img src="{{ $img('team') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.about.photo_alt') }}" data-parallax="0.05" class="absolute inset-0 size-full scale-110 object-cover">
                <figcaption class="absolute inset-x-0 bottom-0 flex items-center gap-2 bg-gradient-to-t from-navy/90 to-transparent px-6 pb-6 pt-16 text-[15px] text-offwhite">
                    <x-icon name="sparkles" class="size-5 text-gold" /> {{ __('landing.about.caption') }}
                </figcaption>
            </figure>
        </section>

        {{-- What we stand for: every word has its own photo --}}
        <section class="bg-navy px-3 py-3 sm:px-4 sm:py-4" aria-label="{{ __('landing.nav.approach') }}">
            <ul class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                @foreach ($values as $i => [$icon, $key, $photo])
                    <li data-reveal="pop" style="--d:{{ ($i % 4) * 90 + intdiv($i, 4) * 120 }}" tabindex="0" data-tile data-spot
                        class="vtile flex min-h-48 flex-col justify-between rounded-3xl p-5 text-offwhite sm:min-h-64 sm:p-6 lg:min-h-72">
                        <img src="{{ $img($photo) }}" width="1400" height="1050" loading="lazy" alt="">
                        <span class="vic inline-flex size-12 items-center justify-center rounded-2xl bg-gold/20 text-gold backdrop-blur"><x-icon :name="$icon" class="size-6" /></span>
                        <span class="font-display text-xl font-semibold leading-snug sm:text-2xl">{{ __('landing.'.$key) }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        {{-- Our Team: photos fill the width behind the words --}}
        <section id="team" class="relative scroll-mt-20 overflow-hidden text-offwhite" aria-labelledby="team-title">
            <div class="band-img grid md:grid-cols-2" aria-hidden="true">
                <div class="relative overflow-hidden"><img src="{{ $img('team-window') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.team.photo1_alt') }}" data-parallax="0.05" class="!absolute"></div>
                <div class="relative hidden overflow-hidden md:block"><img src="{{ $img('team-kitchen') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.team.photo2_alt') }}" data-parallax="0.05" class="!absolute"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-navy/95 via-navy/80 to-navy/40"></div>
            </div>
            <div class="relative mx-auto max-w-none px-4 py-20 sm:px-6 sm:py-28 lg:px-12 2xl:px-20">
                <div class="max-w-3xl">
                    <h2 id="team-title" data-reveal class="font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.team.title'), 1, true) }}</h2>
                    <p data-reveal style="--d:100" class="mt-6 text-lg leading-relaxed text-offwhite/90">{{ __('landing.team.p1') }}</p>
                    <p data-reveal style="--d:180" class="mt-5 text-lg leading-relaxed text-offwhite/90">{{ __('landing.team.p2') }}</p>
                    <ol class="landing-steps mt-9 grid gap-3 sm:grid-cols-3">
                        @foreach ([['users', 'step1'], ['cap', 'step2'], ['shield', 'step3']] as $i => [$icon, $key])
                            <li data-reveal="pop" style="--d:{{ 260 + $i * 120 }}" class="landing-pill relative flex items-center gap-3 rounded-2xl border border-white/20 bg-navy/60 px-4 py-3.5 backdrop-blur">
                                <span class="tk inline-flex size-10 shrink-0 items-center justify-center rounded-full bg-gold/20 text-gold"><x-icon :name="$icon" class="size-5" /></span>
                                <span class="font-display font-semibold">{{ __('landing.team.'.$key) }}</span>
                                <span class="num absolute -right-2 -top-3 inline-flex size-7 items-center justify-center rounded-full bg-gold font-display text-sm font-bold text-navy shadow" aria-hidden="true"></span>
                            </li>
                        @endforeach
                    </ol>
                    <p data-reveal style="--d:300" class="mt-8 flex items-center gap-2 text-[15px] text-gold"><x-icon name="sparkles" class="size-5" /> {{ __('landing.team.caption') }}</p>
                </div>
            </div>
        </section>

        {{-- Our Approach --}}
        <section id="approach" class="landing-hero relative scroll-mt-20 overflow-hidden text-offwhite" aria-labelledby="approach-title">
            <div class="landing-orb pointer-events-none absolute -left-24 top-24 size-72 rounded-full bg-gold/15 blur-3xl" aria-hidden="true"></div>
            <div class="landing-ring pointer-events-none absolute -right-40 -top-40 hidden size-[30rem] lg:block" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-none px-4 pb-16 pt-20 sm:px-6 sm:pt-28 lg:px-12 2xl:px-20">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 id="approach-title" data-reveal class="font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.approach.title'), 1, true) }}</h2>
                    <p data-reveal style="--d:100" class="mt-6 text-lg leading-relaxed text-offwhite/90">{{ __('landing.approach.p1') }}</p>
                    <p data-reveal style="--d:180" class="mt-5 font-display text-xl font-semibold text-gold">{{ __('landing.approach.p2') }}</p>
                </div>
                <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([['sparkles', 'pillar1'], ['lock', 'pillar2'], ['user', 'pillar3'], ['badge', 'pillar4']] as $i => [$icon, $key])
                        <li data-reveal="pop" style="--d:{{ 100 + $i * 110 }}" data-spot class="bento relative flex flex-col items-center gap-4 overflow-hidden rounded-3xl border border-white/10 bg-white/[0.05] p-7 text-center">
                            <span class="inline-flex size-14 items-center justify-center rounded-full bg-gold text-navy"><x-icon :name="$icon" class="size-7" /></span>
                            <span class="font-display text-lg font-semibold">{{ __('landing.approach.'.$key) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="strip relative grid sm:grid-cols-3">
                @foreach ([['detail-mirror', 'photo1_alt'], ['detail-window', 'photo2_alt'], ['detail-piano', 'photo3_alt']] as $i => [$photo, $alt])
                    <figure data-reveal="up" style="--d:{{ $i * 120 }}" class="aspect-[4/3] sm:aspect-[3/4] lg:aspect-[4/3]">
                        <img src="{{ $img($photo) }}" width="1050" height="1400" loading="lazy" alt="{{ __('landing.approach.'.$alt) }}" class="size-full object-cover">
                    </figure>
                @endforeach
                <p class="pointer-events-none absolute inset-x-0 bottom-0 flex items-center justify-center gap-2 bg-gradient-to-t from-navy/90 to-transparent px-4 pb-6 pt-20 text-center text-[15px] text-offwhite sm:text-base">
                    <x-icon name="sparkles" class="size-5 shrink-0 text-gold" /> {{ __('landing.approach.caption') }}
                </p>
            </div>
        </section>

        {{-- Our Services: compact tiles, six across --}}
        <section id="services" x-data="{ bbq: false }" x-effect="document.body.classList.toggle('overflow-hidden', bbq)" @keydown.escape.window="bbq = false"
                 class="relative scroll-mt-20 overflow-hidden bg-canvas" aria-labelledby="services-title">
            <div class="pointer-events-none absolute -right-24 top-40 size-80 rounded-full bg-gold/10 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-none px-4 py-16 sm:px-6 sm:py-24 lg:px-12 2xl:px-20">
                <h2 id="services-title" data-reveal class="mx-auto max-w-3xl text-center font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.services.title'), 1) }}</h2>

                <div class="mt-12 grid gap-10 lg:grid-cols-2 lg:gap-8">
                    @foreach (['residential', 'commercial'] as $group)
                        <div>
                            <div data-reveal class="flex items-center gap-3">
                                <span class="font-display text-4xl font-bold text-gold" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                                <h3 class="font-display text-xl font-semibold sm:text-2xl">{{ __('landing.services.'.$group) }}</h3>
                                <span class="h-px flex-1 bg-gradient-to-r from-sand-600 to-transparent" aria-hidden="true"></span>
                            </div>
                            <ul class="mt-5 grid grid-cols-3 gap-3">
                                @foreach ($groups[$group] as $i => [$key, $photo, $icon])
                                    @include('partials.landing-service-tile')
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                <div class="mt-12">
                    <div data-reveal class="flex items-center gap-3">
                        <span class="font-display text-4xl font-bold text-gold" aria-hidden="true">03</span>
                        <h3 class="font-display text-xl font-semibold sm:text-2xl">{{ __('landing.services.specialised') }}</h3>
                        <span class="h-px flex-1 bg-gradient-to-r from-sand-600 to-transparent" aria-hidden="true"></span>
                    </div>
                    <ul class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                        @foreach ($groups['specialised'] as $i => [$key, $photo, $icon])
                            @include('partials.landing-service-tile')
                        @endforeach
                        <li data-reveal="pop" class="col-span-2 flex items-center gap-6 rounded-2xl border border-gold/60 bg-navy p-6 text-offwhite shadow-[var(--shadow-card)] sm:col-span-3 sm:p-8">
                            <span class="inline-flex size-20 shrink-0 items-center justify-center rounded-2xl bg-gold/15 text-gold sm:size-24"><x-icon name="badge" class="size-12 sm:size-14" /></span>
                            <div>
                                <h3 class="font-display text-2xl font-semibold text-white sm:text-3xl">{{ __('landing.services.quality_title') }}</h3>
                                <p class="mt-2 text-lg text-gold sm:text-xl">{{ __('landing.commitment.caption') }}</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- BBQ photo gallery --}}
            <div x-show="bbq" x-cloak x-transition.opacity.duration.200ms role="dialog" aria-modal="true" aria-labelledby="bbq-title"
                 x-effect="bbq && $nextTick(() => $refs.close.focus())"
                 class="fixed inset-0 z-[70] flex items-center justify-center bg-navy/90 p-4 backdrop-blur-sm" @click.self="bbq = false">
                <div class="max-h-full w-full max-w-5xl overflow-y-auto rounded-3xl bg-canvas p-5 shadow-2xl sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 id="bbq-title" class="font-display text-2xl font-semibold">{{ __('landing.services.bbq') }}</h3>
                            <p class="mt-1 text-navy-500">{{ __('landing.services.bbq_caption') }}</p>
                        </div>
                        <button type="button" x-ref="close" @click="bbq = false" class="inline-flex size-11 shrink-0 items-center justify-center rounded-full border border-sand-600 hover:border-gold" aria-label="{{ __('landing.services.close') }}">
                            <x-icon name="close" class="size-6" />
                        </button>
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-3">
                        @foreach (['bbq', 'bbq-2', 'bbq-3'] as $photo)
                            <img src="{{ $svc($photo) }}" width="960" height="1280" loading="lazy" alt="{{ __('landing.services.bbq') }}" class="aspect-[3/4] w-full rounded-2xl object-cover">
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Our Philosophy --}}
        <section id="philosophy" class="scroll-mt-20 bg-surface" aria-labelledby="philosophy-title">
            <div class="mx-auto max-w-4xl px-4 pb-14 pt-20 text-center sm:px-6 sm:pt-28">
                <span data-reveal="pop" class="inline-flex size-14 items-center justify-center rounded-2xl bg-navy text-gold"><x-icon name="home" class="size-7" /></span>
                <h2 id="philosophy-title" data-reveal style="--d:80" class="mt-6 font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.philosophy.title'), 3) }}</h2>
                <p data-reveal style="--d:160" class="mt-6 text-lg leading-relaxed text-navy-500">{{ __('landing.philosophy.p1') }}</p>
                <p data-reveal style="--d:240" class="mt-5 text-lg leading-relaxed text-navy-500">{{ __('landing.philosophy.p2') }}</p>
                <ul class="mt-9 flex flex-wrap justify-center gap-3">
                    @foreach ([['key', 'value1'], ['shield', 'value2'], ['clock', 'value3'], ['search', 'value4']] as $i => [$icon, $key])
                        <li data-reveal="pop" style="--d:{{ 300 + $i * 100 }}" class="landing-pill flex items-center gap-3 rounded-full border border-sand bg-canvas px-5 py-3">
                            <span class="tk inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-sage-50 text-sage-700"><x-icon :name="$icon" class="size-5" /></span>
                            <span class="font-medium">{{ __('landing.philosophy.'.$key) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="strip relative grid sm:grid-cols-3">
                @foreach ([['home-shelf', 'photo1_alt'], ['home-lamp', 'photo2_alt'], ['home-tap', 'photo3_alt']] as $i => [$photo, $alt])
                    <figure data-reveal="up" style="--d:{{ $i * 120 }}" class="aspect-[4/3]">
                        <img src="{{ $img($photo) }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.philosophy.'.$alt) }}" class="size-full object-cover">
                    </figure>
                @endforeach
                <p class="pointer-events-none absolute inset-x-0 bottom-0 flex items-center justify-center gap-2 bg-gradient-to-t from-navy/90 to-transparent px-4 pb-6 pt-20 text-center text-[15px] text-offwhite sm:text-base">
                    <x-icon name="sparkles" class="size-5 shrink-0 text-gold" /> {{ __('landing.philosophy.caption') }}
                </p>
            </div>
        </section>

        {{-- Our Commitment: photo fills the width behind the words --}}
        <section id="commitment" class="relative scroll-mt-20 overflow-hidden text-offwhite" aria-labelledby="commitment-title">
            <x-landing-bg :src="$img('commitment-bath')" :alt="__('landing.commitment.photo_alt')" overlay="bg-gradient-to-r from-navy/95 via-navy/85 to-navy/50" parallax="0.05" />
            <div class="relative mx-auto max-w-none px-4 py-20 sm:px-6 sm:py-28 lg:px-12 2xl:px-20">
                <div class="max-w-3xl">
                    <span data-reveal="pop" class="inline-flex size-14 items-center justify-center rounded-2xl bg-gold text-navy"><x-icon name="heart" class="size-7" /></span>
                    <h2 id="commitment-title" data-reveal style="--d:80" class="mt-6 font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.commitment.title'), 2, true) }}</h2>
                    <p data-reveal style="--d:140" class="mt-6 text-lg leading-relaxed text-offwhite/90">{{ __('landing.commitment.p1') }}</p>
                    <p data-reveal style="--d:200" class="mt-5 text-lg leading-relaxed text-offwhite/90">{{ __('landing.commitment.p2') }}</p>
                    <blockquote data-reveal style="--d:260" class="relative mt-9 overflow-hidden rounded-3xl border border-gold/40 bg-navy/60 p-7 pl-8 text-xl leading-relaxed text-offwhite backdrop-blur">
                        <span class="absolute inset-y-0 left-0 w-1.5 bg-gold" aria-hidden="true"></span>
                        <span class="pointer-events-none absolute -right-2 -top-8 font-display text-[9rem] leading-none text-gold/20" aria-hidden="true">”</span>
                        <p class="relative">{{ __('landing.commitment.p3') }}</p>
                    </blockquote>
                    <p data-reveal style="--d:320" class="mt-9 text-lg leading-relaxed text-offwhite/90">{{ __('landing.commitment.p4') }}</p>
                    <p data-reveal style="--d:380" class="mt-8 flex items-center gap-2 text-[15px] text-gold"><x-icon name="sparkles" class="size-5" /> {{ __('landing.commitment.caption') }}</p>
                </div>
            </div>
        </section>

        {{-- Contact Us --}}
        <section id="contact" class="scroll-mt-20 bg-canvas" aria-labelledby="contact-title">
            <div class="mx-auto max-w-none px-4 py-16 sm:px-6 sm:py-24 lg:px-12 2xl:px-20">
                <div class="landing-hero relative overflow-hidden rounded-[2rem] px-5 py-14 text-offwhite shadow-2xl sm:px-10 sm:py-20">
                    <div class="landing-orb pointer-events-none absolute -left-20 -top-20 size-80 rounded-full bg-gold/20 blur-3xl" aria-hidden="true"></div>
                    <div class="relative mx-auto max-w-2xl text-center">
                        <h2 id="contact-title" data-reveal class="font-display text-4xl leading-tight sm:text-5xl">{{ $hl(__('landing.contact.title'), 1, true) }}</h2>
                        <p data-reveal style="--d:100" class="mt-5 text-lg text-offwhite/85">{{ __('landing.contact.intro') }}</p>
                    </div>
                    <ul class="relative mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <li data-reveal="pop" style="--d:100">
                            <a href="mailto:{{ $email }}" data-spot class="landing-card flex h-full flex-col items-center gap-3 rounded-3xl border border-sand bg-surface p-7 text-center text-navy shadow-[var(--shadow-card)]">
                                <x-icon name="mail" class="wm" />
                                <span class="ic inline-flex size-20 items-center justify-center rounded-full bg-navy text-gold"><x-icon name="mail" class="size-10" /></span>
                                <span class="label mb-0">{{ __('landing.contact.email') }}</span>
                                <span class="break-all font-display text-lg font-semibold">{{ $email }}</span>
                            </a>
                        </li>
                        <li data-reveal="pop" style="--d:200">
                            <a href="{{ $telHref }}" data-spot class="landing-card flex h-full flex-col items-center gap-3 rounded-3xl border border-sand bg-surface p-7 text-center text-navy shadow-[var(--shadow-card)]">
                                <x-icon name="phone" class="wm" />
                                <span class="ic inline-flex size-20 items-center justify-center rounded-full bg-navy text-gold"><x-icon name="phone" class="size-10" /></span>
                                <span class="label mb-0">{{ __('landing.contact.phone') }}</span>
                                <span class="font-display text-lg font-semibold">{{ $phone }}</span>
                            </a>
                        </li>
                        <li data-reveal="pop" style="--d:300" class="sm:col-span-2 lg:col-span-1">
                            <a href="{{ route('login') }}" data-spot class="landing-card flex h-full flex-col items-center gap-4 rounded-3xl border border-gold/60 bg-navy p-8 text-center text-offwhite shadow-[var(--shadow-card)]">
                                <x-icon name="sign-in" class="wm" />
                                <span class="ic inline-flex size-20 items-center justify-center rounded-full bg-gold text-navy"><x-icon name="sign-in" class="size-10" /></span>
                                <span class="font-display text-2xl font-semibold text-white">{{ __('landing.contact.staff') }}</span>
                                <span class="text-lg text-offwhite/85">{{ __('landing.contact.staff_text') }}</span>
                                <span class="mt-auto inline-flex items-center gap-2 font-display text-xl font-semibold text-gold">{{ __('landing.sign_in') }} <x-icon name="arrow-right" class="size-6" /></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-navy text-offwhite">
        <div class="mx-auto flex max-w-none flex-col items-center gap-6 px-4 py-10 sm:px-6 md:flex-row md:justify-between lg:px-12 2xl:px-20">
            <x-logo variant="dark" :tagline="false" class="w-28" />
            <div class="flex flex-col items-center gap-2 text-center text-sm text-offwhite/80">
                <p class="text-offwhite/70">{{ __('landing.footer', ['year' => now()->year]) }}</p>
                <p class="flex items-center justify-center gap-2 text-offwhite/70">
                    {{ __('landing.site_by') }}
                    <a href="https://spindesign.com.au" target="_blank" rel="noopener" class="inline-flex opacity-90 hover:opacity-100">
                        <img src="{{ asset('images/spin-logo.png') }}" width="75" height="20" alt="Spin Design" class="h-5 max-h-5 w-auto">
                    </a>
                </p>
            </div>
            <a href="#top" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-offwhite/30 px-4 text-sm font-medium hover:border-gold hover:bg-white/10">
                <x-icon name="arrow-up" class="size-4" /> {{ __('landing.back_to_top') }}
            </a>
        </div>
    </footer>
</body>
</html>
