<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>@yield('title')</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <!-- Google Fonts Roboto -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playwrite+HU:wght@100..400&family=Playwrite+IS:wght@100..400&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <!-- MDB icon -->
    <link rel="icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mdb.min.css') }}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playwrite+HU:wght@100..400&family=Playwrite+IS:wght@100..400&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg fixed-top"
            style=" background: rgba(0, 0, 0, 0.2);
                backdrop-filter: blur(10px);">
            <div class="container-fluid">
                <a class="navbar-brand me-2" href="/">
                    <img src="{{ asset('img/favicon.ico') }}" alt="Octopyder Logo" loading="lazy"
                        style="margin-top: -1px;" />
                </a>
                <a class="navbar-brand text-light" href="/">Apex Tech</a>
                <button data-mdb-collapse-init class="navbar-toggler" type="button"
                    data-mdb-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse justify-content-center" id="navbarNavAltMarkup">
                    <div class="navbar-nav">
                        <a class="nav-link text-light" aria-current="page" href="/">Home</a>
                        <a class="nav-link text-light" href="/">Services</a>
                        <a class="nav-link text-light" href="/">Contact Us</a>
                        <a class="nav-link text-light" href="/">Career</a>
                    </div>
                </div>

                <!-- Dark/Light Theme Switch -->
                <div class="d-flex align-items-center gap-3">
                    <a class="nav-link text-light" id="fullscreen-btn">
                        <i class="fas fa-expand"></i>
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <div class="content home-section">
        @if (session('success'))
            <div class="position-fixed top-50 start-50 translate-middle z-3" style="min-width: 300px;"
                id="success-alert">
                <div class="alert alert-success alert-dismissible fade show text-center shadow" role="alert">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="position-fixed top-50 start-50 translate-middle z-3" style="min-width: 300px;" id="error-alert">
                <div class="alert alert-danger alert-dismissible fade show text-center shadow" role="alert">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <script>
            // Auto-dismiss alerts after 3 seconds
            setTimeout(() => {
                const successAlert = document.getElementById('success-alert');
                const errorAlert = document.getElementById('error-alert');

                if (successAlert) successAlert.remove();
                if (errorAlert) errorAlert.remove();
            }, 3000);
        </script>


        @yield('content')
    </div>



    <script>
        const fullscreenBtn = document.getElementById('fullscreen-btn');

        // Check localStorage on page load
        window.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('isFullscreen') === 'true') {
                fullscreenBtn.innerHTML = '<i class="fas fa-compress"></i>';
            } else {
                fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
            }
        });

        fullscreenBtn.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().then(() => {
                    fullscreenBtn.innerHTML = '<i class="fas fa-compress"></i>';
                    localStorage.setItem('isFullscreen', 'true');
                }).catch(err => {
                    console.error(`Error attempting to enable full-screen mode: ${err.message}`);
                });
            } else {
                document.exitFullscreen().then(() => {
                    fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
                    localStorage.setItem('isFullscreen', 'false');
                }).catch(err => {
                    console.error(`Error attempting to exit full-screen mode: ${err.message}`);
                });
            }
        });

        document.addEventListener('fullscreenchange', () => {
            if (!document.fullscreenElement) {
                fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i>';
                localStorage.setItem('isFullscreen', 'false');
            }
        });
    </script>

    <script src="{{ asset('js/mdb.umd.min.js') }}"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>


</body>

</html>
