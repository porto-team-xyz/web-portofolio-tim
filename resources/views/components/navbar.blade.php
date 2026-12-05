@php
    $links = [
        ['label'=>'Hero', 'id'=>'hero' ],
        ['label'=>'Tim', 'id'=>'tim' ],
        ['label'=>'Proyek', 'id'=>'proyek' ],
        ['label'=>'Kontak', 'id'=>'kontak' ]
    ]
@endphp

<header data-anim class="sticky top-0 z-50 px-4 pt-4 motion-safe:animate-fade-down">
    <nav class="max-w-site mx-auto flex flex-wrap items-center justify-between gap-x-4 rounded-3xl border border-glass-border bg-glass px-6 py-3 shadow-glass backdrop-blur-glass md:rounded-xl">
        {{-- tittle --}}
        <a href="{{ route('home') }}#home" class="font-heading font-bold text-fg text-xl">CodeUnity<span class="text-accent">.</span></a>

        {{-- navigasi dekstop --}}
        <ul class="hidden items-center gap-8 md:flex">
            @foreach ($links as $link)
                <li>
                    <a href="{{route('home')}}#{{$link['id']}}" data-nav-link="{{$link['id']}}"> {{ $link['label'] }}</a>
                </li>
            @endforeach
        </ul>

        {{-- CTA btn --}}
        <a href="{{ route('home') }}#kontak" class="btn btn-primary hidden md:inline-block font-medium">Hubungi Kami</a>

        {{-- hamburger --}}
        <button id="nav-toggle" type="button" class="group peer cursor-pointer flex size-11 flex-col items-center justify-center gap-0.5 rounded-control border border-glass-border text-fg transition-transform duration-300 aria-expanded:rotate-180 md:hidden">
            <span class="w-6 h-0.5 bg-current rounded-full transition-all duration-300 group-aria-expanded:translate-y-1 group-aria-expanded:rotate-45 motion-reduce: transition-none"></span>
            <span class="w-6 h-0.5 bg-current rounded-full transition-all duration-300 group-aria-expanded:-scale-x-0 group-aria-expanded:opacity-100 reduce: transition-none"></span>
            <span class="w-6 h-0.5 bg-current rounded-full transition-all duration-300 group-aria-expanded:-translate-y-1 group-aria-expanded:-rotate-45 reduce: transition-none"></span>
        </button>

        {{-- navigasi mobile --}}
        <div id="mobile-menu" class="invisible w-full grid grid-rows-[0fr] opacity-0 transition-all trns duration-300 ease-out peer-aria-expanded:grid-rows-[1fr] peer-aria-expanded:opacity-100 peer-aria-expanded:visible md:hidden">
            <div class="overflow-hidden">
                <ul class="flex flex-col gap-1 pb-2 pt-3">
                    @foreach ($links as $link)
                        <li>
                            <a href="{{route('home')}}#{{$link['id']}}" data-nav-link="{{$link['id']}}" class="block p-3 rounded-sm hover:bg-glass">
                                 {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                
                <a href="{{ route('home') }}#kontak" class="block w-full btn btn-primary mt-3 text-center">Hubungi kami</a>
            </div>
        </div>
    </nav>
</header>