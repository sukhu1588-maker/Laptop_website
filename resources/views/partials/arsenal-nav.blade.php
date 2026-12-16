<nav class="navbar navbar-arsenal sticky-top">
    <div class="container-fluid px-4 px-lg-5">
        <a class="navbar-brand d-flex align-items-center gap-3" href="/home">
            @include('partials.arsenal-logo')
            <div class="brand-copy">
                <span class="brand-name">ARSENAL</span>
            </div>
        </a>

        <div class="navbar-nav-wrap">
            <a href="/home" class="nav-link {{ Request::is('home') ? 'active' : '' }}">HOME</a>
            <a href="/laptops" class="nav-link {{ Request::is('laptops*') ? 'active' : '' }}">LAPTOPS</a>
            <a href="/peripherals" class="nav-link {{ Request::is('peripherals') ? 'active' : '' }}">GEAR</a>
            <a href="/support" class="nav-link {{ Request::is('support') ? 'active' : '' }}">SUPPORT</a>
            <a href="{{ route('orders.track') }}" class="nav-link {{ Request::is('orders/track') ? 'active' : '' }}">TRACK ORDER</a>
        </div>

        <div class="nav-tools">
            <form class="search-shell" method="GET" action="{{ route('laptops') }}" role="search">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search gear..." aria-label="Search gear">
                <button type="submit" class="search-submit" aria-label="Search laptops" title="Search laptops"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>
            </form>
            @guest
                <a href="/login" class="nav-link ms-3">Sign in</a>
            @endguest
            @auth
                <a href="{{ route('profile.edit') }}" class="nav-link ms-3">Profile</a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link p-0 ms-2" style="color:inherit;">Logout</button>
                </form>
            @endauth

            <a href="{{ route('cart') }}" class="cart-button" aria-label="Cart">
                <span>CART</span>
                <span class="cart-pill" id="navCartCount">0</span>
            </a>
            <a href="{{ route('wishlist') }}" class="nav-link" aria-label="Wishlist">SAVED <span id="navWishlistCount">0</span></a>
            <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Open navigation" aria-expanded="false"><i class="fa-solid fa-bars"></i></button>
        </div>
    </div>
    <div class="mobile-nav-panel" id="mobileNavPanel" aria-hidden="true">
        <a href="/home" class="nav-link {{ Request::is('home') ? 'active' : '' }}">HOME</a>
        <a href="/laptops" class="nav-link {{ Request::is('laptops*') ? 'active' : '' }}">LAPTOPS</a>
        <a href="/peripherals" class="nav-link {{ Request::is('peripherals') ? 'active' : '' }}">GEAR</a>
        <a href="/support" class="nav-link {{ Request::is('support') ? 'active' : '' }}">SUPPORT</a>
        <a href="{{ route('orders.track') }}" class="nav-link {{ Request::is('orders/track') ? 'active' : '' }}">TRACK ORDER</a>
        @auth
            <a href="{{ route('profile.edit') }}" class="nav-link {{ Request::is('profile') ? 'active' : '' }}">PROFILE</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-link nav-link p-0" style="color:inherit;">LOGOUT</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="nav-link">SIGN IN</a>
        @endauth
    </div>
</nav>

<script>
    const arsenalCartDataUrl = @json(route('cart.data'));

    function updateNavCartCount() {
        fetch(arsenalCartDataUrl, { headers: { 'Accept': 'application/json' } })
            .then(response => {
                if (!response.ok) throw new Error('Could not load the cart count.');
                return response.json();
            })
            .then(data => {
                const el = document.getElementById('navCartCount');
                if (el) el.textContent = (Array.isArray(data.items) ? data.items : [])
                    .reduce((count, item) => count + (Number(item.quantity) || 0), 0);
            })
            .catch(error => console.error(error));
        const wishlistEl = document.getElementById('navWishlistCount');
        if (wishlistEl) {
            try {
                const wishlist = JSON.parse(localStorage.getItem('arsenalWishlist') || '[]');
                wishlistEl.textContent = Array.isArray(wishlist) ? String(wishlist.length) : '0';
            } catch (error) {
                console.error('Could not read saved wishlist items.', error);
            }
        }
    }
    document.addEventListener('DOMContentLoaded', updateNavCartCount);
    window.addEventListener('storage', updateNavCartCount);
    window.addEventListener('arsenal:wishlist-updated', updateNavCartCount);
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileNavPanel = document.getElementById('mobileNavPanel');

    function closeMobileMenu() {
        if (!mobileMenuToggle || !mobileNavPanel) return;
        mobileNavPanel.classList.remove('open');
        mobileNavPanel.setAttribute('aria-hidden', 'true');
        mobileMenuToggle.setAttribute('aria-expanded', 'false');
        mobileMenuToggle.setAttribute('aria-label', 'Open navigation');
        mobileMenuToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
    }

    mobileMenuToggle?.addEventListener('click', function () {
        const isOpen = mobileNavPanel.classList.toggle('open');
        mobileNavPanel.setAttribute('aria-hidden', String(!isOpen));
        this.setAttribute('aria-expanded', String(isOpen));
        this.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
        this.innerHTML = isOpen ? '<i class="fa-solid fa-xmark"></i>' : '<i class="fa-solid fa-bars"></i>';
    });

    mobileNavPanel?.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMobileMenu);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMobileMenu();
    });
</script>
