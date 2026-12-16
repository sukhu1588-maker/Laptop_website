@extends('layouts.master')

@section('title', 'Arsenal | ' . $laptop['name'])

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
        .product-shell {
            padding: 3rem 0 4rem;
        }
        .detail-wrap {
            border: 1px solid var(--line);
            border-radius: 22px;
            background: linear-gradient(180deg, rgba(15, 25, 40, 0.95), rgba(8, 14, 24, 0.95));
            box-shadow: 0 18px 32px rgba(0,0,0,0.16);
            overflow: hidden;
        }
        .product-hero {
            min-height: 420px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background: linear-gradient(135deg, rgba(13, 22, 34, 0.96), rgba(17, 26, 39, 0.96));
            border-right: 1px solid var(--line);
        }
        .product-gallery {
            width: 100%;
            min-height: 520px;
            display: grid;
            grid-template-columns: 84px minmax(0, 1fr);
            gap: 1rem;
            align-items: center;
            padding: 2.5rem;
            position: relative;
            z-index: 1;
        }
        .gallery-main {
            width: 100%;
            height: 390px;
            object-fit: contain;
            filter: drop-shadow(0 24px 24px rgba(0, 0, 0, .45));
            transition: opacity .2s ease, transform .2s ease;
        }
        .gallery-thumbs {
            display: grid;
            gap: .7rem;
        }
        .gallery-thumb {
            width: 76px;
            height: 76px;
            padding: .25rem;
            border: 1px solid rgba(117, 149, 192, .35);
            border-radius: 12px;
            background: rgba(4, 10, 18, .75);
            cursor: pointer;
            transition: border-color .2s ease, transform .2s ease, background .2s ease;
        }
        .gallery-thumb:hover,
        .gallery-thumb.active {
            border-color: var(--red);
            background: rgba(255, 93, 58, .12);
            transform: translateY(-2px);
        }
        .gallery-thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .performance-core {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: .65rem;
            margin-top: 1.2rem;
        }
        .performance-card {
            min-width: 0;
            padding: .8rem;
            border: 1px solid rgba(30, 167, 255, .28);
            border-radius: 12px;
            background: linear-gradient(145deg, rgba(30, 167, 255, .12), rgba(8, 15, 26, .7));
        }
        .performance-card i { color: #7cd5ff; margin-bottom: .45rem; }
        .performance-card strong {
            display: block;
            color: #fff;
            font-size: .72rem;
            letter-spacing: .06rem;
            text-transform: uppercase;
        }
        .performance-card span {
            display: block;
            color: var(--muted);
            font-size: .78rem;
            line-height: 1.35;
            margin-top: .25rem;
        }
        .product-hero::before {
            content: "";
            position: absolute;
            inset: 24px 18px 24px 18px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(255, 93, 58, 0.12), rgba(30, 167, 255, 0.08));
            border: 1px solid rgba(143, 169, 203, 0.18);
        }
        .device-name {
            position: absolute;
            top: 36px;
            left: 42px;
            font-size: 2.5rem;
            font-weight: 900;
            letter-spacing: 0.14rem;
            text-transform: uppercase;
            color: rgba(255,255,255,0.9);
        }
        .device-badges {
            position: absolute;
            left: 42px;
            bottom: 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }
        .device-badge {
            border-radius: 999px;
            background: rgba(8, 12, 22, 0.7);
            border: 1px solid rgba(146, 171, 205, 0.3);
            padding: 0.35rem 0.7rem;
            font-size: 0.68rem;
            font-weight: 700;
            color: rgba(236, 244, 255, 0.85);
        }
        .detail-side {
            padding: 2.2rem 1.5rem 1.5rem;
        }
        .detail-heading {
            font-size: clamp(2.5rem, 4vw, 4rem);
            font-weight: 900;
            line-height: 0.94;
            letter-spacing: -0.07em;
            text-transform: uppercase;
            margin: 0 0 0.8rem;
        }
        .detail-model {
            display: inline-block;
            color: var(--muted);
            margin-bottom: 1rem;
            font-size: 0.9rem;
            letter-spacing: 0.12rem;
            text-transform: uppercase;
        }
        .detail-price {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.6rem 0 1.2rem;
            border-bottom: 1px solid rgba(117, 149, 192, 0.25);
            margin-bottom: 1.2rem;
        }
        .detail-price strong {
            font-size: 2.35rem;
            font-weight: 900;
            letter-spacing: -0.06em;
        }
        .ready-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            border: 1px solid rgba(30, 167, 255, 0.6);
            background: rgba(30, 167, 255, 0.06);
            color: #7cd5ff;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08rem;
        }
        .spec-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
            margin-top: 1rem;
        }
        .spec-box {
            background: rgba(12, 21, 33, 0.8);
            border: 1px solid rgba(117, 149, 192, 0.3);
            border-radius: 14px;
            padding: 0.9rem 1rem;
        }
        .spec-label {
            color: var(--muted);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08rem;
            text-transform: uppercase;
            margin-bottom: 0.35rem;
        }
        .spec-value {
            color: white;
            font-size: 0.95rem;
            font-weight: 700;
        }
        .description {
            color: var(--muted);
            line-height: 1.8;
            margin-top: 1rem;
            font-size: 0.97rem;
        }
        .qty-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        .qty-box {
            display: inline-flex;
            align-items: center;
            gap: 0.9rem;
            border: 1px solid rgba(117, 149, 192, 0.4);
            background: rgba(12, 21, 33, 0.8);
            border-radius: 12px;
            padding: 0.5rem 0.7rem;
        }
        .qty-btn {
            width: 34px;
            height: 34px;
            border-radius: 6px;
            border: none;
            background: rgba(255,255,255,0.04);
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
        }
        .qty-value {
            min-width: 2rem;
            text-align: center;
            font-weight: 800;
            font-size: 1.2rem;
        }
        .buy-btn {
            flex: 1;
            border: none;
            border-radius: 12px;
            padding: 0.9rem 1.2rem;
            background: linear-gradient(90deg, var(--red), var(--red-dark));
            color: white;
            font-size: 1rem;
            font-weight: 900;
            letter-spacing: 0.08rem;
            text-transform: uppercase;
            box-shadow: 0 12px 28px rgba(255, 93, 58, 0.3);
        }
        .wishlist-btn {
            border: 1px solid rgba(255, 93, 58, .55);
            background: rgba(255, 93, 58, .08);
            color: #ff9b7b;
            border-radius: 12px;
            padding: .9rem 1rem;
        }
        .star-picker button {
            border: 0;
            background: transparent;
            color: #64748b;
            font-size: 1.6rem;
            padding: 0 .15rem;
        }
        .star-picker button.active,
        .star-picker button:hover { color: #fbbf24; }
        .review-summary {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 1rem;
            padding: 1.25rem;
            border: 1px solid rgba(117, 149, 192, 0.25);
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(4, 11, 23, 0.72), rgba(18, 34, 52, 0.52));
        }
        .review-score { color: #fff; font-size: 2.2rem; font-weight: 900; line-height: 1; }
        .review-stars { color: #fbbf24; letter-spacing: .12rem; }
        .review-summary-title { color: #fff; font-weight: 800; margin-bottom: .25rem; }
        .review-summary-copy { color: var(--muted); font-size: .78rem; line-height: 1.45; }
        .review-composer {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: end;
            gap: 1rem;
            padding: 1.25rem;
            margin: 1rem 0 1.25rem;
            border: 1px solid rgba(255, 93, 58, .26);
            border-radius: 18px;
            background: rgba(255, 93, 58, .045);
        }
        .review-composer-title { color: #fff; font-size: 1rem; font-weight: 800; margin-bottom: .35rem; }
        .review-composer-copy { color: var(--muted); font-size: .78rem; margin-bottom: .8rem; }
        .review-form-input { min-height: 48px; border-radius: 11px; }
        .review-submit { min-height: 48px; white-space: nowrap; }
        .review-list-heading { color: #fff; font-size: .78rem; font-weight: 800; letter-spacing: .1rem; text-transform: uppercase; margin-bottom: .7rem; }
        .review-card {
            display: flex;
            gap: 1rem;
            padding: 1rem;
            margin-bottom: .75rem;
            border: 1px solid rgba(117, 149, 192, 0.22);
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(15, 25, 40, .82), rgba(8, 15, 26, .86));
        }
        .review-avatar { width: 48px; height: 48px; flex: 0 0 48px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(30, 167, 255, .55); }
        .review-author { color: #fff; font-weight: 800; }
        .review-date { color: var(--muted); font-size: .75rem; }
        .review-text { color: #d8e3f2; margin: .35rem 0 0; line-height: 1.5; }
        @media (max-width: 575px) {
            .review-composer { grid-template-columns: 1fr; }
            .review-submit { width: 100%; }
            .review-card { gap: .7rem; }
            .review-avatar { width: 40px; height: 40px; flex-basis: 40px; }
        }
        @media (max-width: 991px) {
            .navbar-nav-wrap { display: none; }
            .search-shell { min-width: 160px; }
            .product-hero { border-right: none; border-bottom: 1px solid var(--line); }
        }
        @media (max-width: 767px) {
            .nav-tools { gap: 0.5rem; }
            .search-shell { display: none; }
            .brand-name { font-size: 1rem; }
            .spec-grid { grid-template-columns: 1fr; }
            .qty-row { flex-direction: column; align-items: stretch; }
            .product-gallery { grid-template-columns: 1fr; padding: 1.25rem; }
            .gallery-main { height: 280px; order: 1; }
            .gallery-thumbs { grid-template-columns: repeat(3, 1fr); order: 2; }
            .gallery-thumb { width: 100%; height: 62px; }
            .performance-core { grid-template-columns: 1fr 1fr; }
        }
    </style>
    <div class="container-shell">
        <div class="product-shell">
            <div class="container">
                <div class="detail-wrap row g-0">
                    <div class="col-lg-7 product-hero">
                        @if($laptop['slug'] === 'rog-strix-scar-18')
                            <div class="product-gallery" aria-label="{{ $laptop['name'] }} image gallery">
                                <div class="gallery-thumbs">
                                    @foreach([
                                        '9f3d19a9-93fc-43ee-a103-7b88fd4bc4cc.png',
                                        '2639233f-063d-4c75-9d27-b6204bce291c.png',
                                        'b57c26ac-6c44-4cd2-8e33-5cfff1986969.png',
                                    ] as $index => $image)
                                        <button type="button" class="gallery-thumb {{ $index === 0 ? 'active' : '' }}" onclick="selectProductImage(this, '{{ asset('Images/'.$image) }}')" aria-label="View product image {{ $index + 1 }}">
                                            <img src="{{ asset('Images/'.$image) }}" alt="{{ $laptop['name'] }} view {{ $index + 1 }}">
                                        </button>
                                    @endforeach
                                </div>
                                <img id="galleryMainImage" class="gallery-main" src="{{ asset('Images/9f3d19a9-93fc-43ee-a103-7b88fd4bc4cc.png') }}" alt="{{ $laptop['name'] }} main view">
                            </div>
                        @else
                            <div class="device-name">{{ strtoupper(substr($laptop['name'], 0, 3)) }}</div>
                            <div class="device-badges">
                                @foreach(array_slice($laptop['specs'], 0, 4) as $spec)
                                    <span class="device-badge">{{ $spec['label'] }}</span>
                                @endforeach
                            </div>
                        @endif
                        </div>
                  <div class="detail-price">
    @if($laptop['slug'] === 'rog-strix-scar-18')
        <strong><del>$2,999</del> {{ $laptop['priceLabel'] }}</strong>
        <span class="ready-tag">50% OFF</span>
    @else
        <strong>{{ $laptop['priceLabel'] }}</strong>
        <span class="ready-tag"><i class="fa-solid fa-check"></i> Ready to deploy</span>
    @endif
</div>

                        <div class="spec-grid">
                            @foreach($laptop['specs'] as $spec)
                                <div class="spec-box">
                                    <div class="spec-label">{{ $spec['label'] }}</div>
                                    <div class="spec-value">{{ $spec['value'] }}</div>
                                </div>
                            @endforeach
                        </div>

                        @if($laptop['slug'] === 'rog-strix-scar-18')
                            <div class="performance-core" aria-label="Performance highlights">
                                <div class="performance-card"><i class="fa-solid fa-microchip"></i><strong>Graphics</strong><span>NVIDIA GeForce RTX 5090 24GB GDDR7</span></div>
                                <div class="performance-card"><i class="fa-solid fa-display"></i><strong>Display</strong><span>18-inch 4K Nebula Display</span></div>
                                <div class="performance-card"><i class="fa-solid fa-memory"></i><strong>Memory</strong><span>64GB DDR5 RAM</span></div>
                                <div class="performance-card"><i class="fa-solid fa-hard-drive"></i><strong>Storage</strong><span>2TB PCIe 4.0 NVMe M.2 SSD</span></div>
                            </div>
                        @endif

                        <p class="description">{{ $laptop['description'] }}</p>

                        <div class="qty-row">
                            <div class="qty-box">
                                <button type="button" class="qty-btn" onclick="adjustQty(-1)">−</button>
                                <span class="qty-value" id="qtyValue">1</span>
                                <button type="button" class="qty-btn" onclick="adjustQty(1)">+</button>
                            </div>
                            <button type="button" class="buy-btn" onclick="addCurrentLaptopToCart()">Add to Arsenal</button>
                            <button type="button" id="wishlistButton" class="wishlist-btn" onclick="toggleWishlist()"><i class="fa-regular fa-heart"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5">
        <div class="detail-wrap p-4">
            <div class="d-flex align-items-end justify-content-between gap-3 mb-3 flex-wrap">
                <div><div class="eyebrow mb-2">Community signal</div><h2 class="h3 text-white mb-0">Rating & Review</h2></div>
                <span class="ready-tag"><i class="fa-solid fa-shield-check"></i> Verified-style feedback</span>
            </div>
            <div class="review-summary">
                <span id="averageRating" class="review-score">0.0</span>
                <div><div id="averageStars" class="review-stars">☆☆☆☆☆</div><div id="reviewCount" class="review-summary-title">0 reviews</div><div class="review-summary-copy">Ratings from the Arsenal community help the next buyer choose with confidence.</div></div>
            </div>
            <form id="reviewForm" class="review-composer">
                <div><div class="review-composer-title">Share your experience with {{ $laptop['name'] }}</div><div class="review-composer-copy">Give it a rating, then leave a quick note for the next player.</div><div class="star-picker" id="reviewRating" aria-label="Choose a rating"><button type="button" data-rating="1">★</button><button type="button" data-rating="2">★</button><button type="button" data-rating="3">★</button><button type="button" data-rating="4">★</button><button type="button" data-rating="5">★</button></div><input id="reviewText" class="form-control review-form-input mt-2" placeholder="What stood out to you?" required></div>
                <button class="buy-btn review-submit" type="submit"><i class="fa-solid fa-paper-plane me-2"></i>Publish review</button>
            </form>
            <div class="review-list-heading">Latest community reviews</div>
            <div id="reviewList" class="mb-3 text-secondary">No reviews yet. Be the first to share your experience.</div>
        </div>
    </div>

    <script>
        function selectProductImage(button, imageUrl) {
            const mainImage = document.getElementById('galleryMainImage');
            if (!mainImage) return;

            document.querySelectorAll('.gallery-thumb').forEach((thumbnail) => thumbnail.classList.remove('active'));
            button.classList.add('active');
            mainImage.style.opacity = '0';
            window.setTimeout(() => {
                mainImage.src = imageUrl;
                mainImage.style.opacity = '1';
            }, 120);
        }

        let currentQty = 1;
        function adjustQty(delta) {
            if (window.ARSENAL_FEATURES_DISABLED && window.ARSENAL_FEATURES_DISABLED.cart) return;
            currentQty = Math.max(1, currentQty + delta);
            document.getElementById('qtyValue').textContent = currentQty;
        }
        async function addCurrentLaptopToCart() {
            const response = await fetch('/cart/items', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ slug: @json($laptop['slug']), quantity: currentQty }),
            });
            if (response.ok) window.location.href = '/cart';
        }

        function toggleWishlist() {
            if (window.ARSENAL_FEATURES_DISABLED && window.ARSENAL_FEATURES_DISABLED.wishlist) return;
            const product = { name: @json($laptop['name']), slug: @json($laptop['slug']), price: @json($laptop['price']), priceLabel: @json($laptop['priceLabel']) };
            const wishlist = JSON.parse(localStorage.getItem('arsenalWishlist') || '[]');
            const index = wishlist.findIndex(item => item.slug === product.slug);
            index >= 0 ? wishlist.splice(index, 1) : wishlist.push(product);
            localStorage.setItem('arsenalWishlist', JSON.stringify(wishlist));
            updateWishlistButton();
            window.dispatchEvent(new Event('storage'));
        }

        function updateWishlistButton() {
            if (window.ARSENAL_FEATURES_DISABLED && window.ARSENAL_FEATURES_DISABLED.wishlist) return;
            const saved = JSON.parse(localStorage.getItem('arsenalWishlist') || '[]').some(item => item.slug === @json($laptop['slug']));
            document.getElementById('wishlistButton').innerHTML = saved ? '<i class="fa-solid fa-heart"></i>' : '<i class="fa-regular fa-heart"></i>';
            document.getElementById('wishlistButton').setAttribute('aria-label', saved ? 'Remove from wishlist' : 'Add to wishlist');
        }

        document.getElementById('reviewForm')?.addEventListener('submit', function (event) {
            event.preventDefault();
            const key = 'arsenalReviews_' + @json($laptop['slug']);
            const reviews = JSON.parse(localStorage.getItem(key) || '[]');
            const rating = Number(document.querySelector('#reviewRating button.active')?.dataset.rating || 0);
            if (!rating) return;
            const reviewerPool = [
                ['Maya Chen', 12], ['Jon Bell', 18], ['Aisha Patel', 32], ['Luca Moretti', 41],
                ['Nora Williams', 47], ['Ethan Cole', 54], ['Sofia Martin', 61], ['Daniel Kim', 68]
            ];
            const usedAvatars = reviews.map(review => Number(review.avatarId)).filter(Boolean);
            const availableReviewers = reviewerPool.filter(([, avatarId]) => !usedAvatars.includes(avatarId));
            const [reviewerName, avatarId] = (availableReviewers.length ? availableReviewers : reviewerPool)[Math.floor(Math.random() * (availableReviewers.length ? availableReviewers : reviewerPool).length)];
            reviews.unshift({ rating, text: document.getElementById('reviewText').value.trim(), reviewerName, avatarId, avatar: `https://i.pravatar.cc/80?img=${avatarId}`, createdAt: new Date().toLocaleDateString() });
            localStorage.setItem(key, JSON.stringify(reviews));
            renderReviews();
            this.reset();
        });

        function renderReviews() {
            const reviews = JSON.parse(localStorage.getItem('arsenalReviews_' + @json($laptop['slug'])) || '[]');
            const average = reviews.length ? reviews.reduce((sum, review) => sum + Number(review.rating), 0) / reviews.length : 0;
            document.getElementById('averageRating').textContent = average.toFixed(1);
            document.getElementById('averageStars').textContent = '★'.repeat(Math.round(average)) + '☆'.repeat(5 - Math.round(average));
            document.getElementById('reviewCount').textContent = `${reviews.length} review${reviews.length === 1 ? '' : 's'}`;
            document.getElementById('reviewList').innerHTML = reviews.length
                ? reviews.map(review => `<article class="review-card"><img class="review-avatar" src="${review.avatar || 'https://i.pravatar.cc/80?u=arsenal'}" alt="${escapeHtml(review.reviewerName || 'Reviewer')} avatar"><div><div><span class="review-author">${escapeHtml(review.reviewerName || 'Arsenal customer')}</span><span class="review-date ms-2">Verified buyer${review.createdAt ? ` · ${escapeHtml(review.createdAt)}` : ''}</span></div><div class="review-stars">${'★'.repeat(review.rating)}${'☆'.repeat(5 - review.rating)}</div><p class="review-text">${escapeHtml(review.text)}</p></div></article>`).join('')
                : 'No reviews yet. Be the first to share your experience.';
        }
        function escapeHtml(value) {
            return String(value).replace(/[&<>'"]/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;' })[character]);
        }
        document.querySelectorAll('#reviewRating button').forEach(button => button.addEventListener('click', () => {
            document.querySelectorAll('#reviewRating button').forEach(item => item.classList.toggle('active', Number(item.dataset.rating) <= Number(button.dataset.rating)));
        }));
        updateWishlistButton();
        renderReviews();
    </script>
@endsection
