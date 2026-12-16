<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Arsenal')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-base: #050b17;
            --bg-deep: #0b1326;
            --panel: rgba(12, 18, 31, 0.8);
            --panel-strong: rgba(17, 24, 39, 0.95);
            --line: rgba(118, 147, 188, 0.38);
            --red: #ff5d3a;
            --red-dark: #f7342d;
            --blue: #1ea7ff;
            --text: #edf5ff;
            --muted: #a7b7cf;
        }

        * { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 5rem;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #040a14 0%, #0a1222 40%, #0f1b2d 100%);
            color: var(--text);
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at 20% 30%, rgba(255, 93, 58, 0.16), transparent 20%),
                        radial-gradient(circle at 80% 15%, rgba(30, 167, 255, 0.15), transparent 24%);
            pointer-events: none;
        }

        .master-page-shell {
            position: relative;
            z-index: 1;
        }

        .navbar-arsenal {
            background: rgba(8, 14, 26, 0.88);
            border-bottom: 1px solid rgba(99, 125, 163, 0.38);
            backdrop-filter: blur(12px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.18);
            padding: 0.8rem 0;
            position: sticky;
            top: 0;
            z-index: 200;
            animation: navSlide 0.5s ease both;
        }

        .navbar-brand {
            text-decoration: none;
            color: var(--text) !important;
            display: flex;
            align-items: center;
            gap: 0.9rem;
        }

        .arsenal-logo-wrapper {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .arsenal-logo-box {
            width: 100%;
            height: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .arsenal-logo-box svg {
            width: 52px;
            height: 52px;
            display: block;
        }

        .brand-copy {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .brand-name {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 900;
            letter-spacing: 0.12rem;
            text-transform: uppercase;
        }

        .navbar-nav-wrap {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-left: auto;
            margin-right: 2rem;
        }

        .nav-link {
            position: relative;
            text-decoration: none;
            color: rgba(224, 232, 242, 0.9);
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.12rem;
            text-transform: uppercase;
            transition: color 0.2s ease, transform 0.2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff;
            transform: translateY(-1px);
        }

        :where(a, button, input, select, textarea):focus-visible {
            outline: 2px solid var(--blue);
            outline-offset: 3px;
        }

        .nav-tools {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .search-shell {
            position: relative;
            display: flex;
            align-items: center;
            min-width: 230px;
        }

        .search-shell input {
            width: 100%;
            border: 1px solid rgba(111, 135, 173, 0.5);
            border-radius: 999px;
            background: rgba(18, 29, 42, 0.8);
            color: var(--text);
            padding: 0.7rem 2.7rem 0.7rem 1rem;
            font-size: 0.82rem;
        }

        .search-shell i {
            position: absolute;
            right: 1rem;
            color: rgba(203, 213, 225, 0.7);
        }

        .search-submit {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 2.8rem;
            border: 0;
            background: transparent;
            color: rgba(203, 213, 225, 0.7);
            cursor: pointer;
        }

        .search-submit:hover,
        .search-submit:focus-visible {
            color: #fff;
            outline: none;
        }

        .search-submit i {
            position: static !important;
        }

        .cart-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            color: #fff;
            border: 1px solid rgba(111, 135, 173, 0.5);
            background: rgba(16, 25, 38, 0.8);
            border-radius: 999px;
            padding: 0.6rem 0.95rem;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.1rem;
            text-transform: uppercase;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .cart-button:hover {
            transform: translateY(-1px);
            border-color: rgba(255, 93, 58, 0.7);
        }

        .cart-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--blue), var(--red));
            font-size: 0.7rem;
            font-weight: 800;
        }

        .page-surface {
            background: rgba(10, 17, 26, 0.7);
            border: 1px solid rgba(118, 147, 188, 0.38);
            border-radius: 22px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.18);
        }

        .card-animate {
            animation: fadeInUp 0.7s ease both;
        }

        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .catalog-group {
            content-visibility: auto;
            contain-intrinsic-size: auto 420px;
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }

        .hover-lift,
        .product-card,
        .chip,
        .cart-button,
        .nav-link,
        .payment-method,
        .component-item {
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease, opacity 0.25s ease;
        }

        .hover-lift:hover,
        .product-card:hover,
        .chip:hover,
        .cart-button:hover,
        .payment-method:hover,
        .component-item:hover {
            transform: translateY(-4px);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes navSlide {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 991px) {
            .navbar-nav-wrap { display: none; }
            .search-shell { min-width: 160px; }
        }

        @media (max-width: 767px) {
            .nav-tools { gap: 0.5rem; }
            .search-shell { display: none; }
            .brand-name { font-size: 1rem; }
        }

        :root {
            --bg-base: #090b0f;
            --bg-deep: #11151b;
            --panel: #151a21;
            --panel-strong: #1c222b;
            --line: rgba(218, 226, 234, 0.14);
            --line-strong: rgba(218, 226, 234, 0.25);
            --red: #d7f34b;
            --red-dark: #9fbe24;
            --blue: #5fe1ed;
            --text: #f4f6f0;
            --muted: #9ba6ad;
            --accent: #d7f34b;
            --accent-ink: #111409;
        }
        html { background: var(--bg-base); }
        body {
            font-family: 'Space Grotesk', sans-serif;
            background: var(--bg-base);
            color: var(--text);
            letter-spacing: 0;
        }
        body::before {
            background-image: linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 44px 44px;
            opacity: .4;
        }
        h1, h2, h3, h4, h5, h6, .brand-name, .nav-link, .btn, button {
            font-family: 'Barlow Condensed', sans-serif;
            letter-spacing: .04em;
        }
        .navbar-arsenal {
            background: rgba(8, 14, 26, 0.9);
            border-bottom: 1px solid rgba(99, 125, 163, 0.38);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
            padding: 0.8rem 0;
        }
        .navbar-brand { gap: 0.9rem; }
        .arsenal-logo-wrapper, .arsenal-logo-box svg { width: 52px; height: 52px; }
        .brand-name { font-size: 1.4rem; letter-spacing: 0.12rem; }
        .brand-copy::after { display: none; }
        .navbar-nav-wrap { gap: 2rem; margin-right: 2rem; }
        .nav-link {
            color: rgba(224, 232, 242, 0.9);
            font-size: 0.72rem;
            letter-spacing: 0.12rem;
        }
        .nav-link:hover, .nav-link.active { color: #fff; transform: none; }
        .nav-tools { gap: 1rem; }
        .search-shell { min-width: 230px; }
        .search-shell input {
            border: 1px solid rgba(111, 135, 173, 0.5);
            border-radius: 999px;
            background: rgba(18, 29, 42, 0.8);
            padding: 0.7rem 2.7rem 0.7rem 1rem;
        }
        .cart-button {
            border: 1px solid rgba(111, 135, 173, 0.5);
            border-radius: 999px;
            background: rgba(16, 25, 38, 0.8);
            color: #fff;
            padding: 0.6rem 0.95rem;
            letter-spacing: 0.1rem;
        }
        .cart-button:hover { border-color: rgba(255, 93, 58, 0.7); }
        .cart-pill {
            width: 1.5rem;
            height: 1.5rem;
            background: linear-gradient(135deg, #1ea7ff, #ff5d3a);
        }
        .mobile-menu-toggle {
            display: none;
            border: 1px solid rgba(111, 135, 173, 0.5);
            background: rgba(16, 25, 38, 0.8);
            color: var(--text);
            width: 40px;
            height: 40px;
            border-radius: 999px;
        }
        .mobile-nav-panel { display: none; }
        .cart-button:active,
        .btn:active,
        .cta-btn:active,
        .mini-btn:active {
            transform: scale(.98);
        }
        .search-shell input:focus {
            border-color: var(--blue);
            outline: none;
            box-shadow: 0 0 0 3px rgba(30, 167, 255, 0.12);
        }
        .master-page-shell { background: transparent; }
        .page-surface, .feature-panel, .laptop-card, .product-card, .tracking-card, .status-panel, .map-card, .summary-panel, .component-section {
            border-radius: 8px;
            border-color: var(--line);
            box-shadow: 0 18px 45px rgba(0,0,0,.18);
        }
        .feature-panel, .laptop-card, .product-card { background: var(--panel); }
        .reveal { transform: translateY(12px); }
        .btn, button, .detail-btn, .mini-btn, .cta-btn, .tracking-cta { border-radius: 6px !important; }
        @media (max-width: 991px) {
            .navbar-nav-wrap { display: none; }
            .mobile-menu-toggle { display: inline-grid; place-items: center; }
            .mobile-nav-panel {
                display: grid;
                position: absolute;
                left: 1rem;
                right: 1rem;
                top: calc(100% + .5rem);
                padding: .65rem;
                gap: .2rem;
                background: #151a21;
                border: 1px solid var(--line-strong);
                box-shadow: 0 18px 40px rgba(0,0,0,.35);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transform: translateY(-6px);
                transition: opacity .18s ease, transform .18s ease, visibility .18s ease;
            }
            .mobile-nav-panel.open {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
                transform: translateY(0);
            }
            .mobile-nav-panel .nav-link { display: block; padding: .7rem .8rem; }
            .mobile-nav-panel .nav-link.active::after { display: none; }
        }
        @media (max-width: 767px) {
            .container-fluid { padding-left: 1rem !important; padding-right: 1rem !important; }
            .brand-name { font-size: 1.25rem; }
        }
    </style>
</head>
<body>
    <script>
        window.ARSENAL_FEATURES_DISABLED = {
            wishlist: false,
            reviews: false,
            cart: false
        };
    </script>

    @include('partials.arsenal-nav')

    <div class="master-page-shell">
        @yield('content')
    </div>

    @include('partials.gaming-footer')

    @yield('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const revealTargets = document.querySelectorAll('.reveal, .feature-panel, .trust-item, .catalog-group, .laptop-card, .component-section, .cart-card, .summary-panel, .payment-method');

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
                revealTargets.forEach((element) => element.classList.add('visible'));
                return;
            }

            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px 120px 0px' });

            revealTargets.forEach((element) => {
                element.classList.add('reveal');
                revealObserver.observe(element);
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
