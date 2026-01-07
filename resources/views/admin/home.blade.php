@extends('layouts.adminmain')

@section('content')
{{-- 1. LOAD FONTS --}}
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- 2. CSS CUSTOM DASHBOARD --}}
<style>
    :root {
        --primary-neon: #8b5cf6;
        --secondary-neon: #d946ef;
        --success-neon: #34d399;
        --warning-neon: #facc15;
        --info-neon: #38bdf8;
        --dark-bg: #0f172a;
    }

    /* Kita targetkan class content-wrapper milik layout */
    .content-wrapper {
        background: var(--dark-bg) !important;
        color: #f3f4f6;
        font-family: 'Poppins', sans-serif;
    }

    h1.page-title {
        font-family: 'Chakra Petch', sans-serif;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 30px;
        color: #fff;
        text-shadow: 0 0 10px rgba(139, 92, 246, 0.5);
    }

    /* --- INFO BOX CYBER STYLE --- */
    .info-box-cyber {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        transition: 0.3s;
        position: relative;
        overflow: hidden;
        min-height: 120px;
    }
    
    .info-box-cyber:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }

    /* Icon Box */
    .icon-box {
        width: 70px; height: 70px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem;
        margin-right: 20px;
        background: rgba(255, 255, 255, 0.05);
        box-shadow: 0 0 15px rgba(0,0,0,0.2);
    }

    .info-content { flex-grow: 1; }
    .info-text { font-size: 0.9rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
    .info-number {
        font-family: 'Chakra Petch', sans-serif;
        font-size: 1.8rem; font-weight: 700; color: #fff;
        display: block; line-height: 1.2;
    }
    .info-sub { font-size: 0.8rem; opacity: 0.6; }

    /* Variasi Warna Neon */
    .box-primary .icon-box { color: var(--primary-neon); border: 1px solid var(--primary-neon); box-shadow: 0 0 10px rgba(139, 92, 246, 0.3); }
    .box-success .icon-box { color: var(--success-neon); border: 1px solid var(--success-neon); box-shadow: 0 0 10px rgba(52, 211, 153, 0.3); }
    .box-warning .icon-box { color: var(--warning-neon); border: 1px solid var(--warning-neon); box-shadow: 0 0 10px rgba(250, 204, 21, 0.3); }
    .box-info .icon-box { color: var(--info-neon); border: 1px solid var(--info-neon); box-shadow: 0 0 10px rgba(56, 189, 248, 0.3); }
</style>

{{-- 3. LOGIC PERHITUNGAN --}}
@php
    $allOrders = $order instanceof \Illuminate\Database\Eloquent\Builder ? $order->get() : $order;
    $totalIncome = 0;
    foreach($allOrders as $ord) {
        // Membersihkan format Rp/Titik agar jadi angka murni
        $cleanVal = (float) preg_replace('/[^\d]/', '', $ord->total_price);
        $totalIncome += $cleanVal;
    }
@endphp

{{-- HAPUS <div class="content-wrapper"> DISINI KARENA SUDAH ADA DI LAYOUT --}}
<div class="container-fluid pt-4">
    
    <h1 class="page-title"><i class="fa-solid fa-gauge-high me-2"></i> Dashboard Overview</h1>

    <div class="row g-4">
        
        {{-- 1. PRODUCT TOTAL --}}
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box-cyber box-info">
                <div class="icon-box">
                    <i class="fa-solid fa-computer"></i>
                </div>
                <div class="info-content">
                    <span class="info-text">Products</span>
                    <span class="info-number">{{ $product->count() }}</span>
                    <span class="info-sub">Total Items</span>
                </div>
            </div>
        </div>

        {{-- 2. INCOME (TOTAL SALES) --}}
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box-cyber box-success">
                <div class="icon-box">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
                <div class="info-content">
                    <span class="info-text">Income</span>
                    <span class="info-number" style="font-size: 1.4rem;">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </span>
                    <span class="info-sub">Total Revenue</span>
                </div>
            </div>
        </div>

        {{-- 3. SALES COUNT --}}
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box-cyber box-primary">
                <div class="icon-box">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <div class="info-content">
                    <span class="info-text">Sales</span>
                    <span class="info-number">{{ $order->count() }}</span>
                    <span class="info-sub">Transactions</span>
                </div>
            </div>
        </div>

        {{-- 4. NEW CUSTOMER --}}
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box-cyber box-warning">
                <div class="icon-box">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="info-content">
                    <span class="info-text">Customers</span>
                    <span class="info-number">{{ $user->count() }}</span>
                    <span class="info-sub">Registered Users</span>
                </div>
            </div>
        </div>

    </div>

    {{-- WELCOME BANNER --}}
    <div class="row mt-5">
        <div class="col-12">
            <div class="info-box-cyber" style="flex-direction: column; align-items: flex-start; min-height: 200px;">
                <h4 style="font-family: 'Chakra Petch'; margin-bottom: 10px;">Welcome Back, Admin!</h4>
                <p style="color: #94a3b8;">
                    Manage your products, track your sales, and monitor user activity from this control center.
                </p>
                <a href="{{ url('/') }}" class="btn btn-outline-light mt-3" style="border-radius: 20px; font-size: 0.9rem;">
                    <i class="fa-solid fa-globe me-2"></i> View Website
                </a>
            </div>
        </div>
    </div>

</div>
@endsection