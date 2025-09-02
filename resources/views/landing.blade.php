<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{app()->getLocale() == 'ar' ? 'rtl' : 'ltr'}}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Emkan - Digital Government Services Platform</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #13a38b;
            --primary-dark: #0f8271;
            --primary-light: #16c4a6;
            --secondary-color: #f8f9fa;
            --text-dark: #2d3748;
            --text-light: #718096;
            --bg-primary: #ffffff;
            --bg-secondary: #f8f9fa;
            --bg-tertiary: #e9ecef;
            --border-color: #dee2e6;
            --shadow-color: rgba(0, 0, 0, 0.1);
        }

        [data-theme="dark"] {
            --primary-color: #16c4a6;
            --primary-dark: #13a38b;
            --primary-light: #1ae0be;
            --secondary-color: #1f2937;
            --text-dark: #f9fafb;
            --text-light: #d1d5db;
            --bg-primary: #111827;
            --bg-secondary: #1f2937;
            --bg-tertiary: #374151;
            --border-color: #4b5563;
            --shadow-color: rgba(0, 0, 0, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            background-color: var(--bg-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Header Styles */
        .navbar {
            background: var(--bg-primary) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px var(--shadow-color);
            padding: 1rem 0;
            transition: background-color 0.3s ease;
        }

        /* Dark mode toggle button */
        #darkModeToggle {
            background: none !important;
            color: var(--text-dark) !important;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }

        #darkModeToggle:hover {
            color: var(--primary-color) !important;
        }

        .navbar-brand {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color) !important;
            text-decoration: none;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        .bg-purple{
            background-color:#13a38b
        }


        /* RTL navbar fixes when using default (LTR) Bootstrap CSS */
        html[dir="rtl"] .navbar .navbar-nav.ms-auto { margin-left: 0 !important; margin-right: auto !important; }
        html[dir="rtl"] .navbar .nav-item.ms-3 { margin-left: 0 !important; margin-right: 1rem !important; }
        html[dir="rtl"] .navbar .dropdown-menu { text-align: right; }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(19, 163, 139, 0.3);
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
            padding: 12rem 0 10rem;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.1)" points="0,1000 1000,0 1000,1000"/></svg>');
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .hero-image {
            position: relative;
            z-index: 2;
        }

        .hero-image img {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        /* Hero Animated Background */
        .hero-animated-bg {
            position: absolute;
            inset: 0;
            z-index: 1;
            overflow: hidden;
            pointer-events: none;
        }
        /* Subtle animated world map layer */
        .hero-map-bg {
            position: absolute;
            inset: 0;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 800"><defs><linearGradient id="mgrad" x1="0" y1="0" x2="1" y2="0"><stop offset="0%" stop-color="%23ffffff" stop-opacity="0.33"/><stop offset="100%" stop-color="%23ffffff" stop-opacity="0.18"/></linearGradient></defs><g fill="url(%23mgrad)" opacity="0.9"><path d="M140 320c60-50 160-70 240-40 70 30 130 30 180-10 70-55 200-70 300-20 50 25 110 30 160 5 70-35 175-30 235 10 40 25 100 35 160 20 90-25 210-10 270 35 40 30 35 70-20 90-60 20-150 10-210-20-45-23-100-20-150 5-60 30-150 35-210 10-55-22-125-20-175 5-85 45-235 40-315-10-40-25-100-30-150-15-70 20-170 10-230-25-45-27-50-60-15-80z"/><path d="M260 540c40-30 90-30 130-10 35 18 35 50-5 75-48 30-115 35-155 10-30-20-25-45 30-75z"/><path d="M1180 500c65-20 110 10 130 45 20 35-20 70-85 80-55 10-105-10-115-45-10-30 20-65 70-80z"/><path d="M760 590c95-25 165 15 180 60 12 36-28 70-110 80-70 8-135-12-150-50-12-32 18-70 80-90z"/></g></svg>');
            background-repeat: no-repeat;
            background-position: 50% 50%;
            background-size: 120% auto;
            opacity: 0.12;
            animation: mapFloat 60s ease-in-out infinite alternate;
            transform: translateZ(0);
        }
        @keyframes mapFloat {
            0% { background-position: 46% 50%; transform: scale(1); }
            100% { background-position: 54% 50%; transform: scale(1.04); }
        }
        .hero-animated-bg .layer {
            position: absolute;
            left: -50%;
            width: 200%;
            height: 60%;
        }
        .hero-animated-bg .wave1 { bottom: -2px; opacity: 0.45; animation: wave-left 28s linear infinite; }
        .hero-animated-bg .wave2 { bottom: -8px; opacity: 0.30; animation: wave-right 36s linear infinite; }
        @keyframes wave-left { from { transform: translateX(0); } to { transform: translateX(-25%); } }
        @keyframes wave-right { from { transform: translateX(0); } to { transform: translateX(25%); } }
        @media (max-width: 768px) { .hero-animated-bg .layer { height: 48%; } }
        @media (prefers-reduced-motion: reduce) {
            .hero-animated-bg .wave1,
            .hero-animated-bg .wave2 { animation: none; }
            .hero-map-bg { animation: none; }
        }

        /* Services Section */
        .services-section {
            padding: 6rem 0;
            background: var(--secondary-color);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-light);
            font-size: 1.1rem;
            margin-bottom: 4rem;
        }

        .service-card {
            background: var(--bg-primary);
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: 0 10px 30px var(--shadow-color);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid var(--border-color);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px var(--shadow-color);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }

        .service-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .service-description {
            color: var(--text-light);
            line-height: 1.6;
        }

        /* Features Section */
        .features-section {
            padding: 6rem 0;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.5rem;
            color: white;
            font-size: 1.5rem;
        }

        .feature-content h4 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .feature-content p {
            color: var(--text-light);
            margin: 0;
        }

        /* Stats Section */
        .stats-section {
            background: var(--primary-color);
            color: white;
            padding: 4rem 0;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            display: block;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Footer */
        .footer {
            background: var(--bg-tertiary);
            color: var(--text-dark);
            padding: 3rem 0 1rem;
            border-top: 1px solid var(--border-color);
        }

        .footer h3,
        .footer h5 {
            color: var(--text-dark) !important;
        }

        .footer p {
            color: var(--text-light) !important;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: var(--text-light);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--primary-color);
        }

        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            color: white;
            margin-right: 0.5rem;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        /* Footer text colors for dark mode */
        .footer .text-white {
            color: var(--text-dark) !important;
        }

        .footer .text-light {
            color: var(--text-light) !important;
        }

        /* Footer border color */
        .footer hr {
            border-color: var(--border-color) !important;
        }

        /* Investment Areas Section */
        .investment-section {
            padding: 6rem 0;
            background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-tertiary) 100%);
        }

        .investment-card {
            background: var(--bg-primary);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px var(--shadow-color);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            border: 1px solid var(--border-color);
        }

        .investment-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px var(--shadow-color);
        }

        .investment-image {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .investment-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, var(--primary-color), var(--primary-light));
            opacity: 0.8;
        }

        .investment-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .investment-content {
            padding: 2rem;
        }

        .investment-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .investment-description {
            color: var(--text-light);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .investment-features {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .investment-features li {
            padding: 0.5rem 0;
            color: var(--text-light);
            position: relative;
            padding-left: 1.5rem;
        }

        .investment-features li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--primary-color);
            font-weight: bold;
        }

        .investment-stats {
            background: var(--secondary-color);
            padding: 1.5rem;
            border-radius: 15px;
            margin-top: 1.5rem;
        }

        .investment-stat {
            text-align: center;
            margin-bottom: 1rem;
        }

        .investment-stat:last-child {
            margin-bottom: 0;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            display: block;
        }

        .stat-desc {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .feature-item {
                flex-direction: column;
                text-align: center;
            }

            .feature-icon {
                margin-right: 0;
                margin-bottom: 1rem;
            }

            .investment-image {
                height: 200px;
            }
        }
        /* Ensure login/register buttons render well in the collapsed mobile menu */
        @media (max-width: 991.98px) {
            .navbar .navbar-collapse { padding-top: .5rem; }
            .navbar .navbar-nav { padding: .25rem 0; }
            .navbar .navbar-nav .nav-item { margin: .25rem 0; }
            /* Remove horizontal margins that can cause overflow in collapsed menu */
            .navbar .navbar-nav .nav-item.ms-3 { margin-left: 0 !important; margin-right: 0 !important; }
            /* Make action buttons full width and stacked for better tap targets */
            .navbar .navbar-nav .nav-item .btn { width: 100%; display: inline-block; }
        }
    </style>
