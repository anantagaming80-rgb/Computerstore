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

    .bg-fixed-tech {
        position: fixed; inset: 0;
        background: radial-gradient(circle at 70% 80%, #2e0249, #000000 60%);
        z-index: -2;
    }

    /* --- NAVBAR STYLE (Sama dengan Home/Profile) --- */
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

    /* --- CART ITEMS STYLE --- */
    .cart-item {
        background: linear-gradient(145deg, #121212, #1e0b2b);
        border: 1px solid rgba(139, 92, 246, 0.15);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        transition: 0.3s;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
    }
    .cart-item:hover {
        border-color: var(--primary-neon);
        box-shadow: 0 5px 20px rgba(139, 92, 246, 0.2);
        transform: translateX(5px);
    }

    .cart-img-box {
        width: 100px; height: 100px;
        background: rgba(255,255,255,0.02);
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        padding: 5px;
    }
    .cart-img-box img { max-width: 100%; max-height: 100%; object-fit: contain; }

    .item-title { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 1.1rem; color: #fff; margin-bottom: 5px; }
    .item-qty { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 5px; }
    .item-price { font-family: 'Chakra Petch', sans-serif; font-weight: 700; color: var(--secondary-neon); font-size: 1.1rem; }

    /* Buttons */
    .btn-icon-cyber {
        width: 40px; height: 40px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        transition: 0.3s; border: none; text-decoration: none;
    }
    .btn-trash { background: rgba(220, 53, 69, 0.1); color: #ef4444; border: 1px solid rgba(220, 53, 69, 0.3); }
    .btn-trash:hover { background: #ef4444; color: white; box-shadow: 0 0 15px rgba(239, 68, 68, 0.4); }
    
    .btn-check-one { background: rgba(139, 92, 246, 0.1); color: var(--primary-neon); border: 1px solid rgba(139, 92, 246, 0.3); }
    .btn-check-one:hover { background: var(--primary-neon); color: white; box-shadow: 0 0 15px rgba(139, 92, 246, 0.4); }

    /* --- CHECKOUT PANEL (KANAN) --- */
    .checkout-panel {
        background: rgba(20, 20, 20, 0.6);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(139, 92, 246, 0.3);
        border-radius: 16px;
        padding: 30px;
        position: sticky;
        top: 100px; /* Sticky effect */
    }

    .summary-title { font-family: 'Chakra Petch'; text-transform: uppercase; font-weight: 700; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px; }
    
    .total-label { color: var(--text-muted); }
    .total-value { font-family: 'Chakra Petch'; font-size: 1.5rem; font-weight: 700; color: #fff; text-shadow: 0 0 10px rgba(139, 92, 246, 0.5); }

    /* Custom Radio Payment */
    .payment-option {
        display: block; position: relative;
        cursor: pointer; margin-bottom: 10px;
    }
    .payment-option input { position: absolute; opacity: 0; cursor: pointer; }
    .payment-box {
        display: flex; align-items: center; gap: 10px;
        padding: 12px; border-radius: 8px;
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.1);
        transition: 0.3s;
    }
    .payment-option input:checked ~ .payment-box {
        background: rgba(139, 92, 246, 0.15);
        border-color: var(--primary-neon);
        color: #fff;
    }
    .payment-box i { width: 25px; text-align: center; }

    /* Textarea */
    .form-control-cyber {
        background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.1); color: #fff;
    }
    .form-control-cyber:focus {
        background: rgba(0,0,0,0.5); border-color: var(--primary-neon); color: #fff; box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }

    .btn-cyber-checkout {
        background: linear-gradient(90deg, var(--primary-neon), var(--secondary-neon));
        border: none; color: white; padding: 15px; width: 100%; border-radius: 8px;
        font-family: 'Chakra Petch'; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;
        transition: 0.3s; margin-top: 20px;
    }
    .btn-cyber-checkout:hover {
        box-shadow: 0 0 20px rgba(139, 92, 246, 0.5); transform: translateY(-2px); color: #fff;
    }

    /* Empty State */
    .empty-cart {
        text-align: center; padding: 50px 20px;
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

@php $totalPrice = 0; @endphp

<div class="container" style="padding-top: 100px; padding-bottom: 50px;">
    
    <h1 class="mb-4" style="font-family: 'Chakra Petch'; font-weight: 700;">My <span style="color: var(--primary-neon)">Cart</span></h1>

    @if (count($carts) > 0)
    <div class="row">
        
        {{-- KOLOM KIRI: DAFTAR BARANG --}}
        <div class="col-lg-8">
            @foreach ($carts as $cart)
                
                {{-- Hitung Subtotal Item & Total (Pakai pembersih harga agar akurat) --}}
                @php
                    // Ambil harga asli (bersihkan non-angka)
                    $cleanPrice = (float) preg_replace('/[^\d]/', '', $cart->products->price);
                    $subtotal = $cleanPrice * $cart->quantity;
                    $totalPrice += $subtotal;
                @endphp

                <div class="cart-item">
                    {{-- Gambar --}}
                    <div class="col-3 col-md-2">
                        <div class="cart-img-box">
                            <img src="{{ asset('img/product/' . $cart->products->image_path) }}" alt="...">
                        </div>
                    </div>

                    {{-- Info Produk --}}
                    <div class="col-6 col-md-7 ps-3">
                        <h5 class="item-title">{{ $cart->products->name }}</h5>
                        <div class="item-qty">
                            <i class="fa-solid fa-xmark small me-1"></i> {{ $cart->quantity }} pcs
                        </div>
                        <div class="item-price">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </div>
                    </div>

                    {{-- Aksi (Delete & Check One) --}}
                    <div class="col-3 col-md-3 d-flex justify-content-end gap-2 align-items-center">
                        {{-- Form Delete --}}
                        <form action="{{ url('/deletecart') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $cart->id }}">
                            <button type="submit" class="btn-icon-cyber btn-trash" title="Remove Item">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                        
                        {{-- Checkout Satu Item --}}
                        <a href="{{ url('checkout/'.$cart->id) }}" class="btn-icon-cyber btn-check-one" title="Checkout This Item">
                            <i class="fa-solid fa-check"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- KOLOM KANAN: CHECKOUT PANEL (STICKY) --}}
        <div class="col-lg-4">
            <form action="/checkout" method="post" class="checkout-panel">
                @csrf
                
                <h4 class="summary-title">Order Summary</h4>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="total-label">Total Payment</span>
                    <span class="total-value">
                        Rp {{ number_format($totalPrice, 0, ',', '.') }}
                    </span>
                </div>

                {{-- Payment Methods --}}
                <div class="mb-4">
                    <label class="mb-2 text-white small">Payment Method</label>
                    
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="COD (Cash On Delivery)" checked>
                        <div class="payment-box">
                            <i class="fa-solid fa-money-bill text-success"></i> COD (Cash On Delivery)
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="Bank Transfer">
                        <div class="payment-box">
                            <i class="fa-solid fa-building-columns text-primary"></i> Bank Transfer
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="E-Wallet">
                        <div class="payment-box">
                            <i class="fa-solid fa-wallet text-warning"></i> E-Wallet
                        </div>
                    </label>
                </div>

                {{-- Address --}}
                <div class="mb-3">
                    <label for="address" class="mb-2 text-white small">Delivery Address</label>
                    <textarea class="form-control form-control-cyber" id="address" 
                        placeholder="Enter full address..." style="height: 100px" name="address" required></textarea>
                </div>

                <button type="submit" class="btn-cyber-checkout">
                    Checkout All Items <i class="fa-solid fa-arrow-right ms-2"></i>
                </button>

            </form>
        </div>

    </div>

    @else
    {{-- TAMPILAN JIKA KERANJANG KOSONG --}}
    <div class="empty-cart mt-5">
        <i class="fa-solid fa-cart-shopping fa-4x mb-4 text-secondary opacity-50"></i>
        <h3 class="text-white">Your cart is empty</h3>
        <p class="text-muted">Looks like you haven't added anything to your cart yet.</p>
        <a href="{{ url('/home') }}" class="btn btn-primary mt-3 px-4 py-2 rounded-pill">
            Start Shopping
        </a>
    </div>
    @endif

</div>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (Session::get('success'))
<script>
    Swal.fire({
        title: "Checkout Success!",
        text: "Your order has been placed successfully.",
        icon: "success",
        background: "#1a1a1a",
        color: "#fff",
        confirmButtonColor: "#8b5cf6"
    });
</script>
@endif
@endsection