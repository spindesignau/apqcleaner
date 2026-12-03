@php
    $img = fn (string $name) => asset('images/about/'.$name.'.jpg');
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
                <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-offwhite px-4 text-sm font-bold text-navy hover:bg-white sm:px-5">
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
        {{-- About Us --}}
        <section id="about" class="relative scroll-mt-20 overflow-hidden bg-navy text-offwhite" aria-labelledby="about-title">
            <div class="landing-orb pointer-events-none absolute -top-32 -left-32 size-[28rem] rounded-full bg-sage/20 blur-3xl" aria-hidden="true"></div>
            <div class="landing-orb pointer-events-none absolute -right-24 bottom-0 size-[24rem] rounded-full bg-navy-500/40 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-28">
                <div>
                    <h1 id="about-title" data-reveal class="font-display text-5xl leading-tight sm:text-6xl">{{ __('landing.about.title') }}</h1>
                    <p data-reveal style="--d:120" class="mt-6 text-xl leading-relaxed text-offwhite sm:text-2xl sm:leading-relaxed">{{ __('landing.about.p1') }}</p>
                    <p data-reveal style="--d:220" class="mt-5 text-lg leading-relaxed text-offwhite/80">{{ __('landing.about.p2') }}</p>
                    <ul data-reveal style="--d:320" class="mt-8 flex flex-wrap gap-3">
                        <li class="inline-flex items-center gap-2 rounded-full border border-offwhite/20 bg-white/5 px-4 py-2 text-[15px]">
                            <x-icon name="calendar" class="size-5 text-sage" /> {{ __('landing.about.established') }}
                        </li>
                        <li class="inline-flex items-center gap-2 rounded-full border border-offwhite/20 bg-white/5 px-4 py-2 text-[15px]">
                            <x-icon name="heart" class="size-5 text-sage" /> {{ __('landing.about.trusted') }}
                        </li>
                    </ul>
                </div>
                <figure data-reveal="zoom" style="--d:150" class="landing-photo">
                    <div class="group overflow-hidden rounded-3xl shadow-2xl ring-1 ring-white/10">
                        <img src="{{ $img('team') }}" width="1400" height="1050" alt="{{ __('landing.about.photo_alt') }}" fetchpriority="high"
                             class="aspect-[4/3] w-full object-cover transition-transform duration-[900ms] ease-out group-hover:scale-105">
                    </div>
                    <figcaption class="mt-4 flex items-center gap-2 text-[15px] text-sage">
                        <x-icon name="sparkles" class="size-5" /> {{ __('landing.about.caption') }}
                    </figcaption>
                </figure>
            </div>
        </section>

        {{-- Our Team --}}
        <section id="team" class="scroll-mt-20 bg-canvas" aria-labelledby="team-title">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-2 lg:gap-16 lg:px-8">
                <div>
                    <h2 id="team-title" data-reveal class="font-display text-4xl leading-tight sm:text-5xl">{{ __('landing.team.title') }}</h2>
                    <p data-reveal style="--d:100" class="mt-6 text-lg leading-relaxed text-navy-500">{{ __('landing.team.p1') }}</p>
                    <p data-reveal style="--d:180" class="mt-5 text-lg leading-relaxed text-navy-500">{{ __('landing.team.p2') }}</p>
                    <ol data-reveal style="--d:260" class="mt-8 grid gap-3 sm:grid-cols-3">
                        @foreach ([['users', 'step1'], ['cap', 'step2'], ['shield', 'step3']] as $i => [$icon, $key])
                            <li class="flex items-center gap-3 rounded-2xl border border-sand bg-surface px-4 py-3 shadow-[var(--shadow-card)]">
                                <span class="inline-flex size-10 items-center justify-center rounded-full bg-sage-50 text-sage-700"><x-icon :name="$icon" class="size-5" /></span>
                                <span class="font-display font-semibold">{{ __('landing.team.'.$key) }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
                <figure>
                    <div class="grid grid-cols-2 gap-4">
                        <div data-reveal="up" style="--d:100" class="group overflow-hidden rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('team-window') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.team.photo1_alt') }}"
                                 class="aspect-[4/5] w-full object-cover transition-transform duration-[900ms] ease-out group-hover:scale-105">
                        </div>
                        <div data-reveal="up" style="--d:250" class="group mt-10 overflow-hidden rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('team-kitchen') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.team.photo2_alt') }}"
                                 class="aspect-[4/5] w-full object-cover transition-transform duration-[900ms] ease-out group-hover:scale-105">
                        </div>
                    </div>
                    <figcaption data-reveal style="--d:300" class="mt-5 flex items-center gap-2 text-[15px] text-sage-700">
                        <x-icon name="sparkles" class="size-5" /> {{ __('landing.team.caption') }}
                    </figcaption>
                </figure>
            </div>
        </section>

        {{-- Our Approach --}}
        <section id="approach" class="scroll-mt-20 bg-surface" aria-labelledby="approach-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <h2 id="approach-title" data-reveal class="font-display text-4xl leading-tight sm:text-5xl">{{ __('landing.approach.title') }}</h2>
                    <p data-reveal style="--d:100" class="mt-6 text-lg leading-relaxed text-navy-500">{{ __('landing.approach.p1') }}</p>
                    <p data-reveal style="--d:180" class="mt-5 font-display text-xl font-semibold">{{ __('landing.approach.p2') }}</p>
                </div>

                <ul class="mx-auto mt-10 grid max-w-5xl gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([['sparkles', 'pillar1'], ['lock', 'pillar2'], ['user', 'pillar3'], ['badge', 'pillar4']] as $i => [$icon, $key])
                        <li data-reveal style="--d:{{ 100 + $i * 90 }}" class="card flex flex-col items-center gap-3 text-center">
                            <span class="inline-flex size-12 items-center justify-center rounded-full bg-navy text-offwhite"><x-icon :name="$icon" class="size-6" /></span>
                            <span class="font-display font-semibold">{{ __('landing.approach.'.$key) }}</span>
                        </li>
                    @endforeach
                </ul>

                <figure class="mx-auto mt-14 max-w-4xl">
                    <div class="grid grid-cols-2 gap-4">
                        <div data-reveal="up" class="group overflow-hidden rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('detail-mirror') }}" width="1050" height="1400" loading="lazy" alt="{{ __('landing.approach.photo1_alt') }}"
                                 class="aspect-[3/4] w-full object-cover transition-transform duration-[900ms] ease-out group-hover:scale-105">
                        </div>
                        <div data-reveal="up" style="--d:150" class="group overflow-hidden rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('detail-window') }}" width="1050" height="1400" loading="lazy" alt="{{ __('landing.approach.photo2_alt') }}"
                                 class="aspect-[3/4] w-full object-cover transition-transform duration-[900ms] ease-out group-hover:scale-105">
                        </div>
                        <div data-reveal="up" style="--d:100" class="group col-span-2 overflow-hidden rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('detail-piano') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.approach.photo3_alt') }}"
                                 class="aspect-[16/10] w-full object-cover object-[center_35%] transition-transform duration-[900ms] ease-out group-hover:scale-105">
                        </div>
                    </div>
                    <figcaption data-reveal class="mt-5 flex items-center justify-center gap-2 text-center text-[15px] text-sage-700">
                        <x-icon name="sparkles" class="size-5" /> {{ __('landing.approach.caption') }}
                    </figcaption>
                </figure>
            </div>
        </section>

        {{-- Our Philosophy --}}
        <section id="philosophy" class="scroll-mt-20 bg-canvas" aria-labelledby="philosophy-title">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-2 lg:gap-16 lg:px-8">
                <figure class="order-2 lg:order-1">
                    <div class="grid grid-cols-2 gap-4">
                        <div data-reveal="up" class="group overflow-hidden rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('home-shelf') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.philosophy.photo1_alt') }}"
                                 class="aspect-[4/3] w-full object-cover transition-transform duration-[900ms] ease-out group-hover:scale-105">
                        </div>
                        <div data-reveal="up" style="--d:150" class="group overflow-hidden rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('home-lamp') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.philosophy.photo2_alt') }}"
                                 class="aspect-[4/3] w-full object-cover transition-transform duration-[900ms] ease-out group-hover:scale-105">
                        </div>
                        <div data-reveal="up" style="--d:100" class="group col-span-2 overflow-hidden rounded-3xl shadow-[var(--shadow-card)]">
                            <img src="{{ $img('home-tap') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.philosophy.photo3_alt') }}"
                                 class="aspect-[16/10] w-full object-cover transition-transform duration-[900ms] ease-out group-hover:scale-105">
                        </div>
                    </div>
                    <figcaption data-reveal class="mt-5 flex items-center gap-2 text-[15px] text-sage-700">
                        <x-icon name="sparkles" class="size-5" /> {{ __('landing.philosophy.caption') }}
                    </figcaption>
                </figure>
                <div class="order-1 lg:order-2">
                    <span data-reveal class="inline-flex size-14 items-center justify-center rounded-2xl bg-navy text-offwhite"><x-icon name="home" class="size-7" /></span>
                    <h2 id="philosophy-title" data-reveal style="--d:80" class="mt-6 font-display text-4xl leading-tight sm:text-5xl">{{ __('landing.philosophy.title') }}</h2>
                    <p data-reveal style="--d:160" class="mt-6 text-lg leading-relaxed text-navy-500">{{ __('landing.philosophy.p1') }}</p>
                    <p data-reveal style="--d:240" class="mt-5 text-lg leading-relaxed text-navy-500">{{ __('landing.philosophy.p2') }}</p>
                    <ul data-reveal style="--d:320" class="mt-8 grid grid-cols-2 gap-3">
                        @foreach ([['key', 'value1'], ['lock', 'value2'], ['clock', 'value3'], ['search', 'value4']] as [$icon, $key])
                            <li class="flex items-center gap-3 rounded-2xl border border-sand bg-surface px-4 py-3">
                                <span class="inline-flex size-10 items-center justify-center rounded-full bg-sage-50 text-sage-700"><x-icon :name="$icon" class="size-5" /></span>
                                <span class="font-medium">{{ __('landing.philosophy.'.$key) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- Our Commitment --}}
        <section id="commitment" class="relative scroll-mt-20 overflow-hidden bg-navy text-offwhite" aria-labelledby="commitment-title">
            <div class="landing-orb pointer-events-none absolute -right-32 -top-32 size-[26rem] rounded-full bg-sage/20 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-7xl items-start gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-5 lg:gap-16 lg:px-8">
                <div class="lg:col-span-3">
                    <span data-reveal class="inline-flex size-14 items-center justify-center rounded-2xl bg-white/10 text-sage"><x-icon name="heart" class="size-7" /></span>
                    <h2 id="commitment-title" data-reveal style="--d:80" class="mt-6 font-display text-4xl leading-tight sm:text-5xl">{{ __('landing.commitment.title') }}</h2>
                    <p data-reveal style="--d:140" class="mt-6 text-lg leading-relaxed text-offwhite/85">{{ __('landing.commitment.p1') }}</p>
                    <p data-reveal style="--d:200" class="mt-5 text-lg leading-relaxed text-offwhite/85">{{ __('landing.commitment.p2') }}</p>
                    <p data-reveal style="--d:260" class="mt-8 border-l-4 border-sage pl-5 text-xl leading-relaxed text-offwhite">{{ __('landing.commitment.p3') }}</p>
                    <p data-reveal style="--d:320" class="mt-8 text-lg leading-relaxed text-offwhite/85">{{ __('landing.commitment.p4') }}</p>
                </div>
                <figure data-reveal="zoom" style="--d:150" class="lg:col-span-2">
                    <div class="group overflow-hidden rounded-3xl shadow-2xl ring-1 ring-white/10">
                        <img src="{{ $img('commitment-bath') }}" width="1400" height="1050" loading="lazy" alt="{{ __('landing.commitment.photo_alt') }}"
                             class="aspect-[4/5] w-full object-cover transition-transform duration-[900ms] ease-out group-hover:scale-105">
                    </div>
                    <figcaption class="mt-4 flex items-center gap-2 text-[15px] text-sage">
                        <x-icon name="sparkles" class="size-5" /> {{ __('landing.commitment.caption') }}
                    </figcaption>
                </figure>
            </div>
        </section>

        {{-- Contact Us --}}
        <section id="contact" class="scroll-mt-20 bg-canvas" aria-labelledby="contact-title">
            <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 id="contact-title" data-reveal class="font-display text-4xl leading-tight sm:text-5xl">{{ __('landing.contact.title') }}</h2>
                    <p data-reveal style="--d:100" class="mt-5 text-lg text-navy-500">{{ __('landing.contact.intro') }}</p>
                </div>
                <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-{{ $phone ? 3 : 2 }}">
                    <li data-reveal style="--d:100">
                        <a href="mailto:{{ $email }}" class="card flex h-full flex-col items-center gap-3 text-center hover:border-sage">
                            <span class="inline-flex size-14 items-center justify-center rounded-full bg-navy text-offwhite"><x-icon name="mail" class="size-6" /></span>
                            <span class="label mb-0">{{ __('landing.contact.email') }}</span>
                            <span class="break-all font-display text-lg font-semibold">{{ $email }}</span>
                        </a>
                    </li>
                    @if ($phone)
                        <li data-reveal style="--d:200">
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="card flex h-full flex-col items-center gap-3 text-center hover:border-sage">
                                <span class="inline-flex size-14 items-center justify-center rounded-full bg-navy text-offwhite"><x-icon name="phone" class="size-6" /></span>
                                <span class="label mb-0">{{ __('landing.contact.phone') }}</span>
                                <span class="font-display text-lg font-semibold">{{ $phone }}</span>
                            </a>
                        </li>
                    @endif
                    <li data-reveal style="--d:{{ $phone ? 300 : 200 }}">
                        <a href="{{ route('login') }}" class="card flex h-full flex-col items-center gap-3 text-center hover:border-sage">
                            <span class="inline-flex size-14 items-center justify-center rounded-full bg-sage-50 text-sage-700"><x-icon name="sign-in" class="size-6" /></span>
                            <span class="label mb-0">{{ __('landing.contact.staff') }}</span>
                            <span class="text-[15px] text-navy-500">{{ __('landing.contact.staff_text') }}</span>
                            <span class="mt-auto inline-flex items-center gap-2 font-display font-semibold">{{ __('landing.sign_in') }} <x-icon name="arrow-right" class="size-5" /></span>
                        </a>
                    </li>
                </ul>
            </div>
        </section>
    </main>

    <footer class="bg-navy text-offwhite">
        <div class="mx-auto flex max-w-7xl flex-col items-center gap-6 px-4 py-10 sm:px-6 md:flex-row md:justify-between lg:px-8">
            <x-logo variant="dark" :tagline="false" class="w-28" />
            <p class="text-center text-sm text-offwhite/70">{{ __('landing.footer', ['year' => now()->year]) }}</p>
            <a href="#about" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-offwhite/30 px-4 text-sm font-medium hover:bg-white/10">
                <x-icon name="arrow-up" class="size-4" /> {{ __('landing.back_to_top') }}
            </a>
        </div>
    </footer>
</body>
</html>
