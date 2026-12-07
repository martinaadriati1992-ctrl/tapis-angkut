<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>{{ config('app.name', 'Laravel') }}</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link rel="icon" type="image/png" href="{{ asset('niceadmin') }}/assets/img/favicon.png?v=20261129">
  <link href="{{ asset('niceadmin') }}/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="{{ asset('niceadmin') }}/https://fonts.gstatic.com" rel="preconnect">
  <link href="{{ asset('niceadmin') }}/https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('niceadmin') }}/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('niceadmin') }}/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="{{ asset('niceadmin') }}/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="{{ asset('niceadmin') }}/assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="{{ asset('niceadmin') }}/assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="{{ asset('niceadmin') }}/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="{{ asset('niceadmin') }}/assets/vendor/simple-datatables/style.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">

  <!-- Template Main CSS File -->
  <link href="{{ asset('niceadmin') }}/assets/css/style.css" rel="stylesheet">
  <style>
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    #main {
      flex: 1 0 auto;
      min-width: 0;
    }

    #main .section.dashboard > .row > [class*="col-"] {
      min-width: 0;
    }

    body.public-contact-page #header,
    body.public-contact-page #sidebar {
      display: none !important;
    }

    body.public-contact-page #main,
    body.public-contact-page #footer {
      margin-left: 0;
    }

    body.public-contact-page #main {
      width: 100%;
      padding-top: 24px;
    }

    @media (max-width: 575.98px) {
      #main {
        padding-left: 12px;
        padding-right: 12px;
      }
    }

    table thead th {
      --bs-table-bg: #000;
      --bs-table-color: #fff;
      --bs-table-bg-state: #000;
      color: #fff;
    }

    @page operator-detail {
      margin: 4mm 10mm 8mm;

      @top-right {
        content: @json(auth()->user()->name);
        color: #333;
        font-size: 8pt;
      }

      @bottom-left {
        content: "BPTD Kelas II Lampung";
        color: #333;
        font-size: 8pt;
      }
    }

    @media print {
      body.print-detail-page {
        display: block !important;
        min-height: 0 !important;
      }

      body.operator-show-print {
        page: operator-detail;
      }

      body.print-detail-page #header,
      body.print-detail-page #sidebar,
      body.print-detail-page #footer,
      body.print-detail-page .back-to-top {
        display: none !important;
      }

      body.print-detail-page #main {
        width: auto !important;
        margin: 0 !important;
        padding: 0 !important;
      }

      body.print-detail-page .row {
        display: block !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
      }

      body.print-detail-page .row > [class*="col-"] {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        padding-right: 0 !important;
        padding-left: 0 !important;
        flex: none !important;
      }

      body.print-detail-page .table-responsive {
        overflow: visible !important;
      }

      body.print-detail-page .card {
        border: 0 !important;
        box-shadow: none !important;
      }
    }
  </style>
  @stack('styles')

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.4.1
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="{{ request()->routeIs('profil.index', 'perusahaan.show', 'kendaraan.show', 'pengemudi.show', 'kecelakaan.show', 'inspeksi.show', 'pemeriksaan.show') ? 'print-detail-page' : '' }} {{ request()->routeIs('perusahaan.show', 'kendaraan.show', 'pengemudi.show', 'kecelakaan.show', 'inspeksi.show', 'pemeriksaan.show') ? 'operator-show-print' : '' }} {{ request()->routeIs('kontak.public') ? 'public-contact-page' : '' }}">

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="{{ route('operator.beranda') }}" class="logo d-flex align-items-center">
        <img src="{{ asset('niceadmin') }}/assets/img/logo.png" alt="">
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item {{ \Route::is('operator.beranda') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="{{ route('operator.beranda') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-heading">MASTER</li>
            <li class="nav-item {{ \Route::is('user.*') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="{{ route('user.index') }}">
          <i class="bi bi-person-circle"></i><span>Data Penguji</span>
        </a>
      </li><!-- End Components Nav -->
      <li class="nav-item {{ \Route::is('perusahaan.index') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="{{ route('perusahaan.index') }}">
          <i class="bi bi-building"></i>
          <span>Data Perusahaan</span>
        </a>
      </li>
      <li class="nav-item {{ \Route::is('kendaraan.index') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="{{ route('kendaraan.index') }}">
          <i class="bi bi-truck-front-fill"></i>
          <span>Data Kendaraan</span>
        </a>
      </li>

      <li class="nav-heading">KELENGKAPAN</li>
      @php
        $dataDukungOpen = request()->routeIs(
          'pengemudi.*',
          'kecelakaan.*',
          'inspeksi.*',
          'pemeriksaan.*'
        );
      @endphp
      <li class="nav-item">
        <a class="nav-link {{ $dataDukungOpen ? '' : 'collapsed' }}" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#tables-nav" aria-controls="tables-nav" aria-expanded="{{ $dataDukungOpen ? 'true' : 'false' }}">
          <i class="bi bi-layout-text-window-reverse"></i><span>Data Dukung</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse {{ $dataDukungOpen ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
          <li>
            <a class="{{ request()->routeIs('pengemudi.*') ? 'active' : '' }}" href="{{ route('pengemudi.index') }}">
              <i class="bi bi-circle"></i><span>Pengemudi</span>
            </a>
          </li>
          <li>
            <a class="{{ request()->routeIs('inspeksi.*') ? 'active' : '' }}" href="{{ route('inspeksi.index') }}">
              <i class="bi bi-circle"></i><span>Inspeksi Keselamatan (RAMPCHECK)</span>
            </a>
          </li>
          <li>
            <a class="{{ request()->routeIs('kecelakaan.*') ? 'active' : '' }}" href="{{ route('kecelakaan.index') }}">
              <i class="bi bi-circle"></i><span>Kecelakaan</span>
            </a>
          </li>
          <li>
            <a class="{{ request()->routeIs('pemeriksaan.*') ? 'active' : '' }}" href="{{ route('pemeriksaan.index') }}">
              <i class="bi bi-circle"></i><span>Tindak Lanjut Pemeriksaan</span>
            </a>
          </li>
        </ul>
      </li><!-- End Tables Nav -->

      <li class="nav-heading">INFORMASI</li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('profil.index') }}">
          <i class="bi bi-person"></i>
          <span>Profil</span>
        </a>
      </li><!-- End Profile Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('kontak.index') }}">
          <i class="bi bi-envelope"></i>
          <span>Kontak</span>
        </a>
      </li><!-- End Contact Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('logout') }}">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Logout</span>
        </a>
      </li><!-- End Login Page Nav -->

    </ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <section class="section dashboard">
      <div class="row">
          @include('flash::message')
          @yield('content')
          @if (request()->routeIs('operator.beranda', 'dashboard.public'))
            @include('operator.dashboard_content')
          @endif
      </div>
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright 2026 <strong><span> TAPIS ANGKUT</span></strong>
    </div>
    <div class="credits">
     Dibuat oleh <a href="https://www.instagram.com/bptdlampung/" target="_blank">BPTD Kelas II Lampung</a>
    </div>
  </footer><!-- End Footer -->

  <a href="{{ asset('niceadmin') }}/#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('niceadmin') }}/assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="{{ asset('niceadmin') }}/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('niceadmin') }}/assets/vendor/chart.js/chart.min.js"></script>
  <script src="{{ asset('niceadmin') }}/assets/vendor/echarts/echarts.min.js"></script>
  <script src="{{ asset('niceadmin') }}/assets/vendor/quill/quill.min.js"></script>
  <script src="{{ asset('niceadmin') }}/assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="{{ asset('niceadmin') }}/assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="{{ asset('niceadmin') }}/assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('niceadmin') }}/assets/js/main.js"></script>

  <link rel="stylesheet" href="{{ asset('font/css/all.min.css') }}">
  <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery/jquery.js"></script>
  <script src="{{ asset('js/select2.min.js') }}"></script>
  @yield('js')
  <script>
    $(document).ready(function() {
        $('.select2').select2();
    });
  </script>
</body>

</html>