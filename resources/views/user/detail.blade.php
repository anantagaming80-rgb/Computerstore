@extends('layouts.user')

@section('content')
{{-- 1. LOAD FONTS --}}
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- 2. CUSTOM CSS --}}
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

    /* Background Fixed */
    .bg-fixed-tech {
        position: fixed; inset: 0;
        background: radial-gradient(circle at 30% 20%, #2e0249, #000000 70%);
        z-index: -2;
    }

    /* --- NAVBAR STYLE (Konsisten dengan Home) --- */
    .navbar-cyber {
        background: rgba(15, 15, 15, 0.95);
        border-bottom: 1px solid rgba(139, 92, 246, 0.3);
        padding: 15px 0;
        backdrop-filter: blur(10px);
    }
    .navbar-brand {
        font-family: 'Chakra Petch', sans-serif; font-size: 1.5rem; font-weight: 700; color: #fff !important;
    }
    /* Dropdown Fix */
    .dropdown-menu-dark-custom {
        background-color: #1a1a1a !important;
        border: 1px solid rgba(139, 92, 246, 0.3);
        box-shadow: 0 5px 15px rgba(0,0,0,0.5);
    }
    .dropdown-item { color: #ccc !important; padding: 10px 20px; display: flex; align-items: center; transition: 0.2s; }
    .dropdown-item:hover { background-color: var(--primary-neon) !important; color: #fff !important; }
    .dropdown-divider { border-top: 1px solid rgba(255,255,255,0.1); }


    /* --- DETAIL PAGE STYLE --- */
    
    /* Container Kaca */
    .detail-container {
        background: rgba(20, 20, 20, 0.6);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(139, 92, 246, 0.2);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 0 50px rgba(0,0,0,0.5);
        margin-top: 40px;
        position: relative; /* Penting untuk posisi tombol back */
    }

    /* Image Area */
    .img-glow-wrap {
        position: relative;
        display: flex; justify-content: center; align-items: center;
        padding: 20px;
        border-radius: 15px;
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(255,255,255,0.05);
        height: 100%; min-height: 400px;
    }
    /* Glow effect behind image */
    .img-glow-wrap::before {
        content: ''; position: absolute;
        width: 60%; height: 60%;
        background: var(--primary-neon);
        filter: blur(80px); opacity: 0.2;
        z-index: 0;
    }
    .img-product {
        position: relative; z-index: 1;
        max-height: 400px; width: 100%; object-fit: contain;
        filter: drop-shadow(0 10px 20px rgba(0,0,0,0.5));
        transition: 0.5s;
    }
    .img-product:hover { transform: scale(1.05) rotate(2deg); }

    /* Info Area */
    .badge-cat {
        border: 1px solid var(--primary-neon); color: var(--primary-neon);
        padding: 5px 12px; border-radius: 30px; font-size: 0.8rem;
        text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; display: inline-block;
    }
    
    h1.prod-name {
        font-family: 'Chakra Petch', sans-serif; font-weight: 700; font-size: 2.5rem;
        color: #fff; margin-bottom: 10px; line-height: 1.2;
    }

    .prod-price {
        font-family: 'Chakra Petch', sans-serif; font-size: 2rem; font-weight: 700;
        color: var(--secondary-neon); margin-bottom: 20px;
        text-shadow: 0 0 20px rgba(217, 70, 239, 0.3);
    }

    .prod-desc {
        color: #bbb; line-height: 1.6; font-size: 1rem; margin-bottom: 30px;
    }

    .stock-label {
        font-size: 0.9rem; color: #fff; margin-bottom: 10px; display: block;
    }

    /* Quantity Input Styling */
    .qty-box {
        background: #111; border: 1px solid #444; border-radius: 8px;
        display: flex; align-items: center; width: fit-content; overflow: hidden;
    }
    .btn-qty {
        background: #222; border: none; color: #fff; width: 45px; height: 45px;
        font-size: 1.2rem; transition: 0.2s;
    }
    .btn-qty:hover { background: var(--primary-neon); }
    .input-qty {
        background: transparent; border: none; color: #fff; width: 60px; text-align: center;
        font-family: 'Chakra Petch', sans-serif; font-weight: 700;
    }
    .input-qty:focus { outline: none; background: transparent; color: #fff; }

    /* Add to Cart Button */
    .btn-cyber-cart {
        background: linear-gradient(90deg, var(--primary-neon), var(--secondary-neon));
        border: none; color: white;
        padding: 12px 40px; border-radius: 8px;
        font-family: 'Chakra Petch', sans-serif; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;
        transition: 0.3s; margin-top: 0;
        box-shadow: 0 5px 20px rgba(139, 92, 246, 0.4);
    }
    .btn-cyber-cart:hover {
        transform: translateY(-2px); box-shadow: 0 10px 30px rgba(139, 92, 246, 0.6); color: white;
    }
    .btn-cyber-cart:disabled {
        background: #444; cursor: not-allowed; box-shadow: none;
    }

    /* Toast Notification */
    .toast-cyber {
        background: rgba(20, 20, 20, 0.95);
        border: 1px solid var(--primary-neon);
        color: #fff; box-shadow: 0 0 20px rgba(139, 92, 246, 0.2);
    }
    
    /* Tombol Back Custom */
    .btn-back-custom {
        display: inline-flex; align-items: center; justify-content: center;
        width: 40px; height: 40px; border-radius: 50%;
        background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
        color: #fff; text-decoration: none; transition: 0.3s;
        position: absolute; top: 20px; left: 20px; z-index: 10;
        backdrop-filter: blur(5px);
    }
    .btn-back-custom:hover {
        background: var(--primary-neon); border-color: var(--primary-neon);
        transform: translateX(-3px); box-shadow: 0 0 15px rgba(139, 92, 246, 0.4);
        color: #fff;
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
                        <li><hr class="dropdown-divider bg-secondary opacity-25"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="{{ url('/logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ url('/logout') }}" method="POST" class="d-none"> @csrf </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>


<div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh; padding-top: 80px; padding-bottom: 50px;">
    
    <div class="detail-container w-100">
        
        {{-- TOMBOL BACK (BARU) --}}
        <a href="{{ url('/home') }}" class="btn-back-custom" title="Back to Home">
            <i class="fa-solid fa-arrow-left"></i>
        </a>

        <div class="row align-items-center pt-4"> {{-- Tambah padding-top agar tidak tertutup tombol back --}}
            
            {{-- Kiri: Gambar Produk --}}
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="img-glow-wrap">
                    <img src="{{ url('img/product/'.$product->image_path) }}" alt="{{ $product->name }}" class="img-product">
                </div>
            </div>

            {{-- Kanan: Info Produk --}}
            <div class="col-lg-7 ps-lg-5">
                
                {{-- Kategori Badge --}}
                <span class="badge-cat">{{ $product->categories->name }}</span>

                {{-- Judul --}}
                <h1 class="prod-name">{{ $product->name }}</h1>

                {{-- Harga (Fix Logic) --}}
                <div class="prod-price">
                    Rp {{ number_format((float) preg_replace('/[^\d]/', '', $product->price), 0, ',', '.') }}
                </div>

                {{-- Deskripsi --}}
                <p class="prod-desc">
                    {{ $product->description }}
                </p>

                {{-- Stock Info --}}
                <span class="stock-label">
                    <i class="fa-solid fa-box me-2 text-secondary"></i> 
                    Availability: 
                    @if($product->stock > 0)
                        <span class="text-success fw-bold">{{ $product->stock }} Units</span>
                    @else
                        <span class="text-danger fw-bold">Out of Stock</span>
                    @endif
                </span>

                <hr class="border-secondary opacity-25 my-4">

                {{-- Form Add to Cart --}}
                <form action="{{ url('/cart') }}" method="POST">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="d-flex align-items-end gap-4 flex-wrap">
                        
                        {{-- Quantity Selector Custom --}}
                        <div>
                            <label class="mb-2 text-secondary small">Quantity</label>
                            <div class="qty-box">
                                <button type="button" class="btn-qty" id="btn-minus"><i class="fa-solid fa-minus"></i></button>
                                <input type="text" class="input-qty" id="quantity" name="quantity" value="1" readonly>
                                <button type="button" class="btn-qty" id="btn-plus"><i class="fa-solid fa-plus"></i></button>
                            </div>
                        </div>

                        {{-- Tombol Submit --}}
                        <button type="submit" class="btn btn-cyber-cart" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                            <i class="fa-solid fa-cart-plus me-2"></i> Add to Cart
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

</div>

{{-- Toast Notification Custom --}}
@if ($message = Session::get('success'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div class="toast toast-cyber show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-dark text-white border-bottom border-secondary">
            <strong class="me-auto text-primary-neon"><i class="fa-solid fa-check-circle me-1"></i> Success</strong>
            <small>Just now</small>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            {{ $message }}
        </div>
    </div>
</div>
@endif
  
{{-- Memuat Script Eksternal (Jika ada logic JS quantity di file ini) --}}
<script src="{{ url('js/quantity.js') }}"></script>
{{-- Opsional: Inline JS untuk Quantity jika file external bermasalah --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnMinus = document.getElementById('btn-minus');
        const btnPlus = document.getElementById('btn-plus');
        const inputQty = document.getElementById('quantity');
        const maxStock = {{ $product->stock }};

        if(btnMinus && btnPlus && inputQty) {
            btnMinus.addEventListener('click', function() {
                let val = parseInt(inputQty.value);
                if(val > 1) inputQty.value = val - 1;
            });
            btnPlus.addEventListener('click', function() {
                let val = parseInt(inputQty.value);
                if(val < maxStock) inputQty.value = val + 1;
            });
        }
    });
</script>
<script src="{{ url('js/toast.js') }}"></script>
@endsection