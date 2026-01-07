@extends('layouts.user')

@section('content')
    {{-- 1. LOAD FONTS --}}
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    {{-- 2. CSS CYBERPUNK STYLE --}}
    <style>
        :root {
            --primary-neon: #8b5cf6;
            --secondary-neon: #d946ef;
            --dark-bg: #050505;
            --text-light: #f3f4f6;
            --text-muted: #9ca3af;
        }

        body {
            background-color: var(--dark-bg) !important;
            color: var(--text-light) !important;
            font-family: 'Poppins', sans-serif;
        }

        .bg-fixed-tech {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 50% 0%, #2e0249, #000000 60%);
            z-index: -2;
        }

        /* --- NAVBAR & DROPDOWN FIX --- */
        .navbar-cyber {
            background: rgba(15, 15, 15, 0.95);
            border-bottom: 1px solid rgba(139, 92, 246, 0.3);
            padding: 15px 0;
            backdrop-filter: blur(10px);
        }
        .navbar-brand {
            font-family: 'Chakra Petch', sans-serif; font-size: 1.5rem; font-weight: 700; color: #fff !important;
        }
        
        /* DROPDOWN DARK MODE FIX */
        .dropdown-menu-dark-custom {
            background-color: #1a1a1a !important;
            border: 1px solid rgba(139, 92, 246, 0.3);
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
            padding: 0; overflow: hidden;
        }
        .dropdown-item {
            color: #ccc !important;
            padding: 12px 20px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            display: flex; align-items: center;
        }
        .dropdown-item:hover, .dropdown-item:focus {
            background-color: var(--primary-neon) !important; /* Ungu saat hover */
            color: #ffffff !important;
        }
        .dropdown-divider { border-top: 1px solid rgba(255,255,255,0.1); }

        /* --- CARD STYLE (Mirip Index) --- */
        .tech-card {
            background: linear-gradient(145deg, #121212, #1e0b2b);
            border: 1px solid rgba(139, 92, 246, 0.15);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex; flex-direction: column;
            text-decoration: none;
            position: relative;
        }
        .tech-card:hover {
            border-color: var(--primary-neon);
            transform: translateY(-5px);
            box-shadow: 0 5px 25px rgba(139, 92, 246, 0.3);
        }

        /* Image Area */
        .card-img-wrap {
            height: 220px; padding: 20px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(255, 255, 255, 0.02);
            position: relative; overflow: hidden;
        }
        .card-img-wrap img {
            max-height: 100%; max-width: 100%; object-fit: contain;
            transition: 0.3s;
        }
        .tech-card:hover .card-img-wrap img { transform: scale(1.1); }

        /* Hover Actions Overlay */
        .card-overlay {
            position: absolute; inset: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(4px);
            display: flex; align-items: center; justify-content: center; gap: 15px;
            opacity: 0; visibility: hidden; transition: 0.3s;
        }
        .tech-card:hover .card-overlay { opacity: 1; visibility: visible; }

        .btn-action-round {
            width: 45px; height: 45px; border-radius: 50%;
            background: var(--primary-neon); color: white;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; font-size: 1.1rem; transition: 0.3s;
        }
        .btn-action-round:hover { background: white; color: var(--primary-neon); transform: scale(1.1); }

        /* Body Info */
        .card-body-tech { padding: 20px; display: flex; flex-direction: column; flex-grow: 1; }
        
        .cat-badge {
            font-size: 0.7rem; color: var(--text-muted);
            border: 1px solid rgba(255,255,255,0.1); padding: 2px 8px; border-radius: 4px;
            align-self: flex-start; margin-bottom: 10px; text-transform: uppercase;
        }
        .prod-title {
            font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 1.1rem; 
            color: #fff; margin-bottom: 5px; 
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .prod-price {
            font-family: 'Chakra Petch', sans-serif; font-size: 1.2rem; font-weight: 700;
            color: var(--secondary-neon); margin-bottom: 10px;
        }
        .prod-desc {
            font-size: 0.85rem; color: #aaa; 
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
    </style>

    <div class="bg-fixed-tech"></div>

    <nav class="navbar navbar-expand-lg fixed-top navbar-cyber">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/home') }}">ComputerStore</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <i class="fa-solid fa-bars text-white"></i>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                            <span class="fw-bold">{{ Auth::user()->name }}</span>
                            <div style="width: 35px; height: 35px; background: #8b5cf6; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        </a>
                        
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark-custom">
                            <li><a class="dropdown-item" href="{{ url('/profile') }}"><i class="fa-solid fa-user me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="{{ url('/cart') }}"><i class="fa-solid fa-cart-shopping me-2"></i> Cart</a></li>
                            <li><a class="dropdown-item" href="{{ url('/order') }}"><i class="fa-solid fa-truck me-2"></i> Order</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="{{ url('/logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container" style="padding-top: 100px; padding-bottom: 50px;">
        
        <h2 class="text-center mb-5" style="font-family: 'Chakra Petch'; font-size: 2.5rem; text-transform: uppercase;">
            All <span style="color: #8b5cf6;">Products</span>
        </h2>

        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    
                    <a href="/detail/{{ $product->id }}" class="tech-card">
                        
                        {{-- Gambar --}}
                        <div class="card-img-wrap">
                            <img src="{{ asset('img/product/' . $product->image_path) }}" alt="{{ $product->name }}">
                            
                            {{-- Hover Actions (Mata & Keranjang) --}}
                            <div class="card-overlay">
                                <span class="btn-action-round" title="View Detail"><i class="fa-solid fa-eye"></i></span>
                                <span class="btn-action-round" title="Add to Cart"><i class="fa-solid fa-cart-plus"></i></span>
                            </div>
                        </div>

                        {{-- Body --}}
                        <div class="card-body-tech">
                            <span class="cat-badge">{{ $product->categories->name }}</span>
                            
                            <h5 class="prod-title">{{ $product->name }}</h5>
                            
                            {{-- ✅ HARGA FIX (Sesuai request Anda) --}}
                            <div class="prod-price">
                                Rp {{ number_format($product->getRawOriginal('price'), 0, ',', '.') }}
                            </div>
                            
                            <p class="prod-desc">
                                {{ Str::limit($product->description, 50, '...') }}
                            </p>
                        </div>
                    </a>

                </div>
            @endforeach
        </div>
    </div>
@endsection