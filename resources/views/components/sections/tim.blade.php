@php
    $members = [
        [
            'foto' => null,
            'nama' => 'Wildan',
            'role' => 'Frontend Dev',
            'skills' => ['JavaScript', 'TailwindcssV4', 'HTML5'],
            'links' => ['Github' => null, 'Linkid' => null],
        ],
        [
            'foto' => null,
            'nama' => 'Ridho',
            'role' => 'Backend Dev',
            'skills' => ['php', 'laravel11', 'python'],
            'links' => ['Github' => null, 'Linkid' => null],
        ],
        [
            'foto' => null,
            'nama' => 'yazaa',
            'role' => 'OpsDev',
            'skills' => ['docker', 'linux'],
            'links' => ['Github' => null, 'Linkid' => null],
        ],
    ];
@endphp

<section id="tim" class="px-6 mx-auto py-section max-w-site">
    <span data-anim class="eyebrow font-medium motion-safe:animate-fade-up">// tim </span>
    <h1 data-anim class="font-bold text-5xl py-5 motion-safe:animate-fade-up delay-100">Anggota tim<span class="text-accent">.</span></h1>
    <p data-anim class="font-sm text-fg-soft motion-safe:animate-fade-up delay-150">Bersinergi Mencapai Target Bersama.</p>
    <div class="grid grid-cols-[repeat(auto-fit,minmax(16rem,1fr))] mt-10 gap-16">
        @foreach ($members as $member)
            <article data-anim style="animation-delay: {{ $loop->index * 120 }}ms" class="flex flex-col glass p-7 text-center items-center transition hover:translate-y-1 motion-safe:animate-fade-down">
                @if (!empty($member['foto']))
                    <img src="{{ asset($member['foto']) }}" alt="foto {{ $member['nama'] }}"
                        class="object-cover size-24 rounded-full">
                @else
                    <div aria-hidden="true"
                        class="flex size-24 rounded-full items-center justify-center bg-linear-to-br from-avatar-from to-avatar-to">
                        <span class="text-5xl font-bold font-heading" >{{ mb_substr($member['nama'], 0, 1) }}</span>
                    </div>
                @endif
                <h3 class="text-xl mt-5">{{ $member['nama'] }}</h3>
                <p class="mt-1 text-sm text-accent">{{ $member['role'] }}</p>
                <ul class="mt-2 flex flex-wrap justify-center gap-3">
                    @foreach ($member['skills'] as $skill)
                        <li class="tag">{{ $skill }}</li>
                    @endforeach
                </ul>
                <ul class="mt-3 flex gap-2">
                    @foreach ($member['links'] as $label => $url)
                        <li>
                            <a href="{{ $url }}" target="_blank" rel="noopener">{{$label}}</a>
                        </li>
                    @endforeach
                </ul>
            </article>
        @endforeach
    </div>
</section>
