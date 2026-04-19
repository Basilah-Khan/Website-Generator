<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $website->website_title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: {{ $website->styles['primary_color'] ?? '#6366f1' }};
            --accent-color: {{ $website->styles['accent_color'] ?? '#a855f7' }};
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        .navbar { background-color: {{ $website->styles['navbar_color'] ?? 'white' }} !important; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); }
        .text-primary { color: var(--primary-color) !important; }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: var(--accent-color); border-color: var(--accent-color); shadow: 0 4px 14px rgba(0,0,0,0.1); }
        .hero { padding: 120px 0; background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%); color: white; }
        .section { padding: 80px 0; }
        .service-card { border: none; border-radius: 16px; transition: transform 0.3s; box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1); }
        .service-card:hover { transform: translateY(-10px); }
        footer { background-color: {{ $website->styles['footer_color'] ?? '#f1f5f9' }} !important; padding: 60px 0; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">{{ $website->business_name }}</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="btn btn-primary px-4 ms-3" href="#">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3 text-primary">{{ $website->website_title }}</h1>
            <p class="lead mb-5 opacity-90">{{ $website->tagline }}</p>
            <a href="#services" class="btn btn-light btn-lg px-5 py-3 fw-bold rounded-pill">Explore Our Services</a>
        </div>
    </header>

    <section id="about" class="section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 px-lg-5">
                    <h2 class="display-5 fw-bold mb-4">About Our Business</h2>
                    <p class="lead text-muted">{{ $website->about_section }}</p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1522071823991-b9671f9d7f1f?auto=format&fit=crop&w=800&q=80" class="img-fluid rounded-4 shadow-lg" alt="About">
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section bg-white">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5">Our Core Services</h2>
            <div class="row g-4">
                @php $icons = ['✨', '🛠️', '📈', '🚀']; @endphp
                @foreach($website->services as $index => $service)
                    <div class="col-md-6 col-lg-3">
                        <div class="card service-card h-100 p-4 text-center">
                            <div class="fs-1 mb-3">{{ $icons[$index % count($icons)] }}</div>
                            <h4 class="fw-bold h5">{{ $service }}</h4>
                            <p class="small text-muted">Excellence and quality in every detail of our work.</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="text-center">
        <div class="container">
            <h3 class="fw-bold mb-4">{{ $website->business_name }}</h3>
            <p class="text-muted mb-4">&copy; {{ date('Y') }} All rights reserved. Created with AI Builder.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
