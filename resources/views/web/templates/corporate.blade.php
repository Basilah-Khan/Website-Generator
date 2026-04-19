<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $website->website_title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: {{ $website->styles['primary_color'] ?? '#0f172a' }};
            --accent-color: {{ $website->styles['accent_color'] ?? '#1e293b' }};
        }
        body { font-family: 'Outfit', sans-serif; background-color: #ffffff; color: #334155; }
        .navbar { background-color: {{ $website->styles['navbar_color'] ?? '#ffffff' }} !important; border-bottom: 1px solid #e2e8f0; }
        .navbar-brand { color: #020617 !important; font-weight: 700; letter-spacing: -1px; }
        .hero { padding: 100px 0; background-color: #f8fafc; }
        .section { padding: 80px 0; }
        .section-title { font-weight: 700; color: #0f172a; margin-bottom: 40px; }
        .service-item { border-left: 2px solid #e2e8f0; padding-left: 30px; margin-bottom: 40px; transition: border-color 0.3s; }
        .service-item:hover { border-color: var(--primary-color); }
        .btn-dark-custom { background: var(--primary-color); color: white; border: none; padding: 12px 30px; font-weight: 500; }
        .btn-dark-custom:hover { background: var(--accent-color); color: white; }
        footer { background-color: {{ $website->styles['footer_color'] ?? '#ffffff' }} !important; padding: 60px 0; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand fs-4" href="#">{{ $website->business_name }}</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-dark fw-500" href="#about">EXPERTSE</a></li>
                    <li class="nav-item"><a class="nav-link text-dark fw-500" href="#services">SOLUTIONS</a></li>
                    <li class="nav-item"><a class="btn btn-dark-custom ms-4" href="#">GET IN TOUCH</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="display-3 fw-bold text-dark mb-4">{{ $website->website_title }}</h1>
                    <p class="lead text-muted mb-5 fs-4">{{ $website->tagline }}</p>
                    <a href="#services" class="btn btn-dark-custom btn-lg rounded-0 px-5">OUR CAPABILITIES</a>
                </div>
            </div>
        </div>
    </header>

    <section id="about" class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h2 class="section-title">A COMMITMENT TO EXCELLENCE.</h2>
                </div>
                <div class="col-lg-8">
                    <p class="lead text-muted lh-lg mb-0">{{ $website->about_section }}</p>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">PROFESSIONAL SERVICES</h2>
            <div class="row mt-5">
                @foreach($website->services as $service)
                    <div class="col-md-6 px-lg-5">
                        <div class="service-item">
                            <h4 class="fw-bold text-dark mb-3">{{ strtoupper($service) }}</h4>
                            <p class="text-muted mb-0">Delivering precision and professional standards in every engagement we undertake.</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-4 text-md-start mb-4 mb-md-0">
                    <h5 class="fw-bold">{{ $website->business_name }}</h5>
                </div>
                <div class="col-md-8 text-md-end">
                    <p class="text-muted small mb-0">&copy; {{ date('Y') }} All Rights Reserved. Professional AI Builder.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
