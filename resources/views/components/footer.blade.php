@php
    $links = [
        ['label' => 'Hero',   'id' => 'hero'],
        ['label' => 'Tim',    'id' => 'tim'],
        ['label' => 'Proyek', 'id' => 'proyek'],
        ['label' => 'Kontak', 'id' => 'kontak'],
    ];
@endphp

<footer class="mt-section border-t border-glass-border bg-night/60">
    <div class="mx-auto max-w-site px-6 py-12">

        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Brand --}}
            <div>
                <a href="{{ route('home') }}#home" class="font-heading text-xl font-bold text-fg">
                    CodeUnity<span class="text-accent">.</span>
                </a>
                <p class="mt-3 text-sm text-fg-muted">[Tagline singkat tim.]</p>
            </div>

            {{-- Navigasi --}}
            <div>
                <h3 class="font-heading text-sm text-fg">Navigasi</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($links as $link)
                        <li><a href="{{ route('home') }}#{{ $link['id'] }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h3 class="font-heading text-sm text-fg">Kontak</h3>
                <ul class="mt-3 space-y-2 text-sm text-fg-muted">
                    <li>[email@codeunity.com]</li>
                    <li>[+62 xxx-xxxx-xxxx]</li>
                </ul>
            </div>

            {{-- Sosial --}}
            <div>
                <h3 class="font-heading text-sm text-fg">Sosial</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="#" target="_blank" rel="noopener">GitHub</a></li>
                    <li><a href="#" target="_blank" rel="noopener">Instagram</a></li>
                    <li><a href="#" target="_blank" rel="noopener">LinkedIn</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-8 border-t border-glass-border pt-5 text-sm text-fg-muted">
            © {{ date('Y') }} CodeUnity. Semua hak dilindungi.
        </div>
    </div>
</footer>