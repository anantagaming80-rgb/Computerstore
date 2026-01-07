@extends('layouts.user')

@section('content')
{{-- 1. LOAD FONTS --}}
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

{{-- 2. CUSTOM CSS --}}
<style>
    /* Variabel Tema */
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

    /* Background Animation */
    .bg-fixed-tech {
        position: fixed; inset: 0;
        background: radial-gradient(circle at 50% 0%, #2e0249, #000000 60%);
        z-index: -2;
    }

    /* --- NAVBAR STYLE (SAMA DENGAN HOME) --- */
    .navbar-cyber {
        background: rgba(15, 15, 15, 0.95);
        border-bottom: 1px solid rgba(139, 92, 246, 0.3);
        padding: 15px 0;
        backdrop-filter: blur(10px);
    }
    .navbar-brand {
        font-family: 'Chakra Petch', sans-serif; font-size: 1.5rem; font-weight: 700; color: #fff !important;
    }

    /* FIX DROPDOWN DARK MODE */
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
        background-color: var(--primary-neon) !important;
        color: #fff !important;
    }
    .dropdown-divider { border-top: 1px solid rgba(255,255,255,0.1); }


    /* --- PROFILE CARD STYLE --- */
    .profile-card {
        background: rgba(20, 20, 20, 0.6);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(139, 92, 246, 0.3);
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 0 40px rgba(139, 92, 246, 0.15);
        position: relative;
        overflow: hidden;
    }

    .profile-avatar-glow {
        width: 100px; height: 100px;
        background: linear-gradient(135deg, var(--primary-neon), var(--secondary-neon));
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2.5rem; color: #fff;
        margin: 0 auto 20px;
        box-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
        border: 3px solid rgba(255,255,255,0.1);
    }

    h1.page-title {
        font-family: 'Chakra Petch', sans-serif;
        font-weight: 700; text-transform: uppercase;
        letter-spacing: 2px; text-align: center; margin-bottom: 30px;
        background: linear-gradient(to right, #fff, #d946ef);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }

    .form-label { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 8px; font-weight: 500; }

    .form-control-cyber {
        background-color: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff !important;
        padding: 12px 15px; border-radius: 8px; transition: 0.3s;
    }
    .form-control-cyber:focus {
        background-color: rgba(255, 255, 255, 0.1);
        border-color: var(--primary-neon);
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.2);
        color: #fff;
    }

    .btn-cyber-submit {
        background: linear-gradient(90deg, var(--primary-neon), var(--secondary-neon));
        border: none; color: white;
        padding: 14px; border-radius: 8px;
        font-family: 'Chakra Petch', sans-serif;
        font-weight: 600; text-transform: uppercase; letter-spacing: 1px;
        transition: 0.3s; margin-top: 10px; width: 100%;
        box-shadow: 0 5px 15px rgba(139, 92, 246, 0.3);
    }
    .btn-cyber-submit:hover {
        background: linear-gradient(90deg, #7c3aed, #c026d3);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.5);
        color: white;
    }

    .alert-cyber {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.4);
        color: #34d399;
        border-radius: 8px;
        backdrop-filter: blur(5px);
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

<div class="container d-flex flex-column align-items-center justify-content-center" style="min-height: 100vh; padding-top: 100px; padding-bottom: 50px;">
    
    <div class="col-lg-6 col-md-8 col-sm-12">
        <div class="profile-card">
            
            <div class="profile-avatar-glow">
                <i class="fa-solid fa-user-astronaut"></i>
            </div>

            <h1 class="page-title">Edit Profile</h1>

            @if ($message = Session::get('success'))
            <div class="alert alert-cyber d-flex align-items-center mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>
                <div class="ms-2">{{ $message }}</div>
            </div>
            @endif

            <form method="POST" action="{{ url('profile') }}">
                @csrf
                
                <div class="mb-4">
                    <label for="name" class="form-label"><i class="fa-solid fa-user me-2"></i>Full Name</label>
                    <input type="text" class="form-control form-control-cyber" id="name" name="name" required value="{{ auth()->user()->name }}">
                </div>
                
                <div class="mb-4">
                    <label for="email" class="form-label"><i class="fa-solid fa-envelope me-2"></i>Email Address</label>
                    <input type="email" class="form-control form-control-cyber" id="email" name="email" required value="{{ auth()->user()->email }}">
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label"><i class="fa-solid fa-lock me-2"></i>New Password</label>
                    <input type="password" class="form-control form-control-cyber" id="password" name="password" placeholder="••••••••">
                    <div class="form-text mt-2" style="color: rgba(255,255,255,0.4); font-size: 0.8rem;">
                        Leave it blank if you don't want to change the password.
                    </div>
                </div>
                
                <button type="submit" class="btn btn-cyber-submit">
                    Save Changes <i class="fa-solid fa-floppy-disk ms-2"></i>
                </button>

            </form>
        </div>
    </div>
</div>
@endsection