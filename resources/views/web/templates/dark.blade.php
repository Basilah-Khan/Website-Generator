<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $website->website_title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: {{ $website->styles['primary_color'] ?? '#6366f1' }};
            --accent-color: {{ $website->styles['accent_color'] ?? '#a855f7' }};
        }
        body { font-family: 'Space Grotesk', sans-serif; background-color: #0f172a; color: #f8fafc; }
        .navbar { background-color: {{ $website->styles['navbar_color'] ?? '#1e293b' }} !important; border-bottom: 1px solid #334155; }
        .navbar-brand, .nav-link { color: #f8fafc !important; }
        .hero { padding: 150px 0; background: radial-gradient(circle at top right, var(--primary-color), #0f172a); }
        .section { padding: 100px 0; }
        .service-card { border: 1px solid #334155; border-radius: 20px; background: #1e293b; color: white; transition: all 0.3s; }
        .service-card:hover { border-color: var(--primary-color); box-shadow: 0 0 20px rgba(99, 102, 241, 0.4); }
        .btn-glow { background: var(--primary-color); color: white; border: none; box-shadow: 0 0 15px rgba(99, 102, 241, 0.5); }
        .btn-glow:hover { background: var(--accent-color); color: white; }
        .border-primary { border-color: var(--primary-color) !important; }
        footer { background-color: {{ $website->styles['footer_color'] ?? '#020617' }} !important; padding: 80px 0; border-top: 1px solid #334155; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg py-4 sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="#">{{ strtoupper($website->business_name) }}</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link px-3" href="#about">STORY</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#services">POWER</a></li>
                    <li class="nav-item"><a class="btn btn-glow px-4 ms-3 rounded-pill" href="#">CONTACT</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero text-center">
        <div class="container">
            <h1 class="display-1 fw-bold mb-4" style="letter-spacing: -2px; color: var(--primary-color)">{{ $website->website_title }}</h1>
            <p class="lead mb-5 text-secondary fs-4">{{ $website->tagline }}</p>
            <a href="#services" class="btn btn-glow btn-lg px-5 py-3 rounded-pill">VIEW POWERHOUSE</a>
        </div>
    </header>

    <section id="about" class="section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1540553016722-983e48a2cd10?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-5 shadow-2xl" alt="About">
                </div>
                <div class="col-lg-6 px-lg-5">
                    <h2 class="display-4 fw-bold mb-4">THE STORY</h2>
                    <p class="lead text-secondary mb-5">{{ $website->about_section }}</p>
                    <div class="border-start border-4 border-primary ps-4">
                        <h5 class="fw-bold fs-2">"NO COMPROMISE. ONLY RESULTS."</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <h2 class="display-4 fw-bold m-0">ELITE<br>SERVICES</h2>
                <p class="text-secondary m-0">UNMATCHED QUALITY IN EVERY DROP.</p>
            </div>
            <div class="row g-4">
                @php $icons = ['⚡', '🔥', '💎', '🎯']; @endphp
                @foreach($website->services as $index => $service)
                    <div class="col-md-6 col-lg-3">
                        <div class="card service-card h-100 p-5">
                            <div class="fs-1 mb-4">{{ $icons[$index % count($icons)] }}</div>
                            <h4 class="fw-bold mb-3 h4">{{ strtoupper($service) }}</h4>
                            <p class="small text-secondary m-0">DOMINATE YOUR FIELD WITH OUR EXPERT SOLUTIONS.</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="text-center">
        <div class="container">
            <h2 class="fw-bold mb-5">{{ strtoupper($website->business_name) }}</h2>
            <div class="d-flex justify-content-center gap-4 mb-5">
                <a href="#" class="text-secondary text-decoration-none">INSTAGRAM</a>
                <a href="#" class="text-secondary text-decoration-none">TWITTER</a>
                <a href="#" class="text-secondary text-decoration-none">LINKEDIN</a>
            </div>
            <p class="text-secondary opacity-50">&copy; {{ date('Y') }} BUILT BY AI. DOMINANCE ENSURED.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
