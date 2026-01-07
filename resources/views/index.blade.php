<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - ComputerStore</title>
    
    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- FontAwesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    {{-- Google Fonts (Poppins & Chakra Petch untuk kesan Tech) --}}
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@600;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-neon: #8b5cf6; /* Ungu Neon */
            --secondary-neon: #d946ef; /* Pink/Magenta Neon */
            --dark-bg: #050505;
            --card-bg: #121212;
            --text-light: #f3f4f6; /* Putih terang untuk teks utama */
            /* REVISI WARNA: Dibuat jauh lebih terang agar terbaca di background gelap */
            --text-muted: #d1d5db; /* Abu terang untuk teks sekunder */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-light);
            overflow-x: hidden;
        }

        /* Font khusus untuk Judul agar lebih Cyberpunk */
        h1, h2, h3, h4, .navbar-brand, .btn-tech {
            font-family: 'Chakra Petch', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Mengganti warna default text-muted bootstrap dengan variabel kita */
        .text-muted {
            color: var(--text-muted) !important;
        }

        /* --- BACKGROUND & TEXTURE --- */
        .bg-fixed-tech {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: 
                linear-gradient(rgba(5, 5, 5, 0.9), rgba(5, 5, 5, 0.95)),
                repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(139, 92, 246, 0.1) 2px, rgba(139, 92, 246, 0.1) 4px),
                radial-gradient(circle at top right, #2e0249, #000000);
            z-index: -2;
        }
        .glow-accent {
            position: fixed;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.15) 0%, rgba(0,0,0,0) 70%);
            top: -200px; right: -200px;
            z-index: -1;
            pointer-events: none;
        }

        /* --- NAVBAR --- */
        .navbar-custom {
            background: rgba(18, 18, 18, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(139, 92, 246, 0.3);
            padding: 1rem 0;
        }
        .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            margin: 0 8px;
            transition: 0.3s;
            position: relative;
            font-size: 0.95rem;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary-neon) !important;
            text-shadow: 0 0 8px rgba(139, 92, 246, 0.6);
        }
        .nav-link::after {
            content: ''; position: absolute; width: 0; height: 2px;
            bottom: -5px; left: 0; background: var(--primary-neon);
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }

        /* --- HERO SECTION --- */
        .hero-section {
            padding: 140px 0 80px;
            min-height: 85vh;
            display: flex;
            align-items: center;
            position: relative;
        }
        .hero-title {
            font-size: 3.8rem;
            font-weight: 800;
            line-height: 1.1;
        }
        .text-gradient-tech {
            background: linear-gradient(to right, var(--primary-neon), var(--secondary-neon));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 10px rgba(139, 92, 246, 0.3));
        }
        .hero-img-wrapper {
            position: relative;
            z-index: 1;
        }
        .hero-img-wrapper::before {
            content: ''; position: absolute;
            top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 80%; height: 80%;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.4) 0%, transparent 70%);
            filter: blur(40px); z-index: -1;
        }
        .floating-tech { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-25px); } }

        /* --- BUTTONS --- */
        .btn-tech {
            position: relative;
            padding: 12px 35px;
            background: var(--primary-neon);
            color: white !important;
            border: none; font-weight: 700;
            overflow: hidden; z-index: 1;
            transition: 0.4s;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-tech::before {
            content: ''; position: absolute;
            top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s; z-index: -1;
        }
        .btn-tech:hover {
            box-shadow: 0 0 25px rgba(139, 92, 246, 0.7);
            transform: scale(1.05);
        }
        .btn-tech:hover::before { left: 100%; }

        /* --- SECTIONS HEADERS --- */
        .section-header {
            text-align: center; margin-bottom: 60px; position: relative;
        }
        .section-header h2 {
            font-size: 2.5rem; position: relative; display: inline-block; z-index: 1;
        }
        .section-header h2::after {
            content: attr(data-text);
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%) scale(1.5);
            color: rgba(255,255,255,0.03);
            font-size: 4rem; z-index: -1; white-space: nowrap;
        }

        /* --- PRODUCT CARDS --- */
        .tech-card {
            background: linear-gradient(145deg, #1a1a1a, #2a0e35);
            border: 1px solid rgba(139, 92, 246, 0.1);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            position: relative;
        }
        .tech-card:hover {
            border-color: var(--primary-neon);
            box-shadow: 0 10px 30px -10px rgba(139, 92, 246, 0.5);
            transform: translateY(-10px);
        }
        
        .card-img-container {
            height: 240px;
            padding: 25px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(0,0,0,0.2);
            position: relative; overflow: hidden;
        }
        .card-img-container img {
            max-height: 100%; max-width: 100%;
            object-fit: contain; transition: 0.5s;
            filter: drop-shadow(0 5px 15px rgba(0,0,0,0.3));
        }
        .tech-card:hover .card-img-container img {
            transform: scale(1.15) rotate(2deg);
        }

        .card-actions {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -20%);
            opacity: 0; visibility: hidden;
            transition: 0.4s ease-in-out;
            z-index: 10; display: flex; gap: 10px;
        }
        .tech-card:hover .card-actions {
            opacity: 1; visibility: visible;
            transform: translate(-50%, -50%);
        }
        .tech-card:hover .card-img-container::after {
            content: ''; position: absolute; inset: 0;
            background: rgba(10, 10, 10, 0.7);
            backdrop-filter: blur(2px);
        }
        /* REVISI: Mengubah button menjadi anchor (a) tag agar bisa di klik */
        .btn-icon-tech {
            width: 45px; height: 45px;
            border-radius: 50%; border: none;
            background: var(--primary-neon); color: white;
            display: flex; align-items: center; justify-content: center;
            transition: 0.3s; font-size: 1.1rem;
            text-decoration: none; /* Hapus garis bawah link */
        }
        .btn-icon-tech:hover { background: white; color: var(--primary-neon); box-shadow: 0 0 15px var(--primary-neon); }

        .card-info { padding: 20px; text-align: center; }
        .product-title {
            font-size: 1.1rem; color: var(--text-light);
            margin-bottom: 10px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .product-price {
            color: var(--secondary-neon); font-size: 1.3rem; font-weight: 700;
            text-shadow: 0 0 10px rgba(217, 70, 239, 0.4);
        }

        /* --- CATEGORIES --- */
        .cat-card {
            position: relative; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);
        }
        .cat-card img { transition: 0.5s; width: 100%; }
        .cat-overlay {
            position: absolute; bottom: 0; left: 0; width: 100%;
            padding: 20px;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            z-index: 2;
        }
        .cat-card:hover img { transform: scale(1.1); }
        .cat-card h5 { font-family: 'Chakra Petch'; letter-spacing: 1px; margin: 0; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }


        /* --- OFFER SECTION --- */
        .offer-section-tech {
            margin-top: 100px;
            padding: 100px 0;
            background: linear-gradient(135deg, #000000 0%, #2e0249 100%);
            position: relative;
            clip-path: polygon(0 10%, 100% 0, 100% 90%, 0 100%);
        }
        .offer-container { padding: 40px 0; }

        /* --- TESTIMONIAL CAROUSEL --- */
        .testi-card-tech {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(139, 92, 246, 0.2);
            padding: 40px; border-radius: 15px;
            text-align: center; max-width: 800px; margin: auto;
        }
        .testi-avatar {
            width: 80px; height: 80px; border-radius: 50%;
            border: 3px solid var(--primary-neon);
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.4);
            margin-bottom: 20px;
        }
        .carousel-indicators [data-bs-target] { background-color: var(--primary-neon); }

        /* --- FOOTER --- */
        footer { background: #080808; border-top: 1px solid #222; padding-top: 60px; margin-top: 100px; }
        .footer-link { color: var(--text-muted); text-decoration: none; transition: 0.3s; display: block; margin-bottom: 10px;}
        .footer-link:hover { color: var(--primary-neon); padding-left: 5px; }
        .social-btn {
            width: 40px; height: 40px; background: rgba(255,255,255,0.05); color: var(--text-light);
            display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; margin-right: 10px; transition: 0.3s; border: 1px solid transparent;
        }
        .social-btn:hover { background: var(--primary-neon); border-color: var(--secondary-neon); box-shadow: 0 0 15px var(--primary-neon); }

        .reveal { opacity: 0; transform: translateY(40px); transition: all 1s ease; }
        .reveal.active { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>

    <div class="bg-fixed-tech"></div>
    <div class="glow-accent"></div>

    <nav class="navbar navbar-expand-lg fixed-top navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('img/index/logo 2.png') }}" width="120" alt="Logo" style="filter: drop-shadow(0 0 5px rgba(139,92,246,0.5));">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="fa-solid fa-bars text-light"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="{{ url('/') }}">HOME</a></li>
                    <li class="nav-item"><a class="nav-link" href="#featured">PRODUCTS</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">ABOUT</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-tech btn-sm px-4" href="{{ route('login') }}">LOGIN / REGISTER</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a href="#" class="position-relative text-light">
                            <i class="fa-solid fa-cart-shopping fa-xl"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">2</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center flex-column-reverse flex-lg-row">
                <div class="col-lg-6 mt-5 mt-lg-0 reveal active">
                    <h4 class="text-muted mb-3" style="letter-spacing: 3px;">WELCOME TO THE FUTURE</h4>
                    <h1 class="hero-title text-light mb-4">
                        UNLOCK YOUR <br> 
                        <span class="text-gradient-tech">ULTIMATE POTENTIAL</span>
                    </h1>
                    <p class="lead text-muted mb-5" style="max-width: 500px;">
                        Tingkatkan performa gaming dan produktivitas Anda ke level maksimal dengan peralatan high-end terbaru dari kami.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#featured" class="btn btn-tech">EXPLORE GEAR <i class="fa-solid fa-arrow-right-long ms-2"></i></a>
                        <a href="#" class="btn btn-outline-light px-4 py-2 fw-bold" style="border-radius: 4px; border-width: 2px;">VIEW SETUP</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center reveal active">
                    <div class="hero-img-wrapper floating-tech">
                        <img src="{{ asset('img/index/exclusive.png') }}" class="img-fluid" alt="Gaming PC" style="max-height: 550px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5 reveal">
        <div class="section-header mb-5">
            <h2 data-text="CATEGORIES">TOP CATEGORIES</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-sm-6">
                <a href="#" class="card cat-card text-white bg-dark border-0">
                    <img src="{{ asset('img/index/category-1.jpg') }}" class="card-img" alt="...">
                    <div class="cat-overlay">
                        <h5>GAMING PERIPHERALS</h5>
                        <small class="text-muted">Mouse, Keyboard, Headset</small>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-6">
                <a href="#" class="card cat-card text-white bg-dark border-0">
                    <img src="{{ asset('img/index/category-2.jpg') }}" class="card-img" alt="...">
                    <div class="cat-overlay">
                        <h5>VIRTUAL REALITY</h5>
                        <small class="text-muted">VR Headsets & Accessories</small>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-6">
                <a href="#" class="card cat-card text-white bg-dark border-0">
                    <img src="{{ asset('img/index/category-3.jpg') }}" class="card-img" alt="...">
                    <div class="cat-overlay">
                        <h5>HIGH-END PC PARTS</h5>
                        <small class="text-muted">RTX GPU, Processors</small>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="container py-5 mt-5" id="featured">
        <div class="section-header">
            <h2 data-text="FEATURED">FEATURED PRODUCTS</h2>
        </div>
        
        <div class="row g-4">
            @foreach($fproduct as $fp)
            <div class="col-lg-3 col-md-4 col-sm-6 reveal">
                <div class="tech-card">
                    <div class="card-img-container">
                        <img src="{{ asset('img/product/'. $fp->image_path) }}" alt="{{ $fp->name }}">
                        <div class="card-actions">
                            <a href="{{ route('login') }}" class="btn-icon-tech" title="Add to Cart"><i class="fa-solid fa-cart-plus"></i></a>
                            <a href="{{ route('login') }}" class="btn-icon-tech" title="View Details"><i class="fa-solid fa-eye"></i></a>
                        </div>
                    </div>
                    <div class="card-info">
                        <div class="rating mb-2 small">
                            @for($i = 0; $i < 5; $i++)
                                <i class="fa-solid fa-star {{ $i < 4 ? 'text-warning' : 'text-muted opacity-25' }}"></i>
                            @endfor
                        </div>
                        <h4 class="product-title" title="{{ $fp->name }}">{{ $fp->name }}</h4>
                        <div class="product-price">{{ 'Rp ' . number_format($fp->price,0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="section-header mt-5 pt-5">
            <h2 data-text="NEW ARRIVALS">NEW ARRIVALS</h2>
        </div>
        <div class="row g-4">
            @foreach($nproduct as $np)
            <div class="col-lg-3 col-md-4 col-sm-6 reveal">
                <div class="tech-card">
                    <div class="card-img-container">
                        <img src="{{ asset('img/product/' . $np->image_path) }}" alt="{{ $np->name }}">
                         <div class="card-actions">
                            <a href="{{ route('login') }}" class="btn-icon-tech" title="Add to Cart"><i class="fa-solid fa-cart-plus"></i></a>
                            <a href="{{ route('login') }}" class="btn-icon-tech" title="View Details"><i class="fa-solid fa-eye"></i></a>
                        </div>
                    </div>
                    <div class="card-info">
                        <div class="rating mb-2 small">
                             @for($i = 0; $i < 5; $i++)
                                <i class="fa-solid fa-star {{ $i < 4 ? 'text-warning' : 'text-muted opacity-25' }}"></i>
                            @endfor
                        </div>
                        <h4 class="product-title">{{ $np->name }}</h4>
                        <div class="product-price">{{ 'Rp ' . number_format($np->price,0,',','.') }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section class="offer-section-tech reveal">
        <div class="container offer-container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center mb-5 mb-md-0">
                    <img src="{{ asset('img/product/cyberpowerpc_gamer_xtreme.png') }}" class="img-fluid floating-tech" style="max-height: 450px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.5));">
                </div>
                <div class="col-md-6 text-light">
                    <span class="badge bg-danger mb-3 px-3 py-2">LIMITED EDITION BUILD</span>
                    <h2 class="fw-bold mb-3" style="font-size: 2.5rem;">CYBERPOWER GAMER XTREME</h2>
                    <p class="text-muted opacity-75 mb-4 lead">
                        Dirakit khusus untuk performa gaming 4K tanpa kompromi. Dilengkapi pendingin cair kustom dan pencahayaan RGB yang dapat disinkronkan.
                    </p>
                    <div class="d-flex align-items-center gap-4">
                        <h3 class="text-gradient-tech mb-0">Rp 45.999.000</h3>
                        <a href="{{ route('login') }}" class="btn btn-tech">PRE-ORDER NOW</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5 my-5 reveal">
        <div class="section-header">
            <h2 data-text="REVIEWS">GAMER FEEDBACK</h2>
        </div>
        
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="testi-card-tech">
                        <img src="https://ui-avatars.com/api/?name=Diana&background=8b5cf6&color=fff" class="testi-avatar" alt="">
                        <p class="lead fst-italic text-muted mb-4">"Upgrade PC di sini adalah keputusan terbaik. FPS di game berat naik drastis, suhunya juga adem banget. Rakitannya sangat rapi!"</p>
                        <h5 class="fw-bold">DIANA P.</h5>
                        <span class="text-primary-neon small">Pro Valorant Player</span>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="testi-card-tech">
                        <img src="https://ui-avatars.com/api/?name=Asep&background=d946ef&color=fff" class="testi-avatar" alt="">
                        <p class="lead fst-italic text-muted mb-4">"Pengiriman super cepat dan packing kayu sangat aman. Monitor 240Hz yang saya beli mendarat tanpa cacat. Mantap ComputerStore!"</p>
                        <h5 class="fw-bold">ASEP S.</h5>
                        <span class="text-primary-neon small">Content Creator</span>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
            </button>
        </div>
    </section>

    <div class="container pb-5 text-center reveal">
        <p class="text-muted mb-4 small spacing-lg" style="letter-spacing: 2px;">OFFICIAL PARTNERS</p>
        
        <div class="row align-items-center justify-content-center g-5 opacity-75">
            <style>
                .brand-img { 
                    /* Ubah logo berwarna menjadi PUTIH SOLID */
                    filter: brightness(0) invert(1); 
                    transition: all 0.3s ease; 
                    height: 40px; /* Tinggi fix agar rapi */
                    width: auto;
                    opacity: 0.6;
                } 
                
                .brand-img:hover { 
                    /* Saat hover: Warna asli muncul & Zoom */
                    filter: none; 
                    opacity: 1;
                    transform: scale(1.1);
                }
            </style>

            <div class="col-md-2 col-4">
                <img src="https://cdn.worldvectorlogo.com/logos/asus-rog-1.svg" class="img-fluid brand-img" alt="ROG">
            </div>

            <div class="col-md-2 col-4">
                <img src="https://cdn.worldvectorlogo.com/logos/razer.svg" class="img-fluid brand-img" alt="Razer">
            </div>

            <div class="col-md-2 col-4">
                <img src="https://cdn.worldvectorlogo.com/logos/msi-2.svg" class="img-fluid brand-img" alt="MSI">
            </div>

            <div class="col-md-2 col-4">
                <img src="https://cdn.worldvectorlogo.com/logos/intel.svg" class="img-fluid brand-img" alt="Intel">
            </div>

            <div class="col-md-2 col-4">
                <img src="https://cdn.worldvectorlogo.com/logos/nvidia.svg" class="img-fluid brand-img" alt="Nvidia">
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6">
                    <img src="{{ asset('img/index/logo 2.png') }}" width="140" class="mb-4">
                    <p class="text-muted">Toko komputer & gaming gear terlengkap dengan fokus pada performa tinggi dan estetika masa depan.</p>
                    <div class="mt-4">
                        <a href="#" class="social-btn"><i class="fa-brands fa-discord"></i></a>
                        <a href="#" class="social-btn"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="social-btn"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="fa-brands fa-twitch"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-light mb-3 fw-bold">SHOP</h5>
                    <a href="#" class="footer-link">Semua Produk</a>
                    <a href="#" class="footer-link">Pre-built PC</a>
                    <a href="#" class="footer-link">Komponen</a>
                    <a href="#" class="footer-link">Aksesoris</a>
                </div>
                 <div class="col-lg-2 col-md-6">
                    <h5 class="text-light mb-3 fw-bold">SUPPORT</h5>
                    <a href="#" class="footer-link">Hubungi Kami</a>
                    <a href="#" class="footer-link">FAQs</a>
                    <a href="#" class="footer-link">Garansi</a>
                    <a href="#" class="footer-link">Status Order</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5 class="text-light mb-3 fw-bold">NEWSLETTER</h5>
                    <p class="text-muted small">Dapatkan info produk terbaru dan diskon eksklusif.</p>
                    <div class="input-group mb-3 bg-dark rounded overflow-hidden border border-secondary">
                        <input type="text" class="form-control bg-transparent border-0 text-light ps-3" placeholder="Email Anda...">
                        <button class="btn btn-tech rounded-0 px-3" type="button"><i class="fa-solid fa-paper-plane"></i></button>
                    </div>
                </div>
            </div>
            <div class="row mt-5 pt-4 border-top border-secondary text-center text-muted small">
                <div class="col-12">
                    <p class="mb-0">&copy; 2026 Computer Store. Design by You. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        window.addEventListener('scroll', reveal);
        function reveal(){
            var reveals = document.querySelectorAll('.reveal');
            for(var i = 0; i < reveals.length; i++){
                var windowheight = window.innerHeight;
                var revealtop = reveals[i].getBoundingClientRect().top;
                var revealpoint = 100;
                if(revealtop < windowheight - revealpoint){
                    reveals[i].classList.add('active');
                }
            }
        }
        reveal(); 
    </script>
</body>
</html>