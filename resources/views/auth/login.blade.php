<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lovebirds Login</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ smart_asset('Admin_Login/style.css') }}">


</head>

<body>

    <!-- Swiper Background -->
    <div class="swiper bg-swiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide swiper-lazy"
                style="background-image: url('{{ smart_asset('Admin_Login/images/background/bg1.jpg') }}')"></div>
            <div class="swiper-slide swiper-lazy"
                style="background-image: url('{{ smart_asset('Admin_Login/images/background/bg2.jpg') }}')"></div>
            <div class="swiper-slide swiper-lazy"
                style="background-image: url('{{ smart_asset('Admin_Login/images/background/bg3.jpg') }}')"></div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-container">

        <div class="login-container">
            <img src="{{ smart_asset('Admin_Login/images/flower.jpg') }}" alt="Flower Top Right"
                class="flower-decor top-right">
            <img src="{{ smart_asset('Admin_Login/images/flower.jpg') }}" alt="Flower Bottom Left"
                class="flower-decor bottom-left">
            <!-- Left Panel -->
            <div class="left-panel">
                <div class="left-image-wrapper">
                    <img src="{{ smart_asset('Admin_Login/images/logo smb.png') }}" alt="Slide">
                    <div class="left-caption">
                        <strong>SEKOLAH MINGGU BUDDHA MAITREYA</strong><br>
                        VIHARA PUTRA MAITREYA
                        <br>
                        JAMBI
                    </div>
                </div>
            </div>

            <!-- Right Panel -->
            <div class="right-panel">
                <div class="login-box">
                    <h4 class="text-center mb-4">
                        <span class="stroke-white">Welcome to</span>
                        <strong class="stroke-red">SMB VPM</strong>
                    </h4>
                    <form method="POST" action="{{ route('login.submit') }}">
                        @csrf
                        <div class="form-floating-custom mb-3">
                            <input type="text" id="username" name="username" class="form-control-custom" placeholder=" "
                                required>
                            <label for="username">Username </label>
                        </div>

                        <div class="form-floating-custom mb-3">
                            <input type="password" id="password" name="password" class="form-control-custom"
                                placeholder=" " required>
                            <label for="password">Password</label>
                        </div>
                        <div class="mb-3 text-end">
                            <a href="#" style="font-size: 0.85em;">Forgot password?</a>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark">Sign in</button>
                        </div>
                        <hr>
                        <div class="text-center">
                            <button class="btn btn-outline-danger w-100 mb-2">
                                <img src="https://www.svgrepo.com/show/355037/google.svg" alt="Google" width="20">
                                Sign in with Google
                            </button>
                            <p style="font-size: 0.9rem;">New Lovebirds? <a href="#">Create Account</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new Swiper('.bg-swiper', {
                effect: 'fade',
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false
                },
                allowTouchMove: false,

                // Lazy loading aktif
                lazy: {
                    loadPrevNext: true,
                    loadOnTransitionStart: true,
                },
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('status'))
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: '{{ session('status') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
</body>

</html>