</head>
<body>
    <!-- Mobile navbar buttons fix -->
    <style>

    </style>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
             {{--  {{__('Emkan')}}--}}
                <img src="{{asset('assets/images/emkan-logo_gg.jpeg')}}" alt="logo" class="img-fluid" style="width: 100px; height: 50px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">{{__('Home')}}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">{{__('Services')}}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">{{__('Features')}}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#investment">{{__('Investment')}}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">{{__('Contact')}}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('welcome', app()->getLocale() == 'ar' ? 'en' : 'ar') }}">
                            <i class="fas fa-globe "></i> {{ app()->getLocale() == 'ar' ? 'English' : 'العربية' }}
                        </a>
                    </li>
                    <li class="nav-item mt-2">
                        <button class="nav-link btn btn-link p-0 border-0" id="darkModeToggle" aria-label="Toggle dark mode">
                            <i class="fas fa-moon" id="darkModeIcon"></i>
                        </button>
                    </li>
                    <li class="nav-item ms-3">
                        <a class="btn btn-primary" href="{{ route('login', app()->getLocale()) }}">{{__('Login')}}</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a class="btn btn-primary" href="{{ route('register', app()->getLocale()) }}">{{__('Register')}}</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <!-- Hero animated background (decorative) -->
        <div class="hero-animated-bg" aria-hidden="true">
            <div class="hero-map-bg"></div>
            <svg class="layer wave1" viewBox="0 0 1200 300" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="heroGrad1" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#ffffff" stop-opacity="0.0"/>
                        <stop offset="100%" stop-color="#ffffff" stop-opacity="0.15"/>
                    </linearGradient>
                </defs>
                <path d="M0,200 C200,260 400,140 600,200 C800,260 1000,160 1200,200 L1200,300 L0,300 Z" fill="url(#heroGrad1)"/>
                <path d="M0,220 C250,170 450,260 700,210 C900,170 1100,260 1200,230 L1200,300 L0,300 Z" fill="#ffffff" opacity="0.18"/>
            </svg>
            <svg class="layer wave2" viewBox="0 0 1200 300" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="heroGrad2" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#ffffff" stop-opacity="0.0"/>
                        <stop offset="100%" stop-color="#ffffff" stop-opacity="0.12"/>
                    </linearGradient>
                </defs>
                <path d="M0,210 C180,150 380,240 560,190 C760,130 980,240 1200,190 L1200,300 L0,300 Z" fill="url(#heroGrad2)"/>
            </svg>
        </div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">{{__('Digital Government Services Platform')}}</h1>
                        <p class="hero-subtitle">
                            {{__('Streamline your government interactions with our comprehensive digital platform. Access services, submit applications, and manage your government affairs efficiently.')}}
                        </p>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="{{ route('register', app()->getLocale()) }}" class="btn btn-primary btn-lg">{{__('Get Started')}}</a>
                            <a href="#services" class="btn btn-outline-light btn-lg">{{__('Learn More')}}</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-3 text-center">
                    <div class="hero-image">
                        <div class="hero-services-card p-4 rounded-4 shadow-lg">
                            <div class=" align-items-center mb-3 ">
                                <div class="bg-purple rounded-circle p-2 me-3">
                                    <i class="fas fa-building text-white"></i>
                                    <div class="row justify-content-center">
                                        <h5 class="hero-services-title text-white">{{__('Government Services')}}</h5>
                                    </div>
                                </div>

                            </div>
                            <div class="row g-3 ">
                                <div class="col-6 ">
                                    <div class=" p-3 rounded text-center bg-purple">
                                        <i class="fas fa-file-alt text-white  fs-4 mb-2"></i>
                                        <small class=" d-block text-white ">{{ __('Applications') }}</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-purple p-3 rounded text-center">
                                        <i class="fas fa-credit-card text-white fs-4 mb-2"></i>
                                        <small class="text-white d-block">{{ __('Payments') }}</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-purple p-3 rounded text-center">
                                        <i class="fas fa-chart-bar text-white fs-4 mb-2"></i>
                                        <small class="text-white d-block">{{ __('Reports') }}</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-purple p-3 rounded text-center">
                                        <i class="fas fa-users text-white fs-4 mb-2"></i>
                                        <small class="text-white d-block">{{ __('Support') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="section-title">{{ __('Our Services') }}</h2>
            <p class="section-subtitle">
                {{ __('Comprehensive digital solutions for all your government service needs') }}
            </p>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h3 class="service-title">{{ __('Document Processing') }}</h3>
                        <p class="service-description">
                            {{ __('Submit and track your official documents online. Fast, secure, and efficient processing for all your paperwork needs.') }}
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="service-title">{{ __('Mobile Services') }}</h3>
                        <p class="service-description">
                            {{ __('Access government services on the go with our mobile-optimized platform. Available 24/7 from anywhere.') }}
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="service-title">{{ __('Secure Transactions') }}</h3>
                        <p class="service-description">
                            {{ __('Bank-level security for all your transactions. Your data and privacy are our top priorities.') }}
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 class="service-title">{{ __('Real-time Updates') }}</h3>
                        <p class="service-description">
                            {{ __('Get instant notifications about your application status and important updates via SMS and email.') }}
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3 class="service-title">{{ __('24/7 Support') }}</h3>
                        <p class="service-description">
                            {{ __('Our dedicated support team is available around the clock to assist you with any questions or issues.') }}
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="service-icon">
                            <i class="fas fa-language"></i>
                        </div>
                        <h3 class="service-title">{{ __('Multi-language') }}</h3>
                        <p class="service-description">
                            {{ __('Available in multiple languages to serve our diverse community with equal accessibility and convenience.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title text-start">{{ __('Why Choose Emkan?') }}</h2>
                    <p class="section-subtitle text-start">
                        {{ __('Experience the future of government services with our innovative platform') }}
                    </p>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <div class="feature-content">
                            <h4>{{ __('Fast Processing') }}</h4>
                            <p>{{ __('Reduce processing time by up to 80% with our automated systems and streamlined workflows.') }}</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div class="feature-content">
                            <h4>{{ __('User-Friendly Interface') }}</h4>
                            <p>{{ __('Intuitive design that makes complex government processes simple and accessible for everyone.') }}</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="feature-content">
                            <h4>{{ __('Real-time Analytics') }}</h4>
                            <p>{{ __('Track your applications and get detailed insights with our comprehensive dashboard and reporting tools.') }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="text-center">
                        <div class="bg-primary bg-opacity-10 p-5 rounded-4">
                            <i class="fas fa-laptop-code text-primary" style="font-size: 8rem; opacity: 0.7;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Oman Governorates Dropdown -->
    <section class="governorates-dropdown py-5">
        <div class="container">
            <h2 class="section-title">{{ __('Oman Governorates') }}</h2>
            <p class="section-subtitle">
                {{ __('Explore opportunities across different regions') }}
            </p>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="governorate-select p-2 rounded-3">
                        <select class="form-select form-select-lg shadow-sm mb-3" id="governorateSelect" aria-label="{{ __('Select Governorate') }}">
                            <option selected disabled>{{ __('Select a Governorate') }}</option>
                            <option value="muscat">{{ __('Muscat Governorate') }}</option>
                            <option value="dhofar">{{ __('Dhofar Governorate') }}</option>
                            <option value="musandam">{{ __('Musandam Governorate') }}</option>
                            <option value="buraimi">{{ __('Al Buraimi Governorate') }}</option>
                            <option value="dakhiliyah">{{ __('Ad Dakhiliyah Governorate') }}</option>
                            <option value="batinah-north">{{ __('Al Batinah North Governorate') }}</option>
                            <option value="batinah-south">{{ __('Al Batinah South Governorate') }}</option>
                            <option value="sharqiyah-north">{{ __('Ash Sharqiyah North Governorate') }}</option>
                            <option value="sharqiyah-south">{{ __('Ash Sharqiyah South Governorate') }}</option>
                            <option value="dhahirah">{{ __('Adh Dhahirah Governorate') }}</option>
                            <option value="wusta">{{ __('Al Wusta Governorate') }}</option>
                        </select>
                        <select class="form-select form-select-lg shadow-sm mb-3" id="stateSelect" aria-label="{{ __('Select State') }}" disabled>
                            <option selected disabled>{{ __('Select a State') }}</option>
                        </select>
                    </div>
                    <div id="governorateInfo" class="mt-4 p-4 rounded-3 bg-light border d-none">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-3 fs-4"></i>
                            <h4 class="mb-0" id="governorateName"></h4>
                        </div>
                       <div id="governorateInfo" class="mt-4 p-4 rounded-3 bg-light border d-none">
    <div class="d-flex align-items-center mb-3">
        <i class="fas fa-map-marker-alt text-primary me-3 fs-4"></i>
        <h4 class="mb-0" id="governorateName"></h4>
    </div>
    <!-- 📌 هنا الجدول -->
    <div class="table-responsive">
        <table class="table table-bordered" id="investmentTable">
            <thead>
                <tr>
                    <th>الموقع</th>
                    <th>المساحة</th>
                    <th>نوع الاستثمار</th>
                </tr>
            </thead>
            <tbody id="investmentTableBody">
                <!-- يملأ بالديناميك -->
            </tbody>
        </table>
    </div>
</div>
                        <div id="stateInfo" class="mt-3 d-none">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-location-arrow text-success me-2 fs-5"></i>
                                <h5 class="mb-0" id="stateName"></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .governorates-dropdown {
                background: var(--bg-secondary);
            }
            .governorate-select .form-select {
                border: 1px solid var(--border-color);
                padding: 1rem;
                font-size: 1.1rem;
                background-color: var(--bg-primary);
                color: var(--text-dark);
            }
            .governorate-select .form-select:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 0.25rem rgba(19, 163, 139, 0.25);
            }
            #governorateInfo {
                background: var(--bg-primary) !important;
                border-color: var(--border-color) !important;
            }
            #governorateInfo h4 {
                color: var(--text-dark);
            }
            #governorateInfo p {
                color: var(--text-light) !important;
            }
        </style>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const select = document.getElementById('governorateSelect');
                const info = document.getElementById('governorateInfo');
                const name = document.getElementById('governorateName');
                const description = document.getElementById('governorateDescription');
                const stateSelect = document.getElementById('stateSelect');
                const stateInfo = document.getElementById('stateInfo');
                const stateName = document.getElementById('stateName');

                // Governorate data
                const governorateData = {
                    muscat: {
                        name: "{{ __('Muscat Governorate') }}",
                        description: "{{ __('The capital region and main business hub of Oman, featuring modern infrastructure and key government institutions.') }}"
                    },
                    dhofar: {
                        name: "{{ __('Dhofar Governorate') }}",
                        description: "{{ __('Known for its monsoon season, beautiful beaches, and the Port of Salalah, a major shipping hub.') }}"
                    },
                    musandam: {
                        name: "{{ __('Musandam Governorate') }}",
                        description: "{{ __('Strategic location at Strait of Hormuz, known for its fjords and maritime activities.') }}"
                    },
                    buraimi: {
                        name: "{{ __('Al Buraimi Governorate') }}",
                        description: "{{ __('Border region with rich history and strategic location for trade.') }}"
                    },
                    dakhiliyah: {
                        name: "{{ __('Ad Dakhiliyah Governorate') }}",
                        description: "{{ __('Historical heartland with ancient forts and traditional markets.') }}"
                    },
                    'batinah-north': {
                        name: "{{ __('Al Batinah North Governorate') }}",
                        description: "{{ __('Industrial hub with Sohar Port and major agricultural region.') }}"
                    },
                    'batinah-south': {
                        name: "{{ __('Al Batinah South Governorate') }}",
                        description: "{{ __('Agricultural center with developing industrial areas.') }}"
                    },
                    'sharqiyah-north': {
                        name: "{{ __('Ash Sharqiyah North Governorate') }}",
                        description: "{{ __('Coastal region known for fishing and traditional crafts.') }}"
                    },
                    'sharqiyah-south': {
                        name: "{{ __('Ash Sharqiyah South Governorate') }}",
                        description: "{{ __('Features the Wahiba Sands and coastal tourism opportunities.') }}"
                    },
                    dhahirah: {
                        name: "{{ __('Adh Dhahirah Governorate') }}",
                        description: "{{ __('Border region with developing industrial and mining sectors.') }}"
                    },
                    wusta: {
                        name: "{{ __('Al Wusta Governorate') }}",
                        description: "{{ __('Central region with oil fields and wildlife reserves.') }}"
                    }
                };

                // States data (wilayat) for each governorate
                const statesData = {
                    muscat: [
                        "{{ __('Muscat') }}",
                        "{{ __('Muttrah') }}",
                        "{{ __('Bawshar') }}",
                        "{{ __('Al Seeb') }}",
                        "{{ __('Al Amerat') }}"
                    ],
                    dhofar: [
                        "{{ __('Salalah') }}",
                        "{{ __('Taqah') }}",
                        "{{ __('Mirbat') }}",
                        "{{ __('Rakhyut') }}",
                        "{{ __('Thumrait') }}"
                    ],
                    musandam: [
                        "{{ __('Khasab') }}",
                        "{{ __('Bukha') }}",
                        "{{ __('Daba') }}",
                        "{{ __('Madha') }}"
                    ],
                    buraimi: [
                        "{{ __('Al Buraimi') }}",
                        "{{ __('Mahdah') }}",
                        "{{ __('As Sunaynah') }}"
                    ],
                    dakhiliyah: [
                        "{{ __('Nizwa') }}",
                        "{{ __('Bahla') }}",
                        "{{ __('Adam') }}",
                        "{{ __('Manah') }}",
                        "{{ __('Izki') }}",
                        "{{ __('Samail') }}",
                        "{{ __('Al Hamra') }}",
                        "{{ __('Bidbid') }}"
                    ],
                    'batinah-north': [
                        "{{ __('Sohar') }}",
                        "{{ __('Shinas') }}",
                        "{{ __('Liwa') }}",
                        "{{ __('Saham') }}",
                        "{{ __('Al Khaburah') }}",
                        "{{ __('Al Suwaiq') }}"
                    ],
                    'batinah-south': [
                        "{{ __('Rustaq') }}",
                        "{{ __('Barka') }}",
                        "{{ __('Nakhal') }}",
                        "{{ __('Wadi Al Maawil') }}",
                        "{{ __('Al Awabi') }}",
                        "{{ __('Al Musannah') }}"
                    ],
                    'sharqiyah-north': [
                        "{{ __('Ibra') }}",
                        "{{ __('Al Mudhaibi') }}",
                        "{{ __('Bidiya') }}",
                        "{{ __('Dema Wa Thaieen') }}",
                        "{{ __('Al Qabil') }}",
                        "{{ __('Wadi Bani Khalid') }}"
                    ],
                    'sharqiyah-south': [
                        "{{ __('Sur') }}",
                        "{{ __('Jalan Bani Bu Ali') }}",
                        "{{ __('Jalan Bani Bu Hassan') }}",
                        "{{ __('Masirah') }}"
                    ],
                    dhahirah: [
                        "{{ __('Ibri') }}",
                        "{{ __('Yanqul') }}",
                        "{{ __('Dhank') }}"
                    ],
                    wusta: [
                        "{{ __('Haima') }}",
                        "{{ __('Duqm') }}",
                        "{{ __('Mahout') }}",
                        "{{ __('Al Jazer') }}"
                    ]
                };

                select.addEventListener('change', function() {
                    const selectedValue = this.value;
                    const data = governorateData[selectedValue];

                    // Update info box
                    if (data) {
                        name.textContent = data.name;
                        description.textContent = data.description;
                        info.classList.remove('d-none');
                    } else {
                        info.classList.add('d-none');
                    }

                    // Update states dropdown
                    stateSelect.innerHTML = '';
                    if (statesData[selectedValue]) {
                        stateSelect.disabled = false;
                        const defaultOption = document.createElement('option');
                        defaultOption.selected = true;
                        defaultOption.disabled = true;
                        defaultOption.textContent = "{{ __('Select a State') }}";
                        stateSelect.appendChild(defaultOption);
                        statesData[selectedValue].forEach(function(state) {
                            const option = document.createElement('option');
                            option.value = state;
                            option.textContent = state;
                            stateSelect.appendChild(option);
                        });
                    } else {
                        stateSelect.disabled = true;
                        const defaultOption = document.createElement('option');
                        defaultOption.selected = true;
                        defaultOption.disabled = true;
                        defaultOption.textContent = "{{ __('Select a State') }}";
                        stateSelect.appendChild(defaultOption);
                    }

                    // Hide state info until a state is selected
                    stateInfo.classList.add('d-none');
                    stateName.textContent = '';
                });

                stateSelect.addEventListener('change', function() {
                    const selectedState = this.value;
                    if (selectedState) {
                        stateName.textContent = selectedState;
                        stateInfo.classList.remove('d-none');
                    } else {
                        stateInfo.classList.add('d-none');
                        stateName.textContent = '';
                    }
                });
            });
        </script>
    </section>

    <!-- Investment Areas in Oman Section -->
    <section id="investment" class="investment-section">
        <div class="container">
            <h2 class="section-title">{{ __('Investment Areas in Oman') }}</h2>
            <p class="section-subtitle">
                {{ __('Discover the diverse investment opportunities in Oman, Oman\'s southern jewel') }}
            </p>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="investment-card">
                        <div class="investment-image">
                            <div class="investment-icon">
                                <i class="fas fa-ship"></i>
                            </div>
                        </div>
                        <div class="investment-content">
                            <h3 class="investment-title">{{ __('Maritime & Logistics') }}</h3>
                            <p class="investment-description">
                                {{ __('Leverage Oman\'s strategic location with world-class port facilities and maritime infrastructure connecting Asia, Africa, and Europe.') }}
                            </p>
                            <ul class="investment-features">
                                <li>{{ __('Port of Salalah - Regional hub') }}</li>
                                <li>{{ __('Free zone facilities') }}</li>
                                <li>{{ __('Advanced logistics networks') }}</li>
                                <li>{{ __('Strategic geographic position') }}</li>
                            </ul>
                            <div class="investment-stats">
                                <div class="investment-stat">
                                    <span class="stat-value">5.77M</span>
                                    <span class="stat-desc">{{ __('TEU Annual Capacity') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="investment-card">
                        <div class="investment-image">
                            <div class="investment-icon">
                                <i class="fas fa-leaf"></i>
                            </div>
                        </div>
                        <div class="investment-content">
                            <h3 class="investment-title">{{ __('Agriculture & Fisheries') }}</h3>
                            <p class="investment-description">
                                {{ __('Capitalize on Oman\'s unique monsoon climate and extensive coastline for sustainable agriculture and marine resources.') }}
                            </p>
                            <ul class="investment-features">
                                <li>{{ __('Tropical agriculture potential') }}</li>
                                <li>{{ __('Rich marine biodiversity') }}</li>
                                <li>{{ __('Organic farming opportunities') }}</li>
                                <li>{{ __('Export-oriented production') }}</li>
                            </ul>
                            <div class="investment-stats">
                                <div class="investment-stat">
                                    <span class="stat-value">1,700km</span>
                                    <span class="stat-desc">{{ __('Coastline Length') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="investment-card">
                        <div class="investment-image">
                            <div class="investment-icon">
                                <i class="fas fa-camera"></i>
                            </div>
                        </div>
                        <div class="investment-content">
                            <h3 class="investment-title">{{ __('Tourism & Hospitality') }}</h3>
                            <p class="investment-description">
                                {{ __('Explore investment opportunities in Oman\'s growing tourism sector, featuring pristine beaches, mountains, and cultural heritage.') }}
                            </p>
                            <ul class="investment-features">
                                <li>{{ __('UNESCO World Heritage sites') }}</li>
                                <li>{{ __('Khareef monsoon season') }}</li>
                                <li>{{ __('Eco-tourism potential') }}</li>
                                <li>{{ __('Cultural and historical attractions') }}</li>
                            </ul>
                            <div class="investment-stats">
                                <div class="investment-stat">
                                    <span class="stat-value">2M+</span>
                                    <span class="stat-desc">{{ __('Annual Visitors') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="investment-card">
                        <div class="investment-image">
                            <div class="investment-icon">
                                <i class="fas fa-industry"></i>
                            </div>
                        </div>
                        <div class="investment-content">
                            <h3 class="investment-title">{{ __('Manufacturing & Industry') }}</h3>
                            <p class="investment-description">
                                {{ __('Benefit from Oman\'s industrial infrastructure, skilled workforce, and government incentives for manufacturing investments.') }}
                            </p>
                            <ul class="investment-features">
                                <li>{{ __('Industrial zones and parks') }}</li>
                                <li>{{ __('Skilled local workforce') }}</li>
                                <li>{{ __('Government incentives') }}</li>
                                <li>{{ __('Export facilitation') }}</li>
                            </ul>
                            <div class="investment-stats">
                                <div class="investment-stat">
                                    <span class="stat-value">15+</span>
                                    <span class="stat-desc">{{ __('Industrial Areas') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="investment-card">
                        <div class="investment-image">
                            <div class="investment-icon">
                                <i class="fas fa-wind"></i>
                            </div>
                        </div>
                        <div class="investment-content">
                            <h3 class="investment-title">{{ __('Renewable Energy') }}</h3>
                            <p class="investment-description">
                                {{ __('Harness Oman\'s abundant solar and wind resources for sustainable energy projects and green technology investments.') }}
                            </p>
                            <ul class="investment-features">
                                <li>{{ __('High solar irradiation levels') }}</li>
                                <li>{{ __('Consistent wind patterns') }}</li>
                                <li>{{ __('Government renewable targets') }}</li>
                                <li>{{ __('Grid integration support') }}</li>
                            </ul>
                            <div class="investment-stats">
                                <div class="investment-stat">
                                    <span class="stat-value">2,200</span>
                                    <span class="stat-desc">{{ __('kWh/m² Solar Potential') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="investment-card">
                        <div class="investment-image">
                            <div class="investment-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                        </div>
                        <div class="investment-content">
                            <h3 class="investment-title">{{ __('Education & Technology') }}</h3>
                            <p class="investment-description">
                                {{ __('Invest in Oman\'s growing education sector and emerging technology ecosystem, supported by modern infrastructure.') }}
                            </p>
                            <ul class="investment-features">
                                <li>{{ __('Higher education institutions') }}</li>
                                <li>{{ __('Technology incubators') }}</li>
                                <li>{{ __('Digital infrastructure') }}</li>
                                <li>{{ __('Research and development') }}</li>
                            </ul>
                            <div class="investment-stats">
                                <div class="investment-stat">
                                    <span class="stat-value">50K+</span>
                                    <span class="stat-desc">{{ __('Students Enrolled') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="#contact" class="btn btn-primary btn-lg mt-3">{{ __('Start Your Investment Journey') }}</a>
                <a href="#services" class="btn btn-outline-primary btn-lg mt-3">{{ __('Learn More About Our Services') }}</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number">50K+</span>
                        <span class="stat-label">{{ __('Active Users') }}</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number">200+</span>
                        <span class="stat-label">{{ __('Services Available') }}</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number">99.9%</span>
                        <span class="stat-label">{{ __('Uptime') }}</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">{{ __('Support') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
{{--                    <h3 class="text-white mb-3">{{ __('Emkan') }}</h3>--}}
                    <img  src="{{asset('assets/images/emkan-logo_gg.jpeg')}}" alt="logo" class="img-fluid mb-3" style="width: 100px; height: 50px;">
                    <p class="text-light">
                        {{ __('Your trusted partner for digital government services. Making public services accessible, efficient, and user-friendly.') }}
                    </p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="text-white mb-3">{{ __('Services') }}</h5>
                    <ul class="footer-links">
                        <li><a href="#">{{ __('Document Processing') }}</a></li>
                        <li><a href="#">{{ __('Online Applications') }}</a></li>
                        <li><a href="#">{{ __('Payment Services') }}</a></li>
                        <li><a href="#">{{ __('Status Tracking') }}</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="text-white mb-3">{{ __('Support') }}</h5>
                    <ul class="footer-links">
                        <li><a href="#">{{ __('Help Center') }}</a></li>
                        <li><a href="#">{{ __('Contact Us') }}</a></li>
                        <li><a href="#">{{ __('FAQ') }}</a></li>
                        <li><a href="#">{{ __('Live Chat') }}</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="text-white mb-3">{{ __('Legal') }}</h5>
                    <ul class="footer-links">
                        <li><a href="#">{{ __('Privacy Policy') }}</a></li>
                        <li><a href="#">{{ __('Terms of Service') }}</a></li>
                        <li><a href="#">{{ __('Cookie Policy') }}</a></li>
                        <li><a href="#">{{ __('Accessibility') }}</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="text-white mb-3">{{ __('Company') }}</h5>
                    <ul class="footer-links">
                        <li><a href="#">{{ __('About Us') }}</a></li>
                        <li><a href="#">{{ __('Careers') }}</a></li>
                        <li><a href="#">{{ __('News') }}</a></li>
                        <li><a href="#">{{ __('Partners') }}</a></li>
                    </ul>
                </div>
            </div>

            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">

            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-light mb-0">&copy; 2024 {{ __('Emkan') }}. {{ __('All rights reserved.') }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-light mb-0">{{ __('Made with') }} <i class="fas fa-heart text-danger"></i> {{ __('for better government services') }}</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Smooth Scrolling -->
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            if (window.scrollY > 50) {
                navbar.style.background = isDark ? 'rgba(17, 24, 39, 0.98)' : 'rgba(255, 255, 255, 0.98)';
            } else {
                navbar.style.background = isDark ? 'rgba(17, 24, 39, 0.95)' : 'rgba(255, 255, 255, 0.95)';
            }
        });

        // Dark Mode Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const darkModeIcon = document.getElementById('darkModeIcon');

            // Check for saved theme preference or default to light mode
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);

            // Update icon based on current theme
            function updateIcon(theme) {
                if (theme === 'dark') {
                    darkModeIcon.className = 'fas fa-sun';
                } else {
                    darkModeIcon.className = 'fas fa-moon';
                }
            }

            // Initialize icon
            updateIcon(savedTheme);

            // Toggle theme
            darkModeToggle.addEventListener('click', function() {
                const currentTheme = document.documentElement.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

                document.documentElement.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateIcon(newTheme);

                // Update navbar background immediately
                const navbar = document.querySelector('.navbar');
                const isDark = newTheme === 'dark';
                if (window.scrollY > 50) {
                    navbar.style.background = isDark ? 'rgba(17, 24, 39, 0.98)' : 'rgba(255, 255, 255, 0.98)';
                } else {
                    navbar.style.background = isDark ? 'rgba(17, 24, 39, 0.95)' : 'rgba(255, 255, 255, 0.95)';
                }
            });
        });
    </script>

    <!-- AI Assistant: Floating Chat Widget -->
    <style>
        .ai-launcher {
            position: fixed;
            right: 24px;
            bottom: 24px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            box-shadow: 0 15px 30px rgba(19, 163, 139, 0.35);
            cursor: pointer;
            z-index: 1050;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .ai-launcher:hover { transform: translateY(-3px); box-shadow: 0 18px 36px rgba(19, 163, 139, 0.45); }

        .ai-pulse {
            position: absolute; inset: -6px; border-radius: 50%;
            background: radial-gradient(transparent, rgba(19, 163, 139, 0.15));
            animation: pulse 2.5s ease-in-out infinite;
            z-index: -1;
        }
        @keyframes pulse { 0%{opacity:.6; transform: scale(1)} 70%{opacity:0; transform: scale(1.35)} 100%{opacity:0} }

        .ai-chat {
            position: fixed;
            right: 24px;
            bottom: 96px;
            width: min(420px, 92vw);
            max-height: min(70vh, 720px);
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 30px 80px rgba(0,0,0,.2);
            overflow: hidden;
            display: none;
            flex-direction: column;
            z-index: 1050;
        }
        .ai-chat.open { display: flex; animation: chatIn .18s ease-out; }
        @keyframes chatIn { from { opacity: 0; transform: translateY(8px) scale(.98) } to { opacity:1; transform: translateY(0) scale(1)} }

        .ai-chat-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: #fff;
            padding: 16px 18px;
            display: flex; align-items: center; gap: 12px;
        }
        .ai-avatar { width: 38px; height: 38px; border-radius: 50%; background: rgba(255,255,255,.2); display: grid; place-items: center; }
        .ai-title { font-weight: 700; margin: 0; font-size: 1rem; }
        .ai-subtitle { margin: 0; font-size: .85rem; opacity: .9; }
        .ai-close { margin-left: auto; background: transparent; border: none; color: #fff; font-size: 20px; opacity: .85; }
        .ai-close:hover { opacity: 1; }

        .ai-chat-body { padding: 14px; background: #f8f9fb; overflow-y: auto; }
        .ai-hint { background: #fff; color: var(--text-light); border: 1px dashed #e6e6f0; padding: 10px 12px; border-radius: 12px; font-size: .9rem; margin-bottom: 10px; }

        .ai-msg { display: flex; gap: 10px; margin: 10px 0; }
        .ai-msg.ai { flex-direction: row; }
        .ai-msg.user { flex-direction: row-reverse; }
        .ai-bubble { max-width: 78%; padding: 10px 12px; border-radius: 14px; line-height: 1.4; font-size: .95rem; box-shadow: 0 4px 14px rgba(0,0,0,.06); }
        .ai-msg.ai .ai-bubble { background: #fff; color: var(--primary-color); border-top-left-radius: 6px; }
        .ai-msg.user .ai-bubble { background: linear-gradient(135deg, var(--primary-color), var(--primary-light)); color: #fff; border-top-right-radius: 6px; }
        .ai-time { display: block; font-size: .75rem; color: #9aa0a6; margin-top: 4px; }

        .ai-chat-input { padding: 12px; background: #fff; border-top: 1px solid #eef0f4; display: flex; align-items: center; gap: 10px; }
        .ai-textbox { flex: 1; border: 1px solid #e6e8ef; border-radius: 14px; padding: 12px 14px; outline: none; font-size: .95rem; }
        .ai-textbox:focus { border-color: var(--primary-light); box-shadow: 0 0 0 3px rgba(139,92,246,.12); }
        .ai-send { background: var(--primary-color); color: #fff; border: none; padding: 10px 14px; border-radius: 12px; }
        .ai-suggests { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 6px; }
        .ai-suggest { background: #fff; border: 1px solid #e6e8ef; border-radius: 999px; padding: 6px 10px; font-size: .85rem; color: var(--primary-color); cursor: pointer; }
        .ai-suggest:hover { border-color: var(--primary-light); }

        /* RTL support */
        html[dir="rtl"] .ai-msg.ai { flex-direction: row-reverse; }
        html[dir="rtl"] .ai-msg.user { flex-direction: row; }
        html[dir="rtl"] .ai-chat { right: auto; left: 24px; }
        html[dir="rtl"] .ai-launcher { right: auto; left: 24px; }
    </style>

    <div class="ai-chat" id="aiChat" role="dialog" aria-label="{{ __('AI Assistant') }}" aria-modal="false">
        <div class="ai-chat-header">
            <div class="ai-avatar"><i class="fas fa-robot fa-fw"></i></div>
            <div>
                <p class="ai-title mb-0">{{ __('Emkan AI Assistant') }}</p>
                <p class="ai-subtitle mb-0">{{ __('Ask about services, applications, or payments') }}</p>
            </div>
            <button class="ai-close" id="aiClose" aria-label="{{ __('Close chat') }}"><i class="fas fa-times"></i></button>
        </div>
        <div class="ai-chat-body" id="aiBody">
            <div class="ai-hint"><i class="fas fa-lightbulb me-1"></i> {{ __('Example: "How do I track my application status?"') }}</div>
            <div class="ai-msg ai">
                <div class="ai-bubble">
                    {{ __("Hi there! I'm your AI assistant. How can I help you with Emkan services today?") }}
                    <span class="ai-time">{{ __('Just now') }}</span>
                </div>
            </div>
            <div class="ai-suggests" id="aiSuggests">
                <button class="ai-suggest">{{ __('Service fees') }}</button>
                <button class="ai-suggest">{{ __('Required documents') }}</button>
                <button class="ai-suggest">{{ __('Track my request') }}</button>
                <button class="ai-suggest">{{ __('Payment methods') }}</button>
            </div>
        </div>
        <div class="ai-chat-input">
            <input type="text" id="aiInput" class="ai-textbox" placeholder="{{ __('Type your message...') }}" aria-label="{{ __('Type your message') }}">
            <button class="ai-send" id="aiSend" aria-label="{{ __('Send') }}"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <button class="ai-launcher" id="aiLauncher" aria-label="{{ __('Open AI Assistant') }}">
        <span class="ai-pulse"></span>
        <i class="fas fa-comments"></i>
    </button>

    <script>
        (function(){
            const chat = document.getElementById('aiChat');
            const openBtn = document.getElementById('aiLauncher');
            const closeBtn = document.getElementById('aiClose');
            const body = document.getElementById('aiBody');
            const input = document.getElementById('aiInput');
            const send = document.getElementById('aiSend');
            const suggests = document.getElementById('aiSuggests');
                        const AI_ENDPOINT = "{{ route('ai.respond', app()->getLocale()) }}";
                        const CSRF_TOKEN = document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content');

            function nowTime(){
                try { return new Date().toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'}); } catch(e){ return 'now'; }
            }
            function toggle(open){
                const willOpen = open ?? chat.style.display !== 'flex';
                chat.classList.toggle('open', willOpen);
                chat.setAttribute('aria-modal', willOpen ? 'true' : 'false');
                if(willOpen) setTimeout(()=>input?.focus(), 150);
            }
            function appendMessage(role, text){
                const wrap = document.createElement('div');
                wrap.className = 'ai-msg ' + role;
                const bubble = document.createElement('div');
                bubble.className = 'ai-bubble';
                bubble.innerText = text;
                const time = document.createElement('span');
                time.className = 'ai-time';
                time.textContent = nowTime();
                bubble.appendChild(time);
                wrap.appendChild(bubble);
                body.appendChild(wrap);
                body.scrollTop = body.scrollHeight;
            }
            function mockReply(userText){
                const intents = [
                    {k:/track|status|request/i, a:'You can track your application from the dashboard: Services > My Requests > Status.'},
                    {k:/document|require/i, a:'Most services need a national ID and proof of address. Some may require additional documents depending on the service.'},
                    {k:/fee|price|cost/i, a:'Service fees vary. You can find a breakdown under Services > Pricing, or tell me the specific service to check.'},
                    {k:/payment|pay/i, a:'We support Mada, credit cards, and bank transfers. Payments are secured and you’ll receive an e-receipt.'}
                ];
                const match = intents.find(i=>i.k.test(userText));
                return match ? match.a : 'I can help with services, documents, fees, tracking, and payments. Could you share more details?';
            }
        async function handleSend(){
    const text = (input.value || '').trim();
    if(!text) return;
    appendMessage('user', text);
    input.value='';

    // Typing indicator
    const typingBubble = (function(){
        const wrap = document.createElement('div');
        wrap.className = 'ai-msg ai';
        const bubble = document.createElement('div');
        bubble.className = 'ai-bubble';
        bubble.textContent = 'Typing…';
        const time = document.createElement('span');
        time.className = 'ai-time';
        time.textContent = nowTime();
        bubble.appendChild(time);
        wrap.appendChild(bubble);
        body.appendChild(wrap);
        body.scrollTop = body.scrollHeight;
        return bubble;
    })();

    try {
        const res = await fetch(AI_ENDPOINT, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({ message: text })
        });
        const data = await res.json().catch(()=>({ ok:false, error:'Invalid response' }));

        if (!res.ok || !data.ok) {
            const errMsg = (data && data.error) ? data.error : 'Failed to get AI response.';
            typingBubble.innerHTML = errMsg + '<span class="ai-time">' + nowTime() + '</span>';
        } else {
            const reply = typeof data.reply === 'string' ? data.reply : JSON.stringify(data.reply);
            typingBubble.innerHTML = reply + '<span class="ai-time">' + nowTime() + '</span>';

            // 📌 تحديث قسم الاستثمار في الصفحة
            const governorateInfoBox = document.getElementById('governorateInfo');
            if (governorateInfoBox) {
                governorateInfoBox.classList.remove('d-none');
                document.getElementById('governorateName').textContent = "نتائج الاستثمار";

                // 🟢 مسح الجدول القديم
                const tableBody = document.getElementById('investmentTableBody');
                tableBody.innerHTML = "";

                // 🟢 قسم الرد إلى أسطر (كل سطر = فرصة استثمارية)
                const opportunities = reply.split('\n').filter(line => line.trim() !== "");

                opportunities.forEach(op => {
                    let location = "غير محدد";
                    let size = "غير محدد";
                    let type = "استثمار عام";

                    if (op.includes("إزكي")) location = "إزكي";
                    if (op.includes("مسقط")) location = "مسقط";
                    if (op.includes("صلالة")) location = "صلالة";
                    if (op.match(/\d{3,4}/)) size = op.match(/\d{3,4}/)[0] + " م²";
                    if (op.includes("زراعي")) type = "زراعي";
                    if (op.includes("تجاري")) type = "تجاري";
                    if (op.includes("عقاري")) type = "عقاري";

                    const row = `<tr>
                                    <td>${location}</td>
                                    <td>${size}</td>
                                    <td>${type}</td>
                                 </tr>`;
                    tableBody.insertAdjacentHTML('beforeend', row);
                });
            }
        }
    } catch (e) {
        typingBubble.innerHTML = 'Network error. Please try again.' + '<span class="ai-time">' + nowTime() + '</span>';
    }
}



            openBtn?.addEventListener('click', ()=>toggle(true));
            closeBtn?.addEventListener('click', ()=>toggle(false));
            send?.addEventListener('click', handleSend);
            input?.addEventListener('keydown', (e)=>{ if(e.key==='Enter' && !e.shiftKey){ e.preventDefault(); handleSend(); }});
            suggests?.addEventListener('click', (e)=>{
                const btn = e.target.closest('button');
                if(!btn) return;
                input.value = btn.textContent.trim();
                handleSend();
            });

            // Optional: open on first visit after delay
            setTimeout(()=>{ if(window.matchMedia('(min-width: 768px)').matches) toggle(false); }, 1200);
        })();
    </script>
</body>
</html>
