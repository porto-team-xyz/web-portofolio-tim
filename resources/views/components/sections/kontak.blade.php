@php
    $contacts = [
        [
            'label' => 'Email',
            'value' => 'info@example.com',
            'path' => 'M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm18 2-10 7L2 6',
        ],
        [
            'label' => 'Telepon',
            'value' => '+62 812-3456-7890',
            'path' => 'M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z',
        ],
        [
            'label' => 'Lokasi',
            'value' => 'Indonesia',
            'path' => 'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0zM12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z',
        ],
    ];
@endphp

<section id="kontak" class="px-6 mx-auto py-section max-w-site">
    <span data-anim class="eyebrow font-medium motion-safe:animate-fade-up">// kontak </span>
    <h1 data-anim class="font-bold text-5xl py-5 motion-safe:animate-fade-up delay-100">Hubungi kami<span
            class="text-accent">.</span></h1>
    <p data-anim class="font-sm text-fg-soft motion-safe:animate-fade-up delay-150">Punya pertanyaan atau ingin bekerja
        sama? Kirimkan pesan kepada kami.</p>

    <div class="grid grid-cols-1 lg:grid-cols-5 mt-10 gap-8">

        <aside data-anim style="animation-delay: 0ms"
            class="relative overflow-hidden glass p-7 lg:col-span-2 motion-safe:animate-fade-down">
            <h3 class="text-2xl font-bold">Mari terhubung!</h3>
            <p class="mt-3 text-fg-soft">Kami siap mendengarkan pertanyaan, saran, dan masukan dari Anda.</p>

            <ul class="mt-8 flex flex-col gap-5">
                @foreach ($contacts as $contact)
                    <li class="flex items-center gap-4">
                        <span
                            class="flex size-11 shrink-0 items-center justify-center rounded-control border border-glass-border bg-glass-soft text-accent">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="{{ $contact['path'] }}" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm font-medium text-fg">{{ $contact['label'] }}</p>
                            <p class="text-sm text-fg-soft">{{ $contact['value'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            <svg class="pointer-events-none absolute -right-6 -bottom-8 size-44 text-fg opacity-5" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                <path d="M8 10h.01M12 10h.01M16 10h.01" />
            </svg>
        </aside>

        <div data-anim style="animation-delay: 120ms" class="glass p-7 lg:col-span-3 motion-safe:animate-fade-down">
            <h3 class="text-2xl font-bold">Kirim pesan kepada kami</h3>
            <p class="mt-2 text-fg-soft">Isi formulir berikut untuk menghubungi kami.</p>

            @if (session('success'))
                <div role="alert"
                    class="mt-6 flex items-start justify-between gap-3 rounded-control border border-accent/40 bg-accent/10 p-4 text-sm text-accent">
                    <span>{{ session('success') }}</span>
                    <button type="button" aria-label="Tutup notifikasi" class="cursor-pointer leading-none"
                        onclick="this.closest('[role=alert]').remove()">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div role="alert"
                    class="mt-6 flex items-start justify-between gap-3 rounded-control border border-red-400/40 bg-red-400/10 p-4 text-sm text-red-300">
                    <span>{{ session('error') }}</span>
                    <button type="button" aria-label="Tutup notifikasi" class="cursor-pointer leading-none"
                        onclick="this.closest('[role=alert]').remove()">&times;</button>
                </div>
            @endif

            <form action="{{ route('kontak.store') }}" method="POST" class="mt-6 flex flex-col gap-5">
                @csrf

                <div>
                    <label for="nama" class="mb-2 block text-sm font-medium text-fg-soft">Nama lengkap</label>
                    <input type="text" name="nama" id="nama" placeholder="Masukkan nama lengkap"
                        value="{{ old('nama') }}" required
                        class="placeholder:text-fg-muted @error('nama') border-red-400 @enderror">
                    @error('nama')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-fg-soft">Alamat email</label>
                    <input type="email" name="email" id="email" placeholder="contoh@email.com"
                        value="{{ old('email') }}" required
                        class="placeholder:text-fg-muted @error('email') border-red-400 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="pesan" class="mb-2 block text-sm font-medium text-fg-soft">Pesan Anda</label>
                    <textarea name="pesan" id="pesan" rows="5" minlength="10" placeholder="Tuliskan pesan Anda di sini..."
                        required oninput="document.getElementById('charCount').textContent = this.value.length"
                        class="resize-y placeholder:text-fg-muted @error('pesan') border-red-400 @enderror">{{ old('pesan') }}</textarea>

                    <div class="mt-1 flex justify-between text-xs">
                        @error('pesan')
                            <p class="text-red-400">{{ $message }}</p>
                        @else
                            <p class="text-fg-muted">Minimal 10 karakter</p>
                        @enderror
                        <p class="text-fg-muted"><span id="charCount">{{ mb_strlen(old('pesan', '')) }}</span> karakter
                        </p>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full text-center">
                    <svg class="mr-2 -mt-0.5 inline size-4 align-middle" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="m22 2-7 20-4-9-9-4zM22 2 11 13" />
                    </svg>
                    Kirim pesan
                </button>
            </form>
        </div>
    </div>
</section>