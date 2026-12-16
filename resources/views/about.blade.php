@extends('layouts.master')

@section('title', 'Arsenal | About Us')

@section('content')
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

        .container-shell {
            position: relative;
            z-index: 1;
        }

        .page-wrap {
            padding: 4rem 0 5rem;
        }

        .about-hero {
            background: linear-gradient(135deg, rgba(12, 19, 32, 0.9), rgba(18, 26, 41, 0.92));
            border: 1px solid var(--line);
            border-radius: 28px;
            box-shadow: 0 18px 40px rgba(0,0,0,0.18);
            padding: 2.4rem;
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 1rem;
            color: var(--red);
            font-size: 0.74rem;
            letter-spacing: 0.16rem;
            text-transform: uppercase;
            font-weight: 800;
        }

        .page-title {
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            line-height: 0.96;
            letter-spacing: -0.08em;
            text-transform: uppercase;
            font-weight: 900;
            margin-bottom: 1rem;
        }

        .page-copy {
            color: var(--muted);
            font-size: 1.08rem;
            line-height: 1.8;
            max-width: 780px;
            margin-bottom: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .stat-card {
            background: rgba(15, 23, 36, 0.8);
            border: 1px solid rgba(128, 149, 180, 0.35);
            border-radius: 18px;
            padding: 1.25rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            margin-bottom: 0.35rem;
        }

        .stat-label {
            color: var(--muted);
            font-size: 0.76rem;
            letter-spacing: 0.08rem;
            text-transform: uppercase;
            font-weight: 700;
        }

        .info-grid {
            margin-top: 2rem;
        }

        .info-card {
            background: rgba(15, 23, 36, 0.8);
            border: 1px solid rgba(128, 149, 180, 0.35);
            border-radius: 18px;
            padding: 1.5rem;
            height: 100%;
        }

        .info-card h3 {
            font-size: 1.2rem;
            font-weight: 900;
            letter-spacing: -0.04em;
            text-transform: uppercase;
            margin-bottom: 0.8rem;
        }

        .info-card p {
            color: var(--muted);
            margin: 0;
            line-height: 1.7;
        }
    </style>
</head>
<body>
    <div class="container-shell">
        <main class="page-wrap">
            <div class="container">
                <section class="about-hero card-animate">
                    <div class="eyebrow">About us</div>
                    <h1 class="page-title">Powering every <span style="color:#ff7b5f; display:block;">next-level setup</span></h1>
                    <p class="page-copy">
                        Arsenal is built for players, creators, and professionals who want top-tier hardware without the compromise.
                        From elite gaming laptops to performance-focused productivity machines, we curate the tools that keep you fast,
                        sharp, and ready for anything. Every laptop we stock is selected for quality, reliability, and a premium experience.
                    </p>

                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number">10k+</div>
                            <div class="stat-label">Orders shipped</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Support team</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">2-7 days</div>
                            <div class="stat-label">Fast delivery</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">4.9/5</div>
                            <div class="stat-label">Customer rating</div>
                        </div>
                    </div>
                </section>

                <section class="info-grid">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="info-card card-animate">
                                <h3>Who we are</h3>
                                <p>We are a premium tech store focused on high-performance gaming and creator hardware, designed for people who demand speed, style, and reliability.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-card card-animate" style="animation-delay: 0.1s;">
                                <h3>Why choose us</h3>
                                <p>We combine competitive pricing, curated products, and trusted customer support to help you buy with confidence and get the right machine for your workflow.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-card card-animate" style="animation-delay: 0.2s;">
                                <h3>Our promise</h3>
                                <p>Every purchase is backed by secure checkout, smooth delivery, and a support experience that keeps you informed from order to arrival.</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>
@endsection