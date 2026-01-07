    <!DOCTYPE html>
    <html lang="en" style="overflow: hidden; height: 100%;">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>ComputerStore - {{ $titlePage }}</title>
        
        {{-- Bootstrap 5 --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        
        {{-- Font Awesome --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

        {{-- Google Fonts --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

        {{-- Favicon --}}
        <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

        {{-- Custom CSS (Sama persis dengan Login) --}}
        <style>
            /* Reset & Fixed Layout */
            html, body {
                font-family: 'Poppins', sans-serif;
                height: 100%;
                margin: 0;
                overflow: hidden;
            }

            body {
                background: linear-gradient(45deg, #1a0533, #3a0461, #000000, #240a4a);
                background-size: 300% 300%;
                animation: gradientShift 12s ease infinite;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #fff;
            }

            @keyframes gradientShift {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            /* Card Style */
            .card-login {
                background: rgba(25, 25, 25, 0.75);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(139, 92, 246, 0.25);
                box-shadow: 0 0 40px rgba(139, 92, 246, 0.2);
                overflow: hidden;
                opacity: 0;
                transform: scale(0.95);
                animation: popIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            @keyframes popIn { to { opacity: 1; transform: scale(1); } }

            h2.fw-bold { color: #ffffff; letter-spacing: 0.5px; }
            .text-secondary-custom { color: #e5e7eb !important; }

            /* Input Form Custom */
            .form-custom {
                background-color: rgba(255, 255, 255, 0.07) !important;
                border: 1px solid rgba(255, 255, 255, 0.15);
                color: #ffffff !important;
                padding-left: 50px;
                height: 55px;
                font-weight: 400;
                transition: all 0.3s ease;
            }

            .form-custom:focus {
                background-color: rgba(255, 255, 255, 0.12) !important;
                border-color: #a78bfa;
                color: #ffffff !important;
                box-shadow: 0 0 0 4px rgba(167, 139, 250, 0.15);
                transform: translateY(-2px);
            }

            .form-custom::placeholder { color: #bbb; opacity: 1; }

            /* Autofill Fix */
            input:-webkit-autofill,
            input:-webkit-autofill:hover, 
            input:-webkit-autofill:focus, 
            input:-webkit-autofill:active {
                -webkit-box-shadow: 0 0 0 30px #2a2a2a inset !important;
                -webkit-text-fill-color: white !important;
                transition: background-color 5000s ease-in-out 0s;
            }

            .input-icon {
                position: absolute;
                left: 20px;
                top: 50%;
                transform: translateY(-50%);
                color: #a78bfa;
                z-index: 10;
                font-size: 1.1rem;
                transition: 0.3s;
            }
            
            .form-group:focus-within .input-icon {
                color: #fff;
                filter: drop-shadow(0 0 5px rgba(167, 139, 250, 0.8));
            }

            /* Button & Link */
            .btn-primary-custom {
                background: linear-gradient(90deg, #7c3aed, #5b21b6, #7c3aed);
                background-size: 200% auto;
                border: none;
                color: white;
                font-weight: 600;
                letter-spacing: 1px;
                transition: all 0.4s ease;
            }
            .btn-primary-custom:hover {
                background-position: right center;
                transform: translateY(-3px);
                box-shadow: 0 10px 25px -5px rgba(124, 58, 237, 0.6);
            }
            .link-custom { color: #c4b5fd; transition: 0.3s; display: inline-block; }
            .link-custom:hover { color: #fff; transform: translateX(5px); }

            /* Animations */
            .img-floating { animation: floatImage 5s ease-in-out infinite; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.3)); }
            @keyframes floatImage { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
            
            .fade-in-up { opacity: 0; transform: translateY(15px); animation: fadeInUp 0.6s ease forwards; }
            .delay-1 { animation-delay: 0.2s; }
            .delay-2 { animation-delay: 0.3s; }
            .delay-3 { animation-delay: 0.4s; }
            @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }

        </style>
    </head>
    <body>

    <div class="container h-100">
        <div class="row h-100 justify-content-center align-items-center">
            <div class="col-xl-10 col-lg-12 col-md-10">
                
                {{-- Tambahkan class 'position-relative' di sini agar tombol back nempel di card --}}
                <div class="card card-login rounded-5 position-relative">
                    
                    {{-- TOMBOL BACK (KEMBALI KE INDEX) --}}
                    <a href="{{ url('/') }}" class="btn btn-sm btn-outline-light position-absolute top-0 start-0 m-4 rounded-circle d-flex align-items-center justify-content-center" 
                       style="width: 40px; height: 40px; z-index: 10; border-color: rgba(255,255,255,0.2); backdrop-filter: blur(5px);"
                       title="Back to Home">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>

                    <div class="row g-0">
                        
                        {{-- Image Section --}}
                        <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center p-5" style="background: rgba(0,0,0,0.3);">
                            <img src="{{ url('img/register.webp') }}" alt="Register Illustration" class="img-fluid img-floating" style="max-height: 400px;">
                        </div>

                        {{-- Form Section --}}
                        <div class="col-lg-6 d-flex align-items-center py-4">
                            <div class="p-4 p-md-5 w-100">
                                <div class="text-center mb-4 fade-in-up">
                                    <h2 class="fw-bold mb-2">Create Account</h2>
                                    <p class="text-secondary-custom small">Join ComputerStore today!</p>
                                </div>

                                {{-- Alerts --}}
                                @if ($message = Session::get('success'))
                                <div class="alert alert-success bg-transparent border-success text-success fade-in-up" role="alert">
                                    <i class="fa-solid fa-check-circle me-2"></i> {{ $message }}
                                </div>
                                @endif
                                @if ($message = Session::get('failed'))
                                <div class="alert alert-danger bg-transparent border-danger text-danger fade-in-up" role="alert">
                                    <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $message }}
                                </div>
                                @endif

                                <form class="user" method="POST" action="register">
                                    @csrf
                                    
                                    {{-- Full Name --}}
                                    <div class="form-group mb-3 position-relative fade-in-up delay-1">
                                        <i class="fa-solid fa-user input-icon"></i>
                                        <input type="text" class="form-control form-custom rounded-4 @error('name') is-invalid @enderror" 
                                            id="exampleFirstName" placeholder="Full Name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Email --}}
                                    <div class="form-group mb-3 position-relative fade-in-up delay-1">
                                        <i class="fa-solid fa-envelope input-icon"></i>
                                        <input type="email" class="form-control form-custom rounded-4 @error('email') is-invalid @enderror" 
                                            id="exampleInputEmail" placeholder="Email Address" name="email" value="{{ old('email') }}" required>
                                        @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Passwords Row --}}
                                    <div class="row fade-in-up delay-2">
                                        <div class="col-sm-6 mb-3">
                                            <div class="position-relative">
                                                <i class="fa-solid fa-lock input-icon"></i>
                                                <input type="password" class="form-control form-custom rounded-4 @error('password') is-invalid @enderror"
                                                    id="exampleInputPassword" placeholder="Password" name="password" required>
                                                @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-6 mb-3">
                                            <div class="position-relative">
                                                <i class="fa-solid fa-shield-halved input-icon"></i>
                                                <input type="password" class="form-control form-custom rounded-4"
                                                    id="exampleRepeatPassword" placeholder="Repeat Pass" name="password2" required>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-4 mt-2 fade-in-up delay-3">
                                        Register Account <i class="fa-solid fa-user-plus ms-2"></i>
                                    </button>
                                </form>

                                <hr class="border-secondary my-4 opacity-25 fade-in-up delay-3">

                                <div class="text-center fade-in-up delay-3">
                                    <a class="small link-custom text-decoration-none fw-semibold" href="{{ url('/login') }}">
                                        Already have an account? Login! <i class="fa-solid fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
    </html>