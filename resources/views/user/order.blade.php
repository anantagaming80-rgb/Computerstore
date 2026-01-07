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
        --status-pending: #facc15;
        --status-success: #34d399;
        --status-cancel: #f87171;
    } 

    body {
        background-color: var(--dark-bg) !important;
        color: var(--text-light) !important;
        font-family: 'Poppins', sans-serif;
    }

    .bg-fixed-tech {
        position: fixed; inset: 0;
        background: radial-gradient(circle at 20% 50%, #2e0249, #000000 70%);
        z-index: -2;
    }

    /* --- NAVBAR STYLE (Konsisten) --- */
    .navbar-cyber {
        background: rgba(15, 15, 15, 0.95);
        border-bottom: 1px solid rgba(139, 92, 246, 0.3);
        padding: 15px 0;
        backdrop-filter: blur(10px);
    }
    .navbar-brand {
        font-family: 'Chakra Petch', sans-serif; font-size: 1.5rem; font-weight: 700; color: #fff !important;
    }
    .dropdown-menu-dark-custom {
        background-color: #1a1a1a !important;
        border: 1px solid rgba(139, 92, 246, 0.3);
        box-shadow: 0 5px 15px rgba(0,0,0,0.5);
    }
    .dropdown-item { color: #ccc !important; padding: 10px 20px; display: flex; align-items: center; transition: 0.2s; }
    .dropdown-item:hover { background-color: var(--primary-neon) !important; color: #fff !important; }
    .dropdown-divider { border-top: 1px solid rgba(255,255,255,0.1); }

    /* --- ORDER CARD STYLE --- */
    .order-card {
        background: linear-gradient(145deg, #121212, #1a1a1a);
        border: 1px solid rgba(139, 92, 246, 0.15);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        transition: 0.3s;
        position: relative;
        overflow: hidden;
    }
    .order-card:hover {
        border-color: var(--primary-neon);
        box-shadow: 0 5px 20px rgba(139, 92, 246, 0.15);
        transform: translateY(-3px);
    }
    /* Aksen garis di kiri card */
    .order-card::before {
        content: ''; position: absolute; left: 0; top: 0; bottom: 0;
        width: 4px; background: var(--primary-neon);
    }

    /* Gambar Produk */
    .order-img-box {
        width: 100px; height: 100px;
        background: rgba(255,255,255,0.02);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        padding: 5px;
    }
    .order-img-box img { max-width: 100%; max-height: 100%; object-fit: contain; }

    /* Text Styles */
    .order-title { font-family: 'Chakra Petch', sans-serif; font-weight: 700; font-size: 1.1rem; color: #fff; margin-bottom: 5px; }
    .order-date { font-size: 0.85rem; color: var(--text-muted); margin-bottom: 10px; display: flex; align-items: center; gap: 5px; }
    
    .price-label { font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; }
    .price-value { font-family: 'Chakra Petch'; font-size: 1.2rem; font-weight: 700; color: var(--secondary-neon); }

    /* Status Badges */
    .badge-status {
        padding: 6px 15px; border-radius: 30px; font-size: 0.8rem; font-weight: 600;
        display: inline-flex; align-items: center; gap: 6px;
        text-transform: uppercase; letter-spacing: 1px;
    }
    .status-pending { background: rgba(250, 204, 21, 0.1); color: var(--status-pending); border: 1px solid rgba(250, 204, 21, 0.3); }
    .status-success { background: rgba(52, 211, 153, 0.1); color: var(--status-success); border: 1px solid rgba(52, 211, 153, 0.3); }
    .status-cancel { background: rgba(248, 113, 113, 0.1); color: var(--status-cancel); border: 1px solid rgba(248, 113, 113, 0.3); }

    /* Button Export */
    .btn-receipt {
        background: transparent; border: 1px solid var(--primary-neon); color: var(--primary-neon);
        padding: 8px 20px; border-radius: 6px; font-size: 0.9rem; transition: 0.3s;
        text-decoration: none; display: inline-block; margin-top: 10px;
    }
    .btn-receipt:hover {
        background: var(--primary-neon); color: #fff; box-shadow: 0 0 15px rgba(139, 92, 246, 0.4);
    }

    /* Empty State */
    .empty-state {
        text-align: center; padding: 60px 20px;
        background: rgba(255,255,255,0.02); border-radius: 16px; border: 1px dashed rgba(255,255,255,0.1);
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

<div class="container" style="padding-top: 100px; padding-bottom: 50px;">
    
    <h1 class="mb-5 text-center" style="font-family: 'Chakra Petch'; font-weight: 700; text-transform: uppercase;">
        My <span style="color: var(--primary-neon)">Orders</span>
    </h1>

    @if (count($orders) > 0)
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                @foreach ($orders as $order)
                <div class="order-card">
                    <div class="row align-items-center">
                        
                        {{-- 1. Gambar Produk --}}
                        <div class="col-12 col-md-2 mb-3 mb-md-0 d-flex justify-content-center">
                            <div class="order-img-box">
                                <img src="{{ asset('img/product/' . $order->products->image_path) }}" alt="Product Image">
                            </div>
                        </div>

                        {{-- 2. Detail Produk --}}
                        <div class="col-12 col-md-4 mb-3 mb-md-0 text-center text-md-start">
                            <h5 class="order-title">{{ $order->products->name }}</h5>
                            <div class="order-date">
                                <i class="fa-regular fa-calendar"></i> {{ $order->created_at->format('d M Y, H:i') }}
                            </div>
                            <small class="text-secondary">Qty: {{ $order->quantity }} pcs</small>
                        </div>

                        {{-- 3. Total Harga --}}
                        <div class="col-6 col-md-3 text-center text-md-start">
                            <div class="price-label">Total Amount</div>
                            <div class="price-value">
                                {{-- Menampilkan harga normal tanpa bagi 10, menggunakan floatval agar aman --}}
                                Rp {{ number_format((float)$order->total_price, 0, ',', '.') }}
                            </div>
                        </div>

                        {{-- 4. Status & Action --}}
                        <div class="col-6 col-md-3 text-end d-flex flex-column align-items-end justify-content-center">
                            
                            {{-- Logic Status Badge --}}
                            @if ($order->delivery_status == 'P')
                                <span class="badge-status status-pending">
                                    <i class="fa-solid fa-clock-rotate-left"></i> Pending
                                </span>
                            @elseif ($order->delivery_status == 'S')
                                <span class="badge-status status-success">
                                    <i class="fa-solid fa-check-circle"></i> Success
                                </span>
                            @elseif ($order->delivery_status == 'C')
                                <span class="badge-status status-cancel">
                                    <i class="fa-solid fa-circle-xmark"></i> Canceled
                                </span>
                            @endif

                            {{-- Export Button --}}
                            <a href="/ordertopdf/{{ $order->id }}" class="btn-receipt">
                                <i class="fa-solid fa-file-invoice me-2"></i> Receipt
                            </a>
                        </div>

                    </div>
                </div>
                @endforeach

            </div>
        </div>
    @else
        {{-- Empty State --}}
        <div class="empty-state mt-4">
            <i class="fa-solid fa-box-open fa-4x mb-4 text-secondary opacity-50"></i>
            <h3 class="text-white">No orders yet</h3>
            <p class="text-muted">It looks like you haven't made any orders. Let's find something cool!</p>
            <a href="{{ url('/home') }}" class="btn btn-primary mt-3 px-4 py-2 rounded-pill">
                Go to Catalog
            </a>
        </div>
    @endif

</div>
@endsection