<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Admin Dashboard' }}</title>

  <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('template/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ asset('template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">

  {{-- CSS GLOBAL OVERRIDE (THEMA CYBERPUNK) --}}
  <style>
    :root {
        /* Palette Warna Cyberpunk */
        --primary-neon: #8b5cf6;   /* Ungu Terang */
        --secondary-neon: #d946ef; /* Pink */
        --dark-bg: #0f172a;        /* Background Utama (Navy Gelap) */
        --sidebar-bg: #020617;     /* Background Sidebar (Hampir Hitam) */
        --header-bg: #0f172a;      /* Background Navbar Atas */
        --text-color: #e2e8f0;
        --border-neon: rgba(139, 92, 246, 0.2);
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--dark-bg);
        color: var(--text-color);
    }

    /* --- 1. MEMPERBAIKI NAVBAR ATAS --- */
    .main-header {
        background-color: var(--header-bg) !important;
        border-bottom: 1px solid var(--border-neon) !important;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3); /* Efek bayangan */
    }
    
    .main-header .nav-link {
        color: #94a3b8 !important; /* Warna Ikon Menu Abu */
    }
    .main-header .nav-link:hover {
        color: #fff !important;
    }

    /* --- 2. MEMPERBAIKI SIDEBAR (KIRI) --- */
    .main-sidebar {
        background-color: var(--sidebar-bg) !important;
        box-shadow: 5px 0 15px rgba(0, 0, 0, 0.5); /* Bayangan pemisah */
        border-right: 1px solid var(--border-neon);
    }

    /* Logo Brand di Pojok Kiri Atas */
    .brand-link {
        background-color: var(--sidebar-bg) !important;
        border-bottom: 1px solid var(--border-neon) !important;
    }
    
    /* Warna Text Menu Sidebar */
    .nav-sidebar .nav-item .nav-link p {
        color: #cbd5e1;
        font-size: 0.95rem;
    }
    .nav-sidebar .nav-item .nav-link:hover p {
        color: #fff;
    }

    /* Active State (Menu yang sedang dibuka) */
    .nav-pills .nav-link.active, .nav-pills .show > .nav-link {
        background: linear-gradient(90deg, var(--primary-neon), #6366f1) !important;
        color: #fff !important;
        box-shadow: 0 0 15px rgba(139, 92, 246, 0.4);
        border-radius: 8px;
    }

    /* --- 3. MEMPERBAIKI CONTENT WRAPPER (TENGAH) --- */
    /* Ini kunci agar tidak ada kotak abu-abu di tengah */
    .content-wrapper {
        background-color: var(--dark-bg) !important; 
        color: var(--text-color);
    }

    /* --- 4. MEMPERBAIKI FOOTER --- */
    .main-footer {
        background-color: var(--header-bg) !important;
        border-top: 1px solid var(--border-neon) !important;
        color: #64748b;
    }
  </style>
</head>

{{-- Tambahkan class 'layout-navbar-fixed' agar navbar atas tetap diam saat scroll --}}
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-dark border-bottom-0">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>
  @include('partials.sidebar')

  <div class="content-wrapper">
      <section class="content">
          @yield('content')
      </section>
  </div>
  <footer class="main-footer">
    <strong>Copyright &copy; 2026 <a href="#" style="color: #8b5cf6;">ComputerStore</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b style="color: #d946ef;">Version</b> 2.0 (Cyberpunk)
    </div>
  </footer>

</div>
<script src="{{ asset('template/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('template/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('template/dist/js/adminlte.js') }}"></script>

<script src="{{ asset('template/plugins/chart.js/Chart.min.js') }}"></script>

</body>
</html>