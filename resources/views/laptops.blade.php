@extends('layouts.master')

@section('title', 'Arsenal | Laptops')

@section('content')
<style>
        :root {
            --bg-base: #040b17;
            --panel: rgba(15, 24, 36, 0.92);
            --line: rgba(117, 149, 192, 0.35);
            --red: #ff5d3a;
            --red-dark: #f7342d;
            --blue: #1ea7ff;
            --text: #edf5ff;
            --muted: #a9b9d1;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #040b17 0%, #0b1321 40%, #0f1d32 100%);
            color: var(--text);
        }
        .container-shell {
            min-height: 100vh;
            position: relative;
        }
        .navbar-arsenal {
            background: rgba(8, 14, 26, 0.9);
            border-bottom: 1px solid rgba(99, 125, 163, 0.38);
            backdrop-filter: blur(12px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.18);
            padding: 0.8rem 0;
            position: sticky;
            top: 0;
            z-index: 200;
        }
        .navbar-brand {
            text-decoration: none;
            color: var(--text) !important;
            display: flex;
            align-items: center;
            gap: 0.9rem;
        }
        .arsenal-logo-wrapper { width: 52px; height: 52px; }
        .arsenal-logo-box svg { width: 52px; height: 52px; }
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
        .catalog-wrap {
            padding: 3rem 0 4rem;
        }
        .catalog-header {
            margin-bottom: 1.8rem;
        }
        .catalog-header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 2rem;
            border-bottom: 1px solid var(--line);
            padding-bottom: 1.5rem;
        }
        .catalog-header h1 {
            font-size: clamp(2rem, 3vw, 3rem);
            font-weight: 900;
            letter-spacing: -0.06em;
            text-transform: uppercase;
            margin: 0;
        }
        .catalog-header p {
            color: var(--muted);
            margin-top: 0.8rem;
            font-size: 1rem;
        }
        .catalog-meta { color: var(--muted); font-size: .78rem; white-space: nowrap; }
        .catalog-meta strong { color: var(--accent); font-size: 1.2rem; }
        .catalog-filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: .55rem;
            align-items: center;
            margin: 1.5rem 0 2rem;
        }
        .catalog-filter-bar a {
            color: #c4cbd0;
            border: 1px solid var(--line);
            background: #11151a;
            border-radius: 5px;
            padding: .6rem .85rem;
            font: 600 .78rem 'Space Grotesk', sans-serif;
            text-decoration: none;
        }
        .catalog-filter-bar a:hover, .catalog-filter-bar a.active { color: var(--accent-ink); background: var(--accent); border-color: var(--accent); }
        .laptop-card {
            height: 100%;
            background: #151a21;
            border: 1px solid var(--line);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 32px rgba(0,0,0,0.15);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }
        .laptop-card:hover {
            transform: translateY(-8px);
            border-color: rgba(255, 93, 58, 0.7);
        }
        .laptop-visual {
            position: relative;
            height: 220px;
            overflow: hidden;
            border-bottom: 1px solid rgba(128, 149, 180, 0.25);
            background: #20272d;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .laptop-visual img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 0.6rem;
            transition: transform 0.5s ease;
        }
        .laptop-card:hover .laptop-visual img {
            transform: scale(1.1);
        }
        .laptop-visual .placeholder-text {
            font-weight: 900;
            letter-spacing: 0.16rem;
            font-size: 2.5rem;
            color: rgba(255,255,255,0.2);
            position: absolute;
        }
        .laptop-body {
            padding: 1.25rem 1.25rem 1.35rem;
        }
        .laptop-kicker { color: var(--accent); font-size: .67rem; letter-spacing: .1em; text-transform: uppercase; font-weight: 700; margin-bottom: .45rem; }
        .laptop-stock { color: #8fe7b3; font-size: .7rem; margin-top: .8rem; }
        .laptop-stock i { margin-right: .25rem; }
        .laptop-name {
            margin: 0 0 0.35rem;
            font-size: 1.06rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            text-transform: uppercase;
        }
        .laptop-specs {
            color: var(--muted);
            font-size: 0.75rem;
            margin-bottom: 0.9rem;
        }
        .laptop-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
        }
        .laptop-price {
            font-size: 1.25rem;
            font-weight: 900;
            color: #fff;
        }
        .detail-btn {
            border: none;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--red), var(--red-dark));
            color: white;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08rem;
            text-transform: uppercase;
            padding: 0.7rem 1rem;
            text-decoration: none;
        }
        @media (max-width: 991px) {
            .navbar-nav-wrap { display: none; }
            .search-shell { min-width: 160px; }
        }
        @media (max-width: 767px) {
            .nav-tools { gap: 0.5rem; }
            .search-shell { display: none; }
            .brand-name { font-size: 1rem; }
            .catalog-header { display: block; }
            .catalog-meta { margin-top: 1rem; }
        }
    </style>
    <div class="container-shell">
        <div class="catalog-wrap">
            <div class="container">
                <div class="catalog-header">
                    <div>
                        <div class="eyebrow">The Arsenal catalog</div>
                        <h1>Gaming laptops, properly chosen.</h1>
                        <p>Compare real specs, transparent pricing, and machines built for the way you play.</p>
                    </div>
                    <div class="catalog-meta"><strong>{{ count($laptops) }}</strong><br>machines available</div>
                </div>

                <div class="catalog-filter-bar" aria-label="Laptop categories">
                    <a href="{{ route('laptops') }}" class="{{ request('category', 'all') === 'all' ? 'active' : '' }}">All laptops</a>
                    <a href="{{ route('laptops', ['category' => 'high-performance']) }}" class="{{ request('category') === 'high-performance' ? 'active' : '' }}">High performance</a>
                    <a href="{{ route('laptops', ['category' => 'budget-gaming']) }}" class="{{ request('category') === 'budget-gaming' ? 'active' : '' }}">Budget gaming</a>
                    <a href="{{ route('laptops', ['category' => 'thin-light']) }}" class="{{ request('category') === 'thin-light' ? 'active' : '' }}">Thin & light</a>
                    <a href="{{ route('laptops', ['category' => 'creators']) }}" class="{{ request('category') === 'creators' ? 'active' : '' }}">Creator rigs</a>
                </div>

                <div class="row g-4">
                    @foreach($laptops as $laptop)
                        <div class="col-md-6 col-lg-4">
                            <div class="laptop-card">
                                <div class="laptop-visual position-relative">
                                    @php
                                        $imageMap = [
                                            'rog-strix-scar-18' => 'Images/image  1.png',
                                            'razer-blade-16' => 'Images/image 2.png',
                                            'alienware-m18' => 'Images/image 3.png',
                                            'asus-tuf-gaming-a15' => 'Images/image 4.png',
                                        ];
                                        $imageSrc = $imageMap[$laptop['slug']] ?? null;
                                    @endphp
                                    @if($imageSrc)
                                        <img src="{{ asset($imageSrc) }}" alt="{{ $laptop['name'] }} gaming laptop" loading="lazy">
                                    @else
                                        <span class="placeholder-text">{{ strtoupper(substr($laptop['name'], 0, 2)) }}</span>
                                    @endif
                                    <button type="button" class="btn btn-sm position-absolute top-0 end-0 m-2" onclick='toggleWishlist(@json($laptop))' aria-label="Toggle wishlist"><i class="fa-regular fa-heart"></i></button>
                                </div>
                                <div class="laptop-body">
                                    <div class="laptop-kicker">Arsenal verified build</div>
                                    <h3 class="laptop-name">{{ $laptop['name'] }}</h3>
                                    <div class="laptop-specs">{{ $laptop['specs'][0]['value'] }} · {{ $laptop['specs'][2]['value'] }}</div>
                                    <div class="laptop-meta">
                                        <div class="laptop-price">{{ $laptop['priceLabel'] }}</div>
                                        <a href="/laptops/{{ $laptop['slug'] }}" class="detail-btn">Details</a>
                                    </div>
                                    <div class="laptop-stock"><i class="fa-solid fa-circle-check"></i> In stock · Ships in 24 hours</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    @if(count($laptops) === 0)
                        <div class="col-12"><div class="empty-state">No laptops match those filters. Try a broader search.</div></div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <script>
        function toggleWishlist(product) {
            if (window.ARSENAL_FEATURES_DISABLED && window.ARSENAL_FEATURES_DISABLED.wishlist) return;
            const wishlist = JSON.parse(localStorage.getItem('arsenalWishlist') || '[]');
            const index = wishlist.findIndex(item => item.slug === product.slug);
            index >= 0 ? wishlist.splice(index, 1) : wishlist.push(product);
            localStorage.setItem('arsenalWishlist', JSON.stringify(wishlist));
            window.dispatchEvent(new Event('storage'));
        }
    </script>
@endsection
