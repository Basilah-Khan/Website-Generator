<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $website->website_title }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            color: #1a1a1a;
            line-height: 1.6;
        }
        .hero-section {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            padding: 100px 0;
            color: white;
            text-align: center;
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .hero-tagline {
            font-size: 1.5rem;
            opacity: 0.9;
            font-weight: 300;
        }
        .section-padding {
            padding: 80px 0;
        }
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 2.5rem;
            text-align: center;
            position: relative;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: #4f46e5;
            margin: 15px auto 0;
            border-radius: 2px;
        }
        .service-card {
            border: none;
            padding: 30px;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            height: 100%;
        }
        .service-card:hover {
            transform: translateY(-10px);
        }
        .service-icon {
            width: 50px;
            height: 50px;
            background: #4f46e5;
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }
        .about-text {
            font-size: 1.2rem;
            color: #4b5563;
        }
        footer {
            background: #111827;
            color: #9ca3af;
            padding: 50px 0;
        }
    </style>
</head>
<body>

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">{{ $website->business_name }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-primary ms-lg-3 px-4" href="#contact">Get Started</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <h1 class="hero-title">{{ $website->website_title }}</h1>
            <p class="hero-tagline">{{ $website->tagline }}</p>
            <div class="mt-5">
                <a href="#about" class="btn btn-light btn-lg px-5 py-3 fw-bold rounded-pill shadow-lg" style="color: #4f46e5;">Discover More</a>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section id="about" class="section-padding bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0 text-center">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" alt="About" class="img-fluid rounded-4 shadow">
                </div>
                <div class="col-lg-6 px-lg-5">
                    <h2 class="section-title text-start ms-0">About Us</h2>
                    <p class="about-text">
                        {{ $website->about_section }}
                    </p>
                    <p class="text-muted mt-4">
                        Experience excellence and innovation with {{ $website->business_name }}. We are dedicated to providing the best {{ strtolower($website->business_type) }} solutions tailored to your needs.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section-padding">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="row g-4 mt-2">
                @php
                    $services = is_array($website->services) ? $website->services : json_decode($website->services, true);
                    $icons = ['⚡', '💎', '🎯', '🚀', '🛠️', '📈'];
                @endphp
                @foreach($services as $index => $service)
                    <div class="col-md-6 col-lg-3">
                        <div class="service-card text-center">
                            <div class="service-icon mx-auto">{{ $icons[$index % count($icons)] }}</div>
                            <h4 class="fw-bold h5">{{ $service }}</h4>
                            <p class="small text-muted mb-0">High-quality solution designed specifically for your business growth and efficiency.</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <h4 class="text-white mb-4">{{ $website->business_name }}</h4>
            <div class="mb-4">
                <a href="#" class="text-muted mx-2 text-decoration-none">Privacy Policy</a>
                <a href="#" class="text-muted mx-2 text-decoration-none">Terms of Service</a>
                <a href="#" class="text-muted mx-2 text-decoration-none">Contact Us</a>
            </div>
            <p>&copy; {{ date('Y') }} {{ $website->business_name }}. Powered by AI Website Builder.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
