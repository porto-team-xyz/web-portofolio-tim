@php
    $projects = [
        [
            'name'        => 'Jumpa Camat',
            'description' => 'Menyelesaikan masalah kesulitan dalam melihat sebuah informasi yang di buat oleh pegawai internal untuk masyarakat',
            'members'     => ['wildan'],              // proyek individu
            'tech'        => ['tailwindcssV4', 'HTML5', 'Vanila JS'],
            'image'       => 'assets/img/project-wildan.webp',
            'demo'        => '#',
            'source'      => '#',
        ],
        [
            'name'        => 'Nama Proyek 2',
            'description' => 'Masalah yang diselesaikan dan hasilnya dalam satu atau dua kalimat.',
            'members'     => ['ridho'],
            'tech'        => ['PHP', 'Mysql'],
            'image'       => null,
            'demo'        => '#',
            'source'      => null,
        ],
        [
            'name'        => 'Nama Proyek 2',
            'description' => 'Masalah yang diselesaikan dan hasilnya dalam satu atau dua kalimat.',
            'members'     => ['yaza'],
            'tech'        => ['PHP', 'Mysql'],
            'image'       => null,
            'demo'        => '#',
            'source'      => null,
        ],
        [
            'name'        => 'Nama Proyek 3',
            'description' => 'Proyek kolaborasi yang menggabungkan keahlian seluruh anggota.',
            'members'     => ['wildan', 'ridho', 'yaza'], // proyek tim
            'tech'        => ['Laravel', 'Tailwind', 'Figma'],
            'image'       => null,
            'demo'        => '#',
            'source'      => '#',
        ],
    ];

 // Tombol filter anggota dibuat otomatis dari semua nama yang muncul
    $filters = array_values(array_unique(array_merge(...array_column($projects, 'members'))));

    // Tombol "Proyek Tim" hanya muncul kalau memang ada proyek dengan lebih dari satu anggota
    $hasTeamProject = collect($projects)->contains(fn ($p) => count($p['members']) > 1);
@endphp

<section id="proyek" class="mx-auto max-w-site px-6 pb-section">

    <span data-anim class="eyebrow motion-safe:animate-fade-up">// proyek</span>
    <h2 data-anim class="mt-2 text-3xl font-bold sm:text-h2 motion-safe:animate-fade-up [animation-delay:100ms]">
        Karya yang Sudah Kami Bangun
    </h2>
    <p data-anim class="mt-3 max-w-xl text-fg-muted motion-safe:animate-fade-up [animation-delay:200ms]">
        Pilih nama anggota untuk melihat proyek yang pernah dikerjakannya.
    </p>

    {{-- Tombol filter --}}
    <div class="mt-8 flex flex-wrap gap-3">
        <button type="button" data-filter="all" aria-pressed="true"
                class="btn btn-primary cursor-pointer px-5 py-2">Semua</button>

        @foreach ($filters as $name)
            <button type="button" data-filter="{{ $name }}" aria-pressed="false"
                    class="btn btn-ghost cursor-pointer px-5 py-2">{{ $name }}</button>
        @endforeach

        @if ($hasTeamProject)
            <button type="button" data-filter="@tim" aria-pressed="false"
                    class="btn btn-ghost cursor-pointer px-5 py-2">Proyek Tim</button>
        @endif
    </div>

    {{-- Daftar kartu: 3 kolom, satu baris per halaman --}}
    <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
        @foreach ($projects as $project)
            <article data-anim
                     data-members="{{ implode('|', $project['members']) }}"
                     data-team="{{ count($project['members']) > 1 ? 'true' : 'false' }}"
                     class="{{ $loop->index >= 3 ? 'hidden' : '' }} glass overflow-hidden transition duration-300 hover:-translate-y-1 hover:border-accent/40 motion-safe:animate-fade-up motion-reduce:transition-none">

                @if (!empty($project['image']))
                    <img src="{{ asset($project['image']) }}" alt="Tampilan {{ $project['name'] }}"
                         width="640" height="400" loading="lazy"
                         class="aspect-video w-full object-cover">
                @else
                    <div class="flex aspect-video items-center justify-center bg-linear-to-br from-avatar-from to-avatar-to font-mono text-sm text-fg-soft"
                         aria-hidden="true">
                        [Screenshot proyek]
                    </div>
                @endif

                <div class="p-6">
                    <h3 class="text-h3">{{ $project['name'] }}</h3>
                    <p class="mt-2 text-fg-muted">{{ $project['description'] }}</p>

                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach ($project['tech'] as $tech)
                            <li class="tag">{{ $tech }}</li>
                        @endforeach
                    </ul>

                    <div class="mt-5 flex items-center gap-3 border-t border-glass-border pt-4">
                        <ul class="flex -space-x-2">
                            @foreach ($project['members'] as $member)
                                <li class="flex size-8 items-center justify-center rounded-full border-2 border-night bg-linear-to-br from-avatar-from to-avatar-to font-heading text-xs font-bold"
                                    title="{{ $member }}">
                                    {{ mb_substr($member, -1) }}
                                </li>
                            @endforeach
                        </ul>
                        <p class="text-sm text-fg-muted">
                            {{ count($project['members']) > 1 ? 'Proyek tim' : $project['members'][0] }}
                        </p>
                    </div>

                    <div class="mt-4 flex gap-5 text-sm">
                        @if ($project['demo'])
                            <a href="{{ $project['demo'] }}" target="_blank" rel="noopener" class="text-accent">Live Demo →</a>
                        @endif
                        @if ($project['source'])
                            <a href="{{ $project['source'] }}" target="_blank" rel="noopener">Source Code</a>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    {{-- Pagination: muncul otomatis kalau hasil filter lebih dari 3 --}}
    <div id="project-pager" class="mt-8" hidden>
        <div class="flex items-center justify-center gap-4">
            <button id="project-prev" type="button" aria-label="Halaman sebelumnya"
                    class="inline-flex size-11 cursor-pointer items-center justify-center rounded-control border border-glass-border bg-glass text-fg transition hover:text-accent disabled:pointer-events-none disabled:opacity-40">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <span id="project-page" class="font-mono text-sm text-fg-muted" aria-live="polite">1 / 1</span>

            <button id="project-next" type="button" aria-label="Halaman berikutnya"
                    class="inline-flex size-11 cursor-pointer items-center justify-center rounded-control border border-glass-border bg-glass text-fg transition hover:text-accent disabled:pointer-events-none disabled:opacity-40">
                <svg class="size-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>
</section>