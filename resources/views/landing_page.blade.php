<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>TAPIS ANGKUT</title>
        <link rel="icon" type="image/png" href="{{ asset('niceadmin') }}/assets/img/favicon.png?v=20261129" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="{{ asset('lp_tapis_angkut') }}/css/styles.css?v=20261206-blue" rel="stylesheet" />
        <style>
            #page-top {
                height: auto;
                min-height: 100vh;
                overflow-x: hidden;
                overflow-y: auto;
                scrollbar-width: none;
            }

            html {
                scrollbar-width: none;
            }

            html::-webkit-scrollbar,
            #page-top::-webkit-scrollbar {
                display: none;
            }

            html {
                scroll-behavior: auto;
                scroll-padding-top: 0;
            }

            @media (prefers-reduced-motion: no-preference) {
                html {
                    scroll-behavior: smooth;
                }
            }

            .dashboard-preview-section .container {
                width: 100%;
            }

            .dashboard-preview-section {
                padding-top: 0 !important;
            }

            .public-contact-links {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
                background-color: #f1f5ff;
                color: #17233c;
            }

            .public-contact-main {
                display: flex;
                flex: 1 0 auto;
                align-items: center;
            }

            .public-contact-column {
                padding-left: calc(var(--bs-gutter-x) * 0.5 + 0.75rem);
            }

            .public-contact-brand {
                font-size: clamp(2.25rem, 5vw, 4rem);
                font-weight: 700;
                letter-spacing: -0.06em;
            }

            .brand-name-primary {
                color: #3156d3;
                -webkit-text-fill-color: currentColor;
            }

            .brand-name-accent {
                color: #f2a323;
                -webkit-text-fill-color: currentColor;
            }

            .public-contact-links .public-contact-brand {
                display: inline-flex;
                gap: 0.5em;
            }

            .masthead .public-contact-brand {
                background: none;
                font-family: inherit;
                font-size: clamp(2rem, 8vw, 6.5rem);
                line-height: 1.05;
                letter-spacing: clamp(0.15rem, 2vw, 0.8rem);
                -webkit-text-fill-color: currentColor;
                text-shadow: 0 0 14px rgba(255, 255, 255, 0.9), 0 0 34px rgba(255, 255, 255, 0.75), 0 0 60px rgba(255, 255, 255, 0.55);
            }

            .public-contact-link {
                color: #63718a;
                text-decoration: none;
            }

            .public-contact-link:hover {
                color: #3156d3;
            }

            .public-contact-detail {
                display: flex;
                align-items: flex-start;
                gap: 0.75rem;
                margin-bottom: 1rem;
                color: #63718a;
            }

            .public-contact-detail i {
                width: 1rem;
                margin-top: 0.25rem;
                color: #3156d3;
            }

            .public-contact-bottom {
                border-top: 1px solid rgba(23, 35, 60, 0.12);
                color: #63718a;
            }

            .dashboard-preview-section .row > [class*="col-"] {
                min-width: 0;
            }

            .dashboard-preview-section .card,
            .dashboard-preview-section .nilai-perusahaan-chart,
            .dashboard-preview-section .table-responsive {
                max-width: 100%;
            }

            @media (max-width: 767.98px) {
                .dashboard-preview-section .total-count-alert,
                .dashboard-preview-section .total-ranking-alert {
                    font-size: clamp(0.9rem, 3.8vw, 1.125rem);
                }

                .dashboard-preview-section .nilai-perusahaan-chart {
                    overflow-x: auto;
                }

                .dashboard-preview-section .nilai-perusahaan-chart > div {
                    width: 1200px !important;
                    margin-left: 0 !important;
                    margin-right: 0 !important;
                }
            }

            @keyframes text-fade-in {
                from {
                    opacity: 0;
                    transform: translateY(8px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            #mainNav .nav-link,
            .masthead-content h1,
            .masthead-content h4,
            .contact-section .social a,
            .footer {
                animation: text-fade-in 2.4s ease-out both;
            }

            .masthead-content h4:nth-of-type(1) {
                animation-delay: 0.2s;
            }

            .masthead-content h4:nth-of-type(2) {
                animation-delay: 0.4s;
            }

            .contact-section .social a:nth-child(1) {
                animation-delay: 0.6s;
            }

            .contact-section .social a:nth-child(2) {
                animation-delay: 0.8s;
            }

            @media (prefers-reduced-motion: reduce) {
                #mainNav .nav-link,
                .masthead-content h1,
                .masthead-content h4,
                .contact-section .social a,
                .footer {
                    animation: none;
                }
            }
        </style>
    </head>
    <body id="page-top">
        <!-- Masthead-->
        <main class="masthead">
            <!-- Navigation-->
            <nav class="navbar navbar-expand-lg position-absolute top-0 w-100" id="mainNav">
            <div class="container d-flex justify-content-end">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                </ul>
                </div>
            </nav>
            <header class="masthead-content container px-4 px-lg-5 d-flex align-items-center justify-content-center">
                <div class="d-flex justify-content-center">
                    <div class="text-center">
                        <h1 class="mx-auto my-0 text-uppercase public-contact-brand"><span class="brand-name-primary">TAPIS</span> <span class="brand-name-accent">ANGKUT</span></h1>
                        <h4 class="text-white-50 pt-4 mb-1">Transformasi Tata Kelola Pengawas Angkutan Umum Penumpang</h4>
                        <h4 class="text-white-50">Berbasis Data dan Resiko untuk keselamatan transportasi</h4>
                    </div>
                </div>
            </header>
            <section class="contact-section px-2 px-lg-1">
                <div class="social d-flex justify-content-center">
                    <a class="mx-2" href="https://www.instagram.com/bptdlampung/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                    <a class="mx-2" href="https://www.facebook.com/bptdlampung/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                </div>
            </section>
            <footer class="footer small text-center text-white-50">
                <div class="container px-4 px-lg-5">&copy; Copyright 2026 <span class="brand-name-primary">TAPIS</span> <span class="brand-name-accent">ANGKUT</span></div>
            </footer>
        </main>

        <section class="dashboard-preview-section pb-5 bg-light">
            <div class="container-fluid px-0">
                <div class="row g-0">
                    @include('operator.dashboard_content')
                </div>
            </div>
        </section>

        <section class="public-contact-links" aria-label="Informasi kontak BPTD Kelas II Lampung">
            <div class="container-fluid px-4 px-lg-5 py-5 public-contact-main">
                <div class="row g-5 w-100">
                    <div class="col-12 public-contact-column">
                        <h2 class="public-contact-brand mb-4"><span class="brand-name-primary">T A P I S</span><span class="brand-name-accent">A N G K U T</span></h2>
                        <p class="h4 mb-2">
                            Transformasi Tata Kelola Pengawasan Angkutan Umum Penumpang Berbasis Data dan Risiko untuk Keselamatan Transportasi
                        </p>
                        <div class="mt-5 mb-4">
                            <h3 class="h5 mb-4"><b>Balai Pengelola Transportasi Darat Kelas II Lampung</h3>
                            <h4 class="h5 mb-4">Alamat &amp; Kontak</h4>
                            <address class="mb-0">
                                <div class="public-contact-detail">
                                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                                    <span>Komplek Terminal Tipe A, Jl. ZA. Pagar Alam, Rajabasa, Kota Bandar Lampung, Lampung</span>
                                </div>
                                <div class="public-contact-detail">
                                    <i class="fas fa-phone" aria-hidden="true"></i>
                                    <a class="public-contact-link" href="tel:+627215605219">(0721) 5605219</a>
                                </div>
                                <div class="public-contact-detail">
                                    <i class="fas fa-envelope" aria-hidden="true"></i>
                                    <a class="public-contact-link" href="mailto:bptdvi@kemenhub.go.id">bptdvi@kemenhub.go.id</a>
                                </div>
                            </address>&nbsp;
                        </div>
                        <div class="mt-1">
                            <a class="btn btn-primary" href="{{ route('kontak.public') }}">Lihat Deatail Halaman Kontak</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="{{ asset('lp_tapis_angkut') }}/js/scripts.js"></script>
        <script src="{{ asset('niceadmin') }}/assets/vendor/apexcharts/apexcharts.min.js"></script>
        @yield('js')
        <script>
            var landingNavigationEntries = window.performance && typeof window.performance.getEntriesByType === 'function'
                ? window.performance.getEntriesByType('navigation')
                : [];
            if (landingNavigationEntries.length && landingNavigationEntries[0].type === 'reload') {
                if ('scrollRestoration' in history) {
                    history.scrollRestoration = 'manual';
                }
                window.addEventListener('pageshow', function () {
                    window.scrollTo(0, 0);
                }, { once: true });
            }
        </script>
    </body>
</html>
