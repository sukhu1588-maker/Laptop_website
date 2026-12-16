@extends('layouts.master')

@section('title', request()->routeIs('wishlist') ? 'Arsenal | Wishlist' : 'Arsenal | Cart')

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
        .container-shell { min-height: 100vh; }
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
        .navbar-brand { display: flex; align-items: center; gap: 0.9rem; text-decoration: none; color: #fff !important; }
        .arsenal-logo-wrapper { width: 52px; height: 52px; }
        .arsenal-logo-box svg { width: 52px; height: 52px; }
        .brand-name { font-size: 1.4rem; font-weight: 900; letter-spacing: 0.12rem; text-transform: uppercase; }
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
        .nav-tools { display: flex; align-items: center; gap: 1rem; }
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
        .search-shell i { position: absolute; right: 1rem; color: rgba(203, 213, 225, 0.7); }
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
        .page-shell {
                padding: 2rem 0 4rem;
        }
            .shop-hero {
                position: relative;
                overflow: hidden;
                padding: clamp(1.5rem, 4vw, 3rem);
                margin-bottom: 1.5rem;
                border: 1px solid rgba(117, 149, 192, 0.35);
                border-radius: 24px;
                background:
                    radial-gradient(circle at 82% 8%, rgba(30, 167, 255, .18), transparent 30%),
                    radial-gradient(circle at 12% 100%, rgba(255, 93, 58, .18), transparent 36%),
                    linear-gradient(135deg, rgba(16, 27, 44, .98), rgba(7, 13, 24, .98));
                box-shadow: 0 24px 60px rgba(0, 0, 0, .22);
            }
            .shop-kicker {
                display: inline-flex;
                align-items: center;
                gap: .5rem;
                color: #8bd5ff;
                font-size: .7rem;
                font-weight: 900;
                letter-spacing: .16rem;
                text-transform: uppercase;
            }
            .shop-hero h1 {
                margin: .65rem 0 .5rem;
                color: #fff;
                font-size: clamp(2.1rem, 5vw, 3.8rem);
                font-weight: 900;
                letter-spacing: -.06em;
                line-height: .98;
                text-transform: uppercase;
            }
            .shop-hero p {
                max-width: 620px;
                margin: 0;
                color: var(--muted);
                line-height: 1.65;
            }
            .shop-tabs {
                display: inline-flex;
                gap: .45rem;
                margin-top: 1.4rem;
                padding: .35rem;
                border: 1px solid rgba(117, 149, 192, .3);
                border-radius: 14px;
                background: rgba(3, 9, 18, .48);
            }
            .shop-tab {
                display: inline-flex;
                align-items: center;
                gap: .55rem;
                padding: .7rem 1rem;
                border-radius: 10px;
                color: #a9b9d1;
                font-size: .75rem;
                font-weight: 900;
                letter-spacing: .08rem;
                text-decoration: none;
                text-transform: uppercase;
                transition: background .2s ease, color .2s ease, transform .2s ease;
            }
            .shop-tab:hover { color: #fff; transform: translateY(-1px); }
            .shop-tab.active {
                color: white;
                background: linear-gradient(110deg, rgba(255, 93, 58, .95), rgba(247, 52, 45, .82));
                box-shadow: 0 6px 20px rgba(255, 75, 50, .2);
            }
            .shop-tab-count {
                display: inline-grid;
                min-width: 1.35rem;
                height: 1.35rem;
                place-items: center;
                padding: 0 .25rem;
                border-radius: 999px;
                background: rgba(255, 255, 255, .14);
                font-size: .68rem;
            }
        .cart-card {
            background: linear-gradient(180deg, rgba(15, 25, 40, 0.95), rgba(10, 17, 27, 0.95));
            border: 1px solid var(--line);
            border-radius: 22px;
            box-shadow: 0 18px 32px rgba(0,0,0,0.15);
        }
        .cart-items {
            padding: clamp(1rem, 2.5vw, 1.6rem);
        }
        .summary-panel {
            padding: 1.5rem;
        }
        .empty-state {
            color: var(--muted);
            padding: 2.5rem 1rem;
            text-align: center;
        }
        .empty-state-icon {
            display: grid;
            width: 4.2rem;
            height: 4.2rem;
            place-items: center;
            margin: 0 auto 1rem;
            border: 1px solid rgba(117, 149, 192, .3);
            border-radius: 20px;
            background: rgba(30, 167, 255, .08);
            color: #72caff;
            font-size: 1.6rem;
        }
        .empty-state h3 { color: #fff; font-size: 1.35rem; font-weight: 900; }
        .empty-state p { max-width: 440px; margin: .5rem auto 1rem; line-height: 1.6; }
        .empty-state a { color: #ff9b7b; font-weight: 800; }
        .cart-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.9rem;
            margin-bottom: 1.2rem;
        }
        .cart-heading-copy { display:flex; align-items:center; gap:.9rem; }
        .cart-heading-copy p { margin:.2rem 0 0; color:var(--muted); font-size:.82rem; }
        .cart-toolbar-actions { display:flex; align-items:center; gap:.5rem; }
        .subtle-action {
            border: 1px solid rgba(117, 149, 192, .3);
            border-radius: 10px;
            background: rgba(12, 21, 33, .72);
            color: #c5d4e8;
            padding: .55rem .75rem;
            font-size: .72rem;
            font-weight: 800;
        }
        .subtle-action:hover { border-color: rgba(255, 93, 58, .55); color:#fff; }
        .subtle-action:disabled { opacity: .55; cursor: wait; }
        .shop-message {
            display:none;
            margin-bottom:1rem;
            padding:.8rem 1rem;
            border:1px solid rgba(30,167,255,.3);
            border-radius:12px;
            background:rgba(30,167,255,.08);
            color:#cceaff;
            font-size:.85rem;
        }
        .shop-message.show { display:block; }
        .shop-message.error { border-color:rgba(255,107,117,.45); background:rgba(255,107,117,.08); color:#ffb4bb; }
        .cart-item {
            display:grid;
            grid-template-columns: 112px minmax(0, 1fr) auto;
            align-items:center;
            gap:1rem;
            padding:1rem;
            margin:.75rem 0;
            border:1px solid rgba(117,149,192,.2);
            border-radius:18px;
            background:linear-gradient(130deg,rgba(17,27,42,.76),rgba(8,14,24,.56));
            transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease;
        }
        .cart-item:hover { transform:translateY(-2px); border-color:rgba(30,167,255,.35); box-shadow:0 14px 30px rgba(0,0,0,.16); }
        .cart-visual {
            display:grid;
            width:112px;
            height:96px;
            place-items:center;
            overflow:hidden;
            border:1px solid rgba(117,149,192,.22);
            border-radius:14px;
            background:radial-gradient(circle at 50% 15%,rgba(30,167,255,.17),transparent 55%),rgba(3,9,18,.72);
            color:#74cfff;
            font-size:1.8rem;
        }
        .cart-visual img { width:100%; height:100%; object-fit:contain; padding:.4rem; }
        .cart-item-main { min-width:0; }
        .cart-item-bottom, .wishlist-actions { grid-column:2 / 4; grid-row:2; }
        .cart-name { color:#fff; font-size:1.12rem; font-weight:900; line-height:1.15; }
        .cart-item-bottom { display:flex; flex-wrap:wrap; align-items:center; gap:.7rem 1rem; margin-top:.8rem; }
        .cart-item-controls { display:flex; align-items:center; gap:.65rem; }
        .item-remove {
            border:0;
            background:transparent;
            color:#ff929a;
            font-size:.72rem;
            font-weight:800;
        }
        .item-remove:hover { color:#fff; }
        .save-later {
            border:0;
            background:transparent;
            color:#8bd5ff;
            font-size:.72rem;
            font-weight:800;
        }
        .save-later:hover { color:#fff; }
        .item-price { min-width:100px; color:#fff; font-size:1rem; font-weight:900; text-align:right; white-space:nowrap; }
        .wishlist-actions { display:flex; flex-wrap:wrap; align-items:center; gap:.5rem; }
        .wishlist-actions .detail-btn { border-radius:10px; }
        .wishlist-remove {
            width:38px;
            height:38px;
            border:1px solid rgba(255,107,117,.28);
            border-radius:10px;
            background:rgba(255,107,117,.07);
            color:#ff9ba3;
        }
        .wishlist-remove:hover { background:rgba(255,107,117,.18); color:#fff; }
        .wishlist-add {
            border:1px solid rgba(30,167,255,.35);
            border-radius:10px;
            background:rgba(30,167,255,.1);
            color:#c7eaff;
            padding:.55rem .7rem;
            font-size:.72rem;
            font-weight:900;
        }
        .wishlist-add:hover { background:rgba(30,167,255,.2); color:#fff; }
        .summary-eyebrow { color:#8bd5ff; font-size:.68rem; font-weight:900; letter-spacing:.14rem; text-transform:uppercase; }
        .summary-title { margin:.4rem 0 1.1rem; color:#fff; font-size:1.35rem; font-weight:900; text-transform:uppercase; }
        .summary-perks { display:grid; gap:.8rem; margin-top:1.2rem; padding-top:1.1rem; border-top:1px solid rgba(117,149,192,.2); color:var(--muted); font-size:.76rem; }
        .summary-perks i { width:1rem; color:#70d9b2; }
        .wishlist-summary { display:none; }
        }
        .cart-brand-mark {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .cart-brand-mark .arsenal-logo-wrapper {
            width: 42px;
            height: 42px;
        }
        .cart-brand-mark .arsenal-logo-box svg {
            width: 42px;
            height: 42px;
        }
        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(117, 149, 192, 0.2);
        }
        .cart-item:last-child { border-bottom: none; }
        .cart-name {
            font-size: 1.05rem;
            font-weight: 800;
        }
        .cart-meta {
            color: var(--muted);
            font-size: 0.78rem;
            margin-top: 0.3rem;
        }
        .cart-parts {
            color: #cfe6ff;
            font-size: 0.73rem;
            margin-top: 0.45rem;
            line-height: 1.7;
        }
        .cart-parts .part-line {
            display: block;
            white-space: normal;
        }
        .qty-inline {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: rgba(12, 21, 33, 0.8);
            border: 1px solid rgba(117,149,192,0.35);
            border-radius: 12px;
            padding: 0.35rem 0.5rem;
        }
        .qty-inline button {
            border: none;
            background: transparent;
            color: white;
            font-size: 1.1rem;
            width: 28px;
            height: 28px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
            color: var(--muted);
        }
        .summary-total {
            margin-top: 0.9rem;
            padding-top: 0.9rem;
            border-top: 1px solid rgba(117,149,192,0.2);
            font-weight: 800;
            color: white;
        }
        .checkout-btn {
            width: 100%;
            margin-top: 1rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(90deg, var(--red), var(--red-dark));
            color: white;
            font-weight: 900;
            letter-spacing: 0.08rem;
            text-transform: uppercase;
            padding: 0.9rem 1rem;
            text-align:center;
            text-decoration:none;
            display:block;
        }
        .checkout-btn.disabled {
            opacity: .45;
            pointer-events: none;
            cursor: not-allowed;
        }
        .cart-items-grid { display:grid; gap:.75rem; }
        @media (max-width: 767px) {
            .cart-page-header { align-items:flex-start; }
            .cart-heading-copy { align-items:flex-start; }
            .cart-toolbar-actions { flex-direction:column; }
            .subtle-action { width:100%; }
            .cart-item { grid-template-columns:76px minmax(0,1fr); padding:.8rem; gap:.8rem; }
            .cart-visual { width:76px; height:82px; grid-row:span 2; }
            .cart-item-main { grid-column:2; grid-row:1; align-self:end; }
            .cart-item-controls { flex-wrap:wrap; }
            .cart-item-bottom, .wishlist-actions { grid-column:2; grid-row:3; align-self:start; margin-top:.1rem; }
            .item-price { grid-column:2; grid-row:2; align-self:start; min-width:0; text-align:left; font-size:.9rem; }
            .cart-meta { font-size:.72rem; }
        }
        @media (max-width: 480px) {
            .shop-tabs { display:grid; grid-template-columns:1fr 1fr; width:100%; }
            .shop-tab { justify-content:center; padding:.65rem .4rem; font-size:.66rem; }
            .cart-page-header { flex-wrap:wrap; }
            .cart-heading-copy h2 { font-size:1.4rem; }
            .cart-toolbar-actions { width:100%; flex-direction:row; }
        }
    </style>
    <div class="container-shell">
        <div class="page-shell">
            <div class="container">
                <section class="shop-hero">
                    <div class="shop-kicker"><i class="fa-solid fa-bolt"></i> Arsenal loadout</div>
                    <h1 id="shopHeroTitle">Your next level starts here.</h1>
                    <p id="shopHeroDescription">Review your gear, tune your cart, and get ready to play.</p>
                    <nav class="shop-tabs" aria-label="Shopping lists">
                        <a href="{{ route('cart') }}" id="cartTab" class="shop-tab">
                            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> Cart <span class="shop-tab-count" id="cartTabCount">0</span>
                        </a>
                        <a href="{{ route('wishlist') }}" id="wishlistTab" class="shop-tab">
                            <i class="fa-solid fa-heart" aria-hidden="true"></i> Saved <span class="shop-tab-count" id="wishlistTabCount">0</span>
                        </a>
                    </nav>
                </section>
                <div id="shopMessage" class="shop-message" role="status" aria-live="polite"></div>
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="cart-card cart-items">
                            <div class="cart-page-header">
                                <div class="cart-heading-copy">
                                    <div class="cart-brand-mark">@include('partials.arsenal-logo')</div>
                                    <div>
                                        <h2 id="cartPageTitle" style="font-weight:900; letter-spacing:-0.06em; text-transform:uppercase; margin:0;">Your Cart</h2>
                                        <p id="cartPageSubtitle">Your gear, ready for checkout.</p>
                                    </div>
                                </div>
                                <div class="cart-toolbar-actions">
                                    <button type="button" id="refreshListButton" class="subtle-action"><i class="fa-solid fa-rotate me-1" aria-hidden="true"></i> Refresh</button>
                                    <button type="button" id="clearCartButton" class="subtle-action"><i class="fa-regular fa-trash-can me-1" aria-hidden="true"></i> Clear cart</button>
                                </div>
                            </div>
                            <div id="cartItems" class="cart-items-grid" aria-live="polite">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></div>
                                    <h3>Your cart is warming up</h3>
                                    <p>Pick your next gaming upgrade and it will appear here.</p>
                                    <a href="{{ route('laptops') }}" class="btn btn-danger fw-bold px-4">Explore laptops</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div id="cartSummary" class="cart-card summary-panel">
                            <div class="summary-eyebrow">Ready when you are</div>
                            <h3 class="summary-title">Order summary</h3>
                            <div class="summary-row"><span>Items subtotal</span><span id="subtotal">$0.00</span></div>
                            <div class="summary-row"><span>Delivery</span><span id="delivery">Free</span></div>
                            <div class="summary-row summary-total"><span>Estimated total</span><span id="total">$0.00</span></div>
                            <a id="checkoutLink" href="{{ route('checkout.payment') }}" class="checkout-btn" aria-disabled="true">Proceed to payment <i class="fa-solid fa-arrow-right ms-2" aria-hidden="true"></i></a>
                            <div class="summary-perks">
                                <div><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Secure checkout</div>
                                <div><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Free tracked delivery</div>
                                <div><i class="fa-solid fa-headset" aria-hidden="true"></i> Arsenal support, after checkout</div>
                            </div>
                        </div>
                        <div id="wishlistSummary" class="cart-card summary-panel wishlist-summary">
                            <div class="summary-eyebrow">Built for your next upgrade</div>
                            <h3 class="summary-title">Saved for later</h3>
                            <p class="text-secondary small">Your saved gear stays on this device. Add a favorite to your cart whenever you're ready.</p>
                            <a href="{{ route('laptops') }}" class="checkout-btn">Explore more gear <i class="fa-solid fa-arrow-right ms-2" aria-hidden="true"></i></a>
                            <div class="summary-perks">
                                <div><i class="fa-solid fa-heart" aria-hidden="true"></i> Your shortlist, always close</div>
                                <div><i class="fa-solid fa-cart-plus" aria-hidden="true"></i> Move saved items to cart anytime</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const isWishlist = @json(request()->routeIs('wishlist'));
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const cartItems = document.getElementById('cartItems');
            const subtotalEl = document.getElementById('subtotal');
            const totalEl = document.getElementById('total');
            const checkoutLink = document.getElementById('checkoutLink');
            const cartSummary = document.getElementById('cartSummary');
            const wishlistSummary = document.getElementById('wishlistSummary');
            const shopMessage = document.getElementById('shopMessage');
            const clearCartButton = document.getElementById('clearCartButton');
            const refreshListButton = document.getElementById('refreshListButton');
            const wishlistKey = 'arsenalWishlist';
            const routes = {
                cartData: @json(route('cart.data')),
                cartItems: @json(route('cart.items.store')),
                cartItemUpdate: @json(route('cart.items.update', ['slug' => '__slug__'])),
                cartItemDestroy: @json(route('cart.items.destroy', ['slug' => '__slug__'])),
                cartDestroy: @json(route('cart.destroy')),
                checkout: @json(route('checkout.payment')),
                laptops: @json(route('laptops')),
                laptopDetails: @json(route('laptop.details', ['slug' => '__slug__'])),
            };
            const productImages = {
                'rog-strix-scar-18': @json(asset('Images/image  1.png')),
                'razer-blade-16': @json(asset('Images/image 2.png')),
                'alienware-m18': @json(asset('Images/image 3.png')),
                'asus-tuf-gaming-a15': @json(asset('Images/image 4.png')),
            };
            let currentItems = [];
            let busy = false;

            function money(amount) {
                return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(amount);
            }

            function readWishlist() {
                const saved = JSON.parse(localStorage.getItem(wishlistKey) || '[]');
                if (!Array.isArray(saved)) throw new Error('Saved wishlist data is not a list.');
                return saved.filter(item => item && typeof item.slug === 'string');
            }

            function setMessage(message, isError = false) {
                shopMessage.textContent = message;
                shopMessage.classList.toggle('error', isError);
                shopMessage.classList.toggle('show', Boolean(message));
            }

            async function apiRequest(url, options = {}) {
                const response = await fetch(url, {
                    ...options,
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                        ...options.headers,
                    },
                });
                const data = await response.json().catch(() => ({}));
                if (!response.ok) {
                    const validationMessage = data.errors ? Object.values(data.errors).flat()[0] : null;
                    throw new Error(validationMessage || data.message || 'The request could not be completed. Please try again.');
                }
                return data;
            }

            function createElement(tag, className, text) {
                const element = document.createElement(tag);
                if (className) element.className = className;
                if (text !== undefined) element.textContent = text;
                return element;
            }

            function renderEmptyState() {
                const wrapper = createElement('div', 'empty-state');
                const icon = createElement('div', 'empty-state-icon');
                const iconElement = document.createElement('i');
                iconElement.className = isWishlist ? 'fa-regular fa-heart' : 'fa-solid fa-bag-shopping';
                iconElement.setAttribute('aria-hidden', 'true');
                icon.append(iconElement);
                const heading = createElement('h3', '', isWishlist ? 'Your shortlist is waiting' : 'Your cart is warming up');
                const description = createElement('p', '', isWishlist
                    ? 'Save the gear you love and come back to it whenever you are ready.'
                    : 'Pick your next gaming upgrade and it will appear here.');
                const link = createElement('a', 'btn btn-danger fw-bold px-4', isWishlist ? 'Find your next favorite' : 'Explore laptops');
                link.href = routes.laptops;
                wrapper.append(icon, heading, description, link);
                cartItems.replaceChildren(wrapper);
            }

            function renderItem(product) {
                const row = createElement('article', 'cart-item');
                const visual = createElement('div', 'cart-visual');
                const imageUrl = productImages[product.slug];
                if (imageUrl) {
                    const image = document.createElement('img');
                    image.src = imageUrl;
                    image.alt = `${product.name || 'Gaming gear'} product image`;
                    image.loading = 'lazy';
                    image.onerror = () => {
                        image.remove();
                        visual.append(createElement('span', '', (product.name || 'AG').slice(0, 2).toUpperCase()));
                    };
                    visual.append(image);
                } else {
                    const icon = document.createElement('i');
                    icon.className = product.components?.length ? 'fa-solid fa-computer' : 'fa-solid fa-laptop';
                    icon.setAttribute('aria-hidden', 'true');
                    visual.append(icon);
                }

                const main = createElement('div', 'cart-item-main');
                const name = createElement('div', 'cart-name', product.name || 'Gaming gear');
                const quantity = Math.max(1, Number(product.quantity) || 1);
                const price = Number(product.price) || 0;
                const meta = createElement('div', 'cart-meta', `${product.priceLabel || money(price)}${isWishlist ? '' : ` · ${quantity} ${quantity === 1 ? 'item' : 'items'}`}`);
                main.append(name, meta);

                if (Array.isArray(product.components) && product.components.length) {
                    const parts = createElement('div', 'cart-parts');
                    product.components.forEach(part => {
                        const partLine = createElement('span', 'part-line', `${part.label || 'Component'}: ${part.value || ''}`);
                        parts.append(partLine);
                    });
                    main.append(parts);
                }

                const actions = createElement(isWishlist ? 'div' : 'div', isWishlist ? 'wishlist-actions' : 'cart-item-bottom');
                if (isWishlist) {
                    const addButton = createElement('button', 'wishlist-add', 'Add to cart');
                    addButton.type = 'button';
                    addButton.dataset.action = 'add-to-cart';
                    addButton.dataset.slug = product.slug;
                    addButton.insertAdjacentHTML('afterbegin', '<i class="fa-solid fa-cart-plus me-1" aria-hidden="true"></i>');

                    const detailsLink = createElement('a', 'detail-btn', 'Details');
                    detailsLink.href = routes.laptopDetails.replace('__slug__', encodeURIComponent(product.slug));
                    const removeButton = createElement('button', 'wishlist-remove', '');
                    removeButton.type = 'button';
                    removeButton.dataset.action = 'remove-wishlist';
                    removeButton.dataset.slug = product.slug;
                    removeButton.setAttribute('aria-label', `Remove ${product.name || 'item'} from saved list`);
                    removeButton.title = 'Remove from saved';
                    removeButton.innerHTML = '<i class="fa-solid fa-trash-can" aria-hidden="true"></i>';
                    actions.append(addButton, detailsLink, removeButton);
                } else {
                    const controls = createElement('div', 'cart-item-controls');
                    const quantityControl = createElement('div', 'qty-inline');
                    const decrease = createElement('button', '', '−');
                    decrease.type = 'button';
                    decrease.dataset.action = 'quantity';
                    decrease.dataset.delta = '-1';
                    decrease.dataset.slug = product.slug;
                    decrease.setAttribute('aria-label', `Decrease quantity of ${product.name || 'item'}`);
                    const quantityValue = createElement('span', '', String(quantity));
                    const increase = createElement('button', '', '+');
                    increase.type = 'button';
                    increase.dataset.action = 'quantity';
                    increase.dataset.delta = '1';
                    increase.dataset.slug = product.slug;
                    increase.disabled = quantity >= 99;
                    increase.setAttribute('aria-label', `Increase quantity of ${product.name || 'item'}`);
                    quantityControl.append(decrease, quantityValue, increase);

                    const removeButton = createElement('button', 'item-remove', 'Remove');
                    removeButton.type = 'button';
                    removeButton.dataset.action = 'remove-cart';
                    removeButton.dataset.slug = product.slug;
                    controls.append(quantityControl, removeButton);

                    const saveButton = createElement('button', 'save-later', '♡ Save for later');
                    saveButton.type = 'button';
                    saveButton.dataset.action = 'save-for-later';
                    saveButton.dataset.slug = product.slug;
                    actions.append(controls, saveButton);
                }

                const lineTotal = createElement('div', 'item-price', money(price * quantity));
                row.append(visual, main, lineTotal, actions);
                return row;
            }

            function renderItems(items) {
                cartItems.replaceChildren();
                if (!items.length) {
                    renderEmptyState();
                    return;
                }
                items.forEach(product => cartItems.append(renderItem(product)));
            }

            function setBusy(isBusy) {
                busy = isBusy;
                document.querySelectorAll('[data-action]').forEach(button => {
                    button.disabled = isBusy;
                });
                clearCartButton.disabled = isBusy || isWishlist || currentItems.length === 0;
                refreshListButton.disabled = isBusy;
            }

            async function renderCart() {
                const response = await apiRequest(routes.cartData);
                const wishlist = isWishlist ? readWishlist() : null;
                currentItems = isWishlist ? wishlist : response.items;
                if (!Array.isArray(currentItems)) throw new Error('The cart response did not contain an item list.');

                const cartCount = response.items.reduce((sum, item) => sum + Math.max(0, Number(item.quantity) || 0), 0);
                const wishlistCount = isWishlist ? currentItems.length : readWishlist().length;
                document.getElementById('cartTabCount').textContent = String(isWishlist
                    ? Number(document.getElementById('cartTabCount').textContent) || 0
                    : cartCount);
                document.getElementById('wishlistTabCount').textContent = String(wishlistCount);
                const navCartCount = document.getElementById('navCartCount');
                if (navCartCount && !isWishlist) navCartCount.textContent = String(cartCount);
                const navWishlistCount = document.getElementById('navWishlistCount');
                if (navWishlistCount) navWishlistCount.textContent = String(wishlistCount);

                renderItems(currentItems);
                if (isWishlist) return;

                const subtotal = currentItems.reduce((sum, item) => sum + (Number(item.price) || 0) * (Number(item.quantity) || 1), 0);
                subtotalEl.textContent = money(subtotal);
                totalEl.textContent = money(subtotal);
                checkoutLink.classList.toggle('disabled', currentItems.length === 0);
                checkoutLink.setAttribute('aria-disabled', String(currentItems.length === 0));
                checkoutLink.href = currentItems.length ? routes.checkout : routes.laptops;
                clearCartButton.disabled = busy || currentItems.length === 0;
            }

            function notifyWishlistChanged() {
                window.dispatchEvent(new Event('storage'));
                window.dispatchEvent(new CustomEvent('arsenal:wishlist-updated'));
            }

            async function handleItemAction(button) {
                if (busy) return;
                const slug = button.dataset.slug;
                if (!slug) return;

                setBusy(true);
                setMessage('');
                try {
                    if (button.dataset.action === 'quantity') {
                        await apiRequest(routes.cartItemUpdate.replace('__slug__', encodeURIComponent(slug)), {
                            method: 'PATCH',
                            body: JSON.stringify({ delta: Number(button.dataset.delta) }),
                        });
                        setMessage('Cart quantity updated.');
                    } else if (button.dataset.action === 'remove-cart') {
                        await apiRequest(routes.cartItemDestroy.replace('__slug__', encodeURIComponent(slug)), { method: 'DELETE' });
                        setMessage('Item removed from your cart.');
                    } else if (button.dataset.action === 'remove-wishlist') {
                        localStorage.setItem(wishlistKey, JSON.stringify(readWishlist().filter(item => item.slug !== slug)));
                        notifyWishlistChanged();
                        setMessage('Removed from your saved list.');
                    } else if (button.dataset.action === 'add-to-cart') {
                        await apiRequest(routes.cartItems, {
                            method: 'POST',
                            body: JSON.stringify({ slug, quantity: 1 }),
                        });
                        localStorage.setItem(wishlistKey, JSON.stringify(readWishlist().filter(item => item.slug !== slug)));
                        notifyWishlistChanged();
                        setMessage('Added to your cart and removed from saved items.');
                    } else if (button.dataset.action === 'save-for-later') {
                        const product = currentItems.find(item => item.slug === slug);
                        if (!product) throw new Error('This item is no longer in your cart. Refresh and try again.');
                        const wishlist = readWishlist();
                        if (!wishlist.some(item => item.slug === slug)) {
                            localStorage.setItem(wishlistKey, JSON.stringify([...wishlist, product]));
                        }
                        await apiRequest(routes.cartItemDestroy.replace('__slug__', encodeURIComponent(slug)), { method: 'DELETE' });
                        notifyWishlistChanged();
                        setMessage('Saved for later and removed from your cart.');
                    }
                    await renderCart();
                } catch (error) {
                    setMessage(error.message || 'Could not update your list. Please try again.', true);
                } finally {
                    setBusy(false);
                }
            }

            document.getElementById('cartTab').classList.toggle('active', !isWishlist);
            document.getElementById('wishlistTab').classList.toggle('active', isWishlist);
            document.getElementById('cartTab').setAttribute('aria-current', isWishlist ? 'false' : 'page');
            document.getElementById('wishlistTab').setAttribute('aria-current', isWishlist ? 'page' : 'false');
            document.getElementById('shopHeroTitle').textContent = isWishlist ? 'Your next favorite is saved.' : 'Your next level starts here.';
            document.getElementById('shopHeroDescription').textContent = isWishlist
                ? 'Your personal shortlist of gaming gear, ready when you are.'
                : 'Review your gear, tune your cart, and get ready to play.';
            document.getElementById('cartPageTitle').textContent = isWishlist ? 'Your Wishlist' : 'Your Cart';
            document.getElementById('cartPageSubtitle').textContent = isWishlist
                ? 'Your favorites are all in one place.'
                : 'Your gear, ready for checkout.';
            cartSummary.classList.toggle('d-none', isWishlist);
            wishlistSummary.style.display = isWishlist ? 'block' : 'none';
            clearCartButton.classList.toggle('d-none', isWishlist);

            cartItems.addEventListener('click', event => {
                const button = event.target.closest('[data-action]');
                if (button) handleItemAction(button);
            });

            clearCartButton.addEventListener('click', async () => {
                if (busy || !currentItems.length || !window.confirm('Remove all items from your cart?')) return;
                setBusy(true);
                setMessage('');
                try {
                    await apiRequest(routes.cartDestroy, { method: 'DELETE' });
                    await renderCart();
                    setMessage('Your cart has been cleared.');
                } catch (error) {
                    setMessage(error.message || 'Could not clear the cart. Please try again.', true);
                } finally {
                    setBusy(false);
                }
            });

            refreshListButton.addEventListener('click', async () => {
                if (busy) return;
                setBusy(true);
                setMessage('');
                try {
                    await renderCart();
                    setMessage(isWishlist ? 'Saved items refreshed.' : 'Cart refreshed.');
                } catch (error) {
                    setMessage(error.message || 'Could not refresh your list. Please try again.', true);
                } finally {
                    setBusy(false);
                }
            });

            window.addEventListener('storage', event => {
                if (event.key === wishlistKey || event.key === null) renderCart().catch(error => setMessage(error.message, true));
            });
            window.addEventListener('arsenal:wishlist-updated', () => {
                if (isWishlist) renderCart().catch(error => setMessage(error.message, true));
                else updateCounts();
            });

            try {
                await renderCart();
            } catch (error) {
                setMessage(error.message || 'Could not load your items. Please refresh the page.', true);
                cartItems.replaceChildren(createElement('div', 'empty-state', error.message || 'Could not load your items.'));
            } finally {
                setBusy(false);
            }
        });
    </script>
@endsection
