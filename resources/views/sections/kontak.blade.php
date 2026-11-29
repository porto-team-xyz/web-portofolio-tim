<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3faf5;
        }

        .contact-section {
            min-height: 100vh;
            padding: 70px 0;
        }

        .contact-label {
            color: #238653;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .contact-section h2 {
            color: #174d34;
        }

        .contact-info {
            background: linear-gradient(145deg, #176b43, #10452f);
            color: white;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        .contact-info p {
            color: #d8eee1;
        }

        .contact-icon {
            width: 45px;
            height: 45px;
            min-width: 45px;
            border-radius: 12px;
            background: rgba(255, 255, 255, .15);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
        }

        .contact-decoration {
            position: absolute;
            right: -20px;
            bottom: -45px;
            font-size: 180px;
            color: rgba(255, 255, 255, .06);
        }

        .contact-form {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(25, 80, 48, .07);
        }

        .contact-form h3 {
            color: #174d34;
        }

        .contact-form .form-control {
            padding: 13px 15px;
            border-radius: 10px;
            border: 1px solid #dce8df;
        }

        .contact-form .form-control:focus {
            border-color: #238653;
            box-shadow: 0 0 0 .2rem rgba(35, 134, 83, .12);
        }

        .btn-contact {
            background: #176b43;
            color: white;
            border-radius: 10px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-contact:hover {
            background: #10452f;
            color: white;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .contact-section {
                padding: 40px 0;
            }
        }
    </style>
</head>

<body>

    <section id="kontak" class="contact-section">
        <div class="container">

            <div class="text-center mb-5">
                <span class="contact-label">CONTACT US</span>
                <h2 class="fw-bold mt-2">Hubungi Kami</h2>
                <p class="text-muted">
                    Punya pertanyaan atau ingin bekerja sama?
                    Kirimkan pesan kepada kami.
                </p>
            </div>

            <div class="row g-4 align-items-stretch">

                <!-- Informasi Kontak -->
                <div class="col-lg-5">
                    <div class="contact-info h-100 p-4 p-lg-5">

                        <h3 class="fw-bold mb-3">Mari Terhubung!</h3>

                        <p class="mb-5">
                            Kami siap mendengarkan pertanyaan, saran,
                            dan masukan dari Anda.
                        </p>

                        <div class="d-flex gap-3 mb-4">
                            <div class="contact-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Email</h6>
                                <p class="mb-0">info@example.com</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mb-4">
                            <div class="contact-icon">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Telepon</h6>
                                <p class="mb-0">+62 812-3456-7890</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <div class="contact-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Lokasi</h6>
                                <p class="mb-0">Indonesia</p>
                            </div>
                        </div>

                        <div class="contact-decoration">
                            <i class="bi bi-chat-dots"></i>
                        </div>

                    </div>
                </div>

                <!-- Form Kontak -->
                <div class="col-lg-7">
                    <div class="contact-form h-100 p-4 p-lg-5">

                        <h3 class="fw-bold mb-2">
                            Kirim Pesan kepada Kami
                        </h3>

                        <p class="text-muted mb-4">
                            Isi formulir berikut untuk menghubungi kami.
                        </p>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-circle me-2"></i>
                                {{ session('error') }}

                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('kontak.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="nama" class="form-label fw-semibold">
                                    Nama Lengkap
                                </label>

                                <input type="text" name="nama" id="nama"
                                    class="form-control @error('nama') is-invalid @enderror"
                                    placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" required>

                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    Alamat Email
                                </label>

                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="contoh@email.com" value="{{ old('email') }}" required>

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="pesan" class="form-label fw-semibold">
                                    Pesan Anda
                                </label>

                                <textarea name="pesan" id="pesan" rows="5" minlength="10"
                                    class="form-control @error('pesan') is-invalid @enderror" placeholder="Tuliskan pesan Anda di sini..." required>{{ old('pesan') }}</textarea>

                                <div class="d-flex justify-content-between">
                                    @error('pesan')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @else
                                        <small class="text-muted">Minimal 10 karakter</small>
                                    @enderror

                                    <small class="text-muted">
                                        <span id="charCount">0</span> karakter
                                    </small>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-contact w-100 py-3">
                                <i class="bi bi-send-fill me-2"></i>
                                Kirim Pesan
                            </button>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pesan = document.getElementById('pesan');
            const charCount = document.getElementById('charCount');

            if (pesan && charCount) {
                function updateCount() {
                    charCount.textContent = pesan.value.length;
                }

                updateCount();
                pesan.addEventListener('input', updateCount);
            }
        });
    </script>

</body>

</html>
