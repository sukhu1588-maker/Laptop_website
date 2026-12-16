@extends('layouts.master')

@section('title', 'Arsenal | Gaming Hardware Store')

@section('content')
@php
    $homeImageMap = [
        'rog-strix-scar-18' => 'Images/image  1.png',
        'razer-blade-16' => 'Images/image 2.png',
        'alienware-m18' => 'Images/image 3.png',
        'asus-tuf-gaming-a15' => 'Images/image 4.png',
    ];
    $categoryIcons = [
        'high-performance' => 'fa-solid fa-gauge-high',
        'thin-light' => 'fa-solid fa-feather',
        'creators' => 'fa-solid fa-pen-ruler',
        'budget-gaming' => 'fa-solid fa-gamepad',
    ];
    $featuredLaptop = $laptops['rog-strix-scar-18'] ?? reset($laptops);
@endphp

<style>
    .store-home {
        --store-bg: #080d16;
        --store-panel: #101927;
        --store-panel-soft: #0d1521;
        --store-line: rgba(151, 175, 207, .16);
        --store-text: #f3f7fc;
        --store-muted: #9eafc5;
        --store-blue: #58b8ff;
        --store-orange: #ff6948;
        color: var(--store-text);
        padding-bottom: 4rem;
    }
    .store-home .container { max-width: 1240px; }
    .store-hero-wrap { padding: 1.5rem 0 1.1rem; }
    .store-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(320px, .95fr);
        align-items: center;
        min-height: 390px;
        overflow: hidden;
        padding: clamp(1.5rem, 5vw, 4.5rem);
        border: 1px solid var(--store-line);
        border-radius: 20px;
        background:
            radial-gradient(ellipse at 78% 48%, rgba(32, 127, 213, .2), transparent 39%),
            linear-gradient(115deg, #111b2a 0%, #0b111c 58%, #101b2a 100%);
        box-shadow: 0 28px 75px rgba(0, 0, 0, .28);
    }
    .store-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        background: linear-gradient(118deg, transparent 55%, rgba(255,255,255,.025) 55.2%, transparent 55.5%);
    }
    .store-hero-copy { position: relative; z-index: 2; max-width: 610px; }
    .store-eyebrow, .store-section-kicker {
        color: var(--store-blue);
        font-size: .68rem;
        font-weight: 900;
        letter-spacing: .17em;
        text-transform: uppercase;
    }
    .store-hero h1 {
        max-width: 620px;
        margin: .8rem 0 .9rem;
        color: #fff;
        font-size: clamp(2.7rem, 6vw, 5.3rem);
        font-weight: 900;
        line-height: .94;
        letter-spacing: -.065em;
    }
    .store-hero h1 span {
        display: block;
        color: var(--store-blue);
    }
    .store-hero-copy > p {
        max-width: 480px;
        margin: 0;
        color: #b0bfd1;
        font-size: .98rem;
        line-height: 1.75;
    }
    .store-hero-actions { display: flex; flex-wrap: wrap; gap: .7rem; margin-top: 1.5rem; }
    .store-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .55rem;
        min-height: 46px;
        padding: .75rem 1.1rem;
        border: 1px solid transparent;
        border-radius: 7px;
        color: #fff;
        background: linear-gradient(100deg, #1389e5, #346bff);
        font-size: .72rem;
        font-weight: 900;
        letter-spacing: .065em;
        text-decoration: none;
        text-transform: uppercase;
        transition: transform .2s ease, filter .2s ease, border-color .2s ease;
    }
    .store-button:hover { color: #fff; filter: brightness(1.1); transform: translateY(-2px); }
    .store-button-secondary { background: rgba(9, 16, 26, .45); border-color: var(--store-line); }
    .store-hero-art { position: relative; display: grid; min-height: 300px; place-items: center; }
    .store-hero-orbit {
        position: absolute;
        width: min(84%, 360px);
        aspect-ratio: 1;
        border: 1px solid rgba(88, 184, 255, .22);
        border-radius: 50%;
        box-shadow: 0 0 0 22px rgba(88,184,255,.035), 0 0 0 48px rgba(255,105,72,.025);
    }
    .store-hero-art img {
        position: relative;
        z-index: 1;
        width: min(112%, 500px);
        max-height: 330px;
        object-fit: contain;
        filter: drop-shadow(0 28px 28px rgba(0,0,0,.56));
        animation: store-float 6s ease-in-out infinite;
    }
    .store-hero-tag {
        position: absolute;
        right: 0;
        bottom: .35rem;
        z-index: 2;
        display: grid;
        gap: .2rem;
        padding: .75rem .9rem;
        border: 1px solid var(--store-line);
        border-radius: 8px;
        background: rgba(8, 14, 23, .88);
        box-shadow: 0 12px 35px rgba(0,0,0,.25);
    }
    .store-hero-tag span { color: var(--store-blue); font-size: .58rem; font-weight: 900; letter-spacing: .13em; text-transform: uppercase; }
    .store-hero-tag strong { color: #fff; font-size: .76rem; letter-spacing: .045em; text-transform: uppercase; }
    @keyframes store-float {
        0%, 100% { transform: translateY(0) rotate(-4deg); }
        50% { transform: translateY(-8px) rotate(-2deg); }
    }
    .store-promises {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: .65rem;
        margin: 1rem 0 2.5rem;
    }
    .store-promise {
        display: flex;
        align-items: center;
        gap: .75rem;
        min-width: 0;
        padding: .9rem 1rem;
        border: 1px solid var(--store-line);
        border-radius: 9px;
        background: linear-gradient(145deg, rgba(17,27,41,.96), rgba(11,18,29,.96));
    }
    .store-promise i { color: var(--store-blue); font-size: 1rem; }
    .store-promise strong { display: block; color: #f4f7fb; font-size: .73rem; }
    .store-promise span { display: block; margin-top: .13rem; color: var(--store-muted); font-size: .64rem; line-height: 1.4; }
    .store-section { padding: 1.25rem 0 2rem; }
    .store-section-head {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.1rem;
    }
    .store-section-title {
        margin: .3rem 0 0;
        color: #fff;
        font-size: clamp(1.5rem, 3vw, 2.25rem);
        font-weight: 900;
        letter-spacing: -.055em;
    }
    .store-section-link {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        color: #b9c8da;
        font-size: .68rem;
        font-weight: 900;
        letter-spacing: .07em;
        text-decoration: none;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .store-section-link:hover { color: var(--store-blue); }
    .store-category-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: .8rem; }
    .store-category {
        display: flex;
        align-items: center;
        gap: .9rem;
        min-height: 100px;
        padding: 1rem;
        border: 1px solid var(--store-line);
        border-radius: 10px;
        color: var(--store-text);
        background: linear-gradient(145deg, rgba(17,27,41,.96), rgba(10,16,26,.96));
        text-align: left;
        transition: border-color .2s ease, transform .2s ease, background .2s ease;
    }
    .store-category:hover, .store-category.active {
        border-color: rgba(88,184,255,.6);
        background: linear-gradient(145deg, rgba(19,47,72,.9), rgba(11,20,32,.98));
        transform: translateY(-2px);
    }
    .store-category-icon {
        display: grid;
        flex: 0 0 48px;
        width: 48px;
        height: 48px;
        place-items: center;
        border: 1px solid rgba(88,184,255,.22);
        border-radius: 9px;
        color: var(--store-blue);
        background: rgba(30, 116, 183, .11);
        font-size: 1.1rem;
    }
    .store-category strong { display: block; color: #fff; font-size: .77rem; }
    .store-category small { display: block; margin-top: .25rem; color: var(--store-muted); font-size: .65rem; }
    .store-promo {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(180px, .8fr) minmax(120px, .35fr);
        align-items: center;
        gap: 1rem;
        min-height: 220px;
        overflow: hidden;
        padding: 1.5rem clamp(1.2rem, 4vw, 2.5rem);
        border: 1px solid rgba(88,184,255,.23);
        border-radius: 12px;
        background:
            radial-gradient(ellipse at 57% 50%, rgba(44,117,255,.2), transparent 36%),
            linear-gradient(105deg, #101a2b, #080e18 68%, #0d1828);
    }
    .store-promo::after {
        content: "";
        position: absolute;
        right: 13%;
        top: -85px;
        width: 260px;
        height: 260px;
        border: 1px solid rgba(91,147,255,.28);
        border-radius: 50%;
        box-shadow: 0 0 0 18px rgba(91,147,255,.04), 0 0 50px rgba(49,98,255,.18);
        pointer-events: none;
    }
    .store-promo-copy, .store-promo-product, .store-promo-price { position: relative; z-index: 1; }
    .store-promo-copy .store-section-kicker { color: var(--store-orange); }
    .store-promo-copy h2 { margin: .45rem 0; color: #fff; font-size: clamp(1.45rem, 3vw, 2.15rem); font-weight: 900; letter-spacing: -.05em; }
    .store-promo-copy p { max-width: 390px; margin: 0 0 1rem; color: #aabbd0; font-size: .76rem; line-height: 1.6; }
    .store-promo-product { display: grid; min-height: 170px; place-items: center; }
    .store-promo-product img { width: 100%; max-height: 180px; object-fit: contain; filter: drop-shadow(0 18px 18px rgba(0,0,0,.5)); }
    .store-promo-price { justify-self: end; text-align: center; }
    .store-promo-price span { display: block; color: var(--store-muted); font-size: .61rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
    .store-promo-price strong { display: block; margin: .2rem 0 .65rem; color: var(--store-blue); font-size: 2.3rem; font-weight: 900; line-height: 1; }
    .store-products { padding-top: 2.4rem; }
    .store-catalog-group[hidden] { display: none !important; }
    .store-product-scroll {
        display: grid;
        grid-auto-columns: minmax(230px, 1fr);
        grid-auto-flow: column;
        gap: .85rem;
        overflow-x: auto;
        padding: .25rem .1rem 1rem;
        scroll-snap-type: x proximity;
        scrollbar-color: rgba(88,184,255,.55) rgba(255,255,255,.04);
        scrollbar-width: thin;
    }
    .store-product-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--store-line);
        border-radius: 10px;
        background: linear-gradient(180deg, #111b2a, #0b121d);
        scroll-snap-align: start;
        transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
    }
    .store-product-card:hover { transform: translateY(-4px); border-color: rgba(88,184,255,.48); box-shadow: 0 16px 35px rgba(0,0,0,.24); }
    .store-product-image {
        position: relative;
        display: grid;
        height: 190px;
        place-items: center;
        overflow: hidden;
        border-bottom: 1px solid rgba(151,175,207,.1);
        background: radial-gradient(ellipse at 50% 48%, rgba(39,71,103,.45), rgba(8,14,23,.96) 76%);
        color: #92a8c1;
        font-size: 2rem;
        font-weight: 900;
        letter-spacing: .06em;
    }
    .store-product-image img { width: 100%; height: 100%; padding: 1rem; object-fit: contain; filter: drop-shadow(0 14px 12px rgba(0,0,0,.32)); transition: transform .3s ease; }
    .store-product-card:hover .store-product-image img { transform: scale(1.045); }
    .store-wishlist {
        position: absolute;
        top: .65rem;
        right: .65rem;
        display: grid;
        width: 34px;
        height: 34px;
        place-items: center;
        border: 1px solid rgba(151,175,207,.2);
        border-radius: 50%;
        color: #dce8f6;
        background: rgba(7,12,19,.78);
    }
    .store-wishlist:hover { color: #ff6982; border-color: rgba(255,105,130,.5); }
    .store-product-info { padding: 1rem; }
    .store-product-tag { margin-bottom: .35rem; color: var(--store-blue); font-size: .57rem; font-weight: 900; letter-spacing: .12em; text-transform: uppercase; }
    .store-product-name { min-height: 2.6rem; margin: 0; color: #f4f7fb; font-size: .87rem; font-weight: 800; line-height: 1.4; }
    .store-product-specs { min-height: 2.2rem; margin-top: .35rem; color: var(--store-muted); font-size: .65rem; line-height: 1.5; }
    .store-product-footer { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-top: .85rem; }
    .store-product-price { color: #fff; font-size: 1.2rem; font-weight: 900; }
    .store-product-actions { display: flex; align-items: center; gap: .4rem; }
    .store-detail-link, .store-add-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: .5rem .65rem;
        border: 1px solid rgba(151,175,207,.2);
        border-radius: 6px;
        color: #dce8f6;
        background: rgba(255,255,255,.035);
        font-size: .59rem;
        font-weight: 900;
        letter-spacing: .04em;
        text-decoration: none;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .store-add-button { border-color: rgba(88,184,255,.3); color: #e8f6ff; background: rgba(30,137,229,.16); }
    .store-detail-link:hover, .store-add-button:hover { color: #fff; border-color: var(--store-blue); background: rgba(30,137,229,.28); }
    .store-cart-status { min-height: 1.4rem; margin-top: .7rem; color: var(--store-blue); font-size: .72rem; }
    .store-cart-status.error { color: #ff8792; }
    @media (max-width: 900px) {
        .store-hero { grid-template-columns: minmax(0, 1fr) minmax(250px, .8fr); }
        .store-promises { grid-template-columns: repeat(2, 1fr); }
        .store-category-grid { grid-template-columns: repeat(2, 1fr); }
        .store-promo { grid-template-columns: minmax(0, 1fr) minmax(150px, .7fr); }
        .store-promo-price { position: absolute; right: 1.25rem; bottom: 1rem; }
        .store-promo-product { margin-right: 5rem; }
    }
    @media (max-width: 650px) {
        .store-hero-wrap { padding-top: .7rem; }
        .store-hero { grid-template-columns: 1fr; min-height: 0; gap: .25rem; padding: 1.4rem; }
        .store-hero h1 { font-size: clamp(2.8rem, 13vw, 4.1rem); }
        .store-hero-copy > p { font-size: .88rem; }
        .store-hero-art { min-height: 205px; }
        .store-hero-art img { width: min(95%, 350px); max-height: 215px; }
        .store-hero-orbit { width: 195px; }
        .store-hero-tag { right: .1rem; bottom: -.1rem; }
        .store-promises { gap: .45rem; margin-bottom: 1.5rem; }
        .store-promise { align-items: flex-start; padding: .7rem; }
        .store-promise span { font-size: .58rem; }
        .store-section { padding-top: .9rem; }
        .store-section-head { align-items: flex-start; }
        .store-section-link { padding-top: 1rem; font-size: .58rem; }
        .store-category-grid { gap: .5rem; }
        .store-category { min-height: 82px; gap: .6rem; padding: .65rem; }
        .store-category-icon { flex-basis: 38px; width: 38px; height: 38px; font-size: .9rem; }
        .store-category strong { font-size: .66rem; }
        .store-category small { font-size: .58rem; }
        .store-promo { grid-template-columns: 1fr; min-height: 0; gap: 0; padding: 1.2rem; }
        .store-promo-product { min-height: 125px; margin: -.2rem 3rem .2rem 0; }
        .store-promo-product img { max-height: 140px; }
        .store-promo-price { right: 1.1rem; bottom: 1.4rem; }
        .store-promo-price strong { font-size: 1.8rem; }
        .store-product-scroll { grid-auto-columns: minmax(230px, 78vw); }
    }
    @media (prefers-reduced-motion: reduce) {
        .store-home *, .store-home *::before, .store-home *::after {
            scroll-behavior: auto !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<main class="store-home">
    <section class="store-hero-wrap">
        <div class="container">
            <div class="store-hero">
                <div class="store-hero-copy">
                    <div class="store-eyebrow">New gear · Arsenal performance series</div>
                    <h1>Power up your <span>next level.</span></h1>
                    <p>Find your edge with gaming laptops chosen for serious performance, clear specs, and dependable support from checkout to setup.</p>
                    <div class="store-hero-actions">
                        <a class="store-button" href="{{ route('laptops') }}">Shop gaming laptops <i class="fa-solid fa-arrow-right"></i></a>
                        <a class="store-button store-button-secondary" href="{{ route('peripherals') }}">Explore gaming gear</a>
                    </div>
                </div>
                <div class="store-hero-art">
                    <div class="store-hero-orbit" aria-hidden="true"></div>
                    <img src="{{ asset($homeImageMap['rog-strix-scar-18']) }}" alt="ROG Strix Scar 18 gaming laptop" fetchpriority="high" decoding="async">
                    <div class="store-hero-tag">
                        <span>Featured performance</span>
                        <strong>ROG Strix Scar 18</strong>
                    </div>
                </div>
            </div>
            <div class="store-promises" aria-label="Arsenal service promises">
                <div class="store-promise"><i class="fa-solid fa-shield-halved"></i><div><strong>Verified hardware</strong><span>Clear specs, dependable products.</span></div></div>
                <div class="store-promise"><i class="fa-solid fa-truck-fast"></i><div><strong>Tracked delivery</strong><span>Follow your order at every step.</span></div></div>
                <div class="store-promise"><i class="fa-solid fa-rotate-left"></i><div><strong>1-year cover</strong><span>Support stays with your setup.</span></div></div>
                <div class="store-promise"><i class="fa-solid fa-headset"></i><div><strong>Real gaming support</strong><span>Help choosing the right gear.</span></div></div>
            </div>
        </div>
    </section>

    <section class="store-section" id="shop-by-playstyle">
        <div class="container">
            <div class="store-section-head">
                <div><div class="store-section-kicker">Find your setup</div><h2 class="store-section-title">Shop by playstyle</h2></div>
                <a href="{{ route('laptops') }}" class="store-section-link">All laptops <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <div class="store-category-grid" aria-label="Laptop categories">
                @foreach($categories ?? [] as $category)
                    <button type="button" class="store-category {{ $loop->first ? 'active' : '' }}" data-category="{{ $category['key'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        <span class="store-category-icon"><i class="{{ $categoryIcons[$category['key']] ?? 'fa-solid fa-laptop' }}"></i></span>
                        <span><strong>{{ $category['label'] }}</strong><small>{{ count($category['laptops']) }} curated picks</small></span>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    @if($featuredLaptop)
        <section class="store-section">
            <div class="container">
                <div class="store-promo">
                    <div class="store-promo-copy">
                        <div class="store-section-kicker">The Arsenal spotlight</div>
                        <h2>Built for your next win.</h2>
                        <p>Meet the {{ $featuredLaptop['name'] }}: elite performance, detailed specs, and a setup ready for the next level.</p>
                        <a href="{{ route('laptop.details', $featuredLaptop['slug']) }}" class="store-button">Explore featured laptop <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="store-promo-product">
                        <img src="{{ asset($homeImageMap[$featuredLaptop['slug']] ?? $homeImageMap['rog-strix-scar-18']) }}" alt="{{ $featuredLaptop['name'] }}" loading="lazy" decoding="async">
                    </div>
                    <div class="store-promo-price"><span>Starting at</span><strong>{{ $featuredLaptop['priceLabel'] }}</strong></div>
                </div>
            </div>
        </section>
    @endif

    <section class="store-section store-products" id="store-catalog">
        <div class="container">
            <div class="store-section-head">
                <div><div class="store-section-kicker">Curated for performance</div><h2 class="store-section-title">Popular laptops</h2></div>
                <a href="{{ route('laptops') }}" class="store-section-link">View all products <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <p class="store-cart-status" id="storeCartStatus" role="status" aria-live="polite"></p>

            <div class="store-catalog">
                @foreach($categories ?? [] as $category)
                    <section class="store-catalog-group" data-category="{{ $category['key'] }}" @if(!$loop->first) hidden @endif>
                        <div class="store-product-scroll">
                            @foreach($category['laptops'] as $laptop)
                                @php
                                    $specs = is_array($laptop['specs'] ?? null) ? $laptop['specs'] : [];
                                    $homeImageSrc = $homeImageMap[$laptop['slug']] ?? null;
                                @endphp
                                <article class="store-product-card">
                                    <div class="store-product-image">
                                        @if($homeImageSrc)
                                            <img src="{{ asset($homeImageSrc) }}" alt="{{ $laptop['name'] }}" loading="lazy" decoding="async">
                                        @else
                                            {{ strtoupper(substr($laptop['name'], 0, 2)) }}
                                        @endif
                                        <button type="button" class="store-wishlist" onclick='toggleHomeWishlist(@json($laptop))' aria-label="Save {{ $laptop['name'] }} to wishlist"><i class="fa-regular fa-heart"></i></button>
                                    </div>
                                    <div class="store-product-info">
                                        <div class="store-product-tag">Arsenal verified build</div>
                                        <h3 class="store-product-name">{{ $laptop['name'] }}</h3>
                                        <div class="store-product-specs">{{ $specs[0]['value'] ?? 'High-performance processor' }} · {{ $specs[3]['value'] ?? ($specs[2]['value'] ?? 'Gaming-ready memory') }}</div>
                                        <div class="store-product-footer">
                                            <span class="store-product-price">{{ $laptop['priceLabel'] }}</span>
                                            <span class="store-product-actions">
                                                <a href="{{ route('laptop.details', $laptop['slug']) }}" class="store-detail-link">Details</a>
                                                <button type="button" class="store-add-button" data-add-cart="{{ $laptop['slug'] }}" aria-label="Add {{ $laptop['name'] }} to cart"><i class="fa-solid fa-cart-plus"></i></button>
                                            </span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        </div>
    </section>
</main>

<script>
    function toggleHomeWishlist(product) {
        if (window.ARSENAL_FEATURES_DISABLED && window.ARSENAL_FEATURES_DISABLED.wishlist) return;
        const wishlist = JSON.parse(localStorage.getItem('arsenalWishlist') || '[]');
        const index = wishlist.findIndex(item => item.slug === product.slug);
        index >= 0 ? wishlist.splice(index, 1) : wishlist.push(product);
        localStorage.setItem('arsenalWishlist', JSON.stringify(wishlist));
        window.dispatchEvent(new Event('storage'));
    }

    document.addEventListener('DOMContentLoaded', function () {
        const categories = document.querySelectorAll('.store-category');
        const groups = document.querySelectorAll('.store-catalog-group');
        const cartStatus = document.getElementById('storeCartStatus');

        categories.forEach((button) => {
            button.addEventListener('click', function () {
                const selectedKey = this.dataset.category;
                categories.forEach((categoryButton) => {
                    const selected = categoryButton === this;
                    categoryButton.classList.toggle('active', selected);
                    categoryButton.setAttribute('aria-pressed', String(selected));
                });
                groups.forEach((group) => {
                    group.hidden = group.dataset.category !== selectedKey;
                });
            });
        });

        document.querySelectorAll('[data-add-cart]').forEach((button) => {
            button.addEventListener('click', async function () {
                if (window.ARSENAL_FEATURES_DISABLED && window.ARSENAL_FEATURES_DISABLED.cart) return;

                button.disabled = true;
                cartStatus.classList.remove('error');
                cartStatus.textContent = 'Adding item to your cart…';

                try {
                    const response = await fetch(@json(route('cart.items.store')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ slug: button.dataset.addCart, quantity: 1 }),
                    });

                    if (!response.ok) {
                        throw new Error('Could not add this laptop to your cart. Please try again.');
                    }

                    cartStatus.textContent = 'Added to cart successfully.';
                    window.dispatchEvent(new Event('storage'));
                } catch (error) {
                    cartStatus.classList.add('error');
                    cartStatus.textContent = error.message || 'Could not add this laptop to your cart. Please try again.';
                } finally {
                    button.disabled = false;
                }
            });
        });
    });
</script>
@endsection